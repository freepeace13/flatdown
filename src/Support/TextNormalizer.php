<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Support;

final class TextNormalizer
{
    private const INVISIBLE_CHARS_PATTERN = '/[\x{200B}\x{200C}\x{200D}\x{FEFF}]/u';

    public static function normalize(string $text): string
    {
        $text = str_replace("\r\n", "\n", $text);

        return preg_replace(self::INVISIBLE_CHARS_PATTERN, '', $text);
    }
}
