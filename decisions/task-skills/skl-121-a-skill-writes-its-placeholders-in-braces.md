---
id: D-SKL-121
title: A skill writes its placeholders in braces
date: 2026-12-11
status: open
coveredBy:
  - SkillTest::aSkillWritesItsPlaceholdersInBraces
---

# D-SKL-121 — A skill writes its placeholders in braces

**A placeholder in a skill is `{change number}`, not `<change number>`. A tag
the text names as a tag, such as `<html>` or `<f:asset.css>`, stays.**

## Evidence

- On 2026-12-10, the interactive runs of `SKILL-13` loaded
  `typo3-core-patch-checkout` natively. The body the session read had
  `review/&lt;change number&gt;`. Feedback 213 filed it as a defect.
- The server serves a plain `<`. A `resources/read` on the host returned
  `review/<change number>`, so Claude Code escapes the body it injects.
- Headless sessions load through `typo3_skill_lookup` and saw no escape.

## Decided

- 177 placeholders in 15 files moved to braces. Most sit in the report
  templates.
- Braces, because upper case collides with git's `HEAD` in
  `git diff {base}...{head}`.
- Hints and tool answers keep their form. Claude Code escapes only a skill body.

## Wrong if

- Claude Code no longer escapes a server skill's body.
- A host escapes braces.
