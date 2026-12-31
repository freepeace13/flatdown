<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown;

final class Block
{
    /**
     * @param string[] $lines non-empty, trimmed
     * @param bool $followsHeading true when a heading ran straight into these
     *        lines, so they are not a free-standing block of their own
     */
    public function __construct(
        public readonly array $lines,
        public readonly bool $followsHeading = false,
    ) {
    }
}
