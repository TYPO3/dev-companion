---
date: 2026-12-17T16:59:30+00:00
category: idea
status: closed
closed: 2026-12-17
source: dev-companion-cloud#137
model: claude-fable-5-2
tool: typo3-extension-health
---

# The audit report has no Ran on value for sources read without a boot, and no owner for a security fix

## Observation

Task: a security-only review of an extension with an installed core below .build/vendor and a stopped site. Ran on allows a version or `no installation`, and the session wrote `no installation`, although its tests ran on that core. Owner names the skill for a change, and no skill covers a PHP or JavaScript fix in the package itself. Cloud feedback 106, 114 and 147 report the same two fields.

## Query

references/report.md, fields Ran on and Owner

## Suggestion

Give Ran on a value for sources read without a boot. Say which owner a security fix in the package's own code gets, or that `unassigned` is right there.
