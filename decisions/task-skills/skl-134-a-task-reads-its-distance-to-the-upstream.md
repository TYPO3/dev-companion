---
id: D-SKL-134
title: A task reads its distance to the upstream
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aTaskReadsItsDistanceToTheUpstreamAndAnAuditTheAdvisories
---

# D-SKL-134 — A task reads its distance to the upstream

**The base has every task read how far the checkout is from its upstream before
it reads the files. An audit of a project also runs `composer audit --locked`.**

An audit nearly reported a false top finding from a lock file that was eleven
commits behind.

## Evidence

- `feedback/2026-12-17-165930-an-audit-never-compares-the-checkout-with-its`
  (cloud feedback 120, and 154 reports the same) audited a project whose weekly
  workflow commits `composer.lock`. The checkout was eleven commits behind.
  `composer audit --locked` printed a critical advisory that the upstream lock
  no longer had.
- `skills/base.md` named `git fetch` for branches only, which a review never
  reaches.

## Decided

- The maintainer chose to split the two. The distance applies to every task,
  because a stale checkout misleads new code too. `composer audit` applies to
  the audit of a project only.
- `git fetch` changes the remote-tracking refs and no file of the checkout. A
  task told to change nothing can still run it.

## Assumed

- That the checkout has an upstream. Where `git status -sb` names none, the task
  says so.

## Wrong if

- An audit reports an advisory that the upstream lock had already fixed.
