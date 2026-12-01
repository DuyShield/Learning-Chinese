<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luyện nói tiếng Trung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Cách 1: CSS thuần (file đặt ở public/css/LuyenNoi.css) --}}
    <link rel="stylesheet" href="{{ asset('css/LuyenNoi.css') }}">

    {{-- Cách 2: Tailwind (file đặt ở resources/css/LuyenNoi-tailwind.css) -> xóa dòng <link> ở trên và bỏ comment dòng dưới --}}
    {{-- @vite('resources/css/LuyenNoi-tailwind.css') --}}
</head>
<body>

@php
    // ===== Dữ liệu tĩnh =====
    $menu = [
        ['icon' => 'fa-house',          'text' => 'Trang chủ',  'active' => false],
        ['icon' => 'fa-pen-nib',        'text' => 'Luyện viết', 'active' => false],
        ['icon' => 'fa-microphone',     'text' => 'Luyện nói',  'active' => true],
        ['icon' => 'fa-layer-group',    'text' => 'Từ vựng',    'active' => false],
        ['icon' => 'fa-graduation-cap', 'text' => 'Ngữ pháp',   'active' => false],
        ['icon' => 'fa-brain',          'text' => 'Ôn tập',     'active' => false],
        ['icon' => 'fa-trophy',         'text' => 'Luyện thi',  'active' => false],
    ];

    $cheDo = [
        ['key' => 'tu-vung',   'icon' => 'fa-font',     'ten' => 'Đọc từ vựng',          'mota' => 'Phát âm từng từ, chú ý thanh điệu'],
        ['key' => 'cau',       'icon' => 'fa-align-left', 'ten' => 'Đọc theo câu',       'mota' => 'Đọc trọn câu, luyện ngữ điệu tự nhiên'],
        ['key' => 'hoi-thoai', 'icon' => 'fa-comments', 'ten' => 'Hội thoại theo chủ đề', 'mota' => 'Đóng vai trả lời trong tình huống thật'],
    ];

    $chuDe = [
        'gia-dinh'  => 'Gia đình và bạn bè',
        'mua-sam'   => 'Mua sắm',
        'an-uong'   => 'Ăn uống',
        'suc-khoe'  => 'Bệnh viện và sức khỏe',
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
            <div class="header-icon"><i class="fa-solid fa-microphone"></i></div>
            <div>
                <h1>Luyện nói</h1>
                <p>Thực hành phát âm và giao tiếp tiếng Trung</p>
            </div>
        </header>

        <div class="speak-layout">
            <!-- ===== Cột trái: Thiết lập ===== -->
            <aside class="card setup" id="setup">
                <h2 class="setup-title"><i class="fa-solid fa-sliders"></i> Công cụ luyện nói</h2>

                <p class="label">Chế độ luyện nói</p>
                <div class="modes" id="modes">
                    @foreach ($cheDo as $i => $cd)
                        <button class="mode {{ $i === 0 ? 'active' : '' }}" data-mode="{{ $cd['key'] }}">
                            <span class="mode-icon"><i class="fa-solid {{ $cd['icon'] }}"></i></span>
                            <span class="mode-text">
                                <b>{{ $cd['ten'] }}</b>
                                <small>{{ $cd['mota'] }}</small>
                            </span>
                            <i class="fa-solid fa-circle-check mode-check"></i>
                        </button>
                    @endforeach
                </div>

                <p class="label">Cấp độ</p>
                <div class="levels" id="levels">
                    @for ($i = 1; $i <= 6; $i++)
                        <button class="level {{ $i === 1 ? 'active' : '' }}" data-level="{{ $i }}">HSK {{ $i }}</button>
                    @endfor
                </div>

                <p class="label">Chủ đề</p>
                <div class="select-wrap">
                    <select id="topicSelect">
                        @foreach ($chuDe as $key => $ten)
                            <option value="{{ $key }}">{{ $ten }}</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>

                <p class="setup-info" id="setupInfo"><i class="fa-regular fa-file-lines"></i> 0 mục luyện tập</p>

                <button class="btn-start" id="btnStart">
                    <i class="fa-solid fa-microphone"></i> Bắt đầu luyện nói
                </button>
            </aside>

            <!-- ===== Cột phải: Khu luyện tập ===== -->
            <section class="card stage" id="stage">

                <!-- Trạng thái chờ -->
                <div class="view idle" id="idleView">
                    <div class="idle-icon"><i class="fa-solid fa-microphone-lines"></i></div>
                    <h3>Sẵn sàng luyện nói?</h3>
                    <p>Chọn chế độ, cấp độ và chủ đề ở bên trái rồi bấm <b>Bắt đầu luyện nói</b>.</p>
                    <div class="tips">
                        <span><i class="fa-solid fa-headphones"></i> Nghe mẫu trước khi nói</span>
                        <span><i class="fa-solid fa-volume-low"></i> Ngồi ở nơi yên tĩnh</span>
                        <span><i class="fa-solid fa-gauge"></i> Nói chậm, rõ từng thanh điệu</span>
                    </div>
                </div>

                <!-- Đang luyện -->
                <div class="view practice" id="practiceView">
                    <div class="p-top">
                        <button class="link-btn" id="btnBack"><i class="fa-solid fa-arrow-left"></i> Trở về</button>
                        <span class="p-count" id="pCount">1/5</span>
                        <button class="link-btn" id="btnPinyin"><i class="fa-regular fa-eye"></i> Ẩn pinyin</button>
                    </div>
                    <div class="p-bar"><div id="pBar"></div></div>
                    <div class="p-tags" id="pTags"></div>

                    <!-- Câu của người đối thoại (chỉ ở chế độ hội thoại) -->
                    <div class="dialog" id="dialogBox">
                        <span class="dialog-avatar">A</span>
                        <div class="dialog-bubble">
                            <p class="d-zh" id="dZh"></p>
                            <p class="d-py" id="dPy"></p>
                            <p class="d-vi" id="dVi"></p>
                        </div>
                        <button class="round-btn small" id="btnDialogSound" title="Nghe câu hỏi"><i class="fa-solid fa-volume-high"></i></button>
                    </div>

                    <p class="your-turn" id="yourTurn"><i class="fa-solid fa-user"></i> Lượt của bạn, hãy trả lời:</p>

                    <div class="target">
                        <p class="t-hanzi" id="tHanzi"></p>
                        <p class="t-pinyin" id="tPinyin"></p>
                        <p class="t-meaning" id="tMeaning"></p>
                        <button class="listen-btn" id="btnListen"><i class="fa-solid fa-volume-high"></i> Nghe phát âm mẫu</button>
                    </div>

                    <div class="mic-area">
                        <button class="mic-btn" id="btnMic" title="Bấm để ghi âm">
                            <i class="fa-solid fa-microphone"></i>
                        </button>
                        <p class="mic-status" id="micStatus">Nhấn nút để bắt đầu ghi âm</p>
                    </div>

                    <!-- Kết quả của lượt nói -->
                    <div class="feedback" id="feedback">
                        <div class="score-circle" id="scoreCircle"><b id="scoreNum">0</b><small>điểm</small></div>
                        <div class="fb-text">
                            <p class="fb-title" id="fbTitle"></p>
                            <p class="fb-heard">Bạn đã nói: <span id="fbHeard"></span></p>
                        </div>
                    </div>

                    <div class="p-actions">
                        <button class="btn btn-light" id="btnSkip"><i class="fa-solid fa-forward"></i> Bỏ qua</button>
                        <button class="btn btn-light" id="btnRetry"><i class="fa-solid fa-rotate-right"></i> Nói lại</button>
                        <button class="btn btn-primary" id="btnNext">Tiếp theo <i class="fa-solid fa-arrow-right"></i></button>
                    </div>

                    <p class="demo-note" id="demoNote">
                        <i class="fa-solid fa-circle-info"></i>
                        Trình duyệt này chưa hỗ trợ nhận dạng giọng nói, đang dùng chế độ mô phỏng. Hãy dùng Google Chrome để chấm điểm thật.
                    </p>
                </div>

                <!-- Hoàn thành -->
                <div class="view done" id="doneView">
                    <div class="done-icon"><i class="fa-solid fa-trophy"></i></div>
                    <h3>Hoàn thành bài luyện!</h3>
                    <p id="doneText"></p>

                    <div class="done-stats">
                        <div><b id="dAvg">0</b><small>Điểm trung bình</small></div>
                        <div><b id="dGood">0</b><small>Câu đạt</small></div>
                        <div><b id="dSkip">0</b><small>Bỏ qua</small></div>
                    </div>

                    <div class="done-list" id="doneList"></div>

                    <div class="p-actions two">
                        <button class="btn btn-light" id="btnChange"><i class="fa-solid fa-sliders"></i> Chọn bài khác</button>
                        <button class="btn btn-primary" id="btnAgain"><i class="fa-solid fa-rotate-right"></i> Luyện lại</button>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<script src="{{ asset('js/LuyenNoi.js') }}"></script>
</body>
</html>