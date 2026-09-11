<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Classifiers;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockClassifier;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use Freepeace13\Flatdown\Support\ListLine;

final class BulletListClassifier implements BlockClassifier
{
    public function __construct(private readonly InlineFormatter $inline)
    {
    }

    public function classify(Block $block, BlockRenderer $renderer): ?string
    {
        $lines = $block->lines;
        $bulletStart = ListLine::findFirstMatchIndex($lines, ListLine::isBulletLine(...));

        if ($bulletStart === null) {
            return null;
        }

        $leadingLines = array_slice($lines, 0, $bulletStart);

        $items = ListLine::groupItems(
            $lines,
            $bulletStart,
            static function (string $line): ?array {
                $text = ListLine::matchBullet($line);

                return $text === null ? null : ['marker' => null, 'text' => $text];
            }
        );

        $renderedItems = implode("\n", array_map(
            fn (array $item): string => '- ' . $this->inline->format($item['text']),
            $items
        ));

        if ($leadingLines === []) {
            return $renderedItems;
        }

        $context = $this->inline->format(implode(' ', $leadingLines));

        return $context . "\n\n" . $renderedItems;
    }
}
