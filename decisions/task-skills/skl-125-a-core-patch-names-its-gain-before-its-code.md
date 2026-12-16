---
id: D-SKL-125
title: A core patch names its gain before its code
date: 2026-12-16
status: open
coveredBy:
  - SkillTest::aCorePatchNamesItsGainBeforeItsCode
---

# D-SKL-125 — A core patch names its gain before its code

**The development skill asks for the gain of a patch before the code, and the
review skill has a surface for it. A patch without one gets a recommendation
against it, not a ban.**

## Evidence

- The maintainer stated the rule on 2026-12-16. No feedback and no recorded run
  is behind it.
- On that day, no step of either skill asked whether a patch is worth its
  review. The development skill stopped for a vulnerability and for a change
  already on the review server. The review checklist had no surface that a
  correct patch without a gain could fail.

## Decided

- `core/contribution/rules` states the rule and what counts as a gain. The
  skills name the section, so the rule has one place.
- The gate sits after the blast radius, because that count is part of the cost
  of the patch.
- The session recommends and the user decides. The maintainer asked to consider
  no patch, and a gain can be one the session does not know.
- A test for an uncovered behavior and a preparation for a named change count as
  a gain. Without them, the rule would stop patches the core asks for.
- The review ranks the finding as **Sent back in review**. The code is correct,
  so it does not block as a defect does.
- The rule covers core patches only. A package's maintainer decides what a
  change to that package is worth.

## Wrong if

- A session writes a patch without a gain and does not say so first.
- A session advises against a patch that fixes a defect somebody reported.
- Every review reports the surface as a finding, so authors stop reading it.
