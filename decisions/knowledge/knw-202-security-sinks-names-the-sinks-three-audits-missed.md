---
id: D-KNW-202
title: security-sinks names the sinks three audits missed
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::securitySinksNamesTheSinkAnAuditMissed
---

# D-KNW-202 — security-sinks names the sinks three audits missed

**`security-sinks` names the Fluid contexts htmlspecialchars does not protect,
the TypoScript sinks, and a script that reads a data attribute back into
markup.**

The hint spoke of QueryBuilder and Fluid's raw output only. Three audits of
theme extensions found their findings in places it did not name.

## Evidence

- `feedback/2026-12-17-165930-security-sinks-does-not-say-where-fluid-s` (cloud
  feedback 150) rendered `<h{layout}>` with the installed Fluid and got an event
  handler attribute.
- `AbstractViewHelper::isChildrenEscapingEnabled()` in the Fluid 2, 4 and 5
  checkouts on 2026-12-17 returns `!isOutputEscapingEnabled()` where
  `escapeChildren` is null.
- `feedback/2026-12-17-165930-security-sinks-names-no-typoscript-sink-select`
  (cloud feedback 125) found SQL and markup injection through TypoScript.
  `ContentObjectRenderer::getQuery()` in the 12.4 and main checkouts runs
  `where`, `join`, `leftjoin` and `rightjoin` through stdWrap and puts the
  result into the statement. `getQueryMarkers()` casts or quotes a marker.
  `DatabaseQueryProcessor` calls `getRecords()`, which uses `getQuery()`.
- `feedback/2026-12-17-165930-security-sinks-stops-at-the-response-and-misses`
  (cloud feedback 102, with 113 and 134) found a `dataset` value that a bundled
  plugin assigned to `innerHTML`.

## Decided

- Five statements in `security-sinks` and no hint of their own. An audit reads
  this hint, and each statement is one more sink.
- The hint takes the domain `typoscript`. A query that the domain inference
  placed in TypoScript reached no statement before.
- The script statement says to read the package's own scripts. The browser
  behaviour of `dataset` is the same on every TYPO3 line.

## Assumed

- That the first statement of the hint still frames the rest. The sink is where
  a value leaves PHP, and a script is a second sink after that.

## Wrong if

- An audit reads `security-sinks` and misses one of these sinks again.
