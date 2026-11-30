@props(['showTranslator' => auth()->check()])

<div class="global-search-modal" id="globalSearchModal" aria-hidden="true">
    <div class="global-search-backdrop" data-global-search-close></div>
    <section
        class="global-search-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="globalSearchTitle"
        tabindex="-1"
    >
        <div class="global-search-heading">
            <div>
                <h2 id="globalSearchTitle">Tra cứu tổng hợp</h2>
                <p data-global-search-description>Tìm từ vựng, ngữ pháp và câu ví dụ</p>
            </div>
            <button type="button" class="global-search-close" data-global-search-close aria-label="Đóng tìm kiếm">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>

        <div class="global-search-tabs" role="group" aria-label="Chế độ tra cứu">
            <button type="button" class="global-search-tab active" data-global-search-view="search" aria-pressed="true">
                <i class="fa-solid fa-magnifying-glass mr-1" aria-hidden="true"></i> Tìm kiếm
            </button>
            @if ($showTranslator)
                <button type="button" class="global-search-tab" data-global-search-view="translate" aria-pressed="false">
                    <i class="fa-solid fa-language mr-1" aria-hidden="true"></i> Dịch câu
                </button>
            @endif
        </div>

        <div class="global-search-panel global-search-search" data-global-search-panel="search">
            <form
                class="global-search-form"
                id="globalSearchForm"
                data-search-url="{{ route('search.index') }}"
                data-suggestions-url="{{ route('vocabulary.suggestions') }}"
                data-vocabulary-url="{{ auth()->check() ? route('vocabulary.user') : route('vocabulary.guest') }}"
                data-grammar-url="{{ route('grammar.user') }}"
                data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
                role="search"
            >
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input
                    type="search"
                    id="globalSearchInput"
                    name="q"
                    placeholder="Nhập từ vựng, ngữ pháp hoặc câu cần tìm..."
                    aria-label="Nội dung cần tìm"
                    maxlength="80"
                    autocomplete="off"
                >
                <button type="submit">Tìm kiếm</button>
            </form>

            <div class="global-search-filters" role="group" aria-label="Lọc loại kết quả">
                <button type="button" class="global-search-filter active" data-global-search-filter="all" aria-pressed="true">
                    Tất cả
                </button>
                <button type="button" class="global-search-filter" data-global-search-filter="vocabulary" aria-pressed="false">
                    Từ vựng
                </button>
                <button type="button" class="global-search-filter" data-global-search-filter="grammar" aria-pressed="false">
                    Ngữ pháp
                </button>
                <button type="button" class="global-search-filter" data-global-search-filter="sentences" aria-pressed="false">
                    Câu
                </button>
            </div>

            <p class="global-search-status" id="globalSearchStatus" role="status" aria-live="polite">
                Nhập từ khóa để tìm kiếm.
            </p>
            <div class="global-search-results" id="globalSearchResults"></div>
        </div>

        @if ($showTranslator)
            <div class="global-search-panel global-search-translate" data-global-search-panel="translate" hidden>
                <x-sentence-translator :compact="true" />
                <a href="{{ route('translation.index') }}" class="global-search-full-translation">
                    Mở trang dịch tài liệu và lịch sử
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        @endif
    </section>
</div>
