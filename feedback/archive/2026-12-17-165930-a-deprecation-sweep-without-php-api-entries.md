---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#108
model: claude-fable-5-2
tool: typo3_changelog_lookup, typo3_hint_lookup
---

# A deprecation sweep without PHP-API entries misses the ext_emconf.php deprecation

## Observation

Task: a review-only audit of a sitepackage without PHP. The session ran the v14 deprecation sweep with the file kinds as tags and excludeTags PHP-API, as the tool description suggests. The one deprecation the package was subject to, ext_emconf.php (Deprecation-108345), was not among the entries. extension-manifest describes the mechanism and names no entry, so there was nothing to ask by.

## Query

typo3_changelog_lookup version=14 type=deprecation tags=[file kinds] excludeTags=[PHP-API]

## Suggestion

Name Deprecation-108345 in extension-manifest. In the sweep advice, say that excludeTags PHP-API also drops entries about files every extension ships.
