<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luyện thi HSK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Cách 1: CSS thuần (file đặt ở public/css/LuyenThi.css) --}}
    <link rel="stylesheet" href="{{ asset('css/LuyenThi.css') }}">

    {{-- Cách 2: Tailwind (file đặt ở resources/css/LuyenThi-tailwind.css) -> xóa dòng <link> ở trên và bỏ comment dòng dưới --}}
    {{-- @vite('resources/css/LuyenThi-tailwind.css') --}}
</head>
<body>

@php
    // ===== Dữ liệu tĩnh =====
    $menu = [
        ['icon' => 'fa-house',          'text' => 'Trang chủ',  'active' => false],
        ['icon' => 'fa-pen-nib',        'text' => 'Luyện viết', 'active' => false],
        ['icon' => 'fa-microphone',     'text' => 'Luyện nói',  'active' => false],
        ['icon' => 'fa-layer-group',    'text' => 'Từ vựng',    'active' => false],
        ['icon' => 'fa-graduation-cap', 'text' => 'Ngữ pháp',   'active' => false],
        ['icon' => 'fa-brain',          'text' => 'Ôn tập',     'active' => false],
        ['icon' => 'fa-trophy',         'text' => 'Luyện thi',  'active' => true],
    ];

    $thongKe = [
        ['icon' => 'fa-file-circle-check', 'mau' => 'blue',   'so' => '12',   'ten' => 'Đề đã làm'],
        ['icon' => 'fa-chart-line',        'mau' => 'green',  'so' => '168',  'ten' => 'Điểm trung bình'],
        ['icon' => 'fa-medal',             'mau' => 'yellow', 'so' => '186',  'ten' => 'Điểm cao nhất'],
        ['icon' => 'fa-clock',             'mau' => 'purple', 'so' => '9,5h', 'ten' => 'Thời gian luyện'],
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
            <div class="header-icon"><i class="fa-solid fa-trophy"></i></div>
            <div>
                <h1>Luyện thi</h1>
                <p>Luyện đề thi thử HSK và tiếng Trung chuyên ngành theo đúng định dạng thật</p>
            </div>
        </header>

        <div class="content">
            <!-- Thống kê -->
            <div class="stats">
                @foreach ($thongKe as $tk)
                    <div class="stat">
                        <span class="stat-icon {{ $tk['mau'] }}"><i class="fa-solid {{ $tk['icon'] }}"></i></span>
                        <div>
                            <b>{{ $tk['so'] }}</b>
                            <small>{{ $tk['ten'] }}</small>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- ===== Thi thử HSK ===== -->
            <section class="card">
                <div class="section-head">
                    <div>
                        <h2><i class="fa-solid fa-file-pen"></i> Thi thử HSK</h2>
                        <p>Chọn phiên bản và cấp độ bạn muốn luyện</p>
                    </div>
                    <div class="version-tabs" id="versionTabs">
                        <button class="version-tab active" data-version="hsk20">HSK 2.0</button>
                        <button class="version-tab" data-version="hsk30">HSK 3.0 <span class="new-tag">Mới</span></button>
                    </div>
                </div>

                <div class="level-grid" id="levelGrid"></div>
            </section>

            <!-- Danh sách đề của cấp độ đang chọn -->
            <section class="card">
                <div class="section-head">
                    <div>
                        <h2 id="examTitle">Đề thi HSK 1</h2>
                        <p id="examSub"></p>
                    </div>
                    <div class="filter-chips" id="examFilter">
                        <button class="chip active" data-filter="tat-ca">Tất cả</button>
                        <button class="chip" data-filter="chua-lam">Chưa làm</button>
                        <button class="chip" data-filter="da-lam">Đã làm</button>
                    </div>
                </div>

                <div class="exam-grid" id="examGrid"></div>
            </section>

            <!-- ===== Luyện thi theo chuyên ngành ===== -->
            <section class="card">
                <div class="section-head">
                    <div>
                        <h2><i class="fa-solid fa-briefcase"></i> Luyện thi theo chuyên ngành</h2>
                        <p>Đề thi từ vựng và tình huống thực tế cho từng lĩnh vực nghề nghiệp</p>
                    </div>
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="majorSearch" placeholder="Tìm chuyên ngành...">
                    </div>
                </div>

                <div class="major-grid" id="majorGrid"></div>
                <p class="empty-text" id="majorEmpty">Không tìm thấy chuyên ngành phù hợp</p>
            </section>
        </div>
    </main>
</div>

<!-- ===== Popup thông tin đề thi ===== -->
<div class="modal" id="modal">
    <div class="modal-box">
        <button class="modal-close" id="modalClose"><i class="fa-solid fa-xmark"></i></button>

        <div class="m-head">
            <span class="m-icon" id="mIcon"><i class="fa-solid fa-file-pen"></i></span>
            <div>
                <p class="m-sub" id="mSub"></p>
                <h3 class="m-title" id="mTitle"></h3>
            </div>
        </div>

        <div class="m-info" id="mInfo"></div>

        <h4 class="m-label">Cấu trúc đề thi</h4>
        <div class="m-parts" id="mParts"></div>

        <div id="mWordsBox">
            <h4 class="m-label">Từ vựng tiêu biểu</h4>
            <div class="m-words" id="mWords"></div>
        </div>

        <div class="m-note">
            <i class="fa-solid fa-circle-info"></i>
            Bài thi sẽ tính giờ ngay khi bắt đầu. Hãy chuẩn bị tai nghe và chỗ ngồi yên tĩnh.
        </div>

        <div class="m-actions">
            <button class="btn btn-light" id="btnCancel">Để sau</button>
            <button class="btn btn-primary" id="btnStart"><i class="fa-solid fa-play"></i> Bắt đầu làm bài</button>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script src="{{ asset('js/LuyenThi.js') }}"></script>
</body>
</html>