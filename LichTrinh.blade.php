<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/LichTrinh.css') }}">
</head>
<body>

@php
    // ===== Dữ liệu tĩnh =====
    $menu = [
        ['icon' => 'fa-house',          'text' => 'Trang chủ',  'active' => true],
        ['icon' => 'fa-pen-nib',        'text' => 'Luyện viết', 'active' => false],
        ['icon' => 'fa-microphone',     'text' => 'Luyện nói',  'active' => false],
        ['icon' => 'fa-layer-group',    'text' => 'Từ vựng',    'active' => false],
        ['icon' => 'fa-graduation-cap', 'text' => 'Ngữ pháp',   'active' => false],
        ['icon' => 'fa-brain',          'text' => 'Ôn tập',     'active' => false],
        ['icon' => 'fa-trophy',         'text' => 'Luyện thi',  'active' => false],
    ];

    $onTap = [
        ['icon' => 'fa-layer-group',    'text' => 'Học từ vựng',    'sub' => '12 từ cần ôn'],
        ['icon' => 'fa-headphones',     'text' => 'Nghe / Phát âm', 'sub' => '5 bài luyện nghe'],
        ['icon' => 'fa-graduation-cap', 'text' => 'Học ngữ pháp',   'sub' => '3 điểm ngữ pháp'],
    ];

    $baiHoc = [
        ['hanzi' => '你好', 'ten' => 'Chào hỏi hằng ngày',   'loai' => 'Audio',   'icon' => 'fa-headphones', 'thoiGian' => '8 phút',  'mau' => 'blue'],
        ['hanzi' => '买',   'ten' => 'Đi mua sắm ở chợ',     'loai' => 'Video',   'icon' => 'fa-play',       'thoiGian' => '12 phút', 'mau' => 'orange'],
        ['hanzi' => '吃',   'ten' => 'Gọi món ở nhà hàng',   'loai' => 'Bài đọc', 'icon' => 'fa-book-open',  'thoiGian' => '10 phút', 'mau' => 'purple'],
    ];
@endphp

