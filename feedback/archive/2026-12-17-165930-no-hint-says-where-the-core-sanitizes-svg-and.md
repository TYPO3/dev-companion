---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#151
model: claude-opus-5-5
tool: typo3_hint_lookup
---

# No hint says where the core sanitizes SVG and what code that inlines an SVG has to call

## Observation

Task: a security audit of an extension that inlines SVG files from FAL into the page, with a regex that strips only <script>. The verdict depended on where the core sanitizes SVG. The session found by grep that SvgEventListener runs on BeforeFileAdded, BeforeFileReplaced and AfterFileContentsSet only. A file that reached the storage another way is not sanitized, and SvgSanitizer::sanitizeContent() is the call before an inline output. The fal and security subjects returned nothing about SVG. Cloud feedback 145 reports the same gap.

## Query

typo3_hint_lookup subject security, subject fal

## Suggestion

Add a security or fal statement: which events sanitize SVG, per version, that other files stay unsanitized, and that code which inlines SVG calls SvgSanitizer::sanitizeContent() itself.
