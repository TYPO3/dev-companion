---
id: D-FBK-056
title: A core patch review read the server as its route
date: 2026-10-05
status: open
coveredBy: []
---

# D-FBK-056 — A core patch review read the server as its route

**One review of change 96353 reports six answers that saved it work. Each marks
a boundary that is true. The re-read of the change before the report stays one
plain call rather than a flag.**

## Evidence

- `feedback/archive/2026-10-05-094211-what-worked-in-a-core-patch-review-gerrit-read.md`,
  from the debrief that filed eight other reports the same day.
- `typo3_gerrit_lookup` gave branch, patch set, commit, fetch ref, chain,
  mergeability, issue and `Releases:` in one call. The commit matched
  `git rev-parse` after the fetch.
- `typo3_test_run_guide` warned that `cglGit` reports success in a worktree
  after it read nothing, and that a worktree may lack `vendor/`.
- `typo3_rule_lookup` said a `[TASK]` owes no changelog entry, and that it goes
  to `main` and one line back. That made `Releases: 13.4` a finding.
- `typo3_project_describe` listed `core/testing/timing-a-code-path`, which the
  session found nowhere else. That is a code session that read the `guides`
  list, the other side of the cost `D-DIS-029` records for a prose session.
- The review skill's demand to name the suites it did not run kept the report
  honest, in the session's own words.

## Decided

- Nothing in these six changes. Each is the boundary the session met on the side
  that answered.
- Not built: a "changed since" flag on `typo3_gerrit_lookup`. The re-read
  already costs one call, and `D-FBK-020` prices calls rather than bytes. The
  flag would shorten the answer and save no call.

## Wrong if

- A session reports that the re-read of a change before its report missed a new
  patch set because the answer was too long to compare.

## Since then

A second review the same day, of change 96354, reports the same strengths and
three more. The `cglGit` worktree warning, the terminal `e2e-prepare` needs and
the `older-release-line` warning each changed what it did. It asked for tests on
them, and each already has one:
`KnowledgeTest::aSuiteThatAsksGitForItsFilesNamesWhereItDoesNotApply`,
`KnowledgeTest::aSuiteThatWaitsForAKeypressSaysItNeedsATerminal` and
`CommitMessageTest::aMaintainedLineFurtherBackSaysWhatItClaims`.

## Since then

A third core session, a fix of Forge #79571 pushed as change 96975 on
2026-10-21, names eight answers that worked
([`feedback/2026-10-21-153139-what-worked`](../../feedback/archive/2026-10-21-153139-what-worked-triage-order-watch-it-fail-rule.md)).
Three are the boundaries above: the `cglGit` warning, the changelog rule and the
release rule. Five are new here. The backlog rows carried cites. The triage
skill sent the session to the existing test and made it watch a red check fail.
`typo3_gerrit_lookup` by path found two abandoned attempts. The commit message
guide caught a long subject, and the review checklist found the precedent. The
handovers between three skills fired as `D-SKL-022` says. Nothing changes.

## Since then

A fourth core session, a review and amend of change 97164 on 2026-10-26, names
three answers that worked
([`feedback/2026-10-26-102428-what-worked`](../../feedback/archive/2026-10-26-102428-what-worked-in-the-review-of-change-97164.md)).
They are the boundaries above. One is the fetch ref, patch set, commit and
mergeable of `typo3_gerrit_lookup`. The others are the `cglGit` worktree warning
and the suites not run, and the commit message guide. Each field is required in
the tool's output schema, and the warning has its test. So nothing changes.

The same session says it reported those answers wrongly while the tools gave
correct data. That is the other side of the boundary: the report, which the
skill owns. `D-SKL-072` and `D-SKL-099` answer it from the same debrief.
