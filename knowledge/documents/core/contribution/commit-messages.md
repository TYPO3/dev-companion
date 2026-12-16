---
description: >-
  Who reads a core commit message, and the subject line, the body and the trailers it has, Gerrit's own among them.
whenToUse: >-
  When you write or amend the message of a patch to the core, which is the only repository these rules describe.
hints: []
---

# TYPO3 Core Commit Message Rules

Source:
https://docs.typo3.org/m/typo3/guide-contributionworkflow/main/en-us/Appendix/CommitMessage.html

A TYPO3 core commit message is part of the contribution workflow, and tools
check it. Keep this document in line with the official TYPO3 Core Contribution
Guide.

## Who Reads It

- A person who wants to know what the commit did reads a commit message. They
  read it in `git log`, in a blame, in a review.
- Write it in plain English, and only as long as that answer needs.
- The diff shows the detail, so the message does not repeat it. Nothing here
  asks for a full account of the change.

## Keep It Current

**The message describes the commit as it is now.** An amend, a fixup, a resolved
conflict or a backport can make a sentence of it false.

After each change, and before each push:

1. Read the whole message against the whole diff of the commit, not against the
   last change alone.
2. Check the subject, each sentence of the body and each trailer. Does the diff
   still do what the sentence says?
3. Correct what is no longer true. Add a decision the change brought. Remove
   what the commit no longer does.
4. Pass the corrected message to `typo3_commit_message_guide` with
   `workflow="core"`.

Describe the result and not its history. "Address review comments" belongs in
the review and not in the message. The `Change-Id:` line stays as it is.

## Which Keyword a Change Has

The keyword says what the change does for the person it helps. Name that person
first: an editor, an integrator, an extension author or a core developer. Then
compare what they can do before the change and after it.

- `[BUGFIX]`: something the version already offers did not work for them, and
  now it does. A control nobody can operate is broken, also where no error
  appears.
- `[FEATURE]`: they can do something the version never offered.
- `[TASK]`: they can do the same as before. The change makes it easier to use,
  or it changes the code alone.

What the code needs for that does not decide the keyword. A new endpoint, class
or component that a fix needs is the means, and the change stays a `[BUGFIX]`.
The size of the diff does not decide it either.

- A user interface that nobody could operate gets a `[BUGFIX]`. One that worked
  and is now clearer gets a `[TASK]`. One with a new ability gets a `[FEATURE]`.
- An addition that extension authors are meant to use is a `[FEATURE]` for them.
  Mark the means of a fix `@internal`, or put the public API into a change of
  its own.
- `[BUGFIX] Offload decorative thumbnail generation in file list` is the
  precedent. It adds an endpoint and a web component, and its trailer names two
  release lines beside `main`.

**Judge it from the side of the person it helps, and write that judgement
down.** Imagine that you announce the change to them as new. Where they would
answer "that was always there, it was only broken", it is a `[BUGFIX]`.

- A technical cause explains a defect. It does not make the behavior correct.
  The person sees a control that fails, and not the reason for it.
- A thing that was always broken does not become a feature because it works now.
  How long the defect existed says nothing about the keyword.
- An issue somebody closed earlier is not a judgement either. Read the reason
  for the closure, and judge the effect again.
- Several reports of one problem show that people do not understand the
  behavior. That is evidence of a defect, also where each report got an
  explanation.
- The limit is what the version offers. A control, a documented ability or the
  same action that works in another place is an offer. An expectation alone is a
  wish.
- The keyword is a public statement. A repair announced as a feature tells
  people that the project did not see the defect.

Keep three questions apart. The effect on the person decides the keyword. The
size, the risk and the security decide the backport. What an administrator has
to know decides what the patch documents. A new table or setting is an argument
for the second and the third question, and not for the first.

The keyword decides which branches the change can reach. A fix under `[FEATURE]`
reaches `main` alone, and the people with the defect do not get it. A feature
under `[BUGFIX]` brings new functionality to a release line that takes none.

The official appendix defines a `[BUGFIX]` as a fix for a bug and a `[FEATURE]`
as a new feature. It does not settle the cases above. Those are this server's
reading.

## Summary Line

