---
date: 2026-12-17T16:55:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#217
model: claude-opus-5-5
tool: typo3_gerrit_lookup
---

# releaseLines in a Gerrit answer was read four months before the session

## Observation

Task: make change 98396 current on main. The answer's releaseLines had readAt 2026-08-05 on 2026-12-10. The session could not tell whether the branch list was still right. knowledge/release-lines.json still says 2026-08-05 on 2026-12-17. Cloud feedback 172, 176, 185 and 208 report the same age.

## Query

typo3_gerrit_lookup change="98396" messages="people" targetVersion="main"

## Suggestion

Read knowledge/release-lines.json again, and give it a check or a recurring todo that says when it is old.
