---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-18
source: dev-companion-cloud#71
model: claude-fable-5-2
tool: typo3_rule_lookup, typo3-extension-testing
---

# project/testing/playwright says nothing about the instance and data the suite runs against

## Observation

Task: add Playwright coverage to a TYPO3 14.3 project with DDEV and GitHub Actions. The session found by trial that `typo3 extension:setup` cannot create the schema in an empty database. The code of 12.4, 13.4 and 14.3 asks the schema migrator for `create_table` as well, so only a run can settle the claim. The section "The instance the suite runs against" in `project/testing/playwright` now covers `typo3 setup` in CI, `--force` and settings.php, and a second database under DDEV (`D-KNW-206`).

## Query

typo3_rule_lookup documentId=project/testing/playwright

## Suggestion

Run `typo3 extension:setup` on an empty database on each covered major, and write down what it does. Say how the site DDEV serves reads the test database rather than the development one while the suite runs.
