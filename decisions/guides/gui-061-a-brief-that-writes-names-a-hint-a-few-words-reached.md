---
id: D-GUI-061
title: A brief that writes names a hint a few words reached
date: 2026-12-18
status: open
coveredBy:
  - ScopeTest::aBriefThatWritesNamesAHintAFewWordsReached
---

# D-GUI-061 — A brief that writes names a hint a few words reached

**A brief that writes and got paths quotes a hint that a path, an intent or most
words of the task reached. It names every other hint in `omittedHints`, and that
hint is not due.**

## Evidence

- `dev-companion-cloud#65`, with cloud feedback 13, 75 and 82. A feature for a
  backend module quoted `browser-tests` whole. A browser test quoted the PHPUnit
  hints, and a feature without tests got nine Playwright statements.
- A replay on 2026-12-18 of that feature with two paths. The brief went from
  17.6 KB to 14.9 KB, and it names `browser-tests`.
- A first version named every hint without a path. It dropped two hints the task
  needs. A bugfix for a page title lost `record-page-title`. A task that reads
  from the database lost `persistence-query-class`, which `D-KNW-191` requires.
- The share of the task's words separates the cases. The needed hints matched
  0.47 to 0.83 of the weight. Most hints nobody needed matched 0.28 to 0.39. One
  exception passed: `extbase-arguments` matched 0.79 of a task about a page
  link.

## Decided

- The maintainer chose the wide rule on 2026-12-18, after the narrow one of
  `D-GUI-054`. The threshold is a result of the replay.
- A call without paths keeps every quote. The words are all it has.
- Where no hint passes, the brief quotes what matched. An empty section would
  say that no convention applies.
- `skills/base.md` fetches the hints with `owed` true. It leaves another one
  out, unless the task has its subject.

## Assumed

- That a threshold from nine tasks is right for others.

## Wrong if

- A session misses a rule of a hint that its brief only named.
- A task in other words puts a needed hint below the threshold.
