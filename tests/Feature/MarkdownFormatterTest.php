<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Feature;

use Freepeace13\Flatdown\MarkdownFormatter;
use PHPUnit\Framework\TestCase;

final class MarkdownFormatterTest extends TestCase
{
    public function test_single_line_heading(): void
    {
        $result = MarkdownFormatter::default()->format('Getting Started');

        self::assertSame('## Getting Started', $result);
    }

    public function test_all_caps_heading_running_directly_into_body_text(): void
    {
        $result = MarkdownFormatter::default()->format(
            "EXPERIENCE\nWorked as a software engineer for five years."
        );

        self::assertSame(
            "## EXPERIENCE\n\nWorked as a software engineer for five years.",
            $result
        );
    }

    public function test_title_case_heading_with_connector_word_running_into_body_text(): void
    {
        $result = MarkdownFormatter::default()->format(
            "Skills and Certifications\nPHP, Laravel, and testing."
        );

        self::assertSame(
            "## Skills and Certifications\n\nPHP, Laravel, and testing.",
            $result
        );
    }

    public function test_heading_ish_line_ending_in_punctuation_is_not_a_heading(): void
    {
        $result = MarkdownFormatter::default()->format('This Looks Like A Heading.');

        self::assertSame('This Looks Like A Heading.', $result);
    }

    public function test_bullet_list_with_unicode_glyph_with_and_without_space(): void
    {
        $result = MarkdownFormatter::default()->format("• First item\n•Second item");

        self::assertSame("- First item\n- Second item", $result);
    }

    public function test_bullet_list_with_ascii_markers_requires_real_space(): void
    {
        $result = MarkdownFormatter::default()->format(
            "- First item\nstate-of-the-art continuation"
        );

        self::assertSame(
            '- First item state-of-the-art continuation',
            $result
        );
    }

    public function test_bullet_list_preceded_by_leading_context(): void
    {
        $result = MarkdownFormatter::default()->format(
            "Senior Engineer\n- Led the platform migration\n- Mentored junior engineers"
        );

        self::assertSame(
            "Senior Engineer\n\n- Led the platform migration\n- Mentored junior engineers",
            $result
        );
    }

    public function test_bullet_item_wraps_onto_unmarked_continuation_line(): void
    {
        $result = MarkdownFormatter::default()->format(
            "- Led the platform migration\nacross three regions"
        );

        self::assertSame(
            '- Led the platform migration across three regions',
            $result
        );
    }

    public function test_numbered_list_dot_and_paren_styles_with_context_and_continuation(): void
    {
        $result = MarkdownFormatter::default()->format(
            "Installation steps:\n1. Run composer require\nand wait for it to finish\n2) Publish the config"
        );

        self::assertSame(
            "Installation steps:\n\n1. Run composer require and wait for it to finish\n2. Publish the config",
            $result
        );
    }

    public function test_table_with_escaped_pipe_cell(): void
    {
        $result = MarkdownFormatter::default()->format(
            "Name        Note\nAda         A|B"
        );

        self::assertSame(
            "| Name | Note |\n| --- | --- |\n| Ada | A\\|B |",
            $result
        );
    }

    public function test_block_with_ragged_column_counts_falls_through_to_paragraph(): void
    {
        $result = MarkdownFormatter::default()->format(
            "Name        Role\nAda         Engineer      Extra"
        );

        self::assertSame('Name        Role Ada         Engineer      Extra', $result);
    }

    public function test_bare_url_is_linkified_in_heading_list_table_and_paragraph(): void
    {
        $result = MarkdownFormatter::default()->format(implode("\n\n", [
            'See https://example.com',
            "- Visit https://example.com\n",
            "Name        Link\nRow         https://example.com",
            'Read more at https://example.com for details.',
        ]));

        self::assertStringContainsString(
            '## See [https://example.com](https://example.com)',
            $result
        );
        self::assertStringContainsString(
            '- Visit [https://example.com](https://example.com)',
            $result
        );
        self::assertStringContainsString(
            '| Row | [https://example.com](https://example.com) |',
            $result
        );
        self::assertStringContainsString(
            'Read more at [https://example.com](https://example.com) for details.',
            $result
        );
    }

    public function test_crlf_input_and_zero_width_characters_are_normalized(): void
    {
        $bulletWithZwsp = "\u{2022}\u{200B}First item";

        $result = MarkdownFormatter::default()->format("Title\r\n\r\n{$bulletWithZwsp}");

        self::assertSame("## Title\n\n- First item", $result);
    }

    public function test_multiple_blocks_are_joined_and_empty_blocks_are_dropped(): void
    {
        $result = MarkdownFormatter::default()->format("Title\n\n\n\nBody paragraph.");

        self::assertSame("## Title\n\nBody paragraph.", $result);
    }

    public function test_default_classifiers_can_be_spliced_with_a_custom_classifier(): void
    {
        $custom = new class implements \Freepeace13\Flatdown\BlockClassifier {
            public function classify(
                \Freepeace13\Flatdown\Block $block,
                \Freepeace13\Flatdown\BlockRenderer $renderer
            ): ?string {
                if ($block->lines === ['SKILLS']) {
                    return '## Skills (custom)';
                }

                return null;
            }
        };

        $formatter = new MarkdownFormatter([
            $custom,
            ...MarkdownFormatter::defaultClassifiers(),
        ]);

        self::assertSame('## Skills (custom)', $formatter->format('SKILLS'));
        self::assertSame('## Other Heading', $formatter->format('Other Heading'));
    }
}
