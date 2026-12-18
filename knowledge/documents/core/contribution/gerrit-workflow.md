---
description: >-
  How a core patch reaches review: the one-time git setup, how you fetch a patch set into the checkout, apply one to current code, push, amend a patch set, amend a link of a relation chain, answer a review comment, open one on somebody else's change, and backport.
whenToUse: >-
  When a change is ready to leave the checkout, when you have to read or try out a patch under review locally, when you have to change a patch already under review — your own or another author's — or when you have to answer a reviewer's comment and keep its thread open or resolve it.
hints: []
---

# TYPO3 Gerrit Workflow

Source: https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/

A TYPO3 core patch is not a pull request. You push it to Gerrit at
https://review.typo3.org, one commit per patch, and you improve it when you
amend that commit.

## One-Time Setup

The push URL points at Gerrit while the fetch still uses GitHub:

```bash
git remote set-url --push origin ssh://<username>@review.typo3.org:29418/Packages/TYPO3.CMS.git
```

Gerrit identifies a patch by the `Change-Id:` line in the commit message, which
the `commit-msg` hook adds. Install the hooks once per clone:

```bash
composer gerrit:setup
```

This enables the `commit-msg` hook and a `pre-commit` hook that runs local
checks. The `commit-msg` hook adds the `Change-Id`. It rejects a commit message
with a line longer than 72 characters, and one without a `Resolves:` line. The
hook file itself lives in `Build/git-hooks/commit-msg`, and you can also copy it
by hand:

```bash
cp Build/git-hooks/commit-msg .git/hooks/commit-msg && chmod +x .git/hooks/commit-msg
```

Without the hook, Gerrit rejects the first push because the commit has no
`Change-Id`.

## Where This Checkout Pushes

The command above sets where a push goes. To find out where a checkout points
now, answer the four questions below. Neither the directory name nor the URL it
fetches from answers them. GitLab hosts the sources and mirrors them to GitHub,
which is what a clone usually fetches. Gerrit couples to GitLab.

```bash
git remote -v
git config --get remote.origin.pushurl
git config --get remote.origin.push
cat .gitreview
```

- `git remote -v` prints a `(fetch)` and a `(push)` line per remote. The two
  differ only where somebody set a push URL. So the same URL twice means a push
  goes back where the clone came from.
- `remote.origin.pushurl` is that push URL, and `git remote set-url --push`
  writes it. Unset, the read prints nothing and exits non-zero, and a push uses
  the fetch URL. A clone in that state cannot open a change on Gerrit at all.
  That is the normal state of a checkout you keep to look things up.
- `remote.origin.push` is the refspec a bare `git push` uses. Set to
  `+refs/heads/main:refs/for/main`, `git push` on its own goes to Gerrit. Unset,
  it addresses the branch, which Gerrit rejects.
- `.gitreview` in the checkout root contains `host`, `port`, `project` and
  `defaultbranch` under a `[gerrit]` heading. It is the `git-review` tool's
  configuration, and git itself never looks at it. So it says where the project
  lives on Gerrit even in a clone whose remote points nowhere near it. With an
  account name those values are the push URL:
  `ssh://<username>@<host>:<port>/<project>.git`.

## Fetch a Change Into This Checkout

A patch under review is a ref named after the change's own number, and every
patch set keeps its own:

```bash
git fetch <the Gerrit URL above> refs/changes/<last two digits>/<change>/<patch set>
git switch --detach FETCH_HEAD
```

`refs/changes/02/95102/2` is change 95102, patch set 2, filed under the last two
digits of the number. Patch set 1 stays fetchable after somebody pushes 2. So
you can read a review comment about an earlier revision against the revision its
author wrote it on.

There is no ref for "the current one". You read the patch set number off the
change; nothing defaults it. The only other ref a change has is `meta`. That is
its review history and not a commit anybody builds on.

**The ref is on Gerrit and not on GitHub.** A core clone fetches from the mirror
and pushes to the review server. So `git fetch origin refs/changes/…` reports
that the ref does not exist, in a checkout whose push would reach it. That is
the same asymmetry as above, from the read side. Fetch from the review server
over HTTPS: `https://review.typo3.org/Packages/TYPO3.CMS`. A fetch there needs
no account, and `typo3_gerrit_lookup` answers the URL as `fetch.remote`.
Measured on 2026-08-05: `refs/changes/02/95102/2` resolved over the Gerrit URL
and returned nothing at all over the GitHub one. On 2026-12-17 the same ref
resolved over HTTPS without an account.

