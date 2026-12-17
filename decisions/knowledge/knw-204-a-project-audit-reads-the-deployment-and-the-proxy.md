---
id: D-KNW-204
title: A project audit reads the deployment and the proxy
date: 2026-12-17
status: open
coveredBy:
  - HintsTest::aProjectAuditReadsTheDeploymentAndTheProxy
---

# D-KNW-204 — A project audit reads the deployment and the proxy

**The audit has a ninth surface, Deployment and automation, for a project. A new
hint `reverse-proxy` says which client address TYPO3 reads behind a proxy.**

All three Medium findings of one project audit lay outside the eight surfaces.

## Evidence

- `feedback/2026-12-17-165930-a-project-audit-has-no-surface-for-the` came from
  cloud feedback 103, and 112 and 136 report the same. Its findings were:
  - a workflow that commits `composer.lock`;
  - an entrypoint that runs `upgrade:run` without a dump;
  - `reverseProxyHeaderMultiValue` at `first` behind a CDN that appends;
  - old settings files with secrets in the history.
- `NormalizedParams` in the 12.4, 13.4, 14.3 and main checkouts on 2026-12-17
  reads the forwarded headers only where `REMOTE_ADDR` matches `reverseProxyIP`.
  `first` takes the leftmost entry of `X-Forwarded-For`, `last` the rightmost,
  and `none`, the default, neither.

## Decided

- The maintainer chose a surface of its own over a longer Security row. A lock
  file that a workflow commits is no security question.
- The surface names existing hints for the build, the upgrade and the
  environment, and the new proxy hint. An extension marks it not applicable.
- The proxy hint has no version bound. The logic is the same on every covered
  line.

## Assumed

- That a project keeps its CI, its container files and its settings in the
  repository the audit reads.

## Wrong if

- A project audit finds a deployment defect that none of the four hints helps to
  judge.
