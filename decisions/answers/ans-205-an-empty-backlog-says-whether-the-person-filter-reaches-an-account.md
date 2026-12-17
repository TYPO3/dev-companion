---
id: D-ANS-205
title: An empty backlog says whether the person filter reaches an account
date: 2026-12-17
status: open
coveredBy:
  - GerritTest::anEmptyBacklogSaysWhetherTheNameReachesAnAccount
---

# D-ANS-205 — An empty backlog says whether the person filter reaches an account

**Where a backlog filtered by `owner`, `reviewedBy` or `involving` comes back
empty, `typo3_gerrit_lookup` asks the account search of the review server. The
answer says which name reaches no account, or that every name reaches one.**

The review server answers a name it cannot place with no change and no error.
The caveat said so, and a session still had to make a third call to tell a typo
from an empty backlog.

## Evidence

- `feedback/2026-12-17-170536-a-gerrit-owner-filter-answers-an-unknown-name`
  passed a full name, then a surname, and got no change both times. A
  `reviewedBy` call with the surname then answered three changes.
- `/accounts/?q=<name>` on review.typo3.org answered an anonymous read on
  2026-12-17. A surname reached three accounts, a quoted full name reached one,
  and an invented name answered `[]`.
- The caveat in `GerritLookup::indistinguishable()` names the trap, measured on
  2026-08-25 with `owner:zzzznotauser`.

## Decided

- One account search per name, only on an empty backlog. A backlog with changes
  has placed its names already.
- The search takes the name as `owner:` takes it, quoted. It asks for two
  accounts at most, because the answer needs only none or some.
- Where the search does not answer, the caveat of `indistinguishable()` stands.
- The sentence stays in `indistinguishable`, which already has the meaning of an
  empty answer. No new field.

## Assumed

- That a name the account search reaches is also a name `owner:` reaches. Both
  match the name, the address and the user name on the review server.

## Wrong if

- The account search reaches a name that `owner:` does not, or the other way
  round. Then the answer says "matches an account" over a backlog the filter
  could never fill.
- review.typo3.org no longer answers the account search for an anonymous reader.
  Then the old caveat comes back on every call, which is safe and costs a call.