Do not fetch from `remote.origin.pushurl`. It can be an SSH URL that needs an
account, or a placeholder such as `no-push://disabled` that refuses every fetch.

A fetched patch set is somebody else's commit and is on no branch. When you
detach onto `FETCH_HEAD`, the checkout shows that. It also keeps the commit of
the review off every local branch. That protection lasts only while the checkout
stays on the fetched commit. A replay onto other code creates a new local
commit, and the next section covers that.

## Apply a Change to Current Code

You read a patch against the code its author wrote it on. When you apply it to
current code, you answer a different question: whether it still applies there
and still passes. Gerrit's Download menu copies the command for it:

```bash
git fetch https://review.typo3.org/Packages/TYPO3.CMS refs/changes/19/93319/21 && git cherry-pick FETCH_HEAD
```

That URL is the review server over https, and it serves the change refs to
anyone. Measured on 2026-08-14: `git ls-remote` over it listed all 21 patch sets
of change 93319 with no account configured. A push needs the ssh URL above.

The command does not say where the commit lands. The
[contribution guide's cherry-pick page](https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/HandlingAPatch/CherryPick.html)
runs it after `git reset --hard origin/main`. So the cherry-pick writes onto
`main` itself. A local branch that tracks the core then contains a commit
upstream does not have. Nothing in the checkout says which one it is. The next
thing that reads that branch reads the patch as if somebody had merged it.

So the applied change goes on a branch of its own. Name it for the change and
start it at the tip of the branch the change targets:

```bash
git switch -c review/93319 origin/main
git fetch <the Gerrit URL above> refs/changes/19/93319/21
git cherry-pick FETCH_HEAD
```

Every patch is exactly one commit. So a rebase of the fetched commit onto
current code and a cherry-pick are one move with two names. Both replay one
commit onto code its author did not write it on. The cherry-pick is the form the
guide documents and the review server hands out.

The applied commit is on no review server and in no other branch. So the branch
is the only thing that contains it, and git refuses to drop it as merged:

```bash
git switch main
git branch -D review/93319
```

## Push a Patch for Review

```bash
git push origin HEAD:refs/for/main
```

`refs/for/<branch>` is Gerrit's magic ref. It opens a review instead of a write
to the branch. A plain push like this one publishes the change to everyone who
can read the project. It puts the change in front of reviewers. The next section
has the two forms that do not. The author decides which of the three forms a
change uses.

`origin` in the command is a remote whose push URL reaches the review server.
"Where This Checkout Pushes" says whether one does. Where no remote reaches it,
ask the user which remote to use. The SSH URL needs their account, so do not
invent one.

## Push a Private or Work in Progress Change

```bash
git push origin HEAD:refs/for/main%private
git push origin HEAD:refs/for/main%wip
```

Both are Gerrit push options appended to the magic ref. Git sends the string and
does not read it. So the form is the same from any client and any checkout.

- `%private` decides **who can see the change**. That is its owner, the
  reviewers somebody added to it, and accounts with the View Private Changes
  capability. Nobody else. It is not a quieter way to ask for review. Somebody
  nobody added by name cannot reach the change at all.
- `%wip` decides **who Gerrit asks to act**. Anyone can see a work in progress
  change. Gerrit notifies no reviewer, keeps it out of reviewers' dashboards,
  and sends nothing on most later operations. It says to the review server what
  `[WIP]` in the subject says to a reader.

The way back out is not symmetrical:

- `%private` sticks. A further patch set pushed without the option does not
  publish the change. `%remove-private` removes the flag.
- `%wip` sticks too. A further patch set pushed without an option leaves the
  change work in progress. `%ready` on a push removes the flag, and so does the
  change's own "Start Review" or "Mark As Active" button. Only the change owner,
  project owners and the review server's administrators may use `%wip` and
  `%ready` on a push.
- A push option needs a new commit in the push. Gerrit rejects a commit it
  already has with `(no new changes)`, and the option takes no effect. Without a
  new patch set, the button removes the flag. `POST /changes/<number>/ready`
  with an HTTP password does the same.

What `%private` does not do:

- It does not survive the merge. A merged private change becomes visible to
  everyone who can read the target branch and loses the flag. So it is no way to
  land a security fix quietly.
- It does not hide from a follow-up. A non-private change pushed on top of it
  makes the private parent visible through the parent relationship.
- It does not hide the commit from whoever knows its id. Anyone who could
  otherwise see the change can fetch the commit by its hash.

A Gerrit account can also open every new change as work in progress. So read
what state a push produced off the change rather than off the command that made
it. `typo3_gerrit_lookup` answers `wip` for the change and for each link of its
chain.

## Pushing From a Git Worktree

Nothing about the push changes in a `git worktree`: same remote, same magic ref,
same options.

```bash
git push origin HEAD:refs/for/main%private
```

`HEAD` resolves to that worktree's own commit. The remotes, the configuration
and the hooks live in the one git directory every worktree of a clone shares. So
`git config --get remote.origin.pushurl` answers the same in all of them. The
`commit-msg` hook installed once for the clone runs for a commit made in a
worktree. It writes its `Change-Id` there. `git rev-parse --git-path hooks`
names the directory git takes it from.

The commit the branch starts from decides what the push sends. The worktree does
not. What goes up is `HEAD` and every ancestor the target branch does not
already have. A worktree branched off an up-to-date `origin/main` sends one
commit.

One branched off a local `main` that is behind sends what lies between as well.
`git log --oneline origin/main..HEAD` says which of the two this is. A worktree
does change the result of the checks. A suite that takes its file list from git
can report success in one after it inspected nothing.

## Update an Existing Patch

Every patch is exactly one commit. An improvement never adds a second commit.
You amend the existing one and push it again, which creates a new patch set:

```bash
git commit --amend -a
git push origin HEAD:refs/for/main
```

- Keep the `Change-Id:` line as it is. It links the new patch set to the
  existing review. A changed or removed `Change-Id` opens an unrelated second
  change.
- Read the commit message against the new diff before you push, and correct what
  is no longer true. An amend with `--no-edit` keeps the old message, and
  nothing checks that it still describes the patch.
- Gerrit never overwrites an earlier patch set. Reviewers can diff between them,
  so an amend is safe.
- Before you amend, fetch the current patch set when it is not already the local
  commit. The fetch section says which ref that is and where you fetch it from.

## A Change Inside a Relation Chain

A relation chain is a stack of changes. The commit of each change is the parent
of the next one. `typo3_gerrit_lookup` lists the links of a chain and the
current patch set of each.

Start from the current patch set of the top link. A local stack can still
contain an older patch set with the same `Change-Id`. Fetch the top link and
compare the two:

```bash
git range-diff origin/main..<local top> origin/main..FETCH_HEAD
```

To amend a lower link, commit the fix on top and fold it into that link:

```bash
git commit --fixup=<lower commit>
GIT_SEQUENCE_EDITOR=: git rebase -i --autosquash origin/main
```

Where the fix needs the lower link checked out, amend it there. Then put the
upper links back on it:

```bash
git rebase --onto <amended commit> <old lower commit> <top branch>
```

- Resolve each conflict the amend causes in an upper link. Each link must still
  apply on the link below it.
- Run the tests at each link that changed, not only at the top. Gerrit can merge
  a lower link alone.
- Check that each link still has its own `Change-Id`:
  `git log --format='%h %s %(trailers:key=Change-Id,valueonly)' origin/main..HEAD`.
- Push the top link once. Gerrit makes a new patch set for each link whose
  commit changed. A link whose commit did not change gets none.

A push of the lower link alone leaves the upper changes on its old patch set.
Gerrit then shows that parent as not current, and each upper change needs a
rebase.

To bring one link of a local stack onto current `origin/main`, work in a
worktree on that link:

```bash
git worktree add ../change-<number> <commit of the link>
cd ../change-<number>
git rebase origin/main
git range-diff <old base>..<commit of the link> origin/main..HEAD
```

`git range-diff` shows what the rebase changed in the patch. After the push, the
links above it sit on its old patch set. Tell the user that they need a rebase.
A backport of the same link starts from this worktree. "Release Branches and
Backports" says how.

## Answer a Review Comment

A reply goes into the thread of the comment it answers. Its `unresolved` flag
keeps that thread open or resolves it. A reply is publication, like a push. Post
it when the user asks for it.

`typo3_gerrit_lookup` with the change number lists every comment with what a
reply needs. That is its `id`, `patchSet`, `file` and `line`. The thread state
is `threadUnresolved`.

Write the reply as a `ReviewInput` in a file. `comments` maps a file path to a
list of replies:

```json
{
  "comments": {
    "typo3/sysext/fluid/Classes/ViewHelpers/Form/SelectViewHelper.php": [
      {
        "in_reply_to": "0be009c7_c1375263",
        "line": 68,
        "message": "Agreed. Patch set 2 rewords the commit message.",
        "unresolved": true
      }
    ]
  }
}
```

Post it over ssh, with the patch set the answered comment is on:

```bash
ssh -p 29418 <username>@review.typo3.org gerrit review --json 96975,1 < reply.json
```

- `in_reply_to` takes the `id` of the comment you answer. Without it, the reply
  opens a thread of its own.
- The path and the `line` are the ones of the answered comment. Without a
  `line`, Gerrit files the reply as a comment on the whole file.
- A comment on the change rather than on a file sits under the path
  `/PATCHSET_LEVEL`. It has no line.
- Post on the patch set of the answered comment, which is `patchSet` in the
  lookup. A line number belongs to one patch set. The same number on a later one
  can be other code.
- `unresolved` decides the thread. `true` keeps it open, and `false` resolves
  it. Left out, the reply takes the value of the comment it answers. So a reply
  without the field leaves an open thread open. Set it anyway, so the file says
  what the reply does.
- `--json` reads the input from stdin. It does not combine with `--message`,
  `--submit`, `--abandon`, `--restore`, `--rebase` or `--move`. A top-level
  `message` in the JSON is the summary comment instead.

The REST API takes the same input. It needs an HTTP token from the account
settings page, and the `/a/` prefix on the path:

```bash
curl -u <username>:<token> -H 'Content-Type: application/json' \
  --data @reply.json https://review.typo3.org/a/changes/96975/revisions/1/review
```

Then call `typo3_gerrit_lookup` again. Each reply comes back under the comment
it answers, and `threadUnresolved` says the state of each thread.

Measured on 2026-10-22 against review.typo3.org, which runs Gerrit 3.11.11. The
ssh form above answered three threads on patch set 1 of change 96975. Each reply
came back with its `in_reply_to`, the line of its parent and `unresolved` true.
The field rules are those of Gerrit's `CommentInput` and `ReviewInput`.

## Open a Patch Set on Somebody Else's Change

Anybody may improve a change under review. The improvement goes up as a patch
set on that change rather than as a change of its own. The contribution guide
asks for one thing first. It says: "You can even commit and contribute on other
people's patches - always make sure to ask first, before you do that."

The review server asks for nothing. Gerrit grants `Add Patch Set` to registered
users on `refs/for/*` by default. So Gerrit cannot tell the owner's push from
anybody else's. Only your question to the owner separates the two.

A patch set on somebody else's change is also no last resort. The guide asks a
reviewer to fix a coding guidelines violation and push a new set rather than
vote -1. It says that "voting -1 because of simple CGL violations can easily
scare away people and kill motivation".

You amend the commit exactly as above, and the amend keeps the change its
author's:

- `git commit --amend` leaves the **author** as it was, with name, address and
  author date. It makes you the **committer**. That is the intended shape and
  not something to correct. The author of a change is whoever pushed its first
  patch set. The committer is whoever last touched the commit.
- `git commit --amend --reset-author` overwrites the author, and nothing here
  takes it. The author of a change stays its author however much of the patch
  somebody else wrote. What you contributed is the committer line and the
  comment you leave on the change.
- The `Change-Id` stays as it is. The `commit-msg` hook leaves an existing one
  alone rather than add a second. The id belongs to the change and not to
  whoever pushes.
- Still one commit. `git log --oneline origin/main..HEAD` says so before the
  push, whoever wrote the commit.

Measured on 2026-08-27 in a scratch clone with `Build/git-hooks/commit-msg`
installed. An amend of a commit made under another name left the author line
unchanged. It moved the committer to the local identity. It kept the one
`Change-Id` line and left one commit above the base.

`git cherry-pick` answers the same way: it keeps the author and the `Change-Id`.
So a patch applied to current code is a rebase of that change. A push of it
opens a patch set on it rather than a review of your own.

After the upload, leave the author a comment on the change. The diff between two
patch sets says what moved and never why. So say there anything you decided on
the author's behalf: another anchor, a reworded body, a different `Releases:`
line. The guide's own model is a reviewer who writes "Just pushed a new version
fixing minor CGL stuff. Would be cool if you read through my changes compared to
your version".

Where the author has to decide the change, write only a comment and push no
patch set. The guide votes -1 on a change that "is broken, does not fix the
issue, is bogus, architecturally wrong or collides with other goals". None of
those is a correction somebody else writes into the patch. A patch set there
puts a change the author did not propose under their name. Also write only a
comment while the author has not answered your question.

## The Forge Issue a Change Hangs Off

Every core change names its issue in the commit message with
`Resolves: #<issue number>`. The `commit-msg` hook checks that such a line is
there: a number, not the state of the issue. Gerrit does not ask Forge either.
So nothing refuses a push against a closed issue, and it opens a change that
looks like any other.

Forge is the side that notices. An issue gets a comment from Gerrit Code Review
that links the change when its first patch set arrives. That moves a report to
"Under Review". Whether that also happens on a closed report is a property of
the tracker's own workflow. Nothing here establishes it.

Forge closes a report for five reasons. It went stale, or nobody can reproduce
it. It lies outside the project's goals, it got no feedback, or somebody
abandoned its patch. A change against a closed issue asks every reader to
reverse the decision the issue records. The change itself does not say so.

So settle the closure before the push rather than after it. Reopen the issue
where the reason no longer contains, which is the tracker's step and may need
whoever closed it. Or answer on the change why it stands anyway. No rule
requires the reopen; anyone may contribute a patch to any issue. Otherwise every
reader of the change first asks why somebody closed the issue.

## Release Branches and Backports

```bash
git push origin HEAD:refs/for/13.4
```

Push to a release branch only when the bug exists there and not on `main`. In
the normal case the patch targets `main`, and the core team member who merges
takes care of the backport. The `Releases:` line in the commit message names the
branches the change is meant for.

Do not name every branch where the defect is. A bug fix and a task go to `main`
and to the one line back from it. An older maintained line takes only a fix that
is critical for security or for data consistency. Ask the developer before you
name that line or prepare a backport for it. `Release Targets` in
`core/contribution/commit-messages` has the reason.

Whether a change reaches each branch its `Releases:` line names is one git call
per branch. It writes nothing into the checkout. With the patch set fetched:

```bash
git merge-tree --write-tree --name-only --merge-base FETCH_HEAD~1 origin/<branch> FETCH_HEAD
```

It exits with 1 where anything conflicts, and it names each such path.
`CONFLICT (modify/delete)` is a file the branch does not have.
`CONFLICT (content)` is a hunk the branch changed differently.

A `CONFLICT (content)` in a file the patch adds can come from a file the patch
deletes. Git pairs the deleted file with a similar new file as a rename. The
branch's change to the deleted file then conflicts in the new file. Run the
command again with `-X no-renames`. It names the deleted file as
`CONFLICT (modify/delete)`.

The review server answers mergeability for the target branch alone. Its
`mergeable_into` stays empty for every other branch, because this project names
no branch order.

A backport is a cherry-pick of the merged commit onto the release branch. It
usually starts from Gerrit's "Cherry pick" action. The `Change-Id` of the
original change stays unchanged; that lets Gerrit link the backport to it. You
remove everything below the `Change-Id` line: `Reviewed-by:`, `Tested-by:`, and
the blank lines. You adjust the code to the older branch where it no longer
applies cleanly.

Do not adjust a generated file by hand. The JavaScript and CSS committed beside
a `Build/Sources/` change conflict whenever the two branches' sources diverged
in the same module. Neither side of that conflict is a resolution.
`typo3_rule_lookup` with `documentId="core/contribution/committed-build-output"`
has the resolution. Gerrit's "Cherry pick" action commits the conflict markers
rather than refuse. So search a backport made that way for them before anything
else.

## A Backport Conflict in a Test File

A cherry-pick can stop on a test file that the release branch does not have. An
earlier commit on `main` created the file, and nobody backported that commit.
Git reports `CONFLICT (modify/delete)` and leaves the whole file from `main` in
the working tree.

Do not keep that file. It contains tests for features the release branch does
not have, and it calls APIs that branch does not have.

1. Write the test file again. Put only the tests of this patch into it.
2. Use the APIs of the release branch. A command or a public service can exist
   on `main` alone, so look each one up on the branch.
3. Compare each staged file with the commit on `main`:
   `git diff --cached <main-commit> -- <file>`. You must be able to explain each
   difference by the branch.
4. Commit the backport, then prove that the new tests fail without the fix:

```bash
git checkout HEAD~1 -- <classes the patch changed>
# run the new tests, which must fail now
git checkout HEAD -- <classes the patch changed>
```

Do not use `git stash` for that proof. The fix is in the commit, so the stash
takes nothing away. All worktrees of a checkout also share one stash.
