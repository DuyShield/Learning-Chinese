<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý {{ $config['label'] }} - Zimora</title>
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
            <div class="header-icon"><i class="fa-solid fa-folder-tree"></i></div>
            <div><h1>Quản lý {{ $config['label'] }}</h1><p>{{ $resource === 'lessons' ? 'Tạo và quản lý riêng nội dung, ảnh và tài liệu của từng bài học.' : ($resource === 'vocabularies' ? 'Quản lý danh sách từ, phát âm và câu ví dụ.' : 'Quản lý riêng các cấu trúc và giải thích ngữ pháp.') }}</p></div>
        </header>
        <div class="content admin-content" data-admin-panel>
            @include('admin._navigation')
            @if (session('status'))
                <p class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <section class="card admin-card-padded">
                <div class="admin-card-heading">
                    <div>
                        <h2 class="text-lg font-bold">{{ $config['label'] }}</h2>
                        <p class="text-sm text-muted">{{ $rows->total() }} mục · {{ $resource === 'lessons' ? 'Mở bài để chỉnh sửa nội dung, ảnh và tài liệu.' : 'Có thể tìm, lọc và chỉnh sửa dữ liệu ngay tại đây.' }}</p>
                    </div>
                    @if ($resource !== 'questions')
                        <div class="admin-action-group">
                            @if ($resource === 'lessons')
                                <a href="{{ route('admin.lessons.workspace.create') }}" class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-dark"><i class="fa-solid fa-plus mr-1"></i> Tạo bài học</a>
                            @else
                                <button type="button" data-admin-create class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-primary-dark"><i class="fa-solid fa-plus mr-1"></i> {{ $resource === 'exams' ? 'Tạo bài thi' : 'Thêm mới' }}</button>
                            @endif
                            <a href="{{ route('admin.content.export', $resource) }}" class="rounded-xl border border-line px-4 py-2.5 text-sm font-semibold hover:bg-page"><i class="fa-solid fa-file-excel mr-1"></i> Xuất Excel (.xlsx)</a>
                            <button type="button" data-admin-import-open class="rounded-xl border border-line px-4 py-2.5 text-sm font-semibold hover:bg-page"><i class="fa-solid fa-file-import mr-1"></i> Nhập Excel (.xlsx)</button>
                        </div>
                    @endif
                </div>
                @if ($resource === 'questions')
                    <p class="mb-4 rounded-xl bg-violet-50 px-4 py-3 text-sm text-violet-900">
                        Câu hỏi được quản lý trong từng bài thi để bạn xem cấu trúc đề, nội dung, đáp án và điểm cùng nhau.
                    </p>
                @endif
                <form method="GET" action="{{ route('admin.content') }}" class="admin-filter-form" data-auto-filter>
                    <input type="hidden" name="resource" value="{{ $resource }}">
                    @if ($relatedLesson)
                        <input type="hidden" name="lesson_id" value="{{ $relatedLesson->id }}">
                    @endif
                    <label class="min-w-52 flex-1 text-sm font-semibold">Tìm kiếm
                        <input name="q" value="{{ $filters['q'] ?? '' }}" type="search" maxlength="100" placeholder="Tên, chủ đề hoặc nội dung" class="mt-1 w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    @if (in_array('hsk_level', $config['fields'], true))
                        <label class="text-sm font-semibold">Cấp độ
                            <select name="level" class="mt-1 block min-w-32 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                <option value="">Tất cả HSK</option>
                                @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                                    <option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ $level }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    @if (in_array($resource, ['lessons', 'vocabularies', 'grammar'], true))
                        <label class="text-sm font-semibold">Chủ đề
                            <select name="topic" class="mt-1 block min-w-40 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                <option value="">Tất cả chủ đề</option>
                                @foreach ($topics as $topic)
                                    <option value="{{ $topic }}" @selected(($filters['topic'] ?? '') === $topic)>{{ $topic }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    @if ($resource === 'vocabularies')
                        <label class="text-sm font-semibold">Từ loại
                            <select name="part_of_speech" class="mt-1 block min-w-40 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                <option value="">Tất cả từ loại</option>
                                @foreach ($partOfSpeechOptions as $partOfSpeech)
                                    <option value="{{ $partOfSpeech['value'] }}" @selected(($filters['part_of_speech'] ?? '') === $partOfSpeech['value'])>{{ $partOfSpeech['label'] }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    @if ($resource === 'questions')
                        <label class="text-sm font-semibold">Phần
                            <select name="section" class="mt-1 block min-w-36 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                <option value="">Tất cả</option>
                                @foreach (['VOCAB','LISTENING','READING','WRITING'] as $section)
                                    <option value="{{ $section }}" @selected(($filters['section'] ?? '') === $section)>{{ $section }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    @if ($resource === 'exercises')
                        <label class="text-sm font-semibold">Kỹ năng
                            <select name="skill" class="mt-1 block min-w-36 rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                <option value="">Tất cả kỹ năng</option>
                                @foreach (['LISTENING' => 'Nghe','SPEAKING' => 'Nói','READING' => 'Đọc','WRITING' => 'Viết'] as $skill => $label)
                                    <option value="{{ $skill }}" @selected(($filters['skill'] ?? '') === $skill)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endif
                    <noscript><button class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white">Lọc</button></noscript>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">
                        <thead class="bg-page text-xs uppercase text-muted"><tr>
                            @foreach ($config['columns'] as $column)
                                <th class="px-3 py-3">
                                    @switch($column)
                                        @case('title') Tên bài @break
                                        @case('topic') Chủ đề @break
                                        @case('hsk_level') Cấp độ @break
                                        @case('order_index') Thứ tự @break
                                        @case('is_published') Trạng thái @break
                                        @case('question_text') Nội dung bài tập @break
                                        @case('lesson_id') Bài học @break
                                        @case('skill') Kỹ năng @break
                                        @case('exercise_type') Dạng bài @break
                                        @case('duration_minutes') Thời lượng @break
                                        @case('pass_score') Điểm đạt @break
                                        @case('prompt') Câu hỏi @break
                                        @case('exam_id') Bài thi @break
                                        @case('section') Phần @break
                                        @case('question_type') Dạng câu hỏi @break
                                        @case('points') Điểm @break
                                        @case('hanzi') Chữ Hán @break
                                        @case('pinyin') Pinyin @break
                                        @case('meaning') Nghĩa @break
                                        @case('part_of_speech') Từ loại @break
                                        @default {{ str_replace('_', ' ', $column) }}
                                    @endswitch
                                </th>
                            @endforeach
                            <th class="px-3 py-3">Thao tác</th>
                        </tr></thead>
                        <tbody class="divide-y divide-line">
                        @forelse ($rows as $row)
                            <tr class="hover:bg-blue-50">
                                @foreach ($config['columns'] as $column)
                                    <td class="max-w-72 px-3 py-3">
                                        @if ($column === 'exam_id')
                                            {{ $row->exam_title ?? '#'.$row->exam_id }}
                                        @elseif ($column === 'lesson_id')
                                            {{ $row->lesson_title ?? '#'.$row->lesson_id }}
                                        @elseif ($column === 'is_published')
                                            <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $row->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $row->is_published ? 'Đang công khai' : 'Bản nháp' }}</span>
                                        @elseif ($column === 'skill')
                                            {{ ['LISTENING' => 'Nghe','SPEAKING' => 'Nói','READING' => 'Đọc','WRITING' => 'Viết'][$row->skill] ?? $row->skill }}
                                        @elseif ($column === 'exercise_type')
                                            {{ ['MULTIPLE_CHOICE' => 'Chọn đáp án','TRUE_FALSE' => 'Đúng / Sai','FILL_BLANK' => 'Điền từ','TRANSLATION' => 'Dịch','REORDER' => 'Sắp xếp','SPEAK' => 'Luyện nói','WRITE' => 'Luyện viết'][$row->exercise_type] ?? $row->exercise_type }}
                                        @else
                                            <span class="line-clamp-2">{{ $row->{$column} ?? '—' }}</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="px-3 py-3">
                                    <div class="admin-row-actions">
                                        @if ($resource === 'questions')
                                            <a href="{{ route('admin.exams.show', $row->exam_id) }}" class="rounded-lg px-3 py-2 font-semibold text-primary hover:bg-primary-light">Mở bài thi</a>
                                        @else
                                            @if ($resource === 'lessons')
                                                <a href="{{ route('admin.lessons.workspace', $row->id) }}" class="rounded-lg px-3 py-2 font-semibold text-primary hover:bg-primary-light">Quản lý nội dung</a>
                                            @else
                                                @if ($resource === 'exams')
                                                <a href="{{ route('admin.exams.show', $row->id) }}" class="rounded-lg px-3 py-2 font-semibold text-primary hover:bg-primary-light">Quản lý câu hỏi</a>
                                                @endif
                                                <button type="button" data-admin-edit data-item="{{ json_encode((array) $row, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}" class="rounded-lg px-3 py-2 font-semibold text-primary hover:bg-primary-light">Xem / sửa</button>
                                            @endif
                                            <form method="POST" action="{{ route('admin.content.destroy', [$resource, $row->id]) }}" data-confirm="{{ $resource === 'exams' ? 'Xóa bài thi này sẽ xóa câu hỏi và lịch sử làm bài liên quan. Bạn có chắc chắn?' : 'Bạn có chắc muốn xóa mục này?' }}">
                                                @csrf @method('DELETE')
                                                <button class="rounded-lg px-3 py-2 font-semibold text-red-600 hover:bg-red-50">Xóa</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ count($config['columns']) + 1 }}" class="px-3 py-10 text-center text-muted">Chưa có dữ liệu phù hợp.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $rows->links() }}</div>
            </section>
        </div>
    </main>
