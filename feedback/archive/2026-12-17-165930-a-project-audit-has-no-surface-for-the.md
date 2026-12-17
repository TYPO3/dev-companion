---
date: 2026-12-17T16:59:30+00:00
category: tool-gap
status: closed
closed: 2026-12-17
source: dev-companion-cloud#103
model: claude-fable-5-2
tool: typo3-extension-health, typo3_task_guide
---

# A project audit has no surface for the deployment, the reverse proxy and the history

## Observation

Task: a review-only audit of a project and its sitepackage. All three Medium findings lay outside the eight surfaces. A workflow committed composer.lock, and the container entrypoint ran upgrade:run without a dump. reverseProxyHeaderMultiValue was first behind a CDN that appends to X-Forwarded-For. The history held old settings files with secrets. No surface asks to read the CI file, the entrypoint and the proxy settings as one path. Cloud feedback 112 and 136 report the same.

## Query

typo3_task_guide changeType=audit repository=project

## Suggestion

Give a project audit a surface for deployment and automation: CI workflows, the container build and entrypoint, the proxy settings and the history. Add a hint on reverseProxyIP and reverseProxyHeaderMultiValue.
