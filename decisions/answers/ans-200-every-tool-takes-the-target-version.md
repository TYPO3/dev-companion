---
id: D-ANS-200
title: Every tool takes the target version
date: 2026-12-10
status: open
coveredBy:
  - StdioServerTest::aToolThatAnswersForEveryVersionTakesTheTargetVersion
  - ToolContractTest::everyToolTakesTheTargetVersion
---

# D-ANS-200 — Every tool takes the target version

**Every tool declares `targetVersion`. A tool whose answer does not depend on
the version accepts it and says so in its description.**

## Evidence

- The instructions outside any repository say: "Pass targetVersion on every
  call."
- On 2026-12-10, the contract case `SKILL-13` called `typo3_gerrit_lookup` with
  `targetVersion: "15.0"`. The SDK refused it: "unexpected additional
  properties". The session repeated the call without it and filed the refusal
  as a bug.
- 19 tools declared no `targetVersion`, among them `typo3_forge_lookup` and
  `typo3_commit_message_guide`.

## Decided

- `Registry::definitions()` adds an optional `targetVersion` to every schema that
  has none, with a description that says the tool answers the same for every
  version.
- The schema stays closed against every other argument (`D-ANS-053`).

## Wrong if

- A caller reads the accepted `targetVersion` as a promise that the server
  filtered the answer for it.