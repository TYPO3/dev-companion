---
id: D-GUI-043
title: A review that names no change reads a build word as a subject
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aReviewThatNamesNoChangeReadsABuildWordAsASubject
---

# D-GUI-043 — A review that names no change reads a build word as a subject

**In a review that names no change under review, an intent that builds one
kind of thing matches weakly. "TCA" in such a task is a
subject to look at.**

## Evidence

- A hosted server on 2026-12-10. A security audit of an extension listed
  "ViewHelpers, TypoScript, TCA" as places to look.
- The brief recognized "Adding or changing a field on an existing table" as
  strong. Six of its fourteen checklist items were about adding a field.
- Two TCA hints were named as still due in a brief that changes nothing.
- Earlier runs reported "icons" and "SVG inline" the same way.
- With this change that brief has eight checklist items and owes no hint.

## Decided

- The maintainer asked for it on 2026-12-10.
- A word such as patch, diff or pull request names a change under review. So
  does the intent that checks one out or reviews one. Then the build intent
  stays strong, because the change may build that thing.
- A build intent the caller stated stays strong.
- A triage and a diagnosis keep it strong. A diagnosis of a broken content
  element needs what that intent knows (`D-SKL-039`).

## Wrong if

- An audit of a body of code misses a check that only the build intent's
  checklist named. The session did not call the guide again.
