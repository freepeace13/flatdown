<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Classifiers;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockClassifier;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use Freepeace13\Flatdown\Support\ListLine;
use Freepeace13\Flatdown\Support\ListRenderer;

final class NumberedListClassifier implements BlockClassifier
{
    public function __construct(private readonly InlineFormatter $inline)
    {
    }

    public function classify(Block $block, BlockRenderer $renderer): ?string
    {
        $start = ListLine::findFirstMatchIndex($block->lines, ListLine::isNumberedLine(...));

        if ($start === null) {
            return null;
        }

        $otherStart = ListLine::findFirstMatchIndex($block->lines, ListLine::isBulletLine(...));

        if ($otherStart !== null && $otherStart < $start) {
            return null; // BulletListClassifier owns the outer list
        }

        return ListRenderer::render($block->lines, $start, $this->inline);
    }
}
