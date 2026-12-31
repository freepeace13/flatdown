<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Support;

use Freepeace13\Flatdown\Inline\InlineFormatter;

/**
 * Renders a block containing list lines. The marker type that appears first
 * owns the outer list; items of the other type are nested under the item
 * they follow. Lines before the first marker become a leading paragraph.
 */
final class ListRenderer
{
    /** @param string[] $lines */
    public static function render(array $lines, int $start, InlineFormatter $inline): string
    {
        $outerIsBullet = ListLine::isBulletLine($lines[$start]);
        $nestedIndent = '';
        $prefixes = [];
        $texts = [];

        foreach (array_slice($lines, $start) as $line) {
            $bullet = ListLine::matchBullet($line);
            $numbered = ListLine::matchNumbered($line);

            if ($bullet !== null) {
                [$marker, $text] = ['- ', $bullet];
            } elseif ($numbered !== null) {
                [$marker, $text] = [$numbered[0] . '. ', $numbered[1]];
            } else {
                // Wrapped continuation of the previous item.
                $last = count($texts) - 1;
                $texts[$last] = ltrim($texts[$last] . ' ' . $line);

                continue;
            }

            $isOuter = ($bullet !== null) === $outerIsBullet;

            if ($isOuter) {
                $nestedIndent = str_repeat(' ', strlen($marker));
            }

            $prefixes[] = $isOuter ? $marker : $nestedIndent . $marker;
            $texts[] = $text;
        }

        $list = implode("\n", array_map(
            static fn (string $prefix, string $text): string => rtrim($prefix . $inline->format($text)),
            $prefixes,
            $texts
        ));

        if ($start === 0) {
            return $list;
        }

        return $inline->format(implode(' ', array_slice($lines, 0, $start))) . "\n\n" . $list;
    }
}
