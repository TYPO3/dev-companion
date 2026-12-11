---
id: D-SCO-020
title: A link to review is the core, and a stated core is core work
date: 2026-12-10
status: open
coveredBy:
  - ScopeTest::aLinkToReviewPlacesTheCoreAndNoPackage
  - ScopeTest::aStatedCoreRoutesToTheCoreSkills
---

# D-SCO-020 — A link to review is the core, and a stated core is core work

**A link to review.typo3.org or forge.typo3.org counts as its host. A call that
states `repository: core`, and that nothing else places, is core work.**

## Evidence

- Every Gerrit link has the path `Packages/TYPO3.CMS`. The extension marker
  `packages/` read it as a package.
- So a review of core patch 98396 with its link got `typo3-extension-health`.
  The core's review and patch skills never reached the brief.
- A core review whose words named no core marker got the same answer, even with
  `repository: core`. The stated value placed the scope but not the skills.

## Decided

- The scope reads only the host of a link to review or the tracker.
- A stated core counts as core work where the scope it places is the core.
- The installation alone still does not, so `D-SCO-002` keeps its weak offer.
- The review intent knows "please review", "review, please" and "to review". It
  also knows "review" followed by a link to review.

## Wrong if

- A link to review is quoted in extension work, and the brief turns to the core.
