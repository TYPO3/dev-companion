---
id: D-GUI-053
title: An intent check runs where its suite reads the paths
date: 2026-12-18
status: open
coveredBy:
  - HintsTest::aCheckOfAnIntentRunsWhereItsSuiteReadsTheDomainOfThePaths
---

# D-GUI-053 — An intent check runs where its suite reads the paths

**Where the paths place the domains, a brief drops a check of the whole change
whose suite declares only other domains.**

## Evidence

- `dev-companion-cloud#253`: a TypeScript-only core patch below
  `Build/Sources/TypeScript/rte-ckeditor` got `runTests.sh -s cgl -n` among its
  checks. The submission intent names that check for every patch.
- `cgl` runs php-cs-fixer with `Build/php-cs-fixer/config.php` on 12.4, 13.4,
  14.3 and main. `knowledge/test-suite-hints.json` gives it the domain `php`.
- The same brief listed `e2e` and `e2e-prepare`, and the entries for icons and
  labels. Those stay:
  - The two e2e suites declare `typescript`, and the editor has browser tests.
  - `rte-ckeditor/plugin/typo3-link.ts` on main uses an icon. The backend
    TypeScript reads labels too.

## Decided

- `checksReadTheChange` in `knowledge/task-intents.json` marks an intent whose
  checks read the whole change. Patch submission is the one intent with it. The
  other intents name checks for the files they write. The changelog intent names
  `checkRst` for an entry that is not among the paths yet.
- A check stays where no suite declares domains for it, or where its domains
  meet the domains of the brief.
- The filter applies only where the call names paths. Without paths the domains
  come from the words of the task, and a missing word would drop a check.

## Wrong if

- A suite reads files of a domain it does not declare, so the brief drops a
  check the change needs.
