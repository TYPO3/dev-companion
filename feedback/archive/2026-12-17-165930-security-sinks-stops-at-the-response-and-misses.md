---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#102
model: claude-fable-5-2
tool: typo3_hint_lookup, typo3-extension-health
---

# security-sinks misses a shipped script that writes a data attribute into innerHTML

## Observation

Task: a security-only review of a theme extension. A ViewHelper encoded an editor value correctly into a data-* attribute. The package's JavaScript read it back through element.dataset, which decodes it, and a bundled plugin assigned it to innerHTML. security-sinks names the place the value leaves PHP as the sink, so a reading of the PHP marks the path safe. The session found the script sink from its own knowledge. Cloud feedback 113 and 134 report the same finding in other runs.

## Query

typo3_hint_lookup ids=[security-sinks]

## Suggestion

Add to security-sinks: a value in a data-* attribute has a second sink in any shipped script that reads it, such as innerHTML or insertAdjacentHTML. Read the package's own scripts for it.
