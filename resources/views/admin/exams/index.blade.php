<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ôn tập và thi thử - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js', 'resources/js/exams.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="admin" />
    <main class="main">
        <x-navbar-user title="Ôn tập và thi thử" subtitle="Tạo bài theo kỹ năng rồi thêm nhiều dạng câu hỏi trong từng bài" icon="fa-file-circle-check" />
        <div class="content admin-workspace">
            @include('admin._navigation')

            @if (session('status'))
                <p class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <section class="card p-5 sm:p-7">
                <div class="mb-5">
                    <h2 class="text-xl font-bold">Tạo bài mới</h2>
                    <p class="mt-1 text-sm text-muted">Chọn ôn tập hoặc thi thử. Sau khi tạo, bạn có thể thêm bao nhiêu câu hỏi tùy ý.</p>
                </div>
                <form method="POST" action="{{ route('admin.exams.store') }}" class="grid gap-4 md:grid-cols-2">
                    @csrf
                    <fieldset class="md:col-span-2">
                        <legend class="mb-2 text-sm font-semibold">Loại bài</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-4 has-[:checked]:border-primary has-[:checked]:bg-primary-light">
                                <input type="radio" name="exam_type" value="PRACTICE" @checked(old('exam_type', 'PRACTICE') === 'PRACTICE') class="mt-1 size-4 accent-primary">
                                <span><span class="block font-bold">Bài ôn tập</span><span class="mt-1 block text-xs font-normal text-muted">Luyện kiến thức và kỹ năng theo từng câu.</span></span>
                            </label>
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-4 has-[:checked]:border-primary has-[:checked]:bg-primary-light">
                                <input type="radio" name="exam_type" value="MOCK_TEST" @checked(old('exam_type', 'PRACTICE') === 'MOCK_TEST') class="mt-1 size-4 accent-primary">
                                <span><span class="block font-bold">Bài thi thử</span><span class="mt-1 block text-xs font-normal text-muted">Mô phỏng bài thi có thời gian và điểm đạt.</span></span>
                            </label>
                        </div>
                    </fieldset>
                    <label class="text-sm font-semibold md:col-span-2">Tên bài thi
                        <input name="title" value="{{ old('title') }}" required maxlength="150" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Chủ đề
                        <input name="topic" value="{{ old('topic') }}" required maxlength="100" placeholder="Ví dụ: Gia đình, Giao tiếp" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Cấp độ HSK
                        <select name="hsk_level" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Không phân cấp</option>
                            @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                                <option value="{{ $level }}" @selected(old('hsk_level') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold md:col-span-2">Mô tả
                        <textarea name="description" rows="3" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">{{ old('description') }}</textarea>
                    </label>
                    <fieldset class="rounded-xl border border-line p-4 md:col-span-2">
                        <legend class="px-1 text-sm font-semibold">Kỹ năng có trong bài</legend>
                        <p class="mb-3 text-xs text-muted">Chọn từ 1 đến 4 kỹ năng. Câu hỏi chỉ được thêm vào kỹ năng đã chọn.</p>
                        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($skills as $skill => $label)
                                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-line px-3 py-2 text-sm font-medium has-[:checked]:border-primary has-[:checked]:bg-primary-light">
                                    <input type="checkbox" name="skills[]" value="{{ $skill }}" @checked(in_array($skill, old('skills', array_keys($skills)), true)) class="size-4 rounded border-line text-primary">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <label class="text-sm font-semibold">Thời gian làm bài (phút)
                        <input name="duration_minutes" type="number" min="1" value="{{ old('duration_minutes', 30) }}" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Điểm đạt (%)
                        <input name="pass_score" type="number" min="0" max="100" step="0.01" value="{{ old('pass_score', 60) }}" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="flex items-center gap-3 self-end rounded-xl border border-line px-4 py-3 text-sm font-semibold">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published')) class="size-4 rounded border-line text-primary">
                        Công khai để học viên làm bài
                    </label>
                    <div class="md:col-span-2">
                        <button class="rounded-xl bg-primary px-5 py-3 font-semibold text-white hover:bg-primary-dark">
                            <i class="fa-solid fa-plus mr-1" aria-hidden="true"></i> Tạo bài thi
                        </button>
                    </div>
                </form>
            </section>

            <section class="mt-7">
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">Danh sách bài thi</h2>
                        <p class="mt-1 text-sm text-muted">{{ $exams->total() }} bài thi</p>
                    </div>
                </div>
                <form method="GET" action="{{ route('admin.exams.index') }}" class="admin-filter-form" data-auto-filter>
                    <label class="min-w-52 flex-1 text-sm font-semibold">Tìm kiếm
                        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Tên bài, chủ đề hoặc mô tả" class="mt-1 w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Chủ đề
                        <select name="topic" class="mt-1 block min-w-36 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Tất cả chủ đề</option>
                            @foreach ($topics as $topic)
                                <option value="{{ $topic }}" @selected(($filters['topic'] ?? '') === $topic)>{{ $topic }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold">Cấp độ
                        <select name="level" class="mt-1 block min-w-32 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Tất cả HSK</option>
                            @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                                <option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold">Kỹ năng
                        <select name="skill" class="mt-1 block min-w-32 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Tất cả</option>
                            @foreach ($skills as $skill => $label)
                                <option value="{{ $skill }}" @selected(($filters['skill'] ?? '') === $skill)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold">Loại bài
                        <select name="type" class="mt-1 block min-w-32 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Tất cả</option>
                            <option value="PRACTICE" @selected(($filters['type'] ?? '') === 'PRACTICE')>Ôn tập</option>
                            <option value="MOCK_TEST" @selected(($filters['type'] ?? '') === 'MOCK_TEST')>Thi thử</option>
                        </select>
                    </label>
                    <noscript><button class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white">Lọc</button></noscript>
                </form>
                <div class="grid gap-4">
                    @forelse ($exams as $exam)
                        <article class="card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-bold">{{ $exam->title }}</h3>
                                    <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary">{{ $exam->exam_type === 'PRACTICE' ? 'Bài ôn tập' : 'Bài thi thử' }}</span>
                                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $exam->topic ?: 'Chưa phân loại' }}</span>
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $exam->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $exam->is_published ? 'Đang công khai' : 'Bản nháp' }}
                                    </span>
                                </div>
                                <p class="mt-1 line-clamp-2 text-sm text-muted">{{ $exam->description ?: 'Chưa có mô tả.' }}</p>
                                <p class="mt-2 text-sm text-muted">
                                    {{ $exam->hsk_level ?: 'Không phân cấp' }} · {{ $exam->duration_minutes }} phút ·
                                    {{ $exam->question_count }} câu · Đạt {{ rtrim(rtrim(number_format((float) $exam->pass_score, 2, '.', ''), '0'), '.') }}%
                                </p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($exam->skills as $skill)
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $skills[$skill] ?? $skill }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <a href="{{ route('admin.exams.show', $exam->id) }}" class="shrink-0 rounded-xl bg-primary px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-primary-dark">
                                Quản lý câu hỏi <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i>
                            </a>
                        </article>
                    @empty
                        <p class="card p-8 text-center text-muted">Chưa có bài thi nào. Tạo bài thi đầu tiên ở phía trên.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $exams->links() }}</div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
