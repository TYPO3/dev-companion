---
id: D-SKL-117
title: A finding without a returned rule says so
date: 2026-12-10
status: open
coveredBy:
  - SkillTest::theBaseIsEstablishedBeforeTheCheckoutIsOpened
---

# D-SKL-117 — A finding without a returned rule says so

**The report of `typo3-extension-health` has a Rule line for a finding no call
answered: `none returned`, with what supports the finding instead.**

## Evidence

- A hosted server on 2026-12-10. A security review had no rule behind four of
  its six findings.
- The skeleton gave no slot for that case. The session cited the audit brief for
  two of them, and the brief did not state either rule.
- Two earlier sessions reported the same gap for findings about deployment and
  outbound requests.

## Decided

- The maintainer asked for it on 2026-12-10.
- A finding a call did answer still cites that call.

## Wrong if

- Sessions write `none returned` for rules a lookup would have answered. They
  did not ask.
