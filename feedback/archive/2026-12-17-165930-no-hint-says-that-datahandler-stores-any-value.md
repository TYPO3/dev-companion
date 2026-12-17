---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#149
model: claude-opus-5-5
tool: typo3_hint_lookup
---

# No hint says that DataHandler stores any value for a static select field

## Observation

Task: a security audit of a theme extension. The main finding depended on one fact: DataHandler does not check a static select value against its TCA items. Only authMode restricts it, so a crafted save request stores any text. A template that prints such a field into a tag name then allows attribute injection. An integer column stops it, except on SQLite. The session read DataHandler in the installed core to establish it. Cloud feedback 153 asks for a lookup of how the core treats a value on its way to the database.

## Query

typo3_hint_lookup ids=[security-sinks, authentication-permissions]

## Suggestion

Add to security-sinks or datahandler-basics: a static select value is not validated against its items, authMode is the only check, and a template treats it as editor text. Name the method and the versions.
