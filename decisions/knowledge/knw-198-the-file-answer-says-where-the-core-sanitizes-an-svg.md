---
id: D-KNW-198
title: The file answer says where the core sanitizes an SVG
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::theFileAnswerSaysWhereTheCoreSanitizesAnSvg
---

# D-KNW-198 — The file answer says where the core sanitizes an SVG

**`fal-writing` names the events and the hook that sanitize an SVG, and tells
code that prints SVG inline to call `SvgSanitizer::sanitizeContent()` itself.**

No hint named SVG. A session that audited an inline SVG output had to find the
sanitizer by grep.

## Evidence

- `feedback/2026-12-17-165930-no-hint-says-where-the-core-sanitizes-svg-and`
  came from a security audit of an extension that prints FAL SVG files inline.
  The extension strips `<script>` with a regex.
- `SvgEventListener` in the 12.4, 13.4, 14.3 and main checkouts on 2026-12-17
  listens to `BeforeFileAddedEvent`, `BeforeFileReplacedEvent` and
  `AfterFileContentsSetEvent`. 12.4 registers it in `Services.yaml`, the other
  lines by `#[AsEventListener]`.
- `ext_localconf.php` of the core registers `SvgHookHandler` on the
  `moveUploadedFile` hook in all four checkouts. `GeneralUtility` calls that
  hook in `upload_copy_move()` and `upload_to_tempfile()`.
- `SvgSanitizer::sanitizeContent()` is public in all four checkouts.

## Decided

- One statement in `fal-writing` with no version bound. The same events and
  the same hook sanitize on every covered line.
- `fal-writing` takes the match phrases `svg`, `inline svg`, `SvgSanitizer`,
  `sanitizeContent` and `svg upload`.

## Assumed

- That a session which audits an SVG output asks with the word `svg`, and
  reads `fal-writing` beside `security-sinks`.

## Wrong if

- A covered line adds another place that sanitizes an SVG, or drops one of
  these.
- A session audits an inline SVG output and does not reach this statement.
