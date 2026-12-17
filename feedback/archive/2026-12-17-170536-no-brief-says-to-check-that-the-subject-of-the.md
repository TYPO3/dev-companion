---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#64
model: claude-fable-5-2
tool: typo3_task_guide
---

# No brief says to check that the subject of the request exists before the work

## Observation

Three sessions met a request about something the checkout does not have. A test task named "the repository's persistence behavior" in a package with no Extbase repository. Two feature tasks asked for a module that reviews imported records in a package with no importer and no table. The brief matched the words (extbase-domain-mapping, backend-modules) and said nothing about the premise. The sessions that stopped and asked did so from base.md's "Ask when the project contradicts the request" and from the documentation checklist line, an indirect route. Cloud feedback 53 and 80 ask for the same line; 80 asks that base.md allow one bounded look at the checkout for it before the deprecation sweep.

## Query

typo3_task_guide changeType=test or feature, repository=extension, a task text about a thing the package does not ship

## Suggestion

Add a checkoutDiscovery line for a feature or test task: establish that the subject the task names exists in the checkout (the class, the table, the data) before choosing where the work goes, and ask where it does not. Where the task says "repository", name both readings.
