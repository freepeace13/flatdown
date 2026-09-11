<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Support;

final class HeadingHeuristics
{
    private const CONNECTOR_WORDS = ['and', 'of', 'the', 'in', 'for', 'to', '&'];

    public static function looksLikeHeading(string $line): bool
    {
        if (mb_strlen($line) > 80) {
            return false;
        }

        if (ListLine::isBulletLine($line) || ListLine::isNumberedLine($line)) {
            return false;
        }

        if (preg_match('/\s{2,}/', $line) === 1) {
            return false;
        }

        if (preg_match('/[.,;:!?]$/', $line) === 1) {
            return false;
        }

        return true;
    }

    public static function looksLikeAllCapsHeading(string $line): bool
    {
        if (!self::looksLikeHeading($line)) {
            return false;
        }

        return !preg_match('/\p{Ll}/u', $line) && preg_match('/\p{Lu}/u', $line) === 1;
    }

    public static function looksLikeTitleCaseHeading(string $line): bool
    {
        if (!self::looksLikeHeading($line)) {
            return false;
        }

        $words = preg_split('/\s+/', trim($line));

        if ($words === false || count($words) < 2) {
            return false;
        }

        foreach ($words as $word) {
            $isConnector = in_array(mb_strtolower($word), self::CONNECTOR_WORDS, true);
            $startsUppercase = preg_match('/^\p{Lu}/u', $word) === 1;

            if (!$isConnector && !$startsUppercase) {
                return false;
            }
        }

        return true;
    }

    public static function looksLikeHeadingWithoutBreak(string $line): bool
    {
        return self::looksLikeAllCapsHeading($line) || self::looksLikeTitleCaseHeading($line);
    }
}
