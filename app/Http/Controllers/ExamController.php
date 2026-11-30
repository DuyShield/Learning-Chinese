<?php

namespace App\Http\Controllers;

use App\Support\ExamQuestionCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ExamController extends Controller
{
    private const HSK_LEVELS = ['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6'];

    public function index(Request $request): View
    {
        $exams = DB::table('exams')
            ->where('is_published', true)
            ->where('exam_type', 'MOCK_TEST')
            ->select('exams.*')
            ->selectSub(
                DB::table('questions')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('questions.exam_id', 'exams.id'),
                'question_count',
            )
            ->orderBy('hsk_level')
            ->orderBy('title')
            ->paginate(12);

        $latestAttempts = DB::table('exam_attempts')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->get()
            ->unique('exam_id')
            ->keyBy('exam_id');

        foreach ($exams as $exam) {
            $exam->latest_attempt = $latestAttempts->get($exam->id);
        }

        return view('pages.exams.index', ['exams' => $exams]);
    }

    public function reviewIndex(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'topic' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', Rule::in(self::HSK_LEVELS)],
            'skill' => ['nullable', Rule::in(array_keys(ExamQuestionCatalog::SKILLS))],
        ]);
        $query = DB::table('exams')
            ->where('is_published', true)
            ->where('exam_type', 'PRACTICE')
            ->whereExists(function ($questions): void {
                $questions->selectRaw('1')
                    ->from('questions')
                    ->whereColumn('questions.exam_id', 'exams.id');
            })
            ->select('exams.*')
            ->selectSub(
                DB::table('questions')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('questions.exam_id', 'exams.id'),
                'question_count',
            );
        if (($filters['q'] ?? '') !== '') {
            $term = '%'.$filters['q'].'%';
            $query->where(fn ($matches) => $matches
                ->where('title', 'like', $term)
                ->orWhere('topic', 'like', $term)
                ->orWhere('description', 'like', $term));
        }
        if (($filters['topic'] ?? '') !== '') {
            $query->where('topic', $filters['topic']);
        }
        if (isset($filters['level'])) {
            $query->where('hsk_level', $filters['level']);
        }
        if (isset($filters['skill'])) {
            $query->where('skills_json', 'like', '%"'.$filters['skill'].'"%');
        }

        $exams = $query->orderBy('topic')->orderBy('hsk_level')->orderBy('title')
            ->paginate(12)->withQueryString();
        foreach ($exams as $exam) {
            $exam->skills = $this->decodeSkills($exam->skills_json);
        }
        $examIds = $exams->getCollection()->pluck('id');
        $latestAttempts = $examIds->isEmpty()
            ? collect()
            : DB::table('exam_attempts')
                ->where('user_id', $request->user()->id)
                ->whereIn('exam_id', $examIds)
                ->orderByDesc('id')
                ->get()
                ->unique('exam_id')
                ->keyBy('exam_id');
        foreach ($exams as $exam) {
            $exam->latest_attempt = $latestAttempts->get($exam->id);
        }

        $reviewLogs = DB::table('review_logs')
            ->where('user_id', $request->user()->id)
            ->whereNotNull('lesson_id')
            ->get();
        $progressBySkill = $reviewLogs
            ->filter(fn ($log): bool => $log->score !== null)
            ->groupBy('skill')
            ->map(fn ($logs): float => (float) $logs->avg('score'))
            ->all();

        return view('pages.reviews.index', [
            'exams' => $exams,
            'filters' => $filters,
            'topics' => DB::table('exams')
                ->where('is_published', true)
                ->where('exam_type', 'PRACTICE')
                ->whereNotNull('topic')
                ->where('topic', '!=', '')
                ->whereExists(function ($questions): void {
                    $questions->selectRaw('1')
                        ->from('questions')
                        ->whereColumn('questions.exam_id', 'exams.id');
                })
                ->distinct()
                ->orderBy('topic')
                ->pluck('topic'),
            'skills' => ExamQuestionCatalog::SKILLS,
            'progressBySkill' => $progressBySkill,
            'reviewSummary' => [
                'lessons' => $reviewLogs->pluck('lesson_id')->unique()->count(),
                'attempts' => $reviewLogs->count(),
                'skills' => $reviewLogs->pluck('skill')->unique()->count(),
            ],
        ]);
    }

    public function show(Request $request, int $exam): View|RedirectResponse
    {
        $examRecord = $this->findPublishedExam($exam);
        $examRecord->skills = $this->decodeSkills($examRecord->skills_json);
        $latestAttempt = DB::table('exam_attempts')
            ->where('user_id', $request->user()->id)
            ->where('exam_id', $exam)
            ->orderByDesc('id')
            ->first();

        if ($latestAttempt && $latestAttempt->status === 'IN_PROGRESS') {
            return redirect()->route('exams.take', [$exam, $latestAttempt->id]);
        }

        $questionCount = DB::table('questions')->where('exam_id', $exam)->count();

        return view('pages.exams.show', [
            'exam' => $examRecord,
            'questionCount' => $questionCount,
            'latestAttempt' => $latestAttempt,
        ]);
    }

    public function start(Request $request, int $exam): RedirectResponse
    {
        $examRecord = $this->findPublishedExam($exam);
        $questionCount = DB::table('questions')->where('exam_id', $exam)->count();
        if ($questionCount === 0) {
            return redirect()->route('exams.show', $exam)
                ->withErrors(['exam' => 'Bài thi chưa có câu hỏi nên chưa thể bắt đầu.']);
        }

        $activeAttempt = DB::table('exam_attempts')
            ->where('user_id', $request->user()->id)
            ->where('exam_id', $exam)
            ->where('status', 'IN_PROGRESS')
            ->orderByDesc('id')
            ->first();

        if ($activeAttempt !== null) {
            if ($this->isPastSubmissionDeadline($activeAttempt, $examRecord)) {
                $this->finishAttempt($activeAttempt->id, $exam, $request->user()->id, []);
            } else {
                return redirect()->route('exams.take', [$exam, $activeAttempt->id]);
            }
        }

        $attemptId = DB::table('exam_attempts')->insertGetId([
            'user_id' => $request->user()->id,
            'exam_id' => $exam,
            'status' => 'IN_PROGRESS',
            'started_at' => now(),
        ]);

        return redirect()->route('exams.take', [$exam, $attemptId]);
    }

    public function take(Request $request, int $exam, int $attempt): View|RedirectResponse
    {
        $examRecord = $this->findExamForAttempt($exam, $attempt, $request->user()->id);
        $attemptRecord = DB::table('exam_attempts')->where('id', $attempt)->first();
        if ($attemptRecord->status === 'SUBMITTED') {
            return redirect()->route('exams.result', [$exam, $attempt]);
        }
        if ($this->isPastSubmissionDeadline($attemptRecord, $examRecord)) {
            $this->finishAttempt($attempt, $exam, $request->user()->id, []);

            return redirect()->route('exams.result', [$exam, $attempt]);
        }

        $questions = $this->loadQuestions($exam);
        foreach ($questions as $question) {
            if ($question->question_type === 'REORDER') {
                shuffle($question->options);
            }
        }

        $deadline = Carbon::parse($attemptRecord->started_at)->addMinutes($examRecord->duration_minutes);

        return view('pages.exams.take', [
            'exam' => $examRecord,
            'attempt' => $attemptRecord,
            'questions' => $questions,
            'deadline' => $deadline,
        ]);
    }

    public function submit(Request $request, int $exam, int $attempt): RedirectResponse
    {
        $examRecord = $this->findExamForAttempt($exam, $attempt, $request->user()->id);
        $attemptRecord = DB::table('exam_attempts')->where('id', $attempt)->first();
        if ($attemptRecord->status === 'SUBMITTED') {
            return redirect()->route('exams.result', [$exam, $attempt]);
        }

        $questions = $this->loadQuestions($exam);
        $submitted = $request->input('answers', []);
        if (! \is_array($submitted)) {
            throw ValidationException::withMessages(['answers' => 'Định dạng câu trả lời không hợp lệ.']);
        }
        $questionIds = $questions->mapWithKeys(static fn (object $question): array => [(string) $question->id => true]);
        foreach (array_keys($submitted) as $questionId) {
            if (! isset($questionIds[(string) $questionId])) {
                throw ValidationException::withMessages(['answers' => 'Có câu trả lời không thuộc bài thi này.']);
            }
        }

        $rules = ['answers' => ['nullable', 'array']];
        foreach ($questions as $question) {
            $path = 'answers.'.$question->id;
            if ($question->question_type === 'MULTI_SELECT') {
                $rules[$path] = ['nullable', 'array'];
                $rules[$path.'.*'] = ['required', 'string', 'max:1000'];
            } else {
                $rules[$path] = ['nullable', 'string', 'max:5000'];
            }
        }
        $validatedAnswers = $request->validate($rules)['answers'] ?? [];

        if ($this->isPastSubmissionDeadline($attemptRecord, $examRecord)) {
            $validatedAnswers = [];
        }

        $this->finishAttempt($attempt, $exam, $request->user()->id, $validatedAnswers);

        return redirect()->route('exams.result', [$exam, $attempt]);
    }

    public function result(Request $request, int $exam, int $attempt): View|RedirectResponse
    {
        $examRecord = $this->findExamForAttempt($exam, $attempt, $request->user()->id);
        $attemptRecord = DB::table('exam_attempts')->where('id', $attempt)->first();
        if ($attemptRecord->status !== 'SUBMITTED') {
            return redirect()->route('exams.take', [$exam, $attempt]);
        }

        $answers = DB::table('exam_attempt_answers')
            ->where('attempt_id', $attempt)
            ->get()
            ->keyBy('question_id');
        $questions = $this->loadQuestions($exam);

        return view('pages.exams.result', [
            'exam' => $examRecord,
            'attempt' => $attemptRecord,
            'questions' => $questions,
            'answers' => $answers,
        ]);
    }

    private function finishAttempt(int $attemptId, int $examId, int $userId, array $answers): void
    {
        DB::transaction(function () use ($attemptId, $examId, $userId, $answers): void {
            $attempt = DB::table('exam_attempts')->where('id', $attemptId)->lockForUpdate()->first();
            abort_unless(
                $attempt !== null
                    && (int) $attempt->exam_id === $examId
                    && (int) $attempt->user_id === $userId,
                404,
            );
            if ($attempt->status === 'SUBMITTED') {
                return;
            }

            $questions = $this->loadQuestions($examId);
            $score = 0.0;
            $totalPoints = 0.0;

            foreach ($questions as $question) {
                $answer = $answers[$question->id] ?? null;
                $isCorrect = ExamQuestionCatalog::isCorrect(
                    $question->question_type,
                    $question->correct_answer,
                    $answer,
                    $question->options,
                );
                $points = (float) $question->points;
                $earnedPoints = $isCorrect ? $points : 0.0;
                $score += $earnedPoints;
                $totalPoints += $points;

                DB::table('exam_attempt_answers')->updateOrInsert(
                    ['attempt_id' => $attemptId, 'question_id' => $question->id],
                    [
                        'user_answer' => $answer === null || $answer === '' || $answer === []
                            ? null
                            : (\is_array($answer)
                                ? json_encode(array_values($answer), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
                                : $answer),
                        'is_correct' => $isCorrect,
                        'earned_points' => $earnedPoints,
                    ],
                );
            }

            $score = round($score, 2);
            $totalPoints = round($totalPoints, 2);
            $passed = $totalPoints > 0
                && $score / $totalPoints * 100 >= (float) DB::table('exams')->where('id', $examId)->value('pass_score');

            DB::table('exam_attempts')->where('id', $attemptId)->update([
                'status' => 'SUBMITTED',
                'score' => $score,
                'total_points' => $totalPoints,
                'is_passed' => $passed,
                'submitted_at' => now(),
            ]);
        });
    }

    private function loadQuestions(int $exam): \Illuminate\Support\Collection
    {
        $questions = DB::table('questions')
            ->where('exam_id', $exam)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get();

        foreach ($questions as $question) {
            if ($question->options_json === null || $question->options_json === '') {
                $question->options = [];
                continue;
            }
            $options = json_decode($question->options_json, true, 512, JSON_THROW_ON_ERROR);
            if (! \is_array($options)) {
                throw new \UnexpectedValueException('Stored exam question options must be a JSON array.');
            }
            $question->options = array_values($options);
        }

        return $questions;
    }

    private function findPublishedExam(int $exam): object
    {
        $record = DB::table('exams')->where('id', $exam)->where('is_published', true)->first();
        abort_if($record === null, 404);

        return $record;
    }

    private function decodeSkills(?string $skillsJson): array
    {
        if ($skillsJson === null || $skillsJson === '') {
            return array_keys(ExamQuestionCatalog::SKILLS);
        }

        $skills = json_decode($skillsJson, true, 512, JSON_THROW_ON_ERROR);
        if (! \is_array($skills) || ! \array_is_list($skills)) {
            throw new \UnexpectedValueException('Stored exam skills must be a JSON array.');
        }
        foreach ($skills as $skill) {
            if (! \is_string($skill) || ! \array_key_exists($skill, ExamQuestionCatalog::SKILLS)) {
                throw new \UnexpectedValueException('Stored exam skills contain an unsupported value.');
            }
        }

        return array_values(array_unique($skills));
    }

    private function findExamForAttempt(int $exam, int $attempt, int $userId): object
    {
        $examRecord = DB::table('exams')->where('id', $exam)->first();
        abort_if($examRecord === null, 404);
        abort_unless(
            DB::table('exam_attempts')
                ->where('id', $attempt)
                ->where('exam_id', $exam)
                ->where('user_id', $userId)
                ->exists(),
            404,
        );

        return $examRecord;
    }

    private function isPastSubmissionDeadline(object $attempt, object $exam): bool
    {
        return now()->greaterThan(
            Carbon::parse($attempt->started_at)
                ->addMinutes((int) $exam->duration_minutes)
                ->addSeconds(30),
        );
    }
}
