<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Inline;

final class InlineFormatter
{
    /** @param InlineTransformer[] $transformers applied in order */
    public function __construct(private readonly array $transformers = [])
    {
    }

    public static function default(): self
    {
        return new self([new UrlLinkifier(), new HtmlEscaper()]);
    }

    public function format(string $text): string
    {
        foreach ($this->transformers as $transformer) {
            $text = $transformer->transform($text);
        }

        return $text;
    }
}
