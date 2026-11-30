<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ôn tập cá nhân - Zimora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/TraTuVung.css', 'resources/js/app.js'])
</head>
<body>
<div class="layout">
    <x-sidebar active="review" />
    <main class="main">
        <x-navbar-user title="Ôn tập" subtitle="Chọn bài theo chủ đề, trình độ HSK hoặc kỹ năng cần luyện" icon="fa-brain" />
        <div class="content review-workspace">
            @if ($reviewSummary['attempts'] > 0)
                <section class="review-progress-summary" aria-label="Tiến độ luyện tập đã lưu">
                    <h2 class="sr-only">Tiến độ cá nhân</h2>
                    <div><span>Bài học đã luyện</span><strong>{{ $reviewSummary['lessons'] }}</strong></div>
                    <div><span>Lượt luyện đã lưu</span><strong>{{ $reviewSummary['attempts'] }}</strong></div>
                    <div><span>Kỹ năng đã luyện</span><strong>{{ $reviewSummary['skills'] }}/4</strong></div>
                    @if ($progressBySkill !== [])
                        <div class="review-skill-progress">
                            @foreach ($progressBySkill as $skill => $score)
                                <span>{{ $skills[$skill] ?? $skill }}: {{ rtrim(rtrim(number_format($score, 2, '.', ''), '0'), '.') }}%</span>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <section class="review-catalog">
                <div class="review-catalog-heading">
                    <div>
                        <h1>Bài ôn tập</h1>
                        <p>{{ $exams->total() }} bài · Kết quả được lưu trong tiến độ tài khoản của bạn.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('review.user') }}" class="review-filter-form" data-auto-filter>
                    <label class="review-search-field">Tìm kiếm
                        <span class="review-search-input">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                            <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Tên bài, chủ đề hoặc mô tả">
                        </span>
                    </label>
                    <label>Chủ đề
                        <select name="topic">
                            <option value="">Tất cả chủ đề</option>
                            @foreach ($topics as $topic)
                                <option value="{{ $topic }}" @selected(($filters['topic'] ?? '') === $topic)>{{ $topic }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Trình độ HSK
                        <select name="level">
                            <option value="">Tất cả cấp độ</option>
                            @foreach (['HSK1','HSK2','HSK3','HSK4','HSK5','HSK6'] as $level)
                                <option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Kỹ năng
                        <select name="skill">
                            <option value="">Tất cả kỹ năng</option>
                            @foreach ($skills as $skill => $label)
                                <option value="{{ $skill }}" @selected(($filters['skill'] ?? '') === $skill)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <noscript><button type="submit" class="review-filter-submit">Lọc bài ôn tập</button></noscript>
                </form>

                @if ($exams->isEmpty())
                    <div class="review-empty-state">
                        <span aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
                        <h2>Chưa có bài ôn tập phù hợp</h2>
                        <p>Thử đổi từ khóa, chủ đề, cấp độ HSK hoặc kỹ năng. Bài chưa có câu hỏi sẽ không hiển thị.</p>
                    </div>
                @else
                    <div class="review-card-grid">
                        @foreach ($exams as $exam)
                            <article class="review-card">
                                <div class="review-card-topline">
                                    <div class="review-card-tags">
                                        <span class="review-topic-tag">{{ $exam->topic ?: 'Chưa phân loại' }}</span>
                                        @if ($exam->hsk_level)
                                            <span class="review-level-tag">{{ $exam->hsk_level }}</span>
                                        @endif
                                    </div>
                                    <span class="review-type-tag">Ôn tập</span>
                                </div>
                                <h2>{{ $exam->title }}</h2>
                                <p class="review-card-description">{{ $exam->description ?: 'Bài luyện tập theo kỹ năng đã chọn.' }}</p>
                                <div class="review-skill-list" aria-label="Kỹ năng trong bài">
                                    @foreach ($exam->skills as $skill)
                                        <span>{{ $skills[$skill] ?? $skill }}</span>
                                    @endforeach
                                </div>
                                <div class="review-card-meta">
                                    <span><i class="fa-regular fa-circle-question" aria-hidden="true"></i>{{ $exam->question_count }} câu</span>
                                    <span><i class="fa-regular fa-clock" aria-hidden="true"></i>{{ $exam->duration_minutes }} phút</span>
                                </div>
                                @if ($exam->latest_attempt)
                                    <p class="review-last-attempt">
                                        @if ($exam->latest_attempt->status === 'IN_PROGRESS')
                                            Bạn đang có lượt làm bài chưa nộp.
                                        @else
                                            Lần gần nhất: {{ $exam->latest_attempt->score }} / {{ $exam->latest_attempt->total_points }} điểm
                                        @endif
                                    </p>
                                @endif
                                <a href="{{ route('exams.show', $exam->id) }}" class="review-card-action">
                                    {{ $exam->latest_attempt && $exam->latest_attempt->status === 'IN_PROGRESS' ? 'Tiếp tục ôn tập' : 'Bắt đầu ôn tập' }}
                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </article>
                        @endforeach
                    </div>
                    <div class="review-pagination">{{ $exams->links() }}</div>
                @endif
            </section>
        </div>
    </main>
</div>
</body>
</html>
