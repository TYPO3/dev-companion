---
id: D-ANS-209
title: One changelog entry comes with its description and impact
date: 2026-12-17
status: open
coveredBy:
  - ChangelogLookupTest::oneEntryHasItsDescriptionAndImpact
---

# D-ANS-209 — One changelog entry comes with its description and impact

**Where `typo3_changelog_lookup` reaches one entry, it returns the Description
and Impact sections beside the Migration section.**

## Evidence

A session asked for Breaking-108055 by name. The answer had one migration
sentence, "Consider one or more of the alternatives outlined above". It did not
say which TypoScript properties the entry removes. The session read the
installed core for the rest. A replay on 2026-12-17 returned the same migration
and no description. The entry tags were present; the session read the top-level
`tags` field, which the answer fills only where the call names a tag.

## Decided

- The parsers of both sources read the Description and Impact sections with the
  helper that reads the Migration section.
- The answer returns them on one entry only, as `D-ANS-139` does for the
  migration. A sweep stays a list of titles.
- The text shows them in the order of the file: Description, Impact, Migration.

## Assumed

- Every changelog entry has its sections under the headings Description, Impact
  and Migration.
- A Description and an Impact are short enough to return whole on one entry.

## Wrong if

- A session that asked for one entry by name still reads the file for its
  description.
- An answer for one entry grows so long that a client cuts it.
