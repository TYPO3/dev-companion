# A chain of changes

Read this when `typo3_gerrit_lookup` returns a `chain` with more than one open
link. A large refactoring arrives as a chain. "Rebase the chain" names this case
directly.

## Read the chain before the fetch

Take six things from it:

- **Which links are still open.** You must move those, and their number is the
  number of commits to move. The merged links below them are already on the
  branch, or should be.

- **Whether the merged link below is an ancestor.** Compare `mergedAs` with
  `commit` on that link. Unequal, the link merged as a revision the chain never
  sat on, and `git merge-base --is-ancestor` answers no. Skip that link in the
  move, because its content is on the branch already as `mergedAs`. Some of the
  conflicts follow from that one difference. Nothing in a checkout shows it.

- **How far the chain is behind.** The change has `parent` and `branchTip`.
  Equal, it is current on its branch. Otherwise the answer names the
  `git rev-list --count` that counts the commits in between.

- **The move goes link by link.** One change is `git cherry-pick FETCH_HEAD`.
  A chain is one `git cherry-pick {commit}` per open link, the lowest first.
  Take each link's `currentCommit`, which is the revision under review. Where
  it differs from `commit`, the chain holds an older patch set of that link.
  Name in the report each link you moved at a newer patch set than the chain
  holds. Name the branch `review/{change number}` after
  the **tip** change. That is the one the request named.

- **A later amend takes two steps.** You cannot amend a fix that belongs to a
  lower commit from the tip. Detach to that commit, amend, apply again what sat
  on top, and move the branch. Plan for it from the start. A rebuild of the
  output in every link is one step instead. `typo3_rule_lookup` with
  `documentId="core/contribution/committed-build-output"` gives it, section
  "Rebuilding Every Commit of a Chain".

- **Which links fail.** Every link has its labels. A link that Verified rejects
  names the core-ci jobs that failed, each with its log. A rebase that rebuilds
  output must know whether the build is the failure.

## A stop partway up the chain

A conflict that stops the work at one link leaves the links below it applied.
They are a result. The person who moves the rest starts from them.

- **End only the pick that stopped.** After a pick of one link,
  `git cherry-pick --abort` returns to the link below it.
- **A range loses them.** After `git cherry-pick BASE..TIP`, `--abort` undoes
  every link of the range, the applied ones too. Run `git reset --merge` and
  then `git cherry-pick --quit` instead. Both keep the commits made so far.
- **Keep the branch.** Report `applied N of M, stopped at {change number}`.
  Name the files and hunks that stopped it, the branch and its commit. Give the
  command that deletes the branch.

## Whose chain it is

A chain is often the requester's own. The section "Whose change it is" in
[checklist.md](checklist.md) says how you find the owner of each link. It also
says which stop rules fall away on the requester's own links.

## Your own chain, with its content unchanged

A rebase of the requester's own chain is option 3 on every link. The requester
may be the owner of every link. Then three steps fall away: the ask, the comment
on the change, and the stop. That stop is the one at a conflict the change does
not decide.

The rest stays, in this order:

- **The target branch**, established before anything moves.
- **The build in every link**, where the chain commits build output. The rebuild
  section named in "A later amend takes two steps" gives it.
- **`git range-diff`** from the old range to the new one. `=` on every link
  proves that neither the content nor the message moved.
- **The deprecation sweep** of the base order. The code under the chain moved.
  The sweep says whether it deprecated something a link calls. Narrow it with
  the tag of each system extension the chain touches.
- **The checks on the new base.** `typo3_test_run_guide` with the paths the
  chain touches names them. A run before the rebase says nothing about the new
  base.
- **The push, in `typo3-core-patch-development`.** Where every link came back
  `=`, that skill needs only its rebase section and the push. The message, the
  changelog entry and the review stay as they were pushed.
