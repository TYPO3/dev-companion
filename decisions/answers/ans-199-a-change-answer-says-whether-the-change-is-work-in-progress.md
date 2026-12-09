---
id: D-ANS-199
title: A change answer says whether the change is work in progress
date: 2026-12-09
status: open
coveredBy:
  - GerritTest::aChangeAndEachChainLinkSayWhetherTheyAreWorkInProgress
---

# D-ANS-199 — A change answer says whether the change is work in progress

**`typo3_gerrit_lookup` answers `wip` on every change and on every link of its
chain.** A session told the user that a change was ready for review. That change
and the six links of its chain were all work in progress.

## Evidence

- `feedback/2026-12-09-103259-gerrit-lookup-answers-carry-no-wip-flag-and`
  reviewed change 98395 and its chain of six. The session learned the WIP state
  only from `ssh gerrit query --format=JSON`, after it had told the user the
  opposite.
- The Gerrit REST documentation, read on 2026-12-09, names `work_in_progress` in
  `ChangeInfo` and in `RelatedChangeAndCommitInfo`. Both are "optional, not set
  if `false`". So the change read and the chain read already contain the flag,
  and neither needs a further call.
- Forger names the state as `wip` on each change, which `Forger::changesWaiting`
  already reads to leave drafts out of the backlog.
- `review.typo3.org` answered HTTP 500 on every path on 2026-12-09, `/`
  included. So this session could not read a live payload. The field name comes
  from the documentation alone.

## Decided

- Step 1b, the shape. The flag is in the payloads this tool already reads, and
  the answer dropped it.
- Built in this run. The change adds one boolean per change and per chain link,
  and the text half prints "work in progress" beside the status. A change that
  is work in progress gets no reminder about a missing `Resolves:` trailer,
  which a `[WIP]` subject already suppressed.
- The schema does not require `wip` on a chain link, though every link has it.
  The recorded answers below `documentation/usage/` came before the field. This
  run could not record them again while the review server answered 500.
- No `private` field. Gerrit shows a private change only to its owner, its
  reviewers and accounts with the View Private Changes capability. This tool
  reads anonymously, so the field would be `false` on every change it can see.
  The description already says that an empty answer can be a private change.
- No parent commit per link. `chainedAt` against `patchSet` already says that a
  link stands on an older patch set of the change under it (`D-ANS-094`). The
  session read the parents over SSH, which this answer already gave.
- No automatic retry on `source-not-answering`. The read right after the push
  failed once. On 2026-12-09 the whole host answered 500 for minutes. A retry
  inside the call doubles the wait of such an outage and gains nothing. The
  caller can ask again, which `D-ANS-007` already says the cause is for.

## Assumed

- That `work_in_progress` reaches an anonymous read as the documentation
  describes it.
- That a session reads `wip` before it tells somebody that a change waits for
  review.

## Wrong if

- A live read of a change that Gerrit shows as WIP answers `wip: false`. Then
  the field name or the anonymous view differs from the documentation.
- A second session reports `source-not-answering` from the review server where
  the next call in the same minute answered. Then one retry costs less than the
  round trip it saves the caller.

## Since then

On 2026-12-09 `feedback/2026-12-09-103259-ready-on-a-push-fails-without-a-new-patch-set`
showed `gerrit-workflow` wrong: Gerrit rejected a push of the current patch set
with `%ready` as `(no new changes)`. Step 1a. Gerrit's `error-no-new-changes`
page rejects a commit it already has. `user-upload` says that a push without
`wip` leaves a WIP change WIP. The account default the session suspected was not
the cause. The REST API has `POST /changes/<id>/ready`,
and `gerrit review` over SSH has no ready option. The page now says all three.
