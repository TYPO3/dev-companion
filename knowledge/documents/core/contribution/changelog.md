---
description: >-
  The changelog entry a core patch must include: which of the four types it is, which directory it goes into when the change is backported, and what reports a file that is wrong.
whenToUse: >-
  When a core change adds, removes, deprecates or announces something an installation notices, and when a review asks for the entry.
hints:
  - documentation-changelog
---

# The Changelog Entry a Core Patch Needs

Source: `typo3/sysext/core/Documentation/Changelog/Howto.rst` in a core
checkout, which is the authority on all of this.
`Build/Scripts/validateRstFiles.php` reports what a file lacks.

## Which Change Needs a Changelog File

This part states the changelog obligation of each change type. It says which
change types need a changelog entry and which need none. It also says which
entry a review may ask for, as part of review readiness. A `BUGFIX` needs none,
a `TASK` needs none, and the four types below are the whole list.

- The type is the first of four that describes the change. `Breaking` moves or
  removes core functionality that may break or affect third-party code.
  `Deprecation` marks core functionality for a planned removal. `Feature` adds
  functionality. `Important` is anything else that may require manual action.
- `Important` is the last resort, and the only one of the four an LTS release
  may contain.
- A casual bug fix needs no entry, because its commit message gives the
  information. Casual is the fix that changes nothing an installation renders,
  is configured by, or has documented. A review that asks for an entry on a
  `BUGFIX` that changes none of the three is wrong.
- A `BUGFIX` that does change one of the three needs an `Important`. That is the
  entry a review asks such a fix for. In the common case the keyword tells you
  whether a change needs an entry. It does not decide it.
- `@internal` on the changed member does not exempt it either. The test is what
  the fix changes for an installation. The core has filed entries for
  `@internal` members on the ground that extensions used them.
  `Important-107848-DataHandlerPropertiesUseridAndAdminRemoved.rst` in the 14.0
  directory is one.
- `Breaking` reaches past a moved PHP member. `affect` in that definition covers
  a change in what an installation renders or is configured by.
  `typo3_hint_lookup` with the id `breaking-without-a-moved-member` says which
  of those the core files as breaking. It says where the boundary against
  `Important` runs.

## Where a Changelog File Goes

- Write the entry below `typo3/sysext/core/Documentation/Changelog/`, into the
  `<lts>.x` directory of the oldest branch the `Releases:` trailer names. A
  change that names `main` alone goes into the directory of the minor version
  `main` develops.
- That trailer decides the directory, and the branch you write the patch on
  decides nothing. So a backport's file is in the same directory on every branch
  that has the change.
- Add the entry to both `.x` directories where two maintained lines take the
  change. Do this on each branch that has both directories, because each release
  branch has its own set of directories. This case arises for the fixes an old
  LTS still takes, so in practice the entry is an `Important`.
- Nobody deletes an entry from a younger branch. That is why `main` has a
  directory per maintained line.
- The third example in `Howto.rst` names a directory and then says the branch
  does not have it. The rule its other two examples state is the one that is
  true.

## What a Changelog File Is Called

- The name is `<Type>-<forgeIssueNumber>-<UpperCamelCaseDescription>.rst`, with
  the type spelled as one of the four.
- The type prefix registers the file. Each directory's `Index.rst` pulls the
  types in by a glob toctree. So you add the file and edit nothing else.
- A directory that replaced a type's toctree with a sentence contains no file of
  that type. That is what the LTS directories do with `Breaking`.
- `Task` is a commit message keyword and not a changelog type. Those four are
  the whole list, and `checkRst` fails a title that opens with anything else.

## What a Changelog File Contains

- The core ships the skeleton: `Build/rstTemplates/rstTemplate<Type>.rst`, with
  `{ISSUE}`, `{TITLE}` and `{TIMESTAMP}` to substitute. Copy it rather than
  assemble the file from another entry. `typo3_hint_lookup` with the id
  `documentation-changelog` says what each part of it is for.
- `./Build/Scripts/runTests.sh -s watchRst core interactive` writes that file
  from the template. It asks for the type, the issue and the title, and renders
  the file live while you edit it. It writes into the directory of the release
  the branch develops, so you move a backport's file afterwards.
- Every type has a Description section. A `Feature`, a `Deprecation` and a
  `Breaking` have an Impact section. A `Deprecation` and a `Breaking` also have
  a Migration section.
- The sections a type requires differ from the sections its entries have. An
  `Important` needs no Impact section and plenty of them have one. The Affected
  installations section is in the `Deprecation` and `Breaking` templates and in
  a minority of their entries.
- The `Important` template is the one that disagrees with the tree. It ships
  Affected installations and Migration, which few `Important` entries have, and
  no Impact, which many do. Read a neighbouring entry in the target directory
  before you copy the template.
- A `Deprecation` or `Breaking` entry also needs an extension scanner matcher in
  the same patch. Which matcher file takes which kind of removal is
  `typo3_rule_lookup` with `documentId` `core/contribution/commit-messages`.

## What Checks a Changelog File

- `./Build/Scripts/runTests.sh -s checkRst` runs
  `Build/Scripts/validateRstFiles.php` over the whole changelog tree. It names
  the piece each file lacks.
- `./Build/Scripts/runTests.sh -s checkExtensionScannerRst` checks a matcher
  against the changelog file it names, in that direction only.
- Neither reports which of the four types the change needs. A wrong type passes
  every suite, so only a review can catch it.
- `./Build/Scripts/runTests.sh -s checkRstRenderingSingle core` renders the
  whole changelog into `Documentation-GENERATED-temp/` for a read.

## Reading Changelog Entries Instead of Writing One

- All of the above is the author's side. An installation reads the same files.
  They ship with the core package, and `typo3 upgrade:list` and
  `typo3 upgrade:run` act on the migrations behind them.
- What a version broke, deprecated, added or noted is `typo3_changelog_lookup`.
  It answers from the installation and from the published changelog rather than
  from a checkout.
