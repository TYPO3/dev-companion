---
date: 2026-12-17T16:59:30+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#96
model: claude-fable-5-2
tool: typo3-backend-module-development, typo3_task_guide
---

# The module skill never asks whether the data the module lists exists in the checkout

## Observation

Task: add a backend module that lists imported records with a status and a refresh action to a sitepackage. The package held one site set and public assets: no class, no table, no importer. Section 2 of the skill lists what to settle and reads "what data it keeps" as the module's own state. Nothing asks which table or service the list reads and whether it exists. The session found it with git ls-files and a grep.

## Query

typo3_skill_lookup id=typo3-backend-module-development, section 2

## Suggestion

Add to section 2: name the table, repository or service the module reads and confirm it exists in the checkout. Where it does not, stop and ask.
