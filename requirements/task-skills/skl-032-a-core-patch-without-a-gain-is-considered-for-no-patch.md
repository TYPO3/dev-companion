---
id: R-SKL-032
title: A core patch without a gain is considered for no patch
status: tested
dependsOn: [D-SKL-125]
testedBy:
  - SkillTest::aCorePatchNamesItsGainBeforeItsCode
---

# R-SKL-032 — A core patch without a gain is considered for no patch

**Where a core patch neither improves something noticeably nor moves the
architecture forward, the session recommends not to make it.**

The session decides that before the code, and the user has the last word. A
review asks the same of a patch that exists. It reports a patch without a gain
as a finding, also where the code is correct.

`core/contribution/rules` says what a noticeable improvement is and what moves
the architecture forward. Both skills point at that section and do not repeat
it.

## From

The maintainer's instruction of 2026-12-16. Where a patch improves nothing
noticeably and does not advance the architecture, the session considers not to
make it at all.
