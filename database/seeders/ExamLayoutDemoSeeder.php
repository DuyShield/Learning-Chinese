<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamLayoutDemoSeeder extends Seeder
{
    private const TOPICS = [
        ['Chào hỏi', 'HSK1'],
        ['Gia đình', 'HSK1'],
        ['Ẩm thực', 'HSK1'],
        ['Trường học', 'HSK1'],
        ['Thời gian', 'HSK1'],
        ['Mua sắm', 'HSK2'],
        ['Du lịch', 'HSK2'],
        ['Giao thông', 'HSK2'],
        ['Sức khỏe', 'HSK2'],
        ['Công việc', 'HSK3'],
        ['Sinh hoạt hằng ngày', 'HSK3'],
        ['Môi trường', 'HSK3'],
        ['Văn hóa', 'HSK3'],
        ['Công nghệ', 'HSK4'],
        ['Giáo dục', 'HSK4'],
        ['Đời sống xã hội', 'HSK4'],
    ];

    private const SKILL_SETS = [
        ['LISTENING', 'READING'],
        ['SPEAKING', 'WRITING'],
        ['LISTENING', 'SPEAKING', 'READING'],
        ['LISTENING', 'SPEAKING', 'READING', 'WRITING'],
    ];

    public function run(): void
    {
        $now = now();
        $questionCount = 0;

        foreach (['PRACTICE' => 'Ôn tập mẫu', 'MOCK_TEST' => 'Thi thử mẫu'] as $examType => $label) {
            foreach (self::TOPICS as $index => [$topic, $hskLevel]) {
                $number = $index + 1;
                $title = sprintf('%s %02d - %s', $label, $number, $topic);
                $skills = self::SKILL_SETS[$index % count(self::SKILL_SETS)];

                DB::table('exams')->updateOrInsert(
                    ['title' => $title, 'exam_type' => $examType],
                    [
                        'description' => 'Dữ liệu mẫu để kiểm tra danh sách, bộ lọc và giao diện làm bài.',
                        'topic' => $topic,
                        'skills_json' => json_encode($skills, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                        'hsk_level' => $hskLevel,
                        'duration_minutes' => 10 + ($index % 5) * 5,
                        'pass_score' => 60,
                        'is_published' => true,
                        'created_by' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ],
                );

                $examId = (int) DB::table('exams')
                    ->where('title', $title)
                    ->where('exam_type', $examType)
                    ->value('id');
                if ($examId === 0) {
                    throw new \RuntimeException("Could not retrieve demo exam: {$title}");
                }

                foreach ($this->questions($topic, $skills) as $orderIndex => $question) {
                    DB::table('questions')->updateOrInsert(
                        ['exam_id' => $examId, 'order_index' => $orderIndex],
                        [
                            'section' => $question['section'],
                            'question_type' => $question['question_type'],
                            'passage' => $question['passage'],
                            'prompt' => $question['prompt'],
                            'audio_url' => null,
                            'options_json' => $question['options'] === []
                                ? null
                                : json_encode($question['options'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                            'correct_answer' => $question['correct_answer'],
                            'points' => 1,
                            'order_index' => $orderIndex,
                        ],
                    );
                    $questionCount++;
                }
            }
        }

        $this->command?->info(sprintf(
            'Đã tạo/cập nhật %d bài mẫu và %d câu hỏi cho Ôn tập và Luyện thi.',
            count(self::TOPICS) * 2,
            $questionCount,
        ));
    }

    private function questions(string $topic, array $skills): array
    {
        $questions = [
            [
                'section' => 'LISTENING',
                'question_type' => 'MULTIPLE_CHOICE',
                'passage' => null,
                'prompt' => 'Nghe câu mẫu “你好！我叫小明。” rồi chọn lời chào phù hợp.',
                'options' => ['你好。', '再见。', '谢谢。', '对不起。'],
                'correct_answer' => '你好。',
            ],
            [
                'section' => 'SPEAKING',
                'question_type' => 'SPEAKING',
                'passage' => null,
                'prompt' => "Hãy nói một câu tiếng Trung về chủ đề {$topic}.",
                'options' => [],
                'correct_answer' => '我喜欢学习中文。',
            ],
            [
                'section' => 'READING',
                'question_type' => 'MULTI_SELECT',
                'passage' => '小明每天学习中文。周末，他和朋友去图书馆。',
                'prompt' => 'Chọn tất cả nhận định đúng theo đoạn văn.',
                'options' => ['小明每天学习中文。', '小明周末去图书馆。', '小明是老师。'],
                'correct_answer' => json_encode(
                    ['小明每天学习中文。', '小明周末去图书馆。'],
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
                ),
            ],
            [
                'section' => 'WRITING',
                'question_type' => 'TRANSLATION',
                'passage' => null,
                'prompt' => 'Dịch sang tiếng Trung: Tôi học tiếng Trung mỗi ngày.',
                'options' => [],
                'correct_answer' => '我每天学习中文。',
            ],
        ];

        return array_values(array_filter(
            $questions,
            static fn (array $question): bool => \in_array($question['section'], $skills, true),
        ));
    }
}
