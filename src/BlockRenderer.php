<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown;

final class BlockRenderer
{
    /** @param BlockClassifier[] $classifiers tried in order, first match wins */
    public function __construct(private readonly array $classifiers)
    {
    }

    public function render(Block $block): string
    {
        foreach ($this->classifiers as $classifier) {
            $result = $classifier->classify($block, $this);

            if ($result !== null) {
                return $result;
            }
        }

        return ''; // unreachable if ParagraphClassifier is always last
    }
}
