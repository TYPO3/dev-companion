---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#133
model: claude-fable-5-2
tool: typo3_documentation_lookup
---

# The documentation search finds no page for the site language keys

## Observation

Task: a review-only audit of a site whose language has typo3Language, iso-639-1, hreflang, direction and a locale. Five queries in one call returned four results. The language queries found an Extbase page and the site-language data processor, and typo3Language and iso-639-1 found nothing. The answer did not say which query had no result.

## Query

typo3_documentation_lookup queries for the site language keys

## Suggestion

Index the site language keys of the site handling chapter as declared names. Report results per query, with an empty list for a query that matched nothing.
