<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown;

interface BlockClassifier
{
    /**
     * Return the rendered Markdown for this block, or null to mean
     * "not my kind of block, try the next classifier."
     */
    public function classify(Block $block, BlockRenderer $renderer): ?string;
}
