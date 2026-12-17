---
id: D-SKL-128
title: A change inside a chain has a section of its own
date: 2026-12-17
status: open
coveredBy:
  - KnowledgeTest::aChangeInsideAChainHasASectionOfItsOwn
---

# D-SKL-128 — A change inside a chain has a section of its own

**The Gerrit workflow page has a section on a change inside a relation chain,
and `typo3-core-patch-development` sends a session there before the amend.**

The page and the skill covered one change on `origin/main`. Two sessions worked
out the chain steps alone.

## Evidence

- `feedback/2026-12-17-170536-nothing-says-how-to-amend-a-lower-change-in-a`
  (cloud feedback 6) amended the bottom of a chain of seven changes after a
  review comment.
- `feedback/2026-12-17-165536-nothing-says-how-to-make-one-change-current`
  (cloud feedback 194) brought one change of a local stack onto `origin/main`.
  The stack contained an older patch set with the same `Change-Id`.
- Both sessions took the same steps. They used `git rebase --onto` and
  `git range-diff`, checked the `Change-Id` of each link and pushed the top link
  once.

## Decided

- One section in `core/contribution/gerrit-workflow`, beside "Update an Existing
  Patch". The skill gets one sentence that names it.
- The fold of a fixup runs with `GIT_SEQUENCE_EDITOR=:`. An agent client cannot
  run an interactive rebase.

## Assumed

- That Gerrit makes a new patch set only for a link whose commit changed. No
  session here pushed a chain to check it.
- That Gerrit shows a parent with a newer patch set as not current.

## Wrong if

- A session reads the section and amends a link of a chain. Its push then
  opens a new change, or leaves a link on the old parent.
