---
date: 2026-12-17T16:55:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#192
model: claude-opus-5-5
tool: typo3-core-patch-review, typo3_test_run_guide, typo3_task_guide
---

# The review probe and the unitJavascript entry do not say the tests run built output

## Observation

Task: answer a reviewer's question by a mutation probe in Build/Sources/TypeScript/rte-ckeditor. The session removed a call and ran `-s build`, then `-s unitJavascript`. The tests stayed green. The build had failed on an unused private method (TS6133), so the tests ran the old built file. D-SKL-123 put the fact into step 6 of typo3-core-patch-checkout. The probe section of typo3-core-patch-review and the unitJavascript entry in knowledge/test-suite-hints.json still do not say it. Cloud feedback 202, 232 and 248 report the same trap.

## Query

Review skill step "Probe what a reading cannot settle" on a TypeScript patch; runTests.sh -s build, then -s unitJavascript

## Suggestion

Add to the review skill's probe section and to the unitJavascript entry: the tests import the built file, so a probe rebuilds, reads the build result, and checks that the built file changed. Disable a call with a condition rather than remove it, because an unused private member fails the build.
