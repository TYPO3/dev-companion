---
date: 2026-12-17T16:59:30+00:00
category: tool-gap
status: closed
closed: 2026-12-17
source: dev-companion-cloud#91
model: claude-fable-5-2
tool: typo3-extension-health, typo3_skill_lookup
---

# Without the describe tools, nothing says how to sort the declared commands into check and change

## Observation

Task: a review-only audit on the hosted server. typo3-extension-health runs every command typo3_project_describe marks as a check. That tool is absent there, and the note names composer.json as the file to read instead. The session had to decide alone which composer scripts are checks: it treated `composer cgl` as a change and ran php-cs-fixer with --dry-run. Cloud feedback 106, 144 and 147 report the same guess.

## Query

typo3_skill_lookup id=typo3-extension-health on a server without typo3_project_describe

## Suggestion

Where the describe tools are absent, give a short rule for a command read from composer.json: a command that writes into the checkout is a change, and its dry-run form is the check.
