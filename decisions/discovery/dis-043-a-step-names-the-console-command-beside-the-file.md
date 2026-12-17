---
id: D-DIS-043
title: A step names the console command beside the file
date: 2026-12-18
status: open
coveredBy:
  - SkillLookupTest::aStepWithAnAbsentRegistryToolNamesTheConsoleCommandThatPrintsIt
---

# D-DIS-043 — A step names the console command beside the file

**Where the console prints what an absent tool answers, the substitute names the
command beside the file, guarded by whether the console lists it.**

## Evidence

- `dev-companion-cloud#81`: a hosted session found `debug:backend:modules`
  through the console list and not through the answer. Cloud feedback 79 reports
  the same.
- The core checkouts on 2026-12-18:
  - `debug:backend:modules` is in `ext:backend` on 14.3 and main. Its commit is
    first in `v14.0.0`.
  - `configuration:show` is in `ext:lowlevel` on 14.3 and main. It is first in
    14.2, by `Feature-108815-CLICommandsForSystemConfiguration.rst`. Its
    `--type=active` prints the effective value.
  - `site:list` and `site:show` are in `ext:core` on 12.4, 13.4, 14.3 and main.
- 13.4 has neither of the first two commands.

## Decided

- The maintainer chose the file and the guarded command on 2026-12-18.
- This revises one bullet of `D-DIS-039`, "files rather than commands". The file
  stays first, because every checkout has it.
- The guard "where the console lists it" replaces a version number. The
  substitute does not know the target version, and the console list answers for
  the version and the packages together.
- `site:list` and `site:show` need no guard, because every covered major has
  them.

## Wrong if

- A covered major lists one of the commands with output that does not match the
  absent tool.
- A session runs a command its console does not list.
