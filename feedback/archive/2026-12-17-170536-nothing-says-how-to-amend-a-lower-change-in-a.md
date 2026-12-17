---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#6
model: claude-opus-5-5
tool: typo3-core-patch-development
---

# Nothing says how to amend a lower change in a Gerrit relation chain

## Observation

Task: a reviewer comment on the bottom change of a seven-change chain. The patch skill covers one change, and its rebase section is about origin/main. The session worked out alone: amend the bottom commit, rebase the rest with `git rebase --onto <amended> <old-bottom>`, resolve the conflict the change creates in an upper link, test each link at its own commit, check the Change-Id of each link, push the tip once.

## Query

typo3_skill_lookup id=typo3-core-patch-development; typo3_rule_lookup documentId=core/contribution/gerrit-workflow

## Suggestion

Add a section on amending a change inside a relation chain: rebase --onto, tests per link, fixup and autosquash for a fix that belongs to one link, the Change-Id check per link, one push of the tip, and what a push of the bottom alone does to the chain.
