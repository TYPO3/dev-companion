---
id: D-DIS-038
title: A server outside any repository serves the skills from a tool
date: 2026-12-10
status: open
coveredBy:
  - SkillLookupTest
---

# D-DIS-038 — A server outside any repository serves the skills from a tool

**`typo3_skill_lookup` answers a task skill with `base.md`. The instructions
outside any repository start at `typo3_task_guide` and name every skill.**

## Evidence

- A hosted server, 2026-12-09, 14 headless Claude Code sessions with no skill
  installed. The instructions opened with the tools left out and pointed at the
  `typo3://skill` resources. No session read a resource, and 9 of 14 made no
  call at all.
- The same 14 cases ran against this change on the same day. 13 of 14 loaded a
  skill through the tool. All 14 called `typo3_task_guide` as their second or
  third step. The case without a skill is a diagnosis, which no skill covers.
- The test setup changed in the same sweep: shell, no budget, a TYPO3 14.3
  project in place of a 10.4 one. No control run separates the two changes.

## Decided

- The maintainer asked for the change and the measurement on 2026-12-09.
- A tool rather than the resource, because every recorded session called tools
  and none read a resource.
- Where the describe tools are absent, the skill answer opens with what replaces
  them. Four sessions read the steps they could not take before they reached a
  note at the end.

## Assumed

- That the instructions stay under the 2048 characters Claude Code keeps.
  `SkillLookupTest` measures the hosted text.

## Wrong if

- A client that reads resources follows a skill from the resource and ignores
  the tool.
- A second sweep with the same setup and the old package also loads skills.
