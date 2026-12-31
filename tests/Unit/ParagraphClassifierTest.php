<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Unit;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Classifiers\ParagraphClassifier;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use PHPUnit\Framework\TestCase;

final class ParagraphClassifierTest extends TestCase
{
    public function test_joins_lines_with_a_single_space(): void
    {
        $classifier = new ParagraphClassifier(InlineFormatter::default());
        $renderer = new BlockRenderer([$classifier]);

        $result = $classifier->classify(new Block([
            'This paragraph wraps',
            'across two lines.',
        ]), $renderer);

        self::assertSame('This paragraph wraps across two lines.', $result);
    }

    public function test_never_returns_null(): void
    {
        $classifier = new ParagraphClassifier(InlineFormatter::default());
        $renderer = new BlockRenderer([$classifier]);

        $result = $classifier->classify(new Block(['anything']), $renderer);

        self::assertSame('anything', $result);
    }
}
