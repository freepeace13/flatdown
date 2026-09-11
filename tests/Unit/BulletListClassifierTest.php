<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown\Tests\Unit;

use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Classifiers\BulletListClassifier;
use Freepeace13\Flatdown\Classifiers\ParagraphClassifier;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use PHPUnit\Framework\TestCase;

final class BulletListClassifierTest extends TestCase
{
    private function classifier(): BulletListClassifier
    {
        return new BulletListClassifier(InlineFormatter::default());
    }

    private function renderer(): BlockRenderer
    {
        $inline = InlineFormatter::default();

        return new BlockRenderer([
            new BulletListClassifier($inline),
            new ParagraphClassifier($inline),
        ]);
    }

    public function test_unicode_glyph_bullets_with_space(): void
    {
        $result = $this->classifier()->classify(new Block([
            '• First item',
            '• Second item',
        ]), $this->renderer());

        self::assertSame("- First item\n- Second item", $result);
    }

    public function test_unicode_glyph_bullets_without_following_space(): void
    {
        $result = $this->classifier()->classify(new Block([
            '•First item',
        ]), $this->renderer());

        self::assertSame('- First item', $result);
    }

    public function test_ascii_bullets_require_real_space(): void
    {
        $result = $this->classifier()->classify(new Block([
            '- First item',
            '- Second item',
        ]), $this->renderer());

        self::assertSame("- First item\n- Second item", $result);
    }

    public function test_hyphenated_word_is_not_misread_as_bullet(): void
    {
        $result = $this->classifier()->classify(new Block([
            'state-of-the-art solution',
        ]), $this->renderer());

        self::assertNull($result);
    }

    public function test_bullets_preceded_by_leading_context(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Senior Engineer',
            '- Led the platform migration',
            '- Mentored junior engineers',
        ]), $this->renderer());

        self::assertSame(
            "Senior Engineer\n\n- Led the platform migration\n- Mentored junior engineers",
            $result
        );
    }

    public function test_wrapped_continuation_merges_into_previous_item(): void
    {
        $result = $this->classifier()->classify(new Block([
            '- Led the platform migration',
            'across three regions in six months',
        ]), $this->renderer());

        self::assertSame(
            '- Led the platform migration across three regions in six months',
            $result
        );
    }

    public function test_returns_null_when_no_bullet_line_present(): void
    {
        $result = $this->classifier()->classify(new Block([
            'Just a plain paragraph.',
        ]), $this->renderer());

        self::assertNull($result);
    }
}
