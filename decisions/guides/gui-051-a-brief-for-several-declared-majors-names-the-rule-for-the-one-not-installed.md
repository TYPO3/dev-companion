---
id: D-GUI-051
title: A brief for several declared majors names the rule for the one not installed
date: 2026-12-17
status: open
coveredBy:
  - VersionsTest::aBriefForSeveralDeclaredMajorsNamesTheRuleForTheOneNotInstalled
---

# D-GUI-051 — A brief for several declared majors names the rule for the one not installed

**Where `targetVersion` admits more than one major outside the core, `nextTools`
names the rule document for a declared major that is not installed.**

## Evidence

A session added tests to an extension that declares `^14.3` and `15.0.x-dev`.
The switch to the second major failed on the host, so the test ran on 14.3
alone. `base.md` names the rule document only in the section on the deprecation
sweep, and the session had skipped that section. A replay on 2026-12-17 gave
`targetVersions` 14 and 15 and no pointer to the document.

## Decided

- `nextTools` names
  `extension/compatibility/a-declared-major-that-is-not-installed` where
  `targetVersions` has more than one entry and the paths are outside the core.
  The document links the one on a run against the other major.
- A `typo3_rule_lookup` with its own `documentId` counts as a call of its own in
  `nextTools`. The rule of one entry per tool exists to drop a generic fallback.
  Without this exception, it drops this call behind the rule call of an intent.

## Assumed

- A session reads `nextTools` after the first edit, where `base.md` is long
  past.

## Wrong if

- A session on several declared majors still claims a major it never ran on.
- `nextTools` grows so long with rule documents that a session stops at the top.
