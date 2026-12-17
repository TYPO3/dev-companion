---
id: D-KNW-197
title: A new required parameter goes before the optional ones
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::aNewRequiredParameterGoesBeforeTheOptionalOnes
---

# D-KNW-197 — A new required parameter goes before the optional ones

**`public-api-surface` says that a new required parameter goes before the
optional ones, and that PHP reports a deprecation for the other order.**

The hint said how a changed signature reaches a subclass. It said nothing about
the order of the parameters.

## Evidence

- `feedback/2026-12-17-170536-public-api-surface-says-nothing-about-a-new` came
  from a session on a core change in a chain. A reviewer asked for a required
  promoted argument, and another link had made an argument optional.
- `bin/cli hints:probe` on 2026-12-17 with the query of the feedback reached
  `public-api-surface`, and no statement in it named the order.
- PHP 8.5.4 on 2026-12-17 runs a constructor `(int $a = 1, int $b)` and one
  `(?int $a = null, int $b)`. Both report "Optional parameter $a declared before
  required parameter $b is implicitly treated as a required parameter". A call
  without `$a` throws `ArgumentCountError`.

## Decided

- One statement in `public-api-surface` and no hint of its own. The order is a
  part of a signature change, and that hint is where a session asks about one.
- The statement names no PHP version. Every PHP that a covered TYPO3 line
  supports reports the deprecation for a default other than null.
- The statement applies to every audience. An extension that adds an argument
  meets the same rule.

## Assumed

- That a session which adds a parameter reads `public-api-surface`. The match
  phrase `parameter order` and the existing `add a parameter` reach it.

## Wrong if

- A session adds a required parameter after an optional one, after a brief that
  quoted this hint.
