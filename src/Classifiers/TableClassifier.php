<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Classifiers;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockClassifier;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Inline\InlineFormatter;

final class TableClassifier implements BlockClassifier
{
    public function __construct(private readonly InlineFormatter $inline)
    {
    }

    public function classify(Block $block, BlockRenderer $renderer): ?string
    {
        $lines = $block->lines;

        if (count($lines) < 2) {
            return null;
        }

        $rows = array_map(
            static fn (string $line): array => preg_split('/\s{2,}/', $line) ?: [$line],
            $lines
        );

        $columnCount = count($rows[0]);

        if ($columnCount < 2) {
            return null;
        }

        foreach ($rows as $row) {
            if (count($row) !== $columnCount) {
                return null;
            }
        }

        $header = $this->renderRow($rows[0]);
        $separator = '| ' . implode(' | ', array_fill(0, $columnCount, '---')) . ' |';
        $body = array_map($this->renderRow(...), array_slice($rows, 1));

        return implode("\n", [$header, $separator, ...$body]);
    }

    /** @param string[] $cells */
    private function renderRow(array $cells): string
    {
        return '| ' . implode(' | ', array_map(
            fn (string $cell): string => str_replace('|', '\\|', $this->inline->format($cell)),
            $cells
        )) . ' |';
    }
}
