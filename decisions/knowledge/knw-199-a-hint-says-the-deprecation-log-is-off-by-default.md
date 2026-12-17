---
id: D-KNW-199
title: A hint says the deprecation log is off by default
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::aHintSaysTheDeprecationLogIsOffByDefault
---

# D-KNW-199 — A hint says the deprecation log is off by default

**`deprecated-apis` says that the deprecation log is off by default, names the
setting that turns it on, and says what only that log finds.**

The hint said how to find a deprecation in the code and nothing about the log.

## Evidence

- `feedback/2026-12-17-165930-no-hint-says-how-deprecation-logging-is-turned`
  came from an upgrade-readiness audit. The project had emptied the writer
  configuration, and no rule said what that cost.
- `DefaultConfiguration.php` in the 12.4, 13.4, 14.3 and main checkouts on
  2026-12-17 declares the `deprecations` FileWriter at `NOTICE` with
  `disabled => true` and the infix `deprecations`.
- `DebugPreset` of the install extension sets that `disabled` to false on all
  four lines, and `LivePreset` sets it to true.

## Decided

- One statement in `deprecated-apis` with no version bound. The default and the
  preset are the same on every covered line.
- The statement says the log finds only what a request runs. The extension
  scanner reads the code, and the log reads one execution.

## Assumed

- That a session which audits deprecations reads `deprecated-apis`.

## Wrong if

- A covered line turns the log on by default, or the Debug preset no longer
  turns it on.
