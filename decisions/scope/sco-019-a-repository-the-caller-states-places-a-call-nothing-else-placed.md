---
id: D-SCO-019
title: A repository the caller states places a call nothing else placed
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aStatedRepositoryPlacesACallNothingElsePlaced
---

# D-SCO-019 — A repository the caller states places a call nothing else placed

**`typo3_task_guide` takes `repository`: core, project or extension. It places
the call where no path and no repository the server started in did.**

## Evidence

- A hosted server reads no repository, and its instructions ask for the brief
  before the first file. So the first call has no path.
- In the sweep of `D-DIS-038`, 6 of 14 sessions got scope `uncertain`. Their
  briefs had the core's `runTests.sh` suites, changelog file and Gerrit commit
  workflow. Each worked in an extension or a project and knew which.
- On 2026-12-10, a test brief for an extension named `runTests.sh` 13 times
  without `repository`. With it, the brief named it once, in the line that says
  it does not exist there.

## Decided

- A path and the repository the server started in decide before the stated
  value. The caller states the repository, and the server reads both of those.
- No stated value keeps the old answer: `uncertain`, with the core's steps.
- The instructions outside any repository ask for the version in
  `composer.json` first. Five sessions read "pass targetVersion on every call"
  and "call before the first file" as a contradiction.

## Wrong if

- Callers state `extension` for core work, and the brief leaves out the checks
  that work needs.
