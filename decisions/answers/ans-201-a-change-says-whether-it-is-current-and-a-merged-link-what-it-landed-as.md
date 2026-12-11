---
id: D-ANS-201
title: A change says whether it is current and a merged link what it landed as
date: 2026-12-11
status: open
coveredBy:
  - GerritTest::aChangeSaysWhetherItIsOnTheTipAndAMergedLinkWhatItLandedAs
---

# D-ANS-201 — A change says whether it is current and a merged link what it landed as

**An open change read by name has `parent` and `branchTip`. Every chain link has
its `commit` and `parent`, and a merged link its `mergedAs`.**

## Evidence

- Between 2026-12-10 and 2026-12-11, five debriefs of `SKILL-13` and `SKILL-16`
  asked for the same facts: feedback 189, 206, 208, 212 and 217.
- Each session found with git that 97304 sat about 70 commits behind main. One
  found it only from a rebase conflict.
- Each found with `git log -S` or a grep that 98395 merged as `b2f5da18baf`,
  patch set 4, while the chain contained patch set 3.
- The review server answers both. `/related` gives each link's commit and parent.
  A query with `o=CURRENT_REVISION` gives a merged change's commit on the branch,
  since the core submits by cherry-pick. `/projects/…/branches/main` gives the tip.

## Decided

- The tip and the parent, not a count. No endpoint of the review server counts
  commits between two revisions. The answer names the `git rev-list --count` that
  does.
- The server reads the tip only for an open change read by name. It costs one
  call, and a closed change has no rebase ahead of it.
- The query that reads the links asks for the current revision as well. It was
  one query before and stays one.
- `chain.md` in `typo3-core-patch-checkout` reads `mergedAs` against `commit`,
  where it compared `chainedAt` with `patchSet`.

## Wrong if

- The core switches its submit type away from cherry-pick. Then a merged change's
  current revision is not the commit on the branch.