- Start with one of `[BUGFIX]`, `[FEATURE]`, `[TASK]`, or `[DOCS]`.
- Add `[!!!]` before the keyword for a breaking change.
- `[!!!]` is the only prefix a merge-ready subject has.
- Do not use `[SECURITY]` unless the TYPO3 Security Team handles the change.
- Keep the whole subject line below 52 characters if possible. The keyword
  prefix counts, so `[BUGFIX]` spends nine of them and leaves the summary 43.
- Use the imperative present tense, for example `Fix`, `Add`, `Improve`, or
  `Remove`.
- Describe what the patch changes, not what used to be broken.
- Start the summary text after the keyword with a capital letter.
- Avoid `EXT:some_extension` in the subject when the changed files already make
  the extension context clear.

## Work in Progress

- `[WIP]` and `[POC]` go before the keyword, where `[!!!]` goes:
  `[WIP][BUGFIX] Parse User TSConfig for user settings`. They mark a state, not
  a kind of change: work in progress, and proof of concept.
- Nobody offers a change with one of them for merge. Both come off before the
  merge, and no merged commit has either.
- People write `[POC]` as `[PoC]` as often as not, and the two are the same
  marker.
- Gerrit says the same thing to the review server rather than to a reader. A
  push with `%wip` opens the change as work in progress.

## Body

- Separate the summary and the body with a blank line.
- Every commit message has a body, and the body is short: one or two sentences.
- The body states the decision behind the change. It also states what matters
  and the code does not show. A reviewer has to look out for exactly that.
- Leave out what the diff shows. "The button now has the class `btn-primary`" is
  in the diff. The decision that put it there belongs in the body.
- Leave out what is incidental: how somebody found the problem, the steps before
  the solution, the files the change touched.
- Do not repeat reproduction instructions from the Forge issue.
- Wrap body lines by hand at 72 characters.
- Write the body as short, precise prose rather than as a list. One list item
  that is a sentence makes the body a list. A list of class or rule names beside
  a paragraph is an enumeration and stays.
- Name no count of what the change touched. "In 68 files", "in four spellings",
  "12 occurrences": the number is in the diff. A reviewer asks you to take a
  count out of the body.
- Name no file path and no fully qualified class name. The diff shows both. A
  short class or method name stays where the sentence needs it.
- Describe what the change does, as behaviour. A list of the methods, classes
  and tests the change adds is in the diff. A vague sentence such as "Improve
  the handling of sites" says nothing a reader can check.
- Every sentence says something the reader needs. Delete a sentence that
  restates the one before it, and a chain of "Thus" sentences that only connects
  the others.

The four rules above go further than the official appendix. They are this
server's rules for every core body. `typo3_commit_message_guide` reports a body
that has a list or a path.

Rejected, from a body of five paragraphs:

```
The new internal service `WebMountSiteFinder` finds the sites that a
backend user has access to:

- An admin has access to all sites.
- A non-admin backend user has access to a site if its site root
  page is a web mount or is below a web mount. `isInWebMount()`
  checks this.

`isInWebMount()` needs the ancestry of each site root page. The new
method `PageAncestryResolver::resolveMultiple()` resolves the
ancestries of all site root pages with one query. Thus the number of
queries does not depend on the number of sites.
```

Accepted, the whole body of the same change:

```
The redirects module now shows the hosts of every site whose root page
is a web mount or is below a web mount, as isInWebMount() decides.
WebMountSiteFinder resolves the ancestries of all site root pages with
one query, so the number of queries does not grow with the number of
sites.
```

## The Longest Line The Hook Accepts

The hook accepts a line of 72 characters and refuses a line of 73.
`Build/git-hooks/commit-msg` draws that boundary in `checkForLineLength()`. That
is `grep -q -E '^[^#].{72}'`: one character for `[^#]` and 72 after it. So 73 is
the shortest line that matches.

- The hook measures every line, not only the body. It reads the subject, the
  trailers and the `Change-Id:` it writes the same way. A line that starts with
  `#` is the only exemption.
- The checkout's own `AGENTS.md` puts it as "no line of the message may reach 72
  characters". That is one character stricter than the hook it cites. Where you
  read the two together, the hook is what refuses a commit.
