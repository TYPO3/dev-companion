---
id: D-SKL-130
title: A review-only audit reads no work half
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aReviewOnlyAuditReadsNoWorkHalf
---

# D-SKL-130 — A review-only audit reads no work half

**The work on an agreed list is in
`typo3-extension-health/references/working-the-list.md`, with steps of its own.
`SKILL.md` ends with the report and names the file for a request to change.**

A review-only audit received about 150 lines it never used.

## Evidence

- `feedback/2026-12-17-165930-a-review-only-audit-receives-the-whole-work`
  (cloud feedback 105, and 144 asks the same) audited a sitepackage with the
  instruction to change nothing. Steps 5 to 15 arrived with the skill.
- `SKILL.md` had 403 lines on 2026-12-17. The work half was 155 of them.

## Decided

- The maintainer chose the split into a reference over a sentence in the skill
  and over a server that serves the skill in two parts.
- The reference counts its steps from 1. A list that starts at 5 in a file of
  its own reads as a fragment.
- The tests read a skill together with its references, because a step in a
  reference is still a step of the skill.

## Assumed

- That a session asked for changes opens the reference. `SKILL.md` names it at
  the end of the report half and in the overview.

## Wrong if

- A session asked to fix findings works them without the agreed list, because it
  never read the reference.
