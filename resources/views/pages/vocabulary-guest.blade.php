<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tra từ tiếng Trung - Zimora</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7FAFF] font-sans text-[#111B2E] antialiased">
    <header class="border-b border-slate-200/80 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logoblue.png') }}" alt="" class="h-10">
                <span class="text-lg font-extrabold tracking-tight text-blue-500">Zimora</span>
            </a>
            <div class="flex items-center gap-2 sm:gap-3">
                @guest
                    <a href="{{ url('/login') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 sm:px-4">Đăng nhập</a>
                    <a href="{{ url('/register') }}" class="rounded-xl bg-blue-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#312E78]">Tạo tài khoản</a>
                @else
                    <a href="{{ url('/') }}" class="rounded-xl px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 sm:px-4">Về trang chủ</a>
                @endguest
            </div>
        </div>
    </header>

    <main>
        <section class="relative z-20 bg-[linear-gradient(135deg,#e9f5ff,#f0efff_58%,#fff5ed)]">
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -right-20 -top-32 h-96 w-96 rounded-full bg-blue-200/40 blur-3xl"></div>
            </div>
            <div class="relative mx-auto max-w-5xl px-5 py-14 text-center sm:px-8 sm:py-20">
                <span class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white/80 px-4 py-1.5 text-sm font-semibold text-blue-800">
                    <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                    Từ điển Trung - Việt
                </span>
                <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-5xl">Tra nghĩa, hiểu chữ <span class="text-blue-500">thật nhanh</span></h1>
                <p class="mx-auto mt-4 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">Tìm chữ Hán, pinyin hoặc nghĩa tiếng Việt để khám phá từ vựng và câu ví dụ.</p>

                <div class="relative mx-auto mt-8 max-w-3xl text-left" data-vocabulary-autocomplete>
                    <form action="{{ route('vocabulary.guest') }}" method="GET" class="flex w-full flex-col gap-2 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-indigo-900/5 focus-within:ring-4 focus-within:ring-indigo-100 sm:flex-row sm:items-center">
                        <div class="flex min-w-0 flex-1 items-center">
                            <svg class="ml-2 h-5 w-5 shrink-0 text-[#514CB2]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                            <input type="search" name="q" value="{{ $query }}" maxlength="80" autocomplete="off" aria-autocomplete="list" aria-controls="guestVocabularySuggestions" aria-expanded="false" placeholder="Ví dụ: 你好, nǐ hǎo, xin chào" aria-label="Từ cần tra"
                                data-vocabulary-input
                                data-suggestions-url="{{ route('vocabulary.suggestions') }}"
                                data-vocabulary-url="{{ auth()->check() ? route('vocabulary.user') : route('vocabulary.guest') }}"
                                data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
                                class="min-w-0 flex-1 bg-transparent px-2 py-3 text-sm outline-none placeholder:text-slate-400 sm:text-base">
                        </div>
                        @if ($selectedTopic !== '')
                            <input type="hidden" name="topic" value="{{ $selectedTopic }}">
                        @endif
                        @if ($selectedLevel !== '')
                            <input type="hidden" name="level" value="{{ $selectedLevel }}">
                        @endif
                        <button class="shrink-0 rounded-xl bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 sm:px-7">Tra từ</button>
                    </form>
                    <ul id="guestVocabularySuggestions" data-vocabulary-suggestions role="listbox" hidden class="absolute left-0 right-0 top-full z-[60] mt-2 max-h-80 space-y-1 overflow-y-auto rounded-xl border border-slate-200 bg-white p-1 shadow-xl"></ul>
                </div>

                <form action="{{ route('vocabulary.guest') }}" method="GET" data-vocabulary-filter-form class="mx-auto mt-4 grid max-w-3xl gap-3 rounded-2xl border border-blue-100 bg-white/80 p-4 text-left shadow-sm sm:grid-cols-2 sm:items-end">
                    <input type="hidden" name="q" value="{{ $query }}">
                    <label class="block text-sm font-semibold text-slate-700">
                        Chủ đề
                        <select name="topic" aria-label="Lọc từ vựng theo chủ đề" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Tất cả chủ đề</option>
                            @foreach ($topics as $topic)
                                <option value="{{ $topic }}" @selected($selectedTopic === $topic)>{{ $topic }}</option>
                            @endforeach
                            @if ($hasUnassignedWords)
                                <option value="__unassigned__" @selected($selectedTopic === '__unassigned__')>Chưa phân chủ đề</option>
                            @endif
                        </select>
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">
                        Trình độ HSK
                        <select name="level" aria-label="Lọc từ vựng theo trình độ HSK" class="mt-1.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 font-normal outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
                            <option value="">Tất cả trình độ</option>
                            @foreach ($hskLevels as $level)
                                <option value="{{ $level }}" @selected($selectedLevel === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </label>
                </form>

                @if ($query === '')
                    <p class="mt-5 text-sm text-slate-500">Thử tìm: <a href="{{ url('/tra-cuu?q=你好') }}" class="font-semibold text-blue-500 hover:underline">你好</a>, <a href="{{ url('/tra-cuu?q=xièxie') }}" class="font-semibold text-blue-500 hover:underline">xièxie</a>, <a href="{{ url('/tra-cuu?q=cảm ơn') }}" class="font-semibold text-blue-500 hover:underline">cảm ơn</a></p>
                @endif
            </div>
        </section>

        <section class="mx-auto max-w-5xl px-5 py-10 sm:px-8">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#514CB2]">{{ $query !== '' ? 'Kết quả tra cứu' : ($selectedTopic !== '' || $selectedLevel !== '' ? 'Từ vựng đã lọc' : 'Từ vựng phổ biến') }}</p>
                    <h2 class="mt-1 text-xl font-bold sm:text-2xl">{{ $query !== '' ? 'Tìm kiếm: “'.$query.'”' : ($selectedTopic !== '' ? ($selectedTopic === '__unassigned__' ? 'Chưa phân chủ đề' : $selectedTopic) : ($selectedLevel !== '' ? $selectedLevel : 'Khám phá từ vựng HSK')) }}</h2>
                </div>
                <span class="text-sm text-slate-500">{{ $results->total() }} kết quả</span>
            </div>

            @if ($results->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <span class="text-4xl"><x-icon name="find" /></span>
                    <h3 class="mt-4 text-lg font-bold">Chưa tìm thấy từ phù hợp</h3>
                    <p class="mt-2 text-sm text-slate-500">Thử một chữ Hán, pinyin hoặc nghĩa khác nhé.</p>
                </div>
            @else
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($results as $word)
                        <button
                            type="button"
                            class="w-full rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                            data-vocabulary-detail
                            data-hanzi="{{ $word->hanzi }}"
                            data-pinyin="{{ $word->pinyin }}"
                            data-meaning="{{ $word->meaning }}"
                            data-part-of-speech="{{ $word->part_of_speech }}"
                            data-hsk-level="{{ $word->hsk_level }}"
                            data-topic="{{ $word->topic }}"
                            data-example-hanzi="{{ $word->example_hanzi }}"
                            data-example-pinyin="{{ $word->example_pinyin }}"
                            data-example-meaning="{{ $word->example_meaning }}"
                            aria-haspopup="dialog"
                            aria-controls="guestVocabularyDetailDialog"
                            aria-label="Xem chi tiết từ {{ $word->hanzi }}"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-3xl font-bold text-[#3E3B8A]">{{ $word->hanzi }}</p>
                                    <p class="mt-1 text-sm font-medium text-slate-500">{{ $word->pinyin }}</p>
                                </div>
                                @if ($word->hsk_level)
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $word->hsk_level }}</span>
                                @endif
                            </div>
                            <p class="mt-4 text-base font-semibold">{{ $word->meaning }}</p>
                            @if ($word->part_of_speech)
                                <p class="mt-1 text-xs text-slate-400">{{ $word->part_of_speech }}</p>
                            @endif
                            @if ($word->example_hanzi)
                                <div class="mt-4 border-t border-slate-100 pt-3">
                                    <p class="text-sm font-medium">{{ $word->example_hanzi }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $word->example_pinyin }}</p>
                                    <p class="mt-1 text-sm text-slate-600">{{ $word->example_meaning }}</p>
                                </div>
                            @endif
                        </button>
                    @endforeach
                </div>
                <div class="mt-6">{{ $results->links() }}</div>
            @endif

            @guest
                <aside class="mt-10 flex flex-col gap-5 rounded-3xl bg-blue-500 p-6 text-white sm:flex-row sm:items-center sm:justify-between sm:p-8">
                    <div>
                        <p class="text-lg font-bold">Muốn lưu từ và theo dõi tiến độ?</p>
                        <p class="mt-1 text-sm text-white/70">Tạo tài khoản để xây dựng bộ từ vựng cá nhân và ôn tập mỗi ngày.</p>
                    </div>
                    <a href="{{ url('/register') }}" class="shrink-0 rounded-xl bg-white px-5 py-3 text-center text-sm font-bold text-blue-500 transition hover:bg-indigo-50">Bắt đầu miễn phí</a>
                </aside>
            @endguest
        </section>
    </main>

    <dialog id="guestVocabularyDetailDialog" class="vocabulary-detail-dialog m-auto w-11/12 max-w-xl rounded-3xl border-0 p-0 shadow-2xl">
        <div class="max-h-[90vh] overflow-y-auto rounded-3xl bg-white">
            <header class="flex items-start justify-between gap-4 border-b border-slate-100 px-6 py-5 sm:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-indigo-600">Chi tiết từ vựng</p>
                    <h2 id="guestVocabularyDetailHanzi" class="mt-2 text-4xl font-extrabold text-[#3E3B8A]"></h2>
                    <p id="guestVocabularyDetailPinyin" class="mt-1 text-lg font-medium text-slate-500"></p>
                </div>
                <form method="dialog">
                    <button type="submit" class="grid size-10 place-items-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-800" aria-label="Đóng chi tiết từ vựng">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </form>
            </header>
            <div class="space-y-5 px-6 py-6 sm:px-8">
                <section>
                    <h3 class="text-sm font-bold text-slate-500">Nghĩa</h3>
                    <p id="guestVocabularyDetailMeaning" class="mt-1 text-lg font-semibold text-slate-900"></p>
                    <p id="guestVocabularyDetailPartOfSpeech" class="mt-1 text-sm text-slate-500"></p>
                </section>
                <div class="flex flex-wrap gap-2">
                    <span id="guestVocabularyDetailHsk" class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700"></span>
                    <span id="guestVocabularyDetailTopic" class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700"></span>
                </div>
                <section id="guestVocabularyDetailExample" class="rounded-2xl bg-slate-50 p-4">
                    <h3 class="text-sm font-bold text-slate-500">Câu ví dụ</h3>
                    <p id="guestVocabularyDetailExampleHanzi" class="mt-2 text-lg font-semibold text-slate-900"></p>
                    <p id="guestVocabularyDetailExamplePinyin" class="mt-1 text-sm text-indigo-700"></p>
                    <p id="guestVocabularyDetailExampleMeaning" class="mt-1 text-sm text-slate-600"></p>
                </section>
                <div class="flex flex-wrap gap-3">
                    <button type="button" data-speak-word class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M11 5 6 9H3v6h3l5 4z" />
                            <path d="M15.5 8.5a5 5 0 0 1 0 7M19 5a10 10 0 0 1 0 14" />
                        </svg>
                        Nghe từ
                    </button>
                    <button type="button" data-speak-example class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 px-4 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">
                        <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M11 5 6 9H3v6h3l5 4z" />
                            <path d="M15.5 8.5a5 5 0 0 1 0 7M19 5a10 10 0 0 1 0 14" />
                        </svg>
                        Nghe câu ví dụ
                    </button>
                </div>
                <p id="guestVocabularySpeechStatus" class="min-h-5 text-sm text-slate-500" role="status" aria-live="polite"></p>
            </div>
        </div>
    </dialog>
</body>
</html>
