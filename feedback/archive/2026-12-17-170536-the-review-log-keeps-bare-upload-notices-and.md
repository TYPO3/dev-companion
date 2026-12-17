---
date: 2026-12-17T17:05:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#5
model: claude-opus-5-5
tool: typo3_gerrit_lookup
---

# The review log keeps bare upload notices and has no cheap read of why a change was abandoned

## Observation

One change read gave the chain, the wip flags, mergeability and the single open thread, where three REST calls and a parser had done the same before. messages=people drops what a service user wrote, but keeps the bare "Uploaded patch set N" and "Patch Set N was rebased" notices of people. Cloud feedback 42: a triage needed only why a change was reverted or abandoned, and the description sizes a read with messages at 14 to 58 KB, so it skipped the call.

## Query

typo3_gerrit_lookup change=<n> messages=people

## Suggestion

Leave a message out of "people" when it has no text beyond the upload notice and no comment. Offer the last messages people wrote, with a stated size, for the question why a change was reverted or abandoned. Optionally, the unresolved threads of every chain link in one call.
