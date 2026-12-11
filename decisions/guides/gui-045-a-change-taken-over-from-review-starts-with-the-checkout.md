---
id: D-GUI-045
title: A change taken over from review starts with the checkout
date: 2026-12-10
status: open
coveredBy:
  - ScenariosTest::aChangeTakenOverFromReviewStartsWithTheCheckout
  - ScenariosTest::aTerseSummaryStillNamesTheReviewAndThePatch
---

# D-GUI-045 — A change taken over from review starts with the checkout

**A task that takes over a change from review names
`typo3-core-patch-checkout` first. The patch workflow follows it.**

## Evidence

- On 2026-12-10, the contract case `SKILL-16` asked to finish patch 98396 and
  make it current on main.
- Its brief named no checkout skill. The session fetched the change with its own
  commands.
- "Take over the change" matched no intent at all.
- The rerun of `SKILL-16` on 2026-12-10 sent the guide its own summary:
  "Finish patch 98396 …; write Forge issue, review, rebase on main". No
  phrase matched. The brief still named the patch skill first, and the session
  skipped it. Its description read "write and push", and the session finished
  a patch.

## Decided

- The checkout intent matches "take over", "current on main" and "pick up the
  change", with their kin.
- The patch intent matches "take over the change" and "continue it", because
  the caller writes on the change after the checkout.
- The terse words of a summary count too: "finish patch" and "review" as an
  item of a list. "Rebase on main" offers the checkout and does not state it,
  because a patch in the checkout is rebased where it is.
- The instructions describe the patch skill as "write, finish and push".

## Wrong if

- A caller who only reads the change gets the patch workflow.
