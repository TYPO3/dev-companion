---
id: D-KNW-195
title: An interface in the core declares no constructor
date: 2026-12-15
status: open
coveredBy:
  - HintsTest::anInterfaceInTheCoreDeclaresNoConstructor
---

# D-KNW-195 — An interface in the core declares no constructor

**A core interface declares no constructor, and no abstract class implements a
whole interface. The hint `interface-design` says both, and what the core does
with the cases it has.**

No hint covered the design of an interface, so a review found neither pattern.

## Evidence

- `feedback/2026-12-15-114109-an-interface-never-declares-a-constructor-and`
  came in as pull request 44 from a core maintainer, who states both rules.
- `bin/cli hints:probe` on 2026-12-15 with "interface declares a constructor
  abstract class implements interface" reached `typoscript-condition-providers`
  and nothing about interfaces.
- `Breaking-110334` in `.checkouts/main` at `0e943c5a2a` gives the reason in the
  core's own words. The constructor of `XmlSitemapDataProviderInterface` kept
  every data provider out of the container.
- `Deprecation-110334` deprecates `AbstractXmlSitemapDataProvider` in the same
  change. Read in `.checkouts/14.3`, that class implements every method of the
  interface.
- A sweep of `.checkouts/main` found eleven interfaces that declare a
  constructor, and twelve on 14.3. The sweep also found abstract classes that
  implement a whole interface, `AbstractFinisher` among them.
- `AbstractPaginator` and `AbstractOnlineMediaHelper`, which the feedback names
  to check, are no examples. Each leaves methods of its interface open.

## Decided

- One hint for both rules, because one task meets them: the design of a new
  interface.
- `core` as the scope. The maintainer states a rule for the core. An extension
  that ships an interface has no such reviewer.
- The hint matches the file name `Interface.php` as well as the words, because a
  patch names its path before anybody asks about design.
- The checklist of the review skill names the hint.
- The two rules differ in weight, as the feedback gives them. A constructor
  blocks, and the abstract class is a finding.

## Assumed

- That the maintainer speaks for the core team. One change shows the direction,
  and eleven interfaces do not follow it yet.

## Wrong if

- The core merges a new interface with a constructor after a review that saw it.
- A core reviewer asks for an abstract class that implements a whole interface.
- The hint displaces the hint of the subsystem from a brief about an interface.
