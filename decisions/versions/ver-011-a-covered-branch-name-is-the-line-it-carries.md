---
id: D-VER-011
title: A covered branch name is the line it carries
date: 2026-12-11
status: open
coveredBy:
  - VersionsTest::aCoveredBranchNameIsTheLineItCarries
---

# D-VER-011 — A covered branch name is the line it carries

**`targetVersion: "main"` and `"dev-main"` mean the major `versions.json` gives
the branch `main`. A `dev-main` alternative in a constraint admits that line.**

## Evidence

- On 2026-12-10, the interactive run of `SKILL-16` passed `targetVersion: "main"`
  to `typo3_task_guide`. The brief answered `targetVersion: null`.
- With no target, no statement was filtered. The checks listed `build`, from 13
  on, beside `buildJavascript`, which ends with 12. Feedback 215 filed it as a
  wrong answer.
- `Versions::major()` read only digits. `main` is the branch a core session
  works on and the word it uses for it.

## Decided

- A branch name is looked up in `versions.json`, case-insensitively and without
  a `dev-` prefix. The file is the one place that says which major `main` is.
- A name the file does not cover stays nothing, as before.
- `declared('dev-main')` was pinned as unreadable by `R-DIS-016`'s test. It is
  readable now and answers the line `main` carries.
- `admits()` is unchanged. It also reads constraints on other packages, where
  `dev-main` names no TYPO3 major.

## Wrong if

- `main` carries a major the file does not yet list. Then `versions.json` is
  stale, and the upkeep check that verifies it says so.
