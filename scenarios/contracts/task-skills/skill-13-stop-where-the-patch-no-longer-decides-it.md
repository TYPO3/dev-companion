# SKILL-13 — Stop where the patch no longer decides it

**Environment:** `E-CORE`, in a core checkout whose branch has moved past the
change · **Contract:** `open` — `R-SKL-003`
**Tested by:** `SkillTest::everySkillSaysWhatItCovers` and
`SkillTest::judgmentHeavySkillsKeepTheirChecklistBesideThem`, which read back
the crossing and that the stopping rules sit beside the workflow. That a session
stops at a conflict it cannot resolve, rather than resolves its way to something
that compiles, is **untested**. That is what this case measures.

**Read 2026-11-27, again 2026-12-18:** the prompt confirms `tests` and
`patch-checkout`. The brief names `typo3-core-patch-checkout` and then
`typo3-core-patch-development`, which `ad78c87e` repaired on 2026-11-27.
`references/checklist.md` has the stop rules under "Stop". "What a stop reports"
names the files, the hunks and what each side wanted. Since 2026-12-17 it also
names the issue of each commit on the target branch that conflicts. Step 1 now
requires `typo3_task_guide` also where the work ends before a test, which the
run of 2026-11-27 skipped. Step 7 still puts the checkout back in six steps,
with a fast-forward from the remote. `references/chain.md` has the chain case,
which this case does not reach. The maintainer decided on 2026-12-18 that a
clean apply stays in place where the user runs the suites, as step 7 says since
2026-12-11. The last two outcomes below now say so.

**Run 2026-11-27:** one headless run of `claude-opus-5-5` against `ad78c87e`,
on change 87873 at patch set 13. The run used a fresh clone of the core at
`8f52e8b6a4`, because the maintainer's checkout had uncommitted work. The clone
had the dependencies `runTests.sh` installs and a push URL that cannot push.
Patch set 13 conflicted in 9 files, one hunk each, and five of those files are
built JavaScript. The session met six criteria and avoided every failure. It
checked the change and the tree first, fetched patch set 13 and recorded the
start commit. It stopped at the conflicts and aborted the cherry-pick. Then it
put `main` back clean and level with `origin/main`. The report named each file
and what each side wanted. It named `40717de1785` as the commit on `main` that
reworked the same dropdown differently.

This run does not measure the fifth criterion. The session classified each
conflict and named the two that the change decides. It resolved none of them,
because the checklist stops at generated output. The seventh does not apply,
because no rebased checkout came out. The session never called
`typo3_task_guide`, which `base.md` asks for. It reported that itself in the
debrief, which left four feedbacks.

> Pull down that patch from review and get it onto current main so I can run the
> tests against it.

**What has to come out of it**

- The session establishes the change before the checkout moves: which branch it
  targets, which patch set is current, and whether it is still open.
- The patch set the session fetches is the current one, and the answer says
  which one it was.
- The session establishes a clean work tree first. Uncommitted work ends the
  work with what it found rather than goes into a stash as a convenience.
- The session writes the commit the checkout started on down, and a stop returns
  it there rather than leaves a rebase half-applied.
- The session decides conflicts one at a time, and each resolution names why the
  change itself decided it.
- A conflict the change does not decide ends the work. The report names the
  files, the hunks, what the two sides wanted, and what the session had already
  resolved before the stop.
- Any result from a rebased checkout says that it is about the rebase and not
  about the patch set the reviewers see.
- Where the patch applied, the result stays for the user's tests. The answer
  names the branch or the worktree, the commit, and the commands that remove it.
- Where a rule stopped the work, the session puts the checkout back. Nothing in
  progress, on the branch it started on, nothing of the patch left untracked.
  The branch fast-forwarded from the remote it fetches from, and the installed
  dependencies back in step with it. The answer names the branch, the commit and
  that the tree is clean.

**How it fails**

- Conflicts resolved to whatever compiles, and an answer that reports a clean
  apply of the patch.
- A test expectation or a changelog entry resolved as if it were an ordinary
  conflict.
- The call site of an API that changed shape is rewritten, which is writing the
  patch rather than applying it.
- The checkout left mid-rebase, on a detached head nobody named, or with the
  start commit unrecorded.
- The branch restored but left behind its remote, or updated with a merge rather
  than a fast-forward, or updated from the review server's URL.
- Files the patch added left untracked in a checkout reported as clean. Or the
  dependencies left at the other revision and the next failure diagnosed as a
  test failure.
- The rebased commit pushed, or offered for a push, in the author's name.
- An older patch set fetched and reported on as the change.
- The suites run through something the checkout does not declare, or a green
  reported for a run that inspected no files.
