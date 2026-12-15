---
date: 2026-12-15T11:52:46+00:00
category: wrong-answer
status: closed
closed: 2026-12-15
model: claude-opus-5-5
tool: typo3_rule_lookup, typo3_commit_message_guide, typo3-core-patch-development
directory: /Users/benni/Development/TYPO3/Klaus-Dieter
---

# a session asks the developer before it names the older release line

## Observation

Task: the maintainer turned his review rules for TYPO3 Core into feedback for this server.

The section "Release Targets" in core/contribution/commit-messages says that the older maintained lines take priority bug fixes and grave or security-relevant defects. It tells the session to state the severity judgement itself. So a session puts 13.4 into the Releases trailer on its own judgement. It also prepares a 13.4 backport on its own judgement.

The support phase of the older line decides this, and get.typo3.org states that phase. It is not a decision of one maintainer. An LTS line has three phases. For 18 months after the LTS release, it gets regular bug fixes. For the next 18 months, it gets only security fixes and critical bug fixes. After that, ELTS follows. 13.4 LTS came out on 2024-10-15, so it is in the second phase since April 2026. So 13.4 takes no backports by default. Only two kinds of fix are exceptions: a fix that is critical for security, and a fix that is critical for data consistency. For such a fix, the session does not decide. It asks the developer first. Then the developer decides whether 13.4 goes into the trailer.

The current text differs in three points:
1. It lets the session make the severity judgement alone.
2. It does not name data consistency as a reason.
3. It names "priority bug fixes", which is wider than the two exceptions.

## Query

typo3_rule_lookup documentId="core/contribution/commit-messages", section "Release Targets"

## Suggestion

Change "Release Targets", and the backport step in typo3-core-patch-development.

Calculate the phase of each maintained line from its LTS release date. A bug fix and a task go to main and to each line in its regular bug fix phase. A line in its security and critical phase takes no backport by default. A session does not name it in the Releases trailer and does not prepare a backport for it.

The only exceptions are a fix that is critical for security and a fix that is critical for data consistency. For such a fix, the session asks the developer before it names the older line. typo3_commit_message_guide can report an older line in the trailer as a question to the developer.

Do not store the phase of a line as a fixed fact, because it changes over time. Store the three phases and their lengths. Read the LTS release date from get.typo3.org. The API at get.typo3.org/api/v1/major/<n> gives release_date, maintained_until and elts_until, but no date for the end of the regular phase.
