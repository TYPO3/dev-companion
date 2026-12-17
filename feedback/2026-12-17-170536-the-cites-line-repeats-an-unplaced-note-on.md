---
date: 2026-12-17T17:05:36+00:00
category: idea
status: open
source: dev-companion-cloud#2
model: claude-opus-5-5
tool: typo3_forge_lookup
---

# The Cites line repeats an unplaced note on every name where no installation is read

## Observation

A backlog of fifty newest issues from a server without an installation. Every cited class and method on every row ends with "no installed package declares it". The header already says that every name is unplaced, and a reader can take the suffix for "this code was removed". Cloud feedback 37 reports the other end: a report that cites pre-namespace names (class.tslib_*.php, tslib_fe methods) comes back with empty cites and nothing says why.

## Query

typo3_forge_lookup backlog=newest limit=50 on a server without an installation

## Suggestion

With no installation, list the cited names bare and keep the one header note. Where a description cites pre-namespace names, say so, and suggest a search for the configuration option names of the subject, which outlive the class names.
