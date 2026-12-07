---
id: D-SKL-114
title: A defect a review finds blocks submission
date: 2026-12-07
status: open
coveredBy:
  - SkillTest::aDefectBlocksSubmissionAndAMissingTestIsWorthAChange
---

# D-SKL-114 — A defect a review finds blocks submission

**Both review skills rank a defect at the top level: blocks submission in the
core, blocks the merge in an extension. A missing test is worth a change.**

## Evidence

- The core rubric read submission as the push: "the patch cannot go up as it
  is". A defect the hook does not catch fell to sent back in review, under "an
  unhandled case".
- The extension rubric put "a defect in a case it covers" under send it back, in
  words.
- The maintainer answered on 2026-12-07: a finding that is a defect blocks
  submission too. A missing test is a "would be nice", worth a change.

## Decided

- Submission is the merge in Gerrit, not the push. The core rubric says so.
- A defect is code that does something wrong, fails in a case it reaches, or
  regresses a behaviour. Each blocks.
- Sent back in review keeps what a rule states and the code does not need: a
  changelog entry, a public API obligation. Send it back keeps a hand-built
  core API and a message against the convention.
- A missing test is worth a change in both rubrics. This replaces the rank the
  feedback of 2026-08-11 gave one.

## Assumed

- That a reader can tell a defect from an open obligation. A missing breaking
  changelog sits between the two.

## Wrong if

- A review ranks a shown defect below the top level. Then the rubric sentence
  did not arrive, and the report skeleton needs it beside the heading.
- The maintainer ranks a missing test up again in a review. Then the coverage
  the class already has decides, and the rubric needs that case.
