---
id: D-GUI-058
title: A diagnosis says why no skill is responsible for it
date: 2026-12-18
status: open
coveredBy:
  - HintsTest::aDiagnosisSaysWhyNoSkillIsResponsibleAndStartsAtTheFailingRequest
---

# D-GUI-058 — A diagnosis says why no skill is responsible for it

**A diagnosis brief says in `skillsOwed` why no skill is responsible for the
work. Its checklist starts at the request that fails.**

## Evidence

- `dev-companion-cloud#76`: a diagnosis for a project answered `skills: []` and
  an empty `skillsOwed`. The session read that as "no workflow applies", while
  its own installation was stopped and empty. The user had not said which page
  failed, and the failing installation was a remote one.
- A replay on 2026-12-18 gave the same empty fields. The checklist started at
  what the installation is.
- The diagnosis intent already names `typo3-development-installation` in its
  last item, for a cause in the installation itself.

## Decided

- `skillsOwed` says that the fix is the next task, and that its brief names a
  skill. Outside the core it adds that `typo3-development-installation` brings
  up an installation where none shows the symptom. That skill covers extensions,
  sitepackages and projects, not the core.
- The second item asks for the URL, the login state and what the response
  showed. It says what to ask the owner of a remote installation for.
- The feedback also asked for a hint that a brief refers to as a field with its
  trigger, such as a "Reason:" line. No field: the brief already names a lookup
  with the words of the symptom, twice. With the 403 line "ID was not an
  accessible page", that lookup reaches `page-not-found-within-a-site`, which
  explains the line. The line is now a trigger of that hint, verified on all
  four checkouts.

## Wrong if

- A session starts an installation for a symptom that only the remote one shows.
