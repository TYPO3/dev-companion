---
date: 2026-12-17T16:55:36+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#253
model: claude-opus-5-5
tool: typo3_task_guide
---

# A brief for a TypeScript-only core patch still lists cgl, e2e suites and icon and label discovery

## Observation

Task: finish a TypeScript-only bugfix below Build/Sources/TypeScript/rte-ckeditor. The domain was typescript. The checks still had `runTests.sh -s cgl -n`, which reads PHP. testSuites had e2e-prepare and e2e-browser. checkoutDiscovery had six entries for labels and icons, two of them through tools the hosted session lacks. A replay on 2026-12-17 against the branch tip gave the same. Cloud feedback 185, 193 and 233 report the same noise in earlier deploys.

## Query

typo3_task_guide task="Finish Gerrit change 98396 ... write issue, review, rebase onto current main" changeType=bugfix repository=core targetVersion=15.0 paths=["Build/Sources/TypeScript/rte-ckeditor"]

## Suggestion

Filter checks, testSuites and checkoutDiscovery by the domains the paths placed. Leave cgl out where no path is PHP, and leave icon and label discovery out where no path reaches icons or labels.
