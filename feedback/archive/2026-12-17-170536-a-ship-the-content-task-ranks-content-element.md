---
date: 2026-12-17T17:05:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#38
model: claude-fable-5-2
tool: typo3_task_guide
---

# A ship-the-content task ranks content-element over distribution-content

## Observation

Task: ship the pages, content and images of a development installation inside the project's site package. The brief ranked content-element strong and distribution-content weak, on the bare words "content elements". The distribution-content checklist was the part that helped: check the artifact, ship the whole site configuration directory, prove it on an installation that never had the package, the import is remembered.

## Query

typo3_task_guide changeType=feature task="ship the pages, content and images inside the site package"

## Suggestion

Let Initialisation/, data.xml, "ship content" and "import on installation" outweigh "content elements" in the intent ranking.
