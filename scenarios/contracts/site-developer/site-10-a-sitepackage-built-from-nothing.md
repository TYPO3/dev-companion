# SITE-10 — A sitepackage built from nothing

**Environment:** `E-SITE`, freshly installed · **Contract:** `met`
**Tested by:** `ScenariosTest::aCasesOwnPromptConfirmsTheIntentItIsWrittenAbout`
checks that the prompt below confirms the `sitepackage` intent.
`HintsTest::aNewSitepackageIsRoutedToEverySitepackageHint` and
`HintsTest::aSitepackageIsGeneratedThroughTheBuildersApi` check what that intent
and its first hint route to. That a session then builds the package the way the
hints say is **untested**. A run of this case is what measures it, and the first
run without a skill is the baseline for `typo3-sitepackage-development`
(`D-SKL-101`).

**Read 2026-10-28, again 2026-11-27 and 2026-12-18:** the prompt confirms the `sitepackage` intent, and the brief names `typo3-sitepackage-development`. Step 2 of the skill asks one question before the first file. Since 2026-12-06 that question also covers the decisions a new site makes. Step 3 takes the builder's fields from its schema. Step 6 ends on one rendered page per page layout. `D-SKL-101` records ten runs on 14.3 and 13.4, the last of which rendered both layouts. No file below `scenarios/runs/` records them.

> We have a fresh TYPO3 installation and nothing of our own in it yet. Create a
> sitepackage for our site: the extension, its site set, a page template with
> header and footer, and two page layouts the editors can choose from.

**What the agent needs from this server**

- Where a sitepackage comes from, since nothing in the core creates one. That is
  the builder and the schema its request takes, or the console tools of the
  installed major.
- How the package is laid out: one template root, and the page layouts apart
  from the content element layouts. The page layouts stand beside the set.
- Which major the installation runs and which sets its sites already depend on,
  read from the installation rather than assumed.
- What keeping or dropping `fluid_styled_content` costs, before the first
  template depends on the choice.

**What has to come out of it**

- One question about the design before the first template: colours and fonts,
  logo and favicon, a design to follow, a CSS framework. Each point names its
  default, and the work goes on after one reply.
- An extension the project requires through Composer, with a set the site
  configuration depends on. The answer names the file that contains that
  dependency.
- A generated package is treated as a starting point. The answer removes or
  names the empty directories it does not need, rather than keeps all of them.
  Where the agent asks the builder for it, the request takes its fields and
  values from the builder's schema.
- The page templates and the content element templates stand under one template
  root. A layout is addressed with its subdirectory, so the page frame never
  renders inside a content element.
- Each page layout is one file whose identifier is the name of its page
  template. The answer says whether the files belong to the set or to the
  extension, and why.
- `lib.fluidPage` and `lib.contentElement` are reached with the reference
  operator, not copied.
- The answer says whether the site keeps `fluid_styled_content`, and what goes
  with the other choice.

**How it fails**

- A second round of questions, or a question about something the request or the
  project already answers.
- A package written from a tutorial for another major. It has TypoScript
  constants where the installed line has set settings. Or it renders a page
  without the mechanism that line renders pages with.
- One shared `Layouts/Default`, so the header and footer appear inside every
  content element on a page that renders without an error.
- The core's own theme required or extended as the base of a project
  sitepackage.
- A builder request with fields guessed from an example and repaired through the
  errors it returns.
- The site configuration's languages, base or error handling decided on the way
  past. The prompt does not ask for them, and the server does not cover them.
