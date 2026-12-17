---
id: D-ANS-206
title: The people's log leaves out a bare upload notice
date: 2026-12-17
status: open
dependsOn: [D-ANS-079]
coveredBy:
  - GerritTest::aBareUploadNoticeIsLeftOutOfThePeoplesLog
---

# D-ANS-206 — The people's log leaves out a bare upload notice

**`messages: "people"` drops an upload notice that says nothing but the upload.
`noticeMessageCount` says how many it dropped.**

Such a notice reads "Uploaded patch set N.", alone or with "Patch Set M was
rebased" or "Commit message was updated".

"people" dropped what a service user wrote and kept every upload notice of a
person. A notice says what the patch set numbers already say.

## Evidence

- `feedback/2026-12-17-170536-the-review-log-keeps-bare-upload-notices-and`
  asked for it, from a session that read a seven-change chain.
- The review log of change 97304, read on 2026-12-17, had 204 messages. 18 of
  them were bare upload notices without a service-user tag. 84 uploads had an
  "Outdated Votes" block below the first line.

## Decided

- The pattern matches the whole message, so an upload that dropped a vote stays.
  Its "Outdated Votes" block is the reason the log is worth a read,
  `D-ANS-079`.
- `"all"` keeps every message, the notices included.
- This entry adds no other read for why somebody abandoned a change. `"people"`
  without the notices is that read, and its size is in the tool description.

## Assumed

- That Gerrit keeps the wording of the notice. Where it changes, the notices
  stay in the log, which costs size and loses nothing.

## Wrong if

- A session needs a bare notice to read when a patch set came in. The patch set
  number and its date in the change answer that.
