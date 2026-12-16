---
id: R-SKL-034
title: A report is judged from the side of the person it affects
status: tested
dependsOn: [D-SKL-126, D-SKL-127]
testedBy:
  - SkillTest::aReportIsJudgedFromTheSideOfThePersonItAffects
---

# R-SKL-034 — A report is judged from the side of the person it affects

**A triage and a patch judge a report by what the affected person was offered
and what they got. A technical cause or an earlier closure does not replace that
judgement.**

The judgement can still be that nothing is broken. What the rule asks for is
that a session makes it and writes it down. `core/contribution/commit-messages`
states the test and its limit, and the triage checklist asks for it under "Not a
defect".

## From

The maintainer's instruction of 2026-12-16. The core judges a change from the
technical side, and not from the side of an editor or of the project's
reputation. The core brushed such reports aside in the past. A session considers
them and judges them.
