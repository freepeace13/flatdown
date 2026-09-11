<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Inline;

interface InlineTransformer
{
    public function transform(string $text): string;
}
