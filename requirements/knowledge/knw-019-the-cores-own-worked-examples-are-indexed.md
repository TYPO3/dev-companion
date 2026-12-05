---
id: R-KNW-019
title: "The core's own worked examples are indexed"
status: tested
testedBy:
  - CatalogTest::aWorkedExampleIsNamedBesideTheHintItIsAnExampleOf
  - CatalogTest::everyIndexedExampleSaysWhatItIsAnExampleOfAndWhereItIs
  - CatalogTest::theCoresOwnWorkedExamplesAreIndexed
---

# R-KNW-019 — The core's own worked examples are indexed

**Where the core keeps its own worked examples has an answer as a list, not only
per subject.**

[R-KNW-006](knw-006-where-the-core-ships-the-example-the-answer-names-it.md)
says an answer names the example instead of describes one. That fixes the
subject its author wrote it for, and the next one repeats it. The index is
reachable on its own, carries the versions each example exists on, and stands
beside the hint it is an example of.

## From

Three answers in one session that were a directory in the core: the theme
extension, the browser suite, the Extbase fixture extension. The session reached
each by accident or because somebody told it (2026-07-29).

## Tested by

- `CatalogTest::everyIndexedExampleSaysWhatItIsAnExampleOfAndWhereItIs`, and
- `bin/cli catalog:paths` for the paths
