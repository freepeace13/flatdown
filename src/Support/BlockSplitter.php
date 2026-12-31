<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Support;

use Freepeace13\Flatdown\Block;

final class BlockSplitter
{
    /** @return Block[] */
    public static function split(string $text): array
    {
        $chunks = preg_split('/\n\s*\n/', $text) ?: [];

        $blocks = [];

        foreach ($chunks as $chunk) {
            $lines = array_values(array_filter(
                array_map('trim', explode("\n", $chunk)),
                static fn (string $line): bool => $line !== ''
            ));

            if ($lines !== []) {
                $blocks[] = new Block($lines);
            }
        }

        return $blocks;
    }
}
