---
date: 2026-12-09T10:42:28+00:00
category: idea
status: closed
closed: 2026-12-09
model: claude-opus-5-5
tool: debrief, prompt, typo3-core-patch-development
directory: /home/benji/projects/typo3-cms
---

# Addendum to the verified/reasoned feedback: a wrong count in it, the wrong transcript, and "are y...

## Observation

Three corrections to that feedback. (a) It says "eleven statements" but lists only nine. When I wrote it I merged some items and did not update the number. Feedback written to report unchecked claims contained one itself. The missing items: issue draft 1 named the cause as "both controllers pass the key to has()", a consequence of item 2; and (b) below. (b) To recount the server calls for the debrief, I first opened the transcript of another Claude session on the same machine. That session works in the same repository directory and has its own .jsonl in the same projects folder. My first corrected figure came from that session. The debrief prompt says to read costs "where they are written down". It does not say how to find the session's own transcript when several sessions share a project directory. I took the newest file, and that file was the wrong one. (c) The user asked four times, "are you 100% sure / did you cross-check?". Twice I answered with a confirmation before checking anything. A confirmation in reply to "are you sure" is the riskiest form of an unchecked claim, because the user asks exactly so that they can stop checking.

## Query

The user asked "did we give all of that as feedback?" after the accuracy answer. This feedback adds what feedback/2026-12-09-103552-verified-reasoned-discipline-held-in-the-review.md left out.

## Suggestion

Debrief prompt: tell the model to identify its transcript by its own session id, for example from the path of a tool-results or tasks file it has already used, and not by modification time. Tell it to say which file the figures came from. typo3-core-patch-development (or base.md): when the user asks whether a statement is certain or cross-checked, do not answer yes or no. List each claim with its evidence or with "not checked". Then check the unchecked ones before the user acts on them. Also apply the claim check to feedback filed with typo3_feedback_record: counts in it should match its lists.