</div>

<div id="adminContentModal" class="admin-modal-overlay hidden" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="adminContentTitle" aria-describedby="adminContentDescription" data-admin-modal>
    <section class="admin-modal" tabindex="-1">
        <header class="admin-modal-header">
            <div class="admin-modal-heading">
                <span class="admin-modal-icon" aria-hidden="true"><i class="fa-solid fa-pen-to-square"></i></span>
                <div>
                    <h2 id="adminContentTitle"></h2>
                    <p id="adminContentDescription"></p>
                </div>
            </div>
            <button type="button" data-admin-close class="admin-modal-close" aria-label="Đóng cửa sổ"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </header>
        <form id="adminContentForm" method="POST" class="admin-modal-form" data-resource-label="{{ $config['label'] }}" data-store-url="{{ route('admin.content.store', $resource) }}" data-update-url="{{ route('admin.content.update', [$resource, '__ID__']) }}">
            @csrf
            <input type="hidden" name="_admin_form" value="content">
            <input type="hidden" name="_admin_item_id" value="">
            @if (old('_admin_form') === 'content')
                <div class="admin-modal-errors" role="alert">
                    <strong>Vui lòng kiểm tra lại thông tin:</strong>
                    @if ($errors->any())
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    @endif
                </div>
            @endif
            <div id="adminContentFields" class="admin-modal-fields"></div>
            <footer class="admin-modal-footer">
                <button type="button" data-admin-close class="admin-modal-cancel">Hủy</button>
                <button class="admin-modal-submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span>Lưu thông tin</span></button>
            </footer>
        </form>
    </section>
