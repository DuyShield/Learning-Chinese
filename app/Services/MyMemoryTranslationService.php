<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class MyMemoryTranslationService
{
    private const MAX_CHUNK_BYTES = 500;

    public function translate(string $text, string $source, string $target): string
    {
        $apiSource = $source === 'zh-CN' ? 'zh' : $source;
        $apiTarget = $target === 'zh-CN' ? 'zh' : $target;

        try {
            $response = Http::timeout(15)
                ->connectTimeout(5)
                ->get('https://api.mymemory.translated.net/get', [
                    'q' => $text,
                    'langpair' => $apiSource.'|'.$apiTarget,
                    'mt' => 1,
                ]);
        } catch (ConnectionException $exception) {
            report($exception);

            throw new TranslationProviderException(
                'Không kết nối được với dịch vụ dịch. Vui lòng thử lại sau.',
                503,
                $exception,
            );
        }

        if (! $response->successful()) {
            logger()->warning('MyMemory translation request failed.', [
                'status' => $response->status(),
            ]);

            throw new TranslationProviderException(
                $response->status() === 429
                    ? 'Dịch vụ dịch đang giới hạn yêu cầu. Vui lòng thử lại sau.'
                    : 'MyMemory từ chối yêu cầu. Vui lòng rút gọn câu hoặc thử lại sau.',
                $response->status() === 429 ? 429 : 502,
            );
        }

        $payload = $response->json();
        if ((int) data_get($payload, 'responseStatus', 0) !== 200) {
            logger()->warning('MyMemory returned an unsuccessful translation status.', [
                'status' => data_get($payload, 'responseStatus'),
            ]);

            throw new TranslationProviderException(
                'MyMemory không thể dịch câu này. Hãy kiểm tra nội dung và thử lại.',
                502,
            );
        }

        $translation = data_get($payload, 'responseData.translatedText');
        if (! \is_string($translation) || trim($translation) === '') {
            logger()->warning('MyMemory returned an empty translation.');

            throw new TranslationProviderException(
                'Dịch vụ không trả về bản dịch. Vui lòng thử lại.',
                502,
            );
        }

        return html_entity_decode($translation, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public function translateLongText(string $text, string $source, string $target): string
    {
        $translations = [];

        foreach ($this->splitIntoChunks($text) as $chunk) {
            $translations[] = $this->translate($chunk, $source, $target);
        }

        return implode('', $translations);
    }

    /**
     * @return array<int, string>
     */
    private function splitIntoChunks(string $text): array
    {
        $chunks = [];

        while (strlen($text) > self::MAX_CHUNK_BYTES) {
            $chunk = mb_strcut($text, 0, self::MAX_CHUNK_BYTES, 'UTF-8');
            $boundary = 0;

            foreach ([' ', "\t", "\r", "\n", '。', '！', '？', '；', '，', '、', '.', '!', '?', ';', ','] as $separator) {
                $position = strrpos($chunk, $separator);
                if ($position !== false) {
                    $boundary = max($boundary, $position + strlen($separator));
                }
            }

            if ($boundary > self::MAX_CHUNK_BYTES / 2) {
                $chunk = substr($chunk, 0, $boundary);
            }

            $chunks[] = $chunk;
            $text = substr($text, strlen($chunk));
        }

        if ($text !== '') {
            $chunks[] = $text;
        }

        return $chunks;
    }
}
