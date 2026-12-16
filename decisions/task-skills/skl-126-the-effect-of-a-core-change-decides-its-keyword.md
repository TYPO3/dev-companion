---
id: D-SKL-126
title: The effect of a core change decides its keyword
date: 2026-12-16
status: open
coveredBy:
  - SkillTest::aCoreChangeGetsItsKeywordFromWhomItHelps
---

# D-SKL-126 — The effect of a core change decides its keyword

**The keyword follows from what the helped person can do before and after the
change. An endpoint, a class or a component that a fix needs does not make it a
feature.**

## Evidence

- On 2026-12-16, the official commit message appendix defined `[BUGFIX]` as "A
  fix for a bug." and `[FEATURE]` as "A new feature (also small additions)." Its
  text covers neither a UX defect nor a new endpoint inside a fix.
- Core commit `5127f97873` is a `[BUGFIX]` that adds an endpoint and a web
  component. Its trailer reads `Releases: main, 13.4, 12.4`.
- `ba0e88f911` and `a4b67d558a` on `main` are `[BUGFIX]` commits that add AJAX
  routes too.
- The core does not agree with itself on accessibility. Commits since 2024 that
  improve it use `[BUGFIX]` and `[TASK]` side by side.
- The development skill called every change without an inconsistency inside one
  version a feature. That left out a task, and a thing that plainly does not
  work.

## Decided

- `core/contribution/commit-messages` states the rule, and the two skills name
  its section.
- A thing nobody can operate is broken. A thing that worked and is now easier to
  use is a task.
- An API for extension authors stays a feature, because it helps a second group
  of people. The fix marks its means `@internal` or leaves the API to a change
  of its own.
- The inconsistency stays the argument where the defect is not plain.
- The page says that the cases are this server's reading.

## Wrong if

- A reviewer in the core sends a fix back as a feature because it adds an
  endpoint.
- A session calls a wish a bugfix because it names somebody the change helps.
- The official guide settles one of the cases in another way.
