<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->withoutExceptionHandling();

        $this->get('/')->assertStatus(200);
    }

    public function test_homepage_omits_registration_links_and_promotes_lessons(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertDontSee('href="' . url('/register') . '"', false)
            ->assertSee(route('lessons.index'), false)
            ->assertSee('Khám phá bài học')
            ->assertSee('Xem bài học')
            ->assertSee('w-full max-w-none items-center', false)
            ->assertSee('grid grid-cols-2 gap-3 md:flex md:flex-wrap', false)
            ->assertSee('data-global-search-open', false)
            ->assertSee('aria-label="Mở tìm kiếm tổng hợp"', false)
            ->assertSee('id="globalSearchModal"', false)
            ->assertSee(route('search.index'), false)
            ->assertSee('data-vocabulary-url="' . route('vocabulary.guest') . '"', false)
            ->assertSee('data-authenticated="false"', false)
            ->assertDontSee('data-global-search-view="translate"', false)
            ->assertSee('md:grid-cols-2', false);

        $html = $response->getContent();
        $menuPosition = strpos($html, 'id="site-nav-menu"');
        $this->assertNotFalse($menuPosition);
        $accountActionsPosition = strpos($html, 'mobile-account-actions', $menuPosition);
        $navigationLinkPosition = strpos($html, 'href="' . route('home') . '"', $menuPosition);
        $searchPosition = strpos($html, 'aria-label="Mở tìm kiếm tổng hợp"', $menuPosition);

        $this->assertNotFalse($accountActionsPosition);
        $this->assertNotFalse($navigationLinkPosition);
        $this->assertNotFalse($searchPosition);
        $this->assertLessThan($navigationLinkPosition, $accountActionsPosition);
        $this->assertLessThan($searchPosition, $accountActionsPosition);
    }

    public function test_registration_link_remains_available_outside_homepage(): void
    {
        $this->get('/bai-hoc')
            ->assertOk()
            ->assertSee('href="' . url('/register') . '"', false);
    }

    public function test_guest_can_use_the_search_modal_endpoint(): void
    {
        $this->getJson(route('search.index', ['q' => '你好']))
            ->assertOk()
            ->assertJsonStructure([
                'vocabularies',
                'grammarPoints',
                'vocabularySentences',
                'grammarSentences',
            ]);
    }
}
