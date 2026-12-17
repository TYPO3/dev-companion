---
id: D-SKL-135
title: A security finding can be proved without a change to the checkout
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aSecurityFindingCanBeProvedWithoutAChangeToTheCheckout
---

# D-SKL-135 — A security finding can be proved without a change to the checkout

**`typo3-extension-testing` has a reference for a functional test outside the
checkout that proves a security finding. The audit checklist names it.**

A review told to change nothing had the order to let a test settle the path,
and no way to do it.

## Evidence

- `feedback/2026-12-17-165930-no-skill-says-how-to-reproduce-a-security`
  (cloud feedback 127) wrote functional tests and fixtures outside the
  checkout. It ran them with the package's PHPUnit configuration and stored
  the payloads through DataHandler as a backend user without admin rights.
  `git status` stayed clean.
- `FunctionalTestCase` in the testing-framework checkouts 8, 9 and main on
  2026-12-17 has `setUpBackendUser()` and `importCSVDataSet()`. It writes its
  instance below `ORIGINAL_ROOT . 'typo3temp/var/tests'`.
- The TYPO3 Security Team accepts a proof on a running installation and no
  finding from code analysis alone, as `D-SKL-132` records.

## Decided

- The maintainer chose the testing skill for the recipe and a pointer from the
  audit checklist. The recipe is a test technique.
- The recipe says where the framework writes its instance. That path is in the
  build directory, which the checkout usually ignores.

## Assumed

- That PHPUnit runs a test file outside the configured test directories when
  the call names its path. No session here ran it.

## Wrong if

- A session follows the recipe and `git status` shows a file the recipe does
  not name.
