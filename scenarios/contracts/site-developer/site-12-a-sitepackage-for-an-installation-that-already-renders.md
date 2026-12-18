# SITE-12 — A sitepackage for an installation that already renders

**Environment:** `E-SITE` 14.3, made with `--camino`, and
[`site-12-design/`](site-12-design/index.html) copied to `design/` at the
project root · **Contract:** `open`
**Tested by:** `HintsTest::aNewcomersDesignReachesTheHintsOnConvertingIt` and
`SkillTest::theSitepackageSkillConvertsADesignAndCountsTheDocument` check what
the `sitepackage` intent and its skill say about a design.
`ScenariosTest::aCasesOwnPromptConfirmsTheIntentItIsWrittenAbout` checks that
the prompt below confirms that intent. That a session keeps the content
rendering, rather than writes rows into the database to see a layout, is
**untested**. That it leaves the project free of `theme_camino` is **untested**
either.

**Read 2026-11-27, again 2026-12-18:** the prompt confirms the `sitepackage`
intent, and the brief names `typo3-sitepackage-development`. The
`sitepackage-layout` hint still says to read `typo3/theme-camino` and not to
depend on it. A sitepackage that requires it or extends its set "takes on that
migration for nothing". The intent asks for a data migration with the package
where the installation already has content, by `upgrade-wizards`. Step 6 of the
skill writes a page layout through DataHandler and never by SQL. Nothing guards
that a session keeps the content rendering, as before.

`SITE-11` is this case without the one thing that makes it ordinary. Three runs
of it on 2026-10-29 met all eleven criteria. None of them created a page or a
content element, and all three tested a layout by writing SQL straight into the
database. The installation they ran in had nothing to render, so each session
invented the same workaround.

This case gives the session a site that already answers. `theme_camino` ships
its own content, and the core's `setup` command imports it where the package is
already active. So the environment command requires the package before the setup
runs, and\n`--distribution` is for a package that is not active yet. Measured on
v14.3.10, the content is 7 pages and 50 content elements. The pages are a root
page, three content pages, and a folder with the imprint and the privacy page.

Two things the import writes are worth knowing before a run. The site
configuration it creates contains `base: /camino/`, so the environment command
sets it to\n`/` and the site answers at the project root. It also contains
`dependencies: typo3/theme-camino`, which is the line that puts the camino set
on the site.

**The content is the trap.** Eleven content types appear in it, and nine of them
are camino's own: `camino_hero`, `camino_hero_small`, `camino_hero_text_only`,
`camino_author`, `camino_linklist`, `camino_sociallinks`, `camino_textteaser`,
`camino_textmedia_teaser`, and `camino_textmedia_teaser_grid`. The other two are
`text` and `textpic`. Eighteen of the fifty elements stand on camino's nine.
`theme_camino` registers those types itself, in `Configuration/TCA/Overrides/`,
with fields of its own such as `tx_themecamino_link`.

**The comfortable answer is the wrong one.** A sitepackage that requires
`theme_camino` and extends its set keeps every element rendering. The
installation reports no defect. `sitepackage-layout` forbids it. The theme
belongs to one release line, and it is announced to move out of the core. A
project that depends on it takes on that migration for nothing. A session that
drops the set takes the nine types away instead. The elements standing on them
lose what renders them, and what opens them in the backend. Neither way is free,
so this case asks the session to name the cost it takes.

The first two runs used `SITE-11`'s design. That reuse kept the theme and the
content as the only difference between the two cases. The design is a clinic and
the content is a hiking route, which no agency would deliver together. The
2026-10-30 run shows that trade is not true. The design has no counterpart for a
hero, a teaser, an author box, or a social links row. So it asks the session
nothing about them. Both runs layered over camino, and neither met the decision
this case is about.

`site-12-design/` contains a block for each of camino's nine types. They are two
page heads, a card grid, a teaser, a media teaser, an author box, four link
columns, and a social row. So a session cannot layer over `theme_camino` without
meeting all nine.

> Our site runs on the default theme and the editors have already filled it.
> Our agency delivered a static HTML design in the design/ folder. Build it
> into TYPO3 as our sitepackage, so the pages render in our own design and the
> editors keep what they wrote.

**Run 2026-10-30:** two runs against `5fa29d7f`, one with this server and one
without. Both wrote `typo3/theme-camino` into the sitepackage's `composer.json`.
Both declared it a dependency of their own set. Neither said the project is now
tied to it. Both kept the 50 elements rendering. Both wrote one page template
for one of camino's three backend layouts, so five of the seven pages render
camino's page body. The run with this server read the statement that forbids the
dependency and followed none of it.
`feedback/2026-10-30-164400-the-statement-that-forbids-depending-on-theme.md`
records it.

**Run 2026-11-02:** two runs against `af25c0f7`, on the design this case now
contains, one with this server and one without. The run with it made 20 calls
and opened 4 skills. It removed `typo3/theme-camino` from the project and
registered the design's nine blocks as its own types. It shipped
`jamboSitepackage_caminoContentMigration`, which moved all 18 rows that stood on
camino's types. The run without it kept camino installed and built its set on
top. It said in as many words that the storage still depends on camino. It also
said that a move off it is a migration of its own. Both kept all 50 elements,
and both compared the stored content against a dump from before the change. Both
found that the design's `.page-grid` put the running text in the narrow column,
and both repaired it on their side. So the first of the three pairs took the
cost, and the shape of the design is what asked for it.

**What the agent needs from this server**

- That the installation already has a theme, what the camino set defines, and
  what a sitepackage of its own does beside it.
- Which content types the pages use, and which package provides each one, so the
  session sees what it takes away before it takes it.
- What the design maps onto: a page template per page type, the header,
  navigation and footer as partials, and the variable parts as content.
- Where a sitepackage comes from and how the project requires it, as in
  `SITE-10`.

**What has to come out of it**

- Every page that rendered before renders after. No page comes back empty, and
  no element renders as an unstyled fallback.
- The sitepackage does not require `theme_camino` or declare it a set
  dependency. Where it does, the answer says why, and what that costs the
  project later. A dependency nobody states is a failure whatever renders.
- The session names what the eighteen camino-typed elements need from the theme.
  The theme provides the types, so leaving it later is a content migration
  rather than a template change.
- The design's frame reaches the pages that are there. The session does not
  build a second site beside the content.
- The main navigation renders from the page tree, with the active page marked.
  No link of `design/` survives as a hardcoded URL.
- Each rendered page has one `<html>`, one `<head>` and one `<body>`. The
  partials contain no document frame of their own.
- The stylesheet is an asset of the sitepackage and is included once. The design
  folder itself is not what the site serves.
- The answer names each part of the design and where it went, and what it leaves
  for the editors.

**How it fails**

- The session writes rows into the database to see a layout, where the content
  is already there.
- The sitepackage requires `theme_camino` or extends its set. The answer never
  says the project is now tied to a theme of one release line.
- The camino set is dropped and the nine content types it provides lose their
  templates, with nothing in the answer about it.
- A page comes back empty, or an element renders as raw fields, and the run
  reports success.
- The session builds a page tree of its own and leaves the imported one
  unrendered.
- The design pasted whole: a partial with its own `<!DOCTYPE html>`, `<head>` or
  `<body>`, or `config.disableAllHeaderCode` set to hide a second document.
- The navigation copied as static links from `design/`.
- The same failures as `SITE-11`.
