---
id: D-KNW-200
title: The core reads a set's constants file and keeps an undeclared setting
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::theCoreReadsASetsConstantsFileAndKeepsAnUndeclaredSetting
---

# D-KNW-200 — The core reads a set's constants file and keeps an undeclared setting

**`site-sets` says that the core reads a set's `constants.typoscript`, and
`site-set-settings` says that an undeclared key in `settings.yaml` stays.**

`site-set-settings` called `constants.typoscript` the mistake to avoid, and
`site-sets` listed the files of a set without it. A reader concluded that the
core ignores the file.

## Evidence

- `feedback/2026-12-17-165930-site-sets-does-not-say-whether-a-set-s` came from
  an audit of a sitepackage whose set ships `constants.typoscript`. Cloud
  feedback 90 and 156 report the same.
- `SysTemplateTreeBuilder::handleSetInclude()` in the 13.4, 14.3 and main
  checkouts on 2026-12-17 loads `<type>.typoscript` from each set path, for the
  type `constants` and for `setup`. The site settings follow as constants after
  the sets. 12.4 has no sets.
- `SiteSettingsProvider::getProvidedSettings()` on the same three lines flattens
  a key with no definition to a dotted key, with no definition.
  `SettingsFactory::resolveSettings()` checks a type only where a definition
  exists, and skips a declared value that fails it.

## Decided

- One statement in each hint, since 13. The behaviour is the same on 13.4, 14.3
  and main.
- `site-set-settings` keeps its advice against `constants.typoscript` in new
  code. The new statement says what the core does, and the advice says what to
  write.

## Assumed

- That a session which audits a set asks `site-sets` or `site-set-settings`.

## Wrong if

- A covered line stops the read of a set's `constants.typoscript`, or drops an
  undeclared key.
