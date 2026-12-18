---
date: 2026-12-17T16:59:30+00:00
category: idea
status: closed
closed: 2026-12-18
source: dev-companion-cloud#98
model: claude-fable-5-2
tool: typo3_skill_lookup, typo3-extension-health
---

# An audit loads the health skill, its checklist and its report skeleton in three calls

## Observation

Task: a review-only audit of a sitepackage. typo3-extension-health makes references/checklist.md and references/report.md mandatory for an audit. typo3_skill_lookup returns the skill with the base, and each reference needs one more call. Cloud feedback 114, 152 and 157 report the same two extra calls in every audit.

## Query

typo3_skill_lookup id=typo3-extension-health; reference=references/checklist.md; reference=references/report.md

## Suggestion

Let typo3_skill_lookup return the references a skill makes mandatory in the same answer, by a parameter or for changeType=audit.
