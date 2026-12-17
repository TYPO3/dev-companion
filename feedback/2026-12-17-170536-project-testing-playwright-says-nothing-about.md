---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: open
source: dev-companion-cloud#71
model: claude-fable-5-2
tool: typo3_rule_lookup, typo3-extension-testing
---

# project/testing/playwright says nothing about the instance and data the suite runs against

## Observation

Task: add Playwright coverage to a TYPO3 14.3 project with DDEV and GitHub Actions. The guide and the skill reference cover the runner and the specs, and say to keep test data deterministic. They say nothing on how a project gets a deterministic instance: CI has no production database, and locally the development database holds content nobody may overwrite. This was the largest part of the work. The session found by trial that `typo3 extension:setup` cannot create the schema in an empty database, and that `typo3 setup` rewrites settings.php.

## Query

typo3_rule_lookup documentId=project/testing/playwright

## Suggestion

Add a section on the instance the suite runs against: how to build the schema in an empty database from the CLI on each major, what `typo3 setup --force` does to settings.php and how to avoid it, how to keep the test database apart from the development one under DDEV, and how CI seeds it.
