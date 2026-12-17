---
date: 2026-12-17T16:55:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#247
model: claude-opus-5-5
tool: typo3-core-patch-checkout, typo3_forge_lookup, typo3_changelog_lookup
---

# A stop report names the conflicting main commits but not what they changed

## Observation

Task: get change 97304 onto current main. The pick stopped at conflicts with recent main commits in the inline container and the localization state selector. The session read their purpose from git log. It did not ask typo3_forge_lookup or typo3_changelog_lookup what those commits changed. The stop report named files and commits, not the intent on main that the requester has to weigh.

## Query

Whole session: pull Gerrit change 97304 onto current main; stop at conflicts with recent main commits.

## Suggestion

In the stop report of references/checklist.md, say to look each conflicting main commit up by its issue, so the report names what main changed on purpose.
