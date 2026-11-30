<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\GrammarSeeder;
use Database\Seeders\LessonExerciseSeeder;
use Database\Seeders\LessonSeeder;
use Database\Seeders\VocabularySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LessonLearningTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_home_groups_published_lessons_and_hides_drafts(): void
    {
        $this->createLesson([
            'title' => 'Chào hỏi cơ bản',
            'topic' => 'Chào hỏi',
        ]);
        $this->createLesson([
            'title' => 'Bản nháp riêng',
            'topic' => 'Chào hỏi',
            'is_published' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Bài học theo chủ đề')
            ->assertSee('Chào hỏi cơ bản')
            ->assertDontSee('Bản nháp riêng')
            ->assertSee(route('lessons.index'));
    }

    public function test_guest_and_authenticated_users_have_separate_review_pages(): void
    {
        $lessonId = $this->createLesson();
        $this->get(route('review.index'))
            ->assertOk()
            ->assertSee('Ôn tập tự do')
            ->assertSee('Kết quả không được lưu')
            ->assertSee('Đăng nhập để lưu tiến độ')
            ->assertSee(route('review.lesson', $lessonId));

        $user = User::factory()->create();
        $this->actingAs($user)->get(route('review.index'))
            ->assertRedirect(route('review.user'));

        $this->actingAs($user)->get(route('review.user'))
            ->assertOk()
            ->assertSee('Bài ôn tập')
            ->assertSee('Chọn bài theo chủ đề, trình độ HSK hoặc kỹ năng cần luyện');

        $this->actingAs($user)->get(route('review.lesson', $lessonId))
            ->assertRedirect(route('review.lesson.user', $lessonId));
        $this->actingAs($user)->get(route('review.lesson.user', $lessonId))
            ->assertOk()
            ->assertSee('Chế độ ôn tập');
    }

    public function test_guest_can_open_lesson_with_four_skill_tabs(): void
    {
        $lessonId = $this->createLesson();
        $exerciseId = $this->createExercise($lessonId, [
            'skill' => 'READING',
            'exercise_type' => 'FILL_BLANK',
            'question_text' => 'Điền từ còn thiếu.',
            'passage' => '你好。',
            'correct_answer' => '你好',
        ]);

        $this->get(route('lessons.show', $lessonId))
            ->assertOk()
            ->assertSee('Nghe')
            ->assertSee('Nói')
            ->assertSee('Đọc')
            ->assertSee('Viết')
            ->assertSee('Điền từ còn thiếu.')
            ->assertSee('panel-listening', false);
        $this->assertDatabaseHas('exercises', ['id' => $exerciseId, 'lesson_id' => $lessonId]);
    }

    public function test_learning_shows_study_material_while_review_shows_only_four_skill_exercises(): void
    {
        $lessonId = $this->createLesson(['content' => 'Học cách giới thiệu bản thân.']);
        DB::table('vocabularies')->insert([
            'lesson_id' => $lessonId,
            'hanzi' => '问候',
            'pinyin' => 'wènhòu',
            'meaning' => 'chào hỏi',
            'example_hanzi' => '我们互相问候。',
            'example_pinyin' => 'Wǒmen hùxiāng wènhòu.',
            'example_meaning' => 'Chúng tôi chào hỏi nhau.',
        ]);
        $grammarPointId = (int) DB::table('grammar_points')->insertGetId([
            'lesson_id' => $lessonId,
            'title' => 'Câu hỏi với 吗',
            'structure' => 'Câu trần thuật + 吗？',
            'explanation' => 'Thêm 吗 ở cuối câu để tạo câu hỏi có hoặc không.',
            'note' => 'Không dùng 吗 cùng từ để hỏi.',
            'order_index' => 1,
        ]);
        DB::table('grammar_examples')->insert([
            'grammar_point_id' => $grammarPointId,
            'hanzi' => '你好吗？',
            'pinyin' => 'Nǐ hǎo ma?',
            'meaning' => 'Bạn khỏe không?',
            'order_index' => 1,
        ]);
        $exerciseId = $this->createExercise($lessonId, [
            'skill' => 'LISTENING',
            'exercise_type' => 'MULTIPLE_CHOICE',
            'question_text' => 'Nghe câu chào.',
            'passage' => '你好！',
            'options_json' => json_encode(['你好！', '再见！'], JSON_UNESCAPED_UNICODE),
            'correct_answer' => '你好！',
            'explanation' => '你好 có nghĩa là xin chào.',
        ]);

        $this->get(route('lessons.show', $lessonId))
            ->assertOk()
            ->assertSee('Giới thiệu')
            ->assertSee('Từ vựng')
            ->assertSee('Ngữ pháp')
            ->assertSee('Luyện tập')
            ->assertSee('问候')
            ->assertSee('Câu hỏi với 吗')
            ->assertSee('Thêm 吗 ở cuối câu')
            ->assertSee('你好！');

        $this->get(route('review.lesson', $lessonId))
            ->assertOk()
            ->assertSee('Ôn tập theo kỹ năng')
            ->assertSee('Nghe')
            ->assertSee('Nói')
            ->assertSee('Đọc')
            ->assertSee('Viết')
            ->assertSee('Nghe câu chào.')
            ->assertDontSee('问候')
            ->assertDontSee('Câu hỏi với 吗')
            ->assertSee(route('review.check', $lessonId), false);

        $this->post(route('review.check', $lessonId), [
            'skill' => 'LISTENING',
            'answers' => [$exerciseId => '你好！'],
        ])->assertOk()->assertSee('Kết quả: 1/1 câu đúng');

        $this->assertDatabaseCount('review_logs', 0);

        $user = User::factory()->create();
        $this->actingAs($user)->post(route('review.check', $lessonId), [
            'skill' => 'LISTENING',
            'answers' => [$exerciseId => '你好！'],
        ])->assertOk()->assertSee('Tiến độ đã được lưu.');
        $this->assertDatabaseHas('review_logs', [
            'user_id' => $user->id,
            'lesson_id' => $lessonId,
            'skill' => 'LISTENING',
            'score' => 100,
        ]);
    }

    public function test_guest_can_submit_answers_and_results_are_not_saved(): void
    {
        $lessonId = $this->createLesson();
        $choiceId = $this->createExercise($lessonId, [
            'skill' => 'LISTENING',
            'exercise_type' => 'MULTIPLE_CHOICE',
            'question_text' => 'Chọn câu nghe được.',
            'audio_url' => 'https://example.test/audio.mp3',
            'options_json' => json_encode(['你好', '再见'], JSON_UNESCAPED_UNICODE),
            'correct_answer' => '你好',
        ]);
        $fillId = $this->createExercise($lessonId, [
            'skill' => 'LISTENING',
            'exercise_type' => 'FILL_BLANK',
            'question_text' => 'Điền pinyin.',
            'correct_answer' => 'ni hao',
        ]);

        $this->post(route('lessons.check', $lessonId), [
            'skill' => 'LISTENING',
            'answers' => [
                $choiceId => '你好',
                $fillId => ' NI   HAO ',
            ],
        ])
            ->assertOk()
            ->assertSee('Kết quả: 2/2 câu đúng')
            ->assertSee('Chính xác');

        $this->assertDatabaseCount('review_logs', 0);
        $this->assertDatabaseCount('exercises', 2);
    }

    public function test_authenticated_lesson_answers_are_saved_to_personal_review_progress(): void
    {
        $lessonId = $this->createLesson();
        $exerciseId = $this->createExercise($lessonId, [
            'skill' => 'LISTENING',
            'exercise_type' => 'MULTIPLE_CHOICE',
            'question_text' => 'Nghe câu chào.',
            'options_json' => json_encode(['你好', '再见'], JSON_UNESCAPED_UNICODE),
            'correct_answer' => '你好',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('lessons.check', $lessonId), [
            'skill' => 'LISTENING',
            'answers' => [$exerciseId => '你好'],
        ])
            ->assertOk()
            ->assertSee('Kết quả: 1/1 câu đúng')
            ->assertSee('Tiến độ đã được lưu.');

        $attempt = DB::table('review_logs')->where('user_id', $user->id)->first();
        $this->assertNotNull($attempt);
        $this->assertSame($lessonId, (int) $attempt->lesson_id);
        $this->assertSame('LISTENING', $attempt->skill);
        $this->assertEquals(100, (float) $attempt->score);

        $this->actingAs($user)->get(route('review.user'))
            ->assertOk()
            ->assertSee('Nghe:')
            ->assertSee('100%');
    }

    public function test_wrong_selected_answer_is_red_and_correct_answer_is_green(): void
    {
        $lessonId = $this->createLesson();
        $exerciseId = $this->createExercise($lessonId, [
            'skill' => 'READING',
            'exercise_type' => 'MULTIPLE_CHOICE',
            'question_text' => 'Chọn câu trả lời đúng.',
            'options_json' => json_encode(['学生', '老师'], JSON_UNESCAPED_UNICODE),
            'correct_answer' => '学生',
        ]);

        $this->post(route('lessons.check', $lessonId), [
            'skill' => 'READING',
            'answers' => [$exerciseId => '老师'],
        ])
            ->assertOk()
            ->assertSee('text-rose-600 focus:ring-rose-500')
            ->assertSee('text-emerald-600 focus:ring-emerald-500');
    }

    public function test_user_can_save_a_speaking_practice_without_uploading_the_recording(): void
    {
        $lessonId = $this->createLesson();
        $this->createExercise($lessonId, [
            'skill' => 'SPEAKING',
            'exercise_type' => 'SPEAK',
            'question_text' => 'Hãy tự giới thiệu bản thân.',
            'correct_answer' => '你好！我叫……',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('lessons.show', ['lesson' => $lessonId, 'skill' => 'SPEAKING']))
            ->assertOk()
            ->assertSee('Đánh dấu đã luyện nói')
            ->assertSee('không được gửi lên máy chủ');

        $this->actingAs($user)->post(route('lessons.check', $lessonId), [
            'skill' => 'SPEAKING',
        ])->assertOk()->assertSee('Đã ghi nhận lượt luyện nói.');

        $this->assertDatabaseHas('review_logs', [
            'user_id' => $user->id,
            'lesson_id' => $lessonId,
            'skill' => 'SPEAKING',
            'score' => null,
            'audio_url' => null,
        ]);
    }

    public function test_lesson_seeders_create_hsk1_content_and_exercises_for_all_skills(): void
    {
        $this->seed([LessonSeeder::class, VocabularySeeder::class, GrammarSeeder::class, LessonExerciseSeeder::class]);

        $this->assertDatabaseCount('lessons', 5);
        $this->assertDatabaseCount('vocabularies', 70);
        $this->assertDatabaseCount('grammar_points', 7);
        $this->assertDatabaseCount('exercises', 40);
        foreach (['LISTENING', 'SPEAKING', 'READING', 'WRITING'] as $skill) {
            $this->assertDatabaseHas('exercises', ['skill' => $skill, 'hsk_level' => 'HSK1']);
        }

        $lessonId = (int) DB::table('lessons')->where('title', LessonSeeder::LESSON_1)->value('id');
        $familyLessonId = (int) DB::table('lessons')->where('title', 'Bài 2: Gia đình')->value('id');
        $this->assertLessThan(30, DB::table('vocabularies')->where('lesson_id', $lessonId)->count());
        $this->assertDatabaseHas('vocabularies', ['lesson_id' => $familyLessonId, 'hanzi' => '爸爸']);
        $this->assertDatabaseHas('grammar_points', ['lesson_id' => $familyLessonId, 'title' => 'Nói sở hữu với 有']);
        $this->get(route('lessons.show', $lessonId))
            ->assertOk()
            ->assertSee('Phát câu nghe')
            ->assertSee('Wǒ jiào Wáng Míng. Wǒ shì xuésheng.')
            ->assertSee('Hãy chào và giới thiệu tên của bạn bằng tiếng Trung.')
            ->assertSee('Viết bằng chữ Hán: xin chào.');
    }

    public function test_speaking_exercise_records_locally_and_shows_a_self_check_sample(): void
    {
        $lessonId = $this->createLesson();
        $this->createExercise($lessonId, [
            'skill' => 'SPEAKING',
            'exercise_type' => 'SPEAK',
            'question_text' => 'Hãy chào hỏi bằng tiếng Trung.',
            'correct_answer' => '你好！',
        ]);

        $this->get(route('lessons.show', ['lesson' => $lessonId, 'skill' => 'SPEAKING']))
            ->assertOk()
            ->assertSee('Bắt đầu ghi âm')
            ->assertSee('không được gửi lên máy chủ')
            ->assertSee('Xem câu mẫu để tự đối chiếu')
            ->assertSee('Hãy chào hỏi bằng tiếng Trung.');
    }

    public function test_guest_cannot_answer_an_exercise_outside_the_selected_skill(): void
    {
        $lessonId = $this->createLesson();
        $readingId = $this->createExercise($lessonId, [
            'skill' => 'READING',
            'exercise_type' => 'FILL_BLANK',
        ]);

        $this->from(route('lessons.show', $lessonId))
            ->post(route('lessons.check', $lessonId), [
                'skill' => 'LISTENING',
                'answers' => [$readingId => 'answer'],
            ])
            ->assertRedirect(route('lessons.show', $lessonId))
            ->assertSessionHasErrors('answers');
    }

    public function test_admin_can_manage_lesson_topics_and_skill_exercises_in_the_content_hub(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);

        $this->actingAs($admin)
            ->post(route('admin.content.store', 'lessons'), [
                'title' => 'Gia đình',
                'topic' => 'Chủ đề gia đình',
                'description' => 'Từ vựng và giao tiếp trong gia đình.',
                'hsk_level' => 'HSK1',
                'order_index' => 1,
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.content', ['resource' => 'lessons']));
        $lessonId = (int) DB::table('lessons')->where('title', 'Gia đình')->value('id');

        $this->post(route('admin.content.store', 'exercises'), [
            'lesson_id' => $lessonId,
            'skill' => 'SPEAKING',
            'exercise_type' => 'SPEAK',
            'question_text' => 'Hãy tự giới thiệu bản thân bằng tiếng Trung.',
            'correct_answer' => '我叫……',
        ])
            ->assertRedirect(route('admin.content', ['resource' => 'exercises', 'lesson_id' => $lessonId]));

        $this->assertDatabaseHas('lessons', [
            'id' => $lessonId,
            'topic' => 'Chủ đề gia đình',
            'is_published' => true,
        ]);
        $this->assertDatabaseHas('exercises', [
            'lesson_id' => $lessonId,
            'skill' => 'SPEAKING',
            'exercise_type' => 'SPEAK',
        ]);

        $this->get(route('admin.content', ['resource' => 'exercises', 'lesson_id' => $lessonId]))
            ->assertOk()
            ->assertSee('passage_pinyin');

        $this->post(route('admin.content.store', 'exercises'), [
            'lesson_id' => $lessonId,
            'skill' => 'READING',
            'exercise_type' => 'FILL_BLANK',
            'passage' => '我叫王明。',
            'passage_pinyin' => 'Wǒ jiào Wáng Míng.',
            'question_text' => '王明叫什么？',
            'correct_answer' => '王明',
        ])->assertRedirect(route('admin.content', ['resource' => 'exercises', 'lesson_id' => $lessonId]));

        $this->assertDatabaseHas('exercises', [
            'lesson_id' => $lessonId,
            'skill' => 'READING',
            'passage_pinyin' => 'Wǒ jiào Wáng Míng.',
        ]);
    }

    public function test_admin_lesson_list_filters_by_topic_and_applies_filters_on_change(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->createLesson(['title' => 'Chào hỏi', 'topic' => 'Giao tiếp']);
        $this->createLesson(['title' => 'Bài học gia đình khác', 'topic' => 'Gia đình']);

        $this->actingAs($admin)
            ->get(route('admin.content', ['resource' => 'lessons', 'topic' => 'Giao tiếp']))
            ->assertOk()
            ->assertSee('Chào hỏi')
            ->assertDontSee('Bài học gia đình khác')
            ->assertSee('data-auto-filter', false)
            ->assertSee('name="topic"', false);
    }

    private function createLesson(array $overrides = []): int
    {
        return (int) DB::table('lessons')->insertGetId(array_merge([
            'title' => 'Bài học mẫu',
            'topic' => 'Giao tiếp',
            'description' => 'Mô tả bài học.',
            'is_published' => true,
            'order_index' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ], $overrides));
    }

    private function createExercise(int $lessonId, array $overrides = []): int
    {
        return (int) DB::table('exercises')->insertGetId(array_merge([
            'lesson_id' => $lessonId,
            'skill' => 'READING',
            'exercise_type' => 'FILL_BLANK',
            'question_text' => 'Câu hỏi mẫu.',
            'correct_answer' => '你好',
        ], $overrides));
    }
}
