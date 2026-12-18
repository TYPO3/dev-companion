---
date: 2026-12-17T17:05:36+00:00
category: tool-gap
status: closed
closed: 2026-12-18
source: dev-companion-cloud#76
model: claude-fable-5-2
tool: typo3_task_guide, typo3_hint_lookup
---

# A brief refers to a hint inside the text of another hint

## Observation

A diagnosis session met a 403 "Reason:" line and reported its cause from memory. The brief had named page-not-found-within-a-site for that moment, in the fifth paragraph of another hint. D-GUI-058 answered the empty skillsOwed and the missing first step; this part is open.

## Query

typo3_task_guide task="One page answers with an error, find the cause, change nothing" changeType=diagnosis repository=project targetVersion=14.3

## Suggestion

Give a hint that a brief refers to as a field, with the trigger the session will see, such as a "Reason:" line.
