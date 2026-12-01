<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luyện đọc tiếng Trung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Cách 1: CSS thuần (file đặt ở public/css/LuyenDoc.css) --}}
    <link rel="stylesheet" href="{{ asset('css/LuyenDoc.css') }}">

    {{-- Cách 2: Tailwind (file đặt ở resources/css/LuyenDoc-tailwind.css) -> xóa dòng <link> ở trên và bỏ comment dòng dưới --}}
    {{-- @vite('resources/css/LuyenDoc-tailwind.css') --}}
</head>
<body>

@php
    // ===== Dữ liệu tĩnh =====
    $menu = [
        ['icon' => 'fa-house',            'text' => 'Trang chủ',  'active' => false],
        ['icon' => 'fa-pen-nib',          'text' => 'Luyện viết', 'active' => false],
        ['icon' => 'fa-microphone',       'text' => 'Luyện nói',  'active' => false],
        ['icon' => 'fa-headphones',       'text' => 'Luyện nghe', 'active' => false],
        ['icon' => 'fa-book-open-reader', 'text' => 'Luyện đọc',  'active' => true],
        ['icon' => 'fa-layer-group',      'text' => 'Từ vựng',    'active' => false],
        ['icon' => 'fa-graduation-cap',   'text' => 'Ngữ pháp',   'active' => false],
        ['icon' => 'fa-brain',            'text' => 'Ôn tập',     'active' => false],
        ['icon' => 'fa-trophy',           'text' => 'Luyện thi',  'active' => false],
    ];

    $cheDo = [
        ['key' => 'chu',  'icon' => 'fa-font',        'ten' => 'Chữ đơn', 'vidu' => '人'],
        ['key' => 'tu',   'icon' => 'fa-link',        'ten' => 'Từ ghép', 'vidu' => '朋友'],
        ['key' => 'cau',  'icon' => 'fa-align-left',  'ten' => 'Câu',     'vidu' => '我是…'],
    ];

    $kieuHoi = [
        ['key' => 'pinyin', 'icon' => 'fa-spell-check', 'ten' => 'Chọn cách đọc'],
        ['key' => 'nghia',  'icon' => 'fa-language',    'ten' => 'Chọn nghĩa'],
    ];

    $soLuong = [10, 20, 30, 40];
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
            <div class="header-icon"><i class="fa-solid fa-book-open-reader"></i></div>
            <div>
                <h1>Luyện đọc</h1>
                <p>Đọc hiểu chữ Hán, từ ghép và câu tiếng Trung</p>
            </div>
        </header>

        <div class="read-layout">
            <!-- ===== Cột trái: Thiết lập ===== -->
            <aside class="card setup" id="setup">
                <h2 class="setup-title"><i class="fa-solid fa-sliders"></i> Công cụ luyện đọc</h2>

                <p class="label">Chế độ luyện đọc</p>
                <div class="modes">
                    @foreach ($cheDo as $i => $cd)
                        <button class="mode {{ $i === 0 ? 'active' : '' }}" data-mode="{{ $cd['key'] }}">
                            <span class="mode-sample">{{ $cd['vidu'] }}</span>
                            <span class="mode-name"><i class="fa-solid {{ $cd['icon'] }}"></i> {{ $cd['ten'] }}</span>
                        </button>
                    @endforeach
                </div>

                <p class="label">Kiểu câu hỏi</p>
                <div class="chips" id="typeChips">
                    @foreach ($kieuHoi as $i => $k)
                        <button class="chip {{ $i === 0 ? 'active' : '' }}" data-type="{{ $k['key'] }}">
                            <i class="fa-solid {{ $k['icon'] }}"></i> {{ $k['ten'] }}
                        </button>
                    @endforeach
                </div>

                <p class="label">Cấp độ</p>
                <div class="levels">
                    @for ($i = 1; $i <= 6; $i++)
                        <button class="level {{ $i === 1 ? 'active' : '' }}" data-level="{{ $i }}">HSK {{ $i }}</button>
                    @endfor
                </div>

                <p class="label">Số lượng</p>
                <div class="counts">
                    @foreach ($soLuong as $i => $so)
                        <button class="count {{ $i === 0 ? 'active' : '' }}" data-count="{{ $so }}">{{ $so }} từ</button>
                    @endforeach
                </div>

                <p class="setup-info" id="setupInfo"></p>

                <button class="btn-start" id="btnStart">
                    <i class="fa-solid fa-book-open"></i> Bắt đầu luyện đọc
                </button>
            </aside>

            <!-- ===== Cột phải: Khu làm bài ===== -->
            <section class="card stage" id="stage">

                <!-- Chờ -->
                <div class="view idle" id="idleView">
                    <div class="idle-icon"><i class="fa-solid fa-book-open-reader"></i></div>
                    <h3>Sẵn sàng luyện đọc?</h3>
                    <p>Chọn chế độ, kiểu câu hỏi, cấp độ và số lượng ở bên trái rồi bấm <b>Bắt đầu luyện đọc</b>.</p>
                    <div class="preview">
                        <div class="pv-card">
                            <span class="pv-hanzi">朋友</span>
                            <div class="pv-options">
                                <span>A. péngyou</span><span>B. míngtiān</span>
                                <span>C. lǎoshī</span><span>D. xièxie</span>
                            </div>
                        </div>
                        <p class="pv-text">Nhìn chữ Hán và chọn đáp án đúng trong 4 lựa chọn</p>
                    </div>
                </div>

                <!-- Đang làm bài -->
                <div class="view practice" id="practiceView">
                    <div class="p-top">
                        <button class="link-btn" id="btnBack"><i class="fa-solid fa-arrow-left"></i> Trở về</button>
                        <span class="p-count" id="pCount">1/10</span>
                        <span class="p-score"><i class="fa-solid fa-star"></i> <b id="pScore">0</b> đúng</span>
                    </div>
                    <div class="p-bar"><div id="pBar"></div></div>

                    <p class="question" id="question">Chữ này đọc là gì?</p>

                    <div class="read-card">
                        <p class="q-hanzi" id="qHanzi"></p>
                        <p class="q-pinyin" id="qPinyin"></p>
                        <div class="q-tools">
                            <button class="tool-btn" id="btnSound"><i class="fa-solid fa-volume-high"></i> Nghe</button>
                            <button class="tool-btn" id="btnPinyin"><i class="fa-regular fa-eye"></i> Hiện pinyin</button>
                        </div>
                    </div>

                    <div class="options" id="options"></div>

                    <div class="explain" id="explain">
                        <div class="ex-head">
                            <span class="ex-icon" id="exIcon"></span>
                            <p class="ex-title" id="exTitle"></p>
                        </div>
                        <p class="ex-line"><span class="ex-zh" id="exZh"></span> <span class="ex-py" id="exPy"></span></p>
                        <p class="ex-vi" id="exVi"></p>
                    </div>

                    <button class="btn btn-primary btn-next" id="btnNext">Câu tiếp theo <i class="fa-solid fa-arrow-right"></i></button>
                    <p class="key-tip">Phím tắt: <kbd>1</kbd>–<kbd>4</kbd> chọn đáp án · <kbd>Enter</kbd> câu tiếp theo</p>
                </div>

                <!-- Hoàn thành -->
                <div class="view done" id="doneView">
                    <div class="done-ring" id="doneRing"><b id="dPercent">0%</b><small>chính xác</small></div>
                    <h3 id="doneTitle">Hoàn thành bài đọc!</h3>
                    <p id="doneText"></p>

                    <div class="done-stats">
                        <div class="ds-green"><b id="dCorrect">0</b><small>Câu đúng</small></div>
                        <div class="ds-red"><b id="dWrong">0</b><small>Câu sai</small></div>
                    </div>

                    <div id="wrongBox">
                        <p class="wrong-title">Các mục cần ôn lại</p>
                        <div class="wrong-list" id="wrongList"></div>
                    </div>

                    <div class="done-actions">
                        <button class="btn btn-light" id="btnChange"><i class="fa-solid fa-sliders"></i> Chọn bài khác</button>
                        <button class="btn btn-coral" id="btnRetryWrong"><i class="fa-solid fa-rotate"></i> Ôn câu sai</button>
                        <button class="btn btn-primary" id="btnAgain"><i class="fa-solid fa-rotate-right"></i> Làm lại</button>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<script src="{{ asset('js/LuyenDoc.js') }}"></script>
</body>
</html>