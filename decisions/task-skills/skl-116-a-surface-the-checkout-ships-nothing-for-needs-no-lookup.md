---
id: D-SKL-116
title: A surface the checkout ships nothing for needs no lookup
date: 2026-12-10
status: open
coveredBy:
  - SkillTest::theBaseIsEstablishedBeforeTheCheckoutIsOpened
---

# D-SKL-116 — A surface the checkout ships nothing for needs no lookup

**`typo3-extension-health` marks a surface with no files not applicable. Its row
cites the file listing, and the session fetches no hint for it.**

## Evidence

- A hosted server on 2026-12-10. An audit of a sitepackage with four set files
  and no PHP, templates, labels or tests fetched 29 hints by id.
- The rule that an assessed row cites its lookup was the reason. The session
  used statements from about nine of them.
- `references/checklist.md` already said that a subsystem the package does not
  ship gets the answer not applicable. The report rule did not say it needs no
  lookup.

- A sonnet run after the change still fetched four initial-content hints first.
  Each surface entry said to fetch its ids "where it has none", meaning no paths.
  The entry now says that a surface without files needs no lookup, and names
  what each id is about.

## Decided

- The maintainer asked for it on 2026-12-10.
- An assessed row still cites its lookup.

## Wrong if

- A session marks a surface not applicable that has files, to skip its lookup.
