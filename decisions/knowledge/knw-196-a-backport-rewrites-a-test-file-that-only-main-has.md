---
id: D-KNW-196
title: A backport rewrites a test file that only main has
date: 2026-12-15
status: open
coveredBy:
  - HintsTest::aBackportConflictInATestFileIsAnsweredWithANewFile
---

# D-KNW-196 — A backport rewrites a test file that only main has

**Where a cherry-pick stops on a test file that only `main` has, the backport
gets a new file with the tests of the patch alone.**

The Gerrit workflow page named the conflict and said nothing about its
resolution. A session then copied the whole file from `main`.

## Evidence

- `feedback/2026-12-15-120407-a-backport-conflict-in-a-test-file-that-only` came
  in with pull request 46 from a core maintainer.
- `ChangeStageCommandTest`, `PublishCommandTest` and
  `SimpleDataHandlerControllerTest` exist in `.checkouts/main` at `0e943c5a2a`
  and not in `.checkouts/14.3`.
- Gerrit change 97418, merged on 14.3, is the procedure at work. Its
  `ChangeStageCommandTest` has three tests and uses the "version" command with
  `setStage`. The file on `main` covers the "change_stage" command, which
  `04c54918ed` added as a feature there.
- A scratch repository the same day: `git cherry-pick` reports
  `CONFLICT (modify/delete)` and leaves the version of the patch in the tree.

## Decided

- The procedure is a section of the Gerrit workflow page, beside the sentence
  that names the conflict.
- The hint `backport-syntax-floor` names the section, because a task that says
  "backport" reaches that hint.
- The development skill gets a section for the backport. Its description
  promised one, and the body had only a sentence about built files.

## Assumed

- That the tests of the patch can run on the APIs of the release branch. Where
  they cannot, the page has no answer.

## Wrong if

- A reviewer on a release branch asks for the whole file from `main`.
- A session that read the skill still copies the file.
