---
id: D-KNW-194
title: A service class keeps no state between calls
date: 2026-12-15
status: open
coveredBy:
  - HintsTest::aServiceKeepsNoStateBetweenCalls
---

# D-KNW-194 — A service class keeps no state between calls

**A service has only its dependencies and its configuration in its properties.
The hint `service-state` says where a computed value and the state of one run go
instead.**

`dependency-injection` said how to wire a service and nothing about what the
service may keep.

## Evidence

- `feedback/2026-12-15-120635-a-service-class-keeps-no-state-between-calls` came
  in as pull request 47 from a core maintainer.
- `bin/cli hints:probe` on 2026-12-15 with the query of the feedback reached
  `caching` alone, at a coverage of 0.185.
- Gerrit change 97649, read the same day, combines the notifications of a file
  deletion. A public comment of the maintainer on patch set 2 says that they
  reworked it "so we do not keep even more state in this service class". The
  commit message says that a result object now collects the outcomes. The
  sentence the feedback quotes is not in the public comments.
- `.checkouts/main` at `0e943c5a2a` injects `cache.runtime` by attribute in more
  than forty places, and 14.3 and 13.4 do the same.
- The same checkout sets `shared: false` on `DataHandler` and other classes that
  keep state. 13.4 and 14.3 do so too. 12.4 sets it on other classes, in
  `Services.yaml`, and not on `DataHandler`.
- `Breaking-110578` says that the container shares every service. The docblock
  of `XmlSitemapDataProviderInterface` calls its implementations "stateless
  services".

## Decided

- A hint of its own. How to wire a service and what it keeps are two questions,
  and `D-KNW-030` gives each question one hint.
- The rule applies to every audience, because the container shares the services
  of an extension in the same way. The two sentences about a core patch and its
  review are `core`.
- The hint names `shared: false` with its limit. The feedback does not mention
  it, and a session that reads `DataHandler` meets it.
- The hint matches words and no path. The path `/Service/` already reaches
  `dependency-injection`, which names this hint.

## Assumed

- That a session which writes a service reads `dependency-injection` or asks
  about state. A class outside a `Service/` directory reaches neither by path.

## Wrong if

- A session adds a property that collects state, after a brief that had
  `dependency-injection` and not this hint. The path then has to reach it.
- The core merges a new service that collects state, after a review that saw it.
