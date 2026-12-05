---
id: R-ANS-002
title: 'The reason is in the data, not only in the text'
status: tested
testedBy:
  - CodeAgeTest::aCheckoutThatMovedAfterTheStartMakesEveryAnswerSaySo
  - CommitMessageGuideTest::theGuideTheDraftNamesIsInTheDataToo
  - HintsTest::anExtensionReviewBriefCarriesTheSurfacesOfTheChecklist
  - PackageSourcesTest::theNarrowingAMissComputesIsAField
  - ScopeTest::anUnanswerableLookupCarriesItsReasonInTheData
  - ScopeTest::theInstallationDiagnosticIsData
  - ToolContractTest::everyToolTheTextNamesStandsInTheData
---

# R-ANS-002 — The reason is in the data, not only in the text

**The reason a question got no answer is in the structured data, not only in the
text. `typo3_server_scope` carries the installation and console diagnostic as
data too.**

Nothing a caller needs in order to act lives in the text alone.

## From

A client that renders `structuredContent` and drops the text block; the agent
twice concluded an extension registered no icons and no labels (2026-07-29).
