<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Unit;

use Freepeace13\Flatdown\Inline\UrlLinkifier;
use PHPUnit\Framework\TestCase;

final class UrlLinkifierTest extends TestCase
{
    public function test_wraps_a_bare_url_in_markdown_link_syntax(): void
    {
        $result = (new UrlLinkifier())->transform('See https://example.com for details.');

        self::assertSame(
            'See [https://example.com](https://example.com) for details.',
            $result
        );
    }

    public function test_excludes_trailing_punctuation_from_the_url(): void
    {
        $result = (new UrlLinkifier())->transform('Visit https://example.com/path, then continue.');

        self::assertSame(
            'Visit [https://example.com/path](https://example.com/path), then continue.',
            $result
        );
    }

    public function test_leaves_text_without_a_url_unchanged(): void
    {
        $result = (new UrlLinkifier())->transform('No links here.');

        self::assertSame('No links here.', $result);
    }
}
