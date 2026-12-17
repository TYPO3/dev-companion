---
date: 2026-12-17T17:05:36+00:00
category: tool-gap
status: closed
closed: 2026-12-17
source: dev-companion-cloud#1
model: claude-opus-5-5
tool: typo3_gerrit_lookup
---

# A Gerrit owner filter answers an unknown name and an empty backlog the same

## Observation

Task: what a core contributor is working on. backlog=stale with owner set to the full name, then to the surname, both answered no open change, with the caveat that an unknown name looks the same as a person with nothing open. A third call with reviewedBy and the surname returned three changes and so proved the name resolves. The answer was right, at the cost of a call and a guess.

## Query

typo3_gerrit_lookup backlog=stale owner=<a contributor's name>

## Suggestion

Resolve the name against Gerrit's accounts endpoint and say which case applies: the account and no open change, or no account for the name.
