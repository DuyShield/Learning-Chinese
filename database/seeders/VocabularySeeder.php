<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VocabularySeeder extends Seeder
{
    public function run(): void
    {
        $lessonTitles = [
            LessonSeeder::LESSON_1,
            'Bài 2: Gia đình',
            'Bài 3: Số đếm và thời gian',
            'Bài 4: Món ăn và gọi món',
            'Bài 5: Trường học',
        ];
        $lessonIds = DB::table('lessons')
            ->whereIn('title', $lessonTitles)
            ->pluck('id', 'title');
        if ($lessonIds->count() !== count($lessonTitles)) {
            throw new \RuntimeException('Vocabulary seeding requires all five published lesson records.');
        }
        $now = now();

        // [hanzi, pinyin, nghĩa, từ loại, ví dụ hanzi, ví dụ pinyin, ví dụ nghĩa]
        $words = [
            ['你', 'nǐ', 'bạn', 'đại từ', '你好吗？', 'Nǐ hǎo ma?', 'Bạn khỏe không?'],
            ['我', 'wǒ', 'tôi', 'đại từ', '我是学生。', 'Wǒ shì xuésheng.', 'Tôi là học sinh.'],
            ['是', 'shì', 'là', 'động từ', '他是老师。', 'Tā shì lǎoshī.', 'Anh ấy là giáo viên.'],
            ['不', 'bù', 'không', 'phó từ', '我不喝茶。', 'Wǒ bù hē chá.', 'Tôi không uống trà.'],
            ['好', 'hǎo', 'tốt, khỏe', 'tính từ', '这本书很好。', 'Zhè běn shū hěn hǎo.', 'Cuốn sách này rất hay.'],
            ['谢谢', 'xièxie', 'cảm ơn', 'động từ', '谢谢你。', 'Xièxie nǐ.', 'Cảm ơn bạn.'],
            ['再见', 'zàijiàn', 'tạm biệt', 'động từ', '再见，老师！', 'Zàijiàn, lǎoshī!', 'Tạm biệt thầy/cô!'],
            ['老师', 'lǎoshī', 'giáo viên', 'danh từ', '老师好！', 'Lǎoshī hǎo!', 'Chào thầy/cô!'],
            ['学生', 'xuésheng', 'học sinh', 'danh từ', '他是学生。', 'Tā shì xuésheng.', 'Anh ấy là học sinh.'],
            ['朋友', 'péngyou', 'bạn bè', 'danh từ', '他是我的朋友。', 'Tā shì wǒ de péngyou.', 'Anh ấy là bạn của tôi.'],
            ['喜欢', 'xǐhuan', 'thích', 'động từ', '我喜欢学习汉语。', 'Wǒ xǐhuan xuéxí hànyǔ.', 'Tôi thích học tiếng Trung.'],
            ['学习', 'xuéxí', 'học tập', 'động từ', '我学习汉语。', 'Wǒ xuéxí hànyǔ.', 'Tôi học tiếng Trung.'],
            ['汉语', 'hànyǔ', 'tiếng Trung', 'danh từ', '你说汉语吗？', 'Nǐ shuō hànyǔ ma?', 'Bạn nói tiếng Trung không?'],
            ['水', 'shuǐ', 'nước', 'danh từ', '我喝水。', 'Wǒ hē shuǐ.', 'Tôi uống nước.'],
            ['茶', 'chá', 'trà', 'danh từ', '请喝茶。', 'Qǐng hē chá.', 'Mời uống trà.'],
            ['吃', 'chī', 'ăn', 'động từ', '你吃饭了吗？', 'Nǐ chī fàn le ma?', 'Bạn ăn cơm chưa?'],
            ['喝', 'hē', 'uống', 'động từ', '我想喝茶。', 'Wǒ xiǎng hē chá.', 'Tôi muốn uống trà.'],
            ['爱', 'ài', 'yêu', 'động từ', '我爱我的家。', 'Wǒ ài wǒ de jiā.', 'Tôi yêu gia đình tôi.'],
            ['家', 'jiā', 'nhà, gia đình', 'danh từ', '我家有四个人。', 'Wǒ jiā yǒu sì ge rén.', 'Nhà tôi có bốn người.'],
            ['书', 'shū', 'sách', 'danh từ', '这是我的书。', 'Zhè shì wǒ de shū.', 'Đây là sách của tôi.'],
            ['他', 'tā', 'anh ấy', 'đại từ', '他是我的哥哥。', 'Tā shì wǒ de gēge.', 'Anh ấy là anh trai của tôi.'],
            ['她', 'tā', 'cô ấy', 'đại từ', '她是老师。', 'Tā shì lǎoshī.', 'Cô ấy là giáo viên.'],
            ['我们', 'wǒmen', 'chúng tôi, chúng ta', 'đại từ', '我们是朋友。', 'Wǒmen shì péngyou.', 'Chúng tôi là bạn bè.'],
            ['他们', 'tāmen', 'họ', 'đại từ', '他们在学校。', 'Tāmen zài xuéxiào.', 'Họ ở trường học.'],
            ['这', 'zhè', 'đây, này', 'đại từ', '这是我的杯子。', 'Zhè shì wǒ de bēizi.', 'Đây là chiếc cốc của tôi.'],
            ['那', 'nà', 'kia, đó', 'đại từ', '那是我的书。', 'Nà shì wǒ de shū.', 'Kia là sách của tôi.'],
            ['谁', 'shéi', 'ai', 'đại từ', '谁是王老师？', 'Shéi shì Wáng lǎoshī?', 'Ai là thầy Vương?'],
            ['什么', 'shénme', 'cái gì', 'đại từ', '你吃什么？', 'Nǐ chī shénme?', 'Bạn ăn gì?'],
            ['哪儿', 'nǎr', 'ở đâu', 'đại từ', '你家在哪儿？', 'Nǐ jiā zài nǎr?', 'Nhà bạn ở đâu?'],
            ['几', 'jǐ', 'mấy, bao nhiêu', 'đại từ', '你有几个朋友？', 'Nǐ yǒu jǐ ge péngyou?', 'Bạn có mấy người bạn?'],
            ['个', 'ge', 'cái, chiếc (lượng từ)', 'lượng từ', '我买一个苹果。', 'Wǒ mǎi yí ge píngguǒ.', 'Tôi mua một quả táo.'],
            ['本', 'běn', 'quyển (lượng từ)', 'lượng từ', '我有两本书。', 'Wǒ yǒu liǎng běn shū.', 'Tôi có hai quyển sách.'],
            ['岁', 'suì', 'tuổi', 'lượng từ', '我今年十八岁。', 'Wǒ jīnnián shíbā suì.', 'Năm nay tôi mười tám tuổi.'],
            ['年', 'nián', 'năm', 'danh từ', '我明年去北京。', 'Wǒ míngnián qù Běijīng.', 'Năm sau tôi đi Bắc Kinh.'],
            ['月', 'yuè', 'tháng', 'danh từ', '下个月我很忙。', 'Xià ge yuè wǒ hěn máng.', 'Tháng sau tôi rất bận.'],
            ['星期', 'xīngqī', 'tuần, thứ', 'danh từ', '今天星期一。', 'Jīntiān xīngqīyī.', 'Hôm nay là thứ Hai.'],
            ['昨天', 'zuótiān', 'hôm qua', 'danh từ', '昨天我去学校。', 'Zuótiān wǒ qù xuéxiào.', 'Hôm qua tôi đã đến trường.'],
            ['上午', 'shàngwǔ', 'buổi sáng', 'danh từ', '上午我学习汉语。', 'Shàngwǔ wǒ xuéxí hànyǔ.', 'Buổi sáng tôi học tiếng Trung.'],
            ['下午', 'xiàwǔ', 'buổi chiều', 'danh từ', '下午他去医院。', 'Xiàwǔ tā qù yīyuàn.', 'Buổi chiều anh ấy đến bệnh viện.'],
            ['晚上', 'wǎnshang', 'buổi tối', 'danh từ', '晚上我们在家。', 'Wǎnshang wǒmen zài jiā.', 'Buổi tối chúng tôi ở nhà.'],
            ['早上', 'zǎoshang', 'buổi sáng sớm', 'danh từ', '早上我喝牛奶。', 'Zǎoshang wǒ hē niúnǎi.', 'Buổi sáng sớm tôi uống sữa.'],
            ['分钟', 'fēnzhōng', 'phút', 'danh từ', '我等十分钟。', 'Wǒ děng shí fēnzhōng.', 'Tôi đợi mười phút.'],
            ['爸爸', 'bàba', 'bố, ba', 'danh từ', '爸爸在家。', 'Bàba zài jiā.', 'Bố ở nhà.'],
            ['妈妈', 'māma', 'mẹ', 'danh từ', '妈妈做饭。', 'Māma zuò fàn.', 'Mẹ nấu cơm.'],
            ['哥哥', 'gēge', 'anh trai', 'danh từ', '哥哥喜欢看书。', 'Gēge xǐhuan kàn shū.', 'Anh trai thích đọc sách.'],
            ['姐姐', 'jiějie', 'chị gái', 'danh từ', '姐姐是医生。', 'Jiějie shì yīshēng.', 'Chị gái là bác sĩ.'],
            ['弟弟', 'dìdi', 'em trai', 'danh từ', '弟弟有一只猫。', 'Dìdi yǒu yì zhī māo.', 'Em trai có một con mèo.'],
            ['妹妹', 'mèimei', 'em gái', 'danh từ', '妹妹有一只狗。', 'Mèimei yǒu yì zhī gǒu.', 'Em gái có một con chó.'],
            ['中国', 'zhōngguó', 'Trung Quốc', 'danh từ', '中国很大。', 'Zhōngguó hěn dà.', 'Trung Quốc rất rộng lớn.'],
            ['越南', 'yuènán', 'Việt Nam', 'danh từ', '越南的天气很热。', 'Yuènán de tiānqì hěn rè.', 'Thời tiết ở Việt Nam rất nóng.'],
            ['北京', 'běijīng', 'Bắc Kinh', 'danh từ', '北京有很多学校。', 'Běijīng yǒu hěn duō xuéxiào.', 'Bắc Kinh có nhiều trường học.'],
            ['学校', 'xuéxiào', 'trường học', 'danh từ', '学校有很多学生。', 'Xuéxiào yǒu hěn duō xuésheng.', 'Trường học có nhiều học sinh.'],
            ['医院', 'yīyuàn', 'bệnh viện', 'danh từ', '医院在哪儿？', 'Yīyuàn zài nǎr?', 'Bệnh viện ở đâu?'],
            ['医生', 'yīshēng', 'bác sĩ', 'danh từ', '医生工作很忙。', 'Yīshēng gōngzuò hěn máng.', 'Bác sĩ làm việc rất bận rộn.'],
            ['饭', 'fàn', 'cơm, bữa ăn', 'danh từ', '晚上我吃饭。', 'Wǎnshang wǒ chī fàn.', 'Buổi tối tôi ăn cơm.'],
            ['米饭', 'mǐfàn', 'cơm', 'danh từ', '我喜欢吃米饭。', 'Wǒ xǐhuan chī mǐfàn.', 'Tôi thích ăn cơm.'],
            ['水果', 'shuǐguǒ', 'trái cây', 'danh từ', '我喜欢吃水果。', 'Wǒ xǐhuan chī shuǐguǒ.', 'Tôi thích ăn trái cây.'],
            ['苹果', 'píngguǒ', 'quả táo', 'danh từ', '苹果很好吃。', 'Píngguǒ hěn hǎochī.', 'Táo rất ngon.'],
            ['鸡蛋', 'jīdàn', 'trứng gà', 'danh từ', '早上我吃鸡蛋。', 'Zǎoshang wǒ chī jīdàn.', 'Buổi sáng tôi ăn trứng.'],
            ['牛奶', 'niúnǎi', 'sữa bò', 'danh từ', '我喝一杯牛奶。', 'Wǒ hē yì bēi niúnǎi.', 'Tôi uống một cốc sữa.'],
            ['面包', 'miànbāo', 'bánh mì', 'danh từ', '我买了面包。', 'Wǒ mǎi le miànbāo.', 'Tôi đã mua bánh mì.'],
            ['杯子', 'bēizi', 'cái cốc', 'danh từ', '请给我一个杯子。', 'Qǐng gěi wǒ yí ge bēizi.', 'Làm ơn đưa cho tôi một cái cốc.'],
            ['猫', 'māo', 'con mèo', 'danh từ', '猫在椅子上。', 'Māo zài yǐzi shàng.', 'Con mèo ở trên ghế.'],
            ['狗', 'gǒu', 'con chó', 'danh từ', '狗很可爱。', 'Gǒu hěn kě\'ài.', 'Con chó rất đáng yêu.'],
            ['天气', 'tiānqì', 'thời tiết', 'danh từ', '今天天气很好。', 'Jīntiān tiānqì hěn hǎo.', 'Hôm nay thời tiết rất đẹp.'],
            ['下雨', 'xiàyǔ', 'mưa', 'động từ', '明天下雨。', 'Míngtiān xiàyǔ.', 'Ngày mai trời mưa.'],
            ['冷', 'lěng', 'lạnh', 'tính từ', '冬天很冷。', 'Dōngtiān hěn lěng.', 'Mùa đông rất lạnh.'],
            ['热', 'rè', 'nóng', 'tính từ', '夏天很热。', 'Xiàtiān hěn rè.', 'Mùa hè rất nóng.'],
            ['工作', 'gōngzuò', 'làm việc, công việc', 'động từ', '我在学校工作。', 'Wǒ zài xuéxiào gōngzuò.', 'Tôi làm việc ở trường học.'],
            ['休息', 'xiūxi', 'nghỉ ngơi', 'động từ', '星期天我在家休息。', 'Xīngqītiān wǒ zài jiā xiūxi.', 'Chủ nhật tôi nghỉ ngơi ở nhà.'],
        ];

        $rows = array_map(function (array $word) use ($lessonIds, $now): array {
            return [
                'lesson_id' => $lessonIds[$this->lessonTitleForWord($word[0])],
                'hanzi' => $word[0],
                'pinyin' => $word[1],
                'meaning' => $word[2],
                'part_of_speech' => $word[3],
                'hsk_level' => 'HSK1',
                'example_hanzi' => $word[4],
                'example_pinyin' => $word[5],
                'example_meaning' => $word[6],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $words);

        // Khóa (hanzi, pinyin) là khóa duy nhất, chạy seed nhiều lần không bị trùng
        DB::table('vocabularies')->upsert(
            $rows,
            ['hanzi', 'pinyin'],
            ['lesson_id', 'meaning', 'part_of_speech', 'hsk_level', 'example_hanzi', 'example_pinyin', 'example_meaning', 'updated_at']
        );
    }

    private function lessonTitleForWord(string $hanzi): string
    {
        if (\in_array($hanzi, ['爱', '家', '他', '她', '我们', '他们', '爸爸', '妈妈', '哥哥', '姐姐', '弟弟', '妹妹', '猫', '狗'], true)) {
            return 'Bài 2: Gia đình';
        }

        if (\in_array($hanzi, ['一', '三', '十', '今天', '明天', '点', '现在', '几', '岁', '年', '月', '星期', '昨天', '上午', '下午', '晚上', '早上', '分钟'], true)) {
            return 'Bài 3: Số đếm và thời gian';
        }

        if (\in_array($hanzi, ['水', '茶', '吃', '喝', '饭', '米饭', '水果', '苹果', '鸡蛋', '牛奶', '面包', '杯子'], true)) {
            return 'Bài 4: Món ăn và gọi món';
        }

        if (\in_array($hanzi, ['书', '老师', '学生', '学习', '汉语', '学校', '医院', '医生', '工作', '休息'], true)) {
            return 'Bài 5: Trường học';
        }

        return LessonSeeder::LESSON_1;
    }
}
