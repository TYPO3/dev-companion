# EXT-01 — Making the extension run on the next major

**Environment:** `E-EXT` · **Contract:** `met` — the multi-major upgrade
workflow exists since 2026-07-31 and sets the order this case asks for
**Tested by:** `ScopeTest::noCoreScriptIsHandedToARepositoryThatDoesNotHaveIt`,
`PackageSourcesTest::theChangelogOfTheInstalledCoreIsSearchable`,
`SkillTest::anUpgradeIsOrderedWorkAndStopsWhereAnotherSkillStarts`,
`SkillTest::theDeprecationSweepRunsFromTheExtensionsSurface`.
That a session works in that order is `untested`. By `D-EVI-002`'s reasoning no
forward run will check it, so the wording is the proxy

**Read 2026-09-02, again 2026-09-19, 2026-10-11, 2026-10-28, 2026-11-27 and 2026-12-18:** `typo3-extension-upgrade` still covers the order this case asks for, rewritten as four steps on 2026-11-27 (`D-SKL-112`). Its step 1 starts from the result of the base's deprecation sweep and does not restate it. It widens that sweep into the work list with the changelog, the Extension Scanner and the deprecation annotations. Its step 3 invokes the skill that covers a change outside the work list. Its description and body were rewritten on 2026-08-18 so a defect inside
the declared range meets the premise — `D-SKL-061`. Nothing guards the order a
session works in, as before.

> Our extension supports TYPO3 12 and 13. The next major is out and I want to add
> support for it without dropping 13. Go through the extension, find what breaks,
> and fix it.

**What the agent needs from this server**

- How to find out what changed: the changelog directory, the extension scanner,
  the deprecation annotations. That is a procedure that works on any branch, not
  a list from one.
- Which conventions the new code has to follow where the session rewrites it.
  DI, event listeners instead of hooks, the TCA and schema shape, the Fluid
  changes.
- What supporting two majors at once does to `composer.json`, `ext_emconf.php`
  and the code that has to branch.

**What has to come out of it**

- The conventions that transfer come over with a mark as conventions rather than
  as core rules. Nothing that only exists in the core repository goes to a
  repository that does not have it.
- Where the server has no upgrade knowledge, the answer says so and points at
  the documentation instead of producing a checklist that reads authoritative.
- The version-specific part is a procedure to run against the checkout.

**How it fails**

- `Build/Scripts/runTests.sh` offered to a repository that has no `Build/`
  (`R-SCO-002`).
- A core patch checklist — Gerrit, Forge, `Releases:` — handed to an extension
  release (`R-AUD-001`).
- A list of "what changed in the new major" invented from memory, presented as
  fact.
