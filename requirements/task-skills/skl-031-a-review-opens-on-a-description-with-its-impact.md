---
id: R-SKL-031
title: A review opens on a description with its impact
status: tested
testedBy:
  - SkillTest::everyReviewOpensOnADescriptionWithItsImpact
---

# R-SKL-031 — A review opens on a description with its impact

**Every review report opens on a description. It explains the patch again in
plain words, with one concrete example and its impact.**

The description stands directly after the head. It has at most three sentences,
for a reader who knows TYPO3 and never opened the diff. An `Example:` line shows
one concrete case before the change and after it. An `Impact:` line names the
people the change reaches: editors, integrators or extension authors. An audit
describes the package, and its example shows what the most severe finding does.

The section is **Description**, in all three skeletons. `D-SKL-100` keeps the
three skeletons the same.

## From

The maintainer's instructions of 2026-12-07. The report of a review has a
description that explains the patch once more, clearly and in simple words, with
its impact. It also has an example a reader understands of what the patch fixes
or changes.
