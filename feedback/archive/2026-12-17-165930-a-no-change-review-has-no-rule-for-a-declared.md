---
date: 2026-12-17T16:59:30+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#116
model: claude-fable-5-2
tool: typo3-extension-health
---

# A no-change review has no rule for a declared check that writes a cache into the checkout

## Observation

Task: a security-only review told to change no files. The skill says an audit runs the declared checks. The repository's lint and coding-standard commands write cache files into the checkout, and none of them concerns security. The session ran none of the five and listed them under Not run. Cloud feedback 152 asks the same: run such a check with its no-cache option.

## Query

typo3-extension-health, the step that runs the declared checks

## Suggestion

Say that a check which writes a cache runs with its no-cache option in a no-change task, and how a focused review names a check that concerns none of its surfaces.
