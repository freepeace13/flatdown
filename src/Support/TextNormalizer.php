<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Support;

final class TextNormalizer
{
    /**
     * Zero-width joiners are only noise next to ASCII text. Between two
     * non-ASCII characters they carry meaning (Persian, Indic scripts, emoji).
     */
    private const INVISIBLE_CHARS_PATTERN = '/[\x{200B}\x{FEFF}]'
        . '|(?<![^\x00-\x7F])[\x{200C}\x{200D}]'
        . '|[\x{200C}\x{200D}](?![^\x00-\x7F])/u';

    public static function normalize(string $text): string
    {
        // Extractors can emit invalid UTF-8, which every /u pattern rejects.
        $text = mb_scrub($text, 'UTF-8');

        $text = strtr($text, [
            "\r\n" => "\n",
            "\r" => "\n",
            "\f" => "\n\n", // page break
            "\u{00A0}" => ' ',
        ]);

        return (string) preg_replace(self::INVISIBLE_CHARS_PATTERN, '', $text);
    }
}
