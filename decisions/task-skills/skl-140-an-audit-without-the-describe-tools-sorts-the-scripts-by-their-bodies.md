---
id: D-SKL-140
title: An audit without the describe tools sorts the scripts by their bodies
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::anAuditWithoutTheDescribeToolsSortsTheScriptsByTheirBodies
---

# D-SKL-140 — An audit without the describe tools sorts the scripts by their bodies

**Where `typo3_project_describe` is absent, `typo3-extension-health` gives the
rule that tool applies to a script: a check reports, a change writes, a suite is
undecided.**

## Evidence

A review-only audit on the hosted server had no `typo3_project_describe`. The
note named `composer.json` as the file to read instead, and nothing said how to
sort its scripts. The session treated `composer cgl` as a change and ran
php-cs-fixer with `--dry-run` by its own guess. Three more cloud feedbacks
report the same guess.

## Decided

- The skill states the rule of `Project::runs()` in three cases. A linter or an
  analyser is a check. A command that writes is a change, and its dry-run form
  is the check. A test suite is undecided, so the session runs it and reads
  `git status`.
- The examples are php-cs-fixer and rector, two tools whose dry-run flag
  `Project::runs()` reads.
- The report names the rule under **Verification**, so a reader sees that the
  session sorted the scripts by hand.

## Assumed

- A session can read a script body and tell a fixer from a linter.

## Wrong if

- A session without the describe tools still runs a fixer that rewrites the
  checkout in a review.
- `Project::runs()` changes its rule and the skill keeps the old one.
