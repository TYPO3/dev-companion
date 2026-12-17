---
id: D-SKL-133
title: An audit on a core that did not boot says so
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::anAuditOnACoreThatDidNotBootSaysSo
---

# D-SKL-133 — An audit on a core that did not boot says so

**`Ran on` takes `{TYPO3 version}, not booted` for a core the audit used without
a boot.** `Owner` takes `unassigned` for a fix that no skill covers.

The report had no value for the first case and did not say the second where a
session fills the field.

## Evidence

- `feedback/2026-12-17-165930-the-audit-report-has-no-ran-on-value-for-a` (cloud
  feedback 137, and 106, 114 and 147 report the same) audited an extension with
  a core below `.build/vendor` and a stopped site. The session wrote
  `no installation`, although its tests ran on that core.
- The work half of the skill already sends an item that no skill covers back as
  `unassigned`.

## Decided

- The maintainer chose a third value over the version alone. The version alone
  hides that the runtime lookups did not answer.
- `Owner` gets no new value. The report says where `unassigned` applies.

## Assumed

- That a session can tell a booted installation from a core on disk. The runtime
  lookups answer only for the first.

## Wrong if

- A report with `not booted` cites an answer only a booted installation gives.
