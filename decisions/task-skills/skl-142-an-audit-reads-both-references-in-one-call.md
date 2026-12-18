---
id: D-SKL-142
title: An audit reads both references in one call
date: 2026-12-18
status: open
coveredBy:
  - SkillLookupTest::anAuditReadsBothReferencesInOneCall
---

# D-SKL-142 — An audit reads both references in one call

**`typo3_skill_lookup` takes `files`, several references of one skill in one
answer. An audit reads its checklist and its report skeleton in one call.**

## Evidence

- `dev-companion-cloud#98`, with cloud feedback 114, 152 and 157: an audit
  called `typo3_skill_lookup` three times, for `typo3-extension-health`, for
  `references/checklist.md` and for `references/report.md`. The skill makes both
  references mandatory for an audit.
- On 2026-12-18 the two references are 21 KB together.

## Decided

- The maintainer chose a list of references on 2026-12-18, over a skill answer
  that always contains them. The skill answer keeps its size.
- `reference` stays a string, because callers already pass one. `files` is a new
  array parameter, as `queries` is in `typo3_documentation_lookup`. No tool here
  declares a union type, and some clients reject one.
- The body has each file under a heading with its path. `file` names them in
  their order.
- The tool description names the audit as the example.

## Wrong if

- An audit still reads the two references in two calls.
