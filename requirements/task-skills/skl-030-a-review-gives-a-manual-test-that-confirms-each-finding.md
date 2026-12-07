---
id: R-SKL-030
title: A review gives a manual test that confirms each finding
status: tested
testedBy:
  - SkillTest::everyReviewGivesAManualTestThatConfirmsEachFinding
---

# R-SKL-030 — A review gives a manual test that confirms each finding

**Every review report has a step-by-step manual test. A reader follows it to
confirm each finding and each claim by hand.**

Each step is one numbered line. It says what to do, what to watch for and what
the step confirms. Every finding has a step. A finding that no running
installation shows takes the read or the command that shows it.

A patch review starts the steps without the change, where the issue or the
change's description starts. Then it applies the change and repeats the same
steps. So the reader sees the problem and then sees the patch settle it.

The section is **Manual test**, between **Verification** and **Surfaces**, in
all three skeletons. `D-SKL-100` keeps the three skeletons the same.

## From

The maintainer's instruction of 2026-12-07: a review of a core patch always says
how to test the patch by hand, step by step. Asked where, the maintainer
answered that it goes into every review. It shows what to watch for, and it is
always the path on which the user confirms the statements.
