---
date: 2026-12-17T16:59:30+00:00
category: tool-gap
status: closed
closed: 2026-12-17
source: dev-companion-cloud#110
model: claude-fable-5-2
tool: typo3-extension-health, typo3_ter_lookup
---

# The Pinned versions surface asks for the current release and names no call that knows it

## Observation

Task: a review-only audit of a project. The checklist reads each pin against the release current on the day. The surface names two hints, and neither knows a release. The session tried Packagist and the GitHub API from the shell, the client denied the call, and the surface stayed unassessed. It never tried typo3_ter_lookup for the third-party theme. Cloud feedback 121 and 143 report the same.

## Query

references/checklist.md, surface Pinned versions

## Suggestion

Name the call for each kind of pin, typo3_ter_lookup for an extension. Where no call answers, such as for actions and images, say that the surface needs network access and is reported unassessed without it.
