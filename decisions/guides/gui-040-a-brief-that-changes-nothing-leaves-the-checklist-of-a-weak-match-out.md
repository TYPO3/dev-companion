---
id: D-GUI-040
title: A brief that changes nothing leaves the checklist of a weak match out
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aBriefThatChangesNothingLeavesTheChecklistOfAWeakMatchOut
---

# D-GUI-040 — A brief that changes nothing leaves the checklist of a weak match out

**A review, a triage and a diagnosis name a weakly matched intent in one line.
Its checklist items stay out of the brief.**

## Evidence

- A hosted server on 2026-12-10. An audit of a project with a sitepackage got
  about thirty checklist items. About eighteen began with "Only if the task
  creates a sitepackage" or "Only if the task adds or changes a setting".
- Three sessions reported the same: two audits and one test task. Each read the
  guarded items and found that none applied.
- With this change that audit brief went from 44 KB to 36 KB.

## Decided

- The maintainer asked for it on 2026-12-10.
- `D-GUI-054` extends this to every brief that writes, except an operations
  brief and a core-only intent.
- This narrows `D-GUI-027`. A brief that writes something keeps the guarded
  items, because a weak match there can still be part of the work. An operations
  brief keeps them too. It boots an installation, and the setup steps can apply
  to it.
- The line for the intent says to call `typo3_task_guide` again if the work
  turns into it.

## Wrong if

- A review turns into a change and misses a step that a guarded item named. The
  session did not call the guide again.
