---
id: D-GUI-057
title: A question that changes nothing gets a brief of its own
date: 2026-12-18
status: open
coveredBy:
  - HintsTest::aQuestionThatChangesNothingGetsTheLookupsThatAnswerIt
---

# D-GUI-057 — A question that changes nothing gets a brief of its own

**A task that asks a question and changes nothing gets a brief with no skill and
no check. Its next calls start with the lookups that answer it.**

## Evidence

- `dev-companion-cloud#255`: "Summarize breaking changes introduced in TYPO3 v12
  for upgrade from v11, informational only" got `typo3-core-patch-development`
  and five `runTests.sh` checks. The session answered from
  `typo3_changelog_lookup`.
- A replay on 2026-12-18 gave the same skill and checks, with the intents
  `breaking` and `installation-upgrade`.
- The initialize instructions tell every session to call `typo3_task_guide`
  first, so a question reaches it too.

## Decided

- The maintainer chose a brief of its own on 2026-12-18.
- The intent `question` changes nothing. It takes "informational", "for
  information only", "summarize", "summarise", "give an overview" and "give me
  an overview". It does not take "overview of": the intent `patch` has no "add",
  so "add an overview of the orders" would become a question.
- `TaskGuide` takes the question shape last, after the four shapes that work on
  a checkout. A task with a word for the caller's own change keeps its workflow.
- The brief opens on the premise of `R-GUI-008`. It has three items of its own
  and no item of an intent that writes. It has no check and no
  `typo3_test_run_guide` or `typo3_commit_message_guide` among the next calls.
- No new `changeType`. A question is no change, and the words of the task reach
  the shape.

## Wrong if

- A task that writes something reaches the question shape through one of its
  phrases.
