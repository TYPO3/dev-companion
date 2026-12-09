---
id: D-DOC-076
title: '"Rest on", "hand on" and "bear on" stay out of the prose'
date: 2026-12-09
status: open
coveredBy:
  - ProseTest::aSentenceIsFlaggedForWhatTheRulesReplace
---

# D-DOC-076 — "Rest on", "hand on" and "bear on" stay out of the prose

**This repository does not write "rest on", "hand on" or "bear on". A sentence
says "depends on", "assumes", "gives", "sends" or "applies to" instead.**

The maintainer read the heading "Say what a text you hand on rests on" on
2026-12-09 and said that nobody understands it. They called it a recurrent
defect and chose a sweep of the corpus over a check.

## Evidence

- A session wrote that heading into `skills/base.md` the same day, with the
  prose rules in front of it. `bin/cli prose:check` did not list it, because
  `Prose::VAGUE` did not name either phrase.
- The heading beside it read "Say what each finding rests on", and `AGENTS.md`
  itself wrote "every entry that rested on it". A session copies the style of
  the corpus it reads.
- A scan on 2026-12-09 found the three phrases and "leaves the session" in about
  230 files outside `feedback/` and `scenarios/runs/`. Most of them were below
  `decisions/`.
- The git log has about ten earlier sweeps for plain words. Each one removed the
  words it named and left these.

## Decided

- The sweep rewrote about 255 sentences in 200 files to the literal meaning of
  each. Two decision titles changed with it, `D-ANS-115` and `D-ANS-124`.
- `feedback/` and `scenarios/runs/` stay as they are. A report and a recorded
  run are evidence. A quotation and a code block stay too.
- `Prose::VAGUE` names the three phrases. So the first section of
  `bin/cli prose:check` lists a new sentence that has one.
- "In hand on a branch" and "by hand on a day" are not the phrase, and the check
  passes over them.
- The front matter key `restsOn` of a requirement is `dependsOn` now. The
  maintainer said the same day that the key was not clear either. The method
  `restingOn()` is `checkedBy()`.
- Not swept: "sits in", "stands on", "lands in" and "reaches". Each has a
  literal sense of place in most sentences, and a scan counted about 1,300.

## Assumed

- That a corpus without these phrases gives a session nothing to copy them from.

## Wrong if

- A new heading or title appears that a reader cannot explain, and it uses a
  picture this list does not name. Then a word list does not stop the defect,
  and a reader has to check each new heading before the commit.
- The maintainer names "sits", "stands", "lands" or "reaches" as the same
  defect. Then the sweep stopped short.
