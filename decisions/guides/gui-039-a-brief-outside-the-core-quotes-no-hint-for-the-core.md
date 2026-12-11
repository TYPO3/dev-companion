---
id: D-GUI-039
title: A brief outside the core quotes no hint for the core
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aBriefOutsideTheCoreQuotesNoHintForTheCore
---

# D-GUI-039 — A brief outside the core quotes no hint for the core

**A brief for a project or an extension quotes no hint whose scope is the
core. It names such a hint in `omittedHints`, one call away.**

## Evidence

- A hosted server on 2026-12-10, a session that set up PHPStan and
  php-cs-fixer for an extension with `repository=extension`. Its brief quoted
  `core-static-analysis` whole, rules for the core's `phpstan.neon`. The
  ranking put that hint last, and two binding hints left two free places.
- The same brief quoted `site-sets` whole. Its `appliesTo` had the bare word
  `set`, which matches every "set up".
- With both changes that brief went from 22 KB to 13 KB.

## Decided

- The maintainer asked for a smaller brief on 2026-12-10.
- `site-sets` keeps "site set" and the set file names, and loses the bare word.
  It gains "settings definitions" and `settings.definitions.yaml`, which the
  bare word had matched for it.
- The checklist items of a weakly matched intent stay under their guard, as
  `D-GUI-027` decided. One session reported them as noise, and that is no
  evidence against the reason in that entry.

## Wrong if

- A task outside the core needs a core hint and the session does not fetch it
  from `omittedHints`.
- A question about a set that does not say "site set" no longer finds the hint.
