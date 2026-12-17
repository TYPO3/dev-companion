# Package audit report

Write the report in the skeleton below. Keep every heading, in this order, and
write `None.` under a heading that has nothing. Two audits in one skeleton are
two audits a reader can compare. A heading you leave out reads as a section the
audit never reached.

Every entry keeps the line form the skeleton gives it. Then each line compares
with the same line of another audit. The form has these rules:

- A head field contains its value alone. An explanation beside it goes into a
  finding or under **Open**.
- A finding has every field, in the order the skeleton gives.
- An entry under **Checked and correct**, **Open** and **Dropped** is one line:
  the claim, an em dash and its source. A bold label, a colon or a second
  sentence breaks the line.
- A **Status** cell contains one of its words alone. A surface you read in part
  takes two rows, the part you read and the rest as `unassessed`.
- An `assessed` row cites in **Backed by** the lookup its surface entry names,
  as the trace records it. A surface whose lookup the trace lacks is
  `unassessed`, whatever you read.
- A surface the checkout ships nothing for is `not applicable`. Its row cites
  the listing that shows it, and it needs no lookup. Fetch a surface's hints
  only where it has files to judge.
- A **Rule** line ends on the call that returned the rule, as the trace records
  it. That is the tool and the id or query it took. A rule from the brief names
  `typo3_task_guide`, and a rule you read in the code names its `{path}:{line}`.
  An id the brief or the skill names without its text is no source yet. Fetch it
  with `typo3_hint_lookup` or `typo3_rule_lookup` and cite that call.
- Where no call returned a rule, write
  `- **Rule:** none returned — {what the finding rests on}`. That can be what
  you read in the code or a practice outside TYPO3. Never cite a call that did
  not state the rule. A citation that looks sourced and is not misleads the
  reader who checks it.
- **Description** says in plain words what the package does and what the
  findings mean. It has at most three sentences. Its `Example:` line shows one
  concrete case of what the most severe finding does. Its `Impact:` line says
  who notices the findings, and how.
- A `{path}:{line}` comes from a read of that one file. Output that prints
  several files numbers its own lines, and those are no file's lines.
- A step under **Manual test** is one numbered line in three parts. They are
  what to do, what to watch for and what the step confirms. An em dash separates
  them. Every finding has a step. A finding nobody can see in a running
  installation takes the read or the command that shows it.

The answer opens with the fence, and nothing follows **Not reached** inside it.
After the fence stands at most what happens next. These are the finding numbers
in the order to work them, and the skill that takes each. A summary before the
fence or a recap after it repeats the report in a shape of its own.

A security finding with a proof in published code changes where the report goes.
Published code is the core or an extension other installations install. Report
it to the TYPO3 Security Team at security@typo3.org. Tell nobody else before
that, the extension author included. The team accepts a proof on a running
default installation and no finding from code analysis alone. So say after the
fence that the finding goes to the team. Keep its details out of any public
issue, ticket or chat. A gap in the project's own unpublished code stays with
the project.

The skeleton is the same in the three review skills. The fields of the head, the
severity headings and one field of a finding are this skill's own.

```markdown
# Audit: {package name}

| Field    | Value                                                               |
|----------|---------------------------------------------------------------------|
| Checkout | `standalone`, `inside an installation` or `the installation`        |
| Commit   | {hash of the checkout you read}                                     |
| Ran on   | {TYPO3 version}, `{TYPO3 version}, not booted` or `no installation` |
| Request  | {the surfaces the request named}, or `all`                          |
| Verdict  | {the highest heading below with a finding}, or `Clean`              |

| Package         | Key                                      | Kind                                    | TYPO3                                       | PHP                                       |
|-----------------|------------------------------------------|-----------------------------------------|---------------------------------------------|-------------------------------------------|
| {composer name} | {extension key}, or `none` for a project | `extension`, `sitepackage` or `project` | {the TYPO3 constraint its manifest declares} | {the PHP constraint its manifest declares} |

## Description

{what the package does and what the findings mean for it, in plain words, in at most three sentences}

Example: {one concrete case of what the most severe finding does}

Impact: {who notices the findings, and how: editors, integrators, the sites that install it}

## Critical

### 1. {the finding in one sentence}

- **Where:** `{path}:{line}` or {the runtime registration}
- **Observed:** {the behaviour or the configuration}
- **Rule:** {the rule or documentation it collides with} — {the lookup that answered}
- **Consequence:** {what breaks, for whom, and when somebody would notice}
- **Remediation:** {the scoped change}; check: `{the project check that proves it}`
- **Owner:** {the skill that covers the change, or `unassigned`}
- **Evidence:** {verified: the command, the sink read or the test run} or {reasoned: the reading}

## High

## Medium

## Low

## Recommendation

## Checked and correct

- {surface or claim} — {what you read to establish it}

## Open

- {candidate} — {the reading or the run that would settle it}
- {candidate} — unverified: {the class you did not read}

## Dropped

- {candidate} — {what disproved it, at its path and line}

## Verification

- Ran: `{command}` — {what it printed}
- Not run: {every command typo3_project_describe marks a check that you did not run}

## Manual test

1. {what to do} — {what to watch for} — <`setup`, finding {n}, or the claim it confirms>

## Surfaces

| Surface   | Status                                                  | Backed by        |
|-----------|---------------------------------------------------------|------------------|
| {surface} | assessed, unassessed, not requested or not applicable   | {what you read}  |

## Not reached

- Not reached: {step} — {why}
```

