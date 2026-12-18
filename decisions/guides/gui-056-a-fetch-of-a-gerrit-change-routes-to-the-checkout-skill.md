---
id: D-GUI-056
title: A fetch of a Gerrit change routes to the checkout skill
date: 2026-12-18
status: open
coveredBy:
  - HintsTest::aTaskThatFetchesAGerritChangeLoadsTheCheckoutSkillFirst
---

# D-GUI-056 — A fetch of a Gerrit change routes to the checkout skill

**"Fetch gerrit change" matches the `patch-checkout` intent, so a brief names
`typo3-core-patch-checkout` first, also with `changeType: test`.**

## Evidence

- `dev-companion-cloud#220`: the task "Fetch Gerrit change 97304 and put it on
  current main to run tests" got `typo3-core-patch-development` alone. Cloud
  feedback 198 and 236 report the same.
- A replay on 2026-12-18 matched `tests` and `submission`, and no checkout
  intent, with and without a change type.
- `Text::containsWord` also takes a plural. "fetch change" matched "Fetch
  changes from the API", and "on current main" matched "Fix the bug on current
  main".

## Decided

- `patch-checkout` takes "fetch gerrit change" and "fetch the gerrit change". It
  does not take "fetch change" or "on current main".
- With the intent confirmed, `TaskIntents::skills()` already names the checkout
  skill before the patch skill. `D-GUI-044` keeps the patch skill for a stated
  change type that writes.
- No change type for a checkout, and no shorter brief for one. The feedback
  offered both as options, and the routing fix makes the session load the
  checkout skill.

## Wrong if

- A task that fetches a change in other words still gets the patch skill alone.
