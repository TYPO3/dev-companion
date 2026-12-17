---
id: D-SKL-139
title: A review probe in TypeScript checks the built file
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aReviewProbeInTypeScriptRebuildsAndChecksTheBuiltFile
---

# D-SKL-139 — A review probe in TypeScript checks the built file

**The probe section of `typo3-core-patch-review` and the `unitJavascript` entry
say that the tests run the built file. A probe rebuilds, reads the result and
checks the file.**

## Evidence

A review probe in `Build/Sources/TypeScript/rte-ckeditor` removed a call, ran
`-s build` and then `-s unitJavascript`. The build failed with TS6133 on an
unused private method, and the tests stayed green on the old file. `D-SKL-123`
put the fact into the checkout skill only. A read on 2026-12-17 of 12.4, 13.4,
14.3 and main found:

- `-s unitJavascript` runs web-test-runner. Its import map points every
  `@typo3/<package>/` at `Resources/Public/JavaScript/`, the built output.
- The build compiles first and copies into `Resources/Public` after it. A
  compile error stops grunt before the copy.
- `Build/tsconfig.json` sets `noUnusedLocals` on 13.4, 14.3 and main, and not on
  12.4.

## Decided

- The skill names `noUnusedLocals` as the condition and no version, because the
  setting is what fails the build.
- The suite entry says to read the result of the build and to check that the
  built file changed.

## Assumed

- A probe in TypeScript runs the JavaScript unit suite of the core.

## Wrong if

- The test runner reads the TypeScript source directly.
- A review probe in TypeScript still reports a green suite on the old build.
