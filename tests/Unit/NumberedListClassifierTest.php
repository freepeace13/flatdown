<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Unit;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Classifiers\NumberedListClassifier;
use Freepeace13\Flatdown\Classifiers\ParagraphClassifier;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use PHPUnit\Framework\TestCase;

final class NumberedListClassifierTest extends TestCase
{
    private function classifier(): NumberedListClassifier
    {
        return new NumberedListClassifier(InlineFormatter::default());
    }

    private function renderer(): BlockRenderer
    {
        $inline = InlineFormatter::default();

        return new BlockRenderer([
            new NumberedListClassifier($inline),
            new ParagraphClassifier($inline),
        ]);
    }

    public function test_dot_style_numbered_list(): void
    {
        $result = $this->classifier()->classify(new Block([
            '1. First step',
            '2. Second step',
        ]), $this->renderer());

        self::assertSame("1. First step\n2. Second step", $result);
    }

    public function test_paren_style_numbered_list(): void
    {
        $result = $this->classifier()->classify(new Block([
            '1) First step',
            '2) Second step',
        ]), $this->renderer());

        self::assertSame("1. First step\n2. Second step", $result);
    }

    public function test_numbered_list_with_leading_context(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Installation steps:',
            '1. Run composer require',
            '2. Publish the config',
        ]), $this->renderer());

        self::assertSame(
            "Installation steps:\n\n1. Run composer require\n2. Publish the config",
            $result
        );
    }

    public function test_wrapped_continuation_merges_into_previous_item(): void
    {
        $result = $this->classifier()->classify(new Block([
            '1. Run composer require',
            'and wait for it to finish',
        ]), $this->renderer());

        self::assertSame(
            '1. Run composer require and wait for it to finish',
            $result
        );
    }

    public function test_returns_null_when_no_numbered_line_present(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Just a plain paragraph.',
        ]), $this->renderer());

        self::assertNull($result);
    }
}
