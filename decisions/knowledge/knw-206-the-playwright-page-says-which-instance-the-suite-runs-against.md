---
id: D-KNW-206
title: The Playwright page says which instance the suite runs against
date: 2026-12-17
status: open
coveredBy:
  - KnowledgeTest::aBrowserSuiteFindsTheInstanceItRunsAgainst
---

# D-KNW-206 — The Playwright page says which instance the suite runs against

**`project/testing/playwright` says how CI builds a test instance, why the
development checkout must not run `typo3 setup`, and how DDEV keeps the test
data apart.**

## Evidence

A session added Playwright to a project with DDEV and CI, and the instance was
the largest part of the work. A read of `SetupCommand` and `SetupService` on
12.4, 13.4 and 14.3 on 2026-12-17 found:

- `prepareSystemSettings()` throws on an existing `settings.php` without
  `--force`. With `--force` it deletes the file and writes it again from the
  factory configuration, with a new encryption key.
- `setup` refuses a database that already has tables.
- `setup` reads the `TYPO3_DB_*` and `TYPO3_SETUP_ADMIN_*` variables.

The DDEV documentation, read the same day, gives `--database` for
`ddev import-db` and `ddev export-db`. An import creates the database and gives
the `db` user access.

## Decided

- The maintainer chose on 2026-12-17 to write the part the code and the DDEV
  documentation settle, and to leave the rest open.
- The session reported that `extension:setup` cannot create the schema in an
  empty database. `PackageSetup` asks for `create_table` as well, so the page
  does not state the claim. `T-261217-da35` keeps the run that settles it.

## Assumed

- A CI job runs in a checkout whose `settings.php` it may replace.

## Wrong if

- A run shows that `extension:setup` creates no table in an empty database.
- A session that follows the page still overwrites its development
  configuration.

## Since then

The first **Wrong if** fired on 2026-12-18. `extension:setup` on an empty SQLite
database stopped at the missing table `be_users` on 12.4, 13.4, 14.3 and main.
`SetupExtensionsCommand` starts the backend user before it sets up a package. No
run covered MariaDB, where the same code runs first.

The same day one installation served two SQLite databases by host name on all
four, with a `base` of `/`. The page gives that switch with `dbname`.
