---
id: D-ANS-208
title: An answer for an uncovered major says so
date: 2026-12-17
status: open
coveredBy:
  - VersionCoverageTest
---

# D-ANS-208 — An answer for an uncovered major says so

**Every answer whose target lies outside `knowledge/versions.json` opens with a
notice in `owed`. A changelog miss says where the older majors are.**

Sessions on a TYPO3 10.4 project got statements true on every covered major,
`typo3 setup` among them. Nothing said that 10 is not one of them.

## Evidence

- `feedback/2026-12-17-170536-a-target-below-the-oldest-covered-major-is` (cloud
  feedback 15, and 12, 16, 35 and 38 report the same) passed `targetVersion`
  10.4. The answer named target 10 and no limit.
- `typo3_changelog_lookup` with `TYPO3_MODE` matched nothing on 2026-12-17. The
  deprecation is in the 11.0 changelog, and the tool reads docs.typo3.org for
  the covered majors only.
- The 12.4 and main checkouts keep the changelog of 10.0 and later in
  `typo3/sysext/core/Documentation/Changelog/`.

## Decided

- One notice in `ToolHandler`, beside the code-age and upstream notices. Every
  tool that takes a version then says it, and no schema changes, because `owed`
  is in every answer already.
- The notice applies to a target above the newest covered major too.
- The changelog sentence names the directory of a checkout rather than a URL.
  That directory is on disk wherever a core is.

## Assumed

- That a caller reads `owed`. The text also opens with the notice.

## Wrong if

- A caller on an uncovered major applies a covered-only statement after an
  answer that had the notice.
