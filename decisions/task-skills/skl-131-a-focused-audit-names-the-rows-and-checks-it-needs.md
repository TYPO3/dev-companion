---
id: D-SKL-131
title: A focused audit names the rows and checks it needs
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aFocusedAuditNamesTheRowsAndChecksItNeeds
---

# D-SKL-131 — A focused audit names the rows and checks it needs

**A focused audit counts the code it read for its focus under the focus row, and
runs only the checks for the surfaces it reads.** The early surface list is an
interim message.

Three rules of `typo3-extension-health` assumed a whole review, and a focused
one could not meet them.

## Evidence

- `feedback/2026-12-17-170536-typo3-extension-health-has-rules-for-a-whole`
  (cloud feedback 67, and 86 reports the same) came from two security-only
  reviews. The surface list before the read collided with the rule that the
  answer opens with the fence. Code read for security on other surfaces became
  unassessed rows.
- `feedback/2026-12-17-165930-a-no-change-review-has-no-rule-for-a-declared`
  (cloud feedback 116, and 152 asks the same) skipped five checks. The skill
  said the checks leave the code as it was, and they wrote cache files.

## Decided

- The maintainer chose to keep the four marks. Code read for the focus counts
  for the focus row, and the other surface stays not requested.
- The maintainer chose to let a focused review leave out a check that concerns
  no surface in scope. A run of each check without its cache was the other
  option.
- The sentence that the checks leave the code as it was is gone. A review reads
  `git status` after the checks and reports what they wrote.

## Assumed

- That a check which concerns no surface in scope finds nothing the focus needs.

## Wrong if

- A focused review leaves out a check that would have found a finding on its
  focus.