- `typo3_commit_message_guide` wraps a core body at 71, one under the hook. So a
  draft it returns with no `body-line-too-long` check passes the hook and the
  checkout's `AGENTS.md` alike.
- The check is the same on every maintained branch. So the branch a patch
  targets does not change it.

## Relationships

- `Resolves: #12345` is required.
- Several resolved issues need one `Resolves:` line per issue.
- `Related: #12345` is optional and cannot replace `Resolves:`.
- `Releases: main, 13.4` lists the target versions.
- Do not create or change `Change-Id:` by hand. The commit hook creates it. Keep
  it when you amend an existing Gerrit patch set.

## Release Targets

- `Releases:` names branches: `main` and the maintained release lines, comma
  separated.
- Which lines those are changes with every LTS release and every support window
  that closes. So it is a lookup and not a rule to remember.
  `typo3_commit_message_guide` names them where you leave the trailer out. It
  reports a branch that is out of regular support as an error.
- A line out of regular support still has releases, and the ELTS partners make
  them. A patch you push to Gerrit does not reach those releases.
- The branch list in a checkout does not answer this. `git branch -r` reaches
  back to `TYPO3_3-6`. A count of `Releases:` trailers on recent commits samples
  what other changes needed rather than what this one does.
- Which of the maintained lines a change reaches is your judgement of where the
  defect is. The trailer claims that you verified the defect there. You verify
  it when you read the changed file on each branch you name.
- A feature, a deprecation and a breaking change go to `main`. A backport of one
  happens, and it is the release managers' call. `origin/main..origin/13.4`
  contains three `[FEATURE]` commits against 969 `[BUGFIX]` ones, and
  `origin/main..origin/14.3` contains none at all.
- A bug fix and a task go to `main` and to the one release line back from it. A
  defect present on an older maintained line does not put that line in the
  trailer.
- The support phase of the line is the reason. For 18 months after its LTS
  release, a line gets regular bug fixes. After that it gets only security and
  critical fixes, and then ELTS follows. https://typo3.org/cms/roadmap states
  the two phases. `https://get.typo3.org/api/v1/major/13` gives the LTS release
  date of a major as `release_date`.
- A line in its second phase takes no backport by default. The exception is a
  fix that is critical for security or for data consistency.
- The developer decides that exception, and you do not. Ask before you name the
  older line in the trailer, and before you prepare a backport for it.
- So decide the trailer in two steps. First, find on which lines the defect is.
  Second, where an older line has it and the fix is critical in that sense, ask
  the developer.
- To list what a release branch got since its cut, use
  `origin/main..origin/14.3`. A plain log on that branch, or a `--since` window
  over it, also lists the history it shares with `main`. It reports every change
  made before the branch existed as if the branch had taken it. The `[FEATURE]`
  count on 14.3 is 0 with the range and 188 with the plain log. The two commands
  differ by one operator and give opposite answers about whether features reach
  a release line.

## The Trailers A Core Commit Has

A core commit message has `Resolves:`, `Related:`, `Releases:` and the
`Change-Id:` the hook writes. A contributor may add `Signed-off-by:`. It has no
trailer beyond those five.

- `Signed-off-by:` is optional. `git commit -s` writes it from your git
  identity, after `Releases:` and before the `Change-Id:`.
  `git commit --amend -s` adds it to a patch set that went out without one.
- In a review, a patch without a sign-off is no finding. A patch with one keeps
  it where it stands.
- The line is the Developer Certificate of Origin rather than a second author
  field. When you sign it, you say two things. The project may publish the
  contribution under GPL v2, and it violates nobody else's rights.
- The TYPO3 Association board's statement on GPL and AI-generated code of
  2026-07-20 recommends the certificate. The board put it as a recommendation to
  consider, and this project does not require it.
- A core patch has no `Co-Authored-By:`, `Assisted-by:` or `Generated-by:`. It
  has no trailer that names the agent or the session it came from. The author
  field and the review say who wrote the change. No line in the message says it.
- Not every contributor works by this rule. Merged commits on `main` have
  `Co-authored-by:` now and then. That is no precedent for a patch you write. In
  a review of somebody else's patch, name the trailer as a finding.
