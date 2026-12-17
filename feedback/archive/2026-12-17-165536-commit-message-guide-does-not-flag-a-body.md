---
date: 2026-12-17T16:55:36+00:00
category: bug
status: closed
closed: 2026-12-17
source: dev-companion-cloud#218
model: claude-opus-5-5
tool: typo3_commit_message_guide
---

# commit_message_guide does not flag a body longer than two sentences

## Observation

Task: check the commit message of core change 98396 before the push. The tool's own body description says one or two sentences. The body had two paragraphs of about seven sentences and named two methods. The checks had no word about the length. The session told the user from the description, not from a check.

## Query

typo3_commit_message_guide message=<subject, two body paragraphs, Resolves, Releases, Change-Id> workflow=core targetVersion=main

## Suggestion

Add a check for a body over two sentences, or say why the core workflow does not have one.
