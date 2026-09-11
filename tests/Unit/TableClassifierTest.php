<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Unit;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Classifiers\ParagraphClassifier;
use Freepeace13\Flatdown\Classifiers\TableClassifier;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use PHPUnit\Framework\TestCase;

final class TableClassifierTest extends TestCase
{
    private function classifier(): TableClassifier
    {
        return new TableClassifier(InlineFormatter::default());
    }

    private function renderer(): BlockRenderer
    {
        $inline = InlineFormatter::default();

        return new BlockRenderer([
            new TableClassifier($inline),
            new ParagraphClassifier($inline),
        ]);
    }

    public function test_two_column_aligned_block_renders_as_table(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Name        Role',
            'Ada         Engineer',
            'Grace       Admiral',
        ]), $this->renderer());

        self::assertSame(
            "| Name | Role |\n| --- | --- |\n| Ada | Engineer |\n| Grace | Admiral |",
            $result
        );
    }

    public function test_cell_containing_pipe_is_escaped(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Name        Note',
            'Ada         A|B',
        ]), $this->renderer());

        self::assertSame(
            "| Name | Note |\n| --- | --- |\n| Ada | A\\|B |",
            $result
        );
    }

    public function test_ragged_column_counts_return_null(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Name        Role',
            'Ada         Engineer      Extra',
        ]), $this->renderer());

        self::assertNull($result);
    }

    public function test_single_column_returns_null(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Just one line',
            'Another line',
        ]), $this->renderer());

        self::assertNull($result);
    }

    public function test_single_line_block_returns_null(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Name        Role',
        ]), $this->renderer());

        self::assertNull($result);
    }
}
