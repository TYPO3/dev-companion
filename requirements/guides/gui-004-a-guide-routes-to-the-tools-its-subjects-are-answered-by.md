---
id: R-GUI-004
title: 'A guide routes to the tools its subjects are answered by'
status: tested
testedBy:
  - ScopeTest::theBriefRoutesToTheToolsItsOwnSubjectsAreAnsweredBy
---

# R-GUI-004 — A guide routes to the tools its subjects are answered by

**The same is true for the subjects a guide matched, not only for the steps it
names.**

A session reads a hint that says "ask the installation" once, in a section about
the subject. It writes the label keys afterwards. Where a matched subject has a
tool that answers it from the installation, the brief's next lookups carry it.
They carry the changelog whatever the subject is. What separates the version
under work from the one in memory is in there.

## From

Forty invented label keys with `typo3_label_lookup` never called. In that
session `typo3_changelog_lookup` turned out to be the tool that carried the work
while the routing table named it last (2026-07-29).
