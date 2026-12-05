---
id: R-KNW-025
title: 'The two site-local settings sources state their precedence'
status: tested
testedBy:
  - HintsTest::siteLocalSettingsSourcesAreAnsweredWithTheirPrecedence
---

# R-KNW-025 — The two site-local settings sources state their precedence

**The answer about the two site-local settings sources states their
precedence.**

`config/sites/<identifier>/settings.yaml` replaces the inline `settings:` block
of `config.yaml` rather than merges with it, and the backend editor persists to
the former.

## From

One setting added in the backend dropped every value a sitepackage seed
contained inline, in silence (2026-07-30).
