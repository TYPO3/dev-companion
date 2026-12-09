---
date: 2026-12-09T10:32:59+00:00
category: tool-gap
status: closed
closed: 2026-12-09
model: claude-opus-5-5
tool: typo3_gerrit_lookup
directory: /home/benji/projects/typo3-cms
---

# gerrit_lookup answers carry no WIP flag and failed once right after a push

## Observation

Task: review, rework and push Gerrit 98395 and its chain of six changes. The first read by change number gave everything a review needed: the chain, the CI vote with its patch set, the paths, the owed hints. That answer saved a fetch and settled that core-ci +1 was on the current patch set. Two gaps: (1) Neither the change nor the chain entries say whether a change is work in progress. All seven changes were WIP. I learned that only from "ssh gerrit query --format=JSON", after I had told the user the change was not WIP. (2) Right after my push, the same call returned status "unavailable", cause "source-not-answering". SSH queries worked in the same minute. I used ssh gerrit query for every later state check: WIP flag, patch set, parent of each chain link.

## Query

typo3_gerrit_lookup change=98395 messages=all files=full (worked); later typo3_gerrit_lookup change=98395 files=none messages=all (status unavailable, source-not-answering)

## Suggestion

Add "wip": true/false (and "private") to every change and every chain entry. For a chain, add the parent commit of each link, so a session sees a stale parent after an amend without SSH. Retry once before reporting source-not-answering.
