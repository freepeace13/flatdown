<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown;

final class Block
{
    /** @param string[] $lines non-empty, trimmed */
    public function __construct(public readonly array $lines)
    {
    }
}
