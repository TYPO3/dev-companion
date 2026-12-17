---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#158
model: claude-opus-5-5
tool: typo3_hint_lookup, typo3_task_guide
---

# No hint says how deprecation logging is turned on, or that it is off by default

## Observation

Task: an upgrade-readiness audit of a project. The project emptied the deprecation log writer configuration in additional.php. The session read DefaultConfiguration.php: the core default is a FileWriter with disabled true. installation-upgrade and deprecated-apis both speak of finding deprecations. Neither says how the log is turned on, or that a change the scanner cannot see shows only at runtime. The finding had no rule to cite.

## Query

typo3_hint_lookup ids=[installation-upgrade, deprecated-apis]

## Suggestion

Add to deprecated-apis or installation-upgrade how deprecation logging is turned on, that it is off by default, and that runtime-only deprecations need it.
