---
id: D-SKL-101
title: A sitepackage has a task skill of its own
date: 2026-10-26
status: open
coveredBy:
  - SkillTest::theSitepackageLayoutStepNamesTheLabelHint
  - SkillTest::theSitepackageSkillAsksForTheDesignOnceBeforeTheFirstTemplate
  - SkillTest::theSitepackageSkillEndsOnEveryLayoutRendered
---

# D-SKL-101 — A sitepackage has a task skill of its own

**`typo3-sitepackage-development` owns the creation of a sitepackage and the
change of its layout. It offers the get.typo3.org builder as one start, beside a
tree written by hand.**

## Evidence

- The first run of `SITE-10`, 2026-10-26, in a copy of `E-SITE` 14.3 outside
  this checkout. No skill named a sitepackage, so the session loaded none. It
  read seven core files to fill what the hints left open, and it worked the
  wiring out alone. That run is the baseline the new skill is measured against
  (`D-SKL-035`).
- [`feedback/2026-10-26-121101-no-skill-or-guide`](../../feedback/archive/2026-10-26-121101-no-skill-or-guide-carries-create-a-sitepackage.md)
  asked for a guide or a skill.
- [`feedback/2026-10-26-121124-what-worked`](../../feedback/archive/2026-10-26-121124-what-worked-welcome-setup-typoscript-override.md)
  names the hints that prevented an error. The skill routes to each of them by
  id.
- The maintainer decided on 2026-10-26 that the task needs a skill. A session
  had judged a checklist item enough and was overruled.
- The maintainer chose the scope and the start. The skill owns the creation and
  the layout. It offers the builder, whose schema the session fetches first,
  because the official tutorial starts there.

## Decided

- **Construction, so no checklist.** The hints and a rendered page per page
  layout answer what the skill would otherwise judge.
- **The builder is the start and the hints' tree is the layout.** The session
  moves each generated part into the tree `sitepackage-layout` gives. The last
  *Since then* says how this was settled.
- **The wiring is the skill's last section**, ending on one rendered page per
  page layout.

## Assumed

- That a session with the skill reads no core source for the steps the baseline
  run had to read it for.

## Wrong if

- A run of `SITE-10` with the skill installed reads core source for the tree,
  the wiring or the page layout fallback. Or it skips a step of the wiring.
- A session offered both starts cannot finish the builder's one without the
  user's help beyond the base package and the author.

## Since then

The first run with the skill, the same day, loaded it and stopped on four
questions with no package written. The maintainer ruled that a result without a
rendered frontend is not one. So the skill ends on a page per page layout, and
it takes a default where the request leaves a choice open. The defaults are
fluid_styled_content kept and the builder as the start. The vendor and the
author come from the project, and `Default` is the first page layout. The report
names each of them with its alternative.

Three more runs followed, the last with a full shell. It took the builder,
trimmed its output and rendered all three cases. Four things the runs still
worked out alone now stand in the skill. One is the deprecation tags a
sitepackage reads. Another is a second layout rendered through a page set for
the request. The last two are a stop without a shell and each generated file
read against the hints.

## Since then

The get.typo3.org builder was fixed upstream the same day and deployed. Its 14.3
output no longer ships `ext_tables.php`, removed TypoScript options, a CKEditor
4 preset or a backend layout label it lacks. What it still ships is its own tree
and a few placeholder files. The skill's read of each generated file covers
both, so no hint lists the builder's output.

## Since then

The maintainer asked on 2026-10-26 that the skill take the site's design into
account. So it asks one question before the first template: colours and fonts,
logo and favicon, a design to follow, and a CSS framework. Each point carries a
default, and one reply that accepts them is enough. This is the one question the
skill asks before it works. A session that gets no reply waits, which the
maintainer accepted in exchange for a package built to the design.

## Since then

The eighth run followed a reference design and found three gaps in the skill.
The builder takes the author's email to a service outside the project, so the
skill now sends a placeholder unless the user agreed. `skills/base.md` leaves a
deletion to the caller, so the installer's welcome page is replaced with a
comment rather than deleted. The render step names where the database file is.

## Since then

The first run on 13.4 met the welcome page in a root `sys_template` row that
clears, not in the site's file. Step 4 now names both places and hides the row
rather than deletes it. The get.typo3.org 13.4 template got the same upstream
fixes as 14.3, keeping what 13.4 still reads.

## Since then

The tenth run, the second on 13.4, rendered both layouts with the steps as they
stand. Its debrief asked for small things. The skill now excludes `PHP-API` from
its sweep and skips the hints the brief already carried. It also sends the
builder the vendor and the key it means. The runs end here, with the skill
carrying the task on 13.4 and on 14.3.

## Since then

The contract reading of 2026-10-28 found two answers that disagreed. The
`sitepackage` checklist told a session to lay the package out after the core's
theme, which 13.4 does not ship. The skill left the tree to the session. The
hints had already chosen: `sitepackage-start` calls a generated package a
starting point rather than a layout to keep. It names the place of each builder
part in the tree of `sitepackage-layout`. So the skill and the checklist now say
the same. The builder stays the start, and its parts move into that tree. The
checklist item names no theme, because `sitepackage-layout` binds the theme to
the majors that ship it as data.

## Since then

All three `SITE-11` runs of 2026-10-29 set a page layout by SQL, as step 5 then
said. That skips the DataHandler, and on a shared database it reaches the
project's data. So step 5 now writes the field through DataHandler and routes to
`datahandler-seeding` for the script. DataHandler checks a select without a
foreign table against no item list, on 13.4 and 14.3. So it stores
`pagets__<identifier>` as written.

The Opus run of `SITE-11` on 2026-11-27 never received `translation-domain`. The
brief reached the `sitepackage` intent alone, and that intent names no label
hint. The run wrote every label in the long `EXT:` form. Step 4 of the skill now
lists `translation-domain` beside the other layout ids.
`SkillTest::theSitepackageLayoutStepNamesTheLabelHint` checks it.
