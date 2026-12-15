---
id: D-KNW-192
title: A protected member of an ordinary core class needs no changelog entry
date: 2026-12-15
status: open
coveredBy:
  - CommitMessageTest::theAssumedClassificationExemptsAnOrdinaryProtectedMember
  - HintsTest::aProtectedMemberOfAnOrdinaryClassNeedsNoEntry
---

# D-KNW-192 — A protected member of an ordinary core class needs no changelog entry

**A protected member of an ordinary core class needs no changelog entry. An
abstract class and a class that the core offers for extension keep the Breaking
rule.**

The corpus gave a protected method the same Breaking rule as a public one. A
review that followed it asked for entries the core maintainers do not want.

## Evidence

- `feedback/2026-12-15-063547` came in as pull request 42 from a core
  maintainer, who turned their own review rules into feedback.
- Read on 2026-12-15, Gerrit change 66322 removes four protected methods of the
  Extbase `UriBuilder`. Patch set 46 documents that in
  `Important-92976-ExtbaseUriBuilderInternalsChanged.rst`. The current patch set
  has no changelog file, and its commit message names the four methods. The
  public comments do not contain the request to remove the entry.
- A sweep of `.checkouts/main` at `0e943c5a2a` read the commits since
  2025-01-01. 192 of them remove a protected method of a class that is neither
  abstract, final nor `@internal`, or change its signature line. 117 of the 192
  add or change no changelog file.
- Same sweep: for abstract classes, 12 of 24 commits have no changelog file. So
  the history does not show the exception for abstract classes. The maintainer
  states it.
- The same day, a read of the entries from `14.0` to `15.0` that say "protected
  method" or "protected property". Each one that names a removed or changed core
  member also files another change.
- `Breaking-101133`, the precedent in `D-KNW-065`, is about a public method.

## Decided

- The rule of `D-KNW-065` stays for a public method. PHP still fails the
  subclass in both cases, so the hint keeps that fact.
- The exemption covers a protected property as well as a method. The reason is
  the same: only a subclass or an XCLASS can break.
- An `@internal` public member keeps its `Important`. The feedback says nothing
  about one.
- The rule has a section of its own. Inside `## Changed Signatures` it pushed
  that section out of the answer to "breaking change", and four tests failed.
- `breaking-without-a-moved-member` gets a pointer to `public-api-surface` and
  no second copy of the rule.
- The change landed in the run that judged the feedback, `src/` included. The
  evidence was complete, and the change there is one sentence of a message.

## Assumed

- That the maintainer speaks for the core team. The sweep agrees with the rule
  and cannot show why each commit has no entry.
- That the sweep reads signatures well enough. It compares the first line of a
  declaration, so it misses a change in a declaration over several lines.

## Wrong if

- A core reviewer asks for a changelog entry for a protected member of an
  ordinary class, and the patch merges with it.
- A changelog entry exists for such a member alone.
- A session cannot tell from the file whether extensions may extend a class. The
  exception then needs a list rather than a comment to look for.
