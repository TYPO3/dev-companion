---
id: D-GUI-047
title: A hint lookup for core paths names a hint for another repository
date: 2026-12-10
status: open
coveredBy:
  - ScenariosTest::aHintLookupForCorePathsNamesAProjectHintAndDoesNotQuoteIt
---

# D-GUI-047 — A hint lookup for core paths names a hint for another repository

**`typo3_hint_lookup` with core paths and no `task` quotes no project or
extension hint. It names each one first in `availableHints`. It is `D-GUI-046`
for the hint lookup.**

## Evidence

- On 2026-12-10, the interactive run of `SKILL-16` called the lookup with three
  core paths of a CKEditor patch.
- The answer quoted `extension-asset-build` and `project-build-and-scripts`.
  The two made up about a third of 21 KB. The debrief filed it as feedback 204.
- `D-GUI-046` had removed the same hints from the core brief that morning. The
  lookup matched without a scope filter.

## Decided

- A core group quotes only hints for the core or for any repository.
- A hint left out this way leads `availableHints`, so a call by id still
  reaches it. An id call is never filtered.
- A call with a `task` keeps such a hint quoted, with its label.
  `HintsTest::aHintBindingOutsideTheCoreSaysSoOnACorePath` holds that case: a
  query that matched the hint asked for it.
- The replayed call shrank from 21.4 KB to 14.9 KB.

## Wrong if

- A core task needs a project or extension hint quoted to be done right.
