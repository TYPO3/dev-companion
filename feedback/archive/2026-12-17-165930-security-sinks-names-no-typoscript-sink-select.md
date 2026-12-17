---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#125
model: claude-fable-5-2
tool: typo3_hint_lookup
---

# security-sinks names no TypoScript sink: select.where, dataWrap and wraps into attributes

## Observation

Task: a security-only review of a theme extension. Every reproduced finding sat in a place security-sinks does not name. A CONTENT or DatabaseQueryProcessor `where.data = field:...` with a wrap put a record field into SQL unquoted. A `data = pagelayout` value went into the body class through noTrimWrap without htmlSpecialChars. The hint speaks of QueryBuilder and Fluid only.

## Query

typo3_hint_lookup ids=[security-sinks]

## Suggestion

Add TypoScript sinks to security-sinks: select.where, join, dataWrap and insertData are raw SQL, stdWrap output is not escaped unless asked, and getText types such as field return stored text.
