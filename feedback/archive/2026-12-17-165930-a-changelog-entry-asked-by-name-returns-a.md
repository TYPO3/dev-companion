---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#101
model: claude-fable-5-2
tool: typo3_changelog_lookup
---

# A changelog entry asked by name returns a migration that refers to a description it leaves out

## Observation

Task: a review-only audit of a sitepackage whose TypoScript sets disableCompression and excludeFromConcatenation on a page.includeCSSLibs entry. The breaking sweep found Breaking-108055 by title. The answer by name had one migration sentence: "Consider one or more of the alternatives outlined above." It had no description, so it did not say which properties were removed, and its tags were empty. The session read the installed core and found that the two keys now reach the link tag as attributes. Cloud feedback 118, 132, 140 and 155 report the same entry or the same gap, and 90 and 138 ask whether a TypoScript property is still read.

## Query

typo3_changelog_lookup query=Breaking-108055

## Suggestion

Return the description and the impact of an entry asked by name beside its migration, or at least the names it removes. Keep its tags.
