---
id: D-SKL-137
title: The pinned versions surface names a source for each kind of pin
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::thePinnedVersionsSurfaceNamesASourceForEachKindOfPin
---

# D-SKL-137 — The pinned versions surface names a source for each kind of pin

**The health checklist names where the current release of each kind of pin comes
from. A pin no call answers is unassessed and needs network access.**

## Evidence

An audit read the Pinned versions surface, which asks for the release current on
the day. Its two hints know no release. The client denied the session's calls to
Packagist and the GitHub API, and the session never tried `typo3_ter_lookup` for
a third-party extension. The surface stayed unassessed without a reason. Two
more cloud feedbacks report the same gap.

## Decided

- A TYPO3 extension takes `typo3_ter_lookup` with `extension`. That call goes
  through this server, so a client that refuses the shell's network still gets
  an answer.
- A Composer package takes `composer outdated --direct`, and an npm package
  takes `npm outdated`.
- Node, an action and a container image take the registry or the repository that
  publishes them. No tool here answers for those.
- Where no call answers, the report marks the pin unassessed and names network
  access as the reason.

## Assumed

- `composer outdated` and `npm outdated` reach the registry when the client
  allows the shell's network.

## Wrong if

- An audit still leaves a pinned extension unassessed while `typo3_ter_lookup`
  answers for it.
- A client refuses `composer outdated` as often as it refuses `curl`, so the
  Composer pins stay unassessed in most audits.
