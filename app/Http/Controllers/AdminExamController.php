<?php

namespace App\Http\Controllers;

use App\Support\ExamQuestionCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminExamController extends Controller
{
    private const HSK_LEVELS = ['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6'];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'topic' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', Rule::in(self::HSK_LEVELS)],
            'skill' => ['nullable', Rule::in(array_keys(ExamQuestionCatalog::SKILLS))],
            'type' => ['nullable', Rule::in(['PRACTICE', 'MOCK_TEST'])],
        ]);
        $query = DB::table('exams')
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
        if (isset($filters['type'])) {
            $query->where('exam_type', $filters['type']);
        }

        $exams = $query->orderByDesc('id')->paginate(12)->withQueryString();
        foreach ($exams as $exam) {
            $exam->skills = $this->decodeSkills($exam->skills_json);
        }

        return view('admin.exams.index', [
            'exams' => $exams,
            'filters' => $filters,
            'topics' => DB::table('exams')
                ->whereNotNull('topic')
                ->where('topic', '!=', '')
                ->distinct()
                ->orderBy('topic')
                ->pluck('topic'),
            'skills' => ExamQuestionCatalog::SKILLS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateExam($request);
        $data['exam_type'] ??= 'MOCK_TEST';
        $data['created_by'] = $request->user()->id;
        $examId = DB::table('exams')->insertGetId($data);

        return redirect()->route('admin.exams.show', $examId)
            ->with('status', 'Đã tạo bài thi. Hãy thêm các câu hỏi cho bài thi.');
    }

    public function show(int $exam): View
    {
        $examRecord = DB::table('exams')->where('id', $exam)->first();
        abort_if($examRecord === null, 404);
        $examRecord->skills = $this->decodeSkills($examRecord->skills_json);

        $questions = DB::table('questions')
            ->where('exam_id', $exam)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get();

        foreach ($questions as $question) {
            $question->options = $this->decodeOptions($question->options_json);
            $question->correct_option_indexes = $this->correctOptionIndexes($question);
        }

        return view('admin.exams.show', [
            'exam' => $examRecord,
            'questions' => $questions,
            'skills' => ExamQuestionCatalog::SKILLS,
        ]);
    }

    public function update(Request $request, int $exam): RedirectResponse
    {
        $this->findExam($exam);
        DB::table('exams')->where('id', $exam)->update($this->validateExam($request, $exam) + ['updated_at' => now()]);

        return back()->with('status', 'Đã cập nhật thông tin bài thi.');
    }

    public function destroy(int $exam): RedirectResponse
    {
        $this->findExam($exam);
        DB::table('exams')->where('id', $exam)->delete();

        return redirect()->route('admin.exams.index')->with('status', 'Đã xóa bài thi.');
    }

    public function storeQuestion(Request $request, int $exam): RedirectResponse
    {
        $examRecord = $this->findExam($exam);
        DB::table('questions')->insert($this->validatedQuestion(
            $request,
            $exam,
            $this->decodeSkills($examRecord->skills_json),
        ));

        return redirect()->route('admin.exams.show', $exam)
            ->with('status', 'Đã thêm câu hỏi vào bài thi.');
    }

    public function updateQuestion(Request $request, int $exam, int $question): RedirectResponse
    {
        $examRecord = $this->findExam($exam);
        abort_unless(
            DB::table('questions')->where('id', $question)->where('exam_id', $exam)->exists(),
            404,
        );
        DB::table('questions')->where('id', $question)->update($this->validatedQuestion(
            $request,
            $exam,
            $this->decodeSkills($examRecord->skills_json),
        ));

        return redirect()->route('admin.exams.show', $exam)
            ->with('status', 'Đã cập nhật câu hỏi.');
    }

    public function destroyQuestion(int $exam, int $question): RedirectResponse
    {
        $this->findExam($exam);
        $deleted = DB::table('questions')->where('id', $question)->where('exam_id', $exam)->delete();
        abort_if($deleted === 0, 404);

        return redirect()->route('admin.exams.show', $exam)
            ->with('status', 'Đã xóa câu hỏi.');
    }

    private function validateExam(Request $request, ?int $examId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'topic' => ['required', 'string', 'max:100'],
            'exam_type' => ['sometimes', 'required', Rule::in(['PRACTICE', 'MOCK_TEST'])],
            'description' => ['nullable', 'string'],
            'hsk_level' => ['nullable', Rule::in(self::HSK_LEVELS)],
            'skills' => ['required', 'array', 'min:1', 'max:4'],
            'skills.*' => ['required', 'string', 'distinct', Rule::in(array_keys(ExamQuestionCatalog::SKILLS))],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'pass_score' => ['required', 'numeric', 'between:0,100'],
            'is_published' => ['required', 'boolean'],
        ]);
        $selectedSkills = array_values($data['skills']);
        if ($examId !== null) {
            $usedSkills = DB::table('questions')
                ->where('exam_id', $examId)
                ->distinct()
                ->pluck('section')
                ->intersect(array_keys(ExamQuestionCatalog::SKILLS))
                ->values()
                ->all();
            $removedSkills = array_diff($usedSkills, $selectedSkills);
            if ($removedSkills !== []) {
                $labels = array_intersect_key(ExamQuestionCatalog::SECTIONS, array_flip($removedSkills));
                throw ValidationException::withMessages([
                    'skills' => 'Hãy xóa câu hỏi của kỹ năng '.implode(', ', $labels).' trước khi bỏ kỹ năng khỏi bài.',
                ]);
            }
        }
        $data['skills_json'] = json_encode($selectedSkills, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        unset($data['skills']);

        return $data;
    }

    private function validatedQuestion(Request $request, int $exam, array $enabledSkills): array
    {
        $questionInput = $request->input('question', []);
        $type = $questionInput['question_type'] ?? '';
        $section = $questionInput['section'] ?? '';
        $isChoiceType = \in_array($type, ExamQuestionCatalog::CHOICE_TYPES, true);
        $isMultipleSelect = $type === 'MULTI_SELECT';

        $rules = [
            'question' => ['required', 'array'],
            'question.section' => ['required', Rule::in(array_keys(ExamQuestionCatalog::SECTIONS))],
            'question.question_type' => ['required', Rule::in(array_keys(ExamQuestionCatalog::TYPES))],
            'question.prompt' => ['required', 'string', 'max:5000'],
            'question.passage' => ['nullable', 'string', 'max:20000'],
            'question.audio_url' => ['nullable', 'string', 'max:255'],
            'question.options' => ['nullable', 'array'],
            'question.options.*' => ['required', 'string', 'max:255', 'distinct:ignore_case'],
            'question.correct_options' => ['nullable', 'array'],
            'question.correct_options.*' => ['required', 'integer', 'min:0'],
            'question.correct_answer' => ['nullable', 'string', 'max:5000'],
            'question.points' => ['required', 'numeric', 'gt:0', 'max:999.99'],
            'question.order_index' => ['required', 'integer', 'min:0'],
        ];

        if ($section === 'LISTENING') {
            $rules['question.audio_url'] = ['required', 'string', 'max:255'];
        }
        if ($section === 'READING') {
            $rules['question.passage'] = ['required', 'string', 'max:20000'];
        }
        if ($isChoiceType) {
            $rules['question.options'] = ['required', 'array', 'min:2'];
            $rules['question.options.*'] = ['required', 'string', 'max:255', 'distinct:ignore_case'];
            $rules['question.correct_options'] = ['required', 'array', $isMultipleSelect ? 'min:2' : 'size:1'];
            $rules['question.correct_options.*'] = [
                'required',
                'integer',
                'min:0',
                'distinct',
            ];
        } elseif ($type === 'REORDER') {
            $rules['question.options'] = ['required', 'array', 'min:2'];
            $rules['question.options.*'] = ['required', 'string', 'max:255', 'distinct:ignore_case'];
        } else {
            $rules['question.correct_answer'] = ['required', 'string', 'max:5000'];
        }

        $data = $request->validate($rules)['question'];
        if (! \in_array($data['section'], $enabledSkills, true)) {
            $skill = ExamQuestionCatalog::SECTIONS[$data['section']] ?? $data['section'];
            throw ValidationException::withMessages([
                'question.section' => "Bài này chưa bật kỹ năng {$skill}. Hãy chỉnh sửa kỹ năng của bài trước.",
            ]);
        }
        $options = array_values(array_map('trim', $data['options'] ?? []));
        $correctAnswer = trim($data['correct_answer'] ?? '');

        if ($isChoiceType) {
            $indexes = array_map('intval', $data['correct_options']);
            foreach ($indexes as $index) {
                if (! \array_key_exists($index, $options)) {
                    abort(422, 'Đáp án đúng không khớp với danh sách lựa chọn.');
                }
            }
            $answers = array_map(static fn (int $index): string => $options[$index], $indexes);
            $correctAnswer = $isMultipleSelect
                ? json_encode($answers, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
                : $answers[0];
        }

        return [
            'exam_id' => $exam,
            'section' => $data['section'],
            'question_type' => $data['question_type'],
            'passage' => $data['passage'] ?? null,
            'prompt' => $data['prompt'],
            'audio_url' => $data['audio_url'] ?? null,
            'options_json' => $options === []
                ? null
                : json_encode($options, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'correct_answer' => $correctAnswer,
            'points' => $data['points'],
            'order_index' => $data['order_index'],
        ];
    }

    private function findExam(int $exam): object
    {
        $record = DB::table('exams')->where('id', $exam)->first();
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

    private function decodeOptions(?string $optionsJson): array
    {
        if ($optionsJson === null || $optionsJson === '') {
            return [];
        }

        $options = json_decode($optionsJson, true, 512, JSON_THROW_ON_ERROR);
        if (! \is_array($options)) {
            throw new \UnexpectedValueException('Stored exam question options must be a JSON array.');
        }

        return array_values($options);
    }

    private function correctOptionIndexes(object $question): array
    {
        if (! ExamQuestionCatalog::isChoiceType($question->question_type)) {
            return [];
        }

        $answers = $question->question_type === 'MULTI_SELECT'
            ? json_decode($question->correct_answer, true, 512, JSON_THROW_ON_ERROR)
            : [$question->correct_answer];
        if (! \is_array($answers)) {
            throw new \UnexpectedValueException('Stored exam question answers must be valid.');
        }

        $indexes = [];
        foreach ($question->options as $index => $option) {
            if (\in_array($option, $answers, true)) {
                $indexes[] = $index;
            }
        }

        return $indexes;
    }
}
