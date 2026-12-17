---
id: D-KNW-201
title: A hint names a static select value as editor input
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::aHintNamesAStaticSelectValueAsEditorInput
---

# D-KNW-201 — A hint names a static select value as editor input

**`security-sinks` says that DataHandler stores a static select value without a
check against the TCA items, so a template that prints it prints editor input.**

A security audit depended on this fact, and the session had to read DataHandler
to establish it.

## Evidence

- `feedback/2026-12-17-165930-no-hint-says-that-datahandler-stores-any-value`
  came from an audit of a theme extension. A template printed a select value
  into a tag name. Cloud feedback 153 asks for the same kind of fact.
- `DataHandler::checkValueForGroupFolderSelect()` in the 12.4, 13.4, 14.3 and
  main checkouts on 2026-12-17 reads no `items`. It applies `exclusiveKeys`, the
  filters and `authMode`. Only `castReferenceValue()` reads the items, and only
  for an empty value.

## Decided

- One statement in `security-sinks` with no version bound, because the behaviour
  is the same on every covered line.
- The statement names the method, so a reader can check it in the installed
  core.

## Assumed

- That an audit of a template output reads `security-sinks`.
- That SQLite stores text in an integer column, as its type affinity says. No
  session here ran it.

## Wrong if

- A covered line adds a check of a select value against its items.
