<?php

namespace App\Support;

final class ExamQuestionCatalog
{
    public const SKILLS = [
        'LISTENING' => 'Nghe',
        'SPEAKING' => 'Nói',
        'READING' => 'Đọc',
        'WRITING' => 'Viết',
    ];

    public const SECTIONS = [
        'VOCAB' => 'Từ vựng',
        'LISTENING' => 'Nghe',
        'SPEAKING' => 'Nói',
        'READING' => 'Đọc',
        'WRITING' => 'Viết',
    ];

    public const TYPES = [
        'MULTIPLE_CHOICE' => 'Khoanh một đáp án',
        'MULTI_SELECT' => 'Chọn nhiều đáp án',
        'FILL_BLANK' => 'Điền từ',
        'TRANSLATION' => 'Dịch',
        'TRUE_FALSE' => 'Đúng / Sai',
        'REORDER' => 'Sắp xếp',
        'WRITING' => 'Tự luận',
        'SPEAKING' => 'Trả lời bằng giọng nói',
    ];

    public const CHOICE_TYPES = ['MULTIPLE_CHOICE', 'MULTI_SELECT', 'TRUE_FALSE'];

    public static function isChoiceType(string $type): bool
    {
        return \in_array($type, self::CHOICE_TYPES, true);
    }

    public static function isCorrect(string $type, string $correctAnswer, mixed $submitted, array $options): bool
    {
        if ($type === 'MULTI_SELECT') {
            $expected = json_decode($correctAnswer, true, 512, JSON_THROW_ON_ERROR);
            if (! \is_array($expected) || ! \is_array($submitted) || $submitted === []) {
                return false;
            }

            $allowed = array_map(self::normalizeAnswer(...), $options);
            $actual = array_map(self::normalizeAnswer(...), $submitted);
            $expected = array_map(self::normalizeAnswer(...), $expected);

            if (array_diff($actual, $allowed) !== [] || \count($actual) !== \count(array_unique($actual))) {
                return false;
            }

            sort($actual);
            sort($expected);

            return $actual === $expected;
        }

        if (! \is_string($submitted) || trim($submitted) === '') {
            return false;
        }

        if ($type === 'SPEAKING') {
            return self::normalizeSpokenAnswer($submitted) === self::normalizeSpokenAnswer($correctAnswer);
        }

        if (\in_array($type, ['MULTIPLE_CHOICE', 'TRUE_FALSE'], true)
            && ! \in_array($submitted, $options, true)) {
            return false;
        }

        return self::normalizeAnswer($submitted) === self::normalizeAnswer($correctAnswer);
    }

    public static function normalizeAnswer(string $answer): string
    {
        $trimmed = trim($answer);

        return mb_strtolower(preg_replace('/\s+/u', ' ', $trimmed) ?? $trimmed);
    }

    private static function normalizeSpokenAnswer(string $answer): string
    {
        return preg_replace('/[\s\p{P}]+/u', '', trim($answer)) ?? trim($answer);
    }
}
