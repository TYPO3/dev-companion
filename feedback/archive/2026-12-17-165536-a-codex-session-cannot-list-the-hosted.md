---
date: 2026-12-17T16:55:36+00:00
category: idea
status: closed
closed: 2026-12-18
source: dev-companion-cloud#256
source: dev-companion-cloud#257
model: gpt-6.3-astra
tool: typo3_skill_lookup, typo3_feedback_record
---

# A Codex session cannot list the hosted workflows as skills or reach the debrief

## Observation

Task: find out how Codex discovers the workflows of the hosted server. Codex listed no server skill in its skill selector. typo3_skill_lookup and the typo3://skill resources served all of them. The user needed several questions to tell a workflow the server serves from an installed skill. Codex offered no prompts/list to the model, so the debrief prompt was out of reach, and typo3_rule_lookup found no debrief. Cloud feedback 257 adds that the same client shows the skill catalog in every tool, through the instructions.

## Query

User asked how to discover and autocomplete the workflows in Codex, then asked to load the debrief.

## Suggestion

Document for a hosted Codex user how the workflows become native skills, for example by the install that R-DIS-012 describes, or by thin skills that load through typo3_skill_lookup. Offer the debrief text to a client without prompts, as a resource or a lookup, and name it in the description of typo3_feedback_record.
