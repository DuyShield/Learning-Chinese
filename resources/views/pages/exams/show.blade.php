<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $exam->title }} - Luyện thi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="exams" />
    <main class="main">
        <x-navbar-user :title="$exam->exam_type === 'PRACTICE' ? 'Chi tiết bài ôn tập' : 'Chi tiết bài thi thử'" subtitle="Đọc thông tin trước khi bắt đầu" icon="fa-file-circle-check" />
        <div class="content">
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <a href="{{ $exam->exam_type === 'PRACTICE' ? route('review.user') : route('exams.index') }}" class="mb-4 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ $exam->exam_type === 'PRACTICE' ? 'Danh sách ôn tập' : 'Danh sách đề thi' }}
            </a>
            <section class="card p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-semibold text-violet-700">{{ $exam->exam_type === 'PRACTICE' ? 'Bài ôn tập' : 'Bài thi thử' }}</span>
                    @if ($exam->topic)
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $exam->topic }}</span>
                    @endif
                    @if ($exam->hsk_level)
                        <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary">{{ $exam->hsk_level }}</span>
                    @endif
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $exam->duration_minutes }} phút</span>
                </div>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($exam->skills as $skill)
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ \App\Support\ExamQuestionCatalog::SKILLS[$skill] ?? $skill }}</span>
                    @endforeach
                </div>
                <h2 class="mt-4 text-2xl font-bold sm:text-3xl">{{ $exam->title }}</h2>
                <p class="mt-3 leading-7 text-muted">{{ $exam->description ?: 'Bài thi luyện tập tiếng Trung.' }}</p>
                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-xl bg-page p-4"><span class="block text-xs text-muted">Số câu</span><strong class="mt-1 block">{{ $questionCount }}</strong></div>
                    <div class="rounded-xl bg-page p-4"><span class="block text-xs text-muted">Thời gian</span><strong class="mt-1 block">{{ $exam->duration_minutes }} phút</strong></div>
                    <div class="rounded-xl bg-page p-4"><span class="block text-xs text-muted">Điểm đạt</span><strong class="mt-1 block">{{ rtrim(rtrim(number_format((float) $exam->pass_score, 2, '.', ''), '0'), '.') }}%</strong></div>
                </div>
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                    Thời gian bắt đầu tính ngay khi mở bài. Câu bỏ trống được tính 0 điểm; câu chọn nhiều đáp án chỉ đúng khi chọn đủ và không chọn sai đáp án nào.
                </div>
                @if ($latestAttempt && $latestAttempt->status === 'SUBMITTED')
                    <div class="mt-5 rounded-xl bg-page p-4 text-sm">
                        Lần gần nhất: <strong>{{ $latestAttempt->score }} / {{ $latestAttempt->total_points }} điểm</strong>
                        · {{ $latestAttempt->is_passed ? 'Đạt' : 'Chưa đạt' }}
                        <a href="{{ route('exams.result', [$exam->id, $latestAttempt->id]) }}" class="ml-2 font-semibold text-primary hover:underline">Xem kết quả</a>
                    </div>
                @endif
                <form method="POST" action="{{ route('exams.start', $exam->id) }}" class="mt-6">
                    @csrf
                    <button @disabled($questionCount === 0) class="rounded-xl bg-primary px-6 py-3 font-semibold text-white transition hover:bg-primary-dark disabled:cursor-not-allowed disabled:opacity-50">
                        {{ $exam->exam_type === 'PRACTICE' ? ($latestAttempt && $latestAttempt->status === 'SUBMITTED' ? 'Ôn tập lại' : 'Bắt đầu ôn tập') : ($latestAttempt && $latestAttempt->status === 'SUBMITTED' ? 'Làm lại bài thi' : 'Bắt đầu làm bài') }}
                    </button>
                </form>
            </section>
        </div>
    </main>
</div>
</body>
</html>
