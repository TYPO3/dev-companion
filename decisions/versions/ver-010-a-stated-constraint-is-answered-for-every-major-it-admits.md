---
id: D-VER-010
title: A stated constraint is answered for every major it admits
date: 2026-12-10
status: open
coveredBy:
  - VersionsTest::aStatedConstraintIsAnsweredForEveryMajorItAdmits
---

# D-VER-010 — A stated constraint is answered for every major it admits

**`targetVersion` takes the `typo3/cms-core` constraint as written. The answer
is then true on every covered major it admits.**

## Evidence

- A hosted server on 2026-12-10. It reads no checkout, so it cannot read the
  declaration that `R-DIS-016` answers from.
- Its instructions asked for `targetVersion` on every call. `skills/base.md`
  asked to leave it out. Three sessions reported the contradiction.
- A package declared `^14.3 || 15.*.*@dev`. Its session passed 14.3 and got a
  brief for v14 alone, with no word about v15.
- That session then made no changelog call for v15.

## Decided

- The maintainer asked for it on 2026-12-10.
- A version still names one major, as `R-DIS-016` says. A value with an
  operator, a wildcard or an alternative is a constraint.
- One stated major on a server that read no checkout gets a line. It says that
  the server cannot see another declared major, and how to pass it.
- The hosted instructions ask for the constraint, and the base says to pass it
  where no checkout is read.

## Wrong if

- A session passes the constraint and gets an answer too wide to use.
- A constraint the reader cannot parse narrows to nothing. Then it falls back
  to the installed version, as before.
