<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }} theo chủ đề - Zimora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    @include('components.navbar')

    <main class="mx-auto max-w-6xl px-5 py-10 sm:px-6 lg:py-14">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-blue-600">
                    @if ($catalogMode === 'user_review')
                        Zimora · Tiến độ cá nhân
                    @elseif ($catalogMode === 'guest_review')
                        Zimora · Ôn tập tự do
                    @else
                        Zimora · Học theo chủ đề
                    @endif
                </p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $catalogMode === 'user_review' ? $pageTitle : $pageTitle.' tiếng Trung' }}</h1>
                <p class="mt-3 max-w-2xl text-slate-600">
                    @if ($catalogMode === 'user_review')
                        Tiếp tục luyện nghe, nói, đọc và viết; kết quả mỗi lượt được lưu vào tiến độ của bạn.
                    @elseif ($catalogMode === 'guest_review')
                        Làm thử đầy đủ các bài nghe, nói, đọc và viết mà không cần đăng nhập. Kết quả không được lưu.
                    @else
                        Chọn một bài để học nội dung mới và luyện đủ bốn kỹ năng.
                    @endif
                </p>
            </div>
            <a href="{{ route('home') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Về trang chủ</a>
        </div>

        @if ($catalogMode === 'user_review')
            <section class="mb-8 grid gap-3 sm:grid-cols-3" aria-label="Tổng quan tiến độ ôn tập">
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Bài đã luyện</p>
                    <p class="mt-2 text-3xl font-extrabold text-blue-700">{{ $reviewSummary['lessons'] }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Lượt luyện</p>
                    <p class="mt-2 text-3xl font-extrabold text-blue-700">{{ $reviewSummary['attempts'] }}</p>
                </article>
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Kỹ năng đã luyện</p>
                    <p class="mt-2 text-3xl font-extrabold text-blue-700">{{ $reviewSummary['skills'] }}/4</p>
                </article>
            </section>
        @elseif ($catalogMode === 'guest_review')
            <aside class="mb-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-blue-100 bg-blue-50 p-5">
                <p class="text-sm leading-6 text-blue-950">Bạn có thể làm toàn bộ bài luyện với tư cách khách. Đăng nhập để lưu và xem lại tiến độ cá nhân.</p>
                <a href="{{ route('login') }}" class="shrink-0 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-800">Đăng nhập để lưu tiến độ</a>
            </aside>
        @endif

        <form method="GET" action="{{ route($catalogRoute) }}" class="mb-8 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-[minmax(0,1fr)_12rem_12rem_auto]" data-auto-filter>
            <label class="text-sm font-semibold">Tìm bài học
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Tên bài hoặc chủ đề" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 font-normal">
            </label>
            <label class="text-sm font-semibold">Chủ đề
                <select name="topic" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 font-normal">
                    <option value="">Tất cả chủ đề</option>
                    @foreach ($topics as $topic)
                        <option value="{{ $topic }}" @selected(($filters['topic'] ?? '') === $topic)>{{ $topic }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm font-semibold">Cấp độ
                <select name="level" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 font-normal">
                    <option value="">Tất cả HSK</option>
                    @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                        <option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ $level }}</option>
                    @endforeach
                </select>
            </label>
            <noscript><button class="self-end rounded-xl bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-700">Lọc bài</button></noscript>
        </form>

        @if ($lessons->isEmpty())
            <section class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <h2 class="text-xl font-bold">Chưa tìm thấy bài học phù hợp</h2>
                <p class="mt-2 text-slate-600">Thử đổi chủ đề hoặc từ khóa tìm kiếm.</p>
            </section>
        @else
            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lessons as $lesson)
                    <article class="flex min-h-64 flex-col rounded-3xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $lesson->topic }}</span>
                            @if ($lesson->hsk_level)
                                <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700">{{ $lesson->hsk_level }}</span>
                            @endif
                        </div>
                        <h2 class="mt-4 text-xl font-bold">{{ $lesson->title }}</h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">{{ $lesson->description ?: 'Bài học gồm các phần luyện nghe, nói, đọc và viết.' }}</p>
                        @if ($catalogMode === 'user_review')
                            @php $lessonProgress = $progressByLesson->get($lesson->id, collect()); @endphp
                            <div class="mt-4 rounded-xl bg-slate-50 p-3">
                                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Tiến độ theo kỹ năng</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @foreach ($skills as $skill => $details)
                                        @php $skillProgress = $lessonProgress->get($skill); @endphp
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $skillProgress ? 'bg-emerald-100 text-emerald-800' : 'bg-white text-slate-500' }}">
                                            {{ $details['label'] }}:
                                            @if ($skillProgress)
                                                {{ $skillProgress['attempts'] }} lượt{{ $skillProgress['score'] !== null ? ' · '.number_format((float) $skillProgress['score'], 0). '%' : '' }}
                                            @else
                                                Chưa luyện
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="mt-5 flex items-center justify-between gap-3">
                            <span class="text-xs font-medium text-slate-500">{{ $lesson->exercise_count }} bài luyện tập</span>
                            <a href="{{ $catalogMode === 'user_review'
                                ? route('review.lesson.user', $lesson->id)
                                : ($catalogMode === 'guest_review'
                                    ? route('review.lesson', $lesson->id)
                                    : route('lessons.show', $lesson->id)) }}"
                                class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                                {{ $catalogMode === 'user_review' ? 'Ôn tiếp' : ($catalogMode === 'guest_review' ? 'Làm bài' : 'Vào học') }}
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </section>
            <div class="mt-8">{{ $lessons->links() }}</div>
        @endif
    </main>
    @include('components.footer')
</body>
</html>
