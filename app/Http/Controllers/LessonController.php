<?php

namespace App\Http\Controllers;

use App\Support\ExamQuestionCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class LessonController extends Controller
{
    private const SKILLS = [
        'LISTENING' => ['label' => 'Nghe', 'icon' => 'fa-headphones'],
        'SPEAKING' => ['label' => 'Nói', 'icon' => 'fa-microphone'],
        'READING' => ['label' => 'Đọc', 'icon' => 'fa-book-open'],
        'WRITING' => ['label' => 'Viết', 'icon' => 'fa-pen'],
    ];

    public function index(Request $request): View
    {
        return $this->renderCatalog($request, 'lessons');
    }

    public function reviewGuest(Request $request): View|RedirectResponse
    {
        if ($request->user() !== null) {
            return redirect()->route('review.user');
        }

        return $this->renderCatalog($request, 'guest_review');
    }

    public function reviewUser(Request $request): View
    {
        return $this->renderCatalog($request, 'user_review');
    }

    public function reviewLessonGuest(Request $request, int $lesson): View|RedirectResponse
    {
        if ($request->user() !== null) {
            return redirect()->route('review.lesson.user', $lesson);
        }

        return $this->renderLesson($this->findPublishedLesson($lesson), 'LISTENING', null, [], true);
    }

    public function reviewLessonUser(int $lesson): View
    {
        return $this->renderLesson($this->findPublishedLesson($lesson), 'LISTENING', null, [], true);
    }

    private function renderCatalog(Request $request, string $catalogMode): View
    {
        $filters = $request->validate([
            'topic' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', Rule::in(['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6'])],
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $query = DB::table('lessons')
            ->where('is_published', true)
            ->select('lessons.*')
            ->selectSub(
                DB::table('exercises')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('exercises.lesson_id', 'lessons.id')
                    ->whereIn('exercises.skill', array_keys(self::SKILLS)),
                'exercise_count',
            );

        if (($filters['topic'] ?? '') !== '') {
            $query->where('topic', $filters['topic']);
        }
        if (isset($filters['level'])) {
            $query->where('hsk_level', $filters['level']);
        }
        if (($filters['q'] ?? '') !== '') {
            $term = '%'.$filters['q'].'%';
            $query->where(fn ($matches) => $matches
                ->where('title', 'like', $term)
                ->orWhere('description', 'like', $term)
                ->orWhere('topic', 'like', $term));
        }

        $lessons = $query->orderBy('topic')->orderBy('order_index')->orderBy('title')
            ->paginate(12)->withQueryString();
        $progressByLesson = collect();
        $reviewSummary = ['lessons' => 0, 'attempts' => 0, 'skills' => 0];

        if ($catalogMode === 'user_review') {
            $attempts = DB::table('review_logs')
                ->where('user_id', $request->user()->id)
                ->whereNotNull('lesson_id')
                ->orderByDesc('id')
                ->get();
            $reviewSummary = [
                'lessons' => $attempts->pluck('lesson_id')->unique()->count(),
                'attempts' => $attempts->count(),
                'skills' => $attempts->pluck('skill')->unique()->count(),
            ];
            $lessonIds = $lessons->getCollection()->pluck('id');
            $progressByLesson = $attempts
                ->whereIn('lesson_id', $lessonIds)
                ->groupBy('lesson_id')
                ->map(static fn (Collection $lessonAttempts): Collection => $lessonAttempts
                    ->groupBy('skill')
                    ->map(static function (Collection $skillAttempts): array {
                        $latest = $skillAttempts->first();

                        return [
                            'attempts' => $skillAttempts->count(),
                            'score' => $latest->score,
                            'last_attempt' => $latest->created_at,
                        ];
                    }));
        }

        return view('pages.lessons.index', [
            'lessons' => $lessons,
            'topics' => DB::table('lessons')->where('is_published', true)
                ->distinct()->orderBy('topic')->pluck('topic'),
            'filters' => $filters,
            'pageTitle' => match ($catalogMode) {
                'guest_review' => 'Ôn tập',
                'user_review' => 'Ôn tập cá nhân',
                default => 'Bài học',
            },
            'catalogMode' => $catalogMode,
            'catalogRoute' => match ($catalogMode) {
                'guest_review' => 'review.index',
                'user_review' => 'review.user',
                default => 'lessons.index',
            },
            'skills' => self::SKILLS,
            'progressByLesson' => $progressByLesson,
            'reviewSummary' => $reviewSummary,
        ]);
    }

    public function show(Request $request, int $lesson): View
    {
        $filters = $request->validate([
            'skill' => ['nullable', Rule::in(array_keys(self::SKILLS))],
        ]);

        return $this->renderLesson(
            $this->findPublishedLesson($lesson),
            $filters['skill'] ?? 'LISTENING',
        );
    }

    public function check(Request $request, int $lesson): View
    {
        return $this->checkLessonAnswers($request, $lesson, false);
    }

    public function checkReview(Request $request, int $lesson): View
    {
        return $this->checkLessonAnswers($request, $lesson, true);
    }

    private function checkLessonAnswers(Request $request, int $lesson, bool $isReviewMode): View
    {
        $data = $request->validate([
            'skill' => ['required', Rule::in(array_keys(self::SKILLS))],
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:5000'],
        ]);
        $lessonRecord = $this->findPublishedLesson($lesson);
        $exercises = $this->loadExercises($lesson)
            ->where('skill', $data['skill'])
            ->keyBy('id');
        $answers = $data['answers'] ?? [];

        foreach (array_keys($answers) as $exerciseId) {
            if (! $exercises->has((int) $exerciseId)) {
                throw ValidationException::withMessages([
                    'answers' => 'Có câu trả lời không thuộc kỹ năng của bài học này.',
                ]);
            }
        }

        $gradable = $exercises->reject(
            static fn (object $exercise): bool => $exercise->exercise_type === 'SPEAK',
        );
        $feedback = [];
        $correctCount = 0;
        foreach ($gradable as $exercise) {
            $answer = $answers[$exercise->id] ?? null;
            $isCorrect = $this->isCorrect($exercise, $answer);
            $correctCount += $isCorrect ? 1 : 0;
            $feedback[$exercise->id] = [
                'is_correct' => $isCorrect,
                'expected' => $exercise->correct_answer,
                'explanation' => $exercise->explanation,
            ];
        }

        $result = [
            'correct' => $correctCount,
            'total' => $gradable->count(),
            'feedback' => $feedback,
        ];

        if ($request->user() !== null && $exercises->isNotEmpty()) {
            DB::table('review_logs')->insert([
                'user_id' => $request->user()->id,
                'lesson_id' => $lesson,
                'skill' => $data['skill'],
                'user_answer' => null,
                'is_correct' => null,
                'score' => $result['total'] > 0
                    ? round($result['correct'] / $result['total'] * 100, 2)
                    : null,
                'audio_url' => null,
                'feedback_json' => json_encode([
                    'correct' => $result['correct'],
                    'total' => $result['total'],
                    'completed' => true,
                ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'time_spent_seconds' => null,
                'created_at' => now(),
            ]);
        }

        return $this->renderLesson(
            $lessonRecord,
            $data['skill'],
            $result,
            $answers,
            $isReviewMode,
        );
    }

    private function renderLesson(
        object $lesson,
        string $activeSkill,
        ?array $result = null,
        array $answers = [],
        bool $isReviewMode = false,
    ): View {
        $exercisesBySkill = $this->loadExercises((int) $lesson->id)->groupBy('skill');
        $vocabularies = DB::table('vocabularies')
            ->where('lesson_id', $lesson->id)
            ->orderBy('hanzi')
            ->get();
        $grammarPoints = DB::table('grammar_points')
            ->where('lesson_id', $lesson->id)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get();
        $grammarExamples = $grammarPoints->isEmpty()
            ? collect()
            : DB::table('grammar_examples')
                ->whereIn('grammar_point_id', $grammarPoints->pluck('id'))
                ->orderBy('order_index')
                ->orderBy('id')
                ->get()
                ->groupBy('grammar_point_id');
        $lesson->images = $this->decodeLessonImages($lesson->images_json);

        return view('pages.lessons.show', [
            'lesson' => $lesson,
            'vocabularies' => $vocabularies,
            'grammarPoints' => $grammarPoints,
            'grammarExamples' => $grammarExamples,
            'skills' => self::SKILLS,
            'activeSkill' => $activeSkill,
            'exercisesBySkill' => $exercisesBySkill,
            'result' => $result,
            'submittedAnswers' => $answers,
            'isReviewMode' => $isReviewMode,
        ]);
    }

    private function findPublishedLesson(int $lesson): object
    {
        $record = DB::table('lessons')
            ->where('id', $lesson)
            ->where('is_published', true)
            ->first();
        abort_if($record === null, 404);

        return $record;
    }

    private function loadExercises(int $lesson): Collection
    {
        $exercises = DB::table('exercises')
            ->where('lesson_id', $lesson)
            ->whereIn('skill', array_keys(self::SKILLS))
            ->orderBy('id')
            ->get();

        foreach ($exercises as $exercise) {
            $options = $exercise->options_json === null || $exercise->options_json === ''
                ? []
                : json_decode($exercise->options_json, true, 512, JSON_THROW_ON_ERROR);
            if (! \is_array($options) || ! \array_is_list($options)) {
                throw new \UnexpectedValueException('Stored lesson exercise options must be a JSON array.');
            }
            $exercise->options = $options;
        }

        return $exercises;
    }

    private function decodeLessonImages(?string $imagesJson): array
    {
        if ($imagesJson === null || $imagesJson === '') {
            return [];
        }

        $images = json_decode($imagesJson, true, 512, JSON_THROW_ON_ERROR);
        if (! \is_array($images) || ! array_is_list($images)) {
            throw new \UnexpectedValueException('Stored lesson images must be a JSON array.');
        }

        foreach ($images as $image) {
            if (! \is_string($image)) {
                throw new \UnexpectedValueException('Stored lesson image paths must be strings.');
            }
        }

        return $images;
    }

    private function isCorrect(object $exercise, ?string $answer): bool
    {
        if ($answer === null || trim($answer) === '') {
            return false;
        }

        if (\in_array($exercise->exercise_type, ['MULTIPLE_CHOICE', 'TRUE_FALSE'], true)) {
            $isAllowedOption = collect($exercise->options)->contains(
                static fn (string $option): bool => ExamQuestionCatalog::normalizeAnswer($option)
                    === ExamQuestionCatalog::normalizeAnswer($answer),
            );
            if (! $isAllowedOption) {
                return false;
            }
        }

        return ExamQuestionCatalog::normalizeAnswer($answer)
            === ExamQuestionCatalog::normalizeAnswer($exercise->correct_answer);
    }
}
