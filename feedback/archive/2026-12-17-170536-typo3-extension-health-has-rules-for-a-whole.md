---
date: 2026-12-17T17:05:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#67
model: claude-fable-5-2
tool: typo3-extension-health, typo3_skill_lookup
---

# typo3-extension-health has rules for a whole review that a focused one cannot meet

## Observation

Two security-only reviews of an extension followed the skill and the report skeleton. Three rules did not fit a request narrowed to one surface. surfacesOwed says to write the surface list into the reply before any read, and the report says the answer opens with its fence and no sentence before it; nothing says the first is an interim message. An assessed row has to cite the lookup its surface names, so code read for security on other surfaces was reported as unassessed. The skill says a review runs the declared checks, and the user said to change no file, while those checks write cache files. Cloud feedback 86 reports the same.

## Query

typo3_skill_lookup id=typo3-extension-health for a security-only review

## Suggestion

Say that the early surface list is an interim message and the fence rule is for the final answer. Let a focused review mark a surface "read for security only". Say which declared checks a focused or change-nothing review still owes, and how it treats a check that writes a cache.
