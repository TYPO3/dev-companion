---
id: R-AUD-001
title: Core, extension and site work are each served
status: tested
testedBy:
  - ScopeTest::aTopicWithAHintIsNotDeclined
  - ScopeTest::everyDescriptionOfTheServerNamesAllThreeAudiences
  - ScopeTest::noSurfaceClaimsTheCoreAlone
---

# R-AUD-001 — Core, extension and site work are each served

**An answer is right for the work the caller asks from: core contribution,
extension development or site development.**

The same person is often two of them in one checkout, because people develop
extensions inside site installations. Where knowledge applies only to core
contribution it says so. A core checklist handed to an extension author is a
wrong answer rather than a partial one.

## Tested by

- The two tests check the operative half. The scope fails the day the site
  developer's knowledge goes, and the day it puts project and extension work
  back outside what the server answers. The second checks the same sentence
  where it is prose rather than a list. That is a tool description, the readme,
  a hint, the instructions a client receives.
- [`R-AUD-005`](aud-005-an-answer-says-who-it-obliges.md) checks the marks, and
  the [scope group](../scope/readme.md) says how the tools that exist today meet
  the rest of it. None of them checks the principle as one sentence.
