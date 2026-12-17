---
id: D-ANS-211
title: The documentation answer names each query without a result
date: 2026-12-17
status: open
coveredBy:
  - DocumentationTest::aQueryWithoutAResultIsNamed
---

# D-ANS-211 — The documentation answer names each query without a result

**`typo3_documentation_lookup` says which query each result answers, and lists
every query without a result in `unansweredQueries`, with the reason.**

## Evidence

An audit sent five queries for the site language keys in one call and got four
results. The answer did not say which query had none. A replay on 2026-12-17
answered the same way. The feedback also asked to index the keys as declared
names. The replay showed that the index already has them. On 12.4, `iso-639-1`
and `typo3Language` each reach their own `confval` on the page for added
languages. On 13.4 the manual and the core no longer have `iso-639-1`, so a miss
there is the true answer.

## Decided

- Every result has `query`, the query it answers best. It is empty in page mode.
- `unansweredQueries` lists every query no result answers. The reason is
  `no-match` where nothing matched, and `outranked` where its pages answer
  another query or fall past the limit.
- The answer keeps one list of results. The change adds fields and renames
  nothing.

## Assumed

- A caller that sends several queries reads one result list and wants to know
  which query came back empty.

## Wrong if

- A session still cannot tell which of its queries had no result.
- A caller reads `outranked` as "the manual has nothing" and stops there.
