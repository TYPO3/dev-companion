---
id: D-GUI-055
title: A security review quotes the hints of its surface whole
date: 2026-12-18
status: open
coveredBy:
  - ScopeTest::aSecurityReviewQuotesTheHintsOfItsSurfaceWhole
---

# D-GUI-055 — A security review quotes the hints of its surface whole

**A review whose task names security quotes the hints of the Security surface
first and whole. Every other hint in it stays cut, as `D-GUI-041` says.**

## Evidence

- `dev-companion-cloud#126`: a security-only review of a theme extension got
  `security-sinks` cut to three of its statements. The session fetched it again
  whole. The brief also quoted hints on page variables and ViewHelpers, which
  the words of the task reached.
- A replay on 2026-12-18 gave the same: `security-sinks` with three statements
  and ten left. `authentication-permissions` was not in the brief.
- Step 4 of `typo3-extension-health` already reads only the surfaces a focused
  request names. The surface list names every id with its title (`D-SKL-116`).
  Cloud feedback 146 and 139 asked for that list.

## Decided

- `TaskGuide` takes a review as focused on security where its task has the word
  "security". The hints of the audit intent's Security surface then lead the
  brief.
- `TaskGuide` marks those hints `whole`, and `MatchedHints` quotes them whole in
  the text and in the data.
- Only the Security surface has this rule. No session has reported the same cut
  for another surface, and "quality" or "rendering" appear in tasks that are not
  focused on them.

## Wrong if

- A security review misses a finding because a hint the matcher reached on the
  task words no longer has a place in the brief.
