---
id: D-GUI-048
title: An issue says why something has to change, never how
date: 2026-12-16
status: open
coveredBy:
  - IssueReportTest::aBugWithoutStepsIsACheck
  - IssueReportTest::aDescriptionThatGoesBeyondTheProblemIsACheck
  - IssueReportTest::theDescriptionTakesTheProblemAndTheSteps
---

# D-GUI-048 — An issue says why something has to change, never how

**An issue this server helps to write states the problem or the intention, and
never a solution.** A Bug also says how to reproduce the problem.

## Evidence

- The maintainer set the rule on 2026-12-16, for every tracker: an issue is
  about why, not about how.
- `typo3_issue_report_guide` asked for the opposite until that day. It took
  `cause` and `suggestedFix`, and wrote each one as a section.
  `knowledge/documents/core/contribution/reporting-an-issue.md` listed the same
  two sections.

## Decided

- The two parameters are gone. A cause goes with the fix, because it explains
  how and not why.
- The rule applies to every tracker. A Task, a Feature, a Story or an Epic
  describes the intention: what is missing or in the way today, and why that
  matters.
- `beyond-the-problem` is an error. It reads a section label or a diff in the
  description, because a caller can still write the whole text.
- `missing-steps` is a warning on a Bug that says nothing about how to reproduce
  it. Some defects have no steps, so it is no error.
- The reporting page, the brief for a report and the core patch skill state the
  rule too. A session that has the patch already is the one that adds it to the
  issue.

## Assumed

- That a solution in running prose is rare once the descriptions exclude it. The
  check reads labels and diffs, and cannot read a sentence.

## Wrong if

- A drafted issue reaches the tracker with a solution in it.
- A session reports `beyond-the-problem` on a description that has neither a
  cause nor a solution.
