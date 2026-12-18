---
id: D-GUI-054
title: A brief that writes names a weak intent in one line
date: 2026-12-18
status: open
coveredBy:
  - HintsTest::aBriefThatWritesNamesAWeakIntentInOneLine
  - ScopeTest::aReviewOwesOnlyTheHintsAPathOrAConfirmedIntentReached
---

# D-GUI-054 — A brief that writes names a weak intent in one line

**A brief that writes names a weak intent in one line and leaves its items out.
An operations brief and a core-only intent keep the items under their guard.**

## Evidence

- `dev-companion-cloud#65`, with cloud feedback 13, 75 and 82. A replay on
  2026-12-18 on the branch tip:
  - A test task for an extension matched `installation-setup` weakly. Seven of
    its eighteen checklist items began "Only if the task is setting an
    installation up".
  - A feature for a backend module quoted `browser-tests` whole. That hint has
    "backend module" in its own `appliesTo`. The matcher reached it on the words
    of the task and not through the weak `backend-ui` intent, so this change
    does not move it.
- A first version left the items out of every brief. Three tests failed on it:
  - `R-SCO-003` and `D-SCO-002`: a weak core-only intent keeps its items with a
    prefix.
  - `D-GUI-040`: an operations brief keeps the setup items.
  - `D-KNW-185`: a feature without a change type had the reuse item only through
    a weak `sitepackage` match.

## Decided

- The maintainer chose the narrow rule on 2026-12-18. This extends `D-GUI-040`
  from a review, a triage and a diagnosis to every brief that writes.
- A weak intent keeps its items in an operations brief and where it has a
  `scope`. The line for it says so. Every other weak intent gets the line that
  says to call `typo3_task_guide` again.
- The hints a weak intent names by id leave with its items, as in a review.
- A brief without a change type that writes gets the reuse item once, behind
  "Where the task adds a feature:". It takes the item only where a weak intent
  has it.

## Wrong if

- A session works on the subject of a weak intent, does not call the guide
  again, and misses an item of that intent.
