<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LessonSeeder extends Seeder
{
    /** Các seeder khác tìm bài học theo tiêu đề này, nên dùng chung một hằng số. */
    public const LESSON_1 = 'Bài 1: Chào hỏi và giới thiệu';

    public function run(): void
    {
        $now = now();

        $lessons = [
            [
                'title' => self::LESSON_1,
                'topic' => 'Chào hỏi',
                'description' => 'Chào hỏi, hỏi tên và giới thiệu bản thân bằng những câu giao tiếp đầu tiên.',
                'order_index' => 1,
                'content' => "你好！Nǐ hǎo! — Xin chào!\n我叫…… Wǒ jiào… — Tôi tên là…\n你叫什么名字？Nǐ jiào shénme míngzi? — Bạn tên là gì?",
            ],
            [
                'title' => 'Bài 2: Gia đình',
                'topic' => 'Gia đình',
                'description' => 'Gọi tên các thành viên trong gia đình và giới thiệu người thân.',
                'order_index' => 2,
                'content' => "爸爸 bàba — bố\n妈妈 māma — mẹ\n哥哥 gēge — anh trai\n姐姐 jiějie — chị gái",
            ],
            [
                'title' => 'Bài 3: Số đếm và thời gian',
                'topic' => 'Số đếm và thời gian',
                'description' => 'Ôn số đếm, thứ trong tuần và cách hỏi giờ đơn giản.',
                'order_index' => 3,
                'content' => "一、二、三 — một, hai, ba\n今天星期几？Jīntiān xīngqī jǐ? — Hôm nay là thứ mấy?\n现在几点？Xiànzài jǐ diǎn? — Bây giờ là mấy giờ?",
            ],
            [
                'title' => 'Bài 4: Món ăn và gọi món',
                'topic' => 'Ẩm thực',
                'description' => 'Nói về món ăn yêu thích và gọi đồ uống, món ăn cơ bản.',
                'order_index' => 4,
                'content' => "水 shuǐ — nước\n茶 chá — trà\n米饭 mǐfàn — cơm\n我要一杯茶。Wǒ yào yì bēi chá. — Tôi muốn một tách trà.",
            ],
            [
                'title' => 'Bài 5: Trường học',
                'topic' => 'Trường học',
                'description' => 'Từ vựng và câu giao tiếp về lớp học, thầy cô và việc học.',
                'order_index' => 5,
                'content' => "学生 xuésheng — học sinh\n老师 lǎoshī — giáo viên\n学校 xuéxiào — trường học\n教室 jiàoshì — phòng học",
            ],
        ];

        foreach ($lessons as $lesson) {
            DB::table('lessons')->updateOrInsert(
                ['title' => $lesson['title']],
                [
                    ...$lesson,
                    'hsk_level' => 'HSK1',
                    'is_published' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            );
        }
    }
}
