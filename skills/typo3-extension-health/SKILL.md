---
name: typo3-extension-health
description: 'Review a TYPO3 project, sitepackage or extension against its checkout and active installation and put it right — "look over my repository and fix it": TCA, services, backend modules, content elements, site sets, TypoScript, Fluid, labels, icons, security boundaries and deprecated APIs. The audit reports first; nothing is changed before the list is agreed.'
compatibility: Needs the typo3-dev-companion MCP server, which provides every lookup this workflow calls and publishes this skill together with the references/base.md it opens on. Install it from github.com/TYPO3/dev-companion and run typo3-dev-companion install in the project. A copy taken out of that repository's skills directory alone has neither the tools nor that base file.
---

# TYPO3 Extension Health

This skill covers the state of a whole package. That is what is wrong with it,
what each finding is worth, and which skill takes it on. It also covers the work
on the agreed list until the list is empty. A request for either half starts
here. It stops at a change in the area of another skill. It also stops at a
single change somebody proposes against the package.

**The agreed list is the gate between the two halves.** Edit nothing before the
user agreed to it, whatever the request asked for. A request for a review ends
with the report. A request for changes passes through the same report on its way
to them.

Keep this skill as routing, assessment and order. It contains no TYPO3 fact that
depends on a version.

## Steps at a glance

1. Work through the base.
2. Read the checklist.
3. Write the surface list into your reply.
4. Narrow the reading to the surfaces the request names, never the list.
5. In a project, run `composer audit --locked`.

Then ask for the conventions of each surface, read the checkout and write the
report. A request for a review ends there. A request for changes continues with
[references/working-the-list.md](references/working-the-list.md), which has
steps of its own.

## Establish scope and evidence

1. Work through [references/base.md](references/base.md) first. It fixes the
   order every task starts in. In an assessment that order matters most: a rule
   you fetch after the reading only confirms a verdict.

2. Read [references/checklist.md](references/checklist.md). It gives the audit
   surfaces, the finding gate and the severity rubric.

3. Write the surface list down before you open a single file. Write it into your
   reply, one line per surface, so the reader sees what you will cover before
   you read. A client with a task list takes the items there too.

   - `typo3_task_guide` with `changeType="audit"` returns the surfaces as
     `surfaces`. That answer is the list to write.
   - Take the checklist's surfaces, narrowed to the ones this kind of checkout
     can have.
   - Each entry names its `lookup`. Write that call beside the surface.
   - A subsystem the checkout ships that no entry names gets a row of its own.

   The report closes on this same list, with every entry answered.

   A surface is in scope because the checklist names it, not because the file
   tree shows it. A file listing cannot show a manual nobody wrote, a test that
   does not exist or an absent documentation tree. Those absences are often the
   finding. So derive the list from the checklist and
   `typo3_extension_describe`. Then let the reading answer it.

4. Where the request names what it is about, read only the surfaces it names.
   Examples are security only, configuration only, or one subsystem. Mark the
   rest **not requested** on that same list. The request narrows the reading,
   never the list.

   An entry nobody asked about takes one line. That line says what a review of
   the surface would read: the lookups and the files. Without the entry, the
   reader cannot ask for the rest. A request that names no surface is not a
   focused one, and you read every entry.

5. In a project, run `composer audit --locked` before you read the checkout. It
   reads the lock file and changes nothing. Where the lock is behind its
   upstream, the upstream can have the fix already. So check the upstream lock
   before you report an advisory as a finding.

## Ask before you judge, on every surface in scope

The surface list says which surfaces are in play, and the reading says what is
there. Neither says whether it is right. The conventions say that. Ask for them
**before** you form a view of the subsystem, not to confirm a view you already
have. Make these calls for each surface in scope:

- `typo3_hint_lookup` with the subsystem's concrete paths and a short English
  description. Send one query per surface. A broad query is no evidence about a
  subsystem. Neither is a query that states a finding you already formed.

  A surface can have no files in the checkout. Ask for it by the hint ids that
  `surfaces` names for it. Its absence is often the finding, and you have no
  paths to pass.

