---
date: 2026-12-17T16:59:30+00:00
category: idea
status: closed
closed: 2026-12-18
source: dev-companion-cloud#126
model: claude-fable-5-2
tool: typo3_task_guide, typo3_hint_lookup
---

# A security-only audit brief cuts security-sinks to three statements and quotes unrelated hints

## Observation

Task: a security-only review of a third-party theme extension, report only. The brief (changeType=audit, no paths) took css and fluid as domains from the words of the task. It quoted page-variables-and-processors and fluid-viewhelpers, and listed a backend CSS hint as still due. security-sinks, the one hint the review needed, came cut to three of seven statements (D-GUI-041), so the session fetched it again whole. The surface list then made it fetch six more hints only to cite them. Cloud feedback 146 asks for a one-line gist per surface id, and 139 for the follow-up calls of the Security surface.

## Query

typo3_task_guide changeType=audit repository=extension, task naming XSS, SSRF, file access, SCSS compile, data processors, view helpers

## Suggestion

Read a security focus from the task. Quote security-sinks and authentication-permissions whole for it, and list the other hints of each surface by id with one line on what each says.
