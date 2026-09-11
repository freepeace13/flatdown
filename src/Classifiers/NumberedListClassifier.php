<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Classifiers;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockClassifier;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use Freepeace13\Flatdown\Support\ListLine;

final class NumberedListClassifier implements BlockClassifier
{
    public function __construct(private readonly InlineFormatter $inline)
    {
    }

    public function classify(Block $block, BlockRenderer $renderer): ?string
    {
        $lines = $block->lines;
        $numberedStart = ListLine::findFirstMatchIndex($lines, ListLine::isNumberedLine(...));

        if ($numberedStart === null) {
            return null;
        }

        $leadingLines = array_slice($lines, 0, $numberedStart);

        $items = ListLine::groupItems(
            $lines,
            $numberedStart,
            static function (string $line): ?array {
                $match = ListLine::matchNumbered($line);

                return $match === null ? null : ['marker' => $match[0], 'text' => $match[1]];
            }
        );

        $renderedItems = implode("\n", array_map(
            fn (array $item): string => $item['marker'] . '. ' . $this->inline->format($item['text']),
            $items
        ));

        if ($leadingLines === []) {
            return $renderedItems;
        }

        $context = $this->inline->format(implode(' ', $leadingLines));

        return $context . "\n\n" . $renderedItems;
    }
}