- Only the maintainer can change these rules. If you believe a trailer is
  necessary, ask before you write it. Do not take the answer from whichever file
  you happen to read.
- The checkout asks for the trailer in one place and checks it nowhere. The
  core's `AGENTS.md` says to sign off every commit and names the certificate.
  The one line in `Build/git-hooks/commit-msg` that names `Signed-off-by:`
  deletes it. The official Contribution Guide's appendix lists the trailers and
  stops before it, and `CONTRIBUTING.md` is silent.
- The merged history changed when the core's `AGENTS.md` reached `main` on
  2026-08-23. The share of commits with a sign-off rose from two in a hundred to
  about half by 2026-10-05.
  `git log --since=2026-08-23 --format=%b origin/main | grep -c '^Signed-off-by:'`
  against `git rev-list --count --since=2026-08-23 origin/main` measures it. No
  check rejects a patch without one.

## What The Commit Hook Writes

`Build/git-hooks/commit-msg` adds the `Change-Id:` line, and it reads a stripped
copy of the message to decide whether to.

- The copy is the message without every `Signed-off-by:` line, every comment
  line and any diff. Where that leaves nothing, the hook returns and writes no
  `Change-Id`.
- So a message that is only a sign-off counts as an empty one and gets no id.
  That is why the hook removes the line at all. Gerrit refuses a change that has
  no `Change-Id`.
- The hook hashes the id from that same copy, so the trailer never enters it.
- The hook leaves an existing `Change-Id:` as it stands whatever else you amend.
  It returns as soon as it finds one. An amend that adds or removes a sign-off
  keeps the patch set valid.

## Breaking Changes

- A breaking change must use `[!!!]` before the keyword.
- A breaking change must have a changelog RST file.
- A breaking change should usually target `main`.
- A removed or narrowed PHP API gets an extension scanner matcher entry in the
  same patch, below `typo3/sysext/install/Configuration/ExtensionScanner/Php/`.
  How code writes the removed member where it uses it decides the file:
  - `MethodCallMatcher.php` — an instance method.
  - `MethodCallStaticMatcher.php` — a static method.
  - `PropertyPublicMatcher.php` — a removed public property.
  - `PropertyProtectedMatcher.php` — a public property that became protected.
  - `ClassNameMatcher.php` — a whole class or interface.
- Visibility decides the matcher file for a property, never for a method. The
  method matchers are a weak match on the method name where code uses it. They
  do not resolve the class, so they cannot see visibility, and a protected
  method goes with a public one. `RendererRegistry->getRendererInstances` went
  from public to protected in `Breaking-110277`, and it is in
  `MethodCallMatcher.php`. The list above has no row for a protected method
  because it needs none. That absence says nothing about whether the change
  needs an entry.
- The fully qualified name with `->` or `::` keys an entry. The entry has
  `restFiles`, which names the changelog file that removed the member. The
  method matchers add `numberOfMandatoryArguments` and
  `maximumNumberOfArguments`. A member deprecated before its removal lists both
  changelog files.
- Every Breaking and Deprecation entry has exactly one of `NotScanned`,
  `PartiallyScanned` and `FullyScanned` in its `.. index::` line. The tag is a
  claim about the scanner, and the matchers must make it true. `FullyScanned`
  says the scanner finds every item the changelog entry names. The scanner reads
  PHP. So what an entry changes in TypoScript, TCA, YAML or JavaScript leaves it
  partially scanned.
- `./Build/Scripts/runTests.sh -s checkExtensionScannerRst` checks that the
  changelog files the matchers name exist. Nothing checks the other direction. A
  missing entry surfaces when somebody audits the matcher files against the
  changelog.

## Changed Signatures

A signature change is the third breaking move beside a removal and a narrowing.
An added parameter is one, an optional parameter included. A public or protected
method on a class that is not final is an override point. Every subclass that
declares the old signature fatals as it loads.

- The obligation exists because a subclass can override a public method. It
  applies even where nobody has found an override. `## Protected Members` and
  `## Service Constructors` have the exceptions. `Breaking-101133` files a
  changed parameter of `IconFactory->getIcon()` against "custom extensions
  extending the method". `Breaking-110218` declares `LogRecord` final and calls
  the affected installations very unlikely.
