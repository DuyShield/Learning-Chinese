<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản trị - Zimora</title>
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
            <div class="header-icon"><i class="fa-solid fa-gauge-high"></i></div>
            <div><h1>Quản trị hệ thống</h1><p>Tổng quan nội dung và hoạt động học tập</p></div>
        </header>
        <div class="content admin-content" data-admin-panel>
            @include('admin._navigation')
            @if (session('status'))
                <p class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700" role="status">{{ session('status') }}</p>
            @endif
            <section class="admin-stats-grid">
                @foreach ([
                    ['Người dùng', $stats['users'], 'fa-users'],
                    ['Đang hoạt động', $stats['active_users'], 'fa-user-check'],
                    ['Từ vựng', $stats['vocabularies'], 'fa-language'],
                    ['Ngữ pháp', $stats['grammar'], 'fa-graduation-cap'],
                    ['Bài học', $stats['lessons'], 'fa-book-open'],
                    ['Bài thi', $stats['exams'], 'fa-file-circle-check'],
                    ['Câu hỏi', $stats['questions'], 'fa-circle-question'],
                    ['Lượt làm bài', $stats['attempts'], 'fa-clipboard-check'],
                ] as [$label, $value, $icon])
                    <article class="card flex items-center gap-4 p-5">
                        <span class="grid size-12 place-items-center rounded-xl bg-primary-light text-lg text-primary"><i class="fa-solid {{ $icon }}"></i></span>
                        <div><p class="text-sm text-muted">{{ $label }}</p><p class="mt-1 text-2xl font-bold">{{ number_format($value) }}</p></div>
                    </article>
                @endforeach
            </section>
            <section class="admin-dashboard-grid">
                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-line p-5">
                        <h2 class="font-bold">Người dùng mới</h2><a href="{{ route('admin.users') }}" class="text-sm font-semibold text-primary">Quản lý</a>
                    </div>
                    <div class="admin-recent-list">
                        @forelse ($recentUsers as $user)
                            <a href="{{ route('admin.users.show', $user->id) }}" class="admin-recent-item">
                                <span><span class="block font-semibold">{{ $user->full_name }}</span><span class="text-sm text-muted">{{ $user->email }}</span></span>
                                <span class="text-xs text-muted">{{ \Illuminate\Support\Carbon::parse($user->created_at)->format('d/m/Y') }}</span>
                            </a>
                        @empty
                            <p class="p-5 text-sm text-muted">Chưa có người dùng.</p>
                        @endforelse
                    </div>
                </div>
                <div class="card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-line p-5">
                        <h2 class="font-bold">Lượt làm bài gần đây</h2><a href="{{ route('admin.users') }}" class="text-sm font-semibold text-primary">Xem người học</a>
                    </div>
                    <div class="admin-recent-list">
                        @forelse ($recentAttempts as $attempt)
                            <div class="admin-recent-item">
                                <span><span class="block font-semibold">{{ $attempt->full_name }}</span><span class="text-sm text-muted">{{ $attempt->exam_title }}</span></span>
                                <span class="text-right text-xs text-muted">{{ $attempt->status === 'SUBMITTED' ? ($attempt->score ?? '—').' điểm' : 'Đang làm' }}<br>{{ \Illuminate\Support\Carbon::parse($attempt->started_at)->format('d/m/Y H:i') }}</span>
                            </div>
                        @empty
                            <p class="p-5 text-sm text-muted">Chưa có lịch sử làm bài.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
