<?php

namespace App\Services;

use RuntimeException;
use Transliterator;

class ChinesePinyinService
{
    public function convert(string $text): string
    {
        $transliterator = Transliterator::create('Han-Latin');
        if ($transliterator === false) {
            throw new RuntimeException('Không thể khởi tạo bộ chuyển chữ Hán sang pinyin.');
        }

        $pinyin = $transliterator->transliterate($text);
        if ($pinyin === false) {
            throw new RuntimeException('Không thể chuyển bản dịch tiếng Trung sang pinyin.');
        }

        $normalized = preg_replace('/\s+/u', ' ', trim($pinyin));
        if ($normalized === null) {
            throw new RuntimeException('Không thể chuẩn hóa phiên âm pinyin.');
        }

        if ($normalized === '') {
            return '';
        }

        return mb_strtoupper(mb_substr($normalized, 0, 1, 'UTF-8'), 'UTF-8')
            .mb_substr($normalized, 1, null, 'UTF-8');
    }
}
