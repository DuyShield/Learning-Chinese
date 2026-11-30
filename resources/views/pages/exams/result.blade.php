<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kết quả bài thi - {{ $exam->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="exams" />
    <main class="main">
        <x-navbar-user title="Kết quả bài thi" subtitle="{{ $exam->title }}" icon="fa-chart-column" />
        <div class="content">
            <section class="card mb-5 p-6 text-center sm:p-8">
                <p class="text-sm font-semibold text-muted">ĐIỂM CỦA BẠN</p>
                <p class="mt-2 text-4xl font-extrabold text-primary">{{ $attempt->score }} <span class="text-xl text-muted">/ {{ $attempt->total_points }}</span></p>
                <p class="mt-3 font-semibold {{ $attempt->is_passed ? 'text-emerald-700' : 'text-amber-700' }}">
                    {{ $attempt->is_passed ? 'Chúc mừng, bạn đã đạt!' : 'Bạn chưa đạt mức điểm yêu cầu.' }}
                </p>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('exams.show', $exam->id) }}" class="rounded-xl bg-primary px-5 py-2.5 font-semibold text-white hover:bg-primary-dark">Làm lại bài thi</a>
                    <a href="{{ route('exams.index') }}" class="rounded-xl border border-line px-5 py-2.5 font-semibold hover:bg-page">Danh sách đề thi</a>
                </div>
            </section>
            <h2 class="mb-4 text-xl font-bold">Chi tiết đáp án</h2>
            <div class="grid gap-4">
                @foreach ($questions as $index => $question)
                    @php
                        $answer = $answers->get($question->id);
                        $userAnswer = $answer?->user_answer;
                        if ($question->question_type === 'MULTI_SELECT' && $userAnswer !== null) {
                            $userAnswer = json_decode($userAnswer, true, 512, JSON_THROW_ON_ERROR);
                        }
                        if ($question->question_type === 'MULTI_SELECT') {
                            $correctAnswer = json_decode($question->correct_answer, true, 512, JSON_THROW_ON_ERROR);
                        } else {
                            $correctAnswer = $question->correct_answer;
                        }
                    @endphp
                    <article class="card p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h3 class="font-semibold">Câu {{ $index + 1 }}. {{ $question->prompt }}</h3>
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $answer?->is_correct ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $answer?->is_correct ? 'Đúng' : 'Chưa đúng' }} · {{ $answer?->earned_points ?? 0 }} / {{ $question->points }} điểm
                            </span>
                        </div>
                        <p class="mt-3 text-sm text-muted">Câu trả lời của bạn:
                            <strong class="whitespace-pre-line text-slate-800">{{ \is_array($userAnswer) ? implode(', ', $userAnswer) : ($userAnswer ?: 'Chưa trả lời') }}</strong>
                        </p>
                        <p class="mt-1 text-sm text-muted">Đáp án chuẩn:
                            <strong class="whitespace-pre-line text-slate-800">{{ \is_array($correctAnswer) ? implode(', ', $correctAnswer) : $correctAnswer }}</strong>
                        </p>
                    </article>
                @endforeach
            </div>
        </div>
    </main>
</div>
</body>
</html>
