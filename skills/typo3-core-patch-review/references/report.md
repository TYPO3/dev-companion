# Core patch review report

Write the report in the skeleton below. Keep every heading, in this order, and
write `None.` under a heading that has nothing. Two reviews in one skeleton are
two reviews a reader can compare. A heading you leave out reads as a section the
review never reached.

Every entry keeps the line form the skeleton gives it. Reviews kept every
heading and broke the form below it. As a result, no line compared with the same
line of another review. The form is eight rules:

- A head field contains its value alone. An explanation beside it goes into a
  finding or under **Open**.
- A finding has every field, in the order the skeleton gives.
- An entry under **Checked and correct**, **Open** and **Dropped** is one line:
  the claim, an em dash and its source. A bold label, a colon or a second
  sentence breaks the line.
- A **Status** cell contains one of its words alone. A surface you read in part
  takes two rows, the part you read and the rest as `unassessed`.
- A **Rule** line ends on the call that returned the rule, as the trace records
  it. That is the tool and the id or query it took. A rule from the brief names
  `typo3_task_guide`, and a rule you read in the code names its `{path}:{line}`.
  An id the brief or the skill names without its text is no source yet. Fetch it
  with `typo3_hint_lookup` or `typo3_rule_lookup` and cite that call.
- **Description** says in plain words what the patch changes and why, in at
  most three sentences. A reader who never opened the diff understands it. Its
  `Example:` line shows one concrete case before and after the change. Its
  `Impact:` line says who notices the change, and how.
- A `{path}:{line}` comes from a read of that one file. Output that prints
  several files numbers its own lines, and those are no file's lines.
- A step under **Manual test** is one numbered line in three parts. They are
  what to do, what to watch for and what the step confirms. An em dash separates
  them. Every finding has a step. A finding nobody can see in a running installation takes the read or the
  command that shows it.

The answer opens with the fence, and nothing follows **Not reached** inside it.
After the fence stands at most what happens next. These are the finding numbers
in the order to work them, and the skill that takes each. A summary before the
fence or a recap after it repeats the report in a shape of its own.

The skeleton is the same in the three review skills. The fields of the head, the
severity headings and one field of a finding are this skill's own.

```markdown
# Review: {subject line of the commit under review}

| Field    | Value                                                        |
|----------|--------------------------------------------------------------|
| Change   | {change number}, patch set {n}, or `not pushed`              |
| Commit   | {hash of the patch set}                                      |
| HEAD     | {hash of the checkout's HEAD}                                |
| Target   | {branch}                                                     |
| Releases | {the branches `Releases:` names}                             |
| Issue    | #{number} — {title of the issue}                             |
| Fetched  | {every ref this review fetched}, or `not fetched`            |
| Read on  | {date of the last typo3_gerrit_lookup}                       |
| Verdict  | {the highest heading below with a finding}, or `Ready`       |

## Description

{what the patch changes and why, in plain words, in at most three sentences}

Example: {one concrete case, before the patch and after it}

Impact: {who notices the change, and how: editors, integrators, extension authors}

## Blocks submission

### 1. {the finding in one sentence}

- **Where:** `{path}:{line}`
- **Observed:** {what the patch does there}
- **Rule:** {the rule or behaviour it collides with} — {the lookup that answered}
- **Consequence:** {what breaks, for whom, and when somebody would notice}
- **Remediation:** {the smallest change that settles it}
- **Introduced:** {by this patch, or pre-existing}
- **Evidence:** {verified: the command, the probe or the code read} or {reasoned: the reading}

## Sent back in review

## Worth a change

## Checked and correct

- {surface or claim} — {what you read to establish it}

## Open

- {candidate} — {the reading or the run that would settle it}

## Dropped

- {candidate} — {what disproved it, at its path and line}

## Verification

- Ran: `{command}` — {what it printed}
- Not run: {every suite in typo3_test_run_guide's `verifying` that nobody started} — {one of five reasons: it writes into the checkout; the question you asked and its answer; no worktree stood and nobody was there to ask; skipped to finish faster; core-ci voted Verified +1 on patch set {n}, the current one}

## Manual test

1. {what to do} — {what to watch for} — <`setup`, finding {n}, or the claim it confirms>

## Surfaces

| Surface                        | Status                                     | Backed by        |
|--------------------------------|--------------------------------------------|------------------|
| Gain                           | assessed, unassessed or not applicable     | {what you read}  |
| Public API                     |                                            |                  |
| Behaviour                      |                                            |                  |
| Compatibility                  |                                            |                  |
| Tests                          |                                            |                  |
| Documentation and changelog    |                                            |                  |
| Commit shape                   |                                            |                  |
| Prose                          |                                            |                  |
| Review readiness               |                                            |                  |
| The review this patch is in    |                                            |                  |
| The chain this change sits in  |                                            |                  |
| Security                       |                                            |                  |
| The working tree               |                                            |                  |

## Not reached

- Not reached: {step} — {why}
```

