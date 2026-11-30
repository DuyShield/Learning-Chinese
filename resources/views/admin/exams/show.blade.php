<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $exam->title }} - Quản lý bài thi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js', 'resources/js/exams.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="admin" />
    <main class="main">
        <x-navbar-user title="Thiết kế bài thi" subtitle="Cập nhật thông tin đề và quản lý câu hỏi" icon="fa-file-circle-check" />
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

            <a href="{{ route('admin.exams.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Danh sách ôn tập / thi thử
            </a>

            <section class="card p-5 sm:p-7">
                <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">{{ $exam->title }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ $questions->count() }} câu hỏi</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $exam->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $exam->is_published ? 'Đang công khai' : 'Bản nháp' }}
                    </span>
                </div>
                <form method="POST" action="{{ route('admin.exams.update', $exam->id) }}" class="grid gap-4 md:grid-cols-2">
                    @csrf @method('PATCH')
                    <label class="text-sm font-semibold md:col-span-2">Tên bài thi
                        <input name="title" value="{{ old('title', $exam->title) }}" required maxlength="150" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Loại bài
                        <select name="exam_type" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="PRACTICE" @selected(old('exam_type', $exam->exam_type) === 'PRACTICE')>Bài ôn tập</option>
                            <option value="MOCK_TEST" @selected(old('exam_type', $exam->exam_type) === 'MOCK_TEST')>Bài thi thử</option>
                        </select>
                    </label>
                    <label class="text-sm font-semibold">Chủ đề
                        <input name="topic" value="{{ old('topic', $exam->topic) }}" required maxlength="100" placeholder="Ví dụ: Gia đình, Giao tiếp" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold md:col-span-2">Mô tả
                        <textarea name="description" rows="3" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">{{ old('description', $exam->description) }}</textarea>
                    </label>
                    <fieldset class="rounded-xl border border-line p-4 md:col-span-2">
                        <legend class="px-1 text-sm font-semibold">Kỹ năng có trong bài</legend>
                        <p class="mb-3 text-xs text-muted">Câu hỏi chỉ thuộc các kỹ năng đã bật. Không thể bỏ kỹ năng đang có câu hỏi.</p>
                        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($skills as $skill => $label)
                                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-line px-3 py-2 text-sm font-medium has-[:checked]:border-primary has-[:checked]:bg-primary-light">
                                    <input type="checkbox" name="skills[]" value="{{ $skill }}" @checked(in_array($skill, old('skills', $exam->skills), true)) class="size-4 rounded border-line text-primary">
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                    <label class="text-sm font-semibold">Cấp độ HSK
                        <select name="hsk_level" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Không phân cấp</option>
                            @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                                <option value="{{ $level }}" @selected(old('hsk_level', $exam->hsk_level) === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="text-sm font-semibold">Thời gian làm bài (phút)
                        <input name="duration_minutes" type="number" min="1" value="{{ old('duration_minutes', $exam->duration_minutes) }}" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Điểm đạt (%)
                        <input name="pass_score" type="number" min="0" max="100" step="0.01" value="{{ old('pass_score', $exam->pass_score) }}" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="flex items-center gap-3 self-end rounded-xl border border-line px-4 py-3 text-sm font-semibold">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $exam->is_published)) class="size-4 rounded border-line text-primary">
                        Công khai để học viên làm bài
                    </label>
                    <div class="flex flex-wrap gap-2 md:col-span-2">
                        <button class="rounded-xl bg-primary px-5 py-2.5 font-semibold text-white hover:bg-primary-dark">Lưu thông tin bài thi</button>
                    </div>
                </form>
            </section>

            <section class="mt-7">
                <div class="mb-4">
                    <h2 class="text-xl font-bold">Thêm câu hỏi</h2>
                    <p class="mt-1 text-sm text-muted">Chọn kỹ năng và dạng trả lời. Nghe/đọc sẽ có nội dung riêng cho từng câu.</p>
                </div>
                <div class="card p-5 sm:p-7">
                    @include('admin.exams._question-form', [
                        'question' => null,
                        'action' => route('admin.exams.questions.store', $exam->id),
                        'method' => 'POST',
                        'enabledSkills' => $exam->skills,
                    ])
                </div>
            </section>

            <section class="mt-7">
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold">Câu hỏi trong đề</h2>
                        <p class="mt-1 text-sm text-muted">{{ $questions->count() }} câu · Sắp xếp theo thứ tự hiển thị</p>
                    </div>
                </div>
                <div class="grid gap-4">
                    @forelse ($questions as $question)
                        <article class="card p-5">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="mb-2 flex flex-wrap gap-2">
                                        <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary">{{ \App\Support\ExamQuestionCatalog::SECTIONS[$question->section] ?? $question->section }}</span>
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ \App\Support\ExamQuestionCatalog::TYPES[$question->question_type] ?? $question->question_type }}</span>
                                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">{{ $question->points }} điểm</span>
                                    </div>
                                    <h3 class="font-semibold">{{ $question->prompt }}</h3>
                                    @if ($question->passage)
                                        <p class="mt-2 line-clamp-2 text-sm text-muted">{{ $question->passage }}</p>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('admin.exams.questions.destroy', [$exam->id, $question->id]) }}">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Xóa</button>
                                </form>
                            </div>
                            <details class="mt-4 border-t border-line pt-4">
                                <summary class="cursor-pointer text-sm font-semibold text-primary">Sửa câu hỏi và đáp án</summary>
                                <div class="pt-4">
                                    @include('admin.exams._question-form', [
                                        'question' => $question,
                                        'action' => route('admin.exams.questions.update', [$exam->id, $question->id]),
                                        'method' => 'PATCH',
                                        'enabledSkills' => $exam->skills,
                                    ])
                                </div>
                            </details>
                        </article>
                    @empty
                        <p class="card p-8 text-center text-muted">Bài thi chưa có câu hỏi. Dùng biểu mẫu phía trên để thêm câu đầu tiên.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
