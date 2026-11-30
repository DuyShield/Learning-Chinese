<?php

namespace App\Http\Controllers;

use App\Models\TranslationHistory;
use App\Services\ChinesePinyinService;
use App\Services\MyMemoryTranslationService;
use App\Services\TranslationProviderException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function index(Request $request, ChinesePinyinService $pinyin): View
    {
        $history = $request->user()
            ->translationHistories()
            ->latest()
            ->paginate(12);
        foreach ($history as $item) {
            if ($item->target_language === 'zh-CN' && ! $item->translated_pinyin) {
                $item->translated_pinyin = $pinyin->convert($item->translated_text);
            }
        }

        return view('pages.translation', [
            'history' => $history,
        ]);
    }

    public function translate(
        Request $request,
        MyMemoryTranslationService $translator,
        ChinesePinyinService $pinyin,
    ): JsonResponse
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'max:5000'],
            'source' => ['required', 'string', 'in:zh-CN,vi'],
            'target' => ['required', 'string', 'in:zh-CN,vi'],
            'file_name' => ['nullable', 'string', 'max:255'],
        ]);

        $text = trim($data['text']);
        if ($text === '' || strlen($text) > 5000) {
            return response()->json([
                'message' => 'Nội dung dịch không được vượt quá 5.000 byte. Hãy chia tài liệu thành phần nhỏ hơn.',
            ], 422);
        }

        if ($data['source'] === $data['target']) {
            return response()->json([
                'message' => 'Ngôn ngữ nguồn và ngôn ngữ đích phải khác nhau.',
            ], 422);
        }

        try {
            $translatedText = $translator->translateLongText($text, $data['source'], $data['target']);
        } catch (TranslationProviderException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], $exception->statusCode);
        }
        $translatedPinyin = $data['target'] === 'zh-CN'
            ? $pinyin->convert($translatedText)
            : null;

        $fileName = isset($data['file_name']) && $data['file_name'] !== ''
            ? basename($data['file_name'])
            : null;

        $history = $request->user()->translationHistories()->create([
            'source_language' => $data['source'],
            'target_language' => $data['target'],
            'source_text' => $text,
            'translated_text' => $translatedText,
            'translated_pinyin' => $translatedPinyin,
            'source_file_name' => $fileName,
        ]);

        return response()->json([
            'translation' => $translatedText,
            'pinyin' => $translatedPinyin,
            'history' => [
                'id' => $history->getKey(),
                'source' => $history->source_language,
                'target' => $history->target_language,
                'text' => $history->source_text,
                'translation' => $history->translated_text,
                'pinyin' => $history->translated_pinyin,
                'file_name' => $history->source_file_name,
                'created_at' => $history->created_at->format('d/m/Y H:i'),
            ],
        ]);
    }

    public function destroyHistory(Request $request, TranslationHistory $history): RedirectResponse
    {
        abort_unless($history->user_id === $request->user()->getKey(), 404);

        $history->delete();

        return back()->with('status', 'Đã xóa mục lịch sử dịch.');
    }
}
