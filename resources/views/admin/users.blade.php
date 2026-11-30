<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý người dùng - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="admin" />
    <main class="main">
        <header class="header">
            <button class="btn-menu" id="btnMenu" type="button" aria-label="Mở menu"><i class="fa-solid fa-bars"></i></button>
            <div class="header-icon"><i class="fa-solid fa-users-gear"></i></div>
            <div><h1>Quản lý người dùng</h1><p>Tài khoản, vai trò, trạng thái và lịch sử hoạt động</p></div>
        </header>
        <div class="content admin-content" data-admin-panel>
            @include('admin._navigation')
            @if (session('status'))
                <p class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            @endif
            <section class="card admin-card-padded">
                <div class="admin-card-heading">
                    <div><h2 class="text-lg font-bold">Danh sách người dùng</h2><p class="text-sm text-muted">{{ $users->total() }} tài khoản</p></div>
                    <button type="button" data-user-create class="rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white"><i class="fa-solid fa-user-plus mr-1"></i> Thêm người dùng</button>
                </div>
                <form method="GET" action="{{ route('admin.users') }}" class="admin-filter-form" data-auto-filter>
                    <label class="min-w-52 flex-1 text-sm font-semibold">Tìm kiếm
                        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Tên, username hoặc email" class="mt-1 w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Role
                        <select name="role" class="mt-1 block rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Tất cả</option><option value="USER" @selected(($filters['role'] ?? '') === 'USER')>USER</option><option value="ADMIN" @selected(($filters['role'] ?? '') === 'ADMIN')>ADMIN</option>
                        </select>
                    </label>
                    <label class="text-sm font-semibold">Trạng thái
                        <select name="active" class="mt-1 block rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                            <option value="">Tất cả</option><option value="1" @selected(($filters['active'] ?? '') === '1')>Đang hoạt động</option><option value="0" @selected(($filters['active'] ?? '') === '0')>Đã khóa</option>
                        </select>
                    </label>
                    <noscript><button class="rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white">Lọc</button></noscript>
                </form>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[780px] text-left text-sm">
                        <thead class="bg-page text-xs uppercase text-muted"><tr><th class="px-3 py-3">Tài khoản</th><th class="px-3 py-3">Role</th><th class="px-3 py-3">Trạng thái</th><th class="px-3 py-3">Ngày tạo</th><th class="px-3 py-3">Thao tác</th></tr></thead>
                        <tbody class="divide-y divide-line">
                        @forelse ($users as $user)
                            <tr class="hover:bg-blue-50">
                                <td class="px-3 py-3"><span class="block font-semibold">{{ $user->full_name }}</span><span class="text-muted">{{ $user->email }} · {{ '@'.$user->username }}</span></td>
                                <td class="px-3 py-3"><span class="rounded-full bg-primary-light px-3 py-1 text-xs font-bold text-primary-dark">{{ $user->role }}</span></td>
                                <td class="px-3 py-3"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">{{ $user->is_active ? 'Đang hoạt động' : 'Đã khóa' }}</span></td>
                                <td class="px-3 py-3">{{ $user->created_at?->format('d/m/Y') }}</td>
                                <td class="px-3 py-3"><div class="admin-row-actions">
                                    <a href="{{ route('admin.users.show', $user) }}" class="rounded-lg px-3 py-2 font-semibold text-ink hover:bg-page">Lịch sử</a>
                                    <button type="button" data-user-edit data-item="{{ json_encode($user->only(['id','full_name','username','email','role','is_active']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}" class="rounded-lg px-3 py-2 font-semibold text-primary hover:bg-primary-light">Sửa</button>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Xóa người dùng này và lịch sử liên quan?">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg px-3 py-2 font-semibold text-red-600 hover:bg-red-50" @disabled(auth()->id() === $user->id)>Xóa</button>
                                    </form>
                                </div></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-10 text-center text-muted">Không tìm thấy người dùng.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $users->links() }}</div>
            </section>
        </div>
    </main>
</div>
<div id="adminUserModal" class="admin-modal-overlay hidden" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="adminUserTitle" aria-describedby="adminUserDescription" data-admin-modal>
    <section class="admin-modal admin-modal-compact" tabindex="-1">
        <header class="admin-modal-header">
            <div class="admin-modal-heading">
                <span class="admin-modal-icon" aria-hidden="true"><i class="fa-solid fa-user-gear"></i></span>
                <div><h2 id="adminUserTitle"></h2><p id="adminUserDescription"></p></div>
            </div>
            <button type="button" data-user-close class="admin-modal-close" aria-label="Đóng cửa sổ"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </header>
        <form id="adminUserForm" method="POST" class="admin-modal-form" data-store-url="{{ route('admin.users.store') }}" data-update-url="{{ route('admin.users.update', '__ID__') }}">
            @csrf
            <input type="hidden" name="_admin_form" value="users">
            <input type="hidden" name="_admin_item_id" value="">
            @if (old('_admin_form') === 'users')
                <div class="admin-modal-errors" role="alert">
                    <strong>Vui lòng kiểm tra lại thông tin:</strong>
                    @if ($errors->any())
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    @endif
                </div>
            @endif
            <div id="adminUserFields" class="admin-modal-fields"></div>
            <footer class="admin-modal-footer">
                <button type="button" data-user-close class="admin-modal-cancel">Hủy</button>
                <button class="admin-modal-submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span>Lưu người dùng</span></button>
            </footer>
        </form>
    </section>
</div>
@php
    $adminUserFieldConfig = [
    'full_name' => ['label' => 'Họ và tên', 'type' => 'text', 'required' => true],
    'username' => ['label' => 'Tên đăng nhập', 'type' => 'text', 'required' => true],
    'email' => ['label' => 'Email', 'type' => 'email', 'required' => true],
    'password' => ['label' => 'Mật khẩu', 'type' => 'password', 'required' => true],
    'role' => ['label' => 'Vai trò', 'type' => 'select', 'required' => true, 'options' => ['USER' => 'USER', 'ADMIN' => 'ADMIN']],
    'is_active' => ['label' => 'Trạng thái', 'type' => 'select', 'required' => true, 'options' => [
        ['value' => '1', 'label' => 'Đang hoạt động'],
        ['value' => '0', 'label' => 'Đã khóa'],
    ]],
    ];
@endphp
@php
    $oldAdminUserValues = [];
    foreach (array_keys($adminUserFieldConfig) as $fieldName) {
        if ($fieldName !== 'password' && old($fieldName) !== null) {
            $oldAdminUserValues[$fieldName] = old($fieldName);
        }
    }
    $adminUserFieldConfigPayload = [
        'fields' => $adminUserFieldConfig,
        'oldValues' => $oldAdminUserValues,
    ];
@endphp
<script type="application/json" id="adminUserFieldConfig" data-reopen="{{ old('_admin_form') === 'users' ? 'true' : 'false' }}" data-item-id="{{ old('_admin_item_id', '') }}">@json($adminUserFieldConfigPayload)</script>
</body>
</html>
