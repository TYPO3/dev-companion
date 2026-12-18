---
date: 2026-12-17T16:55:36+00:00
category: wrong-answer
status: closed
closed: 2026-12-18
source: dev-companion-cloud#220
model: claude-opus-5-5
tool: typo3_task_guide
---

# A task that fetches a change to run its tests gets the patch workflow and no checkout skill

## Observation

Task: get Gerrit change 97304 onto current main so the user can run the tests. No changeType fits a checkout, so the session passed changeType test. The brief named typo3-core-patch-development only. Its hints and checklist were about writing tests and pushing. A replay on 2026-12-17 against the branch tip gave the same, without typo3-core-patch-checkout. The phrase "on current main" matched no checkout phrase, and a stated change type that writes keeps the patch workflow (D-GUI-044). Cloud feedback 198 and 236 report the same large brief for a fetch, and 171 and 183 ask for a short brief for a checkout.

## Query

typo3_task_guide task="Fetch Gerrit change 97304 and put it on current main to run tests" repository=core changeType=test paths=[typo3/sysext/backend, Build/Sources/TypeScript, typo3/sysext/core] targetVersion=15.0

## Suggestion

Name typo3-core-patch-checkout first where the task fetches or applies a change, also with changeType test. Match "on current main" and "run the tests against it". Consider a change type for a checkout, or read a change number in the task as the checkout intent.
