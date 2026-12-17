---
id: D-ANS-210
title: A report with pre-namespace names says why it cites nothing
date: 2026-12-17
status: open
coveredBy:
  - CitedCodeTest::aPreNamespaceNameIsListedApart
---

# D-ANS-210 — A report with pre-namespace names says why it cites nothing

**`typo3_forge_lookup` lists the `tslib_` and `t3lib_` names an issue writes in
`preNamespaceNames`. `preNamespaceNamesOwed` says to search for the option names
instead.**

## Evidence

A triage read issue 15984. Its description names `class.tslib_*.php` files and
`tslib_fe` methods, and `cites` came back empty with no reason. The session
searched for the configuration option names in the subject, and those settled
what was still there. `CitedCode` reads a bare name only where it starts with a
capital letter, so it never sees a `tslib_` name.

## Decided

- `CitedCode::preNamespace()` reads the `tslib_` and `t3lib_` class names, their
  `ux_` XCLASS names and their `class.*.php` file names. It reads the subject,
  the description and every comment, as `cites` does.
- The issue answer has the two fields on every read of an issue.
  `preNamespaceNamesOwed` is empty where the list is.
- The answer does not map an old name to its namespaced class. No source here
  has that map for every old name.

## Assumed

- The old core wrote its class names with the prefixes `tslib_` and `t3lib_`. An
  extension's `tx_` class is out of scope, because no core checkout ships it.

## Wrong if

- A triage of an old report still reads an empty `cites` as "the code is gone".
- A report names an old core class with a prefix this list does not read.
