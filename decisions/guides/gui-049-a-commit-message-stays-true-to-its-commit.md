---
id: D-GUI-049
title: A commit message stays true to its commit
date: 2026-12-16
status: open
coveredBy:
  - CommitMessageTest::everyAnswerSaysToReadTheMessageAgainstTheDiffAgain
---

# D-GUI-049 — A commit message stays true to its commit

**After every change to a commit, its author reads the message against the whole
new diff and corrects what is no longer true.** The rule applies to the core, to
every other repository and to this one.

## Evidence

- The maintainer set the rule on 2026-12-16.
- On that day the rules said how to write a message. The core patch skill told a
  session to amend and to keep the `Change-Id`, and said nothing about the text.
- `typo3_commit_message_guide` reads a message and no diff. So a message that
  describes an earlier state of the patch passes every check it has.

## Decided

- `messageOwed` is in every answer of the tool, a first draft included, because
  the change that makes a message false comes after the call.
- It is a sentence and not a check. A check on every message would report a
  defect where nobody found one.
- The commit message page has the procedure. The Gerrit page, the brief for a
  patch submission, the core patch skill, `skills/base.md` and `AGENTS.md` state
  the rule where the commit changes.

## Assumed

- That a session rereads the message when the answer says so. Nothing here can
  see whether it did.

## Wrong if

- A patch set goes out with a message that describes an earlier one, and the
  session had `messageOwed` in its context. Then the sentence does not take.
