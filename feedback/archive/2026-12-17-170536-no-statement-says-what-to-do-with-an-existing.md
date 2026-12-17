---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#60
model: claude-fable-5-2
tool: typo3_task_guide, typo3_hint_lookup
---

# No statement says what to do with an existing hand-made php-cs-fixer rule set

## Observation

Task: set up PHPStan and CGL for an extension "without replacing the quality commands we already have". The checkout had a passing .php-cs-fixer.dist.php with its own rule list and did not require typo3/coding-standards. The brief says both "Take the rule set from typo3/coding-standards rather than assembling one" and "a second rule set beside an existing one is a second answer to maintain". Here the two point in opposite directions, and nothing says which wins or what a switch costs.

## Query

typo3_task_guide changeType=cleanup repository=extension, a checkout with its own fixer rule set

## Suggestion

Add to extension-coding-standards: an existing passing setup is kept, the difference to the reference set is reported as a finding with its cost, and a switch is its own commit after a dry run shows the size of the diff.
