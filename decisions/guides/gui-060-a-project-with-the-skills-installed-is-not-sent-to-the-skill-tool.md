---
id: D-GUI-060
title: A project with the skills installed is not sent to the skill tool
date: 2026-12-18
status: open
coveredBy:
  - ScopeTest::aProjectWithTheSkillsInstalledIsNotSentToTheSkillTool
---

# D-GUI-060 — A project with the skills installed is not sent to the skill tool

**Where `install` recorded skills in the project the server started in, a brief
names neither `typo3_skill_lookup` in `nextTools` nor the tool in
`skillsOwed`.**

## Evidence

- The branch for the hosted server came to `main` on 2026-12-18. With it,
  `D-GUI-044` put `typo3_skill_lookup` first in `nextTools` for every brief that
  names a skill. A brief in a project with the skills installed named the tool
  as the first call. Only a clause told the session to skip it.
- `Installer::absent()` already reads the record `install` writes. So the server
  knows the answer that the clause left to the model.

## Decided

- The maintainer chose on 2026-12-18 to keep the tool on everywhere. A brief in
  a project with installed skills names it nowhere. A client that cannot read
  resources, such as Codex, still has the tool.
- The condition is the install record, not the start outside a repository. A
  repository without installed skills has them in its skill list only where the
  client lists the server's skills, so the tool stays named there.
- The line in `skillsOwed` keeps the skill list and the `skill://` resource as
  the two ways in.

## Wrong if

- A session in a project with the skills installed does not load the skill. The
  brief then has no call left that would load it.