</div>

<div id="adminImportModal" class="admin-modal-overlay hidden" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="adminImportTitle" aria-describedby="adminImportDescription" data-admin-modal data-reopen="{{ old('_admin_form') === 'import' ? 'true' : 'false' }}">
    <section class="admin-modal admin-modal-compact" tabindex="-1">
        <header class="admin-modal-header">
            <div class="admin-modal-heading">
                <span class="admin-modal-icon" aria-hidden="true"><i class="fa-solid fa-file-import"></i></span>
                <div><h2 id="adminImportTitle">Nhập dữ liệu từ Excel</h2><p id="adminImportDescription">Tải lên tệp Excel để thêm hoặc cập nhật dữ liệu.</p></div>
            </div>
            <button type="button" data-admin-import-close class="admin-modal-close" aria-label="Đóng cửa sổ"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </header>
        @if ($resource === 'vocabularies')
            <p class="admin-modal-notice">Có thể nhập tệp .xlsx gồm Chữ Hán, Pinyin, Nghĩa và Ví dụ ở hàng đầu tiên (thứ tự cột tùy chọn). Từ loại không bắt buộc. Từ trùng chữ Hán và pinyin sẽ được cập nhật.</p>
        @else
            <p class="admin-modal-notice">Chọn tệp .xlsx đã xuất từ hệ thống, sửa dữ liệu nhưng giữ nguyên các tiêu đề ở hàng 4.</p>
        @endif
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.content.import', $resource) }}" class="admin-modal-form">
            @csrf
            <input type="hidden" name="_admin_form" value="import">
            @if (old('_admin_form') === 'import')
                <div class="admin-modal-errors" role="alert">
                    <strong>Không thể nhập tệp:</strong>
                    @if ($errors->any())
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    @endif
                </div>
            @endif
            <label class="admin-modal-file-field"><span>Chọn tệp Excel <span aria-hidden="true">*</span></span><input type="file" name="file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required><small>Chỉ chấp nhận tệp .xlsx.</small></label>
            <footer class="admin-modal-footer">
                <button type="button" data-admin-import-close class="admin-modal-cancel">Hủy</button>
                <button class="admin-modal-submit"><i class="fa-solid fa-upload" aria-hidden="true"></i><span>Nhập dữ liệu</span></button>
            </footer>
        </form>
    </section>
</div>
@php
    $oldContentValues = [];
    foreach (array_keys($fields) as $fieldName) {
        if (old($fieldName) !== null) {
            $oldContentValues[$fieldName] = old($fieldName);
        }
    }
    $adminFieldConfigPayload = [
        'fields' => $fields,
        'lessons' => $lessons,
        'exams' => $exams,
        'oldValues' => $oldContentValues,
    ];
@endphp
<script type="application/json" id="adminFieldConfig" data-resource="{{ $resource }}" data-lesson-id="{{ $relatedLesson->id ?? '' }}" data-reopen="{{ old('_admin_form') === 'content' ? 'true' : 'false' }}" data-item-id="{{ old('_admin_item_id', '') }}">@json($adminFieldConfigPayload)</script>
</body>
</html>
