---
id: R-GUI-009
title: 'A hint a brief contains names the lookup it comes from'
status: tested
dependsOn: [D-GUI-007]
testedBy:
  - HintsTest::aBriefThatListedEverythingDoesNotSendTheCallerBackForMore
  - HintsTest::theHintsABriefListsNameTheLookupTheyCameFrom
---

# R-GUI-009 — A hint a brief contains names the lookup it comes from

**Where `typo3_task_guide` includes hints, it says they are
`typo3_hint_lookup`'s, and says whether it included all of them or the strongest
few.**

A guide that quotes another tool's corpus is the only place a reader can learn
whose the rule is. Without the sentence a report cites one of two wrong things.
It cites the tool that did not answer, which sends the next reader to an empty
call. Or it cites the guide, which is not where the rule lives. The brief must
give the second half for the same reason. A brief takes four per group of paths,
and a caller who reads that as the subsystem's conventions has stopped one call
short of them.

## From

The fifth recorded `REVIEW-03` run, which quoted `fluid-viewhelpers` and
`core-tests` as `typo3_hint_lookup` and never called it. The attribution was
correct, because `typo3_task_guide` had returned exactly those records, and the
reader could follow the citation nowhere (2026-08-03, `D-SKL-009`).

**Corrected on 2026-08-07.** The second half read "and that it carries the
strongest few of them", and the brief printed it whenever it included hints at
all. That included the case where it had included everything the lookup matched
and `omittedHints` was empty. The two then said opposite things in one payload.
The pointer sent the caller to a call with nothing behind it, which is what
`R-GUI-012` exists to stop. `feedback/2026-08-07-065259` is the measured case.
For its three Extbase persistence paths `typo3_hint_lookup` returns the same
three hints at limit 4, 8 and 20. So the sentence says which of the two the
brief did.
