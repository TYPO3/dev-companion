---
id: D-SKL-119
title: A checkout keeps an existing review branch and finds its commit by Change-Id
date: 2026-12-10
status: open
coveredBy:
  - SkillTest::aCheckoutKeepsAnExistingReviewBranchAndFindsItsCommitByChangeId
---

# D-SKL-119 — A checkout keeps an existing review branch and finds its commit by Change-Id

**`typo3-core-patch-checkout` adds a suffix where `review/<change number>`
exists. It finds the commit under review by its `Change-Id`. Where the user runs
the suites, it leaves an applied patch in place.**

## Evidence

- On 2026-12-10, both runs of `SKILL-13` found `review/97304` taken by the
  user's own chain. Each picked a suffixed name without the skill. Feedback 190
  and 197.
- The skill compared `HEAD` with the commit under review. On a chain of seven
  links, `HEAD` is the top link. A stale local patch set has the same subject.
- The task said "so I can run the tests against it". Step 7 restored the
  checkout in every case except the handover to patch development.

## Decided

- An existing review branch is never reset. The new one gets a suffix that the
  answer names.
- The skill finds the commit by its `Change-Id` trailer.
- A second exception in step 7 keeps an applied patch for the user's own run. A
  patch a rule stopped is still restored.

## Wrong if

- A user asks the session to replace the review branch.