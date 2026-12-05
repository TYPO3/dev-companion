---
id: D-SKL-091
title: 'The frame elements render in belongs to the skill that covers them'
date: 2026-09-04
status: open
readings:
  - 2026-11-27
---

# D-SKL-091 — The frame elements render in belongs to the skill that covers them

**`typo3-content-element-development` covers the shared object every element
renders inside, and its description opens on both that and the single element.**

A session that rebuilt that frame read the first clause *build or refactor TYPO3
content elements* as "not this" and never opened the skill. The body agreed with
it: it says where to put one element's rendering and nothing about what that
rendering resolves into.

## Evidence

- `feedback/2026-09-04-053744`. `typo3_task_guide` named two skills and the
  session invoked neither. The session says what shut this one. The description
  frames *a* content element, and its task was the frame every element on the
  site shares. That is a `lib.contentElement` definition, a layout, a header
  partial, a `Generic` template and one core element's rendering definition.
- The read matches the body. Its rendering items are *put one element's
  rendering in a dedicated TypoScript file* and *keep the Fluid template under
  the project's content-element template root*. Its closing line is *this skill
  covers content-element architecture and implementation*. The frame is in none
  of it, so a wider description alone would have promised a section that is not
  there.
- The failure shape is on record twice already. `D-SKL-061` is the clause a
  description opens on that narrows everything after it. `D-SKL-076` is a body
  that covers two jobs while the description names one. This is the first of
  those, measured on a third skill.
- The other half of the session's report is a strength and reads as a boundary.
  The session ruled `typo3-extension-health` out in one read, against a user who
  had said not to ask. The clause was *the audit reports first; nothing is
  changed before the list is agreed*. A description precise enough for a correct
  refusal does its whole job (`D-FBK-018`).

## Decided

- **The frame is this skill's domain and not a new one.** The maintainer settled
  it on 2026-09-04 against a skill of its own and against a contract case alone.
  A skill that says where an element's rendering goes and is silent about what
  it goes into has a hole in its own domain. A new skill would have cost a
  baseline run and a permanent contract in every project on one session's
  evidence.
- **An edit rather than a new file, so no baseline run is bought** — `D-SKL-035`
  charges that to a new skill alone.
- The section is routing and method. What a removal needs stays in
  `sitepackage-fluid-styled-content`, which the section names by id. So the
  skill keeps no second copy of what a tool covers.
- `typo3_record_lookup` joins the skill's routings, between the rule lookup and
  the commit message guide. The inventory step reads what the site's content has
  rather than what its templates allow.
- The description names the frame without naming the extension that usually
  supplies it. The listing budget is 360 characters. The trigger words the
  session used, dependency, drops, supplying, have it without a package name a
  release of this server could not correct.

## Assumed

- That a session that reads the new first clause places a frame task inside it.
  Nothing measured that; the two entries above are the same inference on two
  other skills, each confirmed by a later session.
- That the four bullets are the order the work really goes in. They are the
  reporting session's own account of what it did, reordered so the inventory
  comes before the edit.

## Wrong if

- A session on single-element work now reads the frame section as required and
  spends the inventory step on a task that changes one template.
- A second session reports the same shut door, which would mean the opening
  clause is still read as the single element.
- The frame turns out to need the steps a removal needs in the body rather than
  behind a hint id. A session with the id in hand does not call it.
