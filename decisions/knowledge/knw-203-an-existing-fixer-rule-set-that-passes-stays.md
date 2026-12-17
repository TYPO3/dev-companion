---
id: D-KNW-203
title: An existing fixer rule set that passes stays
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::anExistingFixerRuleSetThatPassesStays
---

# D-KNW-203 — An existing fixer rule set that passes stays

**A php-cs-fixer rule set of the repository's own that passes stays. The brief
reports the difference to typo3/coding-standards as a finding, and a switch is a
commit of its own on request.**

The brief gave two items that pointed in opposite directions for a checkout with
its own rule set.

## Evidence

- `feedback/2026-12-17-170536-no-statement-says-what-to-do-with-an-existing`
  (cloud feedback 60) set up the checks for an extension "without replacing the
  quality commands we already have". The checkout had a `.php-cs-fixer.dist.php`
  with its own rules, and it passed.
- The checklist of the code-style intent said both "Take the rule set from
  typo3/coding-standards" and "a second rule set beside an existing one is a
  second answer to maintain".

## Decided

- The reference set applies where the repository has none. A set of its own that
  passes is the user's decision, and a switch reformats files.
- The finding has the size of the dry-run diff, so the user decides with the
  cost in front of them.

## Assumed

- That a rule set which passes is one somebody chose.

## Wrong if

- A user asks for the reference set and the brief still keeps the old one.
