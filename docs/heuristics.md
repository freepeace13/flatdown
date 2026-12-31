# Heuristics

What flatdown looks for, in the order it looks.

## Normalization

| Input | Becomes |
| --- | --- |
| Invalid UTF-8 bytes | `?` |
| `\r\n`, lone `\r` | `\n` |
| Form feed (page break) | blank line |
| Non-breaking space | space |
| Zero-width space, BOM | removed |
| Zero-width joiner / non-joiner | removed, unless between two non-ASCII characters |

Text is then split into blocks on blank lines, and each line is trimmed.

## Headings

All headings render as `##`; flat text carries no reliable level information.

A line is never a heading if it is over 80 characters, is a list item, contains
a run of two or more spaces, or ends in `.` `,` `;` `:` `!` or `?`.

- **On its own between blank lines:** any other line is a heading, whatever its
  casing.
- **Running straight into more text:** the line must also be ALL CAPS, or Title
  Case with at least two words. The words *and, of, the, in, for, to, &* may be
  lowercase. The remaining lines are classified again as their own block.

If the block contains list items, its first lines are treated as list context,
not as a heading.

## Lists

- **Bullets:** `•` `●` `▪` with or without a following space; `-` and `*` only
  with one.
- **Numbers:** one to three digits, then `.` or `)`, then a space. Longer
  numbers are taken to be wrapped prose, such as a year. Original numbers are
  kept.
- Unmarked lines after an item are joined to it.
- Lines before the first item become a paragraph above the list.
- If a block mixes both kinds, the first kind is the outer list and the other
  is nested beneath it.

## Tables

Every line in the block must split on runs of two or more whitespace characters
into the same number of columns, with at least two columns and two lines. The
first line is the header. Pipes in cells are escaped.

## Paragraphs

Everything else. Lines are joined with a space.

## Links

Bare `http://` and `https://` URLs become `[url](url)`. Brackets are part of the
URL only when balanced; quotes and trailing punctuation are left out.

## HTML

`<` becomes `&lt;`, and the `&` of anything that looks like an entity becomes
`&amp;`, so HTML in the source renders as literal text. Other ampersands are
left alone.

## Known limitations

- A short unpunctuated line between blank lines, such as a name or a caption,
  becomes a heading.
- A table with an empty cell has uneven columns, so it becomes a paragraph.
- A wrapped line that happens to start with `5. ` or `- ` is read as a list item.
- Words hyphenated across lines are not rejoined.
- Markdown already in the text is not escaped, including links with unsafe
  schemes such as `javascript:`. Block those in your renderer if the source is
  untrusted.
- HTML inside backticks is escaped too, so it shows as `&lt;` in the code span.
