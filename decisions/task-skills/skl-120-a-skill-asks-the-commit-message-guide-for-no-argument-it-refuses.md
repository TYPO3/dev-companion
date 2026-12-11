---
id: D-SKL-120
title: A skill asks the commit message guide for no argument it refuses
date: 2026-12-10
status: open
coveredBy:
  - SkillTest::aSkillAsksTheCommitMessageGuideForNoArgumentItRefuses
---

# D-SKL-120 — A skill asks the commit message guide for no argument it refuses

**`typo3-core-patch-development` and `typo3-core-patch-review` pass the message
as `message`. They say the subject keyword is the change type.**

## Evidence

- On 2026-12-10, the interactive run of `SKILL-16` passed `changeType` to
  `typo3_commit_message_guide` twice. Both calls were refused. Feedback 201.
- Both skills said to pass "the message and the change type". The tool has no
  such parameter. A drafted message has the type in its keyword.

## Decided

- The wording names `message` and says the tool takes no `changeType`.
- The refusal still names only the unknown argument. It comes from the SDK's
  validator before the tool runs, so listing the accepted ones would replace an
  SDK handler.

## Wrong if

- The tool gains a `changeType` parameter.
