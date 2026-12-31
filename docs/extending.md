# Extending flatdown

## Custom classifiers

A `BlockClassifier` receives a block's lines and returns Markdown, or `null` to
pass the block to the next classifier. This one turns `NOTE: …` blocks into
blockquotes:

```php
use Freepeace13\Flatdown\Block;
use Freepeace13\Flatdown\BlockClassifier;
use Freepeace13\Flatdown\BlockRenderer;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use Freepeace13\Flatdown\MarkdownFormatter;

final class NoteClassifier implements BlockClassifier
{
    public function classify(Block $block, BlockRenderer $renderer): ?string
    {
        if (!str_starts_with($block->lines[0], 'NOTE:')) {
            return null;
        }

        return '> ' . InlineFormatter::default()->format(implode(' ', $block->lines));
    }
}

$formatter = new MarkdownFormatter([
    new NoteClassifier(),
    ...MarkdownFormatter::defaultClassifiers(),
]);

echo $formatter->format("NOTE: Back up\nyour data first.");
// > NOTE: Back up your data first.
```

- `$block->lines` holds trimmed, non-empty lines, and always at least one.
- `$block->followsHeading` is true when a heading ran straight into the block.
- Run source text through an `InlineFormatter`, as above. It adds links and
  escapes HTML; text you return directly is not escaped.
- `$renderer->render(new Block($lines))` runs lines through the whole chain
  again. Pass fewer lines than you received, or it will recurse forever.
- A block that no classifier claims is dropped. If you build a chain from
  scratch, end it with `ParagraphClassifier`.

## Custom inline transformers

An `InlineTransformer` rewrites the text inside headings, list items, cells and
paragraphs. The built-in classifiers take an `InlineFormatter`, so pass your own
to change the pipeline:

```php
use Freepeace13\Flatdown\Classifiers\BulletListClassifier;
use Freepeace13\Flatdown\Classifiers\HeadingClassifier;
use Freepeace13\Flatdown\Classifiers\NumberedListClassifier;
use Freepeace13\Flatdown\Classifiers\ParagraphClassifier;
use Freepeace13\Flatdown\Classifiers\TableClassifier;
use Freepeace13\Flatdown\Inline\HtmlEscaper;
use Freepeace13\Flatdown\Inline\InlineFormatter;
use Freepeace13\Flatdown\Inline\InlineTransformer;
use Freepeace13\Flatdown\Inline\UrlLinkifier;
use Freepeace13\Flatdown\MarkdownFormatter;

final class EmailLinkifier implements InlineTransformer
{
    public function transform(string $text): string
    {
        return preg_replace('/[\w.+-]+@[\w-]+(?:\.[\w-]+)+/', '<$0>', $text) ?? $text;
    }
}

$inline = new InlineFormatter([
    new UrlLinkifier(),
    new HtmlEscaper(),
    new EmailLinkifier(), // emits <...>, so it must follow HtmlEscaper
]);

$formatter = new MarkdownFormatter([
    new HeadingClassifier($inline),
    new BulletListClassifier($inline),
    new NumberedListClassifier($inline),
    new TableClassifier($inline),
    new ParagraphClassifier($inline),
]);

echo $formatter->format('Write to ada@example.com.');
// Write to <ada@example.com>.
```

Pass `new InlineFormatter()` for no inline changes at all. That also turns off
HTML escaping, as does any pipeline without `HtmlEscaper`.
