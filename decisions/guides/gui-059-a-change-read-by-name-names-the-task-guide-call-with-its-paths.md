---
id: D-GUI-059
title: A change read by name names the task guide call with its paths
date: 2026-12-18
status: open
coveredBy:
  - GerritTest::aChangeReadByNameNamesTheTaskGuideCallWithItsPaths
---

# D-GUI-059 — A change read by name names the task guide call with its paths

**`typo3_gerrit_lookup` gives every change whose paths it read a `filesOwed`
field: the `typo3_task_guide` call with those paths.**

## Evidence

- `dev-companion-cloud#242`: a session on core change 98396 called
  `typo3_task_guide` before it knew the paths, and the brief had no hints. The
  later `typo3_gerrit_lookup` named the paths, and the session never called the
  guide again. Cloud feedback 209 and 229 report the same order. 174 and 204 ask
  for a change parameter on the guide.
- A read of change 98396 on 2026-12-18 returned three paths, below
  `Build/Sources/TypeScript/rte-ckeditor` and `typo3/sysext/rte_ckeditor`.

## Decided

- The maintainer chose the pointer in the Gerrit answer on 2026-12-18. The guide
  takes no change number. It stays a call without network, and its
  `openWorldHint` stays false.
- The sentence names the paths where the answer lists them. Where `files` cuts
  the list, it names the areas of `fileStat`, as `D-ANS-151` cuts both halves
  alike.
- The text has the same sentence under the file list.
- `D-SKL-141` already makes a brief without paths say what the call with paths
  adds. This is the other end of that step.

## Wrong if

- A session reads the change, sees the sentence, and still edits without a brief
  for the paths.
