---
id: D-DOC-075
title: The word "hold" stays out of the prose
date: 2026-12-05
status: open
coveredBy:
  - ProseTest::aSentenceIsFlaggedForWhatTheRulesReplace
---

# D-DOC-075 — The word "hold" stays out of the prose

**This repository does not write "hold" in any sense. A test checks a rule, a
file contains a value, and a statement is true on a version.**

The maintainer said on 2026-12-05 that "something holds something" was already
ruled out and still appears in the corpus. A sentence must first be clear to a
person.

## Evidence

- `D-DOC-070` gave "hold" two senses in the glossary: "is true on a version" and
  "a test fails when the rule breaks". The sweeps of 2026-11-27 replaced the
  other pictures and kept those two senses and "contains".
- A scan on 2026-12-05 over everything except `feedback/` and `scenarios/runs/`
  found 4,630 occurrences. 661 used a sense the glossary did not allow, such as
  "what holds it there" or "nothing holds this".
- 626 of those 661 lines were last changed before 2026-11-27. The sweep missed
  them, and no check reported them, because `bin/cli prose:check` did not list
  the word.
- A reader has to know the glossary to tell the allowed senses from the others.
  The allowed senses are therefore no clearer than the rest.

## Decided

- "Hold", "holds", "held" and "holding" take a plain word in every sense. A test
  "checks" a rule or "fails when" it breaks. A file "contains" or "has" a value.
  A statement "is true" on a version or "applies to" a scope.
- The glossary entry for the word goes, and `bin/cli prose:check` flags the word
  in a new sentence.
- A sweep on 2026-12-05 rewrote the corpus outside `feedback/` and
  `scenarios/runs/`, which are evidence. It also renamed the titles and the
  fields that contained the word.
- A status word stays out of what a person reads. The listings show no status,
  and the front matter keeps the data under plain names.

## Wrong if

- A plain word in its place makes a sentence less clear, for example where "is
  true on" reads worse than the old form.
- The word comes back in new prose although the check flags it.
