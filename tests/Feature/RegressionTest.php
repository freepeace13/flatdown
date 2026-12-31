<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Feature;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockClassifier;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\MarkdownFormatter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RegressionTest extends TestCase
{
    #[DataProvider('cases')]
    public function test_formats_as_expected(string $input, string $expected): void
    {
        self::assertSame($expected, MarkdownFormatter::default()->format($input));
    }

    /** @return iterable<string, array{string, string}> */
    public static function cases(): iterable
    {
        // Normalization
        yield 'invalid UTF-8 bytes are replaced' => ["caf\xE9 text.", 'caf? text.'];
        yield 'lone CR is a line break' => ["Title\r\rBody text.", "## Title\n\nBody text."];
        yield 'form feed separates blocks' => ["End of page.\fNext page.", "End of page.\n\nNext page."];
        yield 'NBSP-only line is blank' => ["Title\n\u{A0}\nBody text.", "## Title\n\nBody text."];
        yield 'NBSP column gaps form a table' => [
            "Name\u{A0}\u{A0}\u{A0}Role\nAda\u{A0}\u{A0}\u{A0}Engineer",
            "| Name | Role |\n| --- | --- |\n| Ada | Engineer |",
        ];
        yield 'ZWNJ is kept in Persian text' => ["می\u{200C}خواهم.", "می\u{200C}خواهم."];
        yield 'ZWJ is kept in emoji sequences' => [
            "Family \u{1F468}\u{200D}\u{1F469}.",
            "Family \u{1F468}\u{200D}\u{1F469}.",
        ];
        yield 'joiners are stripped from ASCII text' => ["of\u{200C}fice\u{200D} hours.", 'office hours.'];

        // Lists
        yield 'glyph on its own line takes the next line as text' => [
            "•\nFirst\n•\nSecond",
            "- First\n- Second",
        ];
        yield 'bullets under numbered items are nested' => [
            "1. A\n- a\nwrapped\n2. B\n- b",
            "1. A\n   - a wrapped\n2. B\n   - b",
        ];
        yield 'nesting indent follows the marker width' => ["10. A\n- a", "10. A\n    - a"];
        yield 'numbers under bullet items are nested' => ["- a\n1. b\n2. c", "- a\n  1. b\n  2. c"];
        yield 'wrapped year is not a list marker' => [
            "The company was founded in\n2019. It then grew quickly.",
            'The company was founded in 2019. It then grew quickly.',
        ];

        // Headings
        yield 'unpunctuated line directly under a heading is body text' => [
            "EXPERIENCE\nWorked as an engineer",
            "## EXPERIENCE\n\nWorked as an engineer",
        ];
        yield 'heading-cased line directly under a heading is a heading' => [
            "EXPERIENCE\nSenior Engineer",
            "## EXPERIENCE\n\n## Senior Engineer",
        ];

        // URLs
        yield 'balanced parentheses belong to the URL' => [
            'See https://en.wikipedia.org/wiki/Foo_(bar) now.',
            'See [https://en.wikipedia.org/wiki/Foo_(bar)](https://en.wikipedia.org/wiki/Foo_(bar)) now.',
        ];
        yield 'enclosing parentheses do not' => [
            'See (https://a.com/x) now.',
            'See ([https://a.com/x](https://a.com/x)) now.',
        ];
        yield 'enclosing brackets do not' => [
            'See [https://a.com] now.',
            'See [[https://a.com](https://a.com)] now.',
        ];
        yield 'balanced brackets belong to the URL' => [
            'See https://a.com/?q[]=1 now.',
            'See [https://a.com/?q[]=1](https://a.com/?q[]=1) now.',
        ];
        yield 'surrounding quotes do not' => [
            'See "https://a.com" or “https://b.com” now.',
            'See "[https://a.com](https://a.com)" or “[https://b.com](https://b.com)” now.',
        ];
    }

    #[DataProvider('htmlCases')]
    public function test_html_is_escaped_in_every_block_type(string $input, string $expected): void
    {
        self::assertSame($expected, MarkdownFormatter::default()->format($input));
    }

    /** @return iterable<string, array{string, string}> */
    public static function htmlCases(): iterable
    {
        yield 'heading' => ['The <b> Tag', '## The &lt;b> Tag'];
        yield 'bullet with context' => ["Use <i>:\n- a <b>", "Use &lt;i>:\n\n- a &lt;b>"];
        yield 'numbered' => ['1. a <b>', '1. a &lt;b>'];
        yield 'table' => ["A   B\n<b>   c", "| A | B |\n| --- | --- |\n| &lt;b> | c |"];
        yield 'paragraph with a tag split across lines' => ["Hi <img src=x\nonerror=y>.", 'Hi &lt;img src=x onerror=y>.'];
        yield 'tag directly after a URL stays out of the link' => [
            'See https://a.com/?x=1&y=2<br>.',
            'See [https://a.com/?x=1&y=2](https://a.com/?x=1&y=2)&lt;br>.',
        ];
    }

    public function test_constructor_without_arguments_uses_the_default_chain(): void
    {
        self::assertSame('Hello there.', (new MarkdownFormatter())->format('Hello there.'));
    }

    public function test_custom_classifiers_never_receive_empty_blocks(): void
    {
        $firstLine = new class implements BlockClassifier {
            public function classify(Block $block, BlockRenderer $renderer): string
            {
                return $block->lines === [] ? 'EMPTY' : $block->lines[0];
            }
        };

        self::assertSame('Hi', (new MarkdownFormatter([$firstLine]))->format("\n\nHi\n\n"));
    }
}
