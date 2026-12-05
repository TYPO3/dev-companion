---
id: D-KNW-191
title: The class of a query in an extension is a recommendation
date: 2026-12-05
status: open
coveredBy:
  - HintsTest::aTaskThatWritesAQueryIsToldWhichClassContainsIt
  - HintsTest::theQueryClassIsARecommendationTheAuditReviews
---

# D-KNW-191 — The class of a query in an extension is a recommendation

**`persistence-query-class` recommends a repository per table and a public query
method in an extension's own PHP. It states no rule, because the core queries
from many kinds of class.**

## Evidence

- `feedback/2026-10-30-074332` reports a private `findBy` method in a service on
  an update project. Two greenfield runs of 2026-10-29 split on the same
  question: one wrote a repository, the other built four query builders in a
  console command.
- No hint said which class contains a query. `frontend-records` said it for the
  route with no PHP, and `persistence-reading` says which rows come back.
- Read on 2026-12-05 against `.checkouts/12.4`, `13.4`, `14.3` and `main`. The
  core classes below `Classes/` that name `ConnectionPool` or `QueryBuilder`
  number 248, 265, 287 and 294. The file name ends in `Repository` for 32, 32,
  34 and 35 of them. `Controller` and `Service` follow close behind.
- Same read: of those repositories, 26, 29, 32 and 33 extend no class. On
  `12.4`, 132 of their 191 `find`, `get` and `count` methods are public and 1 is
  private. On `main`, 148 of 202 are public and 8 are private.
- Same read: 9, 13, 19 and 24 of those repositories get the `ConnectionPool`
  through the constructor. The others call `GeneralUtility::makeInstance()`.
- The feedback names no recorded run. The maintainer chose on 2026-12-05 to work
  the card without one.

## Decided

- The hint has `scope: "extension"`, because the layout of somebody's own
  `Classes/` is a convention rather than TYPO3. It says so in its own words.
- The hint says what a repository gives: one place per table, the restrictions
  set once, and a class a unit test replaces with a stub.
- The hint recommends constructor injection for the `ConnectionPool`, and states
  no share for it. The share changes from line to line.
- A query method is public. That is the one statement a review reports as a
  finding.
- Where an extension already keeps its queries elsewhere, the session follows
  that layout and tells the user.
- The hint lands in two places. Its vocabulary reaches a build task that writes
  a query, and the `Persistence` surface of the `audit` intent names it.

## Assumed

- That a session which writes a query names the query, the database or the class
  in its task text or its paths.

## Wrong if

- A recorded run writes a private query method after a brief that contained this
  hint. Then the words did not take.
- A run puts a query into a command or a controller of a new extension, and its
  brief had no `persistence-query-class`. Then the vocabulary misses the task
  text sessions write.
- A user objects to a repository the session proposed against an existing
  layout. Then the last statement needs to come first.
