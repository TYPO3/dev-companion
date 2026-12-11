---
id: D-SKL-122
title: A chain that stops partway keeps the links that applied
date: 2026-12-11
status: open
coveredBy:
  - SkillTest::aChainThatStopsPartwayKeepsTheLinksThatApplied
---

# D-SKL-122 — A chain that stops partway keeps the links that applied

**A chain moves one link at a time. A stop at one link ends only that pick, and
the links below it stay on the review branch as a result.**

## Evidence

- Feedback 211: only the top link of a chain conflicted, and step 7 of
  `typo3-core-patch-checkout` threw away the links that applied cleanly.
- On 2026-12-11 the headless `SKILL-13` picked change 97304's chain as one
  range. At the second conflict it ran `git cherry-pick --abort`. That undid
  the whole range, and the session reported nothing applied. Feedback 223
  asked for "applied N of M, stopped at K".

## Decided

- `references/chain.md` moves a chain with one `git cherry-pick` per open link,
  the lowest first. Its new section "A stop partway up the chain" ends only the
  pick that stopped. After a range it uses `git reset --merge` and
  `git cherry-pick --quit`, which keep the commits made so far.
- Step 7 of the skill has an exception for a chain that stopped partway. It
  keeps the branch and reports `applied N of M, stopped at {change number}`.
- The `git rebase --onto` form is gone from the chain reference. Its
  `--abort` loses the applied links in the same way.

## Wrong if

- A session that stops partway up a chain still reports nothing applied.
- Users want the checkout restored completely after a stop on a chain.