Number the findings across the severity headings, so `3` names one finding in
the whole report. A finding whose evidence is reasoned says so in its
**Evidence** line. A reader weighs a pasted error and a reading differently.

The answer stands as the example below stands, cut here to one finding. The
**Rule** line ends on its call, and the last line after the fence is the work
order:

```markdown
# Review: [BUGFIX] Keep the sort order of a copied record

| Field    | Value                                                        |
|----------|--------------------------------------------------------------|
| Change   | 90000, patch set 2                                           |
| Commit   | 1a2b3c4d                                                     |
| HEAD     | 5e6f7a8b                                                     |
| Target   | main                                                         |
| Releases | main                                                         |
| Issue    | #100000 — Copied record lands at the end of the list         |
| Fetched  | refs/changes/00/90000/2                                      |
| Read on  | 2026-01-15                                                   |
| Verdict  | Blocks submission                                            |

## Description

The patch keeps the place of a record that an editor copies. Before it, a copy
always landed at the end of the list.

Example: An editor copies the record "Team" after "About us". Before the patch the copy lands at the end of the list, and after it the copy sits below "About us".

Impact: Editors see a copy directly after the record they chose.

## Blocks submission

### 1. The query reaches the database with an unquoted title

- **Where:** `typo3/sysext/backend/Classes/Example.php:42`
- **Observed:** The patch concatenates the title into the WHERE clause.
- **Rule:** A value reaches a query as a named parameter — `typo3_hint_lookup` id=security-sinks
- **Consequence:** An editor who controls the title runs SQL on the next copy.
- **Remediation:** Bind the title with `createNamedParameter()`.
- **Introduced:** by this patch
- **Evidence:** verified: read `typo3/sysext/backend/Classes/Example.php:42`

## Sent back in review

None.

## Worth a change

None.

## Checked and correct

- The sort order after a copy — read `typo3/sysext/backend/Classes/Example.php:50`

## Open

- A copy across two pages — the functional suite of the backend settles it

## Dropped

- A missing changelog — the patch adds no API, at `typo3/sysext/backend/Classes/Example.php:12`

## Verification

- Ran: `git log -1 --format=%H` — printed the commit in the head
- Not run: the functional suite — skipped to finish faster

## Manual test

1. Set up the target branch without the patch, and log in to the backend as an editor — the list module shows the records A, B and C on one page — setup
2. Copy the record B after the record C — the copy lands at the end of the list, as the issue says — the issue
3. Apply refs/changes/00/90000/2, and flush all caches — the backend loads without an error — setup
4. Copy the record B after the record C again — the copy lands directly after C — the sort order after a copy
5. Open `typo3/sysext/backend/Classes/Example.php` at line 42 — the title goes into the WHERE clause without a named parameter — finding 1

## Surfaces

| Surface   | Status   | Backed by                                  |
|-----------|----------|--------------------------------------------|
| Behaviour | assessed | `typo3/sysext/backend/Classes/Example.php` |
| Security  | assessed | `typo3_hint_lookup` id=security-sinks      |

## Not reached

- Not reached: the review this patch is in — no reviewer had commented
```

Work 1 first, with `typo3-core-patch-development`.
