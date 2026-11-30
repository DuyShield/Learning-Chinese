<?php

namespace Tests\Feature;

use App\Models\TranslationHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TranslationPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_translation_page_is_available_to_signed_in_users(): void
    {
        $user = User::factory()->create();
        TranslationHistory::query()->create([
            'user_id' => $user->id,
            'source_language' => 'vi',
            'target_language' => 'zh-CN',
            'source_text' => 'Xin chào',
            'translated_text' => '你好',
        ]);

        $this->actingAs($user)
            ->get(route('translation.index'))
            ->assertOk()
            ->assertSee('Dịch nội dung')
            ->assertSee('Chọn ảnh hoặc tài liệu')
            ->assertSee('Nhập nội dung để dịch tự động.')
            ->assertSee('translation-result-panel', false)
            ->assertDontSee('data-translation-submit', false)
            ->assertSee('Lịch sử dịch')
            ->assertSee('Phiên âm pinyin')
            ->assertSee('Nǐ hǎo')
            ->assertSee('image/png,image/jpeg,image/webp,.pdf,.docx,.txt');
    }

    public function test_long_text_is_split_for_mymemory_and_saved_to_private_history(): void
    {
        $user = User::factory()->create();
        Http::fake([
            'api.mymemory.translated.net/*' => Http::response([
                'responseStatus' => 200,
                'responseData' => ['translatedText' => 'Đã dịch.'],
            ]),
        ]);

        $sourceText = str_repeat('中', 167);
        $response = $this->actingAs($user)
            ->postJson(route('translation.translate'), [
                'text' => $sourceText,
                'source' => 'zh-CN',
                'target' => 'vi',
                'file_name' => 'lesson.txt',
            ]);

        $response->assertOk()
            ->assertJsonPath('translation', 'Đã dịch.Đã dịch.')
            ->assertJsonPath('history.file_name', 'lesson.txt');
        $this->assertDatabaseHas('translation_histories', [
            'user_id' => $user->id,
            'source_text' => $sourceText,
            'source_file_name' => 'lesson.txt',
        ]);
        Http::assertSentCount(2);
        Http::assertSent(function (ClientRequest $request): bool {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            return ($query['langpair'] ?? null) === 'zh|vi';
        });
    }

    public function test_chinese_translations_include_and_save_pinyin(): void
    {
        $user = User::factory()->create();
        Http::fake([
            'api.mymemory.translated.net/*' => Http::response([
                'responseStatus' => 200,
                'responseData' => ['translatedText' => '你好，世界。'],
            ]),
        ]);

        $this->actingAs($user)
            ->postJson(route('translation.translate'), [
                'text' => 'Xin chào thế giới.',
                'source' => 'vi',
                'target' => 'zh-CN',
            ])
            ->assertOk()
            ->assertJsonPath('translation', '你好，世界。')
            ->assertJsonPath('pinyin', 'Nǐ hǎo， shì jiè.')
            ->assertJsonPath('history.pinyin', 'Nǐ hǎo， shì jiè.');

        $this->assertDatabaseHas('translation_histories', [
            'user_id' => $user->id,
            'translated_text' => '你好，世界。',
            'translated_pinyin' => 'Nǐ hǎo， shì jiè.',
        ]);
    }

    public function test_text_over_byte_limit_is_rejected_without_calling_provider(): void
    {
        Http::fake();

        $this->actingAs(User::factory()->create())
            ->postJson(route('translation.translate'), [
                'text' => str_repeat('中', 1667),
                'source' => 'zh-CN',
                'target' => 'vi',
            ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'Nội dung dịch không được vượt quá 5.000 byte. Hãy chia tài liệu thành phần nhỏ hơn.');

        Http::assertNothingSent();
    }

    public function test_translation_history_is_private_and_can_only_be_deleted_by_its_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $history = TranslationHistory::query()->create([
            'user_id' => $owner->id,
            'source_language' => 'zh-CN',
            'target_language' => 'vi',
            'source_text' => '私密内容',
            'translated_text' => 'Nội dung riêng tư',
        ]);

        $this->actingAs($otherUser)
            ->get(route('translation.index'))
            ->assertOk()
            ->assertDontSee('私密内容');

        $this->actingAs($owner)
            ->get(route('translation.index'))
            ->assertOk()
            ->assertSee('私密内容');

        $this->actingAs($otherUser)
            ->delete(route('translation.history.destroy', $history))
            ->assertNotFound();

        $this->assertDatabaseHas('translation_histories', ['id' => $history->id]);

        $this->actingAs($owner)
            ->delete(route('translation.history.destroy', $history))
            ->assertRedirect();

        $this->assertDatabaseMissing('translation_histories', ['id' => $history->id]);
    }

    public function test_guests_cannot_open_translation_page_or_translate_text(): void
    {
        $this->get(route('translation.index'))->assertRedirect(route('login'));
        $this->postJson(route('translation.translate'), [
            'text' => '你好',
            'source' => 'zh-CN',
            'target' => 'vi',
        ])->assertUnauthorized();
    }
}
