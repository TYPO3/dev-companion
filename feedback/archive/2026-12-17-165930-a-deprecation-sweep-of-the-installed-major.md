---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#130
model: claude-fable-5-2
tool: typo3_changelog_lookup, typo3-extension-health
---

# A deprecation sweep of the installed major misses older deprecations the core still raises

## Observation

Task: an upgrade-readiness audit on 14.3. The project's settings set DB/Connections/{name}/tableoptions. That key was deprecated in v13, and the installed 14.3 still raises E_USER_DEPRECATED for it, with removal in v15 or later. The sweep of 14.0 to 14.3 did not list it, and the base sweeps only the declared majors. An installation upgraded across majors carries such leftovers.

## Query

typo3_changelog_lookup version=14 type=deprecation

## Suggestion

Let a sweep of major N add the entries of N-1 whose removal has not happened on N, or say in the answer that such entries exist and name the call.
