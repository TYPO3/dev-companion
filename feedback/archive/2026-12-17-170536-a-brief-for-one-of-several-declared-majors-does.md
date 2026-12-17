---
date: 2026-12-17T17:05:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#66
model: claude-fable-5-2
tool: typo3_task_guide, typo3_rule_lookup
---

# A brief for one of several declared majors does not name the rule for the one not installed

## Observation

Task: add test coverage to an extension that declares ^14.3 and 15 dev. Its switch to the dev major failed on the host, so the new test ran on 14.3 only. base.md names extension/compatibility/a-declared-major-that-is-not-installed for this case, but only inside the deprecation-sweep section, which the session had skipped. The session did not open it.

## Query

typo3_task_guide targetVersion="^14.3 || 15.0.x-dev" changeType=test repository=extension

## Suggestion

Where targetVersion admits several majors, name that rule document in nextTools: "a declared major is not installed: typo3_rule_lookup documentId=extension/compatibility/a-declared-major-that-is-not-installed".
