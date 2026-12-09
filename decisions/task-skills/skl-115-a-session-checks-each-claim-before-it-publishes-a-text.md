---
id: D-SKL-115
title: A session checks each claim before it publishes a text
date: 2026-12-09
status: open
coveredBy: []
---

# D-SKL-115 — A session checks each claim before it publishes a text

**A session checks each claim in a commit message, an issue, a review comment, a
feedback and a summary, not only in a finding. "Are you sure" asks for that
list, not for a yes.** A session that kept the rule in its review report gave
the user eleven claims elsewhere that were false or not checked.

## Evidence

- `feedback/2026-12-09-103552-verified-reasoned-discipline-held-in-the-review`
  reworked change 98395 and drafted Forge issue #111773. The report kept
  verified and reasoned apart. The status summary, the commit message and the
  issue draft did not. The feedback lists nine of the claims, among them a
  reproduction URL that lands on the dashboard and "98395 is not WIP".
- `feedback/2026-12-09-104228-addendum-to-the-verified-reasoned-feedback-a`
  corrects it. The count said eleven and the list had nine. Twice the session
  answered "are you sure" with a yes before it checked anything.
- The rule existed for findings alone. `skills/base.md` had "Say where each
  finding comes from", and the core review's `report.md` and `checklist.md` ask
  for verified or reasoned per finding. `typo3-core-patch-development` writes
  the commit message and the issue, and said nothing about the claims in them.
- "Are you sure asks for evidence" stood in `typo3-extension-patch-review` and
  `typo3-extension-health`. No core skill had it.
- The same addendum read its cost figures from another session's transcript. It
  took the newest file in a project folder two sessions shared. The debrief
  prompt said to read the figures from the record. It did not say how to find
  the session's own file.

## Decided

- Step 2, delivery. The rule was there for one kind of text and did not reach
  the others. So it moves to `skills/base.md`, which every published skill
  contains, as a section beside the one for findings.
- Not `D-FBK-024`. That entry covers conduct toward the user that no surface
  names. Here a skill already named the rule, for findings.
- The section names the reproduction step and the count, because the reported
  claims went wrong on exactly those two. A functional test that calls the
  controller does not verify a URL step (`D-GUI-038`).
- The debrief prompt asks for the session id and the file the figures came from.
  That is the one change to its cost paragraph.
- No claim list from `typo3_issue_report_guide` or `typo3_commit_message_guide`.
  A tool sees the text and not what the session ran. So it cannot tell a
  verified claim from one that is not checked.

## Assumed

- That a session that writes a commit message reads `references/base.md` far
  enough to reach this section.

## Wrong if

- A session reports a published claim it did not check, and the section was in
  its skill. Then the rule needs a gate before the push and the issue, not a
  section in the base.
- A session answers "are you sure" with a yes and no list.
- A debrief figure still comes from another session's transcript.
