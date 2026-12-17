---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#15
model: claude-fable-5-2
tool: typo3_changelog_lookup, typo3_hint_lookup, typo3_task_guide
---

# A target below the oldest covered major is answered as if it were covered

## Observation

Sessions on a TYPO3 10.4 project passed targetVersion 10.4. typo3_hint_lookup answered sitepackage-initial-content with statements true on every covered major, among them `typo3 extension:setup` and `typo3 setup`, which 10.4 does not have. A replay shows targetVersion "10" and no note that 10 is below knowledge/versions.json. typo3_changelog_lookup with TYPO3_MODE matched nothing, because the deprecation is in the 11.0 changelog, and the miss pointed at typo3_documentation_lookup rather than at the range. Cloud feedback 16 and 35 report the same, and 12 and 38 report site-set hints at a target of 10.

## Query

typo3_hint_lookup id=sitepackage-initial-content targetVersion=10.4; typo3_changelog_lookup query=TYPO3_MODE

## Suggestion

Where targetVersion is below the oldest covered major, say so in every answer, and say that a statement true on every covered line may not be true there. On a changelog miss, say when the term may predate the oldest covered version.
