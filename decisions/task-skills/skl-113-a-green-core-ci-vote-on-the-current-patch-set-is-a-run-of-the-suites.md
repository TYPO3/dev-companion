---
id: D-SKL-113
title: A green core-ci vote on the current patch set is a run of the suites
date: 2026-12-05
status: open
coveredBy:
  - HintsTest::aSuiteThatAsksGitForItsFilesVerifiesNothingFromAWorktree
  - SkillTest::aGreenCoreCiVoteOnTheCurrentPatchSetIsARunOfTheSuites
  - SkillTest::aReviewWithNobodyToAskCreatesNoWorktree
  - SkillTest::aReviewsNotRunLineNamesOneOfFiveReasons
  - SkillTest::aSpeedSkipRunsTheTestABlockingFindingRestsOn
---

# D-SKL-113 — A green core-ci vote on the current patch set is a run of the suites

**`typo3-core-patch-review` leaves a suite of `verifying` unrun for one of five
reasons, and its `Not run:` line names the reason. The fifth is a Verified +1 by
core-ci on the patch set under review, where the review changed nothing since
the vote.**

## Evidence

- `feedback/2026-12-04-174516` reviewed change 98173 at patch set 2. core-ci had
  voted Verified +1 on that patch set, and `typo3_gerrit_lookup` returned the
  vote with its time. The session still prepared a local run of `functional` and
  `phpstan`, and the user stopped it.
- The maintainer answered on 2026-12-05: a local run is unnecessary where a full
  CI run confirms the patch set and nothing has changed since.
- `Build/gitlab-ci/pre-merge/` in the `12.4`, `13.4`, `14.3` and `main`
  checkouts of 2026-12-05 runs unit, functional, phpstan, cgl, lint and the
  integrity checks on every patch set. One job has a `changes:` rule:
  `checkRstRenderingChanged` on `13.4`, `14.3` and `main`,
  `checkRstRenderingAll` on `12.4`.

## Decided

- The closed list of `D-SKL-109` takes a fifth reason: core-ci voted Verified +1
  on the current patch set. The review checks that the vote is on the current
  patch set before it relies on the vote.
- A vote in the answer of `typo3_gerrit_lookup` has a voter, a value and a time,
  and no patch set. Gerrit can copy a vote onto a new patch set. So the review
  reads the patch set from the core-ci report in the log.
- Two runs stay local, because the pipeline does neither. One is a red-before
  proof, the new tests against the code before the patch. The other is a scratch
  probe of the review's own.
- The skill names no pipeline job. The checkouts are the source of what the
  pipeline runs, and a copy in a skill would go stale in somebody else's
  project.
- `typo3_gerrit_lookup` reads no job list for a green vote. The pipeline runs
  every suite on every patch set, so a list would add nothing.
- The rest of `D-SKL-109` stands. A suite may go to finish faster, and the line
  says so. The third reason is false where a worktree contains the patch. A skip
  for speed never takes the test a High or blocking finding depends on, and the
  review creates no worktree without the question. From a worktree the guide
  marks `cglGit` and `cglHeaderGit` `verifies: false`.
- This entry revokes `D-SKL-109`, whose statement counted four reasons.

## Assumed

- That a Verified +1 by core-ci comes only after the whole pipeline passed.
- That a review which reads a patch set without a rebase runs the same commit
  the pipeline ran.

## Wrong if

- A review relies on a vote from an older patch set. Then the check of the patch
  set did not arrive, and the vote needs its patch set beside it in the answer.
- A pre-merge job gets a `changes:` rule for a suite in `verifying`. Then a
  green vote no longer covers that suite on every change.
- A review that has a green vote still runs the suites locally. Then the
  sentence did not take, and the reason needs a place in the report skeleton.
- A maintainer who reads a report cannot tell a speed skip from a finished
  verification. Then the label needs a place above the `Ran:` line.