- The runtime lookup for the surface, where one exists. The base names each one
  and what it adds after the extension answer. An audit makes that call per
  surface in scope. An answer from what the package declares is about the
  package, not about this installation.

- `typo3_documentation_lookup` with several short English queries and the target
  version, where an official API or configuration detail decides the finding.
  Ask it each time a surface raises "does this still work here". The base says
  why the changelog cannot answer that.

- `typo3_ter_lookup` with the extension key, on the package surface. It says
  what the Extension Repository has published. The package itself cannot answer
  that. `ext_emconf.php` names the version under release and keeps that name
  after the release. So a published checkout reads exactly like an unpublished
  one. Where the Extension Repository has no entry for the key, report that as
  the answer. It is not a finding. An extension that ships only through Composer
  has no entry there.

Read the checkout for what none of those can know. That is the files, the
registrations, the tests, the documentation and the conventions the project
follows.

### How to judge what you read

- Read every rule in both directions. It says what new code should do. It also
  says what this checkout already does wrong.

- A file that follows the opposite of a rule is a finding, not a local style to
  keep. The project's own habits are part of the assessment, so consistency with
  them establishes nothing.

- The absence of an optional subsystem is not a defect.

- A surface that is present and that nobody asked about is **unassessed**, and
  unassessed is not clean. Say so in the result. Otherwise a defect nobody
  looked for reads like an absent defect.

- Tell a verified violation apart from a recommendation and from missing
  evidence.

- Report the deprecation sweep of the base the same way. A review that found
  nothing says the sweep ran and came back empty, with the majors it covered.
  Otherwise a reader cannot tell an empty sweep from one that never ran.

### A declared major the installation does not supply

The base's first step reports `coreConstraint` beside `typo3Version`. A finding
that depends on the version is true on the installed major. Where the constraint
names only the installed major, this is one line on the coverage list and no
call. Where it names a major the installation does not supply, that gap applies
to every such finding.

Two procedures close the gap. This skill does not repeat them:

- `typo3_rule_lookup` with
  `documentId="extension/compatibility/a-declared-major-that-is-not-installed"`.
  It says whether the API the code calls exists on the other major. It reads
  that branch one symbol at a time, not the package as a whole.

- `typo3_rule_lookup` with
  `documentId="extension/compatibility/running-on-a-declared-major-that-is-not-installed"`.
  Use it where you must run the claim instead of read it. It says what the
  repository's own pipeline already covers. Read that before you install
  anything. It also says how a separate Composer root sets up the other major.

A declared major above the installed one needs its breaking changes read first.
A review may skip the deprecation sweep of the base. It may not skip these. The
review brief names that call in `owed`, with the package's PHP as its paths.
Check each entry it returns against the files that entry names. A check that
runs on the installed major clears none of these entries, because its analysis
reads the installed core. Read each file an entry names, or report the entry
under **Open**.

Where you run neither procedure, report the gap. Do not claim the finding for
the whole declared range. The finding is true where you established it. Name the
majors you did not establish it on.

## Report

**Write the report in the skeleton of
[references/report.md](references/report.md), every heading in its order and
every entry in its line form.** The three review skills share that skeleton, so
two audits compare section by section.

- Open on a description of the package and its findings in plain words, with
  their impact and one concrete example. Explain it to a reader who never opened
  the package.

- Order the findings by severity. Each finding has the fields the skeleton gives
  it. Those fields are the finding gate of the checklist.

- Beside the findings, report what you raised while you read and dropped, with
  what dropped it. The checklist section *When a candidate may be dropped* sets
  the bar. A candidate you could neither establish nor disprove is open, not
  dropped.

- Give the manual test: the steps a reader follows to confirm each finding by
  hand. Each step says what to do and what to watch for.

