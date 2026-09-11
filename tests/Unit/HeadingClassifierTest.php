<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Unit;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Classifiers\HeadingClassifier;
use Freepeace13\Flatdown\Classifiers\ParagraphClassifier;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use PHPUnit\Framework\TestCase;

final class HeadingClassifierTest extends TestCase
{
    private function renderer(): BlockRenderer
    {
        $inline = InlineFormatter::default();

        return new BlockRenderer([
            new HeadingClassifier($inline),
            new ParagraphClassifier($inline),
        ]);
    }

    public function test_single_line_title_case_heading(): void
    {
        $result = $this->renderer()->render(new Block(['Getting Started']));

        self::assertSame('## Getting Started', $result);
    }

    public function test_single_line_all_caps_heading(): void
    {
        $result = $this->renderer()->render(new Block(['EXPERIENCE']));

        self::assertSame('## EXPERIENCE', $result);
    }

    public function test_line_ending_in_punctuation_is_not_a_heading(): void
    {
        $result = $this->renderer()->render(new Block(['This is a sentence.']));

        self::assertSame('This is a sentence.', $result);
    }

    public function test_all_caps_heading_running_directly_into_body(): void
    {
        $result = $this->renderer()->render(new Block([
            'EXPERIENCE',
            'Worked as a software engineer for five years.',
        ]));

        self::assertSame(
            "## EXPERIENCE\n\nWorked as a software engineer for five years.",
            $result
        );
    }

    public function test_title_case_heading_with_connector_word_running_into_body(): void
    {
        $result = $this->renderer()->render(new Block([
            'Skills and Certifications',
            'PHP, Laravel, and testing.',
        ]));

        self::assertSame(
            "## Skills and Certifications\n\nPHP, Laravel, and testing.",
            $result
        );
    }

    public function test_returns_null_for_non_heading_multiline_block(): void
    {
        $classifier = new HeadingClassifier(InlineFormatter::default());
        $renderer = $this->renderer();

        $result = $classifier->classify(new Block([
            'this is not a heading,',
            'it just wraps across lines.',
        ]), $renderer);

        self::assertNull($result);
    }
}