- A public member marked `@internal` takes an `Important` instead.
  `Important-107342` extended `FormPersistenceManagerInterface::listForms()` by
  two optional arguments and reached `13.4.x` on that ground. The change still
  needs an entry. Only its type changes, and that is what lets such a change
  reach a release line.
- Neither needs a matcher, and both are `NotScanned`. A matcher keys on where
  code calls a member. An override is not a call, and an added optional
  parameter leaves every existing call site valid.
- So a signature change decides the target branch first. A maintained release
  line takes no breaking change. So a fix for a release line cannot change the
  signature at all. Only an additive fix reaches that line. That is a method of
  its own, or state on an object the callee already receives. Do not first
  declare the class or the method final. That is itself a `[!!!]` change.
- Nothing in a core checkout reports any of this. No core class has to override
  the method. So the unit, functional, coding-guidelines and static-analysis
  runs are all green on the change.
- A member promoted from protected to public is not a signature change and needs
  none of it. The core promotes one in a plain `[TASK]` or `[BUGFIX]` commit
  that has no changelog file. Such a patch reaches a maintained release line,
  which a breaking change cannot. The changelog records only the opposite move:
  `Deprecation-86047` narrows public members of `TypoScriptFrontendController`
  to protected. A subclass that re-declares the member as protected fatals with
  "Access level … must be public". The core files nothing for that either.

## Service Constructors

- A service class that the container builds needs no changelog entry and no
  `[!!!]` for its constructor. That is true for an added, a removed and a
  replaced dependency.
- The container passes the dependencies, so no extension calls that constructor.
  In a review, do not report a missing entry.
- PHP does not compare a constructor with the constructor of the parent class.
  So a subclass with the old constructor still loads. The exception is a
  constructor that an interface or an abstract method declares.
- Three kinds of class keep the Breaking rule for their constructor:
  - a class that code creates with `new`, for example a DTO, a value object or
    an event;
  - an abstract class that extensions extend;
  - a service class that extensions often extend, for example the
    `EmailFinisher` of the form extension.
- For the last kind, keep the old constructor call valid instead. Add the new
  dependency as an optional last argument. Then the patch needs no Breaking
  entry.

## Protected Members

- A protected member of an ordinary class needs no changelog entry and no
  matcher. That is true for a removal and for a changed signature.
- Only a subclass or an XCLASS can break on such a change. The integrator takes
  that risk.
- Do not add an `Important` entry as a fallback. In a review, do not report a
  missing entry.
- Two kinds of class keep the Breaking rule for their protected members:
  - an abstract class, for example `AbstractContentObject`;
  - a class whose file has a comment that says extensions may extend it.
- Judge the rest of the patch on its own. A patch that also changes the output
  or the configuration of an installation can still need an entry.

## Deprecations

- A deprecation must not use `[!!!]`.
- A deprecation may only use `[TASK]` or `[FEATURE]`.
- A deprecation must have a changelog RST file.
- A deprecation needs migration guidance and may need extension scanner
  considerations.
- All of the above is the author's side. The reader's side works the other way
  round. It asks what a given version deprecated, and what that means for code
  that uses it. The Extension Scanner in the Install Tool checks an installation
  against two directories. Those are the changelog files below
  `Documentation/Changelog/` of the core package, and the matchers below the
  install package's `Configuration/ExtensionScanner/Php/`. Both ship with a
  Composer installation.

## The Changelog Entry a Message Announces

- A breaking change, a deprecation and a feature add a changelog file in the
  same patch. So does anything else that may require manual action. A casual bug
  fix adds none, because the commit message informs the reader.
- One page says which of the four types that is, and which directory a
  backport's file goes into. It says what name the file has and what reports one
  that is wrong. That is `typo3_rule_lookup` with
  `documentId="core/contribution/changelog"`, which also stands as
  `typo3://guides/core/contribution/changelog`.
- The `Releases:` trailer decides that directory. The oldest branch the trailer
  names is the release whose directory the file goes into.
