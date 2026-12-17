---
id: D-GUI-052
title: A brief says to check that the subject of the request exists
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aBriefSaysToCheckThatTheSubjectOfTheRequestExists
---

# D-GUI-052 — A brief says to check that the subject of the request exists

**The first entry of `checkoutDiscovery` says to search the checkout for the
subject the task names, and to ask where it is not there. `base.md` allows that
one search early.**

## Evidence

Three sessions met a request about something the checkout does not have. A test
task named "the repository's persistence behavior" in a package with no Extbase
repository. Two feature tasks asked for a module that reviews imported records,
in a package with no importer and no table. The brief matched the words and said
nothing on the premise. The sessions that asked did so by an indirect route.
`base.md` says to read the checkout only after the calls.

## Decided

- The entry is in `knowledge/server-scope.json`, first in the list, for every
  brief. A review checks a subject as well, so no flag limits the entry to a
  change.
- The entry names the two meanings of "repository".
- `base.md` allows one search for the name before the order is over. A search
  for one name is not a read of the code, so the reason for the order still
  applies.

## Assumed

- A session reads the first entry of `checkoutDiscovery` before it plans the
  work.

## Wrong if

- A session still builds what a request assumed, in a checkout that does not
  have the subject.
- Sessions read the early search as leave to read the code before the calls.
