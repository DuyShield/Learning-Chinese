<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Làm bài: {{ $exam->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Noto+Sans+SC:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js', 'resources/js/exams.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="exams" />
    <main class="main">
        <x-navbar-user title="Đang làm bài thi" subtitle="{{ $exam->title }}" icon="fa-pen-to-square" />
        <div class="content">
            <div class="sticky top-2 z-10 mb-5 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-line bg-white/95 p-4 shadow-soft backdrop-blur">
                <span class="font-semibold">{{ $questions->count() }} câu hỏi</span>
                <span class="flex items-center gap-2 font-bold text-primary">Thời gian còn lại <time data-exam-timer data-deadline="{{ $deadline->toIso8601String() }}">--:--</time></span>
            </div>
            <form method="POST" action="{{ route('exams.submit', [$exam->id, $attempt->id]) }}" data-exam-submit-form>
                @csrf
                <div class="grid gap-4">
                    @foreach ($questions as $index => $question)
                        <article class="card p-5 sm:p-6">
                            <div class="mb-4 flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-primary-light px-3 py-1 text-xs font-semibold text-primary">Câu {{ $index + 1 }}</span>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ \App\Support\ExamQuestionCatalog::SECTIONS[$question->section] ?? $question->section }}</span>
                                <span class="text-xs text-muted">{{ $question->points }} điểm</span>
                            </div>
                            @if ($question->section === 'LISTENING' && $question->audio_url)
                                <div class="mb-4 rounded-xl bg-page p-4">
                                    <p class="mb-2 text-sm font-semibold">Nghe đoạn âm thanh</p>
                                    <audio controls preload="none" class="w-full" src="{{ $question->audio_url }}">Trình duyệt không hỗ trợ phát âm thanh.</audio>
                                </div>
                            @endif
                            @if ($question->section === 'READING' && $question->passage)
                                <div class="mb-4 whitespace-pre-line rounded-xl bg-page p-4 text-sm leading-7">{{ $question->passage }}</div>
                            @endif
                            <h2 class="text-lg font-semibold leading-7">{{ $question->prompt }}</h2>
                            @if ($question->question_type === 'MULTIPLE_CHOICE' || $question->question_type === 'TRUE_FALSE')
                                <fieldset class="mt-4 grid gap-2">
                                    <legend class="sr-only">Chọn một đáp án</legend>
                                    @foreach ($question->options as $option)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-3 transition hover:border-primary hover:bg-primary-light/30">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" class="mt-1 size-4 accent-primary">
                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </fieldset>
                            @elseif ($question->question_type === 'MULTI_SELECT')
                                <fieldset class="mt-4 grid gap-2">
                                    <legend class="mb-2 text-sm text-muted">Chọn tất cả đáp án đúng</legend>
                                    @foreach ($question->options as $option)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-line p-3 transition hover:border-primary hover:bg-primary-light/30">
                                            <input type="checkbox" name="answers[{{ $question->id }}][]" value="{{ $option }}" class="mt-1 size-4 rounded accent-primary">
                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </fieldset>
                            @else
                                @if ($question->question_type === 'REORDER' && $question->options !== [])
                                    <div class="mt-4 rounded-xl bg-page p-4">
                                        <p class="mb-2 text-xs font-semibold text-muted">Các từ/cụm từ cần sắp xếp</p>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($question->options as $option)
                                                <span class="rounded-lg bg-white px-3 py-2 text-sm shadow-sm">{{ $option }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                @if ($question->question_type === 'SPEAKING')
                                    <div class="mt-4 rounded-xl border border-violet-100 bg-violet-50 p-4" data-speaking-transcriber>
                                        <label class="block text-sm font-semibold">
                                            Câu trả lời nhận dạng (bạn có thể sửa)
                                            <textarea data-speech-answer name="answers[{{ $question->id }}]" rows="2" maxlength="5000" lang="zh-CN" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal"></textarea>
                                        </label>
                                        <div class="mt-3 flex flex-wrap items-center gap-3">
                                            <button type="button" data-speech-start class="rounded-lg bg-violet-700 px-4 py-2 text-sm font-semibold text-white hover:bg-violet-800">Nói câu trả lời</button>
                                            <p data-speech-status class="text-sm text-violet-900" role="status" aria-live="polite">Nhấn nút, đọc tiếng Trung; bạn cũng có thể tự nhập câu trả lời.</p>
                                        </div>
                                    </div>
                                @else
                                <label class="mt-4 block text-sm font-semibold">
                                    {{ $question->question_type === 'TRANSLATION' ? 'Bản dịch của bạn' : ($question->question_type === 'FILL_BLANK' ? 'Điền đáp án' : 'Câu trả lời') }}
                                    @if ($question->question_type === 'FILL_BLANK')
                                        <input name="answers[{{ $question->id }}]" type="text" maxlength="5000" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal">
                                    @else
                                        <textarea name="answers[{{ $question->id }}]" rows="3" maxlength="5000" class="mt-1 block w-full rounded-xl border border-line bg-white px-3 py-2.5 font-normal"></textarea>
                                    @endif
                                </label>
                                @endif
                            @endif
                        </article>
                    @endforeach
                </div>
                <div class="mt-5 flex justify-end">
                    <button class="rounded-xl bg-primary px-6 py-3 font-semibold text-white transition hover:bg-primary-dark">Nộp bài</button>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>
