<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luyện từ vựng</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Cách 1: CSS thuần (file đặt ở public/css/LuyenTuVung.css) --}}
    <link rel="stylesheet" href="{{ asset('css/LuyenTuVung.css') }}">

    {{-- Cách 2: Tailwind (file đặt ở resources/css/LuyenTuVung-tailwind.css) -> xóa dòng <link> ở trên và bỏ comment dòng dưới --}}
    {{-- @vite('resources/css/LuyenTuVung-tailwind.css') --}}
</head>
<body>

@php
    // ===== Dữ liệu tĩnh =====
    $menu = [
        ['icon' => 'fa-house',          'text' => 'Trang chủ',     'active' => false],
        ['icon' => 'fa-pen-nib',        'text' => 'Luyện viết',    'active' => false],
        ['icon' => 'fa-microphone',     'text' => 'Luyện nói',     'active' => false],
        ['icon' => 'fa-headphones',     'text' => 'Luyện nghe',    'active' => false],
        ['icon' => 'fa-layer-group',    'text' => 'Luyện từ vựng', 'active' => true],
        ['icon' => 'fa-graduation-cap', 'text' => 'Ngữ pháp',      'active' => false],
        ['icon' => 'fa-brain',          'text' => 'Ôn tập',        'active' => false],
        ['icon' => 'fa-trophy',         'text' => 'Luyện thi',     'active' => false],
    ];

    $locHsk = ['tat-ca' => 'Tất cả', '1' => 'HSK 1', '2' => 'HSK 2', '3' => 'HSK 3'];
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
            <div class="header-icon"><i class="fa-solid fa-layer-group"></i></div>
            <div>
                <h1>Luyện từ vựng</h1>
                <p>Nắm vững từ vựng tiếng Trung</p>
            </div>
        </header>

        <div class="content">
            <!-- Thanh công cụ: lọc + thống kê -->
            <div class="toolbar">
                <div class="filters" id="filters">
                    @foreach ($locHsk as $key => $ten)
                        <button class="filter {{ $key === 'tat-ca' ? 'active' : '' }}" data-hsk="{{ $key }}">{{ $ten }}</button>
                    @endforeach
                    <button class="filter shuffle" id="btnShuffle" title="Xáo trộn thứ tự"><i class="fa-solid fa-shuffle"></i></button>
                </div>

                <div class="mini-stats">
                    <span class="ms green"><i class="fa-solid fa-check"></i> <b id="sCorrect">0</b> đúng</span>
                    <span class="ms red"><i class="fa-solid fa-xmark"></i> <b id="sWrong">0</b> sai</span>
                    <span class="ms orange"><i class="fa-solid fa-fire"></i> <b id="sStreak">0</b> liên tiếp</span>
                </div>
            </div>

            <!-- Thẻ luyện tập -->
            <section class="card quiz">
                <div class="quiz-top">
                    <div class="tags">
                        <span class="badge" id="qHsk">HSK 1</span>
                        <span class="badge light" id="qType">Thán từ</span>
                    </div>
                    <div class="nav">
                        <button class="nav-btn" id="btnPrev" title="Từ trước"><i class="fa-solid fa-chevron-left"></i></button>
                        <span id="qIndex">1/16</span>
                        <button class="nav-btn" id="btnNextNav" title="Từ sau"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>

                <div class="word">
                    <span class="hanzi" id="qHanzi">你好</span>
                    <button class="sound-btn" id="btnSound" title="Nghe phát âm"><i class="fa-solid fa-volume-high"></i></button>
                </div>
                <p class="meaning" id="qMeaning">Xin chào</p>

                <div class="answer">
                    <input type="text" id="answerInput" placeholder="Gõ pinyin (không cần dấu)" autocomplete="off">
                    <button class="hint-btn" id="btnHint" title="Gợi ý chữ cái đầu"><i class="fa-regular fa-lightbulb"></i></button>
                </div>
                <p class="hint-text" id="hintText">Ví dụ: <b>ni hao</b> hoặc <b>nihao</b> · Nhấn <kbd>Enter</kbd> để kiểm tra</p>

                <!-- Kết quả -->
                <div class="result" id="resultBox">
                    <div class="r-head">
                        <span class="r-icon" id="rIcon"></span>
                        <div>
                            <p class="r-title" id="rTitle"></p>
                            <p class="r-pinyin">Đáp án: <b id="rPinyin"></b></p>
                        </div>
                    </div>
                    <div class="r-example">
                        <p class="ex-label">Ví dụ</p>
                        <p class="ex-zh" id="exZh"></p>
                        <p class="ex-py" id="exPy"></p>
                        <p class="ex-vi" id="exVi"></p>
                    </div>
                </div>

                <div class="actions" id="actions">
                    <button class="btn btn-green" id="btnCheck"><i class="fa-solid fa-check"></i> Kiểm tra đáp án</button>
                    <button class="btn btn-coral" id="btnShow"><i class="fa-regular fa-eye"></i> Xem đáp án</button>
                </div>
                <button class="btn btn-primary btn-next" id="btnNext">Từ tiếp theo <i class="fa-solid fa-arrow-right"></i></button>
            </section>

            <!-- Danh sách từ gợi ý -->
            <section class="card suggest">
                <div class="suggest-head">
                    <h2>Danh sách từ gợi ý</h2>
                    <div class="legend">
                        <span><i class="dot dot-new"></i> Chưa luyện</span>
                        <span><i class="dot dot-ok"></i> Đúng</span>
                        <span><i class="dot dot-bad"></i> Sai</span>
                    </div>
                </div>
                <div class="word-grid" id="wordGrid"></div>
                <button class="reset-btn" id="btnReset"><i class="fa-solid fa-rotate-left"></i> Làm lại từ đầu</button>
            </section>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<script src="{{ asset('js/LuyenTuVung.js') }}"></script>
</body>
</html>