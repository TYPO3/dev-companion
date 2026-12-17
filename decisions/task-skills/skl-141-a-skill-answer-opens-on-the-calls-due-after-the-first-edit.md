---
id: D-SKL-141
title: A skill answer opens on the calls due after the first edit
date: 2026-12-18
status: open
coveredBy:
  - SkillTest::aSkillAnswerOpensOnTheCallsDueAfterTheFirstEdit
---

# D-SKL-141 — A skill answer opens on the calls due after the first edit

**A skill answer opens on the short order of `skills/base.md`, and a brief
without paths says what the call with paths adds.**

## Evidence

Three testing sessions skipped the same late steps (`dev-companion-cloud#63`).
They skipped the deprecation sweep, the second task guide call, the commit
message guide and the skipped steps in the report. Each said the step stood deep
in a long answer. One session skipped the second task guide call because the
first brief had no paths. That brief said its hints were everything the lookup
matched "for these paths".

## Decided

- `skills/base.md` opens with a numbered list of nine steps. It names the late
  calls in words, because the tests of the order require the first tool name
  after the order section.
- `Skills::order()` reads that list. `typo3_skill_lookup` prints it before the
  body of `SKILL.md` and returns it in the field `order`. The served skill
  resource opens on it too.
- A brief without paths prints `TaskGuide::HINTS_WITHOUT_PATHS` in place of the
  sentence about completeness. That sentence names the call with paths and what
  it adds.

The third suggestion of the feedback names the `ext:` tag for a fixture path.
That part stays open in the feedback.

## Assumed

A session reads the top of an answer before the rest. A list of
nine short steps at that place survives a long answer.

## Wrong if

A recorded run reads the skill answer and still skips the second task guide call
or the commit message guide.
