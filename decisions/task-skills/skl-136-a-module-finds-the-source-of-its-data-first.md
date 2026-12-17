---
id: D-SKL-136
title: A module finds the source of its data first
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aModuleFindsTheSourceOfItsDataFirst
---

# D-SKL-136 — A module finds the source of its data first

**`typo3-backend-module-development` has the session find the table, repository
or service a module reads before the first file, and stop where it is absent.**

Section 2 read "what data it keeps" as the module's own state and never asked
where the listed data comes from.

## Evidence

- `feedback/2026-12-17-165930-the-module-skill-never-asks-whether-the-data`
  (cloud feedback 96) was to add a module that lists imported records to a
  sitepackage. The package had one site set and public assets: no class, no
  table, no importer. The session found that out by itself.

## Decided

- The maintainer chose a fifth point with a stop over a reworded fourth one. A
  session that builds a module on an absent source builds an empty frame.
- The session asks rather than builds the source. The source can live in
  another package.

## Assumed

- That `git ls-files` and a search find a table or a service the checkout
  declares.

## Wrong if

- A session stops for a source that a dependency of the package provides.