- Close on coverage, not on a summary. Coverage is the surface list written in
  step 3. Every entry in it has a mark: assessed, unassessed, not requested or
  not applicable. It is that list and not a recollection at the end. A summary
  from memory reports what you noticed you skipped, never what you never
  reached.

- **An assessed row cites the lookup its entry names.** A surface you read and
  never asked about is unassessed. The reading alone cannot say whether it is
  right. A surface the checkout ships nothing for is not applicable, and it
  needs no lookup. The file listing that shows it is enough.

- In a focused review, the focus row covers the code you read for the focus. A
  TCA file or a template that you read for security belongs to the security row
  and its lookup. Its own surface stays **not requested**.
- Unassessed and not requested both mean that you established nothing there, and
  they are not the same thing. Unassessed is a gap of this review. Not requested
  is what the request left out. Say which of the two per entry, and let neither
  read as clean.

Without the list, a thorough report and a narrow one look alike. A report that
reads fewer surfaces finds fewer defects, and then it looks as thorough.

### The form of the report

**The report is markdown the reader can copy, and the answer is where it goes.**
People move an audit into an issue, a ticket or a chat, and rendered output does
not survive the move. Put the whole report in one fenced `markdown` block, with
a fence of four backticks. A client that renders the answer copies rendered
text, and the fence keeps the source. Write it to a file only where the caller
asks for one, at a path outside the checkout under assessment.

**The answer opens with that fence.** Write no sentence before it. That includes
the sentence about which checks ran and that nothing changed. It belongs under
**Verification**. This rule is for the final answer. The surface list of step 3
is an interim message before you read.

**A security finding with a proof in published code goes to the TYPO3 Security
Team, not into the copy.** The report reference says how.

**A document the caller asks for is this report, in this order and with every
part above.** A summary in another shape drops the ranks, the paths, the dropped
candidates and the coverage. A reader checks an audit by those.

### Where a review ends

**A request that asked for a review ends here.** Report, name the skill for each
finding, and stop. An instruction to change the package asks for the rest: "fix
it", "put that right", "do the first three". It arrives after the report.

**A question about a finding is not that instruction.** "Is that really
breaking", "why is that one high" and "are you sure" ask for evidence, not for a
change. Where a sentence could be either, ask which the user meant.

A review that changes nothing still runs the checks `typo3_project_describe`
marks. Some of them write a cache file into the checkout. So read `git status`
after them, and report what they printed and wrote under **Verification**.

Where `typo3_project_describe` is absent, sort the scripts in `composer.json` by
their bodies yourself:

- A linter or an analyser reports and changes nothing. It is a check.
- A command that writes into the checkout is a change: a fixer, a build,
  `composer install`. Its dry-run form is the check, such as
  `php-cs-fixer fix --dry-run` or `rector process --dry-run`.
- A test suite runs the code of the project, and its body does not say what it
  writes. Run it, and read `git status` after it.

Name the rule you sorted by under **Verification**.

A focused review runs the checks that concern a surface it reads. It lists every
other check under **Not run**, with the reason that it concerns no surface in
scope.

## After the report

The work on the findings is in
[references/working-the-list.md](references/working-the-list.md). **Read that
file only after the user asks for a change to the package.** A request for a
review ends with the report and never needs it.

## Where this skill stops

- **A change in the area of another skill** goes to that skill. Those are
  `typo3-extension-testing`, `typo3-extension-documentation`,
  `typo3-backend-module-development`, `typo3-content-element-development` and
  `typo3-extension-upgrade`. Give that skill the item, and let it do the work.

- **The result of the sweep.** What the sweep returned goes to
  `typo3-extension-upgrade` whole. That skill covers the move of the package to
  another supported range. It also sets the order of the deprecations. Where you
  give it one deprecation at a time, you set that order instead.

- **One change proposed against the package**, such as a pull request, a patch
  or a branch, is `typo3-extension-patch-review`. You judge it against its diff,
  not against the whole repository.
