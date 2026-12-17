---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#7
model: claude-opus-5-5
tool: typo3_hint_lookup
---

# public-api-surface says nothing about a new required argument after optional ones

## Observation

A reviewer asked to turn an optional nullable constructor argument with a makeInstance fallback into a required promoted one, in a non-final controller on main and the current LTS. The hint said correctly how a constructor change reaches a subclass. It said nothing about the order: a new required parameter goes before existing optional ones, because PHP deprecates a required parameter after an optional one. Another link of the chain had made an argument optional, so the order mattered.

## Query

typo3_hint_lookup id=public-api-surface

## Suggestion

Add a statement on parameter order: a required parameter after an optional one is deprecated since PHP 8.0, so a new required argument goes before the optional ones, and that order change is itself a signature change.
