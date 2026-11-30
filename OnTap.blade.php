<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ôn tập</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/OnTap.css') }}">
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
        ['icon' => 'fa-brain',          'text' => 'Ôn tập',     'active' => true],
        ['icon' => 'fa-trophy',         'text' => 'Luyện thi',  'active' => false],
    ];

    $nhom = [
        ['key' => 'hsk',          'icon' => 'fa-certificate',   'text' => 'Theo HSK'],
        ['key' => 'tu-dien',      'icon' => 'fa-book-bookmark', 'text' => 'Từ điển của tôi'],
        ['key' => 'chuyen-nganh', 'icon' => 'fa-briefcase',     'text' => 'Chuyên ngành'],
        ['key' => 'trinh-do',     'icon' => 'fa-stairs',        'text' => 'Theo trình độ'],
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
            <div class="header-icon"><i class="fa-solid fa-brain"></i></div>
            <div>
                <h1>Ôn tập</h1>
                <p>Củng cố kiến thức tiếng Trung bằng thẻ ghi nhớ</p>
            </div>
        </header>

        <div class="content">
            <!-- Thống kê -->
            <div class="stats">
                <div class="stat">
                    <span class="stat-icon green"><i class="fa-solid fa-check"></i></span>
                    <div><b id="sKnown">0</b><small>Đã thuộc</small></div>
                </div>
                <div class="stat">
                    <span class="stat-icon coral"><i class="fa-solid fa-rotate"></i></span>
                    <div><b id="sReview">0</b><small>Cần ôn lại</small></div>
                </div>
                <div class="stat">
                    <span class="stat-icon mint"><i class="fa-solid fa-book"></i></span>
                    <div><b id="sTotal">0</b><small>Tổng từ vựng</small></div>
                </div>
                <div class="stat">
                    <span class="stat-icon lime"><i class="fa-solid fa-star"></i></span>
                    <div class="stat-progress">
                        <b id="sPercent">0%</b><small>Tiến độ</small>
                        <div class="mini-bar"><div id="sBar"></div></div>
                    </div>
                </div>
            </div>

            <!-- Nhóm ôn tập -->
            <div class="group-tabs" id="groupTabs">
                @foreach ($nhom as $i => $n)
                    <button class="group-tab {{ $i === 0 ? 'active' : '' }}" data-group="{{ $n['key'] }}">
                        <i class="fa-solid {{ $n['icon'] }}"></i>
                        <span>{{ $n['text'] }}</span>
                        <span class="group-count" data-count="{{ $n['key'] }}">0</span>
                    </button>
                @endforeach
            </div>

            <!-- Tiêu đề + bộ lọc -->
            <section class="card">
                <div class="list-head">
                    <div>
                        <h2 id="listTitle">Bộ ôn tập HSK</h2>
                        <p id="listSub">0 bộ thẻ</p>
                    </div>

                    <div class="list-tools">
                        <div class="sub-filter" id="subFilter"></div>
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="searchInput" placeholder="Tìm bộ thẻ...">
                        </div>
                    </div>
                </div>

                <div class="deck-grid" id="deckGrid"></div>
                <div class="empty" id="emptyBox">
                    <i class="fa-regular fa-folder-open"></i>
                    <p>Không có bộ thẻ phù hợp</p>
                </div>
            </section>
        </div>
    </main>
</div>

<!-- ===== Popup ôn tập flashcard ===== -->
<div class="modal" id="modal">
    <div class="modal-box">
        <div class="fc-head">
            <div>
                <p class="fc-sub">Đang ôn tập</p>
                <h3 class="fc-title" id="fcTitle"></h3>
            </div>
            <button class="modal-close" id="modalClose"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <!-- Màn hình học -->
        <div id="studyView">
            <div class="fc-progress">
                <div class="fc-bar"><div id="fcBar"></div></div>
                <span id="fcCount">1/6</span>
            </div>

            <div class="flashcard" id="flashcard">
                <div class="fc-inner">
                    <div class="fc-face fc-front">
                        <span class="fc-hanzi" id="fcHanzi"></span>
                        <span class="fc-hint"><i class="fa-solid fa-hand-pointer"></i> Bấm để lật thẻ</span>
                    </div>
                    <div class="fc-face fc-back">
                        <span class="fc-hanzi small" id="fcHanzi2"></span>
                        <span class="fc-pinyin" id="fcPinyin"></span>
                        <span class="fc-meaning" id="fcMeaning"></span>
                    </div>
                </div>
            </div>

            <div class="fc-tools">
                <button class="tool-btn" id="btnSound"><i class="fa-solid fa-volume-high"></i> Nghe</button>
                <span class="fc-key">Phím tắt: <kbd>Space</kbd> lật · <kbd>1</kbd> chưa thuộc · <kbd>2</kbd> đã thuộc</span>
            </div>

            <div class="fc-actions">
                <button class="btn btn-coral" id="btnUnknown"><i class="fa-solid fa-xmark"></i> Chưa thuộc</button>
                <button class="btn btn-green" id="btnKnown"><i class="fa-solid fa-check"></i> Đã thuộc</button>
            </div>
        </div>

        <!-- Màn hình kết quả -->
        <div id="resultView" class="result">
            <div class="result-icon"><i class="fa-solid fa-trophy"></i></div>
            <h3>Hoàn thành bộ thẻ!</h3>
            <p id="resultText"></p>
            <div class="result-stats">
                <div class="r-known"><b id="rKnown">0</b><small>Đã thuộc</small></div>
                <div class="r-unknown"><b id="rUnknown">0</b><small>Chưa thuộc</small></div>
            </div>
            <div class="fc-actions">
                <button class="btn btn-light" id="btnRetry"><i class="fa-solid fa-rotate-right"></i> Ôn lại từ chưa thuộc</button>
                <button class="btn btn-primary" id="btnDone">Xong</button>
            </div>
        </div>
    </div>
</div>

<div class="toast" id="toast"></div>

<script src="{{ asset('js/OnTap.js') }}"></script>
</body>
</html>