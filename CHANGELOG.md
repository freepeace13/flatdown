# Changelog

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/).

## [Unreleased]

## [0.1.0] - 2027-01-01

First tagged release.

### Added

- Heading, bullet list, numbered list, table and paragraph classifiers, with
  bare-URL linking.
- `new MarkdownFormatter()` uses the default classifier chain. It previously
  had no classifiers and returned an empty string.
- `Block::$followsHeading`, set on lines that run straight on from a heading.

### Fixed

- HTML in the source text is escaped, so it renders as literal text instead of
  live markup.
- Invalid UTF-8 input no longer throws a `TypeError`; bad bytes become `?`.
- Lone `\r` line endings, form feeds and non-breaking spaces are recognized as
  line breaks, page breaks and spaces.
- Zero-width joiners are kept between non-ASCII characters, so Persian text and
  emoji sequences are no longer corrupted.
- Blocks mixing bullets and numbers render as nested lists instead of merging
  items together.
- A bullet glyph on its own line no longer leaves a double space in the item.
- A wrapped line starting with a year ("2019. It then…") is no longer read as a
  numbered list.
- An unpunctuated body line directly under a heading is no longer turned into a
  second heading.
- URLs keep balanced brackets, such as `/wiki/Foo_(bar)`, and exclude
  surrounding quotes and square brackets.
- Custom classifiers no longer receive blocks with no lines.

[Unreleased]: https://github.com/freepeace13/flatdown/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/freepeace13/flatdown/releases/tag/v0.1.0
