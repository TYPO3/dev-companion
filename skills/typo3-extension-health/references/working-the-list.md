# Work the Agreed List

This is the second half of `typo3-extension-health`. Read it after the user
asked for a change to the package. The report and the checklist stay as
`SKILL.md` names them.

## Agree the list before anything changes

1. Write one item per finding, in the severity order of the report. Each item
   gives:

   - what the finding is, and the file or registration it is about;
   - its severity;
   - the skill that covers it;
   - its state.

   A finding the report left open is an item too. So is a surface the report
   marked unassessed. The work on those items is to establish what the audit
   could not.

2. Establish what the repository already contains for each item, and write it on
   the item before you show the list. A finding already fixed on an unmerged
   branch reads like one nobody touched. Then only the maintainer can tell the
   two apart.

   Read more than the open pull requests. Also read the branches pushed without
   one, and the maintained release lines. A branch without a pull request is the
   one a reader misses. It is where a maintainer's unfinished work sits.

   Beside its own state, each item gets one of three marks:

   - **untouched**: nothing in the repository addresses it.
   - **addressed**: a named branch or pull request changes it.
   - **colliding**: an unmerged change reaches the same places without a settled
     finding.

   The section "Read what a branch already contains" says how to find that out.

3. Show that list whole. Let the maintainer cut items, reorder them or stop
   before you make a single change. Do not start the work while you show the
   list. No later step can repair a skip of this one. Where the list arrives
   together with its changes, the maintainer had no chance to disagree.

4. Keep the list in the session, not in the repository. Report the state of each
   item as the work goes. A worklist committed into somebody's history is a file
   nobody asked for, and somebody has to remove it again. The history keeps the
   commits the items produced.

A request can arrive with a report from an earlier session. Read it whole rather
than run the audit again. Say which of the two you built the list from. That
report is evidence about the checkout as it stood then.

### Read what a branch already contains

Run `git fetch --prune` first. Compare each branch against the base it targets,
not against the one the audit ran on. Otherwise the remote-tracking branches
answer for a state that has moved.

-3. `git diff --name-only {base}...{branch}` names the files the branch touches.
   A branch that names none contains nothing the base does not already have.

-2. Then run `git diff {base} {branch} -- {those files}`. An empty diff means
   one thing: **the base already contains what the branch has in those files**.

-1. A non-empty diff does not mean that the branch contains something new. A fix
   that landed and a file the base edited later give the same non-empty diff. So
   read the diff against the finding. Do not count it.

Two shortcuts do not answer this question:

- `git cherry` compares patch ids and calls a squash-merged branch fully
  outstanding.
- An unrestricted two-dot diff reports how far behind the branch is.

The branch listing covers the pull requests opened from the repository itself.
One opened from a fork is reachable only through the forge. That reading is
`gh pr list --json number,title,headRefName,files`. It needs a GitHub remote,
the `gh` tool and a login. Assume none of the three. Where it does not answer,
say that you did not read the pull requests and ask the maintainer. Do not
report the branches as the whole surface.

An addressed item stays on the list. An unmerged branch contains a claim about
the finding rather than the fix. So read it against the finding, the way you
read the checkout. Remove it from the list only where the checklist section
*When a candidate may be dropped* permits the drop.

## Work the list off item by item

5. Take the items in the order of the list, grouped by the skill that covers
   them. Activate each skill once for all its items, not once per finding. That
   skill decides how its own area changes.

   Where the list came from a review, you skipped the deprecation sweep of the
   base, because you wrote nothing. Run it now, before the first item. That is
   one call per declared major, over the paths the items name. A session that
   comes back here with the base already read often forgets the sweep.

6. **Invoke the skill that covers them.** Pass it only the scope and the
    verified behaviour it needs: the finding, its evidence and the paths. Stop
    before you edit files in the area of another skill. Name that skill in the
    report whether or not the user asked for fixes. A reader who decides what to
    do next needs it too.

7. Where no skill covers an item, work it here only where the project's own
    checks prove the change. Change nothing wider than the finding, and run the
    check that covers it. An item nothing here can prove goes back unassigned in
    the final report. Such a finding shows an area that no skill covers yet. A
    change you make on your own judgement hides that area.

8. Settle where the change lands before the first commit:

    - which branch the commits go on;
    - whether the pull request squashes;
    - which released lines get the fix.

    That is the repository's own policy, and nothing here reads it. Ask the
    maintainer before you push a branch and before you open a pull request. A
    branch listing and a tag scheme are not that answer. They say which branches
    exist, never which ones are still supported.

    The core fixes on the main branch and cherry-picks down. That is the core's
    own process and the default nowhere else. Ask once and work from the answer.
    Keep it in the session, as you keep the list.

9. Commit per item, or per group of items in the area of one skill. Write the
    message with `typo3_commit_message_guide` and `workflow="project"`. Say in
    it which item the commit closed. A session that ends halfway is read from
    the log. A log that names the finding each commit closed shows how far the
    work got.

## Close the work

10. Run the audit again on the worked list. Do not only read the files it
    changed. The environment that writes a file can still rewrite one that reads
    correctly. The difference shows only once that environment runs again. A
    read of your own diff does not show that the finding is gone.

11. Report what remains:

    - the items still open;
    - the items dropped, with what dropped them;
    - the items sent back unassigned;
    - every finding the audit left open or unassessed that this work did not
      settle.

    In a summary, a reader cannot tell a finished list from an abandoned one.
