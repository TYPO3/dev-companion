---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#122
model: claude-fable-5-2
tool: typo3_hint_lookup
---

# site-sets does not say whether a set's constants.typoscript is read

## Observation

Task: a review-only audit of a sitepackage whose set ships constants.typoscript beside settings.yaml. site-set-settings calls constants.typoscript the mistake to avoid. site-sets lists the files of a set without it, and mentions it only beside a site's config.yaml. A reader concludes that the set's file is ignored. The session read the installed core: SysTemplateTreeBuilder loads it on 14.3. What a set's settings.yaml does with a key no definition declares stayed open. Cloud feedback 90 and 156 report the same.

## Query

typo3_hint_lookup ids=[site-sets, site-set-settings]

## Suggestion

Say in site-sets that a set's constants.typoscript is read, with the versions. Say in site-set-settings what happens to an undeclared key in settings.yaml.
