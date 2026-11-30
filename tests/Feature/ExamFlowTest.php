<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\ExamLayoutDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExamFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_exam_and_add_typed_questions_inside_it(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);
        $this->get(route('admin.exams.index'))
            ->assertOk()
            ->assertSee('Chọn từ 1 đến 4 kỹ năng')
            ->assertDontSee('value="VOCAB"', false);

        $this->post(route('admin.exams.store'), [
            'title' => 'HSK 2 tổng hợp',
            'topic' => 'Tổng hợp',
            'description' => 'Bài kiểm tra nghe và đọc',
            'exam_type' => 'PRACTICE',
            'hsk_level' => 'HSK2',
            'skills' => ['LISTENING', 'READING'],
            'duration_minutes' => 25,
            'pass_score' => 60,
            'is_published' => '1',
        ])->assertRedirect();

        $examId = (int) DB::table('exams')->where('title', 'HSK 2 tổng hợp')->value('id');
        $this->assertGreaterThan(0, $examId);

        $this->post(route('admin.exams.questions.store', $examId), [
            'question' => [
                'section' => 'READING',
                'question_type' => 'MULTI_SELECT',
                'passage' => '小明每天学习中文。',
                'prompt' => 'Chọn các nhận định đúng.',
                'options' => ['小明 học tiếng Trung.', '小明 học mỗi ngày.', '小明 không học.'],
                'correct_options' => ['0', '1'],
                'correct_answer' => '',
                'points' => 2,
                'order_index' => 0,
            ],
        ])->assertRedirect(route('admin.exams.show', $examId));

        $question = DB::table('questions')->where('exam_id', $examId)->first();
        $this->assertSame('MULTI_SELECT', $question->question_type);
        $this->assertSame(
            ['小明 học tiếng Trung.', '小明 học mỗi ngày.'],
            json_decode($question->correct_answer, true, 512, JSON_THROW_ON_ERROR),
        );
        $this->assertSame(
            ['小明 học tiếng Trung.', '小明 học mỗi ngày.', '小明 không học.'],
            json_decode($question->options_json, true, 512, JSON_THROW_ON_ERROR),
        );

        $this->get(route('admin.exams.show', $examId))
            ->assertOk()
            ->assertSee('HSK 2 tổng hợp')
            ->assertSee('Chọn nhiều đáp án')
            ->assertSee('小明每天学习中文。');
    }

    public function test_admin_cannot_add_a_question_for_a_skill_not_enabled_on_the_exam(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);
        $this->post(route('admin.exams.store'), [
            'title' => 'Bài luyện đọc',
            'topic' => 'Đọc hiểu',
            'exam_type' => 'PRACTICE',
            'skills' => ['READING'],
            'duration_minutes' => 20,
            'pass_score' => 60,
            'is_published' => '1',
        ])->assertRedirect();
        $examId = (int) DB::table('exams')->where('title', 'Bài luyện đọc')->value('id');

        $this->from(route('admin.exams.show', $examId))
            ->post(route('admin.exams.questions.store', $examId), [
                'question' => [
                    'section' => 'LISTENING',
                    'question_type' => 'FILL_BLANK',
                    'audio_url' => 'https://example.test/audio.mp3',
                    'prompt' => 'Điền từ nghe được.',
                    'correct_answer' => '你好',
                    'points' => 1,
                    'order_index' => 0,
                ],
            ])
            ->assertSessionHasErrors('question.section');

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_review_catalog_filters_published_practice_by_topic_level_skill_and_search(): void
    {
        $user = User::factory()->create();
        $matchingExam = $this->createCatalogExam($user->id, [
            'title' => 'Nghe giao tiếp cơ bản',
            'topic' => 'Giao tiếp',
            'hsk_level' => 'HSK1',
            'skills_json' => json_encode(['LISTENING', 'SPEAKING']),
        ]);
        $this->createQuestion($matchingExam, ['section' => 'LISTENING']);
        $otherTopic = $this->createCatalogExam($user->id, [
            'title' => 'Đọc giao tiếp nâng cao',
            'topic' => 'Giao tiếp',
            'hsk_level' => 'HSK3',
            'skills_json' => json_encode(['READING']),
        ]);
        $this->createQuestion($otherTopic, ['section' => 'READING']);
        $unpublished = $this->createCatalogExam($user->id, [
            'title' => 'Bản nháp',
            'topic' => 'Giao tiếp',
            'hsk_level' => 'HSK1',
            'skills_json' => json_encode(['LISTENING']),
            'is_published' => false,
        ]);
        $this->createQuestion($unpublished, ['section' => 'LISTENING']);
        $withoutQuestions = $this->createCatalogExam($user->id, [
            'title' => 'Chưa có câu hỏi',
            'topic' => 'Giao tiếp',
            'hsk_level' => 'HSK1',
            'skills_json' => json_encode(['LISTENING']),
        ]);

        $this->actingAs($user)
            ->get(route('review.user', [
                'q' => 'Nghe giao tiếp',
                'topic' => 'Giao tiếp',
                'level' => 'HSK1',
                'skill' => 'LISTENING',
            ]))
            ->assertOk()
            ->assertSee('Nghe giao tiếp cơ bản')
            ->assertDontSee('Đọc giao tiếp nâng cao')
            ->assertDontSee('Bản nháp')
            ->assertDontSee('Chưa có câu hỏi');
    }

    public function test_demo_seeder_populates_both_exam_catalogs_without_duplicates(): void
    {
        $this->seed(ExamLayoutDemoSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('review.user'))
            ->assertOk()
            ->assertSee('Ôn tập mẫu 01 - Chào hỏi')
            ->assertSee('16 bài');

        $this->get(route('exams.index'))
            ->assertOk()
            ->assertSee('Thi thử mẫu 01 - Chào hỏi')
            ->assertSee('câu hỏi');

        $this->assertDatabaseCount('exams', 32);
        $this->assertDatabaseCount('questions', 88);

        $this->seed(ExamLayoutDemoSeeder::class);

        $this->assertDatabaseCount('exams', 32);
        $this->assertDatabaseCount('questions', 88);
    }

    public function test_listening_and_reading_questions_require_their_media_content(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);
        $examId = $this->createExam($admin->id);

        $this->from(route('admin.exams.show', $examId))
            ->post(route('admin.exams.questions.store', $examId), [
                'question' => [
                    'section' => 'LISTENING',
                    'question_type' => 'FILL_BLANK',
                    'prompt' => 'Điền từ nghe được.',
                    'correct_answer' => '你好',
                    'points' => 1,
                    'order_index' => 0,
                ],
            ])
            ->assertSessionHasErrors('question.audio_url');

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_speaking_questions_are_transcribed_and_graded_by_answer_content(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $student = User::factory()->create();
        $examId = $this->createExam($admin->id, published: true);

        $this->actingAs($admin)
            ->post(route('admin.exams.questions.store', $examId), [
                'question' => [
                    'section' => 'SPEAKING',
                    'question_type' => 'SPEAKING',
                    'prompt' => 'Đọc câu 你好.',
                    'correct_answer' => '你好',
                    'points' => 2,
                    'order_index' => 0,
                ],
            ])->assertRedirect(route('admin.exams.show', $examId));

        $questionId = (int) DB::table('questions')->where('exam_id', $examId)->value('id');
        $this->actingAs($student)
            ->post(route('exams.start', $examId))
            ->assertRedirect();
        $attemptId = (int) DB::table('exam_attempts')->where('user_id', $student->id)->value('id');

        $this->get(route('exams.take', [$examId, $attemptId]))
            ->assertOk()
            ->assertSee('Nói câu trả lời')
            ->assertSee('bạn cũng có thể tự nhập câu trả lời');

        $this->post(route('exams.submit', [$examId, $attemptId]), [
            'answers' => [$questionId => '你 好 。'],
        ])->assertRedirect(route('exams.result', [$examId, $attemptId]));

        $this->assertDatabaseHas('exam_attempt_answers', [
            'attempt_id' => $attemptId,
            'question_id' => $questionId,
            'is_correct' => true,
            'earned_points' => 2,
        ]);
    }

    public function test_students_see_audio_and_reading_passages_on_their_questions(): void
    {
        $user = User::factory()->create();
        $examId = $this->createExam($user->id, published: true);
        $this->createQuestion($examId, [
            'section' => 'LISTENING',
            'question_type' => 'FILL_BLANK',
            'prompt' => 'Điền từ nghe được.',
            'audio_url' => 'https://example.test/listening.mp3',
            'correct_answer' => '你好',
            'points' => 1,
            'order_index' => 0,
        ]);
        $this->createQuestion($examId, [
            'section' => 'READING',
            'question_type' => 'TRANSLATION',
            'prompt' => 'Dịch câu trong đoạn văn.',
            'passage' => '小明每天学习中文。',
            'correct_answer' => 'Mỗi ngày Tiểu Minh học tiếng Trung.',
            'points' => 1,
            'order_index' => 1,
        ]);

        $this->actingAs($user)->post(route('exams.start', $examId))->assertRedirect();
        $attemptId = (int) DB::table('exam_attempts')->where('user_id', $user->id)->value('id');
        $this->get(route('exams.take', [$examId, $attemptId]))
            ->assertOk()
            ->assertSee('audio controls', false)
            ->assertSee('https://example.test/listening.mp3')
            ->assertSee('小明每天学习中文。');
    }

    public function test_multi_select_requires_the_exact_set_of_correct_answers(): void
    {
        $user = User::factory()->create();
        $examId = $this->createExam($user->id, published: true);
        $questionId = $this->createQuestion($examId, [
            'question_type' => 'MULTI_SELECT',
            'options_json' => json_encode(['A', 'B', 'C']),
            'correct_answer' => json_encode(['A', 'B']),
            'points' => 1,
            'order_index' => 0,
        ]);

        $this->actingAs($user)->post(route('exams.start', $examId))->assertRedirect();
        $attemptId = (int) DB::table('exam_attempts')->where('user_id', $user->id)->value('id');
        $this->post(route('exams.submit', [$examId, $attemptId]), [
            'answers' => [$questionId => ['A']],
        ])->assertRedirect(route('exams.result', [$examId, $attemptId]));

        $this->assertDatabaseHas('exam_attempt_answers', [
            'attempt_id' => $attemptId,
            'question_id' => $questionId,
            'is_correct' => false,
            'earned_points' => 0,
        ]);
    }

    public function test_student_can_submit_and_get_auto_graded_multi_select_and_translation_answers(): void
    {
        $user = User::factory()->create();
        $examId = $this->createExam($user->id, published: true);
        $multiId = $this->createQuestion($examId, [
            'question_type' => 'MULTI_SELECT',
            'section' => 'VOCAB',
            'prompt' => 'Chọn hai nghĩa đúng.',
            'options_json' => json_encode(['你好' => 'Xin chào', '再见' => 'Tạm biệt', '谢谢' => 'Cảm ơn'], JSON_UNESCAPED_UNICODE),
            'correct_answer' => json_encode(['Xin chào', 'Cảm ơn'], JSON_UNESCAPED_UNICODE),
            'points' => 2,
            'order_index' => 0,
        ]);
        $translationId = $this->createQuestion($examId, [
            'question_type' => 'TRANSLATION',
            'section' => 'WRITING',
            'prompt' => 'Dịch “早上好”.',
            'correct_answer' => 'Good morning',
            'points' => 1,
            'order_index' => 1,
        ]);

        $this->actingAs($user)
            ->get(route('exams.index'))
            ->assertOk()
            ->assertSee('HSK 2 tổng hợp');

        $this->post(route('exams.start', $examId))
            ->assertRedirect();
        $attemptId = (int) DB::table('exam_attempts')->where('user_id', $user->id)->value('id');

        $this->get(route('exams.take', [$examId, $attemptId]))
            ->assertOk()
            ->assertSee('Thời gian còn lại')
            ->assertSee('Chọn tất cả đáp án đúng');

        $this->post(route('exams.submit', [$examId, $attemptId]), [
            'answers' => [
                $multiId => ['Xin chào', 'Cảm ơn'],
                $translationId => '  GOOD   MORNING ',
            ],
        ])->assertRedirect(route('exams.result', [$examId, $attemptId]));

        $attempt = DB::table('exam_attempts')->where('id', $attemptId)->first();
        $this->assertSame('SUBMITTED', $attempt->status);
        $this->assertSame(3.0, (float) $attempt->score);
        $this->assertSame(3.0, (float) $attempt->total_points);
        $this->assertTrue((bool) $attempt->is_passed);
        $this->assertDatabaseHas('exam_attempt_answers', [
            'attempt_id' => $attemptId,
            'question_id' => $multiId,
            'is_correct' => true,
            'earned_points' => 2,
        ]);
        $this->assertDatabaseHas('exam_attempt_answers', [
            'attempt_id' => $attemptId,
            'question_id' => $translationId,
            'is_correct' => true,
            'earned_points' => 1,
        ]);

        $this->get(route('exams.result', [$examId, $attemptId]))
            ->assertOk()
            ->assertSee('Chúc mừng, bạn đã đạt!')
            ->assertSee('Good morning');
    }

    public function test_unpublished_exams_are_not_visible_or_startable_by_students(): void
    {
        $user = User::factory()->create();
        $examId = $this->createExam($user->id);
        $this->actingAs($user);

        $this->get(route('exams.index'))->assertDontSee('HSK 2 tổng hợp');
        $this->get(route('exams.show', $examId))->assertNotFound();
        $this->post(route('exams.start', $examId))->assertNotFound();
    }

    public function test_students_cannot_access_another_users_attempt(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $examId = $this->createExam($owner->id, published: true);
        $this->createQuestion($examId, [
            'question_type' => 'TRANSLATION',
            'section' => 'WRITING',
            'prompt' => 'Dịch.',
            'correct_answer' => 'hello',
            'points' => 1,
            'order_index' => 0,
        ]);
        $this->actingAs($owner)->post(route('exams.start', $examId))->assertRedirect();
        $attemptId = (int) DB::table('exam_attempts')->where('user_id', $owner->id)->value('id');

        $this->actingAs($otherUser)
            ->get(route('exams.take', [$examId, $attemptId]))
            ->assertNotFound();
        $this->post(route('exams.submit', [$examId, $attemptId]), [
            'answers' => [],
        ])->assertNotFound();
    }

    public function test_expired_attempt_is_submitted_without_credit_for_late_answers(): void
    {
        $user = User::factory()->create();
        $examId = $this->createExam($user->id, published: true);
        $questionId = $this->createQuestion($examId, [
            'question_type' => 'TRANSLATION',
            'section' => 'WRITING',
            'prompt' => 'Dịch.',
            'correct_answer' => 'hello',
            'points' => 1,
            'order_index' => 0,
        ]);
        $this->actingAs($user)->post(route('exams.start', $examId))->assertRedirect();
        $attemptId = (int) DB::table('exam_attempts')->where('user_id', $user->id)->value('id');
        DB::table('exam_attempts')->where('id', $attemptId)->update(['started_at' => now()->subHour()]);

        $this->get(route('exams.take', [$examId, $attemptId]))
            ->assertRedirect(route('exams.result', [$examId, $attemptId]));

        $this->assertDatabaseHas('exam_attempt_answers', [
            'attempt_id' => $attemptId,
            'question_id' => $questionId,
            'user_answer' => null,
            'is_correct' => false,
        ]);
        $this->assertSame('SUBMITTED', DB::table('exam_attempts')->where('id', $attemptId)->value('status'));
    }

    private function createExam(int $createdBy, bool $published = false): int
    {
        return (int) DB::table('exams')->insertGetId([
            'title' => 'HSK 2 tổng hợp',
            'description' => 'Bài kiểm tra',
            'topic' => 'Tổng hợp',
            'skills_json' => json_encode(['LISTENING', 'SPEAKING', 'READING', 'WRITING']),
            'hsk_level' => 'HSK2',
            'duration_minutes' => 30,
            'pass_score' => 60,
            'is_published' => $published,
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createCatalogExam(int $createdBy, array $data): int
    {
        return (int) DB::table('exams')->insertGetId($data + [
            'description' => 'Bài ôn tập',
            'exam_type' => 'PRACTICE',
            'duration_minutes' => 30,
            'pass_score' => 60,
            'is_published' => true,
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function createQuestion(int $examId, array $data): int
    {
        return (int) DB::table('questions')->insertGetId($data + [
            'exam_id' => $examId,
            'section' => 'VOCAB',
            'question_type' => 'MULTIPLE_CHOICE',
            'prompt' => 'Một câu hỏi.',
            'correct_answer' => 'Đáp án',
            'points' => 1,
            'order_index' => 0,
        ]);
    }
}
