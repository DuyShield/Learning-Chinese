<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\VocabularyPartOfSpeechSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_active_admins_can_open_management_pages(): void
    {
        $user = User::factory()->create(['role' => 'USER']);
        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $inactiveAdmin = User::factory()->create(['role' => 'ADMIN', 'is_active' => false]);
        $this->actingAs($inactiveAdmin)
            ->get(route('admin.users'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_navigation_groups_content_and_user_pages_into_subtabs(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin)
            ->get(route('admin.content', ['resource' => 'vocabularies']))
            ->assertOk()
            ->assertSee('Tổng quan')
            ->assertSee('Nội dung')
            ->assertSee('Bài học')
            ->assertSee('Từ vựng')
            ->assertSee('Ngữ pháp')
            ->assertSee('Ôn tập / thi thử');

        $this->get(route('admin.login-history'))
            ->assertOk()
            ->assertSee('Người dùng')
            ->assertSee('Danh sách người dùng')
            ->assertSee('Lịch sử đăng nhập');
    }

    public function test_admin_can_manage_vocabulary_and_filter_the_list(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);

        $payload = [
            'hanzi' => '你好',
            'pinyin' => 'nǐ hǎo',
            'meaning' => 'Xin chào',
            'part_of_speech' => 'Cụm từ',
            'hsk_level' => 'HSK1',
            'example_hanzi' => '你好！',
        ];
        $this->post(route('admin.content.store', 'vocabularies'), $payload)
            ->assertRedirect(route('admin.content', ['resource' => 'vocabularies']));
        $wordId = DB::table('vocabularies')->value('id');

        $this->get(route('admin.content', ['resource' => 'vocabularies', 'q' => '你好', 'level' => 'HSK1']))
            ->assertOk()
            ->assertSee('nǐ hǎo');

        $this->patch(route('admin.content.update', ['vocabularies', $wordId]), array_merge($payload, ['meaning' => 'Xin chào bạn']))
            ->assertRedirect();
        $this->assertDatabaseHas('vocabularies', ['id' => $wordId, 'meaning' => 'Xin chào bạn']);

        $this->delete(route('admin.content.destroy', ['vocabularies', $wordId]))
            ->assertRedirect();
        $this->assertDatabaseMissing('vocabularies', ['id' => $wordId]);
    }

    public function test_admin_can_filter_vocabulary_and_grammar_by_lesson_topic(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $familyLessonId = (int) DB::table('lessons')->insertGetId([
            'title' => 'Bài gia đình',
            'topic' => 'Gia đình',
            'order_index' => 1,
        ]);
        $foodLessonId = (int) DB::table('lessons')->insertGetId([
            'title' => 'Bài ẩm thực',
            'topic' => 'Ẩm thực',
            'order_index' => 2,
        ]);
        DB::table('vocabularies')->insert([
            [
                'lesson_id' => $familyLessonId,
                'hanzi' => '家庭',
                'pinyin' => 'jiātíng',
                'meaning' => 'Gia đình',
                'part_of_speech' => 'danh từ',
            ],
            [
                'lesson_id' => $familyLessonId,
                'hanzi' => '漂亮',
                'pinyin' => 'piàoliang',
                'meaning' => 'Đẹp',
                'part_of_speech' => 'tính từ',
            ],
            [
                'lesson_id' => $foodLessonId,
                'hanzi' => '米饭',
                'pinyin' => 'mǐfàn',
                'meaning' => 'Cơm',
                'part_of_speech' => 'danh từ',
            ],
        ]);
        DB::table('grammar_points')->insert([
            [
                'lesson_id' => $familyLessonId,
                'title' => 'Mẫu câu giới thiệu gia đình',
                'explanation' => 'Giới thiệu thành viên gia đình.',
            ],
            [
                'lesson_id' => $foodLessonId,
                'title' => 'Mẫu câu gọi món',
                'explanation' => 'Gọi món ăn tại nhà hàng.',
            ],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.content', [
                'resource' => 'vocabularies',
                'topic' => 'Gia đình',
                'part_of_speech' => 'danh từ',
            ]))
            ->assertOk()
            ->assertSee('家庭')
            ->assertDontSee('漂亮')
            ->assertDontSee('米饭')
            ->assertSee('name="topic"', false)
            ->assertSee('name="part_of_speech"', false);

        $this->get(route('admin.content', ['resource' => 'grammar', 'topic' => 'Gia đình']))
            ->assertOk()
            ->assertSee('Mẫu câu giới thiệu gia đình')
            ->assertDontSee('Mẫu câu gọi món')
            ->assertSee('name="topic"', false)
            ->assertDontSee('name="part_of_speech"', false);
    }

    public function test_admin_content_pagination_uses_the_localized_application_view(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $now = now();
        $vocabularies = [];
        for ($index = 1; $index <= 21; $index++) {
            $vocabularies[] = [
                'hanzi' => "词{$index}",
                'pinyin' => "cí{$index}",
                'meaning' => "Từ {$index}",
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('vocabularies')->insert($vocabularies);

        $this->actingAs($admin)
            ->get(route('admin.content', ['resource' => 'vocabularies']))
            ->assertOk()
            ->assertSee('app-pagination', false)
            ->assertSee('Hiển thị')
            ->assertSee('Trang sau')
            ->assertSee('aria-current="page"', false);
    }

    public function test_vocabulary_form_has_seeded_part_of_speech_options_and_displays_the_type(): void
    {
        $this->seed(VocabularyPartOfSpeechSeeder::class);
        $admin = User::factory()->create(['role' => 'ADMIN']);
        DB::table('vocabularies')->insert([
            'hanzi' => '老师',
            'pinyin' => 'lǎoshī',
            'meaning' => 'Giáo viên',
            'part_of_speech' => 'danh từ',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.content', ['resource' => 'vocabularies']))
            ->assertOk()
            ->assertSee('Từ loại')
            ->assertSee('danh từ');

        $this->assertSame(
            1,
            preg_match('/<script\b[^>]*id="adminFieldConfig"[^>]*>(.*?)<\/script>/s', $response->getContent(), $matches),
        );
        $config = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('select', $config['fields']['part_of_speech']['type']);
        $partOfSpeechValues = array_column($config['fields']['part_of_speech']['options'], 'value');
        $this->assertContains('danh từ', $partOfSpeechValues);
        $this->assertContains('giới từ', $partOfSpeechValues);
        $this->assertContains('từ tượng thanh', $partOfSpeechValues);
    }

    public function test_admin_create_modals_restore_submitted_values_after_validation_errors(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);

        $this->from(route('admin.content', ['resource' => 'vocabularies']))
            ->post(route('admin.content.store', 'vocabularies'), [
                '_admin_form' => 'content',
                '_admin_item_id' => '',
                'hanzi' => '新词',
                'pinyin' => 'xīn cí',
            ])
            ->assertRedirect(route('admin.content', ['resource' => 'vocabularies']))
            ->assertSessionHasErrors('meaning');

        $contentResponse = $this->get(route('admin.content', ['resource' => 'vocabularies']))
            ->assertOk()
            ->assertSee('admin-modal-errors', false)
            ->assertSee('data-reopen="true"', false);
        $this->assertSame(
            1,
            preg_match('/<script\b[^>]*id="adminFieldConfig"[^>]*>(.*?)<\/script>/s', $contentResponse->getContent(), $matches),
        );
        $contentConfig = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('新词', $contentConfig['oldValues']['hanzi']);
        $this->assertSame('xīn cí', $contentConfig['oldValues']['pinyin']);

        $this->from(route('admin.users'))
            ->post(route('admin.users.store'), [
                '_admin_form' => 'users',
                '_admin_item_id' => '',
                'full_name' => 'Người dùng mới',
            ])
            ->assertRedirect(route('admin.users'))
            ->assertSessionHasErrors(['username', 'email', 'password']);

        $userResponse = $this->get(route('admin.users'))
            ->assertOk()
            ->assertSee('admin-modal-errors', false)
            ->assertSee('data-reopen="true"', false);
        $this->assertSame(
            1,
            preg_match('/<script\b[^>]*id="adminUserFieldConfig"[^>]*>(.*?)<\/script>/s', $userResponse->getContent(), $matches),
        );
        $userConfig = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('Người dùng mới', $userConfig['oldValues']['full_name']);
        $this->assertArrayNotHasKey('password', $userConfig['oldValues']);
    }

    public function test_admin_can_manage_examples_with_a_lesson_grammar_point(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);
        $lessonId = (int) DB::table('lessons')->insertGetId([
            'title' => 'Bài hỏi tên',
            'topic' => 'Giao tiếp',
            'is_published' => true,
            'order_index' => 1,
        ]);

        $this->post(route('admin.content.store', 'grammar'), [
            'lesson_id' => $lessonId,
            'title' => 'Câu hỏi với 吗',
            'structure' => 'Câu trần thuật + 吗？',
            'explanation' => 'Thêm 吗 ở cuối câu để tạo câu hỏi.',
            'order_index' => 1,
            'examples' => "你好吗？ | Nǐ hǎo ma? | Bạn khỏe không?\n你是学生吗？ | Nǐ shì xuésheng ma? | Bạn là học sinh phải không?",
        ])->assertRedirect(route('admin.content', ['resource' => 'grammar', 'lesson_id' => $lessonId]));

        $grammarPointId = (int) DB::table('grammar_points')
            ->where('lesson_id', $lessonId)
            ->value('id');
        $examples = DB::table('grammar_examples')
            ->where('grammar_point_id', $grammarPointId)
            ->orderBy('order_index')
            ->get();
        $this->assertCount(2, $examples);
        $this->assertSame('Nǐ hǎo ma?', $examples[0]->pinyin);

        $response = $this->get(route('admin.content', ['resource' => 'grammar', 'lesson_id' => $lessonId]))
            ->assertOk()
            ->assertSee('data-lesson-id="'.$lessonId.'"', false);
        $this->assertSame(
            1,
            preg_match('/<script\b[^>]*id="adminFieldConfig"[^>]*>(.*?)<\/script>/s', $response->getContent(), $matches),
        );
        $config = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('textarea', $config['fields']['examples']['type']);
        $this->assertStringContainsString('Hán tự | pinyin | nghĩa tiếng Việt', $config['fields']['examples']['help']);

        $this->from(route('admin.content', ['resource' => 'grammar', 'lesson_id' => $lessonId]))
            ->post(route('admin.content.store', 'grammar'), [
                'lesson_id' => $lessonId,
                'title' => 'Ngữ pháp không hợp lệ',
                'explanation' => 'Điều kiện ví dụ sai.',
                'order_index' => 2,
                'examples' => 'Thiếu dấu phân cách',
            ])
            ->assertRedirect(route('admin.content', ['resource' => 'grammar', 'lesson_id' => $lessonId]))
            ->assertSessionHasErrors('examples');

        $this->assertDatabaseMissing('grammar_points', ['title' => 'Ngữ pháp không hợp lệ']);
    }

    // public function test_admin_can_create_a_lesson_and_manage_its_vocabulary_and_sentence_translation_together(): void
    // {
    //     $admin = User::factory()->create(['role' => 'ADMIN']);
    //     $response = $this->actingAs($admin)
    //         ->post(route('admin.content.store', 'lessons'), [
    //             'title' => 'Chào hỏi',
    //             'topic' => 'Giao tiếp',
    //             'order_index' => 1,
    //             'is_published' => '0',
    //             'open_workspace' => '1',
    //         ]);

    //     $lessonId = (int) DB::table('lessons')->where('title', 'Chào hỏi')->value('id');
    //     $response->assertRedirect(route('admin.lessons.workspace', $lessonId));
    //     $workspaceResponse = $this->get(route('admin.lessons.workspace', $lessonId))
    //         ->assertOk()
    //         ->assertSee('Hoàn thiện học liệu và bài luyện')
    //         ->assertSee('Bài luyện 4 kỹ năng')
    //         ->assertSee('data-lesson-image-input', false)
    //         ->assertSee('data-lesson-image-preview', false)
    //         ->assertSee(route('admin.content', ['resource' => 'vocabularies', 'lesson_id' => $lessonId]))
    //         ->assertSee(route('admin.content', ['resource' => 'grammar', 'lesson_id' => $lessonId]))
    //         ->assertSee(route('admin.content', ['resource' => 'exercises', 'lesson_id' => $lessonId]));
    //     $workspaceHtml = $workspaceResponse->getContent();
    //     $imageInputPosition = strpos($workspaceHtml, 'data-lesson-image-input');
    //     $titleInputPosition = strpos($workspaceHtml, 'name="title"');
    //     $this->assertNotFalse($imageInputPosition);
    //     $this->assertNotFalse($titleInputPosition);
    //     $this->assertLessThan($titleInputPosition, $imageInputPosition);

    //     $this->get(route('admin.content', ['resource' => 'vocabularies']))
    //         ->assertOk()
    //         ->assertSee('Quản lý Từ vựng')
    //         ->assertSee('Quản lý từ vựng độc lập')
    //         ->assertDontSee('Bài tập 4 kỹ năng');
    //     $this->get(route('admin.content', ['resource' => 'grammar']))
    //         ->assertOk()
    //         ->assertSee('Quản lý Ngữ pháp')
    //         ->assertSee('Quản lý ngữ pháp độc lập');

    //     $this->post(route('admin.lessons.vocabulary.store', $lessonId), [
    //         'hanzi' => '学习',
    //         'pinyin' => 'xuéxí',
    //         'meaning' => 'Học tập',
    //         'example_hanzi' => '我学习中文。',
    //         'example_pinyin' => 'Wǒ xuéxí zhōngwén.',
    //         'example_meaning' => 'Tôi học tiếng Trung.',
    //     ])->assertRedirect(route('admin.lessons.workspace', $lessonId));

    //     $wordId = (int) DB::table('vocabularies')->where('lesson_id', $lessonId)->value('id');
    //     $this->assertDatabaseHas('vocabularies', [
    //         'id' => $wordId,
    //         'lesson_id' => $lessonId,
    //         'example_hanzi' => '我学习中文。',
    //         'example_meaning' => 'Tôi học tiếng Trung.',
    //     ]);

    //     $this->patch(route('admin.lessons.vocabulary.update', [$lessonId, $wordId]), [
    //         'hanzi' => '学习',
    //         'pinyin' => 'xuéxí',
    //         'meaning' => 'Học tập',
    //         'example_hanzi' => '我学习中文。',
    //         'example_pinyin' => 'Wǒ xuéxí zhōngwén.',
    //         'example_meaning' => 'Mỗi ngày tôi học tiếng Trung.',
    //     ])->assertRedirect(route('admin.lessons.workspace', $lessonId));

    //     $this->assertDatabaseHas('vocabularies', [
    //         'id' => $wordId,
    //         'example_meaning' => 'Mỗi ngày tôi học tiếng Trung.',
    //     ]);

    //     $this->get(route('admin.content', ['resource' => 'vocabularies', 'lesson_id' => $lessonId]))
    //         ->assertOk()
    //         ->assertSee('Đang quản lý từ vựng của bài')
    //         ->assertSee('data-lesson-id="'.$lessonId.'"', false);
    // }

    public function test_admin_can_upload_lesson_images_and_a_document_and_manage_their_metadata(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'ADMIN']);

        $this->actingAs($admin)
            ->post(route('admin.content.store', 'lessons'), [
                'title' => 'Tài liệu HSK 1',
                'topic' => 'Từ vựng',
                'order_index' => 1,
                'is_published' => '1',
                'open_workspace' => '1',
                'images' => [UploadedFile::fake()->image('lesson.png')],
                'document' => UploadedFile::fake()->createWithContent('worksheet.pdf', '%PDF-1.4 sample'),
            ])
            ->assertRedirect();

        $lesson = DB::table('lessons')->where('title', 'Tài liệu HSK 1')->first();
        $imagePaths = json_decode($lesson->images_json, true, flags: JSON_THROW_ON_ERROR);
        $this->assertCount(1, $imagePaths);
        $this->assertSame('worksheet.pdf', $lesson->document_name);
        $this->assertSame('application/pdf', $lesson->document_mime);
        Storage::disk('public')->assertExists($imagePaths[0]);
        Storage::disk('public')->assertExists($lesson->document_path);

        $this->get(route('lessons.show', $lesson->id))
            ->assertOk()
            ->assertSee('worksheet.pdf')
            ->assertSee('application/pdf');

        $this->patch(route('admin.content.update', ['lessons', $lesson->id]), [
            'title' => $lesson->title,
            'topic' => $lesson->topic,
            'order_index' => $lesson->order_index,
            'is_published' => '1',
            'open_workspace' => '1',
            'remove_images' => $imagePaths,
            'remove_document' => '1',
        ])->assertRedirect(route('admin.lessons.workspace', $lesson->id));

        $updatedLesson = DB::table('lessons')->where('id', $lesson->id)->first();
        $this->assertSame('[]', $updatedLesson->images_json);
        $this->assertNull($updatedLesson->document_path);
        $this->assertNull($updatedLesson->document_name);
        Storage::disk('public')->assertMissing($imagePaths[0]);
        Storage::disk('public')->assertMissing($lesson->document_path);
    }

    public function test_admin_can_create_an_exam_then_manage_its_questions(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);

        $this->post(route('admin.content.store', 'exams'), [
            'title' => 'HSK1 kiểm tra',
            'description' => 'Bài kiểm tra mẫu',
            'hsk_level' => 'HSK1',
            'duration_minutes' => 30,
            'pass_score' => 60,
            'is_published' => '1',
        ])->assertRedirect();
        $examId = DB::table('exams')->where('title', 'HSK1 kiểm tra')->value('id');
        $this->get(route('admin.content', ['resource' => 'exams']))
            ->assertRedirect(route('admin.exams.index'));
        $this->get(route('admin.exams.index'))
            ->assertOk()
            ->assertSee('Bài thi thử')
            ->assertSee('HSK1 kiểm tra');

        $this->post(route('admin.content.store', 'questions'), [
            'exam_id' => $examId,
            'section' => 'VOCAB',
            'question_type' => 'MULTIPLE_CHOICE',
            'prompt' => '你好 có nghĩa là gì?',
            'options_json' => '["Xin chào","Tạm biệt"]',
            'correct_answer' => 'Xin chào',
            'points' => 1,
            'order_index' => 0,
        ])->assertRedirect();

        $this->assertDatabaseHas('questions', [
            'exam_id' => $examId,
            'prompt' => '你好 có nghĩa là gì?',
            'correct_answer' => 'Xin chào',
        ]);
    }

    public function test_admin_can_export_and_import_formatted_excel(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);
        DB::table('vocabularies')->insert([
            'hanzi' => '你好',
            'pinyin' => 'nǐ hǎo',
            'meaning' => '=1+1',
        ]);
        $this->get(route('admin.content', ['resource' => 'vocabularies']))
            ->assertOk()
            ->assertSee('Xuất Excel (.xlsx)')
            ->assertDontSee('Xuất CSV')
            ->assertSee('Nhập Excel (.xlsx)');
        $this->get('/admin/content/vocabularies/export/csv')->assertNotFound();

        $excelResponse = $this->get(route('admin.content.export', 'vocabularies'))
            ->assertOk()
            ->assertDownload('vocabularies.xlsx');
        $temporaryFile = tempnam(sys_get_temp_dir(), 'lms-export-');
        $this->assertNotFalse($temporaryFile);

        try {
            file_put_contents($temporaryFile, $excelResponse->streamedContent());
            $spreadsheet = IOFactory::load($temporaryFile);
            $sheet = $spreadsheet->getActiveSheet();

            $this->assertSame('Chữ Hán', $sheet->getCell('A1')->getValue());
            $this->assertSame('Pinyin', $sheet->getCell('B1')->getValue());
            $this->assertSame('Nghĩa', $sheet->getCell('C1')->getValue());
            $this->assertSame('Từ loại', $sheet->getCell('D1')->getValue());
            $this->assertSame('Ví dụ', $sheet->getCell('E1')->getValue());
            $this->assertSame('你好', $sheet->getCell('A2')->getValue());
            $this->assertSame('=1+1', $sheet->getCell('C2')->getValue());
            $this->assertSame('s', $sheet->getCell('C2')->getDataType());
            $this->assertSame('A2', $sheet->getFreezePane());
            $this->assertSame('A1:G2', $sheet->getAutoFilter()->getRange());
            $this->assertSame('2563EB', $sheet->getStyle('A1')->getFill()->getStartColor()->getRGB());
            $sheet->setCellValue('C2', 'Nghĩa đã sửa');
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save($temporaryFile);
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            $this->post(route('admin.content.import', 'vocabularies'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'vocabularies.csv',
                    file_get_contents($temporaryFile),
                ),
            ])->assertSessionHasErrors('file');

            $this->post(route('admin.content.import', 'vocabularies'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'vocabularies.xlsx',
                    file_get_contents($temporaryFile),
                ),
            ])->assertRedirect(route('admin.content', ['resource' => 'vocabularies']));
            $this->assertDatabaseHas('vocabularies', [
                'hanzi' => '你好',
                'pinyin' => 'nǐ hǎo',
                'meaning' => 'Nghĩa đã sửa',
                'lesson_id' => null,
            ]);
        } finally {
            if (isset($spreadsheet)) {
                $spreadsheet->disconnectWorksheets();
            }
            unlink($temporaryFile);
        }
    }

    public function test_vocabulary_import_accepts_a_simple_four_column_workbook(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin);
        $temporaryFile = tempnam(sys_get_temp_dir(), 'lms-vocab-import-');
        $this->assertNotFalse($temporaryFile);
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([
            ['Hán tự', 'Pinyin', 'Nghĩa', 'Ví dụ'],
            ['学习', 'xuéxí', 'Học tập', '我学习中文。'],
        ]);

        try {
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save($temporaryFile);
            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            $this->post(route('admin.content.import', 'vocabularies'), [
                'file' => UploadedFile::fake()->createWithContent(
                    'words.xlsx',
                    file_get_contents($temporaryFile),
                ),
            ])->assertRedirect(route('admin.content', ['resource' => 'vocabularies']));

            $this->assertDatabaseHas('vocabularies', [
                'hanzi' => '学习',
                'pinyin' => 'xuéxí',
                'meaning' => 'Học tập',
                'example_hanzi' => '我学习中文。',
                'part_of_speech' => null,
            ]);
        } finally {
            if (isset($spreadsheet)) {
                $spreadsheet->disconnectWorksheets();
            }
            unlink($temporaryFile);
        }
    }

    public function test_excel_upload_failure_reports_the_php_upload_error(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $temporaryFile = tempnam(sys_get_temp_dir(), 'lms-upload-error-');
        $this->assertNotFalse($temporaryFile);

        try {
            $file = new UploadedFile(
                $temporaryFile,
                'vocabularies.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                UPLOAD_ERR_CANT_WRITE,
                true,
            );

            $this->actingAs($admin)
                ->post(route('admin.content.import', 'vocabularies'), ['file' => $file])
                ->assertSessionHasErrors([
                    'file' => 'PHP không ghi được tệp vào thư mục tạm. Hãy kiểm tra quyền ghi của upload_tmp_dir.',
                ]);
        } finally {
            unlink($temporaryFile);
        }
    }

    public function test_admin_can_assign_user_role_and_active_state_and_login_is_recorded(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'full_name' => 'Learner Example',
            'username' => 'learner-example',
            'email' => 'learner@example.test',
            'password' => 'password-123',
            'role' => 'USER',
            'is_active' => '1',
        ])->assertRedirect(route('admin.users'));
        $learner = User::query()->where('email', 'learner@example.test')->firstOrFail();

        $this->put(route('admin.users.update', $learner), [
            'full_name' => $learner->full_name,
            'username' => $learner->username,
            'email' => $learner->email,
            'password' => '',
            'role' => 'ADMIN',
            'is_active' => '1',
        ])->assertRedirect(route('admin.users'));
        $this->assertDatabaseHas('users', ['id' => $learner->id, 'role' => 'ADMIN']);

        Auth::logout();
        $this->post('/login', ['email' => $learner->email, 'password' => 'password-123'])
            ->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('login_histories', ['user_id' => $learner->id]);
    }

    public function test_user_management_form_preserves_role_values_in_its_select_options(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);
        $response = $this->actingAs($admin)->get(route('admin.users'))->assertOk();

        $this->assertSame(
            1,
            preg_match('/<script\b[^>]*id="adminUserFieldConfig"[^>]*>(.*?)<\/script>/s', $response->getContent(), $matches),
        );
        $config = json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame(['USER' => 'USER', 'ADMIN' => 'ADMIN'], $config['fields']['role']['options']);
        $this->assertSame([
            ['value' => '1', 'label' => 'Đang hoạt động'],
            ['value' => '0', 'label' => 'Đã khóa'],
        ], $config['fields']['is_active']['options']);
    }

    public function test_inactive_accounts_cannot_log_in(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('login_histories', ['user_id' => $user->id]);
    }
}
