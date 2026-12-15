---
date: 2026-12-15T12:04:07+00:00
category: missing-knowledge
status: closed
closed: 2026-12-15
model: claude-opus-5-5
tool: typo3_hint_lookup, typo3-core-patch-development, typo3-core-patch-checkout
directory: /Users/benni/Development/TYPO3/Klaus-Dieter
---

# a backport conflict in a test file that only main has gets a new 14.3 file

## Observation

Task: the maintainer turned his review rules for TYPO3 Core into feedback for this server.

No hint says what to do when a cherry-pick from main to 14.3 conflicts in a test file that does not exist on 14.3. An earlier commit on main created that file, and that commit was not backported.

A session then often copies the whole file from main. The file then contains tests for features that 14.3 does not have. It also uses APIs that 14.3 does not have. The 14.3 CI fails, or the backport carries main-only tests.

Examples from 2026-11-09 (Gerrit 97418, 97423, 97433): ChangeStageCommandTest and PublishCommandTest in workspaces, and SimpleDataHandlerControllerTest.

The correct procedure:
1. Do not copy the file from main.
2. Write a new test file on 14.3 that contains only the tests of the patch.
3. Use the APIs of 14.3. For example, use the legacy "version" command with setStage. Create a controller directly if 14.3 does not make it a public service.
4. Compare each staged file with the main commit: git diff --cached <main-sha> -- <file>.
5. Prove that the new tests fail without the fix. Use "git checkout HEAD~1 -- <classes>" and restore with "git checkout HEAD -- <classes>". Do not use git stash. The stash is shared by all worktrees, and the fix is already committed.

## Query

typo3_hint_lookup task="backport to release branch PHP syntax minimum version tests that exist only on main"; no hint covers a test file that only main has

## Suggestion

Add a statement to the backport step of typo3-core-patch-development, or to a hint about backports.

When a cherry-pick conflicts in a test file that the release branch does not have, write a new file. It contains only the tests of the patch and uses the APIs of the release branch. Do not copy the file from main.

Add the check that the new tests fail without the fix. Restore the old classes with git checkout, not with git stash.
