---
id: D-ANS-214
title: A brief keeps its hints whole for a task that writes
date: 2026-12-18
status: open
coveredBy: []
---

# D-ANS-214 — A brief keeps its hints whole for a task that writes

**`typo3_task_guide` gets no switch for a concise answer. A session that got the
first statements of each hint fetched the rest at once.**

## Evidence

Two sessions of `claude-opus-5-5` on 2026-12-18 built the same backend module in
two copies of `E-SITE` 14.3. No installation ran, and neither had a shell. One
got the brief through `bin/cli tools:proxy --without=statements`, which keeps
three statements of each hint.

| Session | Brief   | First hint lookup | Calls | Input tokens | Cost  |
| ------- | ------- | ----------------- | ----- | ------------ | ----- |
| whole   | 34.2 KB | 12.5 KB           | 69    | 789,155      | $1.87 |
| concise | 19.9 KB | 28.5 KB           | 61    | 774,031      | $1.70 |

- The cut left 40 statements of four hints out. The concise session fetched all
  four by id in its first lookup, beside four other hints.
- So the brief and that lookup came to 48.5 KB, against 46.6 KB for the whole
  session. No extra call came of it, because both sessions made that lookup.
- The concise session cost less all the same. The whole session made six more
  file searches and four more reads of files, which the cut does not explain.

## Decided

- No switch. The card allowed one only where the concise session costs less. It
  did, but the cut was not the reason.
- A review keeps its cut (`D-GUI-041`). It reads a hint to find a surface, and a
  task that writes needs every rule.
- The mode stays in `tools:proxy`, so a later session can repeat the pair.

## Assumed

- That one pair shows the behaviour. It cannot show a difference of 2 percent in
  tokens, which two runs of one kind can have too.
- That `typo3_project_describe` and `typo3_test_run_guide` behave the same.
  Nobody measured them.

## Wrong if

- Several pairs show a concise session that leaves the cut statements out and
  meets the same conventions.
- A client truncates a whole brief.
