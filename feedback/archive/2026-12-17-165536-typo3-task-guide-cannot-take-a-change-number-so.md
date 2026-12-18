---
date: 2026-12-17T16:55:36+00:00
category: idea
status: closed
closed: 2026-12-18
source: dev-companion-cloud#242
model: claude-opus-5-5
tool: typo3_task_guide, typo3_hint_lookup
---

# typo3_task_guide cannot take a change number, so the first brief has no paths and no hints

## Observation

Task: finish core change 98396. The session called typo3_task_guide before it knew the paths. The brief had no hints, and hintsOwed said to call typo3_hint_lookup with the paths. The later typo3_gerrit_lookup named the paths, and the session never called the guide again. Cloud feedback 209 and 229 report the same order, and 174 and 204 ask for the same parameter.

## Query

typo3_task_guide(task="Finish a core bugfix patch (CKEditor 5 ...)", changeType="bugfix", repository="core", targetVersion="15.0", paths=[])

## Suggestion

Let typo3_task_guide take a change number. Read the paths, the branch and the issue from the review server, so the first brief has its hints.
