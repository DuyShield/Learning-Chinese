<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lịch sử người dùng - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="admin" />
    <main class="main">
        <header class="header"><button class="btn-menu" id="btnMenu" type="button" aria-label="Mở menu"><i class="fa-solid fa-bars"></i></button><div class="header-icon"><i class="fa-solid fa-user-clock"></i></div><div><h1>Hoạt động người dùng</h1><p>{{ $managedUser->full_name }} · {{ $managedUser->email }}</p></div></header>
        <div class="content admin-content">
            @include('admin._navigation')
            <a href="{{ route('admin.users') }}" class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-primary"><i class="fa-solid fa-arrow-left"></i> Danh sách người dùng</a>
            <section class="card mb-6 grid gap-4 p-5 sm:grid-cols-3">
                <div><p class="text-sm text-muted">Tên đăng nhập</p><p class="mt-1 font-semibold">{{ '@'.$managedUser->username }}</p></div>
                <div><p class="text-sm text-muted">Vai trò</p><p class="mt-1 font-semibold">{{ $managedUser->role }}</p></div>
                <div><p class="text-sm text-muted">Trạng thái</p><p class="mt-1 font-semibold">{{ $managedUser->is_active ? 'Đang hoạt động' : 'Đã khóa' }}</p></div>
            </section>
            <section class="card mb-6 overflow-hidden">
                <div class="border-b border-line p-5"><h2 class="font-bold">Lịch sử đăng nhập</h2></div>
                <div class="overflow-x-auto"><table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-page text-xs uppercase text-muted"><tr><th class="px-4 py-3">Thời gian</th><th class="px-4 py-3">Địa chỉ IP</th><th class="px-4 py-3">Thiết bị / trình duyệt</th></tr></thead>
                    <tbody class="divide-y divide-line">
                    @forelse ($loginHistory as $login)
                        <tr><td class="px-4 py-3">{{ \Illuminate\Support\Carbon::parse($login->logged_in_at)->format('d/m/Y H:i:s') }}</td><td class="px-4 py-3">{{ $login->ip_address ?? '—' }}</td><td class="max-w-xl px-4 py-3">{{ $login->user_agent ?? '—' }}</td></tr>
                    @empty<tr><td colspan="3" class="px-4 py-8 text-center text-muted">Chưa có lần đăng nhập nào được ghi nhận.</td></tr>@endforelse
                    </tbody>
                </table></div>
                <div class="p-4">{{ $loginHistory->links() }}</div>
            </section>
            <section class="card overflow-hidden">
                <div class="border-b border-line p-5"><h2 class="font-bold">Lịch sử làm bài</h2></div>
                <div class="overflow-x-auto"><table class="w-full min-w-[650px] text-left text-sm">
                    <thead class="bg-page text-xs uppercase text-muted"><tr><th class="px-4 py-3">Bài thi</th><th class="px-4 py-3">Trạng thái</th><th class="px-4 py-3">Điểm</th><th class="px-4 py-3">Bắt đầu</th><th class="px-4 py-3">Nộp bài</th></tr></thead>
                    <tbody class="divide-y divide-line">
                    @forelse ($attempts as $attempt)
                        <tr><td class="px-4 py-3 font-semibold">{{ $attempt->exam_title }}</td><td class="px-4 py-3">{{ $attempt->status === 'SUBMITTED' ? 'Đã nộp' : 'Đang làm' }}</td><td class="px-4 py-3">{{ $attempt->score ?? '—' }} / {{ $attempt->total_points ?? '—' }}</td><td class="px-4 py-3">{{ \Illuminate\Support\Carbon::parse($attempt->started_at)->format('d/m/Y H:i') }}</td><td class="px-4 py-3">{{ $attempt->submitted_at ? \Illuminate\Support\Carbon::parse($attempt->submitted_at)->format('d/m/Y H:i') : '—' }}</td></tr>
                    @empty<tr><td colspan="5" class="px-4 py-8 text-center text-muted">Chưa có lịch sử làm bài.</td></tr>@endforelse
                    </tbody>
                </table></div>
                <div class="p-4">{{ $attempts->links() }}</div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
