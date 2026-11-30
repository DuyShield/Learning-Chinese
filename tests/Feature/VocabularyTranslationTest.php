<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VocabularyTranslationTest extends TestCase
{
    use RefreshDatabase;

    public function test_vocabulary_page_displays_the_sentence_translator(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('vocabulary.user'))
            ->assertOk()
            ->assertSee('Dịch câu Trung - Việt')
            ->assertSee(route('vocabulary.translate'))
            ->assertSee('data-global-search-view="translate"', false)
            ->assertSee('Đổi chiều dịch')
            ->assertSee('Phiên âm pinyin')
            ->assertSee('Sẵn sàng dịch.');
    }

    public function test_authenticated_user_can_translate_a_sentence_with_mymemory(): void
    {
        Http::fake([
            'api.mymemory.translated.net/*' => Http::response([
                'responseStatus' => 200,
                'responseData' => [
                    'translatedText' => 'Tôi đang học tiếng Trung.',
                ],
            ]),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('vocabulary.translate'), ['sentence' => '我正在学习中文。']);

        $response->assertOk()->assertExactJson([
            'translation' => 'Tôi đang học tiếng Trung.',
            'pinyin' => null,
        ]);
        Http::assertSent(function (ClientRequest $request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return $request->method() === 'GET'
                && ($query['q'] ?? null) === '我正在学习中文。'
                && ($query['langpair'] ?? null) === 'zh|vi'
                && ($query['mt'] ?? null) === '1';
        });
    }

    public function test_translation_rejects_sentences_over_mymemory_byte_limit(): void
    {
        Http::fake();

        $this->actingAs(User::factory()->create())
            ->postJson(route('vocabulary.translate'), ['sentence' => str_repeat('中', 167)])
            ->assertStatus(422)
            ->assertJsonPath('message', 'MyMemory chỉ nhận tối đa 500 byte cho mỗi câu. Hãy rút gọn nội dung rồi thử lại.');

        Http::assertNothingSent();
    }

    public function test_authenticated_user_can_translate_vietnamese_to_chinese(): void
    {
        Http::fake([
            'api.mymemory.translated.net/*' => Http::response([
                'responseStatus' => 200,
                'responseData' => [
                    'translatedText' => '你好',
                ],
            ]),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->postJson(route('vocabulary.translate'), [
                'sentence' => 'Xin chào',
                'source' => 'vi',
                'target' => 'zh-CN',
            ]);

        $response->assertOk()->assertExactJson([
            'translation' => '你好',
            'pinyin' => 'Nǐ hǎo',
        ]);
        Http::assertSent(function (ClientRequest $request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return ($query['langpair'] ?? null) === 'vi|zh';
        });
    }

    public function test_translation_rejects_mismatched_language_directions(): void
    {
        Http::fake();

        $this->actingAs(User::factory()->create())
            ->postJson(route('vocabulary.translate'), [
                'sentence' => '你好',
                'source' => 'zh-CN',
                'target' => 'zh-CN',
            ])
            ->assertStatus(422)
            ->assertJsonPath('message', 'Cặp ngôn ngữ dịch không được hỗ trợ.');

        Http::assertNothingSent();
    }

    public function test_translation_reports_provider_failures_without_hiding_them(): void
    {
        Http::fake([
            'api.mymemory.translated.net/*' => Http::response([], 429),
        ]);

        $this->actingAs(User::factory()->create())
            ->postJson(route('vocabulary.translate'), ['sentence' => '你好'])
            ->assertStatus(429)
            ->assertJsonPath('message', 'Dịch vụ dịch đang giới hạn yêu cầu. Vui lòng thử lại sau.');
    }

    public function test_guests_cannot_use_the_translation_endpoint(): void
    {
        $this->postJson(route('vocabulary.translate'), ['sentence' => '你好'])
            ->assertUnauthorized();
    }
}
