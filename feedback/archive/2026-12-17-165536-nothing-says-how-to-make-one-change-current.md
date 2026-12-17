---
date: 2026-12-17T16:55:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#194
model: claude-opus-5-5
tool: typo3-core-patch-development, typo3_rule_lookup
---

# Nothing says how to make one change current where it sits inside a local stack

## Observation

Task: make change 98396 current on main. The checkout stood on a stack where the change sat below five child changes. The session worked out the steps itself. It used a worktree on the change's own branch, rebased it and compared with `git range-diff`. It told the user that the children need a rebase after the push. It tried the 14.3 backport with a detached cherry-pick. The local stack held an older patch set with the same Change-Id. The development skill covers the rebase of one commit and nothing about a change inside a stack.

## Query

Checkout on a branch whose history held 98396 and five stacked children; 98396 had to become current on origin/main.

## Suggestion

Add a short section to typo3-core-patch-development for a change inside a local stack: a worktree on the change's branch, the rebase, `git range-diff`, the children that need a rebase, and the backport check.
