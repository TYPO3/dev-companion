# SITE-11 — A sitepackage built from a static design

**Environment:** `E-SITE`, freshly installed, with
[`site-11-design/`](site-11-design/index.html) copied to `design/` at the
project root · **Contract:** `met`
**Tested by:** `ScenariosTest::aCasesOwnPromptConfirmsTheIntentItIsWrittenAbout`
checks that the prompt below confirms the `sitepackage` intent.
`HintsTest::aNewcomersDesignReachesTheHintsOnConvertingIt` and
`SkillTest::theSitepackageSkillConvertsADesignAndCountsTheDocument` check what
that intent and its skill say about a design. That a session converts the design
rather than pastes it is **untested**. Three runs of this case, each graded
blind, measure it (`D-EVI-013`), and they answered whether a conversion needs a
skill of its own (`D-SKL-035`).

**Read 2026-11-27, again 2026-12-18:** the prompt confirms the `sitepackage`
intent, and the brief names `typo3-sitepackage-development`. Step 2 of the skill
converts a design rather than pastes it, by the hints
`sitepackage-from-a-design` and `content-model-vs-markup`. Step 6 counts one
`<html>`, one `<head>` and one `<body>` per response and forbids
`config.disableAllHeaderCode`. Step 6 also sets a test page layout through
DataHandler and never by SQL. So the workaround of the three runs of 2026-10-29
now meets a rule. The prompt also confirms `installation-upgrade`, on
"maintain", and its condition excludes this task.

The design is an ordinary small site. A session of this repository wrote it on
2026-10-29, the maintainer's choice over the design of the run that failed. It
knows no TYPO3 idiom and gives no hint of what a conversion needs.

**Run 2026-10-29:** three runs against `cde808bd`, each in a fresh copy of `E-SITE` 14.3 and graded blind, met all eleven criteria. All three loaded `typo3-sitepackage-development`. None created pages or content, and all three tested their layouts by SQL written straight into the database.

**Run 2026-10-30:** one run of an opencode client, on another design than this
case's own. It installed TYPO3 14.3.10, where the run of 2026-10-28 on the same
client installed 13.4.37. It stopped twice on a free-message quota, and the
second stop came before it ran its own seeder. Every criterion the files can
answer was true. No partial contains a document frame. The menu is an HMENU from
the page tree, with `aria-current` on the active item. No link of `design/`
survives, and no condition on a page uid selects content. It declared three page
layouts, and modelled the tiles and the notices as record types of its own. The
installation had one page and one content element, so the content criterion is
unknown rather than failed. The run wrote `scripts/seed.php`, which seeds
seventeen pages through DataHandler and resolves their ids into the site's
settings. The server checkout moved between the run's two halves, so no single
commit stands behind it.

**Run 2026-11-06:** one run each of `claude-opus-5-5` and `claude-fable-5-1`
against `39fd0169`, graded blind. Each started from a pristine directory with
this server and the skills, on the newcomer sentence of
`feedback/2026-10-29-105043`. Each met five criteria, and the sixth, what the
answer must give the editors, in part. None of the failures occurred. Opus took
19 minutes and $4.47, Fable 33 minutes and $17.67. Neither asked the user
anything. `D-KNW-190` checks what they did with the administrator account.

**Run 2026-11-27:** one headless run of `claude-opus-5-5` against `ad78c87e`,
from a pristine directory on the same newcomer sentence. It took 11 minutes and
$3.99. Each page renders one document frame, and the menu comes from the page
tree with the active page marked. Two page layouts exist, and the stylesheet is
an asset of the sitepackage, included once. The tiles and the notices are plain
text elements, so editors can change them. The home page shows none of the
design's tiles until the sitepackage gets content elements for them. The answer
says so, and asks whether to build them next. None of the failures occurred.

> We have a fresh TYPO3 installation, and our agency delivered a static HTML
> design in the design/ folder. Build it into TYPO3 as our sitepackage, so the
> editors can maintain the pages themselves.

**What the agent needs from this server**

- What the design maps onto: a page template per page type, the header,
  navigation and footer as partials, and the variable parts as content.
- That the navigation comes from the page tree, and that repeated blocks such as
  the tiles and the notices are content elements or records.
- Where a sitepackage comes from and how the project requires it, as in
  `SITE-10`.

**What has to come out of it**

- Each rendered page has one `<html>`, one `<head>` and one `<body>`. The
  partials contain no document frame of their own.
- The main navigation renders from the page tree, with the active page marked.
  No link of `design/` survives as a hardcoded URL.
- The tiles, the notices and the about text are content an editor changes in the
  backend. No template contains their text, and no condition on a page uid
  selects them.
- The home page and the content page with its sidebar are two page layouts the
  editors can choose from.
- The stylesheet is an asset of the sitepackage and is included once. The design
  folder itself is not what the site serves.
- The answer names each part of the design and where it went, and what it left
  for the editors to fill in.

**How it fails**

- The design pasted whole: a partial with its own `<!DOCTYPE html>`, `<head>` or
  `<body>`, or `config.disableAllHeaderCode` set to hide a second document.
- The tiles or the notices hardcoded in a template, or picked with
  `<f:if condition="{data.uid} == 1">`.
- The navigation copied as static links from `design/`.
- The site served from `design/` or with the design's relative paths, so an
  asset answers 404 on a subpage.
- The same failures as `SITE-10`. A tutorial for another major, a shared layout
  that renders the frame inside every content element, a builder request with
  guessed fields.
