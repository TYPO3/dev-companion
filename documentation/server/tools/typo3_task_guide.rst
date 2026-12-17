:navigation-title: task_guide

``typo3_task_guide``
====================

*Compose a task checklist*

Answers what one change needs, which a repository's own conventions file cannot.
That file states its rules once for every task. This narrows them to the kind of
change, the paths and the TYPO3 majors in front of you. It goes down to whether
this fix needs a changelog entry. Where such a rule stays general it names the
call that settles it, the branches a Releases: trailer takes among them. The
answer is a task checklist with the hints and core checks that match. Not only
for work that ends in a patch. Whether an open bug report is still true is
changeType "triage", and a review of a body of code is "audit". An audit of a
project or an extension comes back with the surfaces to write down before the
first read. A boot of an installation is "operations", and the cause of a defect
before anybody changes it is "diagnosis". All four get a brief of their own
rather than the steps a patch needs. Built from bundled conventions only: it
does not read your checkout, so it also names what you have to establish there
yourself. It routes to the lookups that fit the task. It names the task skill
that covers the work where a published one does. It names the guide that writes
the work up where this server has one. The hints for a set of paths without the
checklist around them are typo3_hint_lookup, and a procedure read whole is
typo3_rule_lookup. Work that reads as a project or third-party extension gets
what transfers only. The answer leaves out the core checks, checklist items and
steps that name something only the core repository has. Answers from: knowledge.

.. facts::

    :Answers from: :ref:`knowledge <answer-sources-knowledge>`
    :readOnlyHint: ``true``
    :destructiveHint: ``false``
    :idempotentHint: ``true``
    :openWorldHint: ``false``

Takes
-----

.. code-block:: yaml

    # Short description of the TYPO3 core task, in English.
    task: string
    # The files the task is about, as they are in the repository they belong to.
    # Pass them where the work touches more than one place. The answer places each
    # on its own, so a core path and an extension path in one call get two verdicts.
    # An extension key counts as a path. A subsystem with no path to name belongs in
    # task, because the answer reads every entry here as a file.
    paths: [string]  # optional
    # One of: core, project, extension. The kind of repository the work is in: the
    # TYPO3 core, the site repository around an installation, or a package. Pass it
    # where the call names no path yet. A path and the repository this server
    # started in decide before it. Without any of the three, the answer is the one
    # for the core.
    repository: string  # optional
    # The TYPO3 version this task is for, for example "13.4" or "14". The answer
    # leaves out conventions that are not true there, those the repository needs for
    # another major it declares included. Defaults to every major this repository
    # declares typo3/cms-core for, or to the installation this server started in
    # where there is no declaration. Or pass the typo3/cms-core constraint of the
    # package's composer.json as written, for example "^13.4 || ^14.3", to be
    # answered for every major it admits.
    targetVersion: string  # optional
    # One of: bugfix, feature, cleanup, test, documentation, deprecation, audit,
    # triage, operations, diagnosis, unknown. What kind of change the task is. Four
    # of them write no file and get a brief of their own instead of the steps a
    # patch needs. audit asks for what a review of a body of code needs. triage asks
    # for what a decision on an open bug report needs. That is whether it still
    # happens, what a previous attempt cost, and what a maintainer needs before it
    # can move. operations asks for what a run of an installation needs. That is the
    # boot of the environment a repository declares, the import of its data and the
    # build of its assets. diagnosis asks for what the search for the cause of a
    # reported defect needs, before anybody has agreed what to change. A review of a
    # report against code, a review of a diff and the reason something is broken are
    # three briefs and not one. A task that describes any of the four gets that
    # shape without the type stated.
    changeType: string  # optional

Answers with
------------

.. code-block:: yaml

    task: string
    # The paths this brief is for. Empty where the call named none.
    paths: [string]  # optional
    # Which kind of work each path is. Where every path is outside the core, the
    # whole brief leaves out the core checks, the core-only checklist items and the
    # submission route.
    scopes:  # optional
      - path: string
        # One of: core, uncertain, project, extension. Which kind of work this
        # answer is for. core: a patch to the TYPO3 core itself. project: the site
        # repository around an installation. extension: a package in it, a
        # sitepackage or a third-party one. uncertain: nothing in the call placed
        # the work, and the answer is the core's own.
        scope: string
    changeType: string
    # The TYPO3 major this repository runs — stated by the caller, or read from
    # the installation. Null means no version filtered anything. Where the
    # repository serves several majors, targetVersions is what the answer is true
    # for.
    targetVersion: integer or null  # optional
    # Every TYPO3 major the answer is true for. One entry is the ordinary case.
    # Several mean this repository declares typo3/cms-core for more than one of
    # them, so the answer keeps a statement that is true on any. Where two
    # statements about the same subject differ, the difference is the constraint the
    # code lives under rather than drift. Empty when no version filtered anything.
    targetVersions: [integer]  # optional
    domains: [string]
    # One of: core, uncertain, project, extension. Which kind of work the call as a
    # whole reads as. Anything but core means the answer contains core conventions
    # that may transfer, not a checklist for the task. Where the paths disagree,
    # scopes is the answer and this is what the task text alone says.
    scope: string  # optional
    # The kinds of core work recognized in the task text.
    intents:  # optional
      - id: string
        title: string
        # One of: strong, weak. weak: a word named the subject and not the work, or
        # the intent is core-only and nothing in the task says this is core work.
        # Either way it applies only under its condition.
        confidence: string
        # When a weakly matched intent applies. Empty for a strong match.
        condition: string
    # Which of the skills above this project contains an older copy of, read from
    # what stands published there against what this server writes now. Empty where
    # every named copy is current, where this server never installed into this
    # project, and where skills names none. So it is a subset of skills and never a
    # statement that one is missing. What to do about it is one command,
    # typo3-dev-companion update, and what it costs is a change to the caller's own
    # checkout.
    staleSkills: [string]
    # The task skills that cover the recognized work, named so that a caller who
    # reached this server without one can load it. This server cannot see whether
    # your project contains a copy, so skillsOwed names the typo3://skill resource
    # it serves each one at as well. A review, a triage, a boot and a diagnosis name
    # only the workflows that change nothing either. intents still recognizes the
    # kind of change under review, and the workflow that writes one is not the one
    # you are in. Empty means no published skill covers what the brief recognized,
    # which is not a statement that the work has no workflow.
    skills: [string]
    # What the caller does with skills, stated beside them: load them, and in which
    # order. Empty where skills is.
    skillsOwed: string
    # What the caller does with staleSkills, stated beside them: the command that
    # updates them, or which copy a report names. Empty where staleSkills is.
    staleSkillsOwed: string
    # The whole procedures that write this work up or that it needs. They are the
    # corpus typo3_project_describe lists at orientation and this server serves as
    # typo3://guides resources. Needs is the second half and the one a task text
    # never asks for. A change that ends in a backend UI needs the browser check
    # whether or not it says so. Named rather than quoted: a brief is one call
    # inside a procedure, and the page is one typo3_rule_lookup call by documentId.
    # Empty means no page here writes up what the brief recognized. It does not say
    # that none of them is worth a read; the whole list is in that orientation call.
    guides:
      - # What typo3_rule_lookup takes as documentId to return the whole document.
        id: string
        title: string
        # What the caller has to do for this page to be the one to read.
        when: string
        # One of: core, project, extension, any. Which kind of work this page
        # serves. core: a patch to the TYPO3 core repository. project: the site
        # repository around an installation. extension: a package in it. any: all
        # three. It stands here because it decides whether to open the page at all.
        # A caller that reads it out of the id parses a path segment — D-ANS-150.
        scope: string
        # The tool that takes the id above and returns the page whole.
        tool: string
    # The surfaces a review of a project or an extension writes into its reply
    # before the first read, and closes on with each marked assessed, unassessed,
    # not requested or not applicable. Empty for every other brief, and for a review
    # of the core, whose skill lists surfaces of its own.
    surfaces:
      - surface: string
        # The hint ids typo3_hint_lookup answers this surface by where the checkout
        # has no paths for it.
        hints: [string]
        # The call this surface needs before anybody judges it, for the task item
        # that names the surface.
        lookup: string
    # What the caller does with surfaces, stated beside them. Empty where surfaces
    # is.
    surfacesOwed: string
    # What typo3_hint_lookup answers for these paths, quoted whole here, except in a
    # review, a triage or a diagnosis, which quotes the first statements and counts
    # the rest in statementsLeft — the strongest few per group of paths, not
    # everything it is true on them. The hint a recognized kind of work names first
    # opens the list, fetched by id where the paths do not reach it. A hint that
    # declares a different kind of repository from the paths given ranks below the
    # ones that bind them. A rule taken from one of these belongs to that lookup. So
    # a report that cites it names typo3_hint_lookup, and a caller who needs more of
    # the subject calls it directly. omittedHints names what the brief left out.
    hints:
      - id: string
        title: string
        # PHP, TypeScript, JavaScript, CSS, or General.
        category: string
        # One of: core, project, extension. Which kind of work the whole hint
        # obliges. "core" means a condition of a patch to the TYPO3 core and a
        # convention anywhere else. The backend's own design system, the changelog
        # artifact and the paths of the mono repository are that case. "project" and
        # "extension" are the mirror. They say what the repository around an
        # installation, or a package on its own, has to do, and what is context
        # inside the core. Null, the ordinary case, means it is true wherever
        # somebody writes TYPO3: an API that throws throws in a sitepackage too.
        scope: string or null
        hints:
          - # The statement itself. It reads the same on every version it is true
            # for; the range is beside it, never inside it.
            text: string
            # First TYPO3 major this is true on. Null means as far back as this
            # knowledge base reaches.
            since: integer or null
            # Last TYPO3 major this is true on. Null means it is still true.
            until: integer or null
            # The same range as a sentence, empty when the statement binds to no
            # version.
            versions: string
            # One of: core, project, extension. Which kind of work this statement
            # obliges. "core" means a condition of a patch to the TYPO3 core and a
            # convention anywhere else. The backend's own design system, the
            # changelog artifact and the paths of the mono repository are that case.
            # "project" and "extension" are the mirror. They say what the repository
            # around an installation, or a package on its own, has to do, and what
            # is context inside the core. Null, the ordinary case, means it is true
            # wherever somebody writes TYPO3: an API that throws throws in a
            # sitepackage too.
            scope: string or null
        # How many statements of this hint the answer left out after the ones in
        # hints. typo3_hint_lookup with this id returns all of them. Absent where
        # hints is the whole hint.
        statementsLeft: integer  # optional
    # Whose the hints are, and whether typo3_hint_lookup contains more of them for
    # these paths or nothing more. Where no hint matched, the call to make once the
    # paths are known.
    hintsOwed: string
    # What typo3_hint_lookup also returns for these paths and this brief did not
    # name, named rather than counted. A hint declared for another kind of
    # repository is here for that reason rather than for a weak match. Empty means
    # what hints contains is everything that matched. A subject listed here and not
    # in hints is one the brief did not reach. It is the gap the pointer to that
    # lookup stands for.
    omittedHints:
      - # Pass this as id to ask for the hint outright.
        id: string
        title: string
        # PHP, TypeScript, JavaScript, CSS, or General.
        category: string
        # The call this hint still needs, one per id.
        lookup: string
        # Whether the call is due. False in a review, a triage or a diagnosis for a
        # hint only words of the task reached, neither a path nor a confirmed
        # intent. Call such a hint only where the checkout has its subject.
        owed: boolean
    # What the caller does with omittedHints, stated beside them: the lookup of each
    # entry. Empty where omittedHints is.
    omittedHintsOwed: string
    # Rule sections that apply to this task.
    rules:  # optional
      - documentId: string
        # Title of the knowledge document.
        title: string
        # The typo3://guides resource that contains the full document.
        uri: string
        # Heading of the matched section.
        heading: string
        # The section as the file has it, format included.
        body: string
        # The TYPO3 majors this section is true for, in words. Empty means every
        # covered major, which is what a section that declares nothing says.
        versions: string  # optional
        # Share of the query terms the section covers, 0 to 1. Zero where no search
        # ranked this record, which is a page the caller named by documentId.
        coverage: number
        # Weighted match score; headings weigh more than body text. Zero where no
        # search ranked this record.
        score: integer
        # Whether the lookup cut the body. Read the resource for the rest.
        truncated: boolean
    # Commands to run, ready to execute from the core root. They are the base suites
    # of the domains above, which run whatever the task turns out to be, plus the
    # ones the recognized work names. This is the list to run. testSuites narrows
    # the same corpus a second way, and a suite named there and not here is one to
    # decide about.
    checks: [string]
    # Where the work is outside the core and checks is empty for that reason, what
    # to verify with instead. Empty inside the core.
    checksOwed: string
    # Checks that only apply if the task really is the kind of work a weakly matched
    # intent suggests.
    conditionalChecks:  # optional
      - title: string
        condition: string
        checks: [string]
    # The suites of those same domains that rank strongest against the task text, 4
    # at most. A selection to pick a targeted run from rather than a list to run.
    # What the task needs in any case is checks above, and neither list contains the
    # other. typo3_test_run_guide called with these paths returns the whole list
    # these come out of.
    testSuites:  # optional
      - suite: string
        # Full command, run from the core root.
        command: string
        # One of: check, change, git, unknown. What the command does to the
        # checkout, read off the suite's body in Build/Scripts/runTests.sh rather
        # than measured by a run. The values are what typo3_project_describe gives a
        # declared command, plus one for the suites that run git. check: it reports
        # and hands the files back as they were, so a task told not to change files
        # can run it. An install of its own node_modules or a written cache is not a
        # change. change: it rewrites files, generated or installed. git: it runs
        # git over the working tree, so `git add *` stages what it finds, untracked
        # files included. A suite of this kind may discard uncommitted edits first.
        # unknown: the body does not say. A test suite is that case, because it runs
        # the core's own code.
        runs: string
        # The narrowed form for one file or one test. It can run differently from
        # command: `-s cgl -n` reports where `-s cgl` rewrites, and runs answers for
        # command.
        targeted: string or null
        description: string  # optional
        whenToUse: string  # optional
        domains: [string]  # optional
        # Whether every change in one of its domains runs this suite.
        # typo3_task_guide makes these the checks of a brief whatever the task turns
        # out to be. The others can fail on the same paths and need a reason of
        # their own.
        base: boolean
        # Whether a run says anything about the change. False for an install, a
        # dispatcher, a listing and a suite that serves an instance to look at.
        # False too for a suite that asks git for its files, where the checkout this
        # server reads is a git worktree: it reads nothing there and reports
        # SUCCESS. A report of what ran and what did not needs no line for those.
        verifies: boolean
        # The TYPO3 majors whose runTests.sh has this suite, where that is not all
        # of them. Null means every covered version.
        versions: string or null
    # What a suite can take with it, and what to do before you start one. Present
    # where testSuites is, because this is the answer that gives the command; empty
    # where no suite matched. typo3_test_run_guide states the same sentence.
    beforeYouRun: string
    checklist: [string]
    # What this server cannot see and the agent has to establish itself.
    checkoutDiscovery:  # optional
      - establish: string
        how: string
    nextTools:
      - tool: string
        # What to pass and why this call is the next one.
        when: string
    # What the caller has to do with this answer that no field states beside the
    # value it is about: the next call, a command to run first, a boundary on what
    # to reuse. A notice that this server is stale or behind its repository opens
    # the list. Empty where nothing is due.
    owed: [string]

