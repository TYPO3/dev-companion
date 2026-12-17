---
id: D-SKL-138
title: A stop report says what each conflicting commit changed
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aStopReportLooksUpEachConflictingCommitByItsIssue
---

# D-SKL-138 — A stop report says what each conflicting commit changed

**The stop report of `typo3-core-patch-checkout` names the issue of each
conflicting commit on the target branch, and what that commit changed on
purpose.**

## Evidence

A session picked change 97304 onto main and stopped at conflicts with recent
commits on main. It read their purpose from `git log` and did not ask the issue
tracker. The report named the files and the commits. It did not name the intent
on main that the requester has to weigh against the patch.

## Decided

- The report item reads the `Resolves:` line of each conflicting commit and
  passes the number to `typo3_forge_lookup`.
- Where that commit adds a changelog entry, the item also asks
  `typo3_changelog_lookup` for the entry by name.
- The item sits in "What a stop reports" in `references/checklist.md`, beside
  the item on what the two sides wanted.

## Assumed

- Every core commit on a target branch has a `Resolves:` line, because the
  commit message rules require one.

## Wrong if

- A stop report still names a conflicting commit without its issue.
- The issue of a commit says less about its purpose than its message, so the
  call adds nothing to the report.
