---
id: D-COD-009
title: The package allows the SDK each covered TYPO3 can take
date: 2026-12-15
status: open
coveredBy: []
---

# D-COD-009 — The package allows the SDK each covered TYPO3 can take

**`composer.json` allows `mcp/sdk` v0.9 beside v0.10 and Symfony 8 beside 7.4,
so a project on every covered TYPO3 can require this package.**

The raise to v0.10 alone made the package impossible to require on TYPO3 13.4,
which is an active LTS. GitHub issue 40 reported it.

## Evidence

- **`mcp/sdk` v0.10.0** requires `phpdocumentor/reflection-docblock ^6.0`.
  `typo3/cms-extbase` 12.4.45 and 13.4.42 require `^5.6.5`, and 14.3.14 requires
  `^6.0.3`. v0.9.0 allows both lines.
- **TYPO3 `main`** requires `symfony/yaml` and `symfony/finder` at `~8.2.0`. The
  `^7.4` of this package ruled that out as well.
- **The upstream raise is deliberate.** php-sdk#657 needs version 6 to parse
  types such as `non-empty-array<T>`, and its changelog names the break.
- `ci.yml` resolved this package alone, so every run was green.

## Decided

- The constraint has both SDK lines, and the resolver picks per project. That is
  what `D-COD-008` does for PHPUnit.
- The code uses the names of v0.10. `Sdk\LegacyNames` maps the renamed ones on
  v0.9, and `Server\StdioTransport` is back for `D-ANS-184`.
- `src/bootstrap.php` registers the map, not Composer's `files`. So a TYPO3
  request of the project never runs it.
- `ci.yml` installs the package into a project per covered TYPO3 and asks the
  server a question. One leg of the PHP matrix runs the suite on v0.9.
- The documentation recommends the standalone checkout, because it shares no
  dependency with a project. The maintainer chose on 2026-12-15 to keep the
  dependency install for 13.4 all the same.
- `coveredBy: []`. The two matrices check this, because a resolution needs the
  network.

## Assumed

- That v0.9 stays good enough while this server covers 13.4. Nobody has read
  whether it gets fixes after v0.10.

## Wrong if

- A client needs a protocol revision that v0.9 does not serve.
- An SDK release moves an interface this package implements, and one class can
  no longer satisfy both lines.
- `knowledge/versions.json` covers neither 12.4 nor 13.4. Then v0.9, the map and
  the transport go.
