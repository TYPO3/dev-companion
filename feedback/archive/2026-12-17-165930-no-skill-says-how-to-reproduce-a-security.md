---
date: 2026-12-17T16:59:30+00:00
category: tool-gap
status: closed
closed: 2026-12-17
source: dev-companion-cloud#127
model: claude-fable-5-2
tool: typo3-extension-health, typo3-extension-testing
---

# No skill says how to reproduce a security finding without a change to the checkout

## Observation

Task: a security-only review told to change no files. The checklist says to let the repository's own test settle a path that can run, and stops there. The session wrote functional tests and fixtures outside the checkout and ran them with the package's phpunit configuration, so git status stayed clean. It stored payloads through DataHandler as a non-admin backend user.

## Query

references/checklist.md, the rule to run the path

## Suggestion

Add a recipe to typo3-extension-health or typo3-extension-testing: a test outside the checkout, run with the package's configuration, and the fixtures a non-admin save needs.
