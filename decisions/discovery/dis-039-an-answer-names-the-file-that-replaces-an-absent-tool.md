---
id: D-DIS-039
title: An answer names the file that replaces an absent tool
date: 2026-12-10
status: open
coveredBy:
  - SkillLookupTest::anAnswerThatNamesAnAbsentToolNamesTheFileThatReplacesIt
---

# D-DIS-039 — An answer names the file that replaces an absent tool

**An answer that names an absent tool gets a notice in front. It names the file
in the checkout that gives the same fact.**

## Evidence

- A hosted server on 2026-12-10, 6 sessions with `D-DIS-038` in place. Three
  feedbacks said the same thing. The skill, `base.md`, a guide and a hint name
  `typo3_backend_module_lookup` and the describe tools as the way to a fact.
  Each session had to find the replacement itself.
- The note of `D-DIS-038` in front of a skill said that such tools are absent.
  It named no replacement per tool.
- One session got two skills and read `base.md` twice. `base=false` on
  `typo3_skill_lookup` leaves it out, and the brief says so where it names two.

## Decided

- The maintainer asked for both on 2026-12-10.
- Files rather than commands, until `D-DIS-043` added a command beside the file.
  A file is there in every checkout. A command depends on the version and the
  packages installed.
- The replacements stand in `knowledge/server-scope.json`, one per tool, beside
  the other texts for a server outside any repository.
- A skill says it in the step itself, where the absent tool first stands in each
  file. Three more sessions on 2026-12-10 asked for that rather than a list in
  front of the skill. The list stays for every other answer.

## Wrong if

- A session still reports a step with an absent tool and no replacement.
- A replacement file does not have the fact on a covered major.
