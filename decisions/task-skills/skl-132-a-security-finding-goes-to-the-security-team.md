---
id: D-SKL-132
title: A security finding goes to the security team
date: 2026-12-17
status: open
coveredBy:
  - SkillTest::aSecurityFindingGoesToTheSecurityTeamAndALoginBoundsItsSeverity
---

# D-SKL-132 — A security finding goes to the security team

**An audit that proves a security gap in published code names the TYPO3
Security Team as the recipient. A backend login caps the severity as that team
scopes it.**

The report reference called the report markdown for an issue, a ticket or a
chat, and said nothing about a gap other installations share.

## Evidence

- `feedback/2026-12-17-165930-the-audit-report-says-nothing-about-disclosure`
  (cloud feedback 128) ended a security review of a third-party extension with
  working exploits.
- The security team's pages on typo3.community, read on 2026-12-17, name
  security@typo3.org for the core and for extensions. They ask a reporter to
  tell nobody first, the author included. They accept a proof on a running
  default installation and no finding from code analysis alone.
- The same pages scope a backend-only gap in an extension to privilege
  escalation, code execution, SQL injection and an authentication bypass.
  Cross-site scripting by an editor and a gap that needs admin rights are out.

## Decided

- The maintainer chose a paragraph on the recipient over one sentence. A
  reporter who skips the proof or tells the author breaks the team's rules.
- The maintainer chose the team's line for the rubric. A backend-only finding
  outside the four cases is Medium at most, and one that needs admin is Low.

## Assumed

- That the team's scope also fits a finding in a project's own code.

## Wrong if

- The security team changes its address or its scope for a backend login.
