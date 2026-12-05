---
id: R-SCO-004
title: "The backend CSS conventions are named as the backend's"
status: tested
testedBy:
  - HintsTest::aFrontendThemeIsNotAnsweredWithTheBackendsOwnCssConventions
  - HintsTest::aPhpClassNameThatCarriesTheWordScssIsStillPhp
  - HintsTest::stylingABackendModuleStillReachesTheBackendCssHints
  - ScopeTest::aCoreContributorOnFrontendLosesTheBackendUiSections
  - ScopeTest::theNoticeNamesTheWordsThatBringTheBackendUiSectionsBack
---

# R-SCO-004 — The backend CSS conventions are named as the backend's

**An answer names the backend CSS conventions as what they are: the backend
interface's.**

They do not match a frontend theme, nor a PHP file whose name merely contains
"scss". Every answer names them `Backend CSS` and `Backend TypeScript`. Where a
task names the frontend, the answer withholds them with the reason rather than
applies them.

## From

Four confidently inverted hints for a Bootstrap 5 frontend theme (2026-07-29).
