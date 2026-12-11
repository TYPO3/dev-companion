---
id: D-DIS-041
title: The brief names the skill list as the first way in
date: 2026-12-11
status: open
coveredBy:
  - SkillLookupTest::theBriefNamesTheSkillListAsTheFirstWayIn
---

# D-DIS-041 — The brief names the skill list as the first way in

**The `skillsOwed` line says to load each owed skill now. It names the skill
list first, and the server prefix the list may show.**

## Evidence

- On 2026-12-11, the interactive `SKILL-16` listed all skills of the hosted
  server. Its brief owed `typo3-core-patch-checkout`, `-review` and
  `-development`. It loaded none of them, natively or through the tool.
  Feedback 233 says the owed skills got lost in a long brief.
- The line said "where this project has them installed". A skill a server
  lists is not installed in the project. It also said "Load both" and "the
  second skill" over three names.
- `D-DIS-040`'s "wrong if" fired on the run of 2026-12-10: a session with
  listed skills loaded through the tool.

## Decided

- Both lines say "Load it now, before the next step" or "Load each now",
  then the skill list, then `typo3_skill_lookup`, then the resource.
- Claude Code lists a server skill as `typo3-dev-companion:{id}`. The line says
  that the name may carry the server name as a prefix.
- The `base=false` note covers each skill after the first.

## Wrong if

- A session with listed skills still loads none, or loads through the tool.
