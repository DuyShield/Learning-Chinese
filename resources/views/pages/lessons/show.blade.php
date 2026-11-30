<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $lesson->title }} - Zimora</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/css/TraTuVung.css', 'resources/js/app.js', 'resources/js/lesson.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    @include('components.navbar')

    <main class="mx-auto max-w-5xl px-5 py-8 sm:px-6 lg:py-12">
        <a href="{{ $isReviewMode ? (auth()->check() ? route('review.user') : route('review.index')) : route('lessons.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-blue-700 hover:underline">
            {{ $isReviewMode ? '← Danh sách ôn tập' : '← Tất cả bài học' }}
        </a>

        <header class="mt-5 rounded-3xl bg-[linear-gradient(135deg,#dbeafe,#ede9fe_55%,#fce7f3)] p-6 sm:p-9">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-white/80 px-3 py-1 text-xs font-bold text-blue-800">{{ $lesson->topic }}</span>
                @if ($lesson->hsk_level)
                    <span class="rounded-full bg-white/80 px-3 py-1 text-xs font-bold text-violet-800">{{ $lesson->hsk_level }}</span>
                @endif
            </div>
            <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $lesson->title }}</h1>
            @if ($lesson->description)
                <p class="mt-3 max-w-3xl leading-7 text-slate-700">{{ $lesson->description }}</p>
            @endif
            @if ($isReviewMode)
                <p class="mt-4 font-semibold text-blue-900">Chế độ ôn tập: làm bài nghe, nói, đọc và viết. Phần giải thích hiện sau khi bạn kiểm tra đáp án.</p>
            @else
                <a href="{{ auth()->check() ? route('review.lesson.user', $lesson->id) : route('review.lesson', $lesson->id) }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-800">
                    <i class="fa-solid fa-rotate" aria-hidden="true"></i> Chuyển sang ôn tập
                </a>
            @endif
        </header>

        @unless ($isReviewMode)
            @php
                $activeLearningTab = $result ? 'practice' : 'introduction';
            @endphp
            <div class="mt-7 grid grid-cols-2 gap-2 rounded-2xl bg-slate-200/70 p-1.5 sm:grid-cols-4" role="tablist" aria-label="Các phần trong bài học" data-learning-tabs>
                @foreach (['introduction' => 'Giới thiệu', 'vocabulary' => 'Từ vựng', 'grammar' => 'Ngữ pháp', 'practice' => 'Luyện tập'] as $tab => $label)
                    <button type="button" role="tab" id="learning-tab-{{ $tab }}" aria-controls="learning-panel-{{ $tab }}" aria-selected="{{ $activeLearningTab === $tab ? 'true' : 'false' }}" data-learning-tab="{{ $tab }}" class="rounded-xl px-4 py-3 text-sm font-bold transition {{ $activeLearningTab === $tab ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:bg-white/60' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <section id="learning-panel-introduction" role="tabpanel" aria-labelledby="learning-tab-introduction" data-learning-panel="introduction" @if ($activeLearningTab !== 'introduction') hidden @endif class="mt-5">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                    <h2 class="text-lg font-bold">Mục tiêu và nội dung</h2>
                    @if ($lesson->content)
                        <div class="mt-3 whitespace-pre-line leading-7 text-slate-700">{{ $lesson->content }}</div>
                    @else
                        <p class="mt-3 leading-7 text-slate-600">Bắt đầu bằng phần từ vựng và ngữ pháp, sau đó chuyển sang tab Luyện tập để thực hành bốn kỹ năng.</p>
                    @endif
                </div>
                @if ($lesson->images !== [] || $lesson->document_path || $lesson->audio_url)
                    <div class="mt-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
                        <h2 class="text-lg font-bold">Tài liệu bài học</h2>
                        @if ($lesson->images !== [])
                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                @foreach ($lesson->images as $image)
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image) }}" alt="Ảnh minh họa {{ $lesson->title }}" loading="lazy" class="max-h-[28rem] w-full rounded-xl object-contain">
                                @endforeach
                            </div>
                        @endif
                        @if ($lesson->audio_url)
                            <audio class="mt-4 w-full" controls preload="none" src="{{ $lesson->audio_url }}">Trình duyệt không hỗ trợ phát audio.</audio>
                        @endif
                        @if ($lesson->document_path)
                            @php
                                $documentSize = $lesson->document_size >= 1048576
                                    ? number_format($lesson->document_size / 1048576, 1).' MB'
                                    : number_format($lesson->document_size / 1024, 1).' KB';
                            @endphp
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($lesson->document_path) }}" target="_blank" rel="noopener" class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 hover:border-blue-300">
                                <span class="flex items-center gap-3">
                                    <span class="grid size-11 place-items-center rounded-lg bg-blue-100 text-xs font-extrabold text-blue-700" aria-hidden="true">FILE</span>
                                    <span>
                                        <span class="block font-semibold text-slate-900">{{ $lesson->document_name }}</span>
                                        <span class="mt-1 block text-xs text-slate-500">{{ strtoupper(pathinfo($lesson->document_name, PATHINFO_EXTENSION)) }} · {{ $lesson->document_mime }} · {{ $documentSize }}</span>
                                    </span>
                                </span>
                                <span class="text-sm font-bold text-blue-700">Xem / tải tài liệu</span>
                            </a>
                        @endif
                    </div>
                @endif
            </section>

            <section id="learning-panel-vocabulary" role="tabpanel" aria-labelledby="learning-tab-vocabulary" data-learning-panel="vocabulary" @if ($activeLearningTab !== 'vocabulary') hidden @endif class="mt-5">
                @if ($vocabularies->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center">
                        <h2 class="font-bold">Bài học chưa có từ vựng</h2>
                        <p class="mt-2 text-sm text-slate-600">Từ mới và ví dụ sẽ xuất hiện ở đây khi được thêm vào nội dung bài học.</p>
                    </div>
                @else
                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ($vocabularies as $word)
                            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <h2 lang="zh" class="text-3xl font-extrabold text-slate-900">{{ $word->hanzi }}</h2>
                                        <p lang="zh-Latn" class="mt-1 text-sm font-semibold text-indigo-700">{{ $word->pinyin }}</p>
                                    </div>
                                    @if ($word->hsk_level)
                                        <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700">{{ $word->hsk_level }}</span>
                                    @endif
                                </div>
                                <p class="mt-3 font-semibold">{{ $word->meaning }}</p>
                                @if ($word->part_of_speech)
                                    <p class="mt-1 text-xs font-medium text-slate-500">{{ $word->part_of_speech }}</p>
                                @endif
                                @if ($word->example_hanzi)
                                    <div class="mt-4 border-t border-slate-100 pt-3">
                                        <p lang="zh" class="font-semibold">{{ $word->example_hanzi }}</p>
                                        @if ($word->example_pinyin)
                                            <p lang="zh-Latn" class="mt-1 text-sm text-indigo-700">{{ $word->example_pinyin }}</p>
                                        @endif
                                        @if ($word->example_meaning)
                                            <p class="mt-1 text-sm text-slate-600">{{ $word->example_meaning }}</p>
                                        @endif
                                    </div>
                                @endif
                                @if ($word->audio_url)
                                    <audio class="mt-3 w-full" controls preload="none" src="{{ $word->audio_url }}">Trình duyệt không hỗ trợ phát audio.</audio>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            <section id="learning-panel-grammar" role="tabpanel" aria-labelledby="learning-tab-grammar" data-learning-panel="grammar" @if ($activeLearningTab !== 'grammar') hidden @endif class="mt-5 space-y-4">
                @forelse ($grammarPoints as $point)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-lg font-bold">{{ $point->title }}</h2>
                                @if ($point->structure)
                                    <p class="mt-2 inline-flex rounded-lg bg-blue-50 px-3 py-1.5 font-semibold text-blue-800">{{ $point->structure }}</p>
                                @endif
                            </div>
                            @if ($point->hsk_level)
                                <span class="rounded-full bg-violet-50 px-3 py-1 text-xs font-bold text-violet-700">{{ $point->hsk_level }}</span>
                            @endif
                        </div>
                        <p class="mt-4 whitespace-pre-line leading-7 text-slate-700">{{ $point->explanation }}</p>
                        @if ($point->note)
                            <p class="mt-3 rounded-xl bg-amber-50 p-3 text-sm leading-6 text-amber-950"><strong>Lưu ý:</strong> {{ $point->note }}</p>
                        @endif
                        @php
                            $examples = $grammarExamples->get($point->id, collect());
                        @endphp
                        @if ($examples->isNotEmpty())
                            <div class="mt-4 space-y-2">
                                <h3 class="text-sm font-bold text-slate-700">Ví dụ</h3>
                                @foreach ($examples as $example)
                                    <div class="rounded-xl bg-slate-50 p-3">
                                        <p lang="zh" class="font-semibold">{{ $example->hanzi }}</p>
                                        @if ($example->pinyin)
                                            <p lang="zh-Latn" class="mt-1 text-sm text-indigo-700">{{ $example->pinyin }}</p>
                                        @endif
                                        <p class="mt-1 text-sm text-slate-600">{{ $example->meaning }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center">
                        <h2 class="font-bold">Bài học chưa có điểm ngữ pháp</h2>
                        <p class="mt-2 text-sm text-slate-600">Cấu trúc, giải thích và ví dụ sẽ xuất hiện ở đây khi được thêm vào bài học.</p>
                    </div>
                @endforelse
            </section>
        @endunless

        <section @if (! $isReviewMode) id="learning-panel-practice" role="tabpanel" aria-labelledby="learning-tab-practice" data-learning-panel="practice" @endif @if (! $isReviewMode && $activeLearningTab !== 'practice') hidden @endif class="mt-8" data-lesson-tabs>
            <div class="mb-5">
                <h2 class="text-2xl font-extrabold">{{ $isReviewMode ? 'Ôn tập theo kỹ năng' : 'Thực hành bốn kỹ năng' }}</h2>
                <p class="mt-1 text-sm text-slate-600">
                    @auth
                        Kết quả lượt luyện được lưu vào trang ôn tập cá nhân của bạn.
                    @else
                        Bạn có thể làm bài không cần đăng nhập; kết quả chỉ hiển thị trong lần làm này.
                    @endauth
                </p>
            </div>
            <div class="grid grid-cols-2 gap-2 rounded-2xl bg-slate-200/70 p-1.5 sm:grid-cols-4" role="tablist" aria-label="Kỹ năng bài học">
                @foreach ($skills as $skill => $details)
                    <button type="button" role="tab" id="tab-{{ strtolower($skill) }}" aria-controls="panel-{{ strtolower($skill) }}" aria-selected="{{ $activeSkill === $skill ? 'true' : 'false' }}" data-skill-tab="{{ $skill }}" class="rounded-xl px-4 py-3 text-sm font-bold transition {{ $activeSkill === $skill ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:bg-white/60' }}">
                        {{ $details['label'] }}
                    </button>
                @endforeach
            </div>

            @foreach ($skills as $skill => $details)
                @php
                    $skillExercises = $exercisesBySkill->get($skill, collect());
                @endphp
                <section id="panel-{{ strtolower($skill) }}" role="tabpanel" aria-labelledby="tab-{{ strtolower($skill) }}" data-skill-panel="{{ $skill }}" @if ($activeSkill !== $skill) hidden @endif class="mt-5">
                    @if ($result && $activeSkill === $skill)
                        <div class="mb-5 rounded-2xl border {{ $result['total'] > 0 ? 'border-blue-200 bg-blue-50' : 'border-violet-200 bg-violet-50' }} p-4" role="status">
                            @if ($result['total'] > 0)
                                <p class="font-bold text-slate-900">Kết quả: {{ $result['correct'] }}/{{ $result['total'] }} câu đúng</p>
                                <p class="mt-1 text-sm text-slate-600">Đáp án mẫu được hiển thị dưới từng câu để bạn tự ôn lại.</p>
                                @auth
                                    <p class="mt-1 text-sm font-semibold text-emerald-800">Tiến độ đã được lưu.</p>
                                @endauth
                            @elseif ($activeSkill === 'SPEAKING')
                                <p class="font-bold text-slate-900">Đã ghi nhận lượt luyện nói.</p>
                                <p class="mt-1 text-sm text-slate-600">Bản ghi âm vẫn chỉ lưu trên thiết bị của bạn.</p>
                            @else
                                <p class="font-bold text-slate-900">Phần này chưa có câu hỏi chấm điểm.</p>
                            @endif
                        </div>
                    @endif

                    @if ($skillExercises->isEmpty())
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center">
                            <h3 class="font-bold">Chưa có bài {{ mb_strtolower($details['label']) }}</h3>
                            <p class="mt-2 text-sm text-slate-600">Hãy chọn kỹ năng khác hoặc quay lại sau.</p>
                        </div>
                    @else
                        <form method="POST" action="{{ $isReviewMode ? route('review.check', $lesson->id) : route('lessons.check', $lesson->id) }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="skill" value="{{ $skill }}">
                            @foreach ($skillExercises as $exercise)
                                @php
                                    $feedback = $result['feedback'][$exercise->id] ?? null;
                                    $selectedAnswer = $submittedAnswers[$exercise->id] ?? '';
                                @endphp
                                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-bold uppercase tracking-wide text-blue-700">
                                            @switch($exercise->exercise_type)
                                                @case('MULTIPLE_CHOICE') Chọn đáp án @break
                                                @case('TRUE_FALSE') Đúng / Sai @break
                                                @case('FILL_BLANK') Điền từ @break
                                                @case('TRANSLATION') Dịch @break
                                                @case('REORDER') Sắp xếp câu @break
                                                @case('SPEAK') Luyện nói @break
                                                @case('WRITE') Luyện viết @break
                                                @default Bài luyện tập
                                            @endswitch
                                        </span>
                                        @if ($feedback)
                                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $feedback['is_correct'] ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">{{ $feedback['is_correct'] ? 'Chính xác' : 'Chưa chính xác' }}</span>
                                        @endif
                                    </div>
                                    @if ($skill === 'LISTENING')
                                        @if ($exercise->audio_url)
                                            <audio class="mt-4 w-full" controls preload="none" src="{{ $exercise->audio_url }}">Trình duyệt không hỗ trợ phát audio.</audio>
                                        @elseif ($exercise->passage)
                                            <div class="mt-4 rounded-xl bg-blue-50 p-4" data-listening-player>
                                                <button type="button" data-listen-play data-listen-text="{{ $exercise->passage }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-800">
                                                    <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
                                                    Phát câu nghe
                                                </button>
                                                <p class="mt-2 text-sm text-blue-900" data-listen-status aria-live="polite">Nghe câu tiếng Trung rồi chọn câu trả lời.</p>
                                            </div>
                                        @endif
                                    @else
                                        @if ($exercise->passage)
                                            <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm leading-6 text-slate-700">
                                                <p>{{ $exercise->passage }}</p>
                                                @if ($skill === 'READING' && $exercise->passage_pinyin)
                                                    <p lang="zh-Latn" class="mt-2 border-t border-slate-200 pt-2 text-indigo-700">{{ $exercise->passage_pinyin }}</p>
                                                @endif
                                            </div>
                                        @endif
                                        @if ($exercise->audio_url)
                                            <audio class="mt-4 w-full" controls preload="none" src="{{ $exercise->audio_url }}">Trình duyệt không hỗ trợ phát audio.</audio>
                                        @endif
                                    @endif
                                    <h3 class="mt-4 font-bold leading-7">{{ $exercise->question_text }}</h3>

                                    @if ($exercise->exercise_type === 'SPEAK')
                                        <div class="mt-4 rounded-xl bg-violet-50 p-4" data-speaking-recorder>
                                            <div class="flex flex-wrap gap-2">
                                                <button type="button" data-record-start class="rounded-lg bg-violet-700 px-4 py-2 text-sm font-bold text-white hover:bg-violet-800">Bắt đầu ghi âm</button>
                                                <button type="button" data-record-stop disabled class="rounded-lg border border-violet-200 bg-white px-4 py-2 text-sm font-bold text-violet-800 disabled:cursor-not-allowed disabled:opacity-50">Dừng</button>
                                            </div>
                                            <p class="mt-2 text-sm text-violet-900" data-record-status aria-live="polite">Bản ghi chỉ lưu tạm trên thiết bị này và không được gửi lên máy chủ.</p>
                                            <audio class="mt-3 hidden w-full" data-record-playback controls></audio>
                                            @if ($exercise->correct_answer)
                                                <details class="mt-3 text-sm">
                                                    <summary class="cursor-pointer font-semibold text-violet-900">Xem câu mẫu để tự đối chiếu</summary>
                                                    <p class="mt-2 whitespace-pre-line text-slate-700">{{ $exercise->correct_answer }}</p>
                                                </details>
                                            @endif
                                        </div>
                                    @elseif (in_array($exercise->exercise_type, ['MULTIPLE_CHOICE', 'TRUE_FALSE'], true))
                                        <fieldset class="mt-4 grid gap-2">
                                            <legend class="sr-only">Các đáp án</legend>
                                            @foreach ($exercise->options as $optionIndex => $option)
                                                @php
                                                    $isSelected = $selectedAnswer !== '' && \App\Support\ExamQuestionCatalog::normalizeAnswer($selectedAnswer) === \App\Support\ExamQuestionCatalog::normalizeAnswer($option);
                                                    $isExpected = $result && \App\Support\ExamQuestionCatalog::normalizeAnswer($exercise->correct_answer) === \App\Support\ExamQuestionCatalog::normalizeAnswer($option);
                                                    $isWrongSelection = $isSelected && $feedback && ! $feedback['is_correct'];
                                                    $radioColor = $result
                                                        ? ($isExpected ? 'text-emerald-600 focus:ring-emerald-500' : ($isWrongSelection ? 'text-rose-600 focus:ring-rose-500' : 'text-slate-400 focus:ring-slate-400'))
                                                        : 'text-blue-600 focus:ring-blue-500';
                                                @endphp
                                                <label class="flex items-start gap-3 rounded-xl border px-4 py-3 text-sm {{ $isExpected ? 'border-emerald-300 bg-emerald-50' : ($isSelected && $feedback && ! $feedback['is_correct'] ? 'border-rose-300 bg-rose-50' : 'border-slate-200 hover:bg-slate-50') }}">
                                                    <input type="radio" name="answers[{{ $exercise->id }}]" value="{{ $option }}" @checked($isSelected) class="mt-0.5 size-4 border-slate-300 {{ $radioColor }}">
                                                    <span>{{ $option }}</span>
                                                </label>
                                            @endforeach
                                        </fieldset>
                                    @else
                                        @if ($exercise->exercise_type === 'REORDER' && $exercise->options)
                                            <div class="mt-3 flex flex-wrap gap-2" aria-label="Từ gợi ý">
                                                @foreach ($exercise->options as $option)
                                                    <span class="rounded-lg bg-amber-50 px-3 py-1.5 text-sm font-semibold text-amber-900">{{ $option }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                        <label class="mt-4 block text-sm font-semibold">
                                            {{ $exercise->exercise_type === 'REORDER' ? 'Nhập câu theo đúng thứ tự' : 'Câu trả lời' }}
                                            <input name="answers[{{ $exercise->id }}]" value="{{ $selectedAnswer }}" maxlength="5000" autocomplete="off" class="mt-1 block w-full rounded-xl border border-slate-200 px-3 py-3 font-normal focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                                        </label>
                                    @endif

                                    @if ($feedback && ! $feedback['is_correct'])
                                        <p class="mt-4 rounded-xl bg-amber-50 p-3 text-sm text-amber-950"><strong>Đáp án mẫu:</strong> {{ $feedback['expected'] }}</p>
                                    @endif
                                    @if ($feedback && $feedback['explanation'])
                                        <p class="mt-3 text-sm leading-6 text-slate-600">{{ $feedback['explanation'] }}</p>
                                    @endif
                                </article>
                            @endforeach
                            @if ($skillExercises->isNotEmpty())
                                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-3 font-bold text-white shadow-sm hover:bg-blue-700">
                                    {{ $skill === 'SPEAKING' ? 'Đánh dấu đã luyện nói' : 'Kiểm tra đáp án' }}
                                </button>
                            @endif
                        </form>
                    @endif
                </section>
            @endforeach
        </section>
    </main>
    @include('components.footer')
</body>
</html>