<div class="layout">
    <!-- ===== Sidebar ===== -->
    <aside class="sidebar" id="sidebar">
        <div class="logo">
            <span class="logo-icon">中</span>
            <span>Logo</span>
        </div>

        <nav class="menu">
            @foreach ($menu as $item)
                <a href="#" class="menu-item {{ $item['active'] ? 'active' : '' }}">
                    <i class="fa-solid {{ $item['icon'] }}"></i>
                    <span>{{ $item['text'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="sidebar-bottom">
            <a href="#" class="user-box">
                <div class="avatar"><i class="fa-solid fa-user"></i></div>
                <div>
                    <p class="user-name">Profile User</p>
                    <p class="user-sub">Xem hồ sơ</p>
                </div>
            </a>
            <a href="#" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
            </a>
        </div>
    </aside>
    <div class="overlay" id="overlay"></div>

    <!-- ===== Nội dung chính ===== -->
    <main class="main">
        <header class="header">
            <button class="btn-menu" id="btnMenu"><i class="fa-solid fa-bars"></i></button>
            <div class="header-icon"><i class="fa-solid fa-house"></i></div>
            <div>
                <h1>Trang chủ</h1>
                <p id="todayText">Hôm nay</p>
            </div>
        </header>

        <div class="content">
            <!-- Lời chào -->
            <div class="welcome">
                <h2>Chào mừng bạn trở lại 👋</h2>
                <p>Giữ vững chuỗi học và nhận phần thưởng mỗi ngày</p>
            </div>

            <!-- Hàng 1: Thống kê + Ôn tập nhanh -->
            <div class="row-top">
                <section class="card stats-card">
                    <div class="stats">
                        <div class="stat">
                            <div class="stat-icon orange"><i class="fa-solid fa-fire"></i></div>
                            <div>
                                <p class="stat-label">Chuỗi hiện tại</p>
                                <p class="stat-value"><span id="streak">0</span> ngày</p>
                            </div>
                        </div>

                        <div class="stat stat-level">
                            <div class="stat-icon purple"><i class="fa-solid fa-crown"></i></div>
                            <div class="level-info">
                                <div class="level-row">
                                    <p class="stat-value">Cấp <span id="level">1</span></p>
                                    <p class="xp-text"><span id="xp">0</span> / <span id="xpMax">500</span> XP</p>
                                </div>
                                <div class="xp-bar"><div class="xp-fill" id="xpFill"></div></div>
                            </div>
                        </div>
                    </div>

                    <button class="btn-checkin" id="btnCheckin">
                        <i class="fa-solid fa-fire-flame-curved"></i>
                        <span>Điểm danh nhận 50 XP hôm nay</span>
                    </button>
                </section>

                <section class="card review-card">
                    <h3 class="card-title"><i class="fa-solid fa-brain"></i> Ôn tập nhanh</h3>
                    <div class="review-list">
                        @foreach ($onTap as $item)
                            <a href="#" class="review-item">
                                <span class="review-icon"><i class="fa-solid {{ $item['icon'] }}"></i></span>
                                <span class="review-text">
                                    <b>{{ $item['text'] }}</b>
                                    <small>{{ $item['sub'] }}</small>
                                </span>
                                <i class="fa-solid fa-chevron-right review-arrow"></i>
                            </a>
                        @endforeach
                    </div>
                </section>
            </div>

            <!-- Hàng 2: Lịch học -->
            <section class="card calendar-card">
                <h3 class="card-title"><i class="fa-regular fa-calendar-check"></i> Lịch học</h3>

                <div class="calendar-layout">
                    <!-- Lịch tháng -->
                    <div class="calendar">
                        <div class="cal-head">
                            <button class="cal-nav" id="btnPrev" title="Tháng trước"><i class="fa-solid fa-chevron-left"></i></button>
                            <span class="cal-month" id="calMonth">Tháng 11, 2026</span>
                            <button class="cal-nav" id="btnNext" title="Tháng sau"><i class="fa-solid fa-chevron-right"></i></button>
                        </div>

                        <div class="cal-week">
                            <span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span>
                        </div>
                        <div class="cal-days" id="calDays"></div>

                        <div class="cal-legend">
                            <span><i class="dot dot-studied"></i> Đã học</span>
                            <span><i class="dot dot-today"></i> Hôm nay</span>
                            <span><i class="dot dot-empty"></i> Chưa học</span>
                        </div>
                        <button class="btn-today" id="btnToday">Về hôm nay</button>
                    </div>

                    <!-- Chi tiết ngày -->
                    <div class="day-detail">
                        <p class="detail-date" id="detailDate"></p>
                        <div id="detailList"></div>
                    </div>

                    <!-- Tổng kết tháng -->
                    <div class="summary">
                        <p class="summary-title" id="summaryTitle">Tổng kết tháng 11</p>
                        <div class="sum-item">
                            <span class="sum-icon green"><i class="fa-regular fa-calendar-days"></i></span>
                            <div>
                                <small>Ngày có học</small>
                                <b id="sumDays">0/30 ngày</b>
                            </div>
                        </div>
                        <div class="sum-item">
                            <span class="sum-icon blue"><i class="fa-regular fa-clock"></i></span>
                            <div>
                                <small>Thời gian học trung bình</small>
                                <b id="sumTime">0 phút/ngày</b>
                            </div>
                        </div>
                        <div class="sum-item">
                            <span class="sum-icon orange"><i class="fa-solid fa-chart-simple"></i></span>
                            <div>
                                <small>Chuỗi dài nhất</small>
                                <b id="sumStreak">0 ngày</b>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Hàng 3: Bài học nổi bật -->
            <section class="card lesson-card">
                <div class="lesson-head">
                    <h3 class="card-title"><i class="fa-solid fa-star"></i> Bài học nổi bật hôm nay</h3>
                    <a href="#" class="see-all">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="lesson-grid">
                    @foreach ($baiHoc as $bai)
                        <a href="#" class="lesson">
                            <div class="lesson-cover {{ $bai['mau'] }}">
                                <span class="lesson-hanzi">{{ $bai['hanzi'] }}</span>
                                <span class="lesson-type"><i class="fa-solid {{ $bai['icon'] }}"></i> {{ $bai['loai'] }}</span>
                                <span class="lesson-play"><i class="fa-solid fa-play"></i></span>
                            </div>
                            <div class="lesson-body">
                                <p class="lesson-name">{{ $bai['ten'] }}</p>
                                <p class="lesson-time"><i class="fa-regular fa-clock"></i> {{ $bai['thoiGian'] }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<script src="{{ asset('js/LichTrinh.js') }}"></script>
</body>
</html>