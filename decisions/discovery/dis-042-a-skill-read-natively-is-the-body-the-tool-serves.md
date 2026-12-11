---
id: D-DIS-042
title: A skill read natively is the body the tool serves
date: 2026-12-11
status: open
coveredBy:
  - SkillLookupTest::aSkillReadNativelyIsTheBodyTheToolServes
---

# D-DIS-042 — A skill read natively is the body the tool serves

**A `resources/read` of a skill and its references returns what
`typo3_skill_lookup` returns. On a server without the describe tools, the note
that the order continues at `typo3_task_guide` stands under the front matter.**

## Evidence

- On 2026-12-11, both interactive runs loaded their skills natively. The
  resource handlers served the raw files. Only the tool added the note and
  marked each left-out tool with the file that replaces it (`D-DIS-039`).
- `SKILL-16` read `typo3_project_describe` as required, missing, and outside
  the stop rule. Feedback 241.
- `SKILL-13` called `typo3_task_guide` ninth, after `base.md` had opened with
  two tools it did not have.

## Decided

- `Skills::served()` and `Skills::servedReference()` give the bytes both routes
  serve. The `skills/list` manifest hashes the same bytes, because a host checks
  each file against its digest.
- The note goes under the front matter, which a host parses first.
- The documentation of the skills keeps the raw files.

## Wrong if

- A session that loads natively still calls `typo3_task_guide` late or stops at
  a missing describe tool.
- A host rejects a skill file for its digest.
