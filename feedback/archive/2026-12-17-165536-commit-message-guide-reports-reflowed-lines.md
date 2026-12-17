---
date: 2026-12-17T16:55:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#162
model: claude-opus-5-5
tool: typo3_commit_message_guide
---

# commit_message_guide reports reflowed lines when the draft keeps every line break

## Observation

Task: check the commit message of core change 98396. Every body line was 71 characters or less. The draft was identical to the input. The answer still had body-lines-reflowed infos: "Lines 1 to 6 of the body you passed were joined into one paragraph and rewrapped". The session diffed the draft against its input to find that nothing changed. Cloud feedback 201 and 218 report the same noise.

## Query

typo3_commit_message_guide(workflow="core", message="[BUGFIX] Keep the CKEditor 5 instance alive across DOM moves ...")

## Suggestion

Report body-lines-reflowed only where the line breaks of the draft differ from the input.
