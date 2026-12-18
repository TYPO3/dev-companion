---
id: D-ANS-213
title: An official specification's recommendation is followed
date: 2026-12-18
status: open
coveredBy:
  - StdioServerTest::theSkillsExtensionListsEachWorkflowWithTheManifestAHostVerifiesAReadBy
---

# D-ANS-213 — An official specification's recommendation is followed

**Where an official specification of a protocol this server speaks recommends a
form, the server takes it. The skills therefore move to `skill://`.**

## Evidence

- The Skills extension of MCP, SEP-2640, has the status Final. A session read
  its overview and its specification in the ext-skills repository on 2026-12-18:
  - "Servers **SHOULD** use the `skill://` URI scheme", in the form
    `skill://<skill-path>/<file-path>`.
  - "The final segment of `<skill-path>` **MUST** equal the skill's `name`."
  - "A server **MAY** serve skills under another scheme."
- `D-ANS-163` kept `typo3://skill/` under the MAY. `D-SCO-010` renamed nothing
  until somebody allocates a scheme. The extension is that allocation for the
  skills.
- The client matrix of modelcontextprotocol.io lists four hosts with partial
  support for the extension on 2026-12-18. Claude Code shows none, and Codex is
  not in the matrix.

## Decided

- The maintainer decided on 2026-12-18: an official recommendation (SHOULD) is
  always the preferred form. A deviation under a MAY needs a reason that the
  specification does not already answer.
- A skill body is at `skill://<name>/SKILL.md`, and its files are at
  `skill://<name>/references/<file>`. `ResourceHandler` has the two forms. The
  relative links of a skill body resolve against them, as before.
- The move replaces `typo3://skill/` and keeps no alias. A client asks
  `resources/list` or `skills/list` for the URIs in every session.
- `typo3://guides` stays. No official specification recommends a scheme for it.
- The decisions before this one keep `typo3://skill` in their evidence, because
  that was the URI on their date.

## Wrong if

- A host that read `typo3://skill/` in an earlier session fails on the new URI.
- An official specification recommends a form that this server does not take,
  and no decision says why.
