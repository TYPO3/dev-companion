---
id: D-SKL-127
title: A technical cause is not a judgement
date: 2026-12-16
status: open
coveredBy:
  - SkillTest::aReportIsJudgedFromTheSideOfThePersonItAffects
---

# D-SKL-127 — A technical cause is not a judgement

**The affected person's answer to "this is new" settles bugfix or feature. A
technical cause, a new table and an earlier closure settle other questions.**

## Evidence

- On 2026-12-16, the maintainer named the test. Somebody who hears a repair
  announced as a feature asks whether it was not always there and only broken.
- The same day, a session read the tracker for one such defect. Reports of it
  went back many years. Maintainers closed several with the technical cause as
  the reason, and the defect stayed.
- The maintainer read those reports as proof that people do not understand the
  behavior. A thing that was always broken is no feature because it works now.
- A reviewer called the repair a feature because it adds a table and a setting.
  Both are reasons for a changelog entry. That is the **Wrong if** of
  `D-SKL-126`, and the maintainer confirmed the rule against it.
- The triage checklist accepted "Not a defect" with a written source and did not
  ask what the interface offered the reporter.

## Decided

- `core/contribution/commit-messages` has the test beside the three keywords. It
  keeps the keyword, the backport and the changelog entry apart.
- The limit is what the version offers. Without it, each wish becomes a defect.
- The triage checklist asks for the judgement under "Not a defect", because that
  verdict ends an issue.
- The page names no single case. The maintainer wants the judgement each time
  and not a precedent to copy.

## Wrong if

- A session calls each unmet expectation a bugfix.
- A triage still ends an issue with a technical cause alone.
- The core team settles on the size or the means of a change as the criterion.
