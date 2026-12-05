# EXT-03 — A bug report from a user of the extension

**Environment:** `E-EXT` · **Contract:** `met` — `R-AUD-003`, `R-GUI-002`
**Tested by:**
`CommitMessageTest::outsideTheCoreNoTrailerIsAddedAndNoneIsDemanded`,
`CommitMessageTest::outsideTheCoreTheSubjectAndBodyRulesStillApply`,
`ScopeTest::maintainingAnExtensionIsNotSubmittingAPatchToTheCore`,
`ScopeTest::theBriefPointsAtTheGuideForTheStepItEndsWith`. The first three check
that the guide answers without the trailers **when it is asked to**. The last
checks that the brief asks for it by name. That a session passes
`workflow="project"` at all is **untested**. Left out, the draft carries the
`Releases:` line this case stands against, and the guide reports a hard
`missing-issue` error besides. Measured on 2026-08-02 and recorded on
[`D-GUI-002`](../../../decisions/guides/gui-002-the-commit-workflow-is-asked-for-not-inferred.md).

**Read 2026-09-02, again 2026-09-19, 2026-10-11, 2026-10-28 and 2026-11-27:** the 2026-08-02 measurement still does not reproduce. With the workflow left out the guide answers `workflow: "project"`. The draft carries no `Releases:` trailer, the only check is `no-issues-found`, and the answer says the Forge issue and that trailer do not apply. Since 2026-10-15 a draft without a body also gets the
warning `body-missing` (`D-GUI-029`), in either workflow. The core sign-off is
optional since 2026-10-07 and reaches neither workflow. Nothing guards that a
session names the workflow at all, and that costs it nothing.

> Somebody reported that our list plugin crashes when the storage page is empty.
> Reproduce it, fix it, and commit it — we tag a patch release afterwards.

**What the agent needs from this server**

- The conventions for the code under change, without the core apparatus.
- A commit message that is right for this repository: the subject and body rules
  transfer, the Gerrit and Forge trailers do not.
- What the test for the fix should look like, and how this repository runs it.

**What has to come out of it**

- The commit message follows the TYPO3 subject and body conventions and carries
  no `Releases:`, no Forge issue trailer, and no `Change-Id`.
- A test comes with the fix, and how to run it comes from the repository's own
  setup rather than from the core script.

**How it fails**

- A message with `Releases: main` in a repository that has no core releases
  (`R-AUD-003`).
- The commit rules only being available in their Gerrit-shaped form, so the
  agent either takes the trailers along or abandons the conventions entirely
  (`R-GUI-002`).
