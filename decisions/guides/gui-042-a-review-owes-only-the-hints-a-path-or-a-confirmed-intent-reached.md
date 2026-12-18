---
id: D-GUI-042
title: A review owes only the hints a path or a confirmed intent reached
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aReviewOwesOnlyTheHintsAPathOrAConfirmedIntentReached
---

# D-GUI-042 — A review owes only the hints a path or a confirmed intent reached

**A review, a triage and a diagnosis call an omitted hint due only where a path
or a confirmed intent reached it. A hint that words of the task alone matched is
named on a line of its own, and nothing is owed for it.**

## Evidence

- A hosted server on 2026-12-10. An audit of a sitepackage was told that twenty
  ids were still due. Forms, site search and focus contrast were among them, for
  a package that ships six configuration files.
- Fifteen of the twenty came from the checklist of a weak sitepackage intent.
  `D-GUI-040` had already left that checklist out of the brief.
- A security review got a backend CSS hint as due. The word "SCSS" had matched
  it.
- Three sessions reported the wording. One fetched three hints and passed
  seventeen over without a line in its report.
- With this change the audit owes five ids and names one as matched on words.

## Decided

- The maintainer asked for it on 2026-12-10.
- `omittedHints` keeps every entry, and `owed` says which are due.
- A brief that writes something keeps every omitted hint as due. `D-GUI-061`
  limits that to a call without paths.

## Wrong if

- A review misses a finding that a hint matched on words named. The session
  passed it over because nothing said it was due.
