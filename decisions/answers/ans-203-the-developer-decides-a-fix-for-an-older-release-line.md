---
id: D-ANS-203
title: The developer decides a fix for an older release line
date: 2026-12-15
status: open
coveredBy:
  - CommitMessageTest::aMaintainedLineFurtherBackSaysWhatItClaims
---

# D-ANS-203 — The developer decides a fix for an older release line

**A maintained line past its regular bug fixes takes only a fix that is critical
for security or for data consistency. A session asks the developer before it
names that line.**

[`D-ANS-073`](ans-073-what-can-take-a-patch-and-where-this-one-goes-are-two-readings.md)
let the author of the trailer judge the severity, and the author is often a
session. So a session put 13.4 into a trailer on its own judgement.

## Evidence

- `feedback/2026-12-15-115246-a-session-asks-the-developer-before-it-names` came
  in as pull request 45 from a core maintainer.
- Read on 2026-12-15, https://typo3.org/cms/roadmap says of the 11 and the 10
  LTS that each "will be fully supported for 1.5 years, and will be supported
  with security and critical fixes until" a date. So the two phases have a
  published source, and "priority bug fixes" was wider than it.
- Read the same day, `https://get.typo3.org/api/v1/major/13` gives
  `release_date` 2024-10-15, the day of 13.4.0. Eighteen months later is April
  2026, so 13.4 is in its second phase. The answer has no date for that change.
- The published pages say "critical" and do not name data consistency. That half
  comes from the maintainer alone.

## Decided

- `Release Targets` of the commit message page states the phases, their lengths
  and the two kinds of fix. The Gerrit workflow page gives the rule and points
  there.
- `older-release-line` stays a warning. It says whom to ask, because an older
  line in the trailer is correct where the developer decided it.
- `ReleaseLines::ordinary()` stays the reach. `release-lines.json` gets no date
  for the end of the first phase, because the two lines are the same answer
  today. The assumption of `D-ANS-073` about a period with two current lines
  covers the rest.

## Assumed

- That "the developer" is the person the session works for. A review of somebody
  else's patch has the author in that place.

## Wrong if

- A line is in its first 18 months and is not the one back from `main`. The
  warning then discourages a backport the phases allow.
- A merger reports a critical fix that missed the older line because a session
  had nobody to ask.
