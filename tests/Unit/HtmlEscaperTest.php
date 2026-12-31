<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Unit;

use Freepeace13\Flatdown\Inline\HtmlEscaper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class HtmlEscaperTest extends TestCase
{
    #[DataProvider('cases')]
    public function test_escapes_html(string $input, string $expected): void
    {
        self::assertSame($expected, (new HtmlEscaper())->transform($input));
    }

    /** @return iterable<string, array{string, string}> */
    public static function cases(): iterable
    {
        yield 'tag' => ['<script>alert(1)</script>', '&lt;script>alert(1)&lt;/script>'];
        yield 'comment' => ['<!-- hidden -->', '&lt;!-- hidden -->'];
        yield 'literal named entity' => ['Write &lt; here', 'Write &amp;lt; here'];
        yield 'literal numeric entities' => ['&#60; &#x3C;', '&amp;#60; &amp;#x3C;'];
        yield 'plain ampersand is untouched' => ['R&D & more', 'R&D & more'];
    }
}
