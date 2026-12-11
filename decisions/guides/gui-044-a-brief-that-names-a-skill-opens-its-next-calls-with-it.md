---
id: D-GUI-044
title: A brief that names a skill opens its next calls with it
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aBriefThatNamesASkillOpensItsNextCallsWithIt
---

# D-GUI-044 — A brief that names a skill opens its next calls with it

**Where a brief names a skill, `nextTools` opens with `typo3_skill_lookup` for
it. A core task that writes and reviews names the patch workflow first and the
review after it.**

## Evidence

- A session on 2026-12-10 finished and reviewed core patch 98396 against the
  hosted server.
- Its brief named `typo3-core-patch-development` in `skillsOwed`. Its
  `nextTools` began with the issue report, and the session followed that list.
  It never loaded the skill.
- The task said "Finish and review a core bugfix patch". The review intent did
  not know "review a", so the brief recognized no review.
- Once it did, the review skill replaced the patch workflow. The patch skill was
  only a fallback where no intent named a workflow.

## Decided

- The maintainer asked on 2026-12-10 that the server detect this by itself.
- The review intent matches "review a", "and review" and "review it". The patch
  intent matches "finish the patch" and its kin.
- A stated change type that writes keeps the patch workflow in a core brief. An
  order the words gave stands, so a triage still comes before its fix.

## Wrong if

- A session that has the skill installed calls the lookup anyway and reads the
  workflow twice.
