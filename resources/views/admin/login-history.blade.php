<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lịch sử đăng nhập - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="admin" />
    <main class="main">
        <header class="header"><button class="btn-menu" id="btnMenu" type="button" aria-label="Mở menu"><i class="fa-solid fa-bars"></i></button><div class="header-icon"><i class="fa-solid fa-clock-rotate-left"></i></div><div><h1>Lịch sử đăng nhập</h1><p>Theo dõi tài khoản, thời gian và thiết bị truy cập</p></div></header>
        <div class="content admin-content">
            @include('admin._navigation')
            <section class="card admin-card-padded overflow-hidden">
                <form method="GET" class="admin-filter-form">
                    <label class="min-w-52 flex-1 text-sm font-semibold">Tìm kiếm người dùng hoặc IP<input name="q" value="{{ $filters['q'] ?? '' }}" type="search" class="mt-1 w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal"></label>
                    <button class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white">Tìm kiếm</button>
                </form>
                <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-page text-xs uppercase text-muted"><tr><th class="px-4 py-3">Người dùng</th><th class="px-4 py-3">Thời gian</th><th class="px-4 py-3">IP</th><th class="px-4 py-3">Thiết bị / trình duyệt</th></tr></thead>
                    <tbody class="divide-y divide-line">
                    @forelse ($history as $login)
                        <tr><td class="px-4 py-3"><a class="font-semibold text-primary hover:underline" href="{{ route('admin.users.show', $login->user_id) }}">{{ $login->full_name }}</a><span class="block text-xs text-muted">{{ $login->email }}</span></td><td class="px-4 py-3">{{ \Illuminate\Support\Carbon::parse($login->logged_in_at)->format('d/m/Y H:i:s') }}</td><td class="px-4 py-3">{{ $login->ip_address ?? '—' }}</td><td class="max-w-lg px-4 py-3">{{ $login->user_agent ?? '—' }}</td></tr>
                    @empty<tr><td colspan="4" class="px-4 py-10 text-center text-muted">Chưa có lịch sử đăng nhập.</td></tr>@endforelse
                    </tbody>
                </table></div>
                <div class="mt-4">{{ $history->links() }}</div>
            </section>
        </div>
    </main>
</div>
</body>
</html>
