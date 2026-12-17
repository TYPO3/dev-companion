---
date: 2026-12-17T17:05:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#37
model: claude-opus-5-5
tool: typo3_forge_lookup
---

# A report that cites pre-namespace names cites nothing, and nothing says why

## Observation

A triage of the oldest core bug read issue 15984. Its description cites pre-namespace names: `class.tslib_*.php` files and `tslib_fe` methods. The cites came back empty, and the answer did not say why. A search for the configuration option names in the subject settled what was still there, because those names outlive the class names. The other half of the original report, cloud feedback 2, the repeated unplaced suffix without an installation, is answered by `D-ANS-122`.

## Query

typo3_forge_lookup issue=15984 notes=people

## Suggestion

Where a description cites pre-namespace names, say so, and suggest a search for the configuration option names of the subject.
