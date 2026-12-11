---
id: D-KNW-193
title: A CKEditor task is TypeScript work
date: 2026-12-10
status: open
coveredBy:
  - ScenariosTest::aCkeditorPatchIsTypeScriptWork
---

# D-KNW-193 — A CKEditor task is TypeScript work

**The words `ckeditor` and `dom` place a task in the TypeScript domain.**

## Evidence

- On 2026-12-10, the session of `SKILL-16` sent "Finish patch 98396: Keep the
  CKEditor 5 instance alive across DOM moves" and no paths.
- The patch changes TypeScript only. No word named a language, so the domain
  fell back to `php`.
- The brief named `unit`, `functional` and `checkIntegrityPhp`. The session took
  `unitJavascript`, `lintTypescript` and `build` from the checkout instead, and
  filed the brief as wrong.
- The core's CKEditor integration is `Build/Sources/TypeScript/rte-ckeditor`. Its
  YAML presets are configuration that a path ending in `.yaml` still places in
  PHP.

## Decided

- `ckeditor` and `dom` are TypeScript keywords.
- Both are whole words, so `domain` does not match.

## Wrong if

- A task about a CKEditor preset without a path loses the PHP checks it needs.
