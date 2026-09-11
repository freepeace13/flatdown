<?php

declare(strict_types=1);

namespace Freepeace13\Flatdown;

use Freepeace13\Flatdown\Classifiers\BulletListClassifier;
use Freepeace13\Flatdown\Classifiers\HeadingClassifier;
use Freepeace13\Flatdown\Classifiers\NumberedListClassifier;
use Freepeace13\Flatdown\Classifiers\ParagraphClassifier;
use Freepeace13\Flatdown\Classifiers\TableClassifier;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use Freepeace13\Flatdown\Support\BlockSplitter;
use Freepeace13\Flatdown\Support\TextNormalizer;

final class MarkdownFormatter
{
    /** @param BlockClassifier[] $classifiers */
    public function __construct(private readonly array $classifiers = [])
    {
    }

    /** Returns the default classifier chain described in the README. */
    public static function default(): self
    {
        return new self(self::defaultClassifiers());
    }

    /** @return BlockClassifier[] */
    public static function defaultClassifiers(): array
    {
        $inline = InlineFormatter::default();

        return [
            new HeadingClassifier($inline),
            new BulletListClassifier($inline),
            new NumberedListClassifier($inline),
            new TableClassifier($inline),
            new ParagraphClassifier($inline),
        ];
    }

    public function format(string $text): string
    {
        $normalized = TextNormalizer::normalize($text);
        $blocks = BlockSplitter::split($normalized);
        $renderer = new BlockRenderer($this->classifiers);

        $rendered = array_filter(
            array_map(static fn (Block $block): string => $renderer->render($block), $blocks),
            static fn (string $markdown): bool => $markdown !== ''
        );

        return implode("\n\n", $rendered);
    }
}
