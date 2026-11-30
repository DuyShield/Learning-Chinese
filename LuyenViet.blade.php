<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luyện viết tiếng Trung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Cách 1: CSS thuần (file đặt ở public/css/LuyenViet.css) --}}
    <link rel="stylesheet" href="{{ asset('css/LuyenViet.css') }}">

    {{-- Cách 2: Tailwind (file đặt ở resources/css/LuyenViet-tailwind.css) -> xóa dòng <link> ở trên và bỏ comment dòng dưới --}}
    {{-- @vite('resources/css/LuyenViet-tailwind.css') --}}
</head>
<body>

@php
    // ===== Dữ liệu tĩnh =====
    $menu = [
        ['icon' => 'fa-house',          'text' => 'Trang chủ',  'active' => false],
        ['icon' => 'fa-pen-nib',        'text' => 'Luyện viết', 'active' => true],
        ['icon' => 'fa-microphone',     'text' => 'Luyện nói',  'active' => false],
        ['icon' => 'fa-layer-group',    'text' => 'Từ vựng',    'active' => false],
        ['icon' => 'fa-graduation-cap', 'text' => 'Ngữ pháp',   'active' => false],
        ['icon' => 'fa-brain',          'text' => 'Ôn tập',     'active' => false],
        ['icon' => 'fa-trophy',         'text' => 'Luyện thi',  'active' => false],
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
            <div class="header-icon"><i class="fa-solid fa-pen-nib"></i></div>
            <div>
                <h1>Luyện viết tiếng Trung</h1>
                <p>Thực hành viết chữ Hán theo đúng thứ tự nét</p>
            </div>
        </header>

        <div class="practice">
            <!-- ===== Danh sách chữ ===== -->
            <aside class="char-panel">
                <div class="panel-head">
                    <p>Danh sách chữ</p>
                    <span id="listCount">0 chữ</span>
                </div>
                <div class="panel-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="searchInput" placeholder="Tìm chữ, pinyin, nghĩa...">
                </div>
                <div class="char-list" id="charList"></div>
            </aside>

            <!-- ===== Khu luyện tập ===== -->
            <div class="workspace">
                <div class="work-row">
                    <!-- Thẻ chữ -->
                    <section class="card char-card">
                        <div class="char-top">
                            <div class="char-tags">
                                <span class="badge-hsk" id="cHsk">HSK 1</span>
                                <span class="stroke-count" id="cStroke">7 nét</span>
                            </div>
                            <div class="char-nav">
                                <span class="char-index" id="cIndex">1/12</span>
                                <button class="nav-btn" id="btnPrev" title="Chữ trước (←)"><i class="fa-solid fa-chevron-left"></i></button>
                                <button class="nav-btn primary" id="btnNext" title="Chữ sau (→)"><i class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>

                        <div class="char-main">
                            <span class="char-big" id="cHanzi">你</span>
                            <div class="char-sound">
                                <span class="char-pinyin" id="cPinyin">nǐ</span>
                                <button class="sound-btn" id="btnSound" title="Nghe phát âm"><i class="fa-solid fa-volume-high"></i></button>
                            </div>
                            <p class="char-meaning" id="cMeaning">bạn / anh / chị</p>
                        </div>

                        <div class="tabs">
                            <button class="tab active" data-tab="order">Thứ tự nét</button>
                            <button class="tab" data-tab="example">Ví dụ</button>
                            <button class="tab" data-tab="info">Thông tin</button>
                        </div>

                        <div class="tab-panel active" id="tab-order">
                            <div class="order-box">
                                <div class="stroke-anim" id="strokeAnim"></div>
                                <div>
                                    <p class="rule" id="cRule"></p>
                                    <button class="btn-small" id="btnAnim"><i class="fa-solid fa-play"></i> Xem cách viết</button>
                                </div>
                            </div>
                        </div>

                        <div class="tab-panel" id="tab-example">
                            <div id="cExamples"></div>
                        </div>

                        <div class="tab-panel" id="tab-info">
                            <div class="info-grid">
                                <div><small>Bộ thủ</small><b id="cRadical"></b></div>
                                <div><small>Số nét</small><b id="cStroke2"></b></div>
                                <div><small>Cấp độ</small><b id="cHsk2"></b></div>
                                <div><small>Nghĩa</small><b id="cMeaning2"></b></div>
                            </div>
                        </div>
                    </section>

                    <!-- Ô luyện viết -->
                    <section class="card draw-card">
                        <div class="draw-head">
                            <h3><i class="fa-solid fa-pencil"></i> Ô luyện viết</h3>
                            <div class="draw-tools">
                                <button class="tool-btn" id="btnHint" title="Hiện chữ mờ để viết theo">
                                    <i class="fa-regular fa-lightbulb"></i> Gợi ý
                                </button>
                                <button class="tool-btn" id="btnUndo" title="Xóa nét vừa viết (Ctrl+Z)">
                                    <i class="fa-solid fa-rotate-left"></i> Hoàn tác
                                </button>
                            </div>
                        </div>

                        <div class="draw-area" id="drawArea">
                            <span class="hint-char" id="hintChar">你</span>
                            <canvas id="canvas"></canvas>
                            <p class="draw-placeholder" id="placeholder">Viết chữ vào đây bằng chuột hoặc ngón tay</p>
                        </div>

                        <div class="draw-actions">
                            <button class="btn btn-light" id="btnClear"><i class="fa-solid fa-eraser"></i> Viết lại</button>
                            <button class="btn btn-primary" id="btnSubmit"><i class="fa-solid fa-check"></i> Nộp bài</button>
                            <button class="btn btn-green" id="btnContinue">Tiếp theo <i class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </section>
                </div>

                <!-- Tiến độ -->
                <section class="card progress-card">
                    <div class="progress-head">
                        <h3><i class="fa-solid fa-chart-column"></i> Tiến độ luyện tập hôm nay</h3>
                        <span class="goal" id="goalText">0/20 chữ</span>
                    </div>

                    <div class="progress-row">
                        <div class="progress-bar"><div class="progress-fill" id="progressFill"></div></div>
                        <span class="progress-percent" id="progressPercent">0%</span>
                    </div>

                    <div class="stats">
                        <div class="stat"><span class="stat-icon green"><i class="fa-solid fa-circle-check"></i></span><div><b id="sDone">0</b><small>Hoàn thành</small></div></div>
                        <div class="stat"><span class="stat-icon blue"><i class="fa-solid fa-hourglass-half"></i></span><div><b id="sLeft">0</b><small>Còn lại</small></div></div>
                        <div class="stat"><span class="stat-icon orange"><i class="fa-solid fa-fire"></i></span><div><b id="sStreak">3</b><small>Ngày liên tiếp</small></div></div>
                        <div class="stat"><span class="stat-icon yellow"><i class="fa-solid fa-star"></i></span><div><b id="sScore">0</b><small>Tổng điểm</small></div></div>
                        <div class="stat"><span class="stat-icon purple"><i class="fa-solid fa-book"></i></span><div><b id="sTotal">0</b><small>Tổng đã học</small></div></div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<!-- Thư viện hoạt hình thứ tự nét chữ Hán -->
<script src="https://cdn.jsdelivr.net/npm/hanzi-writer@3.5/dist/hanzi-writer.min.js"></script>
<script src="{{ asset('js/LuyenViet.js') }}"></script>
</body>
</html>