<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\ExamQuestionCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;

class AdminController extends Controller
{
    private const HSK_LEVELS = ['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6'];

    private const RESOURCES = [
        'lessons' => [
            'label' => 'Bài học',
            'table' => 'lessons',
            'fields' => ['title', 'topic', 'description', 'hsk_level', 'order_index', 'content', 'audio_url', 'is_published'],
            'columns' => ['title', 'topic', 'hsk_level', 'order_index', 'is_published'],
            'search' => ['title', 'topic', 'description', 'content'],
        ],
        'exercises' => [
            'label' => 'Bài tập',
            'table' => 'exercises',
            'fields' => ['lesson_id', 'skill', 'exercise_type', 'hsk_level', 'passage', 'passage_pinyin', 'question_text', 'audio_url', 'options_json', 'correct_answer', 'explanation'],
            'columns' => ['question_text', 'lesson_id', 'skill', 'exercise_type', 'hsk_level'],
            'search' => ['question_text', 'passage', 'correct_answer'],
        ],
        'exams' => [
            'label' => 'Bài thi',
            'table' => 'exams',
            'fields' => ['title', 'description', 'hsk_level', 'duration_minutes', 'pass_score', 'is_published'],
            'columns' => ['title', 'hsk_level', 'duration_minutes', 'is_published'],
            'search' => ['title', 'description'],
        ],
        'questions' => [
            'label' => 'Câu hỏi trong đề',
            'table' => 'questions',
            'fields' => ['exam_id', 'section', 'question_type', 'passage', 'prompt', 'audio_url', 'options_json', 'correct_answer', 'points', 'order_index'],
            'columns' => ['prompt', 'exam_id', 'section', 'question_type', 'points'],
            'search' => ['prompt', 'passage', 'correct_answer'],
        ],
        'vocabularies' => [
            'label' => 'Từ vựng',
            'table' => 'vocabularies',
            'fields' => ['lesson_id', 'hanzi', 'pinyin', 'meaning', 'part_of_speech', 'hsk_level', 'audio_url', 'example_hanzi', 'example_pinyin', 'example_meaning', 'example_audio_url'],
            'columns' => ['hanzi', 'pinyin', 'meaning', 'part_of_speech', 'hsk_level'],
            'search' => ['hanzi', 'pinyin', 'meaning', 'example_hanzi'],
        ],
        'grammar' => [
            'label' => 'Ngữ pháp',
            'table' => 'grammar_points',
            'fields' => ['lesson_id', 'title', 'structure', 'explanation', 'note', 'hsk_level', 'order_index'],
            'columns' => ['title', 'structure', 'hsk_level', 'order_index'],
            'search' => ['title', 'structure', 'explanation', 'note'],
        ],
    ];

