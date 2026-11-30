<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Luyện thi - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="exams" />
    <main class="main">
        <x-navbar-user title="Luyện thi" subtitle="Chọn đề thi theo trình độ và theo dõi kết quả của bạn" icon="fa-trophy" />
        <div class="content">
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <section class="mb-6 rounded-2xl bg-linear-to-r from-primary to-[#4677e6] p-6 text-white shadow-soft sm:p-8">
                <p class="text-sm font-semibold text-white/80">LUYỆN TẬP CÓ MỤC TIÊU</p>
                <h2 class="mt-2 text-2xl font-bold sm:text-3xl">Sẵn sàng thử sức?</h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-white/85">Chọn đề đang mở, hoàn thành trong thời gian quy định và xem kết quả ngay sau khi nộp.</p>
            </section>

            <div class="grid gap-4 lg:grid-cols-2">
                @forelse ($exams as $exam)
                    <article class="card flex flex-col justify-between gap-5 p-5 sm:p-6">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">{{ $exam->exam_type === 'PRACTICE' ? 'Bài ôn tập' : 'Bài thi thử' }}</span>
                                @if ($exam->hsk_level)
                                    <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary">{{ $exam->hsk_level }}</span>
                                @endif
                                <span class="text-xs text-muted">{{ $exam->duration_minutes }} phút</span>
                            </div>
                            <h3 class="mt-3 text-xl font-bold">{{ $exam->title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-muted">{{ $exam->description ?: 'Bài thi luyện tập tiếng Trung.' }}</p>
                            <p class="mt-3 text-sm font-medium">{{ $exam->question_count }} câu hỏi · Điểm đạt {{ rtrim(rtrim(number_format((float) $exam->pass_score, 2, '.', ''), '0'), '.') }}%</p>
                            @if ($exam->latest_attempt && $exam->latest_attempt->status === 'SUBMITTED')
                                <p class="mt-2 text-sm text-muted">
                                    Lần gần nhất: {{ $exam->latest_attempt->score }} / {{ $exam->latest_attempt->total_points }} điểm
                                    · {{ $exam->latest_attempt->is_passed ? 'Đạt' : 'Chưa đạt' }}
                                </p>
                            @elseif ($exam->latest_attempt && $exam->latest_attempt->status === 'IN_PROGRESS')
                                <p class="mt-2 text-sm font-semibold text-amber-700">Bạn đang có lượt làm bài chưa nộp.</p>
                            @endif
                        </div>
                        <a href="{{ route('exams.show', $exam->id) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-4 py-3 font-semibold text-white transition hover:bg-primary-dark">
                            {{ $exam->latest_attempt && $exam->latest_attempt->status === 'IN_PROGRESS' ? 'Tiếp tục làm bài' : 'Xem đề thi' }}
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </article>
                @empty
                    <p class="card p-8 text-center text-muted lg:col-span-2">Hiện chưa có bài thi nào được công khai.</p>
                @endforelse
            </div>
            <div class="mt-5">{{ $exams->links() }}</div>
        </div>
    </main>
</div>
</body>
</html>
