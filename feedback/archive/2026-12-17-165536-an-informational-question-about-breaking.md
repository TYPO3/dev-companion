---
date: 2026-12-17T16:55:36+00:00
category: wrong-answer
status: closed
closed: 2026-12-18
source: dev-companion-cloud#255
model: gpt-6.3-astra
tool: typo3_task_guide
---

# An informational question about breaking changes gets the core patch workflow

## Observation

Task: give an overview of the TYPO3 v12 breaking changes. The task said "informational only" and changed no code. typo3_task_guide named typo3-core-patch-development and told the session to load it before the next step. The brief listed unit, functional, checkExceptionCodes, checkRst and checkExtensionScannerRst as checks, with the intents breaking and installation-upgrade. The session answered from typo3_changelog_lookup. A replay on 2026-12-17 against the branch tip gave the same skill and checks.

## Query

typo3_task_guide {"task":"Summarize breaking changes introduced in TYPO3 v12 for upgrade from v11, informational only","repository":"core","targetVersion":"12"}

## Suggestion

Recognize a question that changes nothing, such as "summarize", "overview" or "informational". Route it to typo3_changelog_lookup with the version and the type, and leave the patch skill, the checks and the authoring checklist out.
