---
id: D-GUI-046
title: A core brief names a hint for another repository and does not quote it
date: 2026-12-10
status: open
coveredBy:
  - ScenariosTest::aCoreBriefNamesAnExtensionHintAndDoesNotQuoteIt
---

# D-GUI-046 — A core brief names a hint for another repository and does not quote it

**In a group of core paths, a hint whose scope is a project or an extension is
named in `omittedHints` and not quoted. It is the mirror of `D-GUI-039`.**

## Evidence

- On 2026-12-10, the contract case `SKILL-13` fetched a change into a core
  checkout with `repository: core`.
- Its brief quoted `project-extension-tests` whole: DDEV and a copied
  `UnitTests.xml`. The debrief of the session filed it as wrong for a core
  checkout.
- The rerun of `SKILL-16` reported a project hint in its core brief as well:
  DDEV, `var/` and the document root.
- `bindingFirst()` ranked such a hint last. A free place still quoted it.

## Decided

- A core group quotes only hints for the core or for any repository.
- A hint left out this way stays in `omittedHints`, so nothing drops out
  (`D-KNW-007`).
- A group nothing placed keeps its order and quotes as before.

## Wrong if

- A core task needs a project or extension hint quoted to be done right.
