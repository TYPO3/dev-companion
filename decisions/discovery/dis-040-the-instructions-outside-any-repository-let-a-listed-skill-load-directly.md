---
id: D-DIS-040
title: The instructions outside any repository let a listed skill load directly
date: 2026-12-10
status: open
coveredBy:
  - SkillLookupTest::theInstructionsOutsideAnyRepositoryLetAListedSkillLoadDirectly
---

# D-DIS-040 — The instructions outside any repository let a listed skill load directly

**The hosted instructions say to follow the named skill from the client's skill
list or from `typo3_skill_lookup`.**

## Evidence

- On 2026-12-10, an interactive Claude Code listed all 15 skills of the hosted
  server through the Skills extension (`D-ANS-163`). Headless sessions and the
  Agent SDK list none.
- In the interactive run, `SKILL-13` loaded `typo3-core-patch-checkout`
  natively and read its references as resources. `SKILL-16` followed the
  instructions to `typo3_skill_lookup` and never used the listed skills.
- The two routes serve the same files. Only the instructions sent a session
  round the one its client already had.

## Decided

- The tool stays for clients without the extension. `D-DIS-038` still holds.
- `typo3_task_guide` stays first.
- The sentence replaces the old one at one character less. With the tools a
  hosted server leaves out, the text stays within the 2048 characters a client
  keeps.

## Wrong if

- A session with listed skills still loads through the tool.
- A session that loads natively stops calling `typo3_task_guide` first.
