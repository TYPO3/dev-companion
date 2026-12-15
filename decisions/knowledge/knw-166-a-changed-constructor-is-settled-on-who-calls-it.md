---
id: D-KNW-166
title: A changed constructor is settled on who calls it
date: 2026-10-05
status: open
coveredBy:
  - HintsTest::aChangedConstructorOfAContainerServiceNeedsNoEntry
---

# D-KNW-166 — A changed constructor is settled on who calls it

**`public-api-surface` says that PHP compares no constructor signatures, and
that the core files a changed constructor on who calls it. A service only the
container builds needs no entry, while a class code constructs or extends gets a
Breaking one.**

## Evidence

- `feedback/archive/2026-10-05-105018-public-api-surface-says-nothing-about-removed.md`.
  A review of change 96354 met a removed parameter in the constructor of
  `SetupCommand`, which is neither final nor `@internal`. The hint covered
  methods and stopped one step before the case.
- PHP 8.3 on 2026-10-05: a subclass constructor with another signature loads,
  and an abstract constructor is compared. PHP drops an extra argument to
  `parent::__construct()` without a word. The manual says the same of
  `__construct()`.
- Read in `.checkouts/main` on 2026-10-05. `926b9a704b`, a `[TASK]` with no
  changelog file, added a `FailsafePackageManager` to the constructor of
  `SetupCommand`. `Breaking-106405` files the removed constructor of
  `AbstractTypolinkBuilder`, a base classes extend, and `Breaking-105733` the
  regex argument code passed to `FileNameValidator`.

## Decided

- The PHP rule stands for every audience. The practice stands as a core line.
- The hint names no commit and no changelog file. Both examples are 14 and do
  not apply on the branches before it, which `HintsTest` refuses.
- Nothing about release lines. `926b9a704b` is older than the 14.3 branch, so it
  is no backport and says nothing about what a release line takes.

## Wrong if

- A reviewer asks for a changelog entry on a dependency change of a container
  service, and the core files one.

## Since then

**2026-12-15.** A core maintainer reported the same rule
([`feedback/2026-12-15-114109`](../../feedback/archive/2026-12-15-114109-a-changed-constructor-of-a-di-wired-service.md)).
The hint had it, and `## Changed Signatures` of the commit message page still
read as if a constructor were a method. The page now has a section of its own,
and the `breaking-not-assessed` check names the exemption.

Gerrit change 95027 shows both halves. It replaced the mailer in the constructor
of `RecoveryService` and files no Breaking entry. For `EmailFinisher` a reviewer
asked for one. The merged patch adds an optional last argument instead.
