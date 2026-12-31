<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Classifiers;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockClassifier;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use Freepeace13\Flatdown\Support\HeadingHeuristics;
use Freepeace13\Flatdown\Support\ListLine;

final class HeadingClassifier implements BlockClassifier
{
    public function __construct(private readonly InlineFormatter $inline)
    {
    }

    public function classify(Block $block, BlockRenderer $renderer): ?string
    {
        $lines = $block->lines;

        // Case A: single-line block that looks like a heading. Directly under
        // another heading there is no blank line to set it apart, so the
        // stricter casing check applies.
        if (count($lines) === 1) {
            $isHeading = $block->followsHeading
                ? HeadingHeuristics::looksLikeHeadingWithoutBreak($lines[0])
                : HeadingHeuristics::looksLikeHeading($lines[0]);

            return $isHeading ? '## ' . $this->inline->format($lines[0]) : null;
        }

        if ($lines === []) {
            return null;
        }

        // Case B: heading with no blank line before the body.
        $firstLine = $lines[0];

        if (ListLine::isBulletLine($firstLine) || ListLine::isNumberedLine($firstLine)) {
            return null;
        }

        $firstBulletIndex = ListLine::findFirstMatchIndex($lines, ListLine::isBulletLine(...));
        $firstNumberedIndex = ListLine::findFirstMatchIndex($lines, ListLine::isNumberedLine(...));

        if ($firstBulletIndex !== null || $firstNumberedIndex !== null) {
            return null;
        }

        if (!HeadingHeuristics::looksLikeHeadingWithoutBreak($firstLine)) {
            return null;
        }

        $heading = '## ' . $this->inline->format($firstLine);
        $rest = $renderer->render(new Block(array_slice($lines, 1), followsHeading: true));

        if ($rest === '') {
            return $heading;
        }

        return $heading . "\n\n" . $rest;
    }
}
