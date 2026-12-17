---
id: D-SKL-129
title: The sweep reaches a deprecation from the major before
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::theSweepReachesADeprecationFromTheMajorBefore
---

# D-SKL-129 — The sweep reaches a deprecation from the major before

**The base sweeps the major below the lowest declared one too, and keeps each
entry whose `removal` lies above the declared major.**

A sweep of the installed major missed a deprecation from the major before,
which that major still raised.

## Evidence

- `feedback/2026-12-17-165930-a-deprecation-sweep-of-the-installed-major`
  (cloud feedback 130) audited a 14.3 project. Its settings used
  `DB/Connections/<name>/tableoptions`, and the sweep of 14 did not list it.
- `typo3_changelog_lookup` on 2026-12-17 answers the query `tableoptions` with
  the entry of 13.4 and `removal` 15.

## Decided

- The base names one more call, not a change to the tool. A sweep of one
  major stays what its version parameter says.
- The filter is the `removal` field, which the answer already contains. An
  entry without it stays out of the keep list, and the check of the checkout
  still finds the call where the scanner does.

## Assumed

- That one major back is enough. The core removes a deprecation at the latest
  one major after the next.

## Wrong if

- A covered major still raises a deprecation from two majors back.
