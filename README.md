# flatdown

[![tests](https://github.com/freepeace13/flatdown/actions/workflows/tests.yml/badge.svg)](https://github.com/freepeace13/flatdown/actions/workflows/tests.yml)
[![Packagist version](https://img.shields.io/packagist/v/freepeace13/flatdown.svg)](https://packagist.org/packages/freepeace13/flatdown)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

Turn flat, positionless text into structured Markdown.

PDF and similar text extractors often give you a plain string: no font sizes, no
bounding boxes, no indentation. flatdown infers headings, lists and tables from
what is left, which is casing, punctuation, spacing and list markers.

**Input**

```text
QUARTERLY REPORT
Revenue grew in every region. Details are at
https://example.com/q3.

Next steps:
• Hire two engineers
• Open the Cebu office
by the end of March

Region      Revenue
North       1200
South       950
```

**Output**

```markdown
## QUARTERLY REPORT

Revenue grew in every region. Details are at [https://example.com/q3](https://example.com/q3).

Next steps:

- Hire two engineers
- Open the Cebu office by the end of March

| Region | Revenue |
| --- | --- |
| North | 1200 |
| South | 950 |
```

## Install

```bash
composer require freepeace13/flatdown
```

Requires PHP 8.1+ with `mbstring`. There are no other runtime dependencies.

## Usage

```php
use Freepeace13\Flatdown\MarkdownFormatter;

$markdown = MarkdownFormatter::default()->format($extractedText);
```

flatdown does not read files. Extract the text first, for example with
`pdftotext`, whose `-layout` option keeps the column spacing that table
detection needs:

```php
$text = shell_exec('pdftotext -layout ' . escapeshellarg($path) . ' -');
$markdown = MarkdownFormatter::default()->format((string) $text);
```

Form feeds between pages are treated as block breaks, so a whole document can be
formatted in one call.

## How it works

Text is normalized and split into blocks on blank lines. Each block goes to the
first classifier that recognizes it:

| Order | Classifier | Recognizes |
| --- | --- | --- |
| 1 | `HeadingClassifier` | A short unpunctuated line on its own, or an ALL-CAPS or Title Case line running into body text |
| 2 | `BulletListClassifier` | `•` `●` `▪` `-` `*` items, including wrapped lines and nested numbers |
| 3 | `NumberedListClassifier` | `1.` and `1)` items, including wrapped lines and nested bullets |
| 4 | `TableClassifier` | Lines that all split into the same number of space-aligned columns |
| 5 | `ParagraphClassifier` | Everything else |

Bare URLs are turned into links along the way, and HTML is escaped.

These are guesses from line shape, so some input will be misread. See
[the heuristics](docs/heuristics.md) for the exact rules and known limitations.

**Untrusted input:** HTML in the source text is escaped, so tags show up as
literal text. Markdown syntax is not, including links such as
`[x](javascript:...)`, so have your Markdown renderer block unsafe links.

## Extending

Put your own classifier ahead of the defaults to handle domain-specific blocks:

```php
$formatter = new MarkdownFormatter([
    new NoteClassifier(),
    ...MarkdownFormatter::defaultClassifiers(),
]);
```

[Extending flatdown](docs/extending.md) covers writing classifiers and inline
transformers, with working examples.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Changes are listed in the
[changelog](CHANGELOG.md).

## License

[MIT](LICENSE)
