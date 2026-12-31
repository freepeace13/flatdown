<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Inline;

final class UrlLinkifier implements InlineTransformer
{
    /**
     * Brackets belong to the URL only when balanced, as in /wiki/Foo_(bar);
     * quotes and trailing punctuation never do.
     */
    private const PATTERN = '~\bhttps?://'
        . '(?:[^\s<>()\[\]"“”„«»]'
        . '|\([^\s<>()\[\]"“”„«»]*\)'
        . '|\[[^\s<>()\[\]"“”„«»]*\])+'
        . '(?<![.,;:!?\'’])~iu';

    public function transform(string $text): string
    {
        return preg_replace_callback(
            self::PATTERN,
            static fn (array $matches): string => '[' . $matches[0] . '](' . $matches[0] . ')',
            $text
        ) ?? $text;
    }
}