The package table takes one row per package you audit. A project takes its root
package first, then each extension of its own that `typo3_project_describe`
lists. A cell contains one value, as a head field does.

**Checkout** says what the repository root contains. That is the `root`
`typo3_project_describe` answers with. Its `kind` is `composer-project` in all
three cases, so read the `composer.json` at that root:

- `standalone`: that `composer.json` declares the package under audit. A TYPO3
  that `composer install` set up below it for development leaves it standalone.
- `inside an installation`: that `composer.json` is a project, and the package
  sits in a directory below it, such as `packages/{key}`.
- `the installation`: the package under audit is that project, and its **Kind**
  is `project`.

**Ran on** says which core the audit read and whether it answered at runtime:

- `{TYPO3 version}`: an installation booted and answered the lookups.
- `{TYPO3 version}, not booted`: the checkout has a core, for example below
  `.build/vendor`. You read its files or ran tests on it, and no installation
  booted.
- `no installation`: the checkout has no core.

**Owner** names the skill that covers the change. A fix in the package's own PHP
or JavaScript that no skill covers takes `unassigned`. That includes most
security fixes.

Number the findings across the severity headings, so `3` names one finding in
the whole report. A finding the checklist's finding gate leaves unverified
stands under **Open** and under no severity. Its entry names the class you did
not read. The **Surfaces** table is the list step 3 wrote, one row per entry and
in its order.

A **not requested** row names in **Backed by** what a review of it would read:
the lookups and the files. So the reader sees what the rest would take, and can
ask for it from that row.

The answer stands as the example below stands, cut here to one finding. The
**Rule** line ends on its call, and the last line after the fence is the work
order:

```markdown
# Audit: acme/example

| Field    | Value        |
|----------|--------------|
| Checkout | `standalone` |
| Commit   | 1a2b3c4d     |
| Ran on   | 14.3.0       |
| Request  | `all`        |
| Verdict  | High         |

| Package      | Key     | Kind        | TYPO3   | PHP   |
|--------------|---------|-------------|---------|-------|
| acme/example | example | `extension` | ^14.3   | ^8.2  |

## Description

The package copies records in the backend. One query lets an editor change the
database through a record title.

Example: An editor gives a record a title with a quote and SQL after it. The next copy of that record runs that SQL.

Impact: Every site that installs the package is open to its editors.

## Critical

None.

## High

### 1. The query reaches the database with an unquoted title

- **Where:** `Classes/Service/Example.php:42`
- **Observed:** The service concatenates the title into the WHERE clause.
- **Rule:** A value reaches a query as a named parameter — `typo3_hint_lookup` id=security-sinks
- **Consequence:** An editor who controls the title runs SQL on the next copy.
- **Remediation:** Bind the title with `createNamedParameter()`; check: `composer test`
- **Owner:** `unassigned`
- **Evidence:** verified: read `Classes/Service/Example.php:42`

## Medium

None.

## Low

None.

## Recommendation

None.

## Checked and correct

- The declared range — read `composer.json:12`

## Open

- A copy across two pages — `composer test` on an installation settles it

## Dropped

- A deprecated call — the call is gone, at `Classes/Service/Example.php:12`

## Verification

- Ran: `composer lint` — printed no error
- Not run: `composer test`

## Manual test

1. Install the package on 14.3.0, and log in to the backend as an editor — the list module shows the records A, B and C on one page — setup
2. Open `Classes/Service/Example.php` at line 42 — the title goes into the WHERE clause without a named parameter — finding 1
3. Open `composer.json` at line 12 — the constraint is `^14.3` — the declared range

## Surfaces

| Surface  | Status   | Backed by                              |
|----------|----------|----------------------------------------|
| Security | assessed | `typo3_hint_lookup` id=security-sinks  |

## Not reached

- Not reached: a run on a second line — one installation stood here
```

Work 1 first, and give it an owner.
