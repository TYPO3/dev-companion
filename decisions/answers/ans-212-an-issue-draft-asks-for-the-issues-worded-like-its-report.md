---
id: D-ANS-212
title: An issue draft asks for the issues worded like its report
date: 2026-12-17
status: open
coveredBy:
  - IssueReportTest::theDuplicateSearchComparesTheWholeReport
---

# D-ANS-212 — An issue draft asks for the issues worded like its report

**Without `searchFor`, `typo3_issue_report_guide` sends the subject and the
description to Forger's similarity search. The Forge fallback keeps the subject
alone.**

## Evidence

A session drafted an issue and got ten possible duplicates that shared no
symptom word with it. The draft sent the subject alone as the query. Forger's
API description, read on 2026-12-17, says that a few words find any of them. It
says that a text of more than eight words finds the issues with the most similar
words, "as the duplicates do".

## Decided

- The maintainer chose on 2026-12-17 to use Forger's similarity search rather
  than to filter the hits here or to change Forger.
- `IssueProvider::similar()` takes the subject and the text. Forger searches
  both, cut at 2000 characters so the URL stays short enough. Forge needs every
  word in one issue, so it searches the subject alone.
- A `searchFor` the caller gives stays a search by those words.

## Assumed

- Forger keeps its similarity mode for a query of more than eight words.
- The first 2000 characters of a report contain enough of its words.

## Wrong if

- A draft still lists possible duplicates that share no symptom with the report.
- Forger answers a long query with an error or with no hit where a duplicate
  exists.
