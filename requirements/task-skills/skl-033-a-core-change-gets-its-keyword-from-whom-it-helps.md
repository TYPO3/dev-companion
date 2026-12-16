---
id: R-SKL-033
title: A core change gets its keyword from whom it helps
status: tested
dependsOn: [D-SKL-126]
testedBy:
  - SkillTest::aCoreChangeGetsItsKeywordFromWhomItHelps
---

# R-SKL-033 — A core change gets its keyword from whom it helps

**A session decides between bugfix, feature and task by what the change does for
the person it helps, not by what the code adds.**

Something the version offers that did not work is a bugfix, also where the
repair needs a new endpoint. `core/contribution/commit-messages` states the
three cases under "Which Keyword a Change Has". The development skill and the
review checklist name that section.

## From

The maintainer's questions of 2026-12-16. Is a better user interface a feature
where nobody could operate the old one? Is a repair of something broken a
feature? Does a new endpoint for a clean architecture turn a UX fix into one?
