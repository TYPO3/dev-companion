---
id: D-SKL-123
title: A checkout says the suites run against the built output
date: 2026-12-11
status: open
coveredBy:
  - SkillTest::aCheckoutSaysTheSuitesRunAgainstTheBuiltOutput
---

# D-SKL-123 — A checkout says the suites run against the built output

**The checkout skill says that the suites import the built file. A change to
the source needs a rebuild, and the build has to pass.**

## Evidence

- On 2026-12-11, the interactive `SKILL-16` mutated the CKEditor element's
  TypeScript to test a guard. The JavaScript suite stayed green twice. The
  first time the build had not run. The second time the build failed on an
  unused method and left the old file. Feedback 239.
- The same session ran `build`, `lintTypescript` and `unitJavascript` in a
  fresh worktree. The skill said no suite runs there before an install.
  `runTests.sh` runs `npm ci` inside the container for those. Feedback 240.

## Decided

- The worktree paragraph says that a suite which reads installed dependencies
  fails, and one whose runner installs its own runs.
- Step 6 says that the suites run against the built output.
- Feedback 240 also asked for `-b docker`. `runTests.sh` picks podman, then
  docker, by itself, so the skill says nothing about it.

## Wrong if

- A session reports a mutation test of committed built output without a
  rebuild.
