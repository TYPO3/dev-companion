---
id: D-ANS-207
title: A tag sweep is told to ask for each shipped file by name
date: 2026-12-17
status: open
coveredBy:
  - ChangelogLookupTest::aTagSweepIsToldToAskForEachShippedFileByName
---

# D-ANS-207 — A tag sweep is told to ask for each shipped file by name

**The `tags` parameter of `typo3_changelog_lookup` and the sitepackage skill
tell a sweep to query each file the package ships by its name.**

A sweep by file-kind tags left out the one deprecation a sitepackage without
PHP was subject to.

## Evidence

- `feedback/2026-12-17-165930-a-deprecation-sweep-without-php-api-entries`
  (cloud feedback 108) swept major 14 with the file-kind tags and without
  `PHP-API`. `Deprecation-108345` on `ext_emconf.php` was not among the
  entries.
- The entry in the 14.3 and main checkouts on 2026-12-17 has the tags
  `ext:core` and `NotScanned` only. The feedback blamed `PHP-API`, and the tag
  filter is what drops it.
- A replay on 2026-12-17: the tag sweep returns 11 entries without it. The
  query `ext_emconf.php` with version 14 and type deprecation returns it alone.

## Decided

- The tool and the skill name a query per shipped file. A tag list cannot
  reach an entry that has no file-kind tag.
- `extension-manifest` names the query that reaches the entry. A hint names no
  changelog file, because that name is true on one branch only.

## Assumed

- That a package ships few enough files for one query each.

## Wrong if

- A sweep that follows the skill still misses an entry about a file the
  package ships.
