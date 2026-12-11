---
id: D-SKL-118
title: A patch under review starts from the change
date: 2026-12-10
status: open
coveredBy:
  - SkillTest::aPatchUnderReviewStartsFromTheChangeAndItsIssueTrailer
---

# D-SKL-118 — A patch under review starts from the change

**`typo3-core-patch-development` has an entry for a task that names a change
under review. After the base and the rule lookup it calls `typo3_gerrit_lookup`, takes the issue from the
`Resolves:` trailer and the unresolved comments as the work list.**

## Evidence

- On 2026-12-10, the contract case `SKILL-16` asked to finish change 98396,
  write its issue, review it and make it current on main.
- The skill opened on "establish the issue". Its sessions worked out four steps
  themselves. They read the trailers before they drafted an issue and answered
  the open comment. They checked the parent against `origin/main` and verified
  in a worktree. Feedbacks 178 and 184 report the gap.
- Each step already had a section: the checkout, the rebase, the amend after
  review. Nothing led from the task to them.

## Decided

- A section "Where the task names a change under review" lists six steps and
  points to the existing sections for how.
- The session drafts a new issue only where the commit message names none, and
  tells the user so.

## Wrong if

- A session that finishes a change under review still drafts a duplicate issue
  or pushes over the current patch set.
