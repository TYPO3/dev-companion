---
id: D-SKL-124
title: A core patch task calls the guide and loads the review skill
date: 2026-12-11
status: open
coveredBy:
  - SkillTest::aCorePatchTaskCallsTheGuideAndLoadsTheReviewSkill
---

# D-SKL-124 — A core patch task calls the guide and loads the review skill

**The checkout skill makes `typo3_task_guide` a required step that no "Not
reached" line covers. The development skill loads the review skill for the
review a task asks for.**

## Evidence

- On 2026-12-11, after `D-DIS-042`, the interactive `SKILL-13` loaded its skill
  natively with the note. It never called `typo3_task_guide` and listed it as
  "Not reached" because no test ran. Feedback 245.
- The same round's `SKILL-16` was asked to "review it thoroughly". It reviewed
  from its own reading and never loaded `typo3-core-patch-review`. Feedback 251.
- Feedback 246 asked which commit a chain link moves at, where `commit` and
  `currentCommit` differ.

## Decided

- Step 1.4 of the checkout skill says the call is required, also where the
  work ends before a test. The closing line says it is never "Not reached".
- `chain.md` moves each open link at its `currentCommit`, and the report names
  each link moved at a newer patch set than the chain holds.
- The development skill loads `typo3-core-patch-review` for the review, also
  where the task asks for one in its own words.

## Wrong if

- A core patch session still ends without `typo3_task_guide`.
- A session asked for a review still reviews without the review skill.
