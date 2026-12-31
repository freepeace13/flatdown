<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Inline;

/**
 * Makes HTML in the source text render literally. Run it after UrlLinkifier,
 * which relies on "<" to find the end of a URL, and before any transformer
 * that emits HTML or <autolinks> of its own.
 */
final class HtmlEscaper implements InlineTransformer
{
    /** An ampersand that would otherwise be decoded as an entity. */
    private const ENTITY_PATTERN = '/&(?=(?:[a-z][a-z0-9]*|#[0-9]+|#x[0-9a-f]+);)/i';

    public function transform(string $text): string
    {
        $text = preg_replace(self::ENTITY_PATTERN, '&amp;', $text) ?? $text;

        return str_replace('<', '&lt;', $text);
    }
}
