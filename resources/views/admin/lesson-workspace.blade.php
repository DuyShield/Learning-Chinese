<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $lesson ? 'Quản lý '.$lesson->title : 'Tạo bài học' }} - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="admin" />
    <main class="main">
        <header class="header">
            <button class="btn-menu" id="btnMenu" type="button" aria-label="Mở menu"><i class="fa-solid fa-bars"></i></button>
            <div class="header-icon"><i class="fa-solid fa-book-open"></i></div>
            <div>
                <h1>{{ $lesson ? 'Quản lý bài học' : 'Tạo bài học' }}</h1>
                <p>{{ $lesson ? $lesson->title.' · nội dung và tài liệu bài học' : 'Tạo bài học và quản lý riêng ảnh, tài liệu cùng nội dung bài.' }}</p>
            </div>
        </header>

        <div class="content admin-workspace" data-admin-panel>
            @include('admin._navigation')
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('admin.content', ['resource' => 'lessons']) }}" class="rounded-xl border border-line bg-white px-4 py-2.5 text-sm font-semibold hover:bg-page">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Danh sách bài học
                </a>
                @if ($lesson)
                    <span class="rounded-full px-3 py-1.5 text-xs font-bold {{ $lesson->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                        {{ $lesson->is_published ? 'Đang công khai' : 'Bản nháp' }}
                    </span>
                @endif
            </div>

            @if (session('status'))
                <p class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <section class="card admin-card-padded lesson-editor-card">
                <div class="mb-5">
                    <h2 class="text-lg font-bold">Nội dung bài học</h2>
                    <p class="mt-1 text-sm text-muted">Chọn ảnh trước để xem trước, sau đó điền thông tin và tài liệu bài học.</p>
                </div>
                <form method="POST" enctype="multipart/form-data" action="{{ $lesson ? route('admin.content.update', ['lessons', $lesson->id]) : route('admin.content.store', 'lessons') }}" class="lesson-editor-form">
                    @csrf
                    @if ($lesson)
                        @method('PATCH')
                    @endif
                    <input type="hidden" name="open_workspace" value="1">
                    <section class="lesson-editor-media" aria-labelledby="lessonMediaTitle">
                        <div class="mb-3">
                            <h3 id="lessonMediaTitle" class="font-bold">Ảnh minh họa</h3>
                            <p class="mt-1 text-xs text-muted">Chọn ảnh để xem trước trước khi lưu bài học.</p>
                        </div>
                        <label class="block text-sm font-semibold">Ảnh minh họa bài học
                            <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-lesson-image-input class="mt-2 block w-full rounded-xl border border-line bg-white p-3 font-normal">
                        </label>
                        <p class="mt-1 text-xs text-muted">Có thể chọn tối đa 8 ảnh mỗi lần (JPG, PNG, WEBP; tối đa 5 MB/ảnh). Ảnh sẽ tải lên khi lưu bài học.</p>
                        <div data-lesson-image-preview class="mt-4 hidden" aria-live="polite">
                            <p class="mb-2 text-sm font-semibold text-ink">Ảnh đã chọn</p>
                            <div data-lesson-image-preview-list class="grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                        </div>
                        @if ($lesson && $lesson->images !== [])
                            <div class="mt-4 grid grid-cols-2 gap-3 border-t border-line pt-4 sm:grid-cols-4">
                                @foreach ($lesson->images as $image)
                                    <label class="rounded-xl border border-line bg-white p-2 text-xs">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" alt="Ảnh minh họa {{ $lesson->title }}" class="aspect-video w-full rounded-lg object-cover">
                                        <span class="mt-2 flex items-center gap-2">
                                            <input type="checkbox" name="remove_images[]" value="{{ $image }}" class="size-4 rounded border-line text-primary">
                                            Xóa ảnh khi lưu
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @endif
                    </section>
                    <fieldset class="lesson-editor-section">
                        <legend>Thông tin bài học</legend>
                        <div class="lesson-editor-grid">
                            <label class="block text-sm font-semibold">Tên bài học
                                <input name="title" value="{{ old('title', $lesson->title ?? '') }}" maxlength="150" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            </label>
                            <label class="block text-sm font-semibold">Chủ đề
                                <input name="topic" value="{{ old('topic', $lesson->topic ?? '') }}" maxlength="100" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            </label>
                            <label class="block text-sm font-semibold">Cấp độ HSK
                                <select name="hsk_level" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                    <option value="">Chưa phân loại</option>
                                    @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                                        <option value="{{ $level }}" @selected(old('hsk_level', $lesson->hsk_level ?? '') === $level)>{{ $level }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="block text-sm font-semibold">Thứ tự
                                <input type="number" name="order_index" min="0" value="{{ old('order_index', $lesson->order_index ?? 0) }}" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            </label>
                            <label class="lesson-editor-wide block text-sm font-semibold">Mô tả
                                <textarea name="description" rows="2" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">{{ old('description', $lesson->description ?? '') }}</textarea>
                            </label>
                            <label class="lesson-editor-wide block text-sm font-semibold">Nội dung bài học
                                <textarea name="content" rows="5" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal" placeholder="Nội dung giới thiệu, từ vựng và ngữ pháp của bài học">{{ old('content', $lesson->content ?? '') }}</textarea>
                            </label>
                            <div class="lesson-editor-wide">
                                <label class="block text-sm font-semibold">Tài liệu bài học (PDF, DOC, DOCX)
                                    <input type="file" name="document" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" class="mt-1 block w-full rounded-xl border border-line bg-white p-3 font-normal">
                                </label>
                                <p class="mt-1 text-xs text-muted">Tối đa 20 MB. Tải lên tệp mới sẽ thay thế tài liệu hiện tại.</p>
                                @if ($lesson && $lesson->document_path)
                                    @php
                                        $documentSize = $lesson->document_size >= 1048576
                                            ? number_format($lesson->document_size / 1048576, 1).' MB'
                                            : number_format($lesson->document_size / 1024, 1).' KB';
                                    @endphp
                                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-line bg-slate-50 p-3 text-sm">
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($lesson->document_path) }}" target="_blank" rel="noopener" class="font-semibold text-primary hover:underline">{{ $lesson->document_name }}</a>
                                        <span class="text-muted">{{ strtoupper(pathinfo($lesson->document_name, PATHINFO_EXTENSION)) }} · {{ $documentSize }}</span>
                                        <label class="flex items-center gap-2 text-xs font-medium text-red-600">
                                            <input type="checkbox" name="remove_document" value="1" class="size-4 rounded border-line text-red-600">
                                            Xóa tài liệu khi lưu
                                        </label>
                                    </div>
                                @endif
                            </div>
                            <label class="block text-sm font-semibold">Đường dẫn audio
                                <input name="audio_url" value="{{ old('audio_url', $lesson->audio_url ?? '') }}" maxlength="255" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            </label>
                            <label class="block text-sm font-semibold">Trạng thái
                                <select name="is_published" required class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                    <option value="0" @selected((string) old('is_published', $lesson->is_published ?? 0) === '0')>Bản nháp</option>
                                    <option value="1" @selected((string) old('is_published', $lesson->is_published ?? 0) === '1')>Đang công khai</option>
                                </select>
                            </label>
                        </div>
                    </fieldset>
                    <div class="lesson-editor-actions">
                        <button class="rounded-xl bg-primary px-5 py-2.5 font-semibold text-white hover:bg-primary-dark">
                            {{ $lesson ? 'Lưu bài học' : 'Tạo bài học và tiếp tục' }}
                        </button>
                    </div>
                </form>
            </section>

            @if ($lesson)
                <section class="mt-6">
                    <div class="mb-4">
                        <h2 class="text-xl font-extrabold">Hoàn thiện học liệu và bài luyện</h2>
                        <p class="mt-1 text-sm text-muted">Từ vựng, ngữ pháp và câu luyện được gắn với bài này sẽ tự hiển thị đúng tab cho học viên.</p>
                    </div>
                    <div class="grid gap-4 lg:grid-cols-3">
                        @foreach ([
                            ['resource' => 'vocabularies', 'title' => 'Từ vựng', 'count' => $contentCounts['vocabularies'], 'description' => 'Từ mới, pinyin, nghĩa và câu ví dụ.'],
                            ['resource' => 'grammar', 'title' => 'Ngữ pháp', 'count' => $contentCounts['grammar'], 'description' => 'Cấu trúc, giải thích, lưu ý và ví dụ.'],
                            ['resource' => 'exercises', 'title' => 'Bài luyện 4 kỹ năng', 'count' => $contentCounts['exercises'], 'description' => 'Tạo câu nghe, nói, đọc, viết kèm đáp án và giải thích.'],
                        ] as $contentSection)
                            <article class="card admin-card-padded">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="font-bold">{{ $contentSection['title'] }}</h3>
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-blue-700">{{ $contentSection['count'] }} mục</span>
                                </div>
                                <p class="mt-2 min-h-10 text-sm text-muted">{{ $contentSection['description'] }}</p>
                                <a href="{{ route('admin.content', ['resource' => $contentSection['resource'], 'lesson_id' => $lesson->id]) }}" class="mt-4 inline-flex rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-dark">
                                    Quản lý {{ mb_strtolower($contentSection['title']) }} <i class="fa-solid fa-arrow-right ml-2" aria-hidden="true"></i>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @else
                <p class="mt-5 rounded-2xl border border-blue-100 bg-blue-50/70 px-4 py-3 text-sm text-blue-900">
                    Lưu thông tin bài học trước; sau đó bạn có thể thêm từ vựng, ngữ pháp và bài luyện ngay theo từng mục riêng.
                </p>
            @endif
        </div>
    </main>
</div>
</body>
</html>
