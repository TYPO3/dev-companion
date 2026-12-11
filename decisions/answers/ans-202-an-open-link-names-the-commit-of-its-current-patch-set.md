---
id: D-ANS-202
title: An open link names the commit of its current patch set
date: 2026-12-11
status: open
coveredBy:
  - GerritTest::anOpenLinkTheChainHoldsAnOlderPatchSetOfNamesItsCurrentCommit
---

# D-ANS-202 — An open link names the commit of its current patch set

**Every open chain link has `currentCommit`, the commit of the patch set it
stands at now. The text says which patch set `commit` is.**

## Evidence

- On 2026-12-11, the interactive `SKILL-13` read link 98396 with `patchSet` 4
  and the `commit` of patch set 3, which the chain contains. It fetched both
  refs and compared parents to find out. Feedback 235 filed it as a wrong
  answer.
- The data was right: `chainedAt` said 3. But nothing in the answer named the
  commit of patch set 4.

## Decided

- The read of the links already returns each change's current revision.
  `currentCommit` takes it for a link that did not merge. A merged link has
  `mergedAs` instead.
- The text line says `commit {hash} is patch set {n}` where the chain contains
  an older one, and `patch set {m} is {hash}` beside it.

## Wrong if

- A session still fetches two patch sets of one link to tell them apart.
