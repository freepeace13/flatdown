<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Support;

/** Recognizes bullet and numbered list lines. */
final class ListLine
{
    private const BULLET_GLYPH_PATTERN = '/^[•●▪]\s*(.*)$/u';
    private const BULLET_ASCII_PATTERN = '/^[\-\*]\s+(.*)$/u';

    /** Capped at three digits so a wrapped year ("2019. It ...") is not a marker. */
    private const NUMBERED_PATTERN = '/^(\d{1,3})[\.\)]\s+(.*)$/u';

    /** Returns the captured item text, or null if $line isn't a bullet line. */
    public static function matchBullet(string $line): ?string
    {
        if (preg_match(self::BULLET_GLYPH_PATTERN, $line, $matches) === 1) {
            return $matches[1];
        }

        if (preg_match(self::BULLET_ASCII_PATTERN, $line, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    public static function isBulletLine(string $line): bool
    {
        return self::matchBullet($line) !== null;
    }

    /**
     * Returns [number, text], or null if $line isn't a numbered line.
     *
     * @return array{string, string}|null
     */
    public static function matchNumbered(string $line): ?array
    {
        if (preg_match(self::NUMBERED_PATTERN, $line, $matches) === 1) {
            return [$matches[1], $matches[2]];
        }

        return null;
    }

    public static function isNumberedLine(string $line): bool
    {
        return self::matchNumbered($line) !== null;
    }

    /**
     * @param string[] $lines
     * @param callable(string): bool $matcher
     */
    public static function findFirstMatchIndex(array $lines, callable $matcher): ?int
    {
        foreach ($lines as $index => $line) {
            if ($matcher($line)) {
                return $index;
            }
        }

        return null;
    }
}