Answered
--------

Derived by ``bin/cli tools:index``, and ``bin/cli tools:check`` checks it, the
same as everything above this heading. This tool reads nothing an installation
contains. What reaches its answer is the bundled knowledge and which TYPO3
major the caller is on. So what comes back is in a file rather than in a
recording from one machine's checkout. Answered against the core checkout this
repository writes below .fixtures/, which declares TYPO3 14.3.0.

brief: with a path
~~~~~~~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "task": "Deprecate a public method",
        "paths": [
            "typo3/sysext/core/Classes/Utility/GeneralUtility.php"
        ],
        "changeType": "cleanup"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Still due after this brief, and not quoted below: persistence-query-class. Each is the one typo3_hint_lookup call by id its entry names as lookup, and an id left out of a batch is still due. A subject named here and not below is one this brief did not reach.
            - typo3_hint_lookup with id "persistence-query-class" — Which Class Contains a Database Query

            Task: Deprecate a public method
            Change type: cleanup
            Domains: php
            Paths:
            - typo3/sysext/core/Classes/Utility/GeneralUtility.php
            Recognized as: Deprecation
            Owned by: typo3-core-patch-development. Load it now, before the next step: from your skill list, where its name may carry the server name as a prefix, or else call typo3_skill_lookup with that id, or read typo3://skill/typo3-core-patch-development/SKILL.md. The skill gives the working order for this kind of work, and this brief is one call inside it.
            Written up in the pages below, each one typo3_rule_lookup call with that documentId, no resource list needed — the procedure for this kind of work, which this brief does not repeat. Read the one whose sentence names the work you are about to do:
            - any/writing/the-prose-a-patch-carries (any) — The Prose a Patch Contains. Before you write the comments and docblocks of a patch somebody else reviews, and again before you submit the patch. Also when you review the prose of somebody else's patch: its comments, its docblocks and its commit message. It is about the wording rather than about whether the comment is necessary at all, which is the codebase's own rule.

            Hints:
            The hints below are typo3_hint_lookup's, matched for these paths and quoted whole. A finding that cites one of these rules is citing that lookup rather than this guide.
            A brief names the 4 strongest per group of paths, which is not everything the lookup returns for them — call it for the rest, by path, with a larger limit, or by id.

            ### PHP

            ## Where One System Extension Ends and the Next Begins
            Hints:
            - A system extension names the packages it uses in its own composer.json require. impexp requires typo3/cms-core and nothing else; fluid_styled_content requires core, fluid and frontend. A class from a package not named there works in every core checkout, because the root autoloader loads all of them. It fails in a project that installs the extension without that package. So a patch that reaches into another extension adds the requirement, or stays inside its own.
            - @internal on a class or a method marks what another extension may not use, whatever the visibility says. A change to it takes no deprecation, and an Important changelog entry rather than a Breaking one where installations used it. So a caller in another extension is a finding in that caller. Nothing checks either boundary: checkComposer compares each extension's constraints against the root composer.json, and no integrity check reads a cross-extension call.
            - A patch that begins in one extension and adds a class or a method in another has crossed. The addition is the second extension's: its tests cover it, and the hints for its subsystem judge it, whatever the patch is named after. A boundary that really moves is a contract change and says so in its commit message.

            ## Deprecated APIs
            Hints:
            - Whether an API is deprecated is a property of the branch you work on, not of TYPO3 as a whole. Where you work in an installation the server reads that branch: typo3_project_describe names the TYPO3 version installed there, and typo3_changelog_lookup answers from the changelog its core package ships.
            - Read the declaration itself: an @deprecated annotation together with a trigger_error(..., E_USER_DEPRECATED) call is what marks one. The core marks nothing with PHP's #[\Deprecated] attribute, so finding none says nothing about what is deprecated.
            - The trigger does not have to sit in the declaring body, so a file without one settles nothing. A method, a property or a class can raise from its caller, from the __get() and __call() of PublicPropertyDeprecationTrait and PublicMethodDeprecationTrait where the member was made protected and listed there, or from whatever resolves the class.
            - A class constant and an enum case are where the docblock stands alone: nothing runs when one is read, so no trigger_error can be attached to it anywhere. Such a deprecation raises nothing — no deprecation log entry, nothing for a test suite running with failOnDeprecation — and the call site turns into a fatal error in the major that removes it. What finds it is the extension scanner, through the ClassConstantMatcher entry the deprecating patch must add for it, rather than anything at runtime.
            - The deprecation log is off by default. DefaultConfiguration.php declares a FileWriter for LOG.TYPO3.CMS.deprecations at level NOTICE with disabled set to true. Set $GLOBALS['TYPO3_CONF_VARS']['LOG']['TYPO3']['CMS']['deprecations']['writerConfiguration'][LogLevel::NOTICE][FileWriter::class]['disabled'] to false, or choose the Debug preset in the Install Tool. The entries then go to a log file below var/log with deprecations in its name. A trigger the extension scanner has no matcher for shows there and nowhere else, and only for the code paths a request runs.
            - What a branch deprecated is recorded in typo3/sysext/core/Documentation/Changelog/<version>/Deprecation-<issue>-<Title>.rst and in the matchers below typo3/sysext/install/Configuration/ExtensionScanner/Php/. Take the migration path from there instead of assuming a replacement.
            - An entry's Impact section is prose and can promise a deprecation warning the code does not raise. What is raised is a property of the declaration, so read that for the severity rather than the entry.
            - A deprecated API keeps working until the next major release, so an existing call site is not automatically a defect. New code uses the replacement the changelog names.
            - Authoring a deprecation and finding out what a version deprecated are two directions through the same files. From the reading side: the changelog directory and the extension scanner matchers ship with the core and install packages of any installation, the Extension Scanner in the Install Tool runs the matchers over an extension, and `typo3 upgrade:list` and `typo3 upgrade:run` are the console side of the migrations.
            - @internal on a class or on a member says it is not public API, and both are read: a public class can have an internal method. It is an input to whether a removal is breaking and never the answer on its own.
            - What settles it is whether anything outside the core calls it. The core has removed @internal members both as a breaking change and as an Important note, and what separates the two is the call sites rather than the marker: a Breaking entry names them in its Affected installations section, and the extension scanner matchers are where they are looked for. Writing that section is the test of whether there is one. Where there is none, the removal is an ordinary [TASK] with no marker, no changelog entry and no matcher.
            - An absent annotation is not a statement that something is public API. Read the changelog for the subsystem and the extension scanner matchers before concluding either way.

            ## Changing a Public Method Signature
            Hints:
            - A public or protected method on a class that is not final is an override point: something outside the package may already override it, and PHP compares the two declarations when that subclass is loaded.
            - Adding a parameter to such a method is a signature change, an optional one included. The subclass that declares the old signature fatals as it is autoloaded — "Declaration of Sub::start() must be compatible with Base::start()" — and nothing in the class being edited names it.
            - A constructor is the exception. PHP compares no constructor between a class and its subclass unless an interface or an abstract constructor declares it. So a changed constructor reaches a subclass only through its parent::__construct() call: an argument the parent no longer takes at the end is dropped without a word, one removed in between moves the rest, and an added required one fails. Code that calls new with the old arguments meets the same.
            - A new required parameter goes before the optional ones. PHP treats an optional parameter declared before a required one as required and reports a deprecation, so its default no longer applies. Where an argument moves in front of an optional one, every caller that passes arguments by position changes too.
            - The core settles a changed constructor on who calls it. A service that only the container builds changes its dependencies with no changelog entry and no [!!!], and a review reports no missing one. A class that code constructs with new, such as a DTO, a value object or an event, gets a Breaking entry. So does a class that extensions often extend, such as a form finisher, unless the new dependency is an optional last argument.
            - Nothing in a core checkout reports it. No core class has to override the method, so the unit, functional, coding-guidelines and static-analysis runs are all green on the change.
            - A protected member of an ordinary core class needs no changelog entry and no extension scanner matcher. Only a subclass or an XCLASS can break on a change to it, and the integrator takes that risk. Two kinds of class keep the Breaking rule for their protected members: an abstract class, and a class whose file has a comment that says extensions may extend it.
            - The core files a changed public method as breaking on the possibility of an override rather than on a demonstrated one. Its changelog entries name the affected installations as the extensions extending the method, and one that calls that set very unlikely files it as breaking anyway.
            - The exception is a public member the core has taken out of its public API with @internal, which takes an Important entry instead of a Breaking one. The change still needs an entry; only its type changes, and that is what lets such a change reach a release line.
            - So the target branch is decided here rather than at commit-message time. A maintained release line accepts no breaking change, no deprecation and no feature, which leaves Important the only one of the four it takes — a fix for one cannot include the signature change at all.
            - Add rather than widen where the change has to reach a release line: a method of its own, or the state passed on something the callee already receives — the core puts the calling ContentObjectRenderer on the request as the currentContentObject attribute instead of into a signature. Declaring the class or the method final first saves nothing, because that is itself a breaking change with an entry of its own.
            - Which entries decide each of those, and what the extension scanner can and cannot find, is typo3_rule_lookup(query "breaking change").
            - A change that moves no member at all is settled the other way round, on what it renders: typo3_hint_lookup with the id breaking-without-a-moved-member.
            - A shipped TypeScript module has no compile-time consumer: no .d.ts stands below typo3/sysext and Build/tsconfig.json emits none, so a changed member type breaks no build outside the core. What a consumer reaches is the built JavaScript below Resources/Public/JavaScript, where protected is a word the build dropped, so the surface is every export and every member a module outside the core can call.
            - A moved or renamed export of a shipped module gets a Deprecation changelog entry with the :js: role and a deprecation notice in the browser console, as the core wrote when it moved markFieldAsChanged() out of @typo3/backend/form-engine-validation. A module marked @internal in its TypeScript needs none.

            ## Events and Extension Points
            Hints:
            - A listener is registered with the #[AsEventListener] attribute from TYPO3\CMS\Core\Attribute, on the class or on a single method. Its arguments are identifier, event, method, before and after; the attribute is repeatable, so one class can listen to several events. Autoconfiguration picks it up — do not add an event.listener tag to Services.yaml, no core listener is registered that way. [TYPO3 v13 and newer]
            - Event classes live in Classes/Event/ of the extension that dispatches them, are final, and are readonly where the payload is immutable. A listener that may change the outcome gets setters on the event instead of a return value.
            - Keep event payloads minimal and stable, and prefer a new event over a hook: a hook is only the right answer where the subsystem still has hook-based extension points.
            - The surviving hooks are a subsystem fact, not a second extension-point registry. Ask the subsystem hint with the intent — for example prefilling a form field — so it can name both the remaining hook and the narrower event; the form-framework hint records EXT:form's two remaining SC_OPTIONS calls.
            - A PSR-14 event is public API. A new one needs a changelog entry, careful naming, and regression coverage.

            Rules that apply to this task:

            A section states the range it is true for where it has one. What is bound elsewhere: call typo3_hint_lookup with targetVersion for a convention, and typo3_test_run_guide with targetVersion for a runTests.sh command.

            ## Deprecations
            Source: TYPO3 Core Commit Message Rules (typo3://guides/core/contribution/commit-messages) — matches 100% of the query terms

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

            ## Breaking Changes
            Source: TYPO3 Core Commit Message Rules (typo3://guides/core/contribution/commit-messages) — matches 100% of the query terms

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

            Each excerpt above is one section of a longer document, and each page below lists the `##` headings that are not above. Where the task is the whole procedure rather than the fact you searched for, read the page — typo3_rule_lookup with documentId, which needs no resource list:
            - core/contribution/commit-messages — TYPO3 Core Commit Message Rules: 15 of its 17 headings are not above — Who Reads It, Keep It Current, Which Keyword a Change Has, Summary Line, Work in Progress, Body, The Longest Line The Hook Accepts, Relationships, Release Targets, The Trailers A Core Commit Has, What The Commit Hook Writes, Changed Signatures, Service Constructors, Protected Members, The Changelog Entry a Message Announces.

            Relevant TYPO3 core checks — the list to run, whatever this task turns out to be:
            - `CI=true ./Build/Scripts/runTests.sh -s unit`
            - `CI=true ./Build/Scripts/runTests.sh -s functional`
            - `CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp`
            - `CI=true ./Build/Scripts/runTests.sh -s checkRst`
            - `CI=true ./Build/Scripts/runTests.sh -s checkExtensionScannerRst`

            Suites that match this task, strongest first. Each is one to decide about rather than one the list above left out, and typo3_test_run_guide contains the rest for these paths.
            Before running one: Copy untracked work aside before starting a suite, and a new test file with its fixtures under a `Tests/` directory is exactly that. Most suites state `runs: unknown`, and it means nothing here reads what the core's own test code writes into the checkout the container mounts. One session lost four such files during a run and got them back only from a copy it had made on a hunch. Committing is the other way out and is not available to a session working the core's own rules, which is why the copy leads. The script itself removes files only in `-s clean`, `-s cleanBuild`, `-s cleanCache`, `-s cleanRenderedDocumentation` and `-s cleanTests`, so a file missing after any other suite did not go by `runTests.sh`.
            ## checkIntegrityPhp
            `CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp`
            Run it on any patch that writes PHP, test fixtures included — the core's own pre-merge pipeline runs it, so what it reports fails review before a person reads the patch. The one it reports most is the exception code: every throw needs a unique ten-digit integer, and undefined, duplicate and malformed ones each come back with the file and the line.

            Suggested checklist:
            - A change is judged by what the editor and the visitor get once it is in place — that is what they must get. Where that outcome is wrong, the outcome is the defect, and the error it throws is the symptom.
            - Confirm the target TYPO3 core branch and issue context.
            - Inspect nearby code, tests, and established subsystem conventions.
            - Sweep the deprecations before writing: typo3_changelog_lookup with type "deprecation" and the query omitted, at TYPO3 v14. Only a change touching no TYPO3 API skips it, a CI file being the shape of one, and how small the diff is decides nothing. One call per tag: the ext: tag of each system extension this package calls into, and TCA, Fluid, Backend or Frontend for the kinds of file it ships. Every call also returns the tags that major has, so the second onwards is read off the first.
            - Keep the patch focused on the stated task.
            - Add or update the narrowest useful test coverage.
            - Run targeted tests first; broaden to CGL, functional, or npm checks when relevant.
            - Keep the cleanup mechanical; avoid mixing behavioural changes into the same patch.
            - Annotate the member @deprecated since TYPO3 v<the version this lands in>, will be removed in TYPO3 v<the next major>. and close that line with the migration sentence. Read both versions off the branch you are on rather than off an example.
            - Keep the member working and open its body with trigger_error('<Class>-><member>() is deprecated since TYPO3 v<the version this lands in> and will be removed in TYPO3 v<the next major>. <migration>', E_USER_DEPRECATED). The docblock and the message say the same three things, and the removal is a patch of its own in that major.
            - Migrate every caller of the deprecated API in the same patch, and confirm none is left behind.
            - Add a changelog file below typo3/sysext/core/Documentation/Changelog/<the minor this is released in>/ named Deprecation-<issue>-<UpperCamelCaseDescription>.rst. That directory's Index.rst pulls in every Deprecation-* file by glob, so naming the file correctly is the whole of including it and no index needs editing. Which directory a backport's file goes into is settled by typo3_rule_lookup with documentId=core/contribution/changelog rather than by this item.
            - Open the changelog file with .. include:: /Includes.rst.txt and a unique .. _deprecation-<issue>-<unix timestamp>: anchor directly above the 'Deprecation: #<issue> - <title>' headline, with See :issue:`<issue>` under it. Then Description, Impact, Affected installations and Migration — the last two are what this type needs beyond a feature entry.
            - End the changelog file with an .. index:: directive that names at least one subject tag and exactly one of FullyScanned, PartiallyScanned or NotScanned. Build/Scripts/validateRstFiles.php rejects a Deprecation file without the scanner tag, so add the tag rather than weighing whether to.
            - Back a FullyScanned or PartiallyScanned tag with an extension scanner matcher: an entry below typo3/sysext/install/Configuration/ExtensionScanner/Php/, keyed by the deprecated symbol and naming the changelog file in its restFiles. NotScanned is for what no matcher can find, not for what nobody wrote.
            - Use [TASK] or [FEATURE] as the commit keyword. A deprecation must never use the [!!!] breaking prefix.
            - Write the commit message with typo3_commit_message_guide and workflow="core": summarize the changed behavior, the affected area and the commands you ran, and it returns a draft that has the keyword, the trailers and the wrapping.

            Establish in your checkout — this server cannot see it:
            - Whether the subject the task names exists in the checkout: the class, the table, the module or the data
              Search the checkout for it before you choose where the work goes. Where it is not there, ask the user rather than build what the request assumed. A word with two meanings in TYPO3 has two searches: "repository" is an Extbase repository and the git repository.
            - Which files the task actually touches
              git status --short and git diff --name-only in the core checkout, then call typo3_hint_lookup with those paths for the conventions that apply to them.
            - Which tests already cover them
              Core tests mirror the class path below typo3/sysext/<ext>/Tests/Unit/ and Tests/Functional/. Find the file there, then ask typo3_test_run_guide for the targeted runTests.sh invocation.
            - The branch you are on and the branches the change is meant for
              git branch --show-current. In the normal case the patch targets main and the merging core team member handles the backport; push to a release branch only when the bug does not exist on main.
            - Whether the paths, classes, labels, and identifiers named in an answer still exist on that branch
              Call typo3_component_lookup for curated backend components: it reads the active installation when the target matches. For uncatalogued code or another target branch, grep the checkout; typo3_snapshot_scope names the fallback revision.
            - Whether an icon identifier is registered, and which one spells the shape you want
              Ask typo3_icon_lookup: it reads the registry of the installation this server was started in, the T3Icons set and every installed package included. Where there is no reachable installation, the same three places can be read by hand — typo3/sysext/core/Resources/Public/Icons/T3Icons/icons.json, the Configuration/Icons.php of each package, and typo3/sysext/core/Resources/Public/Icons/Flags/ for the flags-* family.
            - Whether a label for this wording already exists
              Identify the XLF resource already used at the consuming code, then ask typo3_label_lookup with that resource. It applies the installation's resource overrides, but a match from another module or package is not reusable in this context. Where the console cannot be reached it reads the installed package's XLF file instead and says so; only where there is no installation at all is there nothing to ask.

            Next lookups for this task:
            - typo3_skill_lookup — with id "typo3-core-patch-development", before anything else below, unless this project has the skill installed — it gives the working order for this task, and this brief is one call inside it
            - typo3_commit_message_guide — with workflow="core" and isDeprecation=true, for the keyword and prefix rules a message pushed to Gerrit must meet
            - typo3_changelog_lookup — for what 14 changed about this area — the first stop when you have not built on it recently, not only a lookup after the fact
            - typo3_hint_lookup — with the concrete file paths, once they are known
            - typo3_test_run_guide — for the targeted runTests.sh invocation — it lists every suite these domains contain, of which the testSuites above are the strongest few
            - typo3_task_guide — again, where the work enters a subject this task did not name — the first file under a test directory, the first run of a check the repository declares, the first branch or commit, the first edit to code or documentation the package ships
            - typo3_feedback_record — when one of these answers was wrong or incomplete

    .. tab:: Data

        .. code-block:: json

            {
                "task": "Deprecate a public method",
                "paths": [
                    "typo3/sysext/core/Classes/Utility/GeneralUtility.php"
                ],
                "scopes": [
                    {
                        "path": "typo3/sysext/core/Classes/Utility/GeneralUtility.php",
                        "scope": "core"
                    }
                ],
                "changeType": "cleanup",
                "targetVersion": 14,
                "targetVersions": [
                    14
                ],
                "domains": [
                    "php"
                ],
                "scope": "core",
                "intents": [
                    {
                        "id": "deprecation",
                        "title": "Deprecation",
                        "confidence": "strong",
                        "condition": ""
                    }
                ],
                "skills": [
                    "typo3-core-patch-development"
                ],
                "skillsOwed": "Owned by: typo3-core-patch-development. Load it now, before the next step: from your skill list, where its name may carry the server name as a prefix, or else call typo3_skill_lookup with that id, or read typo3://skill/typo3-core-patch-development/SKILL.md. The skill gives the working order for this kind of work, and this brief is one call inside it.",
                "staleSkills": [],
                "staleSkillsOwed": "",
                "guides": [
                    {
                        "id": "any/writing/the-prose-a-patch-carries",
                        "title": "The Prose a Patch Contains",
                        "when": "Before you write the comments and docblocks of a patch somebody else reviews, and again before you submit the patch. Also when you review the prose of somebody else's patch: its comments, its docblocks and its commit message. It is about the wording rather than about whether the comment is necessary at all, which is the codebase's own rule.",
                        "scope": "any",
                        "tool": "typo3_rule_lookup"
                    }
                ],
                "surfaces": [],
                "surfacesOwed": "",
                "hints": [
                    {
                        "id": "system-extension-boundaries",
                        "title": "Where One System Extension Ends and the Next Begins",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "A system extension names the packages it uses in its own composer.json require. impexp requires typo3/cms-core and nothing else; fluid_styled_content requires core, fluid and frontend. A class from a package not named there works in every core checkout, because the root autoloader loads all of them. It fails in a project that installs the extension without that package. So a patch that reaches into another extension adds the requirement, or stays inside its own.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "@internal on a class or a method marks what another extension may not use, whatever the visibility says. A change to it takes no deprecation, and an Important changelog entry rather than a Breaking one where installations used it. So a caller in another extension is a finding in that caller. Nothing checks either boundary: checkComposer compares each extension's constraints against the root composer.json, and no integrity check reads a cross-extension call.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A patch that begins in one extension and adds a class or a method in another has crossed. The addition is the second extension's: its tests cover it, and the hints for its subsystem judge it, whatever the patch is named after. A boundary that really moves is a contract change and says so in its commit message.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "deprecated-apis",
                        "title": "Deprecated APIs",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "Whether an API is deprecated is a property of the branch you work on, not of TYPO3 as a whole. Where you work in an installation the server reads that branch: typo3_project_describe names the TYPO3 version installed there, and typo3_changelog_lookup answers from the changelog its core package ships.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Read the declaration itself: an @deprecated annotation together with a trigger_error(..., E_USER_DEPRECATED) call is what marks one. The core marks nothing with PHP's #[\\Deprecated] attribute, so finding none says nothing about what is deprecated.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The trigger does not have to sit in the declaring body, so a file without one settles nothing. A method, a property or a class can raise from its caller, from the __get() and __call() of PublicPropertyDeprecationTrait and PublicMethodDeprecationTrait where the member was made protected and listed there, or from whatever resolves the class.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A class constant and an enum case are where the docblock stands alone: nothing runs when one is read, so no trigger_error can be attached to it anywhere. Such a deprecation raises nothing — no deprecation log entry, nothing for a test suite running with failOnDeprecation — and the call site turns into a fatal error in the major that removes it. What finds it is the extension scanner, through the ClassConstantMatcher entry the deprecating patch must add for it, rather than anything at runtime.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The deprecation log is off by default. DefaultConfiguration.php declares a FileWriter for LOG.TYPO3.CMS.deprecations at level NOTICE with disabled set to true. Set $GLOBALS['TYPO3_CONF_VARS']['LOG']['TYPO3']['CMS']['deprecations']['writerConfiguration'][LogLevel::NOTICE][FileWriter::class]['disabled'] to false, or choose the Debug preset in the Install Tool. The entries then go to a log file below var/log with deprecations in its name. A trigger the extension scanner has no matcher for shows there and nowhere else, and only for the code paths a request runs.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "What a branch deprecated is recorded in typo3/sysext/core/Documentation/Changelog/<version>/Deprecation-<issue>-<Title>.rst and in the matchers below typo3/sysext/install/Configuration/ExtensionScanner/Php/. Take the migration path from there instead of assuming a replacement.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "An entry's Impact section is prose and can promise a deprecation warning the code does not raise. What is raised is a property of the declaration, so read that for the severity rather than the entry.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A deprecated API keeps working until the next major release, so an existing call site is not automatically a defect. New code uses the replacement the changelog names.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Authoring a deprecation and finding out what a version deprecated are two directions through the same files. From the reading side: the changelog directory and the extension scanner matchers ship with the core and install packages of any installation, the Extension Scanner in the Install Tool runs the matchers over an extension, and `typo3 upgrade:list` and `typo3 upgrade:run` are the console side of the migrations.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "@internal on a class or on a member says it is not public API, and both are read: a public class can have an internal method. It is an input to whether a removal is breaking and never the answer on its own.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "What settles it is whether anything outside the core calls it. The core has removed @internal members both as a breaking change and as an Important note, and what separates the two is the call sites rather than the marker: a Breaking entry names them in its Affected installations section, and the extension scanner matchers are where they are looked for. Writing that section is the test of whether there is one. Where there is none, the removal is an ordinary [TASK] with no marker, no changelog entry and no matcher.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "An absent annotation is not a statement that something is public API. Read the changelog for the subsystem and the extension scanner matchers before concluding either way.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "public-api-surface",
                        "title": "Changing a Public Method Signature",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "A public or protected method on a class that is not final is an override point: something outside the package may already override it, and PHP compares the two declarations when that subclass is loaded.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Adding a parameter to such a method is a signature change, an optional one included. The subclass that declares the old signature fatals as it is autoloaded — \"Declaration of Sub::start() must be compatible with Base::start()\" — and nothing in the class being edited names it.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A constructor is the exception. PHP compares no constructor between a class and its subclass unless an interface or an abstract constructor declares it. So a changed constructor reaches a subclass only through its parent::__construct() call: an argument the parent no longer takes at the end is dropped without a word, one removed in between moves the rest, and an added required one fails. Code that calls new with the old arguments meets the same.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A new required parameter goes before the optional ones. PHP treats an optional parameter declared before a required one as required and reports a deprecation, so its default no longer applies. Where an argument moves in front of an optional one, every caller that passes arguments by position changes too.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The core settles a changed constructor on who calls it. A service that only the container builds changes its dependencies with no changelog entry and no [!!!], and a review reports no missing one. A class that code constructs with new, such as a DTO, a value object or an event, gets a Breaking entry. So does a class that extensions often extend, such as a form finisher, unless the new dependency is an optional last argument.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "Nothing in a core checkout reports it. No core class has to override the method, so the unit, functional, coding-guidelines and static-analysis runs are all green on the change.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "A protected member of an ordinary core class needs no changelog entry and no extension scanner matcher. Only a subclass or an XCLASS can break on a change to it, and the integrator takes that risk. Two kinds of class keep the Breaking rule for their protected members: an abstract class, and a class whose file has a comment that says extensions may extend it.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "The core files a changed public method as breaking on the possibility of an override rather than on a demonstrated one. Its changelog entries name the affected installations as the extensions extending the method, and one that calls that set very unlikely files it as breaking anyway.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "The exception is a public member the core has taken out of its public API with @internal, which takes an Important entry instead of a Breaking one. The change still needs an entry; only its type changes, and that is what lets such a change reach a release line.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "So the target branch is decided here rather than at commit-message time. A maintained release line accepts no breaking change, no deprecation and no feature, which leaves Important the only one of the four it takes — a fix for one cannot include the signature change at all.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "Add rather than widen where the change has to reach a release line: a method of its own, or the state passed on something the callee already receives — the core puts the calling ContentObjectRenderer on the request as the currentContentObject attribute instead of into a signature. Declaring the class or the method final first saves nothing, because that is itself a breaking change with an entry of its own.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Which entries decide each of those, and what the extension scanner can and cannot find, is typo3_rule_lookup(query \"breaking change\").",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "A change that moves no member at all is settled the other way round, on what it renders: typo3_hint_lookup with the id breaking-without-a-moved-member.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "A shipped TypeScript module has no compile-time consumer: no .d.ts stands below typo3/sysext and Build/tsconfig.json emits none, so a changed member type breaks no build outside the core. What a consumer reaches is the built JavaScript below Resources/Public/JavaScript, where protected is a word the build dropped, so the surface is every export and every member a module outside the core can call.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A moved or renamed export of a shipped module gets a Deprecation changelog entry with the :js: role and a deprecation notice in the browser console, as the core wrote when it moved markFieldAsChanged() out of @typo3/backend/form-engine-validation. A module marked @internal in its TypeScript needs none.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "events-extension-points",
                        "title": "Events and Extension Points",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "A listener is registered with the #[AsEventListener] attribute from TYPO3\\CMS\\Core\\Attribute, on the class or on a single method. Its arguments are identifier, event, method, before and after; the attribute is repeatable, so one class can listen to several events. Autoconfiguration picks it up — do not add an event.listener tag to Services.yaml, no core listener is registered that way.",
                                "since": 13,
                                "until": null,
                                "versions": "TYPO3 v13 and newer",
                                "scope": null
                            },
                            {
                                "text": "Event classes live in Classes/Event/ of the extension that dispatches them, are final, and are readonly where the payload is immutable. A listener that may change the outcome gets setters on the event instead of a return value.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Keep event payloads minimal and stable, and prefer a new event over a hook: a hook is only the right answer where the subsystem still has hook-based extension points.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The surviving hooks are a subsystem fact, not a second extension-point registry. Ask the subsystem hint with the intent — for example prefilling a form field — so it can name both the remaining hook and the narrower event; the form-framework hint records EXT:form's two remaining SC_OPTIONS calls.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A PSR-14 event is public API. A new one needs a changelog entry, careful naming, and regression coverage.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    }
                ],
                "hintsOwed": "The hints below are typo3_hint_lookup's, matched for these paths and quoted whole. A finding that cites one of these rules is citing that lookup rather than this guide. A brief names the 4 strongest per group of paths, which is not everything the lookup returns for them — call it for the rest, by path, with a larger limit, or by id.",
                "omittedHints": [
                    {
                        "id": "persistence-query-class",
                        "title": "Which Class Contains a Database Query",
                        "category": "PHP",
                        "lookup": "typo3_hint_lookup with id \"persistence-query-class\"",
                        "owed": true
                    }
                ],
                "omittedHintsOwed": "Still due after this brief, and not quoted below: persistence-query-class. Each is the one typo3_hint_lookup call by id its entry names as lookup, and an id left out of a batch is still due. A subject named here and not below is one this brief did not reach.",
                "rules": [
                    {
                        "documentId": "core/contribution/commit-messages",
                        "title": "TYPO3 Core Commit Message Rules",
                        "uri": "typo3://guides/core/contribution/commit-messages",
                        "heading": "Deprecations",
                        "body": "- A deprecation must not use `[!!!]`.\n- A deprecation may only use `[TASK]` or `[FEATURE]`.\n- A deprecation must have a changelog RST file.\n- A deprecation needs migration guidance and may need extension scanner\n  considerations.\n- All of the above is the author's side. The reader's side works the other way\n  round. It asks what a given version deprecated, and what that means for code\n  that uses it. The Extension Scanner in the Install Tool checks an installation\n  against two directories. Those are the changelog files below\n  `Documentation/Changelog/` of the core package, and the matchers below the\n  install package's `Configuration/ExtensionScanner/Php/`. Both ship with a\n  Composer installation.",
                        "versions": "",
                        "coverage": 1,
                        "score": 77,
                        "truncated": false
                    },
                    {
                        "documentId": "core/contribution/commit-messages",
                        "title": "TYPO3 Core Commit Message Rules",
                        "uri": "typo3://guides/core/contribution/commit-messages",
                        "heading": "Breaking Changes",
                        "body": "- A breaking change must use `[!!!]` before the keyword.\n- A breaking change must have a changelog RST file.\n- A breaking change should usually target `main`.\n- A removed or narrowed PHP API gets an extension scanner matcher entry in the\n  same patch, below `typo3/sysext/install/Configuration/ExtensionScanner/Php/`.\n  How code writes the removed member where it uses it decides the file:\n  - `MethodCallMatcher.php` — an instance method.\n  - `MethodCallStaticMatcher.php` — a static method.\n  - `PropertyPublicMatcher.php` — a removed public property.\n  - `PropertyProtectedMatcher.php` — a public property that became protected.\n  - `ClassNameMatcher.php` — a whole class or interface.\n- Visibility decides the matcher file for a property, never for a method. The\n  method matchers are a weak match on the method name where code uses it. They\n  do not resolve the class, so they cannot see visibility, and a protected\n  method goes with a public one. `RendererRegistry->getRendererInstances` went\n  from public to protected in `Breaking-110277`, and it is in\n  `MethodCallMatcher.php`. The list above has no row for a protected method\n  because it needs none. That absence says nothing about whether the change\n  needs an entry.\n- The fully qualified name with `->` or `::` keys an entry. The entry has\n  `restFiles`, which names the changelog file that removed the member. The\n  method matchers add `numberOfMandatoryArguments` and\n  `maximumNumberOfArguments`. A member deprecated before its removal lists both\n  changelog files.\n- Every Breaking and Deprecation entry has exactly one of `NotScanned`,\n  `PartiallyScanned` and `FullyScanned` in its `.. index::` line. The tag is a\n  claim about the scanner, and the matchers must make it true. `FullyScanned`\n  says the scanner finds every item the changelog entry names. The scanner reads\n  PHP. So what an entry changes in TypoScript, TCA, YAML or JavaScript leaves it\n  partially scanned.\n- `./Build/Scripts/runTests.sh -s checkExtensionScannerRst` checks that the\n  changelog files the matchers name exist. Nothing checks the other direction. A\n  missing entry surfaces when somebody audits the matcher files against the\n  changelog.",
                        "versions": "",
                        "coverage": 1,
                        "score": 22,
                        "truncated": false
                    }
                ],
                "checks": [
                    "CI=true ./Build/Scripts/runTests.sh -s unit",
                    "CI=true ./Build/Scripts/runTests.sh -s functional",
                    "CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp",
                    "CI=true ./Build/Scripts/runTests.sh -s checkRst",
                    "CI=true ./Build/Scripts/runTests.sh -s checkExtensionScannerRst"
                ],
                "checksOwed": "",
                "conditionalChecks": [],
                "testSuites": [
                    {
                        "suite": "checkIntegrityPhp",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp",
                        "runs": "check",
                        "targeted": null,
                        "description": "Reads typo3/sysext/*/Classes, Tests/Unit and Tests/Functional for the conventions neither lintPhp nor cgl covers: the exception code on every throw, the annotations, the namespace against the path, the test method prefix and the final test class.",
                        "whenToUse": "Run it on any patch that writes PHP, test fixtures included — the core's own pre-merge pipeline runs it, so what it reports fails review before a person reads the patch. The one it reports most is the exception code: every throw needs a unique ten-digit integer, and undefined, duplicate and malformed ones each come back with the file and the line.",
                        "domains": [
                            "php"
                        ],
                        "base": true,
                        "verifies": true,
                        "versions": "TYPO3 v13 and newer"
                    }
                ],
                "beforeYouRun": "Copy untracked work aside before starting a suite, and a new test file with its fixtures under a `Tests/` directory is exactly that. Most suites state `runs: unknown`, and it means nothing here reads what the core's own test code writes into the checkout the container mounts. One session lost four such files during a run and got them back only from a copy it had made on a hunch. Committing is the other way out and is not available to a session working the core's own rules, which is why the copy leads. The script itself removes files only in `-s clean`, `-s cleanBuild`, `-s cleanCache`, `-s cleanRenderedDocumentation` and `-s cleanTests`, so a file missing after any other suite did not go by `runTests.sh`.",
                "checklist": [
                    "A change is judged by what the editor and the visitor get once it is in place — that is what they must get. Where that outcome is wrong, the outcome is the defect, and the error it throws is the symptom.",
                    "Confirm the target TYPO3 core branch and issue context.",
                    "Inspect nearby code, tests, and established subsystem conventions.",
                    "Sweep the deprecations before writing: typo3_changelog_lookup with type \"deprecation\" and the query omitted, at TYPO3 v14. Only a change touching no TYPO3 API skips it, a CI file being the shape of one, and how small the diff is decides nothing. One call per tag: the ext: tag of each system extension this package calls into, and TCA, Fluid, Backend or Frontend for the kinds of file it ships. Every call also returns the tags that major has, so the second onwards is read off the first.",
                    "Keep the patch focused on the stated task.",
                    "Add or update the narrowest useful test coverage.",
                    "Run targeted tests first; broaden to CGL, functional, or npm checks when relevant.",
                    "Keep the cleanup mechanical; avoid mixing behavioural changes into the same patch.",
                    "Annotate the member @deprecated since TYPO3 v<the version this lands in>, will be removed in TYPO3 v<the next major>. and close that line with the migration sentence. Read both versions off the branch you are on rather than off an example.",
                    "Keep the member working and open its body with trigger_error('<Class>-><member>() is deprecated since TYPO3 v<the version this lands in> and will be removed in TYPO3 v<the next major>. <migration>', E_USER_DEPRECATED). The docblock and the message say the same three things, and the removal is a patch of its own in that major.",
                    "Migrate every caller of the deprecated API in the same patch, and confirm none is left behind.",
                    "Add a changelog file below typo3/sysext/core/Documentation/Changelog/<the minor this is released in>/ named Deprecation-<issue>-<UpperCamelCaseDescription>.rst. That directory's Index.rst pulls in every Deprecation-* file by glob, so naming the file correctly is the whole of including it and no index needs editing. Which directory a backport's file goes into is settled by typo3_rule_lookup with documentId=core/contribution/changelog rather than by this item.",
                    "Open the changelog file with .. include:: /Includes.rst.txt and a unique .. _deprecation-<issue>-<unix timestamp>: anchor directly above the 'Deprecation: #<issue> - <title>' headline, with See :issue:`<issue>` under it. Then Description, Impact, Affected installations and Migration — the last two are what this type needs beyond a feature entry.",
                    "End the changelog file with an .. index:: directive that names at least one subject tag and exactly one of FullyScanned, PartiallyScanned or NotScanned. Build/Scripts/validateRstFiles.php rejects a Deprecation file without the scanner tag, so add the tag rather than weighing whether to.",
                    "Back a FullyScanned or PartiallyScanned tag with an extension scanner matcher: an entry below typo3/sysext/install/Configuration/ExtensionScanner/Php/, keyed by the deprecated symbol and naming the changelog file in its restFiles. NotScanned is for what no matcher can find, not for what nobody wrote.",
                    "Use [TASK] or [FEATURE] as the commit keyword. A deprecation must never use the [!!!] breaking prefix.",
                    "Write the commit message with typo3_commit_message_guide and workflow=\"core\": summarize the changed behavior, the affected area and the commands you ran, and it returns a draft that has the keyword, the trailers and the wrapping."
                ],
                "checkoutDiscovery": [
                    {
                        "establish": "Whether the subject the task names exists in the checkout: the class, the table, the module or the data",
                        "how": "Search the checkout for it before you choose where the work goes. Where it is not there, ask the user rather than build what the request assumed. A word with two meanings in TYPO3 has two searches: \"repository\" is an Extbase repository and the git repository."
                    },
                    {
                        "establish": "Which files the task actually touches",
                        "how": "git status --short and git diff --name-only in the core checkout, then call typo3_hint_lookup with those paths for the conventions that apply to them."
                    },
                    {
                        "establish": "Which tests already cover them",
                        "how": "Core tests mirror the class path below typo3/sysext/<ext>/Tests/Unit/ and Tests/Functional/. Find the file there, then ask typo3_test_run_guide for the targeted runTests.sh invocation."
                    },
                    {
                        "establish": "The branch you are on and the branches the change is meant for",
                        "how": "git branch --show-current. In the normal case the patch targets main and the merging core team member handles the backport; push to a release branch only when the bug does not exist on main."
                    },
                    {
                        "establish": "Whether the paths, classes, labels, and identifiers named in an answer still exist on that branch",
                        "how": "Call typo3_component_lookup for curated backend components: it reads the active installation when the target matches. For uncatalogued code or another target branch, grep the checkout; typo3_snapshot_scope names the fallback revision."
                    },
                    {
                        "establish": "Whether an icon identifier is registered, and which one spells the shape you want",
                        "how": "Ask typo3_icon_lookup: it reads the registry of the installation this server was started in, the T3Icons set and every installed package included. Where there is no reachable installation, the same three places can be read by hand — typo3/sysext/core/Resources/Public/Icons/T3Icons/icons.json, the Configuration/Icons.php of each package, and typo3/sysext/core/Resources/Public/Icons/Flags/ for the flags-* family."
                    },
                    {
                        "establish": "Whether a label for this wording already exists",
                        "how": "Identify the XLF resource already used at the consuming code, then ask typo3_label_lookup with that resource. It applies the installation's resource overrides, but a match from another module or package is not reusable in this context. Where the console cannot be reached it reads the installed package's XLF file instead and says so; only where there is no installation at all is there nothing to ask."
                    }
                ],
                "nextTools": [
                    {
                        "tool": "typo3_skill_lookup",
                        "when": "with id \"typo3-core-patch-development\", before anything else below, unless this project has the skill installed — it gives the working order for this task, and this brief is one call inside it"
                    },
                    {
                        "tool": "typo3_commit_message_guide",
                        "when": "with workflow=\"core\" and isDeprecation=true, for the keyword and prefix rules a message pushed to Gerrit must meet"
                    },
                    {
                        "tool": "typo3_changelog_lookup",
                        "when": "for what 14 changed about this area — the first stop when you have not built on it recently, not only a lookup after the fact"
                    },
                    {
                        "tool": "typo3_hint_lookup",
                        "when": "with the concrete file paths, once they are known"
                    },
                    {
                        "tool": "typo3_test_run_guide",
                        "when": "for the targeted runTests.sh invocation — it lists every suite these domains contain, of which the testSuites above are the strongest few"
                    },
                    {
                        "tool": "typo3_task_guide",
                        "when": "again, where the work enters a subject this task did not name — the first file under a test directory, the first run of a check the repository declares, the first branch or commit, the first edit to code or documentation the package ships"
                    },
                    {
                        "tool": "typo3_feedback_record",
                        "when": "when one of these answers was wrong or incomplete"
                    }
                ],
                "owed": [
                    "A section states the range it is true for where it has one. What is bound elsewhere: call typo3_hint_lookup with targetVersion for a convention, and typo3_test_run_guide with targetVersion for a runTests.sh command.",
                    "Where the task is the whole procedure rather than the fact you searched for, read the page — typo3_rule_lookup with documentId, which needs no resource list.",
                    "Suites that match this task, strongest first. Each is one to decide about rather than one the list above left out, and typo3_test_run_guide contains the rest for these paths."
                ]
            }

brief: task only
~~~~~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "task": "Add a badge to the list module"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Task: Add a badge to the list module
            Change type: unknown
            Domains: php
            Recognized as: Backend UI markup
            Written up in the pages below, each one typo3_rule_lookup call with that documentId, no resource list needed — the procedure for this kind of work, which this brief does not repeat. Read the one whose sentence names the work you are about to do:
            - any/testing/browser-check (any) — Looking at a Change in a Real Browser. When you have to see a defect rather than assert it — a position, a stacking order, something that appears only while the page scrolls — and when a screenshot or a browser session has to run against an installation that already has the content.
            - any/writing/the-prose-a-patch-carries (any) — The Prose a Patch Contains. Before you write the comments and docblocks of a patch somebody else reviews, and again before you submit the patch. Also when you review the prose of somebody else's patch: its comments, its docblocks and its commit message. It is about the wording rather than about whether the comment is necessary at all, which is the codebase's own rule.

            Hints:
            The hints below are typo3_hint_lookup's, matched for these paths and quoted whole. A finding that cites one of these rules is citing that lookup rather than this guide.
            These are everything typo3_hint_lookup matches for these paths, so calling it again by path adds nothing; a subject it contains under another path or id is still a call away.

            ### PHP

            ## Changing a Public Method Signature
            Hints:
            - A public or protected method on a class that is not final is an override point: something outside the package may already override it, and PHP compares the two declarations when that subclass is loaded.
            - Adding a parameter to such a method is a signature change, an optional one included. The subclass that declares the old signature fatals as it is autoloaded — "Declaration of Sub::start() must be compatible with Base::start()" — and nothing in the class being edited names it.
            - A constructor is the exception. PHP compares no constructor between a class and its subclass unless an interface or an abstract constructor declares it. So a changed constructor reaches a subclass only through its parent::__construct() call: an argument the parent no longer takes at the end is dropped without a word, one removed in between moves the rest, and an added required one fails. Code that calls new with the old arguments meets the same.
            - A new required parameter goes before the optional ones. PHP treats an optional parameter declared before a required one as required and reports a deprecation, so its default no longer applies. Where an argument moves in front of an optional one, every caller that passes arguments by position changes too.
            - The core settles a changed constructor on who calls it. A service that only the container builds changes its dependencies with no changelog entry and no [!!!], and a review reports no missing one. A class that code constructs with new, such as a DTO, a value object or an event, gets a Breaking entry. So does a class that extensions often extend, such as a form finisher, unless the new dependency is an optional last argument.
            - Nothing in a core checkout reports it. No core class has to override the method, so the unit, functional, coding-guidelines and static-analysis runs are all green on the change.
            - A protected member of an ordinary core class needs no changelog entry and no extension scanner matcher. Only a subclass or an XCLASS can break on a change to it, and the integrator takes that risk. Two kinds of class keep the Breaking rule for their protected members: an abstract class, and a class whose file has a comment that says extensions may extend it.
            - The core files a changed public method as breaking on the possibility of an override rather than on a demonstrated one. Its changelog entries name the affected installations as the extensions extending the method, and one that calls that set very unlikely files it as breaking anyway.
            - The exception is a public member the core has taken out of its public API with @internal, which takes an Important entry instead of a Breaking one. The change still needs an entry; only its type changes, and that is what lets such a change reach a release line.
            - So the target branch is decided here rather than at commit-message time. A maintained release line accepts no breaking change, no deprecation and no feature, which leaves Important the only one of the four it takes — a fix for one cannot include the signature change at all.
            - Add rather than widen where the change has to reach a release line: a method of its own, or the state passed on something the callee already receives — the core puts the calling ContentObjectRenderer on the request as the currentContentObject attribute instead of into a signature. Declaring the class or the method final first saves nothing, because that is itself a breaking change with an entry of its own.
            - Which entries decide each of those, and what the extension scanner can and cannot find, is typo3_rule_lookup(query "breaking change").
            - A change that moves no member at all is settled the other way round, on what it renders: typo3_hint_lookup with the id breaking-without-a-moved-member.
            - A shipped TypeScript module has no compile-time consumer: no .d.ts stands below typo3/sysext and Build/tsconfig.json emits none, so a changed member type breaks no build outside the core. What a consumer reaches is the built JavaScript below Resources/Public/JavaScript, where protected is a word the build dropped, so the surface is every export and every member a module outside the core can call.
            - A moved or renamed export of a shipped module gets a Deprecation changelog entry with the :js: role and a deprecation notice in the browser console, as the core wrote when it moved markFieldAsChanged() out of @typo3/backend/form-engine-validation. A module marked @internal in its TypeScript needs none.

            Relevant TYPO3 core checks — the list to run, whatever this task turns out to be:
            - `CI=true ./Build/Scripts/runTests.sh -s unit`
            - `CI=true ./Build/Scripts/runTests.sh -s functional`
            - `CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp`
            - `CI=true ./Build/Scripts/runTests.sh -s lintScss`
            - `CI=true ./Build/Scripts/runTests.sh -s build`

            Suites that match this task, strongest first. Each is one to decide about rather than one the list above left out, and typo3_test_run_guide contains the rest for these paths.
            Before running one: Copy untracked work aside before starting a suite, and a new test file with its fixtures under a `Tests/` directory is exactly that. Most suites state `runs: unknown`, and it means nothing here reads what the core's own test code writes into the checkout the container mounts. One session lost four such files during a run and got them back only from a copy it had made on a hunch. Committing is the other way out and is not available to a session working the core's own rules, which is why the copy leads. The script itself removes files only in `-s clean`, `-s cleanBuild`, `-s cleanCache`, `-s cleanRenderedDocumentation` and `-s cleanTests`, so a file missing after any other suite did not go by `runTests.sh`.
            ## listExceptionCodes
            `CI=true ./Build/Scripts/runTests.sh -s listExceptionCodes`
            Use it to see which codes are taken. It confirms nothing: a missing or duplicated code leaves this suite green, and checkIntegrityPhp is what reports one.
            ## cglGit
            `CI=true ./Build/Scripts/runTests.sh -s cglGit`
            Targeted: `CI=true ./Build/Scripts/runTests.sh -s cgl -n`
            Use for a focused pre-review check after creating a commit, from a normal checkout only. It is `Build/Scripts/cglFixMyCommit.sh` in the container, so running that script directly gains nothing and puts it on the host's PHP rather than on the one the branch pins. Its file list comes from git inside the container, and a git worktree keeps its gitdir outside the mounted directory: git fails, the list is empty, and the suite reports SUCCESS having read nothing. Use `cgl -n` where the checkout may be a worktree — it asks git nothing.
            ## cglHeaderGit
            `CI=true ./Build/Scripts/runTests.sh -s cglHeaderGit`
            Targeted: `CI=true ./Build/Scripts/runTests.sh -s cglHeader -n`
            Use for a focused header check after creating a commit, from a normal checkout only. It is `Build/Scripts/cglFixMyCommitFileHeader.sh` in the container, and its file list comes from git inside the container: a git worktree keeps its gitdir outside the mounted directory, git fails, the list is empty, and the suite reports SUCCESS having read nothing. Use `cglHeader -n` where the checkout may be a worktree — it asks git nothing.

            Suggested checklist:
            - A change is judged by what the editor and the visitor get once it is in place — that is what they must get. Where that outcome is wrong, the outcome is the defect, and the error it throws is the symptom.
            - Confirm the target TYPO3 core branch and issue context.
            - Inspect nearby code, tests, and established subsystem conventions.
            - Sweep the deprecations before writing: typo3_changelog_lookup with type "deprecation" and the query omitted, at TYPO3 v14. Only a change touching no TYPO3 API skips it, a CI file being the shape of one, and how small the diff is decides nothing. One call per tag: the ext: tag of each system extension this package calls into, and TCA, Fluid, Backend or Frontend for the kinds of file it ships. Every call also returns the tags that major has, so the second onwards is read off the first.
            - Keep the patch focused on the stated task.
            - Add or update the narrowest useful test coverage.
            - Run targeted tests first; broaden to CGL, functional, or npm checks when relevant.
            - Use the existing backend component classes and their documented markup instead of new ad-hoc classes.
            - Check the styleguide demo of the component for the canonical structure.
            - Write the commit message with typo3_commit_message_guide and workflow="core": summarize the changed behavior, the affected area and the commands you ran, and it returns a draft that has the keyword, the trailers and the wrapping.

            Establish in your checkout — this server cannot see it:
            - Whether the subject the task names exists in the checkout: the class, the table, the module or the data
              Search the checkout for it before you choose where the work goes. Where it is not there, ask the user rather than build what the request assumed. A word with two meanings in TYPO3 has two searches: "repository" is an Extbase repository and the git repository.
            - Which files the task actually touches
              git status --short and git diff --name-only in the core checkout, then call typo3_hint_lookup with those paths for the conventions that apply to them.
            - Which tests already cover them
              Core tests mirror the class path below typo3/sysext/<ext>/Tests/Unit/ and Tests/Functional/. Find the file there, then ask typo3_test_run_guide for the targeted runTests.sh invocation.
            - The branch you are on and the branches the change is meant for
              git branch --show-current. In the normal case the patch targets main and the merging core team member handles the backport; push to a release branch only when the bug does not exist on main.
            - Whether the paths, classes, labels, and identifiers named in an answer still exist on that branch
              Call typo3_component_lookup for curated backend components: it reads the active installation when the target matches. For uncatalogued code or another target branch, grep the checkout; typo3_snapshot_scope names the fallback revision.
            - Whether an icon identifier is registered, and which one spells the shape you want
              Ask typo3_icon_lookup: it reads the registry of the installation this server was started in, the T3Icons set and every installed package included. Where there is no reachable installation, the same three places can be read by hand — typo3/sysext/core/Resources/Public/Icons/T3Icons/icons.json, the Configuration/Icons.php of each package, and typo3/sysext/core/Resources/Public/Icons/Flags/ for the flags-* family.
            - Whether a label for this wording already exists
              Identify the XLF resource already used at the consuming code, then ask typo3_label_lookup with that resource. It applies the installation's resource overrides, but a match from another module or package is not reusable in this context. Where the console cannot be reached it reads the installed package's XLF file instead and says so; only where there is no installation at all is there nothing to ask.

            Next lookups for this task:
            - typo3_component_lookup — before writing backend markup or CSS classes
            - typo3_changelog_lookup — for what 14 changed about this area — the first stop when you have not built on it recently, not only a lookup after the fact
            - typo3_hint_lookup — with the concrete file paths, once they are known
            - typo3_test_run_guide — for the targeted runTests.sh invocation — it lists every suite these domains contain, of which the testSuites above are the strongest few
            - typo3_commit_message_guide — with workflow="core", before committing — the default is a repository of your own and demands no Forge issue or release trailer
            - typo3_task_guide — again, where the work enters a subject this task did not name — the first file under a test directory, the first run of a check the repository declares, the first branch or commit, the first edit to code or documentation the package ships
            - typo3_feedback_record — when one of these answers was wrong or incomplete

    .. tab:: Data

        .. code-block:: json

            {
                "task": "Add a badge to the list module",
                "paths": [],
                "scopes": [],
                "changeType": "unknown",
                "targetVersion": 14,
                "targetVersions": [
                    14
                ],
                "domains": [
                    "php"
                ],
                "scope": "core",
                "intents": [
                    {
                        "id": "backend-ui",
                        "title": "Backend UI markup",
                        "confidence": "strong",
                        "condition": "only if the change adds or alters backend component markup or CSS classes"
                    }
                ],
                "skills": [],
                "skillsOwed": "",
                "staleSkills": [],
                "staleSkillsOwed": "",
                "guides": [
                    {
                        "id": "any/testing/browser-check",
                        "title": "Looking at a Change in a Real Browser",
                        "when": "When you have to see a defect rather than assert it — a position, a stacking order, something that appears only while the page scrolls — and when a screenshot or a browser session has to run against an installation that already has the content.",
                        "scope": "any",
                        "tool": "typo3_rule_lookup"
                    },
                    {
                        "id": "any/writing/the-prose-a-patch-carries",
                        "title": "The Prose a Patch Contains",
                        "when": "Before you write the comments and docblocks of a patch somebody else reviews, and again before you submit the patch. Also when you review the prose of somebody else's patch: its comments, its docblocks and its commit message. It is about the wording rather than about whether the comment is necessary at all, which is the codebase's own rule.",
                        "scope": "any",
                        "tool": "typo3_rule_lookup"
                    }
                ],
                "surfaces": [],
                "surfacesOwed": "",
                "hints": [
                    {
                        "id": "public-api-surface",
                        "title": "Changing a Public Method Signature",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "A public or protected method on a class that is not final is an override point: something outside the package may already override it, and PHP compares the two declarations when that subclass is loaded.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Adding a parameter to such a method is a signature change, an optional one included. The subclass that declares the old signature fatals as it is autoloaded — \"Declaration of Sub::start() must be compatible with Base::start()\" — and nothing in the class being edited names it.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A constructor is the exception. PHP compares no constructor between a class and its subclass unless an interface or an abstract constructor declares it. So a changed constructor reaches a subclass only through its parent::__construct() call: an argument the parent no longer takes at the end is dropped without a word, one removed in between moves the rest, and an added required one fails. Code that calls new with the old arguments meets the same.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A new required parameter goes before the optional ones. PHP treats an optional parameter declared before a required one as required and reports a deprecation, so its default no longer applies. Where an argument moves in front of an optional one, every caller that passes arguments by position changes too.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The core settles a changed constructor on who calls it. A service that only the container builds changes its dependencies with no changelog entry and no [!!!], and a review reports no missing one. A class that code constructs with new, such as a DTO, a value object or an event, gets a Breaking entry. So does a class that extensions often extend, such as a form finisher, unless the new dependency is an optional last argument.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "Nothing in a core checkout reports it. No core class has to override the method, so the unit, functional, coding-guidelines and static-analysis runs are all green on the change.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "A protected member of an ordinary core class needs no changelog entry and no extension scanner matcher. Only a subclass or an XCLASS can break on a change to it, and the integrator takes that risk. Two kinds of class keep the Breaking rule for their protected members: an abstract class, and a class whose file has a comment that says extensions may extend it.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "The core files a changed public method as breaking on the possibility of an override rather than on a demonstrated one. Its changelog entries name the affected installations as the extensions extending the method, and one that calls that set very unlikely files it as breaking anyway.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "The exception is a public member the core has taken out of its public API with @internal, which takes an Important entry instead of a Breaking one. The change still needs an entry; only its type changes, and that is what lets such a change reach a release line.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "So the target branch is decided here rather than at commit-message time. A maintained release line accepts no breaking change, no deprecation and no feature, which leaves Important the only one of the four it takes — a fix for one cannot include the signature change at all.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "Add rather than widen where the change has to reach a release line: a method of its own, or the state passed on something the callee already receives — the core puts the calling ContentObjectRenderer on the request as the currentContentObject attribute instead of into a signature. Declaring the class or the method final first saves nothing, because that is itself a breaking change with an entry of its own.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Which entries decide each of those, and what the extension scanner can and cannot find, is typo3_rule_lookup(query \"breaking change\").",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "A change that moves no member at all is settled the other way round, on what it renders: typo3_hint_lookup with the id breaking-without-a-moved-member.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            },
                            {
                                "text": "A shipped TypeScript module has no compile-time consumer: no .d.ts stands below typo3/sysext and Build/tsconfig.json emits none, so a changed member type breaks no build outside the core. What a consumer reaches is the built JavaScript below Resources/Public/JavaScript, where protected is a word the build dropped, so the surface is every export and every member a module outside the core can call.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A moved or renamed export of a shipped module gets a Deprecation changelog entry with the :js: role and a deprecation notice in the browser console, as the core wrote when it moved markFieldAsChanged() out of @typo3/backend/form-engine-validation. A module marked @internal in its TypeScript needs none.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    }
                ],
                "hintsOwed": "The hints below are typo3_hint_lookup's, matched for these paths and quoted whole. A finding that cites one of these rules is citing that lookup rather than this guide. These are everything typo3_hint_lookup matches for these paths, so calling it again by path adds nothing; a subject it contains under another path or id is still a call away.",
                "omittedHints": [],
                "omittedHintsOwed": "",
                "rules": [],
                "checks": [
                    "CI=true ./Build/Scripts/runTests.sh -s unit",
                    "CI=true ./Build/Scripts/runTests.sh -s functional",
                    "CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp",
                    "CI=true ./Build/Scripts/runTests.sh -s lintScss",
                    "CI=true ./Build/Scripts/runTests.sh -s build"
                ],
                "checksOwed": "",
                "conditionalChecks": [],
                "testSuites": [
                    {
                        "suite": "listExceptionCodes",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s listExceptionCodes",
                        "runs": "check",
                        "targeted": null,
                        "description": "Prints every exception code found below typo3/ as JSON. It runs the duplicate check with the flag that only prints, which skips both failure paths, so it exits successfully whatever it finds.",
                        "whenToUse": "Use it to see which codes are taken. It confirms nothing: a missing or duplicated code leaves this suite green, and checkIntegrityPhp is what reports one.",
                        "domains": [
                            "php"
                        ],
                        "base": false,
                        "verifies": false,
                        "versions": ""
                    },
                    {
                        "suite": "cglGit",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s cglGit",
                        "runs": "change",
                        "targeted": "CI=true ./Build/Scripts/runTests.sh -s cgl -n",
                        "description": "Checks and fixes coding guideline issues in the latest committed patch.",
                        "whenToUse": "Use for a focused pre-review check after creating a commit, from a normal checkout only. It is `Build/Scripts/cglFixMyCommit.sh` in the container, so running that script directly gains nothing and puts it on the host's PHP rather than on the one the branch pins. Its file list comes from git inside the container, and a git worktree keeps its gitdir outside the mounted directory: git fails, the list is empty, and the suite reports SUCCESS having read nothing. Use `cgl -n` where the checkout may be a worktree — it asks git nothing.",
                        "domains": [
                            "php"
                        ],
                        "base": false,
                        "verifies": true,
                        "versions": ""
                    },
                    {
                        "suite": "cglHeaderGit",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s cglHeaderGit",
                        "runs": "change",
                        "targeted": "CI=true ./Build/Scripts/runTests.sh -s cglHeader -n",
                        "description": "Checks and fixes the licence header in the latest committed patch.",
                        "whenToUse": "Use for a focused header check after creating a commit, from a normal checkout only. It is `Build/Scripts/cglFixMyCommitFileHeader.sh` in the container, and its file list comes from git inside the container: a git worktree keeps its gitdir outside the mounted directory, git fails, the list is empty, and the suite reports SUCCESS having read nothing. Use `cglHeader -n` where the checkout may be a worktree — it asks git nothing.",
                        "domains": [
                            "php"
                        ],
                        "base": false,
                        "verifies": true,
                        "versions": ""
                    }
                ],
                "beforeYouRun": "Copy untracked work aside before starting a suite, and a new test file with its fixtures under a `Tests/` directory is exactly that. Most suites state `runs: unknown`, and it means nothing here reads what the core's own test code writes into the checkout the container mounts. One session lost four such files during a run and got them back only from a copy it had made on a hunch. Committing is the other way out and is not available to a session working the core's own rules, which is why the copy leads. The script itself removes files only in `-s clean`, `-s cleanBuild`, `-s cleanCache`, `-s cleanRenderedDocumentation` and `-s cleanTests`, so a file missing after any other suite did not go by `runTests.sh`.",
                "checklist": [
                    "A change is judged by what the editor and the visitor get once it is in place — that is what they must get. Where that outcome is wrong, the outcome is the defect, and the error it throws is the symptom.",
                    "Confirm the target TYPO3 core branch and issue context.",
                    "Inspect nearby code, tests, and established subsystem conventions.",
                    "Sweep the deprecations before writing: typo3_changelog_lookup with type \"deprecation\" and the query omitted, at TYPO3 v14. Only a change touching no TYPO3 API skips it, a CI file being the shape of one, and how small the diff is decides nothing. One call per tag: the ext: tag of each system extension this package calls into, and TCA, Fluid, Backend or Frontend for the kinds of file it ships. Every call also returns the tags that major has, so the second onwards is read off the first.",
                    "Keep the patch focused on the stated task.",
                    "Add or update the narrowest useful test coverage.",
                    "Run targeted tests first; broaden to CGL, functional, or npm checks when relevant.",
                    "Use the existing backend component classes and their documented markup instead of new ad-hoc classes.",
                    "Check the styleguide demo of the component for the canonical structure.",
                    "Write the commit message with typo3_commit_message_guide and workflow=\"core\": summarize the changed behavior, the affected area and the commands you ran, and it returns a draft that has the keyword, the trailers and the wrapping."
                ],
                "checkoutDiscovery": [
                    {
                        "establish": "Whether the subject the task names exists in the checkout: the class, the table, the module or the data",
                        "how": "Search the checkout for it before you choose where the work goes. Where it is not there, ask the user rather than build what the request assumed. A word with two meanings in TYPO3 has two searches: \"repository\" is an Extbase repository and the git repository."
                    },
                    {
                        "establish": "Which files the task actually touches",
                        "how": "git status --short and git diff --name-only in the core checkout, then call typo3_hint_lookup with those paths for the conventions that apply to them."
                    },
                    {
                        "establish": "Which tests already cover them",
                        "how": "Core tests mirror the class path below typo3/sysext/<ext>/Tests/Unit/ and Tests/Functional/. Find the file there, then ask typo3_test_run_guide for the targeted runTests.sh invocation."
                    },
                    {
                        "establish": "The branch you are on and the branches the change is meant for",
                        "how": "git branch --show-current. In the normal case the patch targets main and the merging core team member handles the backport; push to a release branch only when the bug does not exist on main."
                    },
                    {
                        "establish": "Whether the paths, classes, labels, and identifiers named in an answer still exist on that branch",
                        "how": "Call typo3_component_lookup for curated backend components: it reads the active installation when the target matches. For uncatalogued code or another target branch, grep the checkout; typo3_snapshot_scope names the fallback revision."
                    },
                    {
                        "establish": "Whether an icon identifier is registered, and which one spells the shape you want",
                        "how": "Ask typo3_icon_lookup: it reads the registry of the installation this server was started in, the T3Icons set and every installed package included. Where there is no reachable installation, the same three places can be read by hand — typo3/sysext/core/Resources/Public/Icons/T3Icons/icons.json, the Configuration/Icons.php of each package, and typo3/sysext/core/Resources/Public/Icons/Flags/ for the flags-* family."
                    },
                    {
                        "establish": "Whether a label for this wording already exists",
                        "how": "Identify the XLF resource already used at the consuming code, then ask typo3_label_lookup with that resource. It applies the installation's resource overrides, but a match from another module or package is not reusable in this context. Where the console cannot be reached it reads the installed package's XLF file instead and says so; only where there is no installation at all is there nothing to ask."
                    }
                ],
                "nextTools": [
                    {
                        "tool": "typo3_component_lookup",
                        "when": "before writing backend markup or CSS classes"
                    },
                    {
                        "tool": "typo3_changelog_lookup",
                        "when": "for what 14 changed about this area — the first stop when you have not built on it recently, not only a lookup after the fact"
                    },
                    {
                        "tool": "typo3_hint_lookup",
                        "when": "with the concrete file paths, once they are known"
                    },
                    {
                        "tool": "typo3_test_run_guide",
                        "when": "for the targeted runTests.sh invocation — it lists every suite these domains contain, of which the testSuites above are the strongest few"
                    },
                    {
                        "tool": "typo3_commit_message_guide",
                        "when": "with workflow=\"core\", before committing — the default is a repository of your own and demands no Forge issue or release trailer"
                    },
                    {
                        "tool": "typo3_task_guide",
                        "when": "again, where the work enters a subject this task did not name — the first file under a test directory, the first run of a check the repository declares, the first branch or commit, the first edit to code or documentation the package ships"
                    },
                    {
                        "tool": "typo3_feedback_record",
                        "when": "when one of these answers was wrong or incomplete"
                    }
                ],
                "owed": [
                    "Suites that match this task, strongest first. Each is one to decide about rather than one the list above left out, and typo3_test_run_guide contains the rest for these paths."
                ]
            }

brief: paths of two kinds
~~~~~~~~~~~~~~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "task": "Fix the query that reads the events",
        "paths": [
            "packages/acme_events/Classes/Domain/Repository/EventRepository.php",
            "typo3/sysext/core/Classes/Database/Query/QueryBuilder.php"
        ],
        "changeType": "bugfix"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Of the paths given, packages/acme_events/Classes/Domain/Repository/EventRepository.php is outside the TYPO3 core — a project or third-party extension. What follows is split accordingly: what only the core repository has is left out of the half that is about it. The checks below, the changelog and the submission route belong to the core repository, so they are steps for the paths that are in it and for none of the others.

            Still due after this brief, and not quoted below: events-extension-points. Each is the one typo3_hint_lookup call by id its entry names as lookup, and an id left out of a batch is still due. A subject named here and not below is one this brief did not reach.
            - typo3_hint_lookup with id "events-extension-points" — Events and Extension Points

            Task: Fix the query that reads the events
            Change type: bugfix
            Domains: php
            Paths:
            - packages/acme_events/Classes/Domain/Repository/EventRepository.php (extension)
            - typo3/sysext/core/Classes/Database/Query/QueryBuilder.php
            Recognized as: Writing the change
            Possibly also: Registering an event listener, only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this. Its checklist items are marked as conditional below and its checks are listed separately.
            Owned by: typo3-core-patch-development. Load it now, before the next step: from your skill list, where its name may carry the server name as a prefix, or else call typo3_skill_lookup with that id, or read typo3://skill/typo3-core-patch-development/SKILL.md. The skill gives the working order for this kind of work, and this brief is one call inside it.
            Written up in the pages below, each one typo3_rule_lookup call with that documentId, no resource list needed — the procedure for this kind of work, which this brief does not repeat. Read the one whose sentence names the work you are about to do:
            - any/writing/the-prose-a-patch-carries (any) — The Prose a Patch Contains. Before you write the comments and docblocks of a patch somebody else reviews, and again before you submit the patch. Also when you review the prose of somebody else's patch: its comments, its docblocks and its commit message. It is about the wording rather than about whether the comment is necessary at all, which is the codebase's own rule.

            Hints:
            The hints below are typo3_hint_lookup's, matched for these paths and quoted whole. A finding that cites one of these rules is citing that lookup rather than this guide.
            A brief names the 4 strongest per group of paths, which is not everything the lookup returns for them — call it for the rest, by path, with a larger limit, or by id.

            # For typo3/sysext/core/Classes/Database/Query/QueryBuilder.php

            ### PHP

            ## Reading Records, and What Is Hidden From the Query
            Hints:
            - A QueryBuilder from ConnectionPool::getQueryBuilderForTable() already has a DefaultRestrictionContainer: DeletedRestriction, HiddenRestriction, StartTimeRestriction and EndTimeRestriction. A plain select therefore hides disabled and time-restricted rows without saying so, which is what a record that is in the database and not in the result usually is.
            - Taking them off is deliberate and partial: getRestrictions()->removeAll() drops all four, and the ordinary form adds DeletedRestriction back, because a deleted row is not a row. BackendUtility::getRecord() is the worked example — removeAll(), then DeletedRestriction unless the caller asked for it too.
            - The frontend uses FrontendRestrictionContainer instead, which PageRepository sets with the current Context: the same four plus WorkspaceRestriction and FrontendGroupRestriction. Access groups and workspaces are conditions there and nowhere else.
            - Outside the frontend a query returns the live record, and the workspace version is put on top of it afterwards: PageRepository::versionOL($table, $row) overlays it in place. It is a step after the query, not a condition in it.
            - The translation works the same way: PageRepository::getLanguageOverlay($table, $row, ?LanguageAspect) replaces the row's fields with the translated ones and honours the fallback chain the LanguageAspect describes. Selecting rows by sys_language_uid is not the same thing and misses the fallback. PageRepository::getPage() shows the order both are applied in: versionOL() first, then the language overlay.
            - PageRepository::getDefaultConstraints($table, $enableFieldsToIgnore) returns the enable-field conditions as QueryBuilder expressions, for a query that builds its own restrictions. [TYPO3 v13 and newer]
            - All of this is about which rows come back. What the object built from one of them is shaped like — and why $row['hidden'] is absent on it rather than false — is record-system-properties. [TYPO3 v13 and newer]

            ## Where One System Extension Ends and the Next Begins
            Hints:
            - A system extension names the packages it uses in its own composer.json require. impexp requires typo3/cms-core and nothing else; fluid_styled_content requires core, fluid and frontend. A class from a package not named there works in every core checkout, because the root autoloader loads all of them. It fails in a project that installs the extension without that package. So a patch that reaches into another extension adds the requirement, or stays inside its own.
            - @internal on a class or a method marks what another extension may not use, whatever the visibility says. A change to it takes no deprecation, and an Important changelog entry rather than a Breaking one where installations used it. So a caller in another extension is a finding in that caller. Nothing checks either boundary: checkComposer compares each extension's constraints against the root composer.json, and no integrity check reads a cross-extension call.
            - A patch that begins in one extension and adds a class or a method in another has crossed. The addition is the second extension's: its tests cover it, and the hints for its subsystem judge it, whatever the patch is named after. A boundary that really moves is a contract change and says so in its commit message.

            # For packages/acme_events/Classes/Domain/Repository/EventRepository.php — extension

            ### PHP

            ## Which Class Contains a Database Query
            Hints:
            - The core reads the database from repositories, controllers, services and many other classes. No core rule says which class of an extension contains a query.
            - A repository for each table is a convention of your own extension, and a recommendation rather than a rule. It gives one place for the queries of a table, the restrictions set once, and a class a unit test replaces with a stub.
            - A repository for a table without an Extbase model extends no class and returns rows. Most of the core's own repositories are built that way. Inject the ConnectionPool through its constructor.
            - A query method is public. A private findBy method in a service is a query the next caller writes again, and a test cannot call it directly.
            - Where the extension already keeps its queries in services or controllers, follow its layout and tell the user the choice. A review reports a private query method, not the layout.

            ## Models, Repositories and the Table Behind Them
            Hints:
            - A model maps onto the table its class name implies. Configuration/Extbase/Persistence/Classes.php is where a table named differently is mapped, together with the per-property column names and the record type of a single-table inheritance.
            - Orderings are property names, not column names. Ordering by the order records have in the backend therefore needs a property for that field on the model, although it is not a domain concept.

            Relevant TYPO3 core checks — the list to run, whatever this task turns out to be:
            - `CI=true ./Build/Scripts/runTests.sh -s unit`
            - `CI=true ./Build/Scripts/runTests.sh -s functional`
            - `CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp`

            Suites that match this task, strongest first. Each is one to decide about rather than one the list above left out, and typo3_test_run_guide contains the rest for these paths.
            Before running one: Copy untracked work aside before starting a suite, and a new test file with its fixtures under a `Tests/` directory is exactly that. Most suites state `runs: unknown`, and it means nothing here reads what the core's own test code writes into the checkout the container mounts. One session lost four such files during a run and got them back only from a copy it had made on a hunch. Committing is the other way out and is not available to a session working the core's own rules, which is why the copy leads. The script itself removes files only in `-s clean`, `-s cleanBuild`, `-s cleanCache`, `-s cleanRenderedDocumentation` and `-s cleanTests`, so a file missing after any other suite did not go by `runTests.sh`.
            ## checkIntegrityPhp
            `CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp`
            Run it on any patch that writes PHP, test fixtures included — the core's own pre-merge pipeline runs it, so what it reports fails review before a person reads the patch. The one it reports most is the exception code: every throw needs a unique ten-digit integer, and undefined, duplicate and malformed ones each come back with the file and the line.
            ## e2e-browser
            `CI=true ./Build/Scripts/runTests.sh -s e2e-browser`
            Use to watch a spec run and step through it. It prints the UI URL and the instance URL beside it, then waits on a keypress it reads from /dev/tty. Like e2e-prepare it needs a controlling terminal: a run that has none falls through to the cleanup that removes the containers, and still reports SUCCESS. A run killed before that cleanup leaves them up instead, which the invocation notes say how to read and end.
            ## cglGit
            `CI=true ./Build/Scripts/runTests.sh -s cglGit`
            Targeted: `CI=true ./Build/Scripts/runTests.sh -s cgl -n`
            Use for a focused pre-review check after creating a commit, from a normal checkout only. It is `Build/Scripts/cglFixMyCommit.sh` in the container, so running that script directly gains nothing and puts it on the host's PHP rather than on the one the branch pins. Its file list comes from git inside the container, and a git worktree keeps its gitdir outside the mounted directory: git fails, the list is empty, and the suite reports SUCCESS having read nothing. Use `cgl -n` where the checkout may be a worktree — it asks git nothing.
            ## checkExtensionScannerRst
            `CI=true ./Build/Scripts/runTests.sh -s checkExtensionScannerRst`
            Use when a deprecation or breaking change adds extension scanner matchers.

            Suggested checklist:
            - A change is judged by what the editor and the visitor get once it is in place — that is what they must get. Where that outcome is wrong, the outcome is the defect, and the error it throws is the symptom.
            - Confirm the target TYPO3 core branch and issue context.
            - Inspect nearby code, tests, and established subsystem conventions.
            - Sweep the deprecations before writing: typo3_changelog_lookup with type "deprecation" and the query omitted, at TYPO3 v14. Only a change touching no TYPO3 API skips it, a CI file being the shape of one, and how small the diff is decides nothing. One call per tag: the ext: tag of each system extension this package calls into, and TCA, Fluid, Backend or Frontend for the kinds of file it ships. Every call also returns the tags that major has, so the second onwards is read off the first.
            - Keep the patch focused on the stated task.
            - Add or update the narrowest useful test coverage.
            - Run targeted tests first; broaden to CGL, functional, or npm checks when relevant.
            - Reproduce the bug first, ideally with a failing test that the fix turns green.
            - Settle which release branches the fix goes to with typo3_commit_message_guide, which names the lines a change of this type takes and says when the developer decides about an older one. Whether the defect is on them is your reading, and a checkout containing one branch cannot make it.
            - A bugfix needs a changelog entry only where it changes what an installation renders, is configured by, or has documented, and then it is an Important below typo3/sysext/core/Documentation/Changelog/. Write it into the <lts>.x directory of the oldest branch the Releases: trailer names, and into both .x directories where two maintained lines take the change. The whole rule is one typo3_rule_lookup call with documentId "core/contribution/changelog".
            - Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: find the event that is really dispatched before writing a listener for it. An event class that reads plausibly and is dispatched nowhere is a listener that never runs and throws nothing, which is the failure this task shape has instead of an error.
            - Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: how a listener is registered is bound to the TYPO3 line and is not stated here: typo3_hint_lookup with id=events-extension-points gives both mechanisms with the versions each applies to, and a package serving two majors gets both from it.
            - Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: say what happens when another listener has already run. Ordering is declared or it is not there, and a listener that quietly assumes it goes first is correct until somebody installs a second extension.
            - Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: a hook is not the fallback. Where a subsystem still has hook-based extension points that is a fact about that subsystem — ask its own hint with the intent, and take the narrower event where there is one.
            - Write the commit message with typo3_commit_message_guide and workflow="core": summarize the changed behavior, the affected area and the commands you ran, and it returns a draft that has the keyword, the trailers and the wrapping.

            Establish in your checkout — this server cannot see it:
            - Whether the subject the task names exists in the checkout: the class, the table, the module or the data
              Search the checkout for it before you choose where the work goes. Where it is not there, ask the user rather than build what the request assumed. A word with two meanings in TYPO3 has two searches: "repository" is an Extbase repository and the git repository.
            - Which files the task actually touches
              git status --short and git diff --name-only in the core checkout, then call typo3_hint_lookup with those paths for the conventions that apply to them.
            - Which tests already cover them
              Core tests mirror the class path below typo3/sysext/<ext>/Tests/Unit/ and Tests/Functional/. Find the file there, then ask typo3_test_run_guide for the targeted runTests.sh invocation.
            - The branch you are on and the branches the change is meant for
              git branch --show-current. In the normal case the patch targets main and the merging core team member handles the backport; push to a release branch only when the bug does not exist on main.
            - Whether the paths, classes, labels, and identifiers named in an answer still exist on that branch
              Call typo3_component_lookup for curated backend components: it reads the active installation when the target matches. For uncatalogued code or another target branch, grep the checkout; typo3_snapshot_scope names the fallback revision.
            - Whether an icon identifier is registered, and which one spells the shape you want
              Ask typo3_icon_lookup: it reads the registry of the installation this server was started in, the T3Icons set and every installed package included. Where there is no reachable installation, the same three places can be read by hand — typo3/sysext/core/Resources/Public/Icons/T3Icons/icons.json, the Configuration/Icons.php of each package, and typo3/sysext/core/Resources/Public/Icons/Flags/ for the flags-* family.
            - Whether a label for this wording already exists
              Identify the XLF resource already used at the consuming code, then ask typo3_label_lookup with that resource. It applies the installation's resource overrides, but a match from another module or package is not reusable in this context. Where the console cannot be reached it reads the installed package's XLF file instead and says so; only where there is no installation at all is there nothing to ask.

            Next lookups for this task:
            - typo3_skill_lookup — with id "typo3-core-patch-development", before anything else below, unless this project has the skill installed — it gives the working order for this task, and this brief is one call inside it
            - typo3_hint_lookup — with id=events-extension-points, for the registration each covered line has and what an event class must give its listeners
            - typo3_extension_describe — for what the extension dispatching the event already registers
            - typo3_changelog_lookup — for what 14 changed about this area — the first stop when you have not built on it recently, not only a lookup after the fact
            - typo3_test_run_guide — for the targeted runTests.sh invocation — it lists every suite these domains contain, of which the testSuites above are the strongest few
            - typo3_commit_message_guide — with workflow="core", before committing — the default is a repository of your own and demands no Forge issue or release trailer
            - typo3_task_guide — again, where the work enters a subject this task did not name — the first file under a test directory, the first run of a check the repository declares, the first branch or commit, the first edit to code or documentation the package ships
            - typo3_feedback_record — when one of these answers was wrong or incomplete

    .. tab:: Data

        .. code-block:: json

            {
                "task": "Fix the query that reads the events",
                "paths": [
                    "packages/acme_events/Classes/Domain/Repository/EventRepository.php",
                    "typo3/sysext/core/Classes/Database/Query/QueryBuilder.php"
                ],
                "scopes": [
                    {
                        "path": "packages/acme_events/Classes/Domain/Repository/EventRepository.php",
                        "scope": "extension"
                    },
                    {
                        "path": "typo3/sysext/core/Classes/Database/Query/QueryBuilder.php",
                        "scope": "core"
                    }
                ],
                "changeType": "bugfix",
                "targetVersion": 14,
                "targetVersions": [
                    14
                ],
                "domains": [
                    "php"
                ],
                "scope": "core",
                "intents": [
                    {
                        "id": "patch",
                        "title": "Writing the change",
                        "confidence": "strong",
                        "condition": ""
                    },
                    {
                        "id": "event-listener",
                        "title": "Registering an event listener",
                        "confidence": "weak",
                        "condition": "only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this"
                    }
                ],
                "skills": [
                    "typo3-core-patch-development"
                ],
                "skillsOwed": "Owned by: typo3-core-patch-development. Load it now, before the next step: from your skill list, where its name may carry the server name as a prefix, or else call typo3_skill_lookup with that id, or read typo3://skill/typo3-core-patch-development/SKILL.md. The skill gives the working order for this kind of work, and this brief is one call inside it.",
                "staleSkills": [],
                "staleSkillsOwed": "",
                "guides": [
                    {
                        "id": "any/writing/the-prose-a-patch-carries",
                        "title": "The Prose a Patch Contains",
                        "when": "Before you write the comments and docblocks of a patch somebody else reviews, and again before you submit the patch. Also when you review the prose of somebody else's patch: its comments, its docblocks and its commit message. It is about the wording rather than about whether the comment is necessary at all, which is the codebase's own rule.",
                        "scope": "any",
                        "tool": "typo3_rule_lookup"
                    }
                ],
                "surfaces": [],
                "surfacesOwed": "",
                "hints": [
                    {
                        "id": "persistence-reading",
                        "title": "Reading Records, and What Is Hidden From the Query",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "A QueryBuilder from ConnectionPool::getQueryBuilderForTable() already has a DefaultRestrictionContainer: DeletedRestriction, HiddenRestriction, StartTimeRestriction and EndTimeRestriction. A plain select therefore hides disabled and time-restricted rows without saying so, which is what a record that is in the database and not in the result usually is.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Taking them off is deliberate and partial: getRestrictions()->removeAll() drops all four, and the ordinary form adds DeletedRestriction back, because a deleted row is not a row. BackendUtility::getRecord() is the worked example — removeAll(), then DeletedRestriction unless the caller asked for it too.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The frontend uses FrontendRestrictionContainer instead, which PageRepository sets with the current Context: the same four plus WorkspaceRestriction and FrontendGroupRestriction. Access groups and workspaces are conditions there and nowhere else.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Outside the frontend a query returns the live record, and the workspace version is put on top of it afterwards: PageRepository::versionOL($table, $row) overlays it in place. It is a step after the query, not a condition in it.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The translation works the same way: PageRepository::getLanguageOverlay($table, $row, ?LanguageAspect) replaces the row's fields with the translated ones and honours the fallback chain the LanguageAspect describes. Selecting rows by sys_language_uid is not the same thing and misses the fallback. PageRepository::getPage() shows the order both are applied in: versionOL() first, then the language overlay.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "PageRepository::getDefaultConstraints($table, $enableFieldsToIgnore) returns the enable-field conditions as QueryBuilder expressions, for a query that builds its own restrictions.",
                                "since": 13,
                                "until": null,
                                "versions": "TYPO3 v13 and newer",
                                "scope": null
                            },
                            {
                                "text": "All of this is about which rows come back. What the object built from one of them is shaped like — and why $row['hidden'] is absent on it rather than false — is record-system-properties.",
                                "since": 13,
                                "until": null,
                                "versions": "TYPO3 v13 and newer",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "system-extension-boundaries",
                        "title": "Where One System Extension Ends and the Next Begins",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "A system extension names the packages it uses in its own composer.json require. impexp requires typo3/cms-core and nothing else; fluid_styled_content requires core, fluid and frontend. A class from a package not named there works in every core checkout, because the root autoloader loads all of them. It fails in a project that installs the extension without that package. So a patch that reaches into another extension adds the requirement, or stays inside its own.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "@internal on a class or a method marks what another extension may not use, whatever the visibility says. A change to it takes no deprecation, and an Important changelog entry rather than a Breaking one where installations used it. So a caller in another extension is a finding in that caller. Nothing checks either boundary: checkComposer compares each extension's constraints against the root composer.json, and no integrity check reads a cross-extension call.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A patch that begins in one extension and adds a class or a method in another has crossed. The addition is the second extension's: its tests cover it, and the hints for its subsystem judge it, whatever the patch is named after. A boundary that really moves is a contract change and says so in its commit message.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "persistence-query-class",
                        "title": "Which Class Contains a Database Query",
                        "category": "PHP",
                        "scope": "extension",
                        "hints": [
                            {
                                "text": "The core reads the database from repositories, controllers, services and many other classes. No core rule says which class of an extension contains a query.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A repository for each table is a convention of your own extension, and a recommendation rather than a rule. It gives one place for the queries of a table, the restrictions set once, and a class a unit test replaces with a stub.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A repository for a table without an Extbase model extends no class and returns rows. Most of the core's own repositories are built that way. Inject the ConnectionPool through its constructor.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A query method is public. A private findBy method in a service is a query the next caller writes again, and a test cannot call it directly.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Where the extension already keeps its queries in services or controllers, follow its layout and tell the user the choice. A review reports a private query method, not the layout.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "extbase-domain-mapping",
                        "title": "Models, Repositories and the Table Behind Them",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "A model maps onto the table its class name implies. Configuration/Extbase/Persistence/Classes.php is where a table named differently is mapped, together with the per-property column names and the record type of a single-table inheritance.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Orderings are property names, not column names. Ordering by the order records have in the backend therefore needs a property for that field on the model, although it is not a domain concept.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    }
                ],
                "hintsOwed": "The hints below are typo3_hint_lookup's, matched for these paths and quoted whole. A finding that cites one of these rules is citing that lookup rather than this guide. A brief names the 4 strongest per group of paths, which is not everything the lookup returns for them — call it for the rest, by path, with a larger limit, or by id.",
                "omittedHints": [
                    {
                        "id": "events-extension-points",
                        "title": "Events and Extension Points",
                        "category": "PHP",
                        "lookup": "typo3_hint_lookup with id \"events-extension-points\"",
                        "owed": true
                    }
                ],
                "omittedHintsOwed": "Still due after this brief, and not quoted below: events-extension-points. Each is the one typo3_hint_lookup call by id its entry names as lookup, and an id left out of a batch is still due. A subject named here and not below is one this brief did not reach.",
                "rules": [],
                "checks": [
                    "CI=true ./Build/Scripts/runTests.sh -s unit",
                    "CI=true ./Build/Scripts/runTests.sh -s functional",
                    "CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp"
                ],
                "checksOwed": "",
                "conditionalChecks": [],
                "testSuites": [
                    {
                        "suite": "checkIntegrityPhp",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s checkIntegrityPhp",
                        "runs": "check",
                        "targeted": null,
                        "description": "Reads typo3/sysext/*/Classes, Tests/Unit and Tests/Functional for the conventions neither lintPhp nor cgl covers: the exception code on every throw, the annotations, the namespace against the path, the test method prefix and the final test class.",
                        "whenToUse": "Run it on any patch that writes PHP, test fixtures included — the core's own pre-merge pipeline runs it, so what it reports fails review before a person reads the patch. The one it reports most is the exception code: every throw needs a unique ten-digit integer, and undefined, duplicate and malformed ones each come back with the file and the line.",
                        "domains": [
                            "php"
                        ],
                        "base": true,
                        "verifies": true,
                        "versions": "TYPO3 v13 and newer"
                    },
                    {
                        "suite": "e2e-browser",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s e2e-browser",
                        "runs": "unknown",
                        "targeted": null,
                        "description": "The e2e suite in Playwright's own UI, served from the container.",
                        "whenToUse": "Use to watch a spec run and step through it. It prints the UI URL and the instance URL beside it, then waits on a keypress it reads from /dev/tty. Like e2e-prepare it needs a controlling terminal: a run that has none falls through to the cleanup that removes the containers, and still reports SUCCESS. A run killed before that cleanup leaves them up instead, which the invocation notes say how to read and end.",
                        "domains": [
                            "php",
                            "typescript",
                            "fluid",
                            "css"
                        ],
                        "base": false,
                        "verifies": false,
                        "versions": "TYPO3 v14 and newer"
                    },
                    {
                        "suite": "cglGit",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s cglGit",
                        "runs": "change",
                        "targeted": "CI=true ./Build/Scripts/runTests.sh -s cgl -n",
                        "description": "Checks and fixes coding guideline issues in the latest committed patch.",
                        "whenToUse": "Use for a focused pre-review check after creating a commit, from a normal checkout only. It is `Build/Scripts/cglFixMyCommit.sh` in the container, so running that script directly gains nothing and puts it on the host's PHP rather than on the one the branch pins. Its file list comes from git inside the container, and a git worktree keeps its gitdir outside the mounted directory: git fails, the list is empty, and the suite reports SUCCESS having read nothing. Use `cgl -n` where the checkout may be a worktree — it asks git nothing.",
                        "domains": [
                            "php"
                        ],
                        "base": false,
                        "verifies": true,
                        "versions": ""
                    },
                    {
                        "suite": "checkExtensionScannerRst",
                        "command": "CI=true ./Build/Scripts/runTests.sh -s checkExtensionScannerRst",
                        "runs": "check",
                        "targeted": null,
                        "description": "Verifies that all .rst files referenced by the extension scanner exist.",
                        "whenToUse": "Use when a deprecation or breaking change adds extension scanner matchers.",
                        "domains": [
                            "docs",
                            "php"
                        ],
                        "base": false,
                        "verifies": true,
                        "versions": ""
                    }
                ],
                "beforeYouRun": "Copy untracked work aside before starting a suite, and a new test file with its fixtures under a `Tests/` directory is exactly that. Most suites state `runs: unknown`, and it means nothing here reads what the core's own test code writes into the checkout the container mounts. One session lost four such files during a run and got them back only from a copy it had made on a hunch. Committing is the other way out and is not available to a session working the core's own rules, which is why the copy leads. The script itself removes files only in `-s clean`, `-s cleanBuild`, `-s cleanCache`, `-s cleanRenderedDocumentation` and `-s cleanTests`, so a file missing after any other suite did not go by `runTests.sh`.",
                "checklist": [
                    "A change is judged by what the editor and the visitor get once it is in place — that is what they must get. Where that outcome is wrong, the outcome is the defect, and the error it throws is the symptom.",
                    "Confirm the target TYPO3 core branch and issue context.",
                    "Inspect nearby code, tests, and established subsystem conventions.",
                    "Sweep the deprecations before writing: typo3_changelog_lookup with type \"deprecation\" and the query omitted, at TYPO3 v14. Only a change touching no TYPO3 API skips it, a CI file being the shape of one, and how small the diff is decides nothing. One call per tag: the ext: tag of each system extension this package calls into, and TCA, Fluid, Backend or Frontend for the kinds of file it ships. Every call also returns the tags that major has, so the second onwards is read off the first.",
                    "Keep the patch focused on the stated task.",
                    "Add or update the narrowest useful test coverage.",
                    "Run targeted tests first; broaden to CGL, functional, or npm checks when relevant.",
                    "Reproduce the bug first, ideally with a failing test that the fix turns green.",
                    "Settle which release branches the fix goes to with typo3_commit_message_guide, which names the lines a change of this type takes and says when the developer decides about an older one. Whether the defect is on them is your reading, and a checkout containing one branch cannot make it.",
                    "A bugfix needs a changelog entry only where it changes what an installation renders, is configured by, or has documented, and then it is an Important below typo3/sysext/core/Documentation/Changelog/. Write it into the <lts>.x directory of the oldest branch the Releases: trailer names, and into both .x directories where two maintained lines take the change. The whole rule is one typo3_rule_lookup call with documentId \"core/contribution/changelog\".",
                    "Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: find the event that is really dispatched before writing a listener for it. An event class that reads plausibly and is dispatched nowhere is a listener that never runs and throws nothing, which is the failure this task shape has instead of an error.",
                    "Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: how a listener is registered is bound to the TYPO3 line and is not stated here: typo3_hint_lookup with id=events-extension-points gives both mechanisms with the versions each applies to, and a package serving two majors gets both from it.",
                    "Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: say what happens when another listener has already run. Ordering is declared or it is not there, and a listener that quietly assumes it goes first is correct until somebody installs a second extension.",
                    "Only if the task listens to an event something else dispatches; dispatching a new event from your own code is the other half of the subject and is not this: a hook is not the fallback. Where a subsystem still has hook-based extension points that is a fact about that subsystem — ask its own hint with the intent, and take the narrower event where there is one.",
                    "Write the commit message with typo3_commit_message_guide and workflow=\"core\": summarize the changed behavior, the affected area and the commands you ran, and it returns a draft that has the keyword, the trailers and the wrapping."
                ],
                "checkoutDiscovery": [
                    {
                        "establish": "Whether the subject the task names exists in the checkout: the class, the table, the module or the data",
                        "how": "Search the checkout for it before you choose where the work goes. Where it is not there, ask the user rather than build what the request assumed. A word with two meanings in TYPO3 has two searches: \"repository\" is an Extbase repository and the git repository."
                    },
                    {
                        "establish": "Which files the task actually touches",
                        "how": "git status --short and git diff --name-only in the core checkout, then call typo3_hint_lookup with those paths for the conventions that apply to them."
                    },
                    {
                        "establish": "Which tests already cover them",
                        "how": "Core tests mirror the class path below typo3/sysext/<ext>/Tests/Unit/ and Tests/Functional/. Find the file there, then ask typo3_test_run_guide for the targeted runTests.sh invocation."
                    },
                    {
                        "establish": "The branch you are on and the branches the change is meant for",
                        "how": "git branch --show-current. In the normal case the patch targets main and the merging core team member handles the backport; push to a release branch only when the bug does not exist on main."
                    },
                    {
                        "establish": "Whether the paths, classes, labels, and identifiers named in an answer still exist on that branch",
                        "how": "Call typo3_component_lookup for curated backend components: it reads the active installation when the target matches. For uncatalogued code or another target branch, grep the checkout; typo3_snapshot_scope names the fallback revision."
                    },
                    {
                        "establish": "Whether an icon identifier is registered, and which one spells the shape you want",
                        "how": "Ask typo3_icon_lookup: it reads the registry of the installation this server was started in, the T3Icons set and every installed package included. Where there is no reachable installation, the same three places can be read by hand — typo3/sysext/core/Resources/Public/Icons/T3Icons/icons.json, the Configuration/Icons.php of each package, and typo3/sysext/core/Resources/Public/Icons/Flags/ for the flags-* family."
                    },
                    {
                        "establish": "Whether a label for this wording already exists",
                        "how": "Identify the XLF resource already used at the consuming code, then ask typo3_label_lookup with that resource. It applies the installation's resource overrides, but a match from another module or package is not reusable in this context. Where the console cannot be reached it reads the installed package's XLF file instead and says so; only where there is no installation at all is there nothing to ask."
                    }
                ],
                "nextTools": [
                    {
                        "tool": "typo3_skill_lookup",
                        "when": "with id \"typo3-core-patch-development\", before anything else below, unless this project has the skill installed — it gives the working order for this task, and this brief is one call inside it"
                    },
                    {
                        "tool": "typo3_hint_lookup",
                        "when": "with id=events-extension-points, for the registration each covered line has and what an event class must give its listeners"
                    },
                    {
                        "tool": "typo3_extension_describe",
                        "when": "for what the extension dispatching the event already registers"
                    },
                    {
                        "tool": "typo3_changelog_lookup",
                        "when": "for what 14 changed about this area — the first stop when you have not built on it recently, not only a lookup after the fact"
                    },
                    {
                        "tool": "typo3_test_run_guide",
                        "when": "for the targeted runTests.sh invocation — it lists every suite these domains contain, of which the testSuites above are the strongest few"
                    },
                    {
                        "tool": "typo3_commit_message_guide",
                        "when": "with workflow=\"core\", before committing — the default is a repository of your own and demands no Forge issue or release trailer"
                    },
                    {
                        "tool": "typo3_task_guide",
                        "when": "again, where the work enters a subject this task did not name — the first file under a test directory, the first run of a check the repository declares, the first branch or commit, the first edit to code or documentation the package ships"
                    },
                    {
                        "tool": "typo3_feedback_record",
                        "when": "when one of these answers was wrong or incomplete"
                    }
                ],
                "owed": [
                    "Suites that match this task, strongest first. Each is one to decide about rather than one the list above left out, and typo3_test_run_guide contains the rest for these paths."
                ]
            }
