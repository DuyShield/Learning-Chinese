<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LessonExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $lessons = [
            LessonSeeder::LESSON_1 => [
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe và chọn câu chào được phát.', '你好！我叫王明。', ['你好！我叫王明。', '再见！我叫王明。', '谢谢！我叫王明。', '对不起！'], '你好！我叫王明。', '你好 là lời chào; 我叫王明 nghĩa là tôi tên Vương Minh.'],
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe câu hỏi về tên.', '你叫什么名字？', ['你叫什么名字？', '你是哪国人？', '你几岁？', '你好吗？'], '你叫什么名字？', 'Câu hỏi này có nghĩa là Bạn tên là gì?'],
                ['SPEAKING', 'SPEAK', 'Hãy chào và giới thiệu tên của bạn bằng tiếng Trung.', null, [], '你好！我叫……', 'Có thể mở đầu bằng 你好 rồi nói tên của mình.'],
                ['SPEAKING', 'SPEAK', 'Hãy hỏi tên người đối diện bằng tiếng Trung.', null, [], '你叫什么名字？', 'Luyện phát âm câu hỏi 你叫什么名字？'],
                ['READING', 'MULTIPLE_CHOICE', '王明是什么人？', '我叫王明。我是学生。', ['学生', '老师', '医生', '朋友'], '学生', 'Đoạn văn nói 我是学生 — tôi là học sinh.', 'Wǒ jiào Wáng Míng. Wǒ shì xuésheng.'],
                ['READING', 'MULTIPLE_CHOICE', '王明最后说了什么？', '小美说：“你好！”王明说：“再见！”', ['你好', '再见', '谢谢', '不客气'], '再见', 'Câu cuối là 再见 — tạm biệt.', 'Xiǎo Měi shuō: “Nǐ hǎo!” Wáng Míng shuō: “Zàijiàn!”'],
                ['WRITING', 'WRITE', 'Viết bằng chữ Hán: xin chào.', null, [], '你好', '你好 là cách chào hỏi thông dụng.'],
                ['WRITING', 'WRITE', 'Viết câu “Tôi tên là Lý Hoa” bằng tiếng Trung.', null, [], '我叫李华。', 'Cấu trúc giới thiệu tên: 我叫 + tên.'],
            ],
            'Bài 2: Gia đình' => [
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe và chọn thành viên gia đình được nhắc đến.', '这是我妈妈。', ['妈妈', '爸爸', '哥哥', '姐姐'], '妈妈', '妈妈 nghĩa là mẹ.'],
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe xem người nói có ai trong gia đình.', '我有一个弟弟。', ['一个弟弟', '一个姐姐', '两个哥哥', '一个妹妹'], '一个弟弟', '一个弟弟 nghĩa là một em trai.'],
                ['SPEAKING', 'SPEAK', 'Hãy giới thiệu mẹ của bạn bằng tiếng Trung.', null, [], '这是我妈妈。', '这是我妈妈 nghĩa là Đây là mẹ tôi.'],
                ['SPEAKING', 'SPEAK', 'Hãy nói “Tôi có một anh trai” bằng tiếng Trung.', null, [], '我有一个哥哥。', '我有一个哥哥 nghĩa là Tôi có một anh trai.'],
                ['READING', 'MULTIPLE_CHOICE', '我家有几个人？', '我家有四个人：爸爸、妈妈、姐姐和我。', ['三个人', '四个人', '五个人', '六个人'], '四个人', 'Đoạn văn cho biết gia đình có bốn người.', 'Wǒ jiā yǒu sì ge rén: bàba, māma, jiějie hé wǒ.'],
                ['READING', 'MULTIPLE_CHOICE', '她是谁？', '她是我姐姐。', ['妈妈', '妹妹', '姐姐', '老师'], '姐姐', '姐姐 nghĩa là chị gái.', 'Tā shì wǒ jiějie.'],
                ['WRITING', 'WRITE', 'Viết bằng chữ Hán: anh trai.', null, [], '哥哥', '哥哥 nghĩa là anh trai.'],
                ['WRITING', 'WRITE', 'Viết câu “Tôi có một em gái” bằng tiếng Trung.', null, [], '我有一个妹妹。', '我有一个妹妹 nghĩa là Tôi có một em gái.'],
            ],
            'Bài 3: Số đếm và thời gian' => [
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe và chọn giờ được nói đến.', '现在八点。', ['现在七点。', '现在八点。', '现在九点。', '现在十点。'], '现在八点。', '八点 là tám giờ.'],
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe và chọn thứ trong tuần.', '今天星期五。', ['星期一', '星期三', '星期五', '星期日'], '星期五', '星期五 là thứ Sáu.'],
                ['SPEAKING', 'SPEAK', 'Hãy hỏi người khác bây giờ là mấy giờ.', null, [], '现在几点？', '现在几点？ nghĩa là Bây giờ là mấy giờ?'],
                ['SPEAKING', 'SPEAK', 'Hãy nói “Bây giờ là tám giờ”.', null, [], '现在八点。', 'Có thể nói 现在八点 để trả lời.'],
                ['READING', 'MULTIPLE_CHOICE', '他几点起床？', '今天星期一。我早上七点起床。', ['六点', '七点', '八点', '九点'], '七点', '早上七点 nghĩa là bảy giờ sáng.', 'Jīntiān xīngqīyī. Wǒ zǎoshang qī diǎn qǐchuáng.'],
                ['READING', 'MULTIPLE_CHOICE', '今天星期几？', '今天星期二，我去学校。', ['星期一', '星期二', '星期四', '星期六'], '星期二', 'Câu đầu cho biết hôm nay là thứ Ba.', 'Jīntiān xīngqīèr, wǒ qù xuéxiào.'],
                ['WRITING', 'WRITE', 'Viết số ba bằng chữ Hán.', null, [], '三', '三 là số ba.'],
                ['WRITING', 'WRITE', 'Viết câu “Hôm nay là thứ Hai” bằng tiếng Trung.', null, [], '今天星期一。', '今天星期一 nghĩa là Hôm nay là thứ Hai.'],
            ],
            'Bài 4: Món ăn và gọi món' => [
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe và chọn đồ uống người nói muốn gọi.', '我要一杯水。', ['一杯茶', '一杯水', '一杯咖啡', '一杯牛奶'], '一杯水', '一杯水 nghĩa là một cốc nước.'],
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe món ăn người nói yêu thích.', '我喜欢吃苹果。', ['米饭', '面条', '苹果', '鸡蛋'], '苹果', '苹果 nghĩa là quả táo.'],
                ['SPEAKING', 'SPEAK', 'Hãy gọi một tách trà bằng tiếng Trung.', null, [], '我要一杯茶。', 'Cấu trúc gọi món: 我要 + món/đồ uống.'],
                ['SPEAKING', 'SPEAK', 'Hãy hỏi người khác muốn ăn gì.', null, [], '你想吃什么？', '你想吃什么？ nghĩa là Bạn muốn ăn gì?'],
                ['READING', 'MULTIPLE_CHOICE', '他喜欢吃什么？', '我喜欢吃米饭和苹果。我不喝咖啡。', ['米饭和苹果', '面条和茶', '鸡蛋和水', '咖啡和苹果'], '米饭和苹果', 'Đoạn văn nêu 米饭 và 苹果 là món yêu thích.', 'Wǒ xǐhuan chī mǐfàn hé píngguǒ. Wǒ bù hē kāfēi.'],
                ['READING', 'MULTIPLE_CHOICE', '他喝咖啡吗？', '我喜欢吃米饭和苹果。我不喝咖啡。', ['喝', '不喝', '不知道', '喝茶'], '不喝', '我不喝咖啡 nghĩa là Tôi không uống cà phê.', 'Wǒ xǐhuan chī mǐfàn hé píngguǒ. Wǒ bù hē kāfēi.'],
                ['WRITING', 'WRITE', 'Viết bằng chữ Hán: nước.', null, [], '水', '水 nghĩa là nước.'],
                ['WRITING', 'WRITE', 'Viết câu “Tôi muốn một tách trà” bằng tiếng Trung.', null, [], '我要一杯茶。', '一杯茶 nghĩa là một tách trà.'],
            ],
            'Bài 5: Trường học' => [
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe và chọn nơi có thầy giáo.', '老师在教室。', ['学校', '教室', '家', '商店'], '教室', '教室 nghĩa là phòng học.'],
                ['LISTENING', 'MULTIPLE_CHOICE', 'Nghe và chọn đồ vật được nhắc đến.', '这是我的书。', ['书', '水', '桌子', '笔'], '书', '书 nghĩa là sách.'],
                ['SPEAKING', 'SPEAK', 'Hãy nói “Tôi là học sinh” bằng tiếng Trung.', null, [], '我是学生。', '我是学生 nghĩa là Tôi là học sinh.'],
                ['SPEAKING', 'SPEAK', 'Hãy nói “Tôi học tiếng Trung ở trường”.', null, [], '我在学校学习汉语。', '学习汉语 nghĩa là học tiếng Trung.'],
                ['READING', 'MULTIPLE_CHOICE', '我在哪里学习汉语？', '我是学生。老师在学校。我在教室学习汉语。', ['学校', '教室', '家', '图书馆'], '教室', 'Đoạn văn nói người học ở 教室 — phòng học.', 'Wǒ shì xuésheng. Lǎoshī zài xuéxiào. Wǒ zài jiàoshì xuéxí Hànyǔ.'],
                ['READING', 'MULTIPLE_CHOICE', '谁在学校？', '老师在学校。我在教室学习汉语。', ['老师', '妈妈', '弟弟', '朋友'], '老师', '老师 nghĩa là giáo viên.', 'Lǎoshī zài xuéxiào. Wǒ zài jiàoshì xuéxí Hànyǔ.'],
                ['WRITING', 'WRITE', 'Viết câu “Tôi học tiếng Trung” bằng tiếng Trung.', null, [], '我学习汉语。', '我学习汉语 nghĩa là Tôi học tiếng Trung.'],
                ['WRITING', 'WRITE', 'Viết câu “Đây là sách của tôi” bằng tiếng Trung.', null, [], '这是我的书。', '这是我的书 nghĩa là Đây là sách của tôi.'],
            ],
        ];

        foreach ($lessons as $title => $exercises) {
            $lessonId = DB::table('lessons')->where('title', $title)->value('id');
            if ($lessonId === null) {
                throw new \RuntimeException("Lesson seed is missing: {$title}");
            }

            foreach ($exercises as $exerciseData) {
                [$skill, $type, $question, $passage, $options, $answer, $explanation] = $exerciseData;
                DB::table('exercises')->updateOrInsert(
                    [
                        'lesson_id' => $lessonId,
                        'skill' => $skill,
                        'question_text' => $question,
                    ],
                    [
                        'vocabulary_id' => null,
                        'exercise_type' => $type,
                        'hsk_level' => 'HSK1',
                        'passage' => $passage,
                        'passage_pinyin' => $exerciseData[7] ?? null,
                        'audio_url' => null,
                        'options_json' => $options === []
                            ? null
                            : json_encode($options, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                        'correct_answer' => $answer,
                        'explanation' => $explanation,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                );
            }
        }
    }
}
