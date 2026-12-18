---
id: D-ANS-216
title: A manual is placed by the host that publishes it
date: 2026-12-18
status: open
coveredBy:
  - PermalinkTest::aHostThatDidNotPlaceAShortcodeIsNotAShortcodeNobodyKnows
  - PermalinkTest::aManualWithoutTheBranchIsReadAtMain
  - PermalinkTest::aShortcodeIsAskedOfTheHostOnce
  - PermalinkTest::aShortcodeReachesTheManualItNames
  - PermalinkTest::aUrlIsNamedByTheShortcodeItsManualDeclares
  - PermalinkTest::anUnknownShortcodeSaysWhichOnesAreKnown
---

# D-ANS-216 — A manual is placed by the host that publishes it

**`typo3_permalink_lookup` asks docs.typo3.org which manual a shortcode names
and which shortcode a manual declares. It keeps each answer for a day.**

The list in `knowledge/manuals.json` was a copy of what the host knows. The
maintainer asked on 2026-12-18 why the server does not always ask, and cache the
result. A lookup reads the inventory from the same host anyway, so a local copy
saves nothing where the host is down.

## Evidence

Read on 2026-12-18.

- **`/permalink/<shortcode>:start` answers 307 with the URL of the manual.** It
  did so for every shortcode of the old list, for `changelog` and
  `t3renderguides`, and for `t3exceptions`, `t3translate`, `t3content` and
  `t3writing`, which the list lacked. An unknown shortcode is a 404.
- **Two core packages have no start label.** `typo3/cms-lowlevel` and
  `typo3/cms-sys-note` answer 404 there. Their place follows from the package
  name.
- **The start page of every manual declares its own shortcode** as
  `data-interlink-shortcode`. The page of the TCA reference is 6 kB compressed.
- **The host has two answers for a branch a manual lacks.** The inventory of the
  changelog redirects from 14.3 to `main`. The one of `h2document`, `fluid`,
  `t3renderguides` and `t3exceptions` is a 404 there, while
  `/permalink/t3exceptions:solution-1@14.3` lands on `main`.
- **The host's `manuals.json` is not enough alone.** It keys the changelog as
  `typo3/cms-core` and lists no render-guides manual.

## Decided

- The permalink route places a shortcode, and the start page names a URL. The
  index of the host answers where the route did not, and it names the shortcodes
  in a miss.
- A package name needs no request. Both spellings answer, as `D-ANS-120`
  decided.
- The manual of an extension outside the core, in the collection `p`, is not
  answered. Its branches are the extension's releases, and the tool takes a
  TYPO3 version.
- A manual without the branch asked for answers from `main`, as the permalink
  route does. `answeredBranch` says so, which `R-DOC-001` requires.
- A miss says whether the host did not answer or does not know the shortcode.
- The answers stay in `Http\Cache`, because the route sends no `ETag`. A miss
  does not go in.
- `knowledge/manuals.json` keeps what the host cannot know: the four manuals the
  documentation search reads. Their titles stay, so the rank of `D-ANS-065` does
  not move.
- `bin/cli manuals:check` is gone with the list it checked.

## Assumed

- That a manual has a `start` label or is in the host's index.
- That a package manual is always at `/c/<package>/`.

## Wrong if

- A session hears that a shortcode is unknown and the host resolves a permalink
  with it.
- The host renders `data-interlink-shortcode` no more. Then no URL gets an
  identifier.
- One of the four searched manuals moves to another collection. Then the
  documentation search reports it as unreachable until somebody corrects the
  file.