    public function dashboard(): View
    {
        $stats = [
            'users' => DB::table('users')->count(),
            'active_users' => DB::table('users')->where('is_active', true)->count(),
            'vocabularies' => DB::table('vocabularies')->count(),
            'grammar' => DB::table('grammar_points')->count(),
            'lessons' => DB::table('lessons')->count(),
            'exams' => DB::table('exams')->count(),
            'questions' => DB::table('questions')->count(),
            'attempts' => DB::table('exam_attempts')->count(),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentUsers' => DB::table('users')->latest('created_at')->limit(6)->get(),
            'recentAttempts' => DB::table('exam_attempts')
                ->join('users', 'users.id', '=', 'exam_attempts.user_id')
                ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
                ->select('exam_attempts.*', 'users.full_name', 'exams.title as exam_title')
                ->latest('exam_attempts.started_at')
                ->limit(8)
                ->get(),
        ]);
    }

    public function contentIndex(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'resource' => ['nullable', Rule::in(array_keys(self::RESOURCES))],
            'q' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', Rule::in(self::HSK_LEVELS)],
            'topic' => ['nullable', 'string', 'max:100'],
            'part_of_speech' => ['nullable', 'string', 'max:30'],
            'section' => ['nullable', Rule::in(['VOCAB', 'LISTENING', 'SPEAKING', 'READING', 'WRITING'])],
            'skill' => ['nullable', Rule::in(['LISTENING', 'SPEAKING', 'READING', 'WRITING'])],
            'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
        ]);
        $resource = $data['resource'] ?? 'lessons';
        if (\in_array($resource, ['exams', 'questions'], true)) {
            return redirect()->route('admin.exams.index');
        }
        $config = self::RESOURCES[$resource];
        $query = DB::table($config['table']);

        if ($resource === 'questions') {
            $query->leftJoin('exams', 'questions.exam_id', '=', 'exams.id')
                ->select('questions.*', 'exams.title as exam_title');
        } elseif ($resource === 'exercises') {
            $query->leftJoin('lessons', 'exercises.lesson_id', '=', 'lessons.id')
                ->select('exercises.*', 'lessons.title as lesson_title');
        }

        if (($data['q'] ?? '') !== '') {
            $term = '%' . $data['q'] . '%';
            $query->where(function (Builder $matches) use ($config, $term, $resource) {
                foreach ($config['search'] as $column) {
                    $prefix = \in_array($resource, ['questions', 'exercises'], true) ? $resource . '.' : '';
                    $matches->orWhere($prefix . $column, 'like', $term);
                }
                if ($resource === 'questions') {
                    $matches->orWhere('exams.title', 'like', $term);
                } elseif ($resource === 'exercises') {
                    $matches->orWhere('lessons.title', 'like', $term);
                }
            });
        }

        if (isset($data['level']) && \in_array('hsk_level', $config['fields'], true)) {
            $query->where($config['table'] . '.hsk_level', $data['level']);
        }
        if (($data['topic'] ?? '') !== '') {
            if ($resource === 'lessons') {
                $query->where('lessons.topic', $data['topic']);
            } elseif (\in_array($resource, ['vocabularies', 'grammar'], true)) {
                $query->whereIn(
                    $config['table'] . '.lesson_id',
                    DB::table('lessons')->select('id')->where('topic', $data['topic']),
                );
            }
        }
        if (($data['part_of_speech'] ?? '') !== '' && $resource === 'vocabularies') {
            $query->where('vocabularies.part_of_speech', $data['part_of_speech']);
        }
        if (isset($data['section']) && $resource === 'questions') {
            $query->where('questions.section', $data['section']);
        }
        if (isset($data['skill']) && $resource === 'exercises') {
            $query->where('exercises.skill', $data['skill']);
        }
        if (isset($data['lesson_id']) && \in_array($resource, ['vocabularies', 'grammar', 'exercises'], true)) {
            $query->where($config['table'] . '.lesson_id', $data['lesson_id']);
        }

        $rows = $query->orderByDesc($config['table'] . '.id')->paginate(20)->withQueryString();
        if ($resource === 'exercises') {
            foreach ($rows as $row) {
                $row->options_json = $this->decodeExerciseOptions($row->options_json);
            }
        } elseif ($resource === 'grammar' && $rows->isNotEmpty()) {
            $examplesByPoint = DB::table('grammar_examples')
                ->whereIn('grammar_point_id', $rows->getCollection()->pluck('id'))
                ->orderBy('order_index')
                ->orderBy('id')
                ->get()
                ->groupBy('grammar_point_id');

            foreach ($rows as $row) {
                $row->examples = $examplesByPoint->get($row->id, collect())
                    ->map(static fn(object $example): string => implode(' | ', [
                        $example->hanzi,
                        $example->pinyin ?? '',
                        $example->meaning,
                    ]))
                    ->implode("\n");
            }
        }

        $fields = $this->contentFields($resource);

        return view('admin.content', [
            'resource' => $resource,
            'config' => $config,
            'rows' => $rows,
            'fields' => $fields,
            'partOfSpeechOptions' => $fields['part_of_speech']['options'] ?? [],
            'topics' => DB::table('lessons')
                ->whereNotNull('topic')
                ->where('topic', '!=', '')
                ->distinct()
                ->orderBy('topic')
                ->pluck('topic'),
            'lessons' => DB::table('lessons')->orderBy('order_index')->orderBy('title')->get(['id', 'title']),
            'exams' => DB::table('exams')->orderBy('title')->get(['id', 'title']),
            'filters' => $data,
            'relatedLesson' => isset($data['lesson_id'])
                ? DB::table('lessons')->where('id', $data['lesson_id'])->first(['id', 'title'])
                : null,
        ]);
    }

    public function lessonWorkspaceCreate(): View
    {
        return view('admin.lesson-workspace', [
            'lesson' => null,
        ]);
    }

    public function lessonWorkspace(int $lesson): View
    {
        $lessonRecord = DB::table('lessons')->where('id', $lesson)->first();
        abort_if($lessonRecord === null, 404);
        $lessonRecord->images = $this->decodeLessonImages($lessonRecord->images_json);

        return view('admin.lesson-workspace', [
            'lesson' => $lessonRecord,
            'contentCounts' => [
                'vocabularies' => DB::table('vocabularies')->where('lesson_id', $lesson)->count(),
                'grammar' => DB::table('grammar_points')->where('lesson_id', $lesson)->count(),
                'exercises' => DB::table('exercises')->where('lesson_id', $lesson)->count(),
            ],
        ]);
    }

    public function lessonVocabularyStore(Request $request, int $lesson): RedirectResponse
    {
        $this->ensureLessonExists($lesson);
        $data = $this->validateLessonVocabulary($request);
        $now = now();

        DB::table('vocabularies')->insert($data + [
            'lesson_id' => $lesson,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return redirect()->route('admin.lessons.workspace', $lesson)
            ->with('status', 'Đã thêm từ vựng và câu ví dụ vào bài học.');
    }

    public function lessonVocabularyUpdate(Request $request, int $lesson, int $vocabulary): RedirectResponse
    {
        $this->ensureLessonExists($lesson);
        abort_unless(
            DB::table('vocabularies')->where('id', $vocabulary)->where('lesson_id', $lesson)->exists(),
            404,
        );
        $data = $this->validateLessonVocabulary($request, $vocabulary);
        DB::table('vocabularies')->where('id', $vocabulary)->update($data + ['updated_at' => now()]);

        return redirect()->route('admin.lessons.workspace', $lesson)
            ->with('status', 'Đã cập nhật từ vựng và câu ví dụ.');
    }

    public function lessonVocabularyDestroy(int $lesson, int $vocabulary): RedirectResponse
    {
        $this->ensureLessonExists($lesson);
        $deleted = DB::table('vocabularies')
            ->where('id', $vocabulary)
            ->where('lesson_id', $lesson)
            ->delete();
        abort_unless($deleted > 0, 404);

        return redirect()->route('admin.lessons.workspace', $lesson)
            ->with('status', 'Đã xóa từ vựng khỏi bài học.');
    }

    public function contentStore(Request $request, string $resource): RedirectResponse
    {
        $config = $this->resourceConfig($resource);
        $data = $this->validateContent($request, $resource);
        $grammarExamples = [];
        if ($resource === 'grammar') {
            $grammarExamples = $this->parseGrammarExamples($data['examples'] ?? null);
            unset($data['examples']);
        }
        $media = $resource === 'lessons' ? $this->validateLessonMedia($request) : [];
        if ($resource === 'exams') {
            $data['created_by'] = $request->user()->id;
        }
        $data = $this->prepareContent($data);
        $id = DB::table($config['table'])->insertGetId($data);
        if ($resource === 'grammar') {
            $this->syncGrammarExamples($id, $grammarExamples);
        }
        if ($resource === 'lessons') {
            $this->saveLessonMedia($id, $media);
        }

        if ($resource === 'lessons' && $request->boolean('open_workspace')) {
            return redirect()->route('admin.lessons.workspace', $id)
                ->with('status', 'Đã tạo bài học. Hãy hoàn thiện từ vựng, ngữ pháp và bài luyện ở các mục bên dưới.');
        }
        if ($resource === 'exams') {
            return redirect()->route('admin.exams.show', $id)
                ->with('status', 'Đã tạo bài thi. Hãy thêm các câu hỏi cho bài thi.');
        }
        if ($resource === 'questions') {
            return redirect()->route('admin.exams.show', $data['exam_id'])
                ->with('status', 'Đã thêm câu hỏi vào bài thi.');
        }

        $routeParameters = ['resource' => $resource];
        if (\in_array($resource, ['vocabularies', 'grammar', 'exercises'], true) && isset($data['lesson_id'])) {
            $routeParameters['lesson_id'] = (int) $data['lesson_id'];
        }

        return redirect()->route('admin.content', $routeParameters)
            ->with('status', 'Đã thêm ' . $config['label'] . ' thành công.');
    }

    public function contentUpdate(Request $request, string $resource, int $id): RedirectResponse
    {
        $config = $this->resourceConfig($resource);
        $record = DB::table($config['table'])->where('id', $id)->first();
        abort_if($record === null, 404);
        $media = $resource === 'lessons' ? $this->validateLessonMedia($request, $record) : [];
        $validated = $this->validateContent($request, $resource, $id);
        $grammarExamples = [];
        if ($resource === 'grammar') {
            $grammarExamples = $this->parseGrammarExamples($validated['examples'] ?? null);
            unset($validated['examples']);
        }
        $data = $this->prepareContent($validated);
        DB::table($config['table'])->where('id', $id)->update($data + ['updated_at' => now()]);
        if ($resource === 'grammar') {
            $this->syncGrammarExamples($id, $grammarExamples);
        }
        if ($resource === 'lessons') {
            $this->saveLessonMedia($id, $media, $record);
        }

        if ($resource === 'lessons' && $request->boolean('open_workspace')) {
            return redirect()->route('admin.lessons.workspace', $id)
                ->with('status', 'Đã cập nhật bài học.');
        }
        if ($resource === 'exams') {
            return redirect()->route('admin.exams.show', $id)
                ->with('status', 'Đã cập nhật thông tin bài thi.');
        }
        if ($resource === 'questions') {
            return redirect()->route('admin.exams.show', $data['exam_id'])
                ->with('status', 'Đã cập nhật câu hỏi.');
        }

        $routeParameters = ['resource' => $resource];
        if (\in_array($resource, ['vocabularies', 'grammar', 'exercises'], true) && isset($data['lesson_id'])) {
            $routeParameters['lesson_id'] = (int) $data['lesson_id'];
        }

        return redirect()->route('admin.content', $routeParameters)
            ->with('status', 'Đã cập nhật ' . $config['label'] . ' thành công.');
    }

    public function contentDestroy(string $resource, int $id): RedirectResponse
    {
        $config = $this->resourceConfig($resource);
        $record = DB::table($config['table'])->where('id', $id)->first();
        abort_if($record === null, 404);
        if ($resource === 'lessons') {
            $this->deleteLessonMedia($record);
        }
        DB::table($config['table'])->where('id', $id)->delete();

        if ($resource === 'exams') {
            return redirect()->route('admin.exams.index')->with('status', 'Đã xóa bài thi.');
        }
        if ($resource === 'questions') {
            return redirect()->route('admin.exams.show', $record->exam_id)
                ->with('status', 'Đã xóa câu hỏi.');
        }

        $routeParameters = ['resource' => $resource];
        if (\in_array($resource, ['vocabularies', 'grammar', 'exercises'], true) && isset($record->lesson_id)) {
            $routeParameters['lesson_id'] = (int) $record->lesson_id;
        }

        return redirect()->route('admin.content', $routeParameters)
            ->with('status', 'Đã xóa ' . $config['label'] . '.');
    }

    public function contentExport(string $resource): StreamedResponse
    {
        $config = $this->resourceConfig($resource);
        $isVocabularyExport = $resource === 'vocabularies';
        $fields = $isVocabularyExport
            ? ['hanzi', 'pinyin', 'meaning', 'part_of_speech', 'example_hanzi', 'example_pinyin', 'example_meaning']
            : $config['fields'];
        $exportHeaders = [
            'hanzi' => 'Chữ Hán',
            'pinyin' => 'Pinyin',
            'meaning' => 'Nghĩa',
            'part_of_speech' => 'Từ loại',
            'example_hanzi' => 'Ví dụ',
            'example_pinyin' => 'Pinyin ví dụ',
            'example_meaning' => 'Nghĩa ví dụ',
        ];
        $fieldDefinitions = $this->contentFields($resource);
        $numericFields = ['lesson_id', 'exam_id', 'order_index', 'duration_minutes', 'pass_score', 'is_published', 'points'];

        return response()->streamDownload(function () use ($config, $fields, $fieldDefinitions, $numericFields, $isVocabularyExport, $exportHeaders) {
            // Độ rộng cột theo tên trường (ký tự). Trường không có trong bảng dùng giá trị theo kiểu.
            $widths = [
                'hanzi' => 16,
                'pinyin' => 20,
                'meaning' => 34,
                'part_of_speech' => 14,
                'hsk_level' => 12,
                'example_hanzi' => 42,
                'example_pinyin' => 42,
                'example_meaning' => 42,
                'audio_url' => 30,
                'example_audio_url' => 30,
                'title' => 30,
                'topic' => 20,
                'structure' => 30,
                'explanation' => 50,
                'note' => 34,
                'description' => 40,
                'content' => 60,
                'passage' => 60,
                'passage_pinyin' => 50,
                'question_text' => 50,
                'prompt' => 50,
                'options_json' => 40,
                'correct_answer' => 24,
                'lesson_id' => 10,
                'exam_id' => 10,
                'order_index' => 10,
                'duration_minutes' => 14,
                'pass_score' => 12,
                'is_published' => 12,
                'points' => 10,
                'skill' => 14,
                'exercise_type' => 18,
                'question_type' => 18,
                'section' => 16,
            ];
            // Cột ngắn, nên căn giữa.
            $centeredFields = [
                'lesson_id',
                'exam_id',
                'order_index',
                'duration_minutes',
                'pass_score',
                'is_published',
                'points',
                'hsk_level',
                'part_of_speech',
                'skill',
                'exercise_type',
                'question_type',
                'section',
            ];

            $spreadsheet = new Spreadsheet();
            // Font hỗ trợ tốt cả chữ Hán lẫn tiếng Việt, đồng nhất toàn file.
            $spreadsheet->getDefaultStyle()->getFont()->setName('Microsoft YaHei')->setSize(11);
            $spreadsheet->getProperties()
                ->setCreator('Zimora')
                ->setTitle($config['label']);

            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle($config['label']);
            $sheet->setShowGridLines(false);
            $sheet->getTabColor()->setRGB('2563EB');
            $sheet->getSheetView()->setZoomScale(100);

            $columnCount = \count($fields);
            $lastColumn = Coordinate::stringFromColumnIndex($columnCount);
            $headerRow = $isVocabularyExport ? 1 : 4;
            $firstDataRow = $headerRow + 1;
            $lastRow = $headerRow;

            // Banner (chỉ cho loại nội dung khác từ vựng, giữ nguyên vị trí hàng như cũ).
            if (! $isVocabularyExport) {
                $sheet->mergeCells("A1:{$lastColumn}1");
                $sheet->setCellValue('A1', $config['label']);
                $sheet->getRowDimension(1)->setRowHeight(36);
                $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 18, 'color' => ['rgb' => 'FFFFFF']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '17365D']],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'horizontal' => Alignment::HORIZONTAL_LEFT, 'indent' => 1],
                ]);

                $recordCount = DB::table($config['table'])->count();
                $sheet->mergeCells("A2:{$lastColumn}2");
                $sheet->setCellValue('A2', number_format($recordCount) . ' mục · Xuất lúc ' . now()->format('d/m/Y H:i'));
                $sheet->getRowDimension(2)->setRowHeight(22);
                $sheet->getStyle("A2:{$lastColumn}2")->applyFromArray([
                    'font' => ['size' => 10, 'color' => ['rgb' => '475569']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'horizontal' => Alignment::HORIZONTAL_LEFT, 'indent' => 1],
                ]);

                $sheet->getRowDimension(3)->setRowHeight(8); // hàng đệm giữa banner và tiêu đề
            }

            // Hàng tiêu đề.
            foreach ($fields as $index => $field) {
                $column = Coordinate::stringFromColumnIndex($index + 1);
                $definition = $fieldDefinitions[$field];
                $header = $isVocabularyExport ? $exportHeaders[$field] : $definition['label'];
                $sheet->setCellValue("{$column}{$headerRow}", $header);
                $width = $widths[$field] ?? match ($definition['type']) {
                    'textarea' => 34,
                    'number' => 14,
                    'select' => 20,
                    default => max(16, min(30, mb_strlen($definition['label']) + 4)),
                };
                $sheet->getColumnDimension($column)->setWidth($width);
            }
            $sheet->getRowDimension($headerRow)->setRowHeight(32);
            $sheet->getStyle("A{$headerRow}:{$lastColumn}{$headerRow}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'wrapText' => true,
                ],
                'borders' => [
                    'bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '1E40AF']],
                ],
            ]);

            // Dữ liệu: chỉ ghi giá trị, KHÔNG gọi style từng dòng (nhanh hơn nhiều).
            foreach (DB::table($config['table'])->select($fields)->orderBy('id')->cursor() as $row) {
                $lastRow++;
                foreach ($fields as $index => $field) {
                    $column = Coordinate::stringFromColumnIndex($index + 1);
                    $cell = "{$column}{$lastRow}";
                    $value = $row->{$field} ?? null;
                    if ($value !== null && \in_array($field, $numericFields, true) && is_numeric($value)) {
                        $sheet->setCellValueExplicit($cell, (float) $value, DataType::TYPE_NUMERIC);
                    } else {
                        $sheet->setCellValueExplicit($cell, (string) ($value ?? ''), DataType::TYPE_STRING);
                    }
                }
            }

            // Style dữ liệu: áp một lần cho cả vùng.
            if ($lastRow >= $firstDataRow) {
                $dataRange = "A{$firstDataRow}:{$lastColumn}{$lastRow}";
                $sheet->getStyle($dataRange)->applyFromArray([
                    'font' => ['color' => ['rgb' => '1E293B']],
                    'alignment' => [
                        'vertical' => Alignment::VERTICAL_TOP,
                        'horizontal' => Alignment::HORIZONTAL_LEFT,
                        'indent' => 1,
                        'wrapText' => true,
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']],
                    ],
                ]);

                // Cột ngắn căn giữa (mỗi cột một lần, không theo từng dòng).
                foreach ($fields as $index => $field) {
                    if (\in_array($field, $centeredFields, true)) {
                        $column = Coordinate::stringFromColumnIndex($index + 1);
                        $sheet->getStyle("{$column}{$firstDataRow}:{$column}{$lastRow}")
                            ->getAlignment()
                            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                            ->setIndent(0);
                    }
                }

                // Dòng xen kẽ bằng định dạng có điều kiện (không tốn style từng ô).
                $zebra = new Conditional();
                $zebra->setConditionType(Conditional::CONDITION_EXPRESSION)
                    ->addCondition('MOD(ROW(),2)=0');
                $zebra->getStyle()->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getEndColor()->setARGB('FFF8FAFC');
                $sheet->getStyle($dataRange)->setConditionalStyles([$zebra]);
            }

            $sheet->freezePane('A' . $firstDataRow);
            $sheet->setAutoFilter("A{$headerRow}:{$lastColumn}{$lastRow}");

            // In ấn: khổ ngang, vừa một trang theo chiều rộng, lặp lại tiêu đề.
            $sheet->getPageSetup()
                ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
                ->setFitToWidth(1)
                ->setFitToHeight(0);
            $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($headerRow, $headerRow);

            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $resource . '.xlsx', ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']);
    }

    public function contentImport(Request $request, string $resource): RedirectResponse
    {
        $config = $this->resourceConfig($resource);
        $file = $request->file('file');
        if ($file instanceof UploadedFile && ! $file->isValid()) {
            $message = match ($file->getError()) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Tệp vượt giới hạn tải lên của PHP.',
                UPLOAD_ERR_PARTIAL => 'Tệp chỉ được tải lên một phần. Hãy thử tải lại.',
                UPLOAD_ERR_NO_TMP_DIR => 'PHP không tìm thấy thư mục tạm để nhận tệp. Hãy cấu hình upload_tmp_dir.',
                UPLOAD_ERR_CANT_WRITE => 'PHP không ghi được tệp vào thư mục tạm. Hãy kiểm tra quyền ghi của upload_tmp_dir.',
                UPLOAD_ERR_EXTENSION => 'Một tiện ích mở rộng PHP đã chặn việc tải tệp.',
                default => 'PHP từ chối tệp tải lên (mã lỗi ' . $file->getError() . ').',
            };
            throw ValidationException::withMessages(['file' => $message]);
        }

        $request->validate(['file' => ['required', 'file', 'mimes:xlsx', 'max:5120']]);
        try {
            $reader = IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($request->file('file')->getRealPath());
        } catch (SpreadsheetException $exception) {
            throw ValidationException::withMessages(['file' => 'Tệp Excel không hợp lệ hoặc không thể đọc.']);
        }

        try {
            $sheet = $spreadsheet->getSheet(0);
            $fieldDefinitions = $this->contentFields($resource);
            $fieldsByLabel = [];
            foreach ($config['fields'] as $field) {
                $fieldsByLabel[mb_strtolower(trim($fieldDefinitions[$field]['label']))] = $field;
            }

            $headerRow = $resource === 'vocabularies' && $this->hasVocabularyHeaderRow($sheet, 1)
                ? 1
                : 4;
            if ($resource === 'vocabularies' && $headerRow === 1) {
                $fieldsByLabel = $this->vocabularyImportHeaders();
            }

            $headerColumnCount = Coordinate::columnIndexFromString($sheet->getHighestDataColumn($headerRow));
            $highestColumn = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());
            if ($headerColumnCount === 0 || $highestColumn > $headerColumnCount) {
                throw ValidationException::withMessages([
                    'file' => $resource === 'vocabularies'
                        ? 'Tiêu đề Excel không hợp lệ. Hãy dùng các cột Chữ Hán, Pinyin, Nghĩa và Ví dụ.'
                        : 'Tiêu đề Excel không hợp lệ. Hãy dùng tệp Xuất Excel và giữ nguyên các cột ở hàng 4.',
                ]);
            }

            $headers = [];
            for ($columnIndex = 1; $columnIndex <= $headerColumnCount; $columnIndex++) {
                $column = Coordinate::stringFromColumnIndex($columnIndex);
                $label = mb_strtolower(trim((string) $sheet->getCell("{$column}{$headerRow}")->getValue()));
                if (! isset($fieldsByLabel[$label])) {
                    throw ValidationException::withMessages([
                        'file' => $resource === 'vocabularies'
                            ? 'Tiêu đề Excel không hợp lệ. Hãy dùng các cột Chữ Hán, Pinyin, Nghĩa và Ví dụ.'
                            : 'Tiêu đề Excel không hợp lệ. Hãy dùng tệp Xuất Excel và giữ nguyên các cột ở hàng 4.',
                    ]);
                }
                $headers[] = $fieldsByLabel[$label];
            }
            if (\count($headers) !== \count(array_unique($headers))) {
                throw ValidationException::withMessages([
                    'file' => 'Tệp Excel có tiêu đề cột bị lặp.',
                ]);
            }
            if (
                $resource === 'vocabularies' && $headerRow === 1
                && array_diff(['hanzi', 'pinyin', 'meaning'], $headers) !== []
            ) {
                throw ValidationException::withMessages([
                    'file' => 'Tệp từ vựng cần có các cột Chữ Hán, Pinyin và Nghĩa.',
                ]);
            }

            $line = $headerRow;
            $count = 0;
            $highestRow = $sheet->getHighestDataRow();
            try {
                DB::transaction(function () use ($sheet, $highestRow, $headerColumnCount, $headers, $headerRow, $resource, $config, &$line, &$count) {
                    for ($rowIndex = $headerRow + 1; $rowIndex <= $highestRow; $rowIndex++) {
                        $line = $rowIndex;
                        $row = [];
                        $hasValues = false;
                        for ($columnIndex = 1; $columnIndex <= $headerColumnCount; $columnIndex++) {
                            $column = Coordinate::stringFromColumnIndex($columnIndex);
                            $value = $sheet->getCell("{$column}{$rowIndex}")->getValue();
                            $hasValues = $hasValues || ($value !== null && $value !== '');
                            $row[$headers[$columnIndex - 1]] = $value === '' ? null : $value;
                        }
                        if (! $hasValues) {
                            continue;
                        }

                        $existingId = null;
                        if ($resource === 'vocabularies' && isset($row['hanzi'], $row['pinyin'])) {
                            $existingId = DB::table($config['table'])
                                ->where('hanzi', $row['hanzi'])
                                ->where('pinyin', $row['pinyin'])
                                ->value('id');
                        } elseif ($resource === 'grammar' && isset($row['title'])) {
                            $existingGrammar = DB::table($config['table'])->where('title', $row['title']);
                            if (isset($row['lesson_id'])) {
                                $existingGrammar->where('lesson_id', $row['lesson_id']);
                            } else {
                                $existingGrammar->whereNull('lesson_id');
                            }
                            $existingId = $existingGrammar->value('id');
                        }
                        $rules = $this->contentRules(
                            $resource,
                            $existingId === null ? null : (int) $existingId,
                            $row,
                        );
                        $validated = validator($row, $rules)->validate();
                        $validated = $this->prepareContent($validated);

                        if ($resource === 'vocabularies') {
                            $validated['updated_at'] = now();
                            DB::table($config['table'])->updateOrInsert(
                                ['hanzi' => $validated['hanzi'], 'pinyin' => $validated['pinyin']],
                                $validated,
                            );
                        } elseif ($resource === 'grammar') {
                            $validated['updated_at'] = now();
                            DB::table($config['table'])->updateOrInsert(
                                [
                                    'lesson_id' => $validated['lesson_id'] ?? null,
                                    'title' => $validated['title'],
                                ],
                                $validated,
                            );
                        } else {
                            DB::table($config['table'])->insert($validated);
                        }
                        $count++;
                    }
                });
            } catch (ValidationException $exception) {
                $messages = collect($exception->errors())->flatten()->all();
                throw ValidationException::withMessages([
                    'file' => "Không thể nhập dữ liệu: dòng {$line}. " . implode(' ', $messages),
                ]);
            }

            return redirect()->route('admin.content', ['resource' => $resource])
                ->with('status', "Đã nhập {$count} dòng dữ liệu.");
        } finally {
            $spreadsheet->disconnectWorksheets();
        }
    }

    private function hasVocabularyHeaderRow(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet, int $row): bool
    {
        $fieldsByLabel = $this->vocabularyImportHeaders();
        $columnCount = Coordinate::columnIndexFromString($sheet->getHighestDataColumn($row));
        $headers = [];

        for ($columnIndex = 1; $columnIndex <= $columnCount; $columnIndex++) {
            $column = Coordinate::stringFromColumnIndex($columnIndex);
            $label = mb_strtolower(trim((string) $sheet->getCell("{$column}{$row}")->getValue()));
            if (isset($fieldsByLabel[$label])) {
                $headers[] = $fieldsByLabel[$label];
            }
        }

        return array_diff(['hanzi', 'pinyin', 'meaning'], $headers) === [];
    }

    private function vocabularyImportHeaders(): array
    {
        return [
            'chữ hán' => 'hanzi',
            'hán tự' => 'hanzi',
            'hán từ' => 'hanzi',
            'pinyin' => 'pinyin',
            'nghĩa' => 'meaning',
            'nghĩa tiếng việt' => 'meaning',
            'từ loại' => 'part_of_speech',
            'ví dụ' => 'example_hanzi',
            'câu ví dụ' => 'example_hanzi',
            'câu ví dụ (hán tự)' => 'example_hanzi',
            'ví dụ (hán tự)' => 'example_hanzi',
            'ví dụ tiếng trung' => 'example_hanzi',
            'ví dụ (tiếng trung)' => 'example_hanzi',
            'pinyin ví dụ' => 'example_pinyin',
            'nghĩa ví dụ' => 'example_meaning',
        ];
    }

    public function users(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(['USER', 'ADMIN'])],
            'active' => ['nullable', Rule::in(['0', '1'])],
        ]);
        $query = User::query();
        if (($filters['q'] ?? '') !== '') {
            $term = '%' . $filters['q'] . '%';
            $query->where(fn($matches) => $matches
                ->where('full_name', 'like', $term)
                ->orWhere('username', 'like', $term)
                ->orWhere('email', 'like', $term));
        }
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }
        if (isset($filters['active'])) {
            $query->where('is_active', (bool) $filters['active']);
        }

        return view('admin.users', [
            'users' => $query->latest('created_at')->paginate(20)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function userShow(User $user): View
    {
        return view('admin.user-show', [
            'managedUser' => $user,
            'loginHistory' => DB::table('login_histories')->where('user_id', $user->id)
                ->latest('logged_in_at')->paginate(15, ['*'], 'logins'),
            'attempts' => DB::table('exam_attempts')
                ->join('exams', 'exams.id', '=', 'exam_attempts.exam_id')
                ->where('exam_attempts.user_id', $user->id)
                ->select('exam_attempts.*', 'exams.title as exam_title')
                ->latest('exam_attempts.started_at')
                ->paginate(15, ['*'], 'attempts'),
        ]);
    }

    public function userStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['USER', 'ADMIN'])],
            'is_active' => ['required', 'boolean'],
        ]);
        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('admin.users')->with('status', 'Đã tạo tài khoản.');
    }

    public function userUpdate(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:120', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['USER', 'ADMIN'])],
            'is_active' => ['required', 'boolean'],
        ]);
        if ($request->user()->is($user)) {
            $data['role'] = $user->role;
            $data['is_active'] = $user->is_active;
        }
        $this->ensureAdminRemains($user, $data['role'], (bool) $data['is_active']);
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);

        return redirect()->route('admin.users')->with('status', 'Đã cập nhật tài khoản.');
    }

    public function userDestroy(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'Bạn không thể xóa chính tài khoản đang đăng nhập.');
        $this->ensureAdminRemains($user, 'USER', false);
        $user->delete();

        return redirect()->route('admin.users')->with('status', 'Đã xóa tài khoản.');
    }

    public function loginHistory(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $query = DB::table('login_histories')
            ->join('users', 'users.id', '=', 'login_histories.user_id')
            ->select('login_histories.*', 'users.full_name', 'users.email');
        if (($filters['q'] ?? '') !== '') {
            $term = '%' . $filters['q'] . '%';
            $query->where(fn(Builder $matches) => $matches
                ->where('users.full_name', 'like', $term)
                ->orWhere('users.email', 'like', $term)
                ->orWhere('login_histories.ip_address', 'like', $term));
        }

        return view('admin.login-history', [
            'history' => $query->latest('logged_in_at')->paginate(30)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    private function resourceConfig(string $resource): array
    {
        abort_unless(\array_key_exists($resource, self::RESOURCES), 404);

        return self::RESOURCES[$resource];
    }

    private function ensureLessonExists(int $lesson): void
    {
        abort_unless(DB::table('lessons')->where('id', $lesson)->exists(), 404);
    }

    private function validateLessonVocabulary(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'hanzi' => [
                'required',
                'string',
                'max:50',
                Rule::unique('vocabularies', 'hanzi')
                    ->where('pinyin', $request->input('pinyin'))
                    ->ignore($ignoreId),
            ],
            'pinyin' => ['required', 'string', 'max:100'],
            'meaning' => ['required', 'string', 'max:255'],
            'part_of_speech' => ['nullable', 'string', 'max:30'],
            'hsk_level' => ['nullable', Rule::in(self::HSK_LEVELS)],
            'audio_url' => ['nullable', 'string', 'max:255'],
            'example_hanzi' => ['nullable', 'string', 'max:255'],
            'example_pinyin' => ['nullable', 'string', 'max:255'],
            'example_meaning' => ['nullable', 'string', 'max:255'],
            'example_audio_url' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function validateLessonMedia(Request $request, ?object $lesson = null): array
    {
        $existingImages = $lesson === null
            ? []
            : $this->decodeLessonImages($lesson->images_json);

        return $request->validate([
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['required', 'string', 'distinct', Rule::in($existingImages)],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
            'remove_document' => ['nullable', 'boolean'],
        ]);
    }

    private function saveLessonMedia(int $lessonId, array $media, ?object $lesson = null): void
    {
        $disk = Storage::disk('public');
        $images = $lesson === null ? [] : $this->decodeLessonImages($lesson->images_json);
        $removedImages = $media['remove_images'] ?? [];
        $images = array_values(array_diff($images, $removedImages));
        $deletedPaths = $removedImages;

        foreach ($media['images'] ?? [] as $image) {
            $path = $disk->putFile('lessons/' . $lessonId . '/images', $image);
            if ($path === false) {
                throw new \RuntimeException('Unable to store a lesson image.');
            }
            $images[] = $path;
        }

        $updates = [
            'images_json' => json_encode($images, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            'updated_at' => now(),
        ];

        $document = $media['document'] ?? null;
        if ($document !== null) {
            if ($lesson?->document_path) {
                $deletedPaths[] = $lesson->document_path;
            }

            $path = $disk->putFile('lessons/' . $lessonId . '/documents', $document);
            if ($path === false) {
                throw new \RuntimeException('Unable to store a lesson document.');
            }
            $updates += [
                'document_path' => $path,
                'document_name' => $document->getClientOriginalName(),
                'document_mime' => $document->getMimeType(),
                'document_size' => $document->getSize(),
            ];
        } elseif (($media['remove_document'] ?? false) && $lesson?->document_path) {
            $deletedPaths[] = $lesson->document_path;
            $updates += [
                'document_path' => null,
                'document_name' => null,
                'document_mime' => null,
                'document_size' => null,
            ];
        }

        DB::table('lessons')->where('id', $lessonId)->update($updates);
        $this->deleteStoredFiles($deletedPaths);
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

    private function deleteLessonMedia(object $lesson): void
    {
        $paths = $this->decodeLessonImages($lesson->images_json);
        if ($lesson->document_path) {
            $paths[] = $lesson->document_path;
        }

        $this->deleteStoredFiles($paths);
    }

    private function deleteStoredFiles(array $paths): void
    {
        if ($paths !== [] && ! Storage::disk('public')->delete($paths)) {
            throw new \RuntimeException('Unable to remove lesson media files.');
        }
    }

    private function contentFields(string $resource): array
    {
        $partOfSpeechOptions = $resource === 'vocabularies'
            ? $this->partOfSpeechOptions()
            : [];
        $definitions = [
            'lesson_id' => ['label' => 'Bài học', 'type' => 'select', 'source' => 'lessons', 'nullable' => true],
            'exam_id' => ['label' => 'Bài thi', 'type' => 'select', 'source' => 'exams'],
            'hanzi' => ['label' => 'Chữ Hán', 'type' => 'text'],
            'pinyin' => ['label' => 'Pinyin', 'type' => 'text'],
            'meaning' => ['label' => 'Nghĩa', 'type' => 'text'],
            'part_of_speech' => ['label' => 'Từ loại', 'type' => 'select', 'options' => $partOfSpeechOptions, 'nullable' => true],
            'hsk_level' => ['label' => 'Cấp độ HSK', 'type' => 'select', 'options' => self::HSK_LEVELS, 'nullable' => true],
            'audio_url' => ['label' => 'Đường dẫn audio', 'type' => 'text', 'nullable' => true],
            'example_hanzi' => ['label' => 'Câu ví dụ (Hán tự)', 'type' => 'text', 'nullable' => true],
            'example_pinyin' => ['label' => 'Câu ví dụ (pinyin)', 'type' => 'text', 'nullable' => true],
            'example_meaning' => ['label' => 'Nghĩa câu ví dụ', 'type' => 'text', 'nullable' => true],
            'example_audio_url' => ['label' => 'Audio câu ví dụ', 'type' => 'text', 'nullable' => true],
            'title' => ['label' => 'Tiêu đề', 'type' => 'text'],
            'topic' => ['label' => 'Chủ đề', 'type' => 'text'],
            'structure' => ['label' => 'Cấu trúc', 'type' => 'text', 'nullable' => true],
            'explanation' => ['label' => 'Giải thích', 'type' => 'textarea'],
            'note' => ['label' => 'Ghi chú', 'type' => 'textarea', 'nullable' => true],
            'order_index' => ['label' => 'Thứ tự', 'type' => 'number', 'min' => 0],
            'description' => ['label' => 'Mô tả', 'type' => 'textarea', 'nullable' => true],
            'duration_minutes' => ['label' => 'Thời lượng (phút)', 'type' => 'number', 'min' => 1],
            'pass_score' => ['label' => 'Điểm đạt (%)', 'type' => 'number', 'min' => 0, 'max' => 100],
            'is_published' => ['label' => 'Trạng thái', 'type' => 'select', 'options' => [
                ['value' => '0', 'label' => 'Bản nháp'],
                ['value' => '1', 'label' => 'Đang phát hành'],
            ]],
            'content' => ['label' => 'Nội dung bài học', 'type' => 'textarea', 'nullable' => true],
            'skill' => ['label' => 'Kỹ năng', 'type' => 'select', 'options' => [
                ['value' => 'LISTENING', 'label' => 'Nghe'],
                ['value' => 'SPEAKING', 'label' => 'Nói'],
                ['value' => 'READING', 'label' => 'Đọc'],
                ['value' => 'WRITING', 'label' => 'Viết'],
            ]],
            'exercise_type' => ['label' => 'Dạng bài tập', 'type' => 'select', 'options' => [
                ['value' => 'MULTIPLE_CHOICE', 'label' => 'Chọn đáp án'],
                ['value' => 'TRUE_FALSE', 'label' => 'Đúng / Sai'],
                ['value' => 'FILL_BLANK', 'label' => 'Điền từ'],
                ['value' => 'TRANSLATION', 'label' => 'Dịch'],
                ['value' => 'REORDER', 'label' => 'Sắp xếp'],
                ['value' => 'SPEAK', 'label' => 'Luyện nói'],
                ['value' => 'WRITE', 'label' => 'Luyện viết'],
            ]],
            'question_text' => ['label' => 'Câu hỏi / yêu cầu', 'type' => 'textarea'],
            'passage_pinyin' => ['label' => 'Pinyin đoạn đọc', 'type' => 'textarea', 'nullable' => true],
            'section' => ['label' => 'Phần', 'type' => 'select', 'options' => [
                ['value' => 'VOCAB', 'label' => 'Từ vựng'],
                ['value' => 'LISTENING', 'label' => 'Nghe'],
                ['value' => 'SPEAKING', 'label' => 'Nói'],
                ['value' => 'READING', 'label' => 'Đọc'],
                ['value' => 'WRITING', 'label' => 'Viết'],
            ]],
            'question_type' => ['label' => 'Loại câu hỏi', 'type' => 'select', 'options' => [
                ['value' => 'MULTIPLE_CHOICE', 'label' => 'Khoanh một đáp án'],
                ['value' => 'MULTI_SELECT', 'label' => 'Chọn nhiều đáp án'],
                ['value' => 'FILL_BLANK', 'label' => 'Điền từ'],
                ['value' => 'TRANSLATION', 'label' => 'Dịch'],
                ['value' => 'TRUE_FALSE', 'label' => 'Đúng / Sai'],
                ['value' => 'REORDER', 'label' => 'Sắp xếp'],
                ['value' => 'WRITING', 'label' => 'Tự luận'],
                ['value' => 'SPEAKING', 'label' => 'Trả lời bằng giọng nói'],
            ]],
            'passage' => ['label' => 'Đoạn văn / hội thoại', 'type' => 'textarea', 'nullable' => true],
            'prompt' => ['label' => 'Nội dung câu hỏi', 'type' => 'textarea'],
            'options_json' => ['label' => 'Lựa chọn (JSON)', 'type' => 'textarea', 'nullable' => true],
            'correct_answer' => ['label' => 'Đáp án', 'type' => 'textarea'],
            'points' => ['label' => 'Điểm', 'type' => 'number', 'min' => 0.01],
        ];
        $fields = [];
        foreach (self::RESOURCES[$resource]['fields'] as $field) {
            $fields[$field] = $definitions[$field];
        }
        if ($resource === 'grammar') {
            $fields['examples'] = [
                'label' => 'Ví dụ (mỗi dòng một ví dụ)',
                'type' => 'textarea',
                'nullable' => true,
                'help' => 'Nhập theo mẫu: Hán tự | pinyin | nghĩa tiếng Việt. Để trống pinyin nếu chưa có.',
            ];
        }
        if ($resource === 'exercises') {
            $fields['lesson_id']['nullable'] = false;
            $fields['explanation']['nullable'] = true;
            $fields['options_json']['label'] = 'Lựa chọn (mỗi dòng một đáp án)';
            $fields['options_json']['format'] = 'lines';
            $fields['options_json']['help'] = 'Chỉ cần nhập mỗi phương án trên một dòng; đáp án đúng phải trùng với một phương án.';
        }

        return $fields;
    }

    private function partOfSpeechOptions(): array
    {
        $options = DB::table('vocabulary_part_of_speech_options')
            ->orderBy('sort_order')
            ->get(['value', 'label'])
            ->map(static fn(object $option): array => [
                'value' => $option->value,
                'label' => $option->label,
            ])
            ->all();

        if ($options === []) {
            $options = config('vocabulary.part_of_speech', []);
        }

        $knownValues = array_column($options, 'value');
        $legacyValues = DB::table('vocabularies')
            ->whereNotNull('part_of_speech')
            ->where('part_of_speech', '!=', '')
            ->distinct()
            ->orderBy('part_of_speech')
            ->pluck('part_of_speech');

        foreach ($legacyValues as $value) {
            if (! in_array($value, $knownValues, true)) {
                $options[] = ['value' => $value, 'label' => $value];
                $knownValues[] = $value;
            }
        }

        return $options;
    }

    private function contentRules(string $resource, ?int $ignoreId = null, array $input = []): array
    {
        $rules = match ($resource) {
            'vocabularies' => [
                'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
                'hanzi' => ['required', 'string', 'max:50'],
                'pinyin' => ['required', 'string', 'max:100'],
                'meaning' => ['required', 'string', 'max:255'],
                'part_of_speech' => ['nullable', 'string', 'max:30'],
                'hsk_level' => ['nullable', Rule::in(self::HSK_LEVELS)],
                'audio_url' => ['nullable', 'string', 'max:255'],
                'example_hanzi' => ['nullable', 'string', 'max:255'],
                'example_pinyin' => ['nullable', 'string', 'max:255'],
                'example_meaning' => ['nullable', 'string', 'max:255'],
                'example_audio_url' => ['nullable', 'string', 'max:255'],
            ],
            'grammar' => [
                'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
                'title' => ['required', 'string', 'max:150'],
                'structure' => ['nullable', 'string', 'max:255'],
                'explanation' => ['required', 'string'],
                'note' => ['nullable', 'string'],
                'hsk_level' => ['nullable', Rule::in(self::HSK_LEVELS)],
                'order_index' => ['required', 'integer', 'min:0'],
                'examples' => ['nullable', 'string', 'max:5000'],
            ],
            'lessons' => [
                'title' => ['required', 'string', 'max:150'],
                'topic' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string'],
                'hsk_level' => ['nullable', Rule::in(self::HSK_LEVELS)],
                'order_index' => ['required', 'integer', 'min:0'],
                'content' => ['nullable', 'string'],
                'audio_url' => ['nullable', 'string', 'max:255'],
                'is_published' => ['required', 'boolean'],
            ],
            'exercises' => [
                'lesson_id' => ['required', 'integer', 'exists:lessons,id'],
                'skill' => ['required', Rule::in(['LISTENING', 'SPEAKING', 'READING', 'WRITING'])],
                'exercise_type' => ['required', Rule::in(['MULTIPLE_CHOICE', 'TRUE_FALSE', 'FILL_BLANK', 'TRANSLATION', 'REORDER', 'SPEAK', 'WRITE'])],
                'hsk_level' => ['nullable', Rule::in(self::HSK_LEVELS)],
                'passage' => ['nullable', 'string'],
                'passage_pinyin' => ['nullable', 'string', 'max:5000'],
                'question_text' => ['required', 'string', 'max:5000'],
                'audio_url' => ['nullable', 'string', 'max:255'],
                'options_json' => ['nullable', 'json'],
                'correct_answer' => ['required', 'string', 'max:5000'],
                'explanation' => ['nullable', 'string'],
            ],
            'exams' => [
                'title' => ['required', 'string', 'max:150'],
                'description' => ['nullable', 'string'],
                'hsk_level' => ['nullable', Rule::in(self::HSK_LEVELS)],
                'duration_minutes' => ['required', 'integer', 'min:1'],
                'pass_score' => ['required', 'numeric', 'between:0,100'],
                'is_published' => ['required', 'boolean'],
            ],
            'questions' => [
                'exam_id' => ['required', 'integer', 'exists:exams,id'],
                'section' => ['required', Rule::in(['VOCAB', 'LISTENING', 'SPEAKING', 'READING', 'WRITING'])],
                'question_type' => ['required', Rule::in(['MULTIPLE_CHOICE', 'MULTI_SELECT', 'TRUE_FALSE', 'FILL_BLANK', 'TRANSLATION', 'REORDER', 'WRITING', 'SPEAKING'])],
                'passage' => ['nullable', 'string'],
                'prompt' => ['required', 'string'],
                'audio_url' => ['nullable', 'string', 'max:255'],
                'options_json' => ['nullable', 'json'],
                'correct_answer' => ['required', 'string'],
                'points' => ['required', 'numeric', 'gt:0'],
                'order_index' => ['required', 'integer', 'min:0'],
            ],
        };

        if ($resource === 'vocabularies' && isset($input['pinyin']) && \is_string($input['pinyin']) && $input['pinyin'] !== '') {
            $rules['hanzi'][] = Rule::unique('vocabularies', 'hanzi')
                ->where('pinyin', $input['pinyin'])
                ->ignore($ignoreId);
        }
        if ($resource === 'grammar' && isset($input['title']) && \is_string($input['title']) && $input['title'] !== '') {
            $lessonId = $input['lesson_id'] ?? null;
            if ($lessonId === null || $lessonId === '') {
                $rules['title'][] = Rule::unique('grammar_points', 'title')
                    ->where(fn($query) => $query->whereNull('lesson_id'))
                    ->ignore($ignoreId);
            } elseif (\is_int($lessonId) || \is_string($lessonId)) {
                $rules['title'][] = Rule::unique('grammar_points', 'title')
                    ->where('lesson_id', $lessonId)
                    ->ignore($ignoreId);
            }
        }
        if ($resource === 'questions' && ($input['question_type'] ?? null) === 'MULTI_SELECT') {
            $rules['correct_answer'] = [
                'required',
                'json',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! \is_string($value)) {
                        $fail($attribute . ' phải là mảng JSON có ít nhất hai đáp án.');
                        return;
                    }
                    $decoded = json_decode($value, true);
                    if (! \is_array($decoded) || \count($decoded) < 2) {
                        $fail($attribute . ' phải là mảng JSON có ít nhất hai đáp án.');
                    }
                },
            ];
        }
        if ($resource === 'exercises') {
            $rules['exercise_type'][] = static function (string $attribute, mixed $value, \Closure $fail) use ($input): void {
                $skill = $input['skill'] ?? null;
                if (
                    $value === 'SPEAK' && $skill !== 'SPEAKING'
                    || $value === 'WRITE' && $skill !== 'WRITING'
                    || $skill === 'SPEAKING' && $value !== 'SPEAK'
                ) {
                    $fail($attribute . ' không phù hợp với kỹ năng đã chọn.');
                }
            };

            if (\in_array($input['exercise_type'] ?? null, ['MULTIPLE_CHOICE', 'TRUE_FALSE'], true)) {
                $rules['options_json'] = [
                    'required',
                    'json',
                    static function (string $attribute, mixed $value, \Closure $fail): void {
                        if (! \is_string($value)) {
                            $fail($attribute . ' phải là danh sách có ít nhất hai lựa chọn.');
                            return;
                        }
                        $options = json_decode($value, true);
                        if (! \is_array($options) || ! \array_is_list($options) || \count($options) < 2) {
                            $fail($attribute . ' phải là danh sách có ít nhất hai lựa chọn.');
                            return;
                        }
                        foreach ($options as $option) {
                            if (! \is_string($option) || trim($option) === '') {
                                $fail($attribute . ' chỉ được chứa lựa chọn dạng văn bản không rỗng.');
                                return;
                            }
                        }
                    },
                ];
                $rules['correct_answer'][] = static function (string $attribute, mixed $value, \Closure $fail) use ($input): void {
                    $options = \is_string($input['options_json'] ?? null)
                        ? json_decode($input['options_json'], true)
                        : null;
                    if (! \is_array($options) || ! \array_is_list($options) || ! \is_string($value)) {
                        return;
                    }
                    foreach ($options as $option) {
                        if (! \is_string($option)) {
                            return;
                        }
                    }
                    $normalizedOptions = array_map(ExamQuestionCatalog::normalizeAnswer(...), $options);
                    if (! \in_array(ExamQuestionCatalog::normalizeAnswer($value), $normalizedOptions, true)) {
                        $fail($attribute . ' phải trùng với một lựa chọn.');
                    }
                };
            }
        }

        return $rules;
    }

    private function validateContent(Request $request, string $resource, ?int $ignoreId = null): array
    {
        return $request->validate($this->contentRules($resource, $ignoreId, $request->all()));
    }

    private function parseGrammarExamples(?string $input): array
    {
        if ($input === null || trim($input) === '') {
            return [];
        }

        $examples = [];
        foreach (preg_split('/\R/u', trim($input)) ?: [] as $line) {
            if (trim($line) === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));
            if (\count($parts) !== 3 || $parts[0] === '' || $parts[2] === '') {
                throw ValidationException::withMessages([
                    'examples' => 'Mỗi ví dụ cần theo mẫu: Hán tự | pinyin | nghĩa tiếng Việt.',
                ]);
            }
            if (mb_strlen($parts[0]) > 255 || mb_strlen($parts[1]) > 255 || mb_strlen($parts[2]) > 255) {
                throw ValidationException::withMessages([
                    'examples' => 'Mỗi phần của ví dụ không được vượt quá 255 ký tự.',
                ]);
            }

            $examples[] = [
                'hanzi' => $parts[0],
                'pinyin' => $parts[1] === '' ? null : $parts[1],
                'meaning' => $parts[2],
            ];
        }

        return $examples;
    }

    private function syncGrammarExamples(int $grammarPointId, array $examples): void
    {
        DB::table('grammar_examples')->where('grammar_point_id', $grammarPointId)->delete();
        $now = now();

        foreach ($examples as $index => $example) {
            DB::table('grammar_examples')->insert($example + [
                'grammar_point_id' => $grammarPointId,
                'order_index' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    private function prepareContent(array $data): array
    {
        if (\array_key_exists('options_json', $data) && $data['options_json'] !== null) {
            $data['options_json'] = json_encode(json_decode($data['options_json'], true, 512, JSON_THROW_ON_ERROR), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }

        return $data;
    }

    private function decodeExerciseOptions(?string $optionsJson): array
    {
        if ($optionsJson === null || $optionsJson === '') {
            return [];
        }

        $options = json_decode($optionsJson, true, 512, JSON_THROW_ON_ERROR);
        if (! \is_array($options) || ! \array_is_list($options)) {
            throw new \UnexpectedValueException('Stored lesson exercise options must be a JSON array.');
        }
        foreach ($options as $option) {
            if (! \is_string($option)) {
                throw new \UnexpectedValueException('Stored lesson exercise options must contain text values.');
            }
        }

        return $options;
    }

    private function ensureAdminRemains(User $user, string $role, bool $isActive): void
    {
        if ($user->role === 'ADMIN' && $user->is_active && ($role !== 'ADMIN' || ! $isActive)) {
            $otherActiveAdmins = User::query()
                ->where('role', 'ADMIN')
                ->where('is_active', true)
                ->where('id', '<>', $user->id)
                ->count();
            abort_if($otherActiveAdmins === 0, 422, 'Hệ thống cần ít nhất một tài khoản admin đang hoạt động.');
        }
    }
}
