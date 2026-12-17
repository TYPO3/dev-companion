---
date: 2026-12-17T17:05:36+00:00
category: bug
status: closed
closed: 2026-12-17
source: dev-companion-cloud#4
model: claude-opus-5-5
tool: typo3_gerrit_lookup
---

# A rejected patch set answers ci null without saying why

## Observation

Task: finish a core change in a chain. The current patch set had Verified REJECT by core-ci, and the review log named the pipeline. The answer had "ci": null on the change and on every chain link. The description promises the failed jobs where Verified rejects. The schema says null also where git.typo3.org did not answer, but the answer did not say which case it was. An anonymous request to the pipeline API answered 403, so the session had no other way to the failing job.

## Query

typo3_gerrit_lookup change=<a change with Verified-1 by core-ci> messages=people files=stat

## Suggestion

Where Verified rejects and ci stays null, say why in unavailable (the host refused, no pipeline link in the message) and give the pipeline URL from the core-ci message.
