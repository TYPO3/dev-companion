---
id: D-GUI-041
title: A review brief quotes the first statements of a hint
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aReviewBriefQuotesTheFirstStatementsOfAHint
---

# D-GUI-041 — A review brief quotes the first statements of a hint

**A review, a triage and a diagnosis quote three statements of each hint. The
line under them names the rest and the call that returns them.**

## Evidence

- A hosted server on 2026-12-10. An audit of a project with a sitepackage got
  a 37 KB brief, and 25 KB of it were eight hints quoted whole.
- One of the eight was quoted twice, once for each group of paths.
- The session read sixteen hints, and eight of them produced no finding.
- It reported hints about content and DDEV that the package could not use.
- With this change that brief went from 37 KB to 22 KB.
- The hosted client showed its model the structured answer, not the text. A
  second run got the whole hints there, at 43 KB. The structured half now cuts
  them too and counts the rest in `statementsLeft`. That brief went to 29 KB.

## Decided

- The maintainer asked for it on 2026-12-10.
- A brief quotes a hint once, whichever group matched it first.
- A brief that writes something keeps whole hints, and so does a boot. Their
  statements are the rules the change has to meet.
- A hint with one statement more than the cut is quoted whole.

## Wrong if

- A review misses a finding that a cut statement named. The session did not
  call `typo3_hint_lookup` for the hint.
- A call with a core path and an extension path quotes a shared hint under the
  core group only. A reader of the extension half misses the label its scope
  would have given a statement.
