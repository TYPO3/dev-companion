---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#120
model: claude-fable-5-2
tool: typo3-extension-health, typo3_task_guide
---

# An audit never compares the checkout with its upstream or runs composer audit

## Observation

Task: a review-only audit of a project with a weekly workflow that commits composer.lock. The checkout was eleven commits behind its upstream, and its lock pinned an older core patch level. `composer audit --locked` printed many advisories against it, a critical one among them. The upstream lock had none. The session noticed the distance only by chance, and the report would have had a false top finding. base.md and the skill mention `git fetch` only for branches, which a review never reaches. Cloud feedback 154 reports the same.

## Query

typo3_task_guide changeType=audit repository=project; base.md step 1

## Suggestion

Add to the base, before the reading: the commit under review and its distance to the upstream. Name `composer audit --locked` as a read-only check a review of a project runs.
