@php
    $isContentSection = request()->routeIs('admin.content', 'admin.lessons.workspace*', 'admin.exams.*');
    $isUsersSection = request()->routeIs('admin.users*', 'admin.login-history');
    $isLessonSection = request()->routeIs('admin.lessons.workspace*')
        || (request()->routeIs('admin.content') && request('resource', 'lessons') === 'lessons');
@endphp

<nav class="admin-panel-nav" aria-label="Điều hướng quản trị">
    <div class="admin-nav-groups">
        <a class="admin-nav-group @if (request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
            <i class="fa-solid fa-gauge-high admin-nav-icon" aria-hidden="true"></i>
            <span>Tổng quan</span>
        </a>
        <a class="admin-nav-group @if ($isContentSection) active @endif" href="{{ route('admin.content', ['resource' => 'lessons']) }}">
            <i class="fa-solid fa-book-open admin-nav-icon" aria-hidden="true"></i>
            <span>Nội dung</span>
        </a>
        <a class="admin-nav-group @if ($isUsersSection) active @endif" href="{{ route('admin.users') }}">
            <i class="fa-solid fa-users admin-nav-icon" aria-hidden="true"></i>
            <span>Người dùng</span>
        </a>
    </div>

    @if ($isContentSection)
        <div class="admin-nav-subtabs" aria-label="Điều hướng nội dung">
            <a href="{{ route('admin.content', ['resource' => 'lessons']) }}" @class(['active' => $isLessonSection]) @if ($isLessonSection) aria-current="page" @endif>
                <i class="fa-solid fa-book-open admin-nav-icon" aria-hidden="true"></i>
                <span>Bài học</span>
            </a>
            <a href="{{ route('admin.content', ['resource' => 'vocabularies']) }}" @class(['active' => request()->routeIs('admin.content') && request('resource') === 'vocabularies']) @if (request()->routeIs('admin.content') && request('resource') === 'vocabularies') aria-current="page" @endif>
                <i class="fa-solid fa-language admin-nav-icon" aria-hidden="true"></i>
                <span>Từ vựng</span>
            </a>
            <a href="{{ route('admin.content', ['resource' => 'grammar']) }}" @class(['active' => request()->routeIs('admin.content') && request('resource') === 'grammar']) @if (request()->routeIs('admin.content') && request('resource') === 'grammar') aria-current="page" @endif>
                <i class="fa-solid fa-graduation-cap admin-nav-icon" aria-hidden="true"></i>
                <span>Ngữ pháp</span>
            </a>
            <a href="{{ route('admin.exams.index') }}" @class(['active' => request()->routeIs('admin.exams.*')]) @if (request()->routeIs('admin.exams.*')) aria-current="page" @endif>
                <i class="fa-solid fa-brain admin-nav-icon" aria-hidden="true"></i>
                <span>Ôn tập / thi thử</span>
            </a>
        </div>
    @elseif ($isUsersSection)
        <div class="admin-nav-subtabs" aria-label="Điều hướng người dùng">
            <a href="{{ route('admin.users') }}" @class(['active' => request()->routeIs('admin.users*')]) @if (request()->routeIs('admin.users*')) aria-current="page" @endif>
                <i class="fa-solid fa-users admin-nav-icon" aria-hidden="true"></i>
                <span>Danh sách người dùng</span>
            </a>
            <a href="{{ route('admin.login-history') }}" @class(['active' => request()->routeIs('admin.login-history')]) @if (request()->routeIs('admin.login-history')) aria-current="page" @endif>
                <i class="fa-solid fa-clock-rotate-left admin-nav-icon" aria-hidden="true"></i>
                <span>Lịch sử đăng nhập</span>
            </a>
        </div>
    @endif
</nav>
