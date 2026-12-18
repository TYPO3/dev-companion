---
date: 2026-12-17T17:05:36+00:00
category: idea
status: closed
closed: 2026-12-18
source: dev-companion-cloud#13
source: dev-companion-cloud#65
source: dev-companion-cloud#75
source: dev-companion-cloud#82
model: claude-fable-5-2
tool: typo3_task_guide
---

# A brief for a code change quotes a hint the task words alone matched

## Observation

A backend-module feature brief quotes the browser-tests hint whole. The hint has "backend module" in its own `appliesTo`, so the matcher reaches it on the words of the task. Cloud feedback 13, 75 and 82 report the same from the other side: a browser-test task got the PHPUnit harness hints quoted whole, a feature task with no tests got nine Playwright statements. D-GUI-054 took the checklist of a weak intent out of a brief that writes; this half is open.

## Query

typo3_task_guide changeType=feature for a backend module, repository=extension, targetVersion=14.3

## Suggestion

Quote whole only the hints a path or a strong intent reached. Name a hint the task words alone reached by id, or cut it as D-GUI-041 does in a review.
