---
id: D-GUI-050
title: A task that ships the content names the distribution skill
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::aTaskThatShipsTheContentBriefsTheDistributionSkillFirst
---

# D-GUI-050 — A task that ships the content names the distribution skill

**`typo3_task_guide` matches the distribution-content intent strongly on the
words a task uses to ship a site's pages, and names its skill first.**

## Evidence

A session asked to ship the pages, content and images of an installation inside
its site package. The brief matched content-element strongly, on "content
elements", and distribution-content only weakly. The distribution-content
checklist was the part that helped the session. A replay on 2026-12-17 of the
task text without "elements" matched neither intent strongly.

## Decided

- "ship the pages", "ship content", "import on installation", "imported on
  installation", "Initialisation" and "data.xml" are strong matches of
  distribution-content. "data.xml" was a weak match before.
- Where a task also names content elements, both intents stay strong. The
  catalog order puts distribution-content first, and so its skill is first in
  `skills`.
- No new field lets one intent push another down. That concept has one caller so
  far.

## Assumed

- A session reads the first skill of the brief as the one for the task.

## Wrong if

- A session that ships a site's content follows the content-element skill rather
  than the distribution-content skill.
- A task about one content element matches distribution-content on one of the
  new words.
