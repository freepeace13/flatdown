<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Support;

/**
 * Shared "first matching index" / "leading context" / "group items" logic
 * used by both BulletListClassifier and NumberedListClassifier. The two
 * classifiers only share this mechanical shape, not identity, so this is a
 * plain support class rather than a base class.
 */
final class ListLine
{
    private const BULLET_GLYPH_PATTERN = '/^[•●▪]\s*(.*)$/u';
    private const BULLET_ASCII_PATTERN = '/^[\-\*]\s+(.*)$/u';
    private const NUMBERED_PATTERN = '/^(\d+)[\.\)]\s+(.*)$/u';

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

    /** Returns [number, text], or null if $line isn't a numbered line. */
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

    /**
     * Groups lines from $startIndex onward into items: a matching line
     * starts a new item; a non-matching line is a wrapped continuation of
     * the previous item, appended to its text with a single space.
     *
     * @param string[] $lines
     * @param callable(string): (array{marker: mixed, text: string}|null) $matcher
     *        returns the new item's [marker, text] if $line starts a new
     *        item, or null if it is a continuation of the previous item.
     * @return array<int, array{marker: mixed, text: string}> items, in order
     */
    public static function groupItems(array $lines, int $startIndex, callable $matcher): array
    {
        $items = [];

        for ($i = $startIndex, $count = count($lines); $i < $count; $i++) {
            $line = $lines[$i];
            $newItem = $matcher($line);

            if ($newItem !== null) {
                $items[] = $newItem;
            } elseif ($items !== []) {
                $items[count($items) - 1]['text'] .= ' ' . $line;
            }
        }

        return $items;
    }
}
