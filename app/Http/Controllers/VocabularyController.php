<?php

namespace App\Http\Controllers;

use App\Models\Vocabulary;
use App\Services\ChinesePinyinService;
use App\Services\MyMemoryTranslationService;
use App\Services\TranslationProviderException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VocabularyController extends Controller
{
    /**
     * Mở từ được chọn từ modal; nếu không có word_id thì hiển thị gợi ý ngẫu nhiên.
     */
    public function userIndex(Request $request): View
    {
        // Kiểm tra ID và bảo đảm từ được yêu cầu còn tồn tại.
        $filters = $request->validate([
            'word_id' => ['nullable', 'integer', 'exists:vocabularies,id'],
        ]);
        $selectedWord = isset($filters['word_id'])
            ? Vocabulary::query()->findOrFail($filters['word_id'])
            : null;

        $goiY = Vocabulary::query()
            ->inRandomOrder()
            ->limit(8)
            ->get([
                'id',
                'hanzi',
                'pinyin',
                'meaning',
                'part_of_speech',
                'hsk_level',
                'example_hanzi',
                'example_pinyin',
                'example_meaning',
            ]);

        if ($selectedWord) {
                // Đưa từ được chọn lên đầu để nội dung trang và JS cùng hiển thị từ đó.
            $goiY = $goiY
                ->reject(fn (Vocabulary $word) => $word->getKey() === $selectedWord->getKey())
                ->prepend($selectedWord)
                ->values();
        }

        $tuBanDau = $selectedWord ?? $goiY->first();

        return view('pages.vocabulary-user', [
            'goiY' => $goiY,
            'tuBanDau' => $tuBanDau,
        ]);
    }

    /**
     * API gợi ý tối đa 12 từ theo chữ Hán, pinyin, nghĩa và câu ví dụ.
     */
    public function searchUser(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['required', 'string', 'max:80'],
        ]);

        $results = Vocabulary::query()
            ->search(trim($filters['q']))
            ->orderBy('hanzi')
            ->limit(12)
            ->get([
                'hanzi',
                'pinyin',
                'meaning',
                'part_of_speech',
                'hsk_level',
                'example_hanzi',
                'example_pinyin',
                'example_meaning',
            ]);

        return response()->json($results);
    }

    public function suggestions(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
        ]);
        $query = trim($filters['q'] ?? '');

        $results = Vocabulary::query()
            ->search($query)
            ->orderBy('hanzi')
            ->orderBy('pinyin')
            ->limit(8)
            ->get([
                'id',
                'hanzi',
                'pinyin',
                'meaning',
                'part_of_speech',
                'hsk_level',
                'example_hanzi',
                'example_pinyin',
                'example_meaning',
            ]);

        return response()->json($results);
    }

    public function translateSentence(
        Request $request,
        MyMemoryTranslationService $translator,
        ChinesePinyinService $pinyin,
    ): JsonResponse
    {
        $data = $request->validate([
            'sentence' => ['required', 'string', 'max:5000'],
            'source' => ['sometimes', 'string', 'in:zh-CN,vi'],
            'target' => ['sometimes', 'string', 'in:zh-CN,vi'],
        ]);
        if (\strlen($data['sentence']) > 500) {
            return response()->json([
                'message' => 'MyMemory chỉ nhận tối đa 500 byte cho mỗi câu. Hãy rút gọn nội dung rồi thử lại.',
            ], 422);
        }

        $source = $data['source'] ?? 'zh-CN';
        $target = $data['target'] ?? ($source === 'zh-CN' ? 'vi' : 'zh-CN');

        if (! \in_array([$source, $target], [['zh-CN', 'vi'], ['vi', 'zh-CN']], true)) {
            return response()->json([
                'message' => 'Cặp ngôn ngữ dịch không được hỗ trợ.',
            ], 422);
        }

        try {
            $translation = $translator->translate($data['sentence'], $source, $target);
        } catch (TranslationProviderException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], $exception->statusCode);
        }

        $translatedPinyin = $target === 'zh-CN'
            ? $pinyin->convert($translation)
            : null;

        return response()->json([
            'translation' => $translation,
            'pinyin' => $translatedPinyin,
        ]);
    }

    /** Trang tra cứu công khai; người đã đăng nhập được chuyển sang trang riêng. */
    public function index(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('vocabulary.user');
        }

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'topic' => ['nullable', 'string', 'max:100'],
            'level' => ['nullable', 'string', Rule::in(['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6'])],
        ]);
        $query = trim($filters['q'] ?? '');
        $selectedTopic = trim($filters['topic'] ?? '');
        $selectedLevel = $filters['level'] ?? '';

        $vocabularyQuery = Vocabulary::query()
            ->search($query)
            ->addSelect([
                'topic' => DB::table('lessons')
                    ->select('topic')
                    ->whereColumn('lessons.id', 'vocabularies.lesson_id')
                    ->limit(1),
            ]);
        if ($selectedTopic === '__unassigned__') {
            $vocabularyQuery->whereNull('lesson_id');
        } elseif ($selectedTopic !== '') {
            $vocabularyQuery->whereIn(
                'lesson_id',
                DB::table('lessons')->select('id')->where('topic', $selectedTopic),
            );
        }
        if ($selectedLevel !== '') {
            $vocabularyQuery->where('hsk_level', $selectedLevel);
        }

        $results = $vocabularyQuery
            ->orderBy('hanzi')
            ->paginate(12)
            ->withQueryString();
        $topics = DB::table('lessons')
            ->join('vocabularies', 'lessons.id', '=', 'vocabularies.lesson_id')
            ->whereNotNull('lessons.topic')
            ->where('lessons.topic', '<>', '')
            ->distinct()
            ->orderBy('lessons.topic')
            ->pluck('lessons.topic');

        return view('pages.vocabulary-guest', [
            'query' => $query,
            'selectedTopic' => $selectedTopic,
            'selectedLevel' => $selectedLevel,
            'hskLevels' => ['HSK1', 'HSK2', 'HSK3', 'HSK4', 'HSK5', 'HSK6'],
            'topics' => $topics,
            'hasUnassignedWords' => DB::table('vocabularies')->whereNull('lesson_id')->exists(),
            'results' => $results,
        ]);
    }
}
