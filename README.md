# flatdown

Turn flat, positionless text into structured Markdown by inferring headings,
lists, and tables from line shape — spacing, casing, punctuation, and
indentation-free bullet/number markers.

## Why

PDF and similar text extractors give you a flat string with no real semantic
structure: no font sizes, no bounding boxes, no indentation levels. flatdown
recovers plausible Markdown structure from that flat text using a chain of
small, independently swappable heuristics.

## What it does not do

- **Extract text from a file.** flatdown has zero dependency on any PDF/DOCX
  parsing library. Bring your own already-extracted text.
- **Assemble multi-page documents.** If you have multiple pages of text, call
  `format()` once per page and join the results yourself.
- **Integrate with any framework.** This is a plain Composer library usable
  from any PHP 8.1+ codebase — no service providers, no config files.

## Install

```bash
composer require freepeace13/flatdown
```

## Usage

```php
use Freepeace13\Flatdown\MarkdownFormatter;

$formatter = MarkdownFormatter::default();
$markdown = $formatter->format($extractedPageText);
```

### Customizing the classifier chain

Splice a domain-specific classifier ahead of the defaults:

```php
use Freepeace13\Flatdown\MarkdownFormatter;

$formatter = new MarkdownFormatter([
    new SkillsSectionClassifier(),
    ...MarkdownFormatter::defaultClassifiers(),
]);
```

`MarkdownFormatter::default()` builds the standard chain for drop-in use.
`MarkdownFormatter::defaultClassifiers()` returns that same chain as an array
so you can splice your own classifiers into it rather than rebuilding it.

## How it works

```
format(string $text): string
  1. TextNormalizer::normalize($text)   -- fixed preprocessing
  2. BlockSplitter::split($normalized)  -- split on blank lines
  3. foreach Block -> BlockRenderer::render($block)
  4. join non-empty rendered blocks with "\n\n"
```

Each `Block` is tried against an ordered list of `BlockClassifier`s — first
match wins:

1. `HeadingClassifier` — single-line heading-shaped blocks, and headings
   that run directly into body text with no blank line (ALL-CAPS or Title
   Case).
2. `BulletListClassifier` — Unicode glyph (`•●▪`) or ASCII (`-`/`*`)
   bullets, with leading context and wrapped continuation lines.
3. `NumberedListClassifier` — `1.` / `1)` style numbered lists, same shape
   as bullets.
4. `TableClassifier` — blocks where every line splits into the same number
   of whitespace-aligned columns (2+ columns).
5. `ParagraphClassifier` — fallback; always matches.

Leaf text (heading text, list item text, table cells, paragraphs) is run
through an ordered `InlineTransformer` pipeline — `UrlLinkifier` by default,
wrapping bare URLs in `[url](url)` — before being assembled into Markdown.

## Testing

```bash
composer test
```

## License

MIT
