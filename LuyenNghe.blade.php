<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luyện nghe tiếng Trung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Cách 1: CSS thuần (file đặt ở public/css/LuyenNghe.css) --}}
    <link rel="stylesheet" href="{{ asset('css/LuyenNghe.css') }}">

    {{-- Cách 2: Tailwind (file đặt ở resources/css/LuyenNghe-tailwind.css) -> xóa dòng <link> ở trên và bỏ comment dòng dưới --}}
    {{-- @vite('resources/css/LuyenNghe-tailwind.css') --}}
</head>
<body>

@php
    // ===== Dữ liệu tĩnh =====
    $menu = [
        ['icon' => 'fa-house',          'text' => 'Trang chủ',  'active' => false],
        ['icon' => 'fa-pen-nib',        'text' => 'Luyện viết', 'active' => false],
        ['icon' => 'fa-microphone',     'text' => 'Luyện nói',  'active' => false],
        ['icon' => 'fa-headphones',     'text' => 'Luyện nghe', 'active' => true],
        ['icon' => 'fa-layer-group',    'text' => 'Từ vựng',    'active' => false],
        ['icon' => 'fa-graduation-cap', 'text' => 'Ngữ pháp',   'active' => false],
        ['icon' => 'fa-brain',          'text' => 'Ôn tập',     'active' => false],
        ['icon' => 'fa-trophy',         'text' => 'Luyện thi',  'active' => false],
    ];

    $cheDo = [
        ['key' => 'tu',   'icon' => 'fa-font',      'ten' => 'Nghe rõ từ',            'mota' => 'Nghe một từ và gõ lại'],
        ['key' => 'dien', 'icon' => 'fa-i-cursor',  'ten' => 'Nghe điền từ vào câu',  'mota' => 'Nghe cả câu, điền từ còn thiếu'],
        ['key' => 'chep', 'icon' => 'fa-keyboard',  'ten' => 'Nghe chép cả câu',      'mota' => 'Nghe và chép lại toàn bộ câu'],
    ];

    $chuDe = [
        'gia-dinh' => 'Gia đình và bạn bè',
        'mua-sam'  => 'Mua sắm',
        'an-uong'  => 'Ăn uống',
        'suc-khoe' => 'Bệnh viện và sức khỏe',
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
            <div class="header-icon"><i class="fa-solid fa-headphones"></i></div>
            <div>
                <h1>Luyện nghe</h1>
                <p>Thực hành nghe hiểu tiếng Trung</p>
            </div>
        </header>

        <div class="listen-layout">
            <!-- ===== Cột trái: Thiết lập ===== -->
            <aside class="card setup" id="setup">
                <h2 class="setup-title"><i class="fa-solid fa-sliders"></i> Công cụ luyện nghe</h2>

                <p class="label">Chế độ luyện nghe</p>
                <div class="modes">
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
                <div class="levels">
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

                <p class="setup-info" id="setupInfo"></p>

                <button class="btn-start" id="btnStart">
                    <i class="fa-solid fa-headphones"></i> Bắt đầu luyện nghe
                </button>
            </aside>

            <!-- ===== Cột phải: Khu làm bài ===== -->
            <section class="card stage" id="stage">

                <!-- Chờ -->
                <div class="view idle" id="idleView">
                    <div class="idle-icon"><i class="fa-solid fa-headphones-simple"></i></div>
                    <h3>Sẵn sàng luyện nghe?</h3>
                    <p>Chọn chế độ, cấp độ và chủ đề ở bên trái rồi bấm <b>Bắt đầu luyện nghe</b>.</p>
                    <div class="tips">
                        <span><i class="fa-solid fa-headphones"></i> Nên dùng tai nghe</span>
                        <span><i class="fa-solid fa-gauge-simple"></i> Có thể nghe chậm</span>
                        <span><i class="fa-solid fa-keyboard"></i> Gõ pinyin không cần dấu</span>
                    </div>
                </div>

                <!-- Đang làm bài -->
                <div class="view practice" id="practiceView">
                    <div class="p-top">
                        <button class="link-btn" id="btnBack"><i class="fa-solid fa-arrow-left"></i> Trở về</button>
                        <span class="p-count" id="pCount">1/5</span>
                        <div class="speed" id="speedBox">
                            <button class="speed-btn" data-speed="0.6">Chậm</button>
                            <button class="speed-btn active" data-speed="0.9">Thường</button>
                        </div>
                    </div>
                    <div class="p-bar"><div id="pBar"></div></div>
                    <div class="p-tags" id="pTags"></div>

                    <div class="speaker-area">
                        <button class="speaker" id="btnPlay" title="Nghe (Ctrl + Space)">
                            <i class="fa-solid fa-volume-high"></i>
                        </button>
                        <p class="play-text" id="playText">Nhấn để nghe</p>
                    </div>

                    <!-- Câu có chỗ trống (chế độ điền từ) -->
                    <p class="blank-sentence" id="blankSentence"></p>

                    <div class="answer-box">
                        <input type="text" id="answerInput" placeholder="Gõ pinyin hoặc chữ Hán..." autocomplete="off">
                        <p class="input-hint" id="inputHint">Gõ chữ Hán hoặc pinyin, không cần dấu thanh · Nhấn <kbd>Enter</kbd> để kiểm tra</p>
                    </div>

                    <!-- Kết quả -->
                    <div class="result" id="resultBox">
                        <div class="r-head">
                            <span class="r-icon" id="rIcon"></span>
                            <p class="r-title" id="rTitle"></p>
                        </div>
                        <div class="r-answer">
                            <p class="r-hanzi" id="rHanzi"></p>
                            <p class="r-pinyin" id="rPinyin"></p>
                            <p class="r-meaning" id="rMeaning"></p>
                        </div>
                        <p class="r-yours" id="rYours"></p>
                    </div>

                    <div class="p-actions">
                        <button class="btn btn-outline" id="btnShow"><i class="fa-regular fa-eye"></i> Hiện đáp án</button>
                        <button class="btn btn-red" id="btnCheck"><i class="fa-solid fa-check"></i> Kiểm tra</button>
                    </div>

                    <p class="voice-note" id="voiceNote">
                        <i class="fa-solid fa-circle-info"></i>
                        Máy của bạn có thể chưa có giọng đọc tiếng Trung nên âm thanh sẽ không chuẩn. Nên dùng Google Chrome hoặc Microsoft Edge.
                    </p>
                </div>

                <!-- Hoàn thành -->
                <div class="view done" id="doneView">
                    <div class="done-icon"><i class="fa-solid fa-trophy"></i></div>
                    <h3>Hoàn thành bài nghe!</h3>
                    <p id="doneText"></p>

                    <div class="done-stats">
                        <div><b id="dCorrect">0</b><small>Câu đúng</small></div>
                        <div><b id="dPercent">0%</b><small>Độ chính xác</small></div>
                        <div><b id="dPlays">0</b><small>Lượt nghe TB</small></div>
                    </div>

                    <div class="done-list" id="doneList"></div>

                    <div class="p-actions">
                        <button class="btn btn-outline" id="btnChange"><i class="fa-solid fa-sliders"></i> Chọn bài khác</button>
                        <button class="btn btn-primary" id="btnAgain"><i class="fa-solid fa-rotate-right"></i> Làm lại</button>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

<div class="toast" id="toast"></div>

<script src="{{ asset('js/LuyenNghe.js') }}"></script>
</body>
</html>