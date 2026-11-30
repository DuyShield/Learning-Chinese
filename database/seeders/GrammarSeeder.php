<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Ngữ pháp mẫu gắn với từng bài học HSK1.
 * Cần đã chạy migration của grammar_points và grammar_examples.
 */
class GrammarSeeder extends Seeder
{
    public function run(): void
    {
        $lessonId = DB::table('lessons')->where('title', LessonSeeder::LESSON_1)->value('id');
        if ($lessonId === null) {
            throw new \RuntimeException('Grammar seeding is missing the first lesson.');
        }
        $now = now();

        // [tiêu đề, cấu trúc, giải thích, lưu ý, ví dụ [hanzi, pinyin, nghĩa]]
        $points = [
            ['Câu chữ 是', 'A + 是 + B',
                'Dùng 是 để nối hai danh từ, giới thiệu hoặc khẳng định A là B.',
                'Với tính từ thường không dùng 是 mà dùng 很, ví dụ 他很高.',
                [
                    ['我是学生。', 'Wǒ shì xuésheng.', 'Tôi là học sinh.'],
                    ['他是老师。', 'Tā shì lǎoshī.', 'Anh ấy là giáo viên.'],
                    ['他是我的朋友。', 'Tā shì wǒ de péngyou.', 'Anh ấy là bạn của tôi.'],
                ]],
            ['Phủ định với 不', '不 + động từ / tính từ',
                'Đặt 不 trước động từ hoặc tính từ để phủ định. Với 是 thì nói 不是.',
                'Trước âm thanh 4, 不 đọc thành bú, ví dụ 不是 đọc là bú shì.',
                [
                    ['我不喝茶。', 'Wǒ bù hē chá.', 'Tôi không uống trà.'],
                    ['他不是老师。', 'Tā bú shì lǎoshī.', 'Anh ấy không phải giáo viên.'],
                    ['我不喜欢茶。', 'Wǒ bù xǐhuan chá.', 'Tôi không thích trà.'],
                ]],
            ['Câu hỏi với 吗', 'Câu trần thuật + 吗？',
                'Thêm 吗 vào cuối câu trần thuật để tạo câu hỏi có hoặc không.',
                'Không dùng 吗 cùng với các từ để hỏi như 什么, 谁, 哪儿.',
                [
                    ['你好吗？', 'Nǐ hǎo ma?', 'Bạn khỏe không?'],
                    ['你是学生吗？', 'Nǐ shì xuésheng ma?', 'Bạn là học sinh phải không?'],
                    ['你喝茶吗？', 'Nǐ hē chá ma?', 'Bạn có uống trà không?'],
                ]],
        ];

        $this->seedPoints((int) $lessonId, $points, $now);

        $additionalPoints = [
            'Bài 2: Gia đình' => [
                ['Nói sở hữu với 有', 'Chủ ngữ + 有 + danh từ',
                    'Dùng 有 để nói một người hoặc gia đình có ai, có thứ gì.',
                    'Dạng phủ định thường dùng 没有.',
                    [
                        ['我有一个弟弟。', 'Wǒ yǒu yí ge dìdi.', 'Tôi có một em trai.'],
                        ['我家有四个人。', 'Wǒ jiā yǒu sì ge rén.', 'Gia đình tôi có bốn người.'],
                    ]],
            ],
            'Bài 3: Số đếm và thời gian' => [
                ['Nói giờ với 点', 'Số + 点 (+ số + 分)',
                    'Dùng 点 sau số để nói giờ; thêm 分 để nói số phút.',
                    'Khi nói hai giờ, dùng 两点.',
                    [
                        ['现在八点。', 'Xiànzài bā diǎn.', 'Bây giờ là tám giờ.'],
                        ['我七点起床。', 'Wǒ qī diǎn qǐchuáng.', 'Tôi thức dậy lúc bảy giờ.'],
                    ]],
            ],
            'Bài 4: Món ăn và gọi món' => [
                ['Gọi món với 要', 'Chủ ngữ + 要 + số lượng + món ăn',
                    'Dùng 要 để gọi món hoặc nói mình muốn dùng món gì.',
                    'Lượng từ thường đặt giữa số đếm và món ăn.',
                    [
                        ['我要一杯茶。', 'Wǒ yào yì bēi chá.', 'Tôi muốn một tách trà.'],
                        ['我要两碗米饭。', 'Wǒ yào liǎng wǎn mǐfàn.', 'Tôi muốn hai bát cơm.'],
                    ]],
            ],
            'Bài 5: Trường học' => [
                ['Nói địa điểm với 在', 'Chủ ngữ + 在 + địa điểm + động từ',
                    'Đặt 在 trước địa điểm để nói hành động diễn ra ở đâu.',
                    '在 đứng trước địa điểm và động từ.',
                    [
                        ['我在学校学习。', 'Wǒ zài xuéxiào xuéxí.', 'Tôi học ở trường.'],
                        ['老师在教室。', 'Lǎoshī zài jiàoshì.', 'Thầy cô ở trong lớp học.'],
                    ]],
            ],
        ];

        foreach ($additionalPoints as $lessonTitle => $lessonPoints) {
            $additionalLessonId = DB::table('lessons')->where('title', $lessonTitle)->value('id');
            if ($additionalLessonId === null) {
                throw new \RuntimeException("Grammar seeding is missing lesson: {$lessonTitle}");
            }
            $this->seedPoints((int) $additionalLessonId, $lessonPoints, $now);
        }
    }

    private function seedPoints(int $lessonId, array $points, \Illuminate\Support\Carbon $now): void
    {
        foreach ($points as $i => [$title, $structure, $explanation, $note, $examples]) {
            $key = ['lesson_id' => $lessonId, 'title' => $title];

            DB::table('grammar_points')->updateOrInsert($key, [
                'structure' => $structure,
                'explanation' => $explanation,
                'note' => $note,
                'hsk_level' => 'HSK1',
                'order_index' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $pointId = DB::table('grammar_points')->where($key)->value('id');

            DB::table('grammar_examples')->where('grammar_point_id', $pointId)->delete();
            foreach ($examples as $j => [$hanzi, $pinyin, $meaning]) {
                DB::table('grammar_examples')->insert([
                    'grammar_point_id' => $pointId,
                    'hanzi' => $hanzi,
                    'pinyin' => $pinyin,
                    'meaning' => $meaning,
                    'order_index' => $j + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
