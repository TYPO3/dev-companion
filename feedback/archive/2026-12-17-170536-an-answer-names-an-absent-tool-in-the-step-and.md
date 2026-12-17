---
date: 2026-12-17T17:05:36+00:00
category: tool-gap
status: closed
closed: 2026-12-17
source: dev-companion-cloud#81
model: claude-fable-5-2
tool: typo3_skill_lookup, typo3_task_guide
---

# An answer names an absent tool in the step and its substitute only after the body

## Observation

On the hosted server the module skill and base.md name typo3_project_describe, typo3_extension_describe, typo3_backend_module_lookup, typo3_icon_lookup and typo3_label_lookup as steps. The notice of D-DIS-039 maps each to the file that replaces it, in front of the body and in the owed list after it, about 20 KB apart. The body still reads as if the tools exist, and base.md's "no typo3_ tool answers: stop" is close to that situation. For the module path a session used `bin/typo3 debug:backend:modules`, found by `bin/typo3 list`, not from the answer. Cloud feedback 79 reports that.

## Query

typo3_skill_lookup id=typo3-backend-module-development on a server without the project tools

## Suggestion

Where the server reads no project, put the substitute beside the tool in the step itself. Where the console answers, name the command: debug:backend:modules for typo3_backend_module_lookup, configuration:show for typo3_configuration_lookup, site:list and site:show for the sites.
