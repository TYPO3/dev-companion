---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#150
model: claude-opus-5-5
tool: typo3_hint_lookup
---

# security-sinks does not say where Fluid's default escaping is not enough

## Observation

Task: a security audit of a theme extension. security-sinks explains f:format.raw and escapeChildren. It says nothing about a context where the default escaping is on and still fails: a variable in a tag name, an unquoted attribute, CSS in a style block. The session rendered `<h{layout}>` with the installed Fluid and got an event handler attribute. Also, escapeOutput=false with escapeChildren left null keeps children escaped, and the hint does not say so.

## Query

typo3_hint_lookup ids=[security-sinks]

## Suggestion

Add two statements to security-sinks: escaping depends on the context, and a tag name, an unquoted attribute or a style block is not safe with the default; escapeOutput=false alone keeps children escaped.
