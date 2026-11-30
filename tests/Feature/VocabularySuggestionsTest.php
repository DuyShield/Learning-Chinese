<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class VocabularySuggestionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_focus_suggestions_return_a_bounded_list_and_filter_by_query(): void
    {
        for ($index = 1; $index <= 10; $index++) {
            DB::table('vocabularies')->insert([
                'hanzi' => '词'.$index,
                'pinyin' => 'cí'.$index,
                'meaning' => 'Từ số '.$index,
            ]);
        }

        $this->get(route('vocabulary.suggestions'))
            ->assertOk()
            ->assertJsonCount(8);

        $this->get(route('vocabulary.suggestions', ['q' => '词3']))
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.hanzi', '词3')
            ->assertJsonPath('0.meaning', 'Từ số 3');
    }

    public function test_guest_dictionary_filters_vocabulary_by_lesson_topic(): void
    {
        $familyLessonId = $this->createLesson('Chủ đề gia đình');
        $foodLessonId = $this->createLesson('Ẩm thực');

        DB::table('vocabularies')->insert([
            [
                'lesson_id' => $familyLessonId,
                'hanzi' => '爸爸',
                'pinyin' => 'bàba',
                'meaning' => 'bố',
                'hsk_level' => 'HSK1',
            ],
            [
                'lesson_id' => $foodLessonId,
                'hanzi' => '苹果',
                'pinyin' => 'píngguǒ',
                'meaning' => 'quả táo',
                'hsk_level' => 'HSK1',
            ],
            [
                'lesson_id' => $familyLessonId,
                'hanzi' => '姐姐',
                'pinyin' => 'jiějie',
                'meaning' => 'chị gái',
                'hsk_level' => 'HSK2',
            ],
        ]);

        $this->get(route('vocabulary.guest', [
            'q' => '',
            'topic' => 'Chủ đề gia đình',
            'level' => 'HSK1',
        ]))
            ->assertOk()
            ->assertSee('Chủ đề gia đình')
            ->assertSee('爸爸')
            ->assertDontSee('苹果')
            ->assertDontSee('姐姐')
            ->assertSee('name="topic"', false)
            ->assertSee('data-vocabulary-filter-form', false)
            ->assertDontSee('Lọc từ</button>', false)
            ->assertSee('data-vocabulary-detail', false)
            ->assertSee('data-topic="Chủ đề gia đình"', false)
            ->assertSee('id="guestVocabularyDetailDialog"', false)
            ->assertSee('data-speak-word', false)
            ->assertSee('data-speak-example', false);
    }

    private function createLesson(string $topic): int
    {
        return (int) DB::table('lessons')->insertGetId([
            'title' => $topic,
            'topic' => $topic,
            'hsk_level' => 'HSK1',
            'is_published' => true,
            'order_index' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
