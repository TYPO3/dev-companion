---
id: D-ANS-204
title: A refused job list keeps the pipeline and says what to read
date: 2026-12-17
status: open
dependsOn: [D-ANS-182]
coveredBy:
  - GerritTest::aRefusedJobListKeepsThePipelineAndSaysWhatToReadInstead
---

# D-ANS-204 — A refused job list keeps the pipeline and says what to read

**Where git.typo3.org refuses the job list, `ci` keeps the pipeline and its
state, and `failedJobsOwed` says to open the pipeline. Where the host answers
nothing, the same field says so.**

`ci` was null both where Verified did not reject and where the host did not
answer. A caller could not tell a refused read from a vote without a failure.

## Evidence

- `feedback/2026-12-17-170536-a-rejected-patch-set-answers-ci-null-without` read
  change 97304 at patch set 102, Verified-1 by core-ci. `ci` was null on the
  change and on every chain link.
- On 2026-12-17 an anonymous read of the pipeline list for the ref
  `main.97304.102` answered 200 with pipeline 116799, status `failed`. The job
  list of that pipeline, in the form `CoreCi` asks for, answered 403 with an
  HTML page.
- `CoreCi::failed()` returned null for both refusals and dropped the pipeline it
  had already read.

## Decided

- One field, `failedJobsOwed`, under the `<value>Owed` form of `D-ANS-191`. The
  schema requires it, and it is empty where the host answered.
- The server caches no refused job list, so the next call asks again.
- `null` keeps one meaning: Verified does not reject, or the read is a search.

## Assumed

- That the 403 is a refusal of anonymous reads of the job list and not of this
  server's agent. Nothing here could tell the two apart on that day.

## Wrong if

- A session with a Verified-1 still finds neither a failed job nor a
  `failedJobsOwed` in the answer.
- The job list answers again for an anonymous read. Then the jobs come back and
  the field stays empty, which is the intended outcome and needs no change.
