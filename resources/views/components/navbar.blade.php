<nav class="site-navbar sticky top-0 z-50 border-b border-blue-100 bg-white/95 backdrop-blur" aria-label="Điều hướng chính">
        <div class="site-navbar-inner relative mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-3 gap-y-2 px-4 py-2 sm:gap-3 sm:px-6 sm:py-3 lg:flex-nowrap">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex min-w-0 shrink items-center gap-2 sm:gap-3">
                <img src="{{ asset('images/logoblue.png') }}" alt="" class="h-10 w-14 shrink-0 object-contain sm:h-12 sm:w-16">
                <span class="hidden h-6 w-px bg-blue-200 sm:block"></span>
                <span class="inline-flex min-w-0 items-baseline gap-1 text-[13px] tracking-wide sm:gap-1.5 sm:text-base lg:text-lg">
                    <span class="font-bold text-blue-700">Learning with</span>
                    <span class="font-extrabold tracking-tight text-slate-900">Zimora</span>
                </span>
            </a>

            {{-- Nút mở menu trên mobile và tablet --}}
            <input type="checkbox" id="nav-toggle" class="peer sr-only" aria-controls="site-nav-menu" aria-label="Menu điều hướng">
            <label for="nav-toggle" aria-label="Mở hoặc đóng menu"
                class="flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-xl text-2xl leading-none text-blue-800 transition hover:bg-blue-50 peer-focus-visible:outline-2 peer-focus-visible:outline-blue-600 lg:hidden">
                <i class="fa-solid fa-bars" aria-hidden="true"></i>
            </label>

            <div id="site-nav-menu" class="mobile-nav-panel absolute left-0 right-0 top-full z-50 order-3 hidden w-full flex-col gap-3 overflow-y-auto border-t border-blue-100 bg-white px-4 py-4 shadow-xl peer-checked:flex sm:px-6 lg:static lg:order-none lg:flex lg:h-auto lg:max-h-none lg:w-auto lg:flex-1 lg:flex-row lg:items-center lg:justify-end lg:gap-4 lg:overflow-visible lg:border-0 lg:bg-transparent lg:p-0 lg:shadow-none">
                {{-- Nút tài khoản --}}
                @auth
                    <div class="site-nav-account mobile-account-actions flex w-full flex-col items-center justify-center gap-2 lg:order-last lg:w-auto lg:flex-row">
                        <a href="{{ route('dashboard') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-5 py-3 text-center text-sm font-semibold text-blue-700 hover:bg-blue-100 lg:w-auto lg:rounded-lg lg:border-blue-200 lg:bg-white lg:px-4 lg:py-2">
                            <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                            Bảng học tập
                        </a>
                        <form action="{{ url('/logout') }}" method="POST" class="w-full lg:w-auto">
                            @csrf
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 lg:w-auto lg:rounded-lg lg:py-2">
                                <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                                Đăng xuất
                            </button>
                        </form>
                    </div>
                @else
                    <div class="site-nav-account mobile-account-actions flex w-full flex-col items-center justify-center gap-2 lg:order-last lg:w-auto lg:flex-row">
                        <a href="{{ url('/login') }}"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-5 py-3 text-center text-sm font-semibold text-blue-700 transition hover:bg-blue-100 lg:w-auto lg:rounded-lg lg:bg-transparent lg:px-4 lg:py-2">
                            <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>
                            Đăng nhập
                        </a>
                        @unless (request()->routeIs('home'))
                            <a href="{{ url('/register') }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-blue-700 lg:w-auto lg:rounded-lg lg:py-2">
                                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                                Đăng ký
                            </a>
                        @endunless
                    </div>
                @endauth

                <div class="site-nav-links flex flex-col gap-1 text-sm font-semibold text-slate-700 lg:flex-row lg:flex-wrap lg:items-center lg:gap-2">
                    <a href="{{ route('home') }}" @class(['site-nav-link flex min-h-11 w-full items-center gap-3 rounded-xl px-3 py-2 lg:hidden', 'bg-blue-50 text-blue-700' => request()->routeIs('home'), 'hover:bg-blue-50' => ! request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif>
                        <i class="fa-solid fa-house w-5 text-center" aria-hidden="true"></i>
                        <span>Trang chủ</span>
                    </a>
                    <a href="{{ route('lessons.index') }}" @class(['site-nav-link flex min-h-11 w-full items-center gap-3 rounded-xl px-3 py-2 lg:w-auto lg:gap-2', 'bg-blue-50 text-blue-700' => request()->routeIs('lessons.*'), 'hover:bg-blue-50' => ! request()->routeIs('lessons.*')]) @if (request()->routeIs('lessons.*')) aria-current="page" @endif>
                        <i class="fa-solid fa-book-open w-5 text-center lg:hidden" aria-hidden="true"></i>
                        <span>Bài học</span>
                    </a>
                    <a href="{{ auth()->check() ? route('review.user') : route('review.index') }}" @class(['site-nav-link flex min-h-11 w-full items-center gap-3 rounded-xl px-3 py-2 lg:w-auto lg:gap-2', 'bg-blue-50 text-blue-700' => request()->routeIs('review.*'), 'hover:bg-blue-50' => ! request()->routeIs('review.*')]) @if (request()->routeIs('review.*')) aria-current="page" @endif>
                        <i class="fa-solid fa-brain w-5 text-center lg:hidden" aria-hidden="true"></i>
                        <span>Ôn tập</span>
                    </a>
                </div>
                {{-- Search box --}}
                <div class="site-nav-search relative w-full lg:ml-2 lg:w-64 xl:w-80">
                    @if (request()->routeIs('home'))
                        <button
                            type="button"
                            data-global-search-open
                            aria-label="Mở tìm kiếm tổng hợp"
                            aria-haspopup="dialog"
                            aria-controls="globalSearchModal"
                            class="flex min-h-11 w-full items-center gap-2 rounded-xl border border-blue-200 bg-white px-3.5 text-left text-sm text-slate-500 transition hover:border-blue-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >
                            <i class="fa-solid fa-magnifying-glass text-blue-500" aria-hidden="true"></i>
                            <span class="truncate">Tìm từ vựng, pinyin, nghĩa...</span>
                        </button>
                    @else
                        <div data-vocabulary-autocomplete>
                            <form action="{{ route('vocabulary.guest') }}" method="GET" class="relative flex w-full items-center">
                                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 text-sm text-blue-500" aria-hidden="true"></i>

                                <input
                                    type="search"
                                    name="q"
                                    value="{{ request('q') }}"
                                    maxlength="80"
                                    autocomplete="off"
                                    aria-autocomplete="list"
                                    aria-controls="navbarVocabularySuggestions"
                                    aria-expanded="false"
                                    placeholder="Tìm từ vựng, pinyin, nghĩa..."
                                    data-vocabulary-input
                                    data-suggestions-url="{{ route('vocabulary.suggestions') }}"
                                    data-vocabulary-url="{{ auth()->check() ? route('vocabulary.user') : route('vocabulary.guest') }}"
                                    data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
                                    class="w-full rounded-xl border border-blue-200 bg-white py-2.5 pl-9 pr-3.5 text-sm text-slate-800 placeholder-slate-400 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100" />
                            </form>
                            <ul id="navbarVocabularySuggestions" data-vocabulary-suggestions role="listbox" hidden class="absolute left-0 right-0 top-full z-[60] mt-2 max-h-80 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl"></ul>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </nav>