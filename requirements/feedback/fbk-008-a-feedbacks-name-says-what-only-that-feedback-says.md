---
id: R-FBK-008
title: "A feedback's name says what only that feedback says"
status: tested
testedBy:
  - FeedbackTest::notesThatOpenAlikeAreNamedAfterWhatTellsThemApart
---

# R-FBK-008 — A feedback's name says what only that feedback says

**The filename of a recorded feedback comes from the first words of the
observation that tell it apart from the feedback already in the directory.**

A session files one feedback per subject and files them in one breath. So they
open on the sentence that says which session this is. That sentence is longer
than the 48 characters a name has room for. Seventeen feedback then carry the
same name to the character and differ by their timestamp. That is the one thing
about a feedback nobody looks for, while they are about seventeen different
things.

The name is what a listing shows, what a `serves:` key in
[todo/](../../todo/readme.md) names, and what a commit that closes one says it
closed. It has to identify the feedback in all three. The first feedback of a
series is the only one that cannot: nothing yet says it is a series.

## From

25 of 56 open feedback on 2026-08-01 carried one of three names, 17 of them
`debrief-of-the-typo3-14-testimonials-session`. The feedback recorded before
that day got new names by the same rule.
