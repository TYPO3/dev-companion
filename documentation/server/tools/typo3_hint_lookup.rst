:navigation-title: hint_lookup

``typo3_hint_lookup``
=====================

*Find hints for a path*

Return hints for TYPO3 core paths or task topics, grouped by section. A hint is
a convention at the code itself: what to write at a path, which idiom a
subsystem uses, what a finding costs. A procedure in steps is typo3_rule_lookup
instead. That is the commit message conventions, the changelog entry a change
needs, the Gerrit push and amend workflow, the setup of an extension manual. The
checklist a change needs, with the hints its paths match beside it, is
typo3_task_guide. Where the paths read as a project or third-party extension the
hints still come back, because the conventions transfer. The "Backend CSS" and
"Backend TypeScript and JavaScript" sections describe the TYPO3 backend
interface. The answer withholds them, with the reason, where the task names the
frontend. The subjects are assets, authentication, backend css, backend modules,
backend ui, caching, configuration, console commands, content elements,
database, datahandler, dataprocessors, di, distribution, documentation, events,
extbase, extension, fal, fluid, form, icons, labels, page rendering,
persistence, php, project, public api, records, routing, search, security, site
sets, sitepackage, tca, testing, typo3 tsconfig, typoscript condition providers,
typoscript conditions, upgrade. Answers from: knowledge.

.. facts::

    :Answers from: :ref:`knowledge <answer-sources-knowledge>`
    :readOnlyHint: ``true``
    :destructiveHint: ``false``
    :idempotentHint: ``true``
    :openWorldHint: ``false``

Takes
-----

.. code-block:: yaml

    # File paths related to the task, as they are in the repository they belong to.
    # The answer places each on its own, so a core path and an extension path in one
    # call match separately. It labels a statement where it obliges the other one.
    paths: [string]  # optional
    # Short task description or topic, in English. A symptom is a query this takes
    # as readily as a subject. The search reads a hint by its own statements. A
    # phrase in its index reaches it from the layer that explains the failure rather
    # than the one the failure showed in. Matching is lexical against English text,
    # so another language reaches only the loanwords.
    task: string  # optional
    # Ask for one hint by its id, for example language-files, instead of a match.
    # Every answer lists the ids it did not return. So you request a subject a query
    # missed by name rather than guess at it in other words.
    id: string  # optional
    # Ask for several hints by their ids in one call, where a brief or a skill names
    # more than one. The answer gives each of them whole, in the order given,
    # together with id where both are passed.
    ids: [string]  # optional
    # The TYPO3 version the answer has to be true for, for example "13.4" or "14".
    # The answer leaves out statements that are not true there, those the repository
    # needs for another major it declares included. Defaults to every major this
    # repository declares typo3/cms-core for, or to the installation this server
    # started in where there is no declaration. Where there is neither, nothing
    # filters and every statement names the versions it is true for. Or pass the
    # typo3/cms-core constraint of the package's composer.json as written, for
    # example "^13.4 || ^14.3", to be answered for every major it admits.
    targetVersion: string  # optional
    # Maximum number of hints.
    limit: integer  # optional
    # Ask for the index of the ids beside it on a call that names an id. The answer
    # withholds it there by default. A caller who names an id has already chosen,
    # and the list was two thirds of what such an answer contained. A call that
    # matches by paths or task returns it either way, and so does an id that matched
    # nothing.
    availableHints: boolean  # optional

Answers with
------------

.. code-block:: yaml

    task: string or null  # optional
    paths: [string]
    # Which kind of work each path is. Paths of different scope match separately, so
    # a hint that came back for one of them is about that path.
    scopes:
      - path: string
        # One of: core, uncertain, project, extension. Which kind of work this
        # answer is for. core: a patch to the TYPO3 core itself. project: the site
        # repository around an installation. extension: a package in it, a
        # sitepackage or a third-party one. uncertain: nothing in the call placed
        # the work, and the answer is the core's own.
        scope: string
    # The TYPO3 major this repository runs — stated by the caller, or read from
    # the installation. Null means no version filtered anything and every statement
    # names its own range. Where the repository serves several majors,
    # targetVersions is what the answer is true for.
    targetVersion: integer or null  # optional
    # Every TYPO3 major the answer is true for. One entry is the ordinary case.
    # Several mean this repository declares typo3/cms-core for more than one of
    # them, so the answer keeps a statement that is true on any. Where two
    # statements about the same subject differ, the difference is the constraint the
    # code lives under rather than drift. Empty when no version filtered anything.
    targetVersions: [integer]  # optional
    # A hint outside these domains comes back only where the task spells out a
    # phrase in its index and no hint inside them claims it. That is how a symptom
    # reaches the layer that explains it.
    domains: [string]
    # Categories that matched the domains and stay out because the task names the
    # frontend. "Backend CSS" and "Backend TypeScript and JavaScript" describe the
    # TYPO3 backend interface and are wrong advice for what a website renders. See
    # docs.typo3.org for a frontend theme.
    withheldCategories: [string]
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
    # How much of the task the closest hint above covers, between 0 and 1, where 1
    # is every word of it. A hint answers on its own from 0.5. Below that it is here
    # because it claims one of the paths you named or a phrase somebody anticipated.
    # That is not the same as an answer to the question. Six well-formed hints that
    # all got in that way read exactly like six that answer you, and this is what
    # tells them apart. Null on a call that named an id, which is not a guess at
    # anybody's words.
    bestCoverage: number or null
    # The hints that exist in the searched domains, minus the ones above, closest
    # first. What the limit cut stands before what matched too little to return.
    # That order is the matcher's, so it contains where a query matched, which is
    # every call except one that names an id. An id that matched nothing lists every
    # id there is, in corpus order. An id that matched leaves this empty unless the
    # call asked for it, and availableHintsWithheld says how many stay out.
    availableHints:
      - # Pass this as id to ask for the hint outright.
        id: string
        title: string
        # PHP, TypeScript, JavaScript, CSS, or General.
        category: string
    # How many ids beside it stay out of availableHints. Non-zero only on a call
    # that named an id and matched one without a request for the index; pass
    # availableHints true to receive them.
    availableHintsWithheld: integer
    # Knowledge documents that declare themselves the long form of a hint above. A
    # hint is the convention in short and the document is the same subject at
    # length. Where it gives a file, it is the file itself.
    documents:
      - uri: string
        # The returned hint this document is the long form of.
        hint: string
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

hints: path
~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "paths": [
            "typo3/sysext/core/Classes/DataHandling/DataHandler.php"
        ]
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Paths:
            - typo3/sysext/core/Classes/DataHandling/DataHandler.php
            Answered for TYPO3 v14: statements that are not true there are left out.
            Domains: php (a hint outside these domains is shown only where the task names its own vocabulary)

            Hints:
            The closest of these covers 0% of your question. Each got here by claiming a path you named or a phrase this corpus anticipated, rather than by being about what you asked. So these hints are the nearest subjects and not the answer. The next call is typo3_documentation_lookup with queries ["your question"] and targetVersion "14".

            ### PHP

            ## Where One System Extension Ends and the Next Begins
            Hints:
            - A system extension names the packages it uses in its own composer.json require. impexp requires typo3/cms-core and nothing else; fluid_styled_content requires core, fluid and frontend. A class from a package not named there works in every core checkout, because the root autoloader loads all of them. It fails in a project that installs the extension without that package. So a patch that reaches into another extension adds the requirement, or stays inside its own.
            - @internal on a class or a method marks what another extension may not use, whatever the visibility says. A change to it takes no deprecation, and an Important changelog entry rather than a Breaking one where installations used it. So a caller in another extension is a finding in that caller. Nothing checks either boundary: checkComposer compares each extension's constraints against the root composer.json, and no integrity check reads a cross-extension call.
            - A patch that begins in one extension and adds a class or a method in another has crossed. The addition is the second extension's: its tests cover it, and the hints for its subsystem judge it, whatever the patch is named after. A boundary that really moves is a contract change and says so in its commit message.

            ## DataHandler Is the Write Path for Records
            Hints:
            - Every record change the backend makes goes through DataHandler. It evaluates the TCA of each field, checks the editor's permissions, keeps workspaces and localizations consistent and updates the reference index. A direct INSERT writes the row and none of that, so the record exists and nothing else about it is true.
            - DataHandler acts as a backend user: pass one to start() or have one in $GLOBALS['BE_USER']. Permission checks, workspaces and the reference index all hang off it, which is what makes DataHandler the right way to seed and a direct INSERT the wrong one.
            - The rest of the subject is its own hint, because each is asked as its own question: datahandler-writing for the datamap, datahandler-relations for a relation field, datahandler-placement for which page may contain a record and where it lands on it, datahandler-seeding for building content that exists nowhere yet, datahandler-testing for covering any of it. Reading records back is persistence-reading and works nothing like this.

            ## Testing DataHandler Behaviour
            Hints:
            - DataHandler and persistence changes are high-impact and usually need functional tests.
            - Preserve workspace, localization, permissions, and hook or event behavior unless intentionally changed.
            - Test edge cases with deleted, hidden, localized, versioned, or workspace records when relevant.
            - Where EXT:workspaces is loaded, a non-admin user without live access and in no workspace works in workspace -99. DataHandler writes that id into t3ver_wsid, an unsigned integer column.
            - MariaDB rejects the value with SQLSTATE 22003, and SQLite stores it. So the test passes on SQLite and fails on MariaDB. A fixture for an editor in live sets workspace_perms to 1 on the user's group row.
            - With EXT:workspaces loaded, workspace_perms defaults to 0 on be_users and on be_groups. So a fixture user whose rows omit the column has no live access. [TYPO3 v13 and newer]
            - DataHandler scenarios extend AbstractDataHandlerActionTestCase instead of FunctionalTestCase; it contains the scenario setup those tests share. It lives in typo3/sysext/core/Tests/Functional/DataScenarios/, which is the core's own test tree — an extension writes an ordinary FunctionalTestCase and primes its records with CSV fixtures.

            What matched above is a guess at your words. The rest of these domains, closest first, requestable by id:
            - environment-placeholders — %env() in a YAML Configuration (PHP)
            - di-service-not-found — A Service the Container Cannot Find at Runtime (PHP)
            - user-defined-locale — A Site Language TYPO3 Does Not List (Labels)
            - frontend-access-restriction — Access Restricted Pages and extendToSubpages in the Frontend (PHP)
            - tca-core-palette — Adding a Field to a Core Palette (PHP)
            - record-xml-sitemap — An XML Sitemap of a Record Table (TypoScript)
            - site-error-handling — Answering a Not-Found With a Page of the Site (PHP)
            - extension-test-frontend-request — Asserting a Frontend Response in a Test (PHP)
            - authentication-permissions — Authentication and Permissions (PHP)
            - backend-modules — Backend Module and Route Registration (PHP)
            - backend-routing-internals — Backend Route Options, Sub-Route Identifiers, and Navigation Inheritance (PHP)
            - installation-boot — Booting the Installation a Project Repository Declares (PHP)
            - browser-tests — Browser Tests with Playwright (PHP)
            - project-build-and-scripts — Build/, the Scripts, and What Is Not Deployed (PHP)
            - extension-asset-build — Building Assets in a Project Extension (PHP)
            - caching — Caches (PHP)
            - public-api-surface — Changing a Public Method Signature (PHP)
            - browser-test-accessibility — Checking Accessibility and Contrast From the Same Spec (PHP)
            - configuration-reach — Configuration Belongs to Its Reach (PHP)
            - console-commands — Console Commands (PHP)
            - site-label-language — Core Labels on a Non-English Site (Labels)
            - fal-testing — Covering FAL Behaviour (PHP)
            - extension-schema-sql — Declaring Tables and Columns (PHP)
            - core-tca-derived-schema — DefaultTcaSchema and the Columns It Derives (PHP)
            - deprecated-apis — Deprecated APIs (PHP)
            - interface-design — Designing an Interface in the Core (PHP)
            - extension-documentation — Documenting a Project Extension (Documentation)
            - form-framework — EXT:form Configuration and Runtime (PHP)
            - events-extension-points — Events and Extension Points (PHP)
            - fal-basics — Files Are Addressed Through FAL, Not by Path (PHP)
            - security-sinks — Following a Value to Its Sink (PHP)
            - formdata-providers — FormEngine Data Providers (PHP)
            - frontend-dataprocessors — Frontend DataProcessors (PHP)
            - fal-reading — Getting a File Object, and Its Metadata (PHP)
            - extension-repository-layout — How a Distributed Extension Repository Is Laid Out (PHP)
            - extbase-persistence-internals — How a Query Becomes SQL, and How Extbase Writes a Row (PHP)
            - project-repository-layout — How a TYPO3 Project Repository Is Laid Out (PHP)
            - extension-repository-installation — Installing TYPO3 Beneath the Extension Repository (PHP)
            - documentation-links — Linking Into the Official Documentation From a Template or From PHP (Documentation)
            - content-model-vs-markup — Markup Stored in a Field Is Not a Content Model (PHP)
            - extbase-domain-mapping — Models, Repositories and the Table Behind Them (PHP)
            - extbase-pagination — Paginating a List (PHP)
            - public-assets — Public Assets and the Publish Step (PHP)
            - fal-writing — Putting a File Into a Storage (PHP)
            - persistence-reading — Reading Records, and What Is Hidden From the Query (PHP)
            - frontend-records — Records in the Frontend Without Extbase (TypoScript)
            - content-elements — Registering a Content Element (PHP)
            - typoscript-condition-providers — Registering a TypoScript Condition Provider (TypoScript)
            - icon-usage — Rendering and Registering Icons (PHP)
            - content-element-selector-restriction — Restricting Which Content Elements an Editor May Create (TypoScript)
            - record-routing — Routing a Record Detail View (PHP)
            - routing-request-handling — Routing, Middleware, and Request Handling (PHP)
            - core-static-analysis — Satisfying PHPStan in a Core Patch (PHP)
            - datahandler-seeding — Seeding Records with a Script (PHP)
            - extension-static-analysis — Setting Up PHPStan for an Extension (PHP)
            - extension-coding-standards — Setting Up the Coding Standards Fixer for an Extension (PHP)
            - project-extension-tests — Setting a Test Suite Up in an Extension (PHP)
            - sitepackage-initial-content — Shipping Initial Content with an Extension (PHP)
            - site-sets — Site Sets (TypoScript)
            - fal-storages-drivers — Storages and the Drivers Behind Them (PHP)
            - tca-schema-api — TCA Schema API (PHP)
            - tca-formengine — TCA, FormEngine, and Backend Forms (PHP)
            - extension-reuse — Taking a Published Extension or Building Your Own (PHP)
            - php-value-checks — Testing a Value Rather Than Its Falsiness (PHP)
            - content-element-preview — The Backend Preview of a Content Element (Fluid)
            - core-database-platforms — The Core's Own Database Platforms (PHP)
            - core-exception-codes — The Exception Code Every Core Throw Has (PHP)
            - extension-declarative-files — The Files an Extension Is Configured By (PHP)
            - install-tool-password — The Install Tool Password Is a Value of Its Own (PHP)
            - extension-repository-tests — The Instance an Extension Suite Builds Itself (PHP)
            - browser-tests-outside-core — The Site a Project Suite Runs Against (PHP)
            - autogenerated-site-configuration — The Site the Core Writes for a New Root Page (PHP)
            - record-page-title — The Title of a Record Detail Page (PHP)
            - extbase-plugin-registration — The Two Calls That Register a Plugin (PHP)
            - fresh-instance-seeding — The Ways a Package Fills a Fresh Instance (PHP)
            - tca-showitem — The showitem Grammar of a Record Type (PHP)
            - unit-test-doubles — Unit Tests, Test Doubles and Data Providers in PHPUnit (PHP)
            - upgrade-wizards — Upgrade Wizards (PHP)
            - installation-upgrade — Upgrading an Installation (PHP)
            - verifying-a-change-against-the-installation — Verifying a Change Against the Installation Rather Than Against Its Own Output (PHP)
            - extbase-arguments — What Arrives From a Request, and What Silently Does Not (PHP)
            - form-data-retention — What Deletes What a Form Stored (PHP)
            - extbase — What Extbase Is For, and When It Is Not Needed (PHP)
            - fal-processed-file-cache — What Keys a Processed Image, and What Clears It (PHP)
            - extension-manifest — What Makes a Directory an Extension (PHP)
            - upgrade-own-code — What No Wizard Touches (PHP)
            - extension-ter-release — What Publishing to the TER Requires of an Extension (PHP)
            - environment-runtime-readers — What Reads the Environment While It Runs (PHP)
            - extension-boot-files — What Still Runs at Boot, and What No Longer Does (PHP)
            - extension-repository-dependencies — What Such a Repository Commits, and What It Vendors (PHP)
            - initial-content-references — What Survives the Import, and What Points at a Stranger (PHP)
            - environment-variables — What TYPO3 Reads From the Environment (PHP)
            - content-element-shape — What a Content Element Stores (PHP)
            - datahandler-relations — What a Datamap Does to a Relation Field (PHP)
            - tca-datetime-storage — What a Datetime Column Stores, and When It Is Null (PHP)
            - installation-exception-output — What a Failing Installation Writes Down and What It Only Displays (PHP)
            - frontend-render-pipeline-state — What a Frontend Request Fills and Clears in PageRenderer (PHP)
            - page-not-found-within-a-site — What a Not-Found Means When the Site Was Matched (PHP)
            - record-system-properties — What a Record Object Contains, and What Moved Into _system (PHP)
            - content-element-record-row — What a Row Handed to lib.contentElement Must Contain (PHP)
            - service-state — What a Service Keeps in Its Properties (PHP)
            - typoscript-conditions — What a TypoScript Condition Is Handed (TypoScript)
            - tca-inline-children — What an Inline Child Table Needs (PHP)
            - site-search — What indexed_search Indexes Without a Crawler (PHP)
            - project-configuration-files — What the Installation Is Configured By (PHP)
            - tca-sub-schema — What the Schema of One Record Type Contains (PHP)
            - installation-setup — What typo3 setup Takes and What It Refuses (PHP)
            - development-installation-page-object — Where a Development Installation Gets Its Page Object (TypoScript)
            - impexp-import-placement — Where an impexp Import Puts the Records It Writes (PHP)
            - breaking-without-a-moved-member — Whether a Change Is Breaking When No Member Moved (PHP)
            - page-cache-flushing — Which Caches a Change Invalidates, and What Clears the Rest (Fluid)
            - persistence-query-class — Which Class Contains a Database Query (PHP)
            - reverse-proxy — Which Client Address TYPO3 Reads Behind a Proxy (PHP)
            - extension-test-extensions — Which Extensions a Functional Test Loads (PHP)
            - backport-syntax-floor — Which PHP a Backported Patch Has to Parse Under (PHP)
            - php-versions — Which PHP a TYPO3 Version Requires and Is Tested On (PHP)
            - datahandler-placement — Which Page May Contain a New Record, and Where It Lands on It (PHP)
            - fal-processing — Which Processor Claims a File, and What Runs Below It (PHP)
            - backend-client-server-boundary — Which Side of a Backend Module Resolves a Resource (PHP)
            - site-base-collision — Which Site Answers When Two Bases Collide (PHP)
            - new-project-line — Which TYPO3 Line a New Project Starts On, and How It Is Installed (PHP)
            - initial-content-import-once — Why a Changed Data File Does Not Arrive (PHP)
            - dependency-injection — Wiring a Service (PHP)
            - core-tests — Writing Core Tests (PHP)
            - datahandler-writing — Writing Records with a Datamap (PHP)
            - extension-test-site — Writing a Site Configuration in a Test (PHP)
            - impexp-artifact — Writing the Export a Distribution Ships (PHP)
            - content-rendering-templates — contentRenderingTemplates and Where Plugin TypoScript Lands (PHP)

    .. tab:: Data

        .. code-block:: json

            {
                "task": null,
                "paths": [
                    "typo3/sysext/core/Classes/DataHandling/DataHandler.php"
                ],
                "scopes": [
                    {
                        "path": "typo3/sysext/core/Classes/DataHandling/DataHandler.php",
                        "scope": "core"
                    }
                ],
                "targetVersion": 14,
                "targetVersions": [
                    14
                ],
                "domains": [
                    "php"
                ],
                "withheldCategories": [],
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
                        "id": "datahandler-basics",
                        "title": "DataHandler Is the Write Path for Records",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "Every record change the backend makes goes through DataHandler. It evaluates the TCA of each field, checks the editor's permissions, keeps workspaces and localizations consistent and updates the reference index. A direct INSERT writes the row and none of that, so the record exists and nothing else about it is true.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "DataHandler acts as a backend user: pass one to start() or have one in $GLOBALS['BE_USER']. Permission checks, workspaces and the reference index all hang off it, which is what makes DataHandler the right way to seed and a direct INSERT the wrong one.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The rest of the subject is its own hint, because each is asked as its own question: datahandler-writing for the datamap, datahandler-relations for a relation field, datahandler-placement for which page may contain a record and where it lands on it, datahandler-seeding for building content that exists nowhere yet, datahandler-testing for covering any of it. Reading records back is persistence-reading and works nothing like this.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "datahandler-testing",
                        "title": "Testing DataHandler Behaviour",
                        "category": "PHP",
                        "scope": null,
                        "hints": [
                            {
                                "text": "DataHandler and persistence changes are high-impact and usually need functional tests.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Preserve workspace, localization, permissions, and hook or event behavior unless intentionally changed.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Test edge cases with deleted, hidden, localized, versioned, or workspace records when relevant.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Where EXT:workspaces is loaded, a non-admin user without live access and in no workspace works in workspace -99. DataHandler writes that id into t3ver_wsid, an unsigned integer column.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "MariaDB rejects the value with SQLSTATE 22003, and SQLite stores it. So the test passes on SQLite and fails on MariaDB. A fixture for an editor in live sets workspace_perms to 1 on the user's group row.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "With EXT:workspaces loaded, workspace_perms defaults to 0 on be_users and on be_groups. So a fixture user whose rows omit the column has no live access.",
                                "since": 13,
                                "until": null,
                                "versions": "TYPO3 v13 and newer",
                                "scope": null
                            },
                            {
                                "text": "DataHandler scenarios extend AbstractDataHandlerActionTestCase instead of FunctionalTestCase; it contains the scenario setup those tests share. It lives in typo3/sysext/core/Tests/Functional/DataScenarios/, which is the core's own test tree — an extension writes an ordinary FunctionalTestCase and primes its records with CSV fixtures.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": "core"
                            }
                        ]
                    }
                ],
                "bestCoverage": 0,
                "availableHints": [
                    {
                        "id": "environment-placeholders",
                        "title": "%env() in a YAML Configuration",
                        "category": "PHP"
                    },
                    {
                        "id": "di-service-not-found",
                        "title": "A Service the Container Cannot Find at Runtime",
                        "category": "PHP"
                    },
                    {
                        "id": "user-defined-locale",
                        "title": "A Site Language TYPO3 Does Not List",
                        "category": "Labels"
                    },
                    {
                        "id": "frontend-access-restriction",
                        "title": "Access Restricted Pages and extendToSubpages in the Frontend",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-core-palette",
                        "title": "Adding a Field to a Core Palette",
                        "category": "PHP"
                    },
                    {
                        "id": "record-xml-sitemap",
                        "title": "An XML Sitemap of a Record Table",
                        "category": "TypoScript"
                    },
                    {
                        "id": "site-error-handling",
                        "title": "Answering a Not-Found With a Page of the Site",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-test-frontend-request",
                        "title": "Asserting a Frontend Response in a Test",
                        "category": "PHP"
                    },
                    {
                        "id": "authentication-permissions",
                        "title": "Authentication and Permissions",
                        "category": "PHP"
                    },
                    {
                        "id": "backend-modules",
                        "title": "Backend Module and Route Registration",
                        "category": "PHP"
                    },
                    {
                        "id": "backend-routing-internals",
                        "title": "Backend Route Options, Sub-Route Identifiers, and Navigation Inheritance",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-boot",
                        "title": "Booting the Installation a Project Repository Declares",
                        "category": "PHP"
                    },
                    {
                        "id": "browser-tests",
                        "title": "Browser Tests with Playwright",
                        "category": "PHP"
                    },
                    {
                        "id": "project-build-and-scripts",
                        "title": "Build/, the Scripts, and What Is Not Deployed",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-asset-build",
                        "title": "Building Assets in a Project Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "caching",
                        "title": "Caches",
                        "category": "PHP"
                    },
                    {
                        "id": "public-api-surface",
                        "title": "Changing a Public Method Signature",
                        "category": "PHP"
                    },
                    {
                        "id": "browser-test-accessibility",
                        "title": "Checking Accessibility and Contrast From the Same Spec",
                        "category": "PHP"
                    },
                    {
                        "id": "configuration-reach",
                        "title": "Configuration Belongs to Its Reach",
                        "category": "PHP"
                    },
                    {
                        "id": "console-commands",
                        "title": "Console Commands",
                        "category": "PHP"
                    },
                    {
                        "id": "site-label-language",
                        "title": "Core Labels on a Non-English Site",
                        "category": "Labels"
                    },
                    {
                        "id": "fal-testing",
                        "title": "Covering FAL Behaviour",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-schema-sql",
                        "title": "Declaring Tables and Columns",
                        "category": "PHP"
                    },
                    {
                        "id": "core-tca-derived-schema",
                        "title": "DefaultTcaSchema and the Columns It Derives",
                        "category": "PHP"
                    },
                    {
                        "id": "deprecated-apis",
                        "title": "Deprecated APIs",
                        "category": "PHP"
                    },
                    {
                        "id": "interface-design",
                        "title": "Designing an Interface in the Core",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-documentation",
                        "title": "Documenting a Project Extension",
                        "category": "Documentation"
                    },
                    {
                        "id": "form-framework",
                        "title": "EXT:form Configuration and Runtime",
                        "category": "PHP"
                    },
                    {
                        "id": "events-extension-points",
                        "title": "Events and Extension Points",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-basics",
                        "title": "Files Are Addressed Through FAL, Not by Path",
                        "category": "PHP"
                    },
                    {
                        "id": "security-sinks",
                        "title": "Following a Value to Its Sink",
                        "category": "PHP"
                    },
                    {
                        "id": "formdata-providers",
                        "title": "FormEngine Data Providers",
                        "category": "PHP"
                    },
                    {
                        "id": "frontend-dataprocessors",
                        "title": "Frontend DataProcessors",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-reading",
                        "title": "Getting a File Object, and Its Metadata",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-layout",
                        "title": "How a Distributed Extension Repository Is Laid Out",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-persistence-internals",
                        "title": "How a Query Becomes SQL, and How Extbase Writes a Row",
                        "category": "PHP"
                    },
                    {
                        "id": "project-repository-layout",
                        "title": "How a TYPO3 Project Repository Is Laid Out",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-installation",
                        "title": "Installing TYPO3 Beneath the Extension Repository",
                        "category": "PHP"
                    },
                    {
                        "id": "documentation-links",
                        "title": "Linking Into the Official Documentation From a Template or From PHP",
                        "category": "Documentation"
                    },
                    {
                        "id": "content-model-vs-markup",
                        "title": "Markup Stored in a Field Is Not a Content Model",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-domain-mapping",
                        "title": "Models, Repositories and the Table Behind Them",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-pagination",
                        "title": "Paginating a List",
                        "category": "PHP"
                    },
                    {
                        "id": "public-assets",
                        "title": "Public Assets and the Publish Step",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-writing",
                        "title": "Putting a File Into a Storage",
                        "category": "PHP"
                    },
                    {
                        "id": "persistence-reading",
                        "title": "Reading Records, and What Is Hidden From the Query",
                        "category": "PHP"
                    },
                    {
                        "id": "frontend-records",
                        "title": "Records in the Frontend Without Extbase",
                        "category": "TypoScript"
                    },
                    {
                        "id": "content-elements",
                        "title": "Registering a Content Element",
                        "category": "PHP"
                    },
                    {
                        "id": "typoscript-condition-providers",
                        "title": "Registering a TypoScript Condition Provider",
                        "category": "TypoScript"
                    },
                    {
                        "id": "icon-usage",
                        "title": "Rendering and Registering Icons",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-selector-restriction",
                        "title": "Restricting Which Content Elements an Editor May Create",
                        "category": "TypoScript"
                    },
                    {
                        "id": "record-routing",
                        "title": "Routing a Record Detail View",
                        "category": "PHP"
                    },
                    {
                        "id": "routing-request-handling",
                        "title": "Routing, Middleware, and Request Handling",
                        "category": "PHP"
                    },
                    {
                        "id": "core-static-analysis",
                        "title": "Satisfying PHPStan in a Core Patch",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-seeding",
                        "title": "Seeding Records with a Script",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-static-analysis",
                        "title": "Setting Up PHPStan for an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-coding-standards",
                        "title": "Setting Up the Coding Standards Fixer for an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "project-extension-tests",
                        "title": "Setting a Test Suite Up in an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "sitepackage-initial-content",
                        "title": "Shipping Initial Content with an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "site-sets",
                        "title": "Site Sets",
                        "category": "TypoScript"
                    },
                    {
                        "id": "fal-storages-drivers",
                        "title": "Storages and the Drivers Behind Them",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-schema-api",
                        "title": "TCA Schema API",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-formengine",
                        "title": "TCA, FormEngine, and Backend Forms",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-reuse",
                        "title": "Taking a Published Extension or Building Your Own",
                        "category": "PHP"
                    },
                    {
                        "id": "php-value-checks",
                        "title": "Testing a Value Rather Than Its Falsiness",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-preview",
                        "title": "The Backend Preview of a Content Element",
                        "category": "Fluid"
                    },
                    {
                        "id": "core-database-platforms",
                        "title": "The Core's Own Database Platforms",
                        "category": "PHP"
                    },
                    {
                        "id": "core-exception-codes",
                        "title": "The Exception Code Every Core Throw Has",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-declarative-files",
                        "title": "The Files an Extension Is Configured By",
                        "category": "PHP"
                    },
                    {
                        "id": "install-tool-password",
                        "title": "The Install Tool Password Is a Value of Its Own",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-tests",
                        "title": "The Instance an Extension Suite Builds Itself",
                        "category": "PHP"
                    },
                    {
                        "id": "browser-tests-outside-core",
                        "title": "The Site a Project Suite Runs Against",
                        "category": "PHP"
                    },
                    {
                        "id": "autogenerated-site-configuration",
                        "title": "The Site the Core Writes for a New Root Page",
                        "category": "PHP"
                    },
                    {
                        "id": "record-page-title",
                        "title": "The Title of a Record Detail Page",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-plugin-registration",
                        "title": "The Two Calls That Register a Plugin",
                        "category": "PHP"
                    },
                    {
                        "id": "fresh-instance-seeding",
                        "title": "The Ways a Package Fills a Fresh Instance",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-showitem",
                        "title": "The showitem Grammar of a Record Type",
                        "category": "PHP"
                    },
                    {
                        "id": "unit-test-doubles",
                        "title": "Unit Tests, Test Doubles and Data Providers in PHPUnit",
                        "category": "PHP"
                    },
                    {
                        "id": "upgrade-wizards",
                        "title": "Upgrade Wizards",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-upgrade",
                        "title": "Upgrading an Installation",
                        "category": "PHP"
                    },
                    {
                        "id": "verifying-a-change-against-the-installation",
                        "title": "Verifying a Change Against the Installation Rather Than Against Its Own Output",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-arguments",
                        "title": "What Arrives From a Request, and What Silently Does Not",
                        "category": "PHP"
                    },
                    {
                        "id": "form-data-retention",
                        "title": "What Deletes What a Form Stored",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase",
                        "title": "What Extbase Is For, and When It Is Not Needed",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-processed-file-cache",
                        "title": "What Keys a Processed Image, and What Clears It",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-manifest",
                        "title": "What Makes a Directory an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "upgrade-own-code",
                        "title": "What No Wizard Touches",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-ter-release",
                        "title": "What Publishing to the TER Requires of an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "environment-runtime-readers",
                        "title": "What Reads the Environment While It Runs",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-boot-files",
                        "title": "What Still Runs at Boot, and What No Longer Does",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-dependencies",
                        "title": "What Such a Repository Commits, and What It Vendors",
                        "category": "PHP"
                    },
                    {
                        "id": "initial-content-references",
                        "title": "What Survives the Import, and What Points at a Stranger",
                        "category": "PHP"
                    },
                    {
                        "id": "environment-variables",
                        "title": "What TYPO3 Reads From the Environment",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-shape",
                        "title": "What a Content Element Stores",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-relations",
                        "title": "What a Datamap Does to a Relation Field",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-datetime-storage",
                        "title": "What a Datetime Column Stores, and When It Is Null",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-exception-output",
                        "title": "What a Failing Installation Writes Down and What It Only Displays",
                        "category": "PHP"
                    },
                    {
                        "id": "frontend-render-pipeline-state",
                        "title": "What a Frontend Request Fills and Clears in PageRenderer",
                        "category": "PHP"
                    },
                    {
                        "id": "page-not-found-within-a-site",
                        "title": "What a Not-Found Means When the Site Was Matched",
                        "category": "PHP"
                    },
                    {
                        "id": "record-system-properties",
                        "title": "What a Record Object Contains, and What Moved Into _system",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-record-row",
                        "title": "What a Row Handed to lib.contentElement Must Contain",
                        "category": "PHP"
                    },
                    {
                        "id": "service-state",
                        "title": "What a Service Keeps in Its Properties",
                        "category": "PHP"
                    },
                    {
                        "id": "typoscript-conditions",
                        "title": "What a TypoScript Condition Is Handed",
                        "category": "TypoScript"
                    },
                    {
                        "id": "tca-inline-children",
                        "title": "What an Inline Child Table Needs",
                        "category": "PHP"
                    },
                    {
                        "id": "site-search",
                        "title": "What indexed_search Indexes Without a Crawler",
                        "category": "PHP"
                    },
                    {
                        "id": "project-configuration-files",
                        "title": "What the Installation Is Configured By",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-sub-schema",
                        "title": "What the Schema of One Record Type Contains",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-setup",
                        "title": "What typo3 setup Takes and What It Refuses",
                        "category": "PHP"
                    },
                    {
                        "id": "development-installation-page-object",
                        "title": "Where a Development Installation Gets Its Page Object",
                        "category": "TypoScript"
                    },
                    {
                        "id": "impexp-import-placement",
                        "title": "Where an impexp Import Puts the Records It Writes",
                        "category": "PHP"
                    },
                    {
                        "id": "breaking-without-a-moved-member",
                        "title": "Whether a Change Is Breaking When No Member Moved",
                        "category": "PHP"
                    },
                    {
                        "id": "page-cache-flushing",
                        "title": "Which Caches a Change Invalidates, and What Clears the Rest",
                        "category": "Fluid"
                    },
                    {
                        "id": "persistence-query-class",
                        "title": "Which Class Contains a Database Query",
                        "category": "PHP"
                    },
                    {
                        "id": "reverse-proxy",
                        "title": "Which Client Address TYPO3 Reads Behind a Proxy",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-test-extensions",
                        "title": "Which Extensions a Functional Test Loads",
                        "category": "PHP"
                    },
                    {
                        "id": "backport-syntax-floor",
                        "title": "Which PHP a Backported Patch Has to Parse Under",
                        "category": "PHP"
                    },
                    {
                        "id": "php-versions",
                        "title": "Which PHP a TYPO3 Version Requires and Is Tested On",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-placement",
                        "title": "Which Page May Contain a New Record, and Where It Lands on It",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-processing",
                        "title": "Which Processor Claims a File, and What Runs Below It",
                        "category": "PHP"
                    },
                    {
                        "id": "backend-client-server-boundary",
                        "title": "Which Side of a Backend Module Resolves a Resource",
                        "category": "PHP"
                    },
                    {
                        "id": "site-base-collision",
                        "title": "Which Site Answers When Two Bases Collide",
                        "category": "PHP"
                    },
                    {
                        "id": "new-project-line",
                        "title": "Which TYPO3 Line a New Project Starts On, and How It Is Installed",
                        "category": "PHP"
                    },
                    {
                        "id": "initial-content-import-once",
                        "title": "Why a Changed Data File Does Not Arrive",
                        "category": "PHP"
                    },
                    {
                        "id": "dependency-injection",
                        "title": "Wiring a Service",
                        "category": "PHP"
                    },
                    {
                        "id": "core-tests",
                        "title": "Writing Core Tests",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-writing",
                        "title": "Writing Records with a Datamap",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-test-site",
                        "title": "Writing a Site Configuration in a Test",
                        "category": "PHP"
                    },
                    {
                        "id": "impexp-artifact",
                        "title": "Writing the Export a Distribution Ships",
                        "category": "PHP"
                    },
                    {
                        "id": "content-rendering-templates",
                        "title": "contentRenderingTemplates and Where Plugin TypoScript Lands",
                        "category": "PHP"
                    }
                ],
                "availableHintsWithheld": 0,
                "documents": [],
                "owed": [
                    "The next call is typo3_documentation_lookup with queries [\"your question\"] and targetVersion \"14\"."
                ]
            }

hints: topic
~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "task": "sass build"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Task: sass build
            Answered for TYPO3 v14: statements that are not true there are left out.
            Domains: css (a hint outside these domains is shown only where the task names its own vocabulary)

            Hints:
            ### PHP

            ## Building Assets in a Project Extension
            Binding for work outside the TYPO3 core — a project repository or a distributed extension. In the core it is context for what such a repository has to do, and no condition of a patch.
            Hints:
            - An extension is responsible for its asset source, build tool and generated output; installing it into TYPO3 does not attach its Sass or TypeScript to the core's Build/Sources pipelines. Put only browser-consumable output below Resources/Public/ and keep the source where the extension's own package scripts name it.
            - Decide whether generated assets are committed. If they are, source and output change together; if they are not, the project deployment has to run the build. The extension's package.json and CI are the executable record of that decision.
            - The public-assets hint covers how Resources/Public files are published and referenced. The extension-declarative-files hint covers Configuration/JavaScriptModules.php for backend JavaScript import maps; neither implies a particular bundler.
            - For a patch to the TYPO3 backend itself, css-source-build-boundaries and backend-typescript describe the core's source trees and generated pairs; those paths and commands do not transfer to an extension.

            ### Backend CSS

            ## CSS Source and Build Boundaries
            Hints:
            - Treat Build/Sources/Sass/ as the source of truth when a Sass source exists.
            - This is the core's asset pipeline. A project extension has a separate build; see extension-asset-build.
            - Do not hand-edit generated public CSS as the only change.
            - Not every asset comes out of the Sass build. The CKEditor CSS is built through Build/rollup/ckeditor.js, so a change there is not picked up by a CSS build and looks like nothing happened.
            - Verify generated assets are in sync when public assets are committed.
            - Use lintScss for TYPO3's stylelint setup and npm -- run build-css for a focused CSS build while iterating.

            ## CSS Component Structure
            Hints:
            - The backend stylesheet is a set of bundles. Each top-level entry file under Build/Sources/Sass/ without a leading underscore — backend.scss, dashboard.scss, adminpanel.scss, form.scss, workspace.scss and a few more — compiles to one generated public CSS file. Everything else is a partial named _name.scss and reaches a bundle only through an @import.
            - A partial is compiled only once something imports it. There is no glob and no index file. That is the step a new partial is forgotten at — the file exists, the Sass build passes, and none of it is in the output. Wire a foundational, reusable component into _minimal.scss and an app-specific one into backend.scss or whichever bundle contains the feature.
            - The backend bundle has two layers. _minimal.scss is the base — the Bootstrap foundation plus TYPO3's own foundational partials, component/buttons, badges, panel, table, nav, modal and the scaffold/* layout. backend.scss is the application layer: it imports _minimal, then the backend-specific partials, the element/* custom-element styles and the typo3/* glue.
            - The folders under Build/Sources/Sass/ each own a concern: component/ contains one partial per component, component/forms/ the form controls, component/scaffold/ the topbar, toolbar, module menu and sidebar, element/ the custom elements named after their host element, dashboard/ and module/ the area styles, variables/ and mixins/ the tokens and helpers. libs/ and typo3/ are third-party and legacy glue — no new component styles go there.
            - Prefer focused component partials in the existing Sass structure.
            - Name a partial after the class root it styles, _badges.scss for .badge. One partial styles one component; a component spread across partials is one nobody can find.
            - Keep selectors close to the UI component they style.
            - Use forms, scaffold, dashboard, and element folders for the concerns they are named after instead of creating broad global styles.
            - Document a component's canonical markup in a // Markup: block at the top of its partial, and let the styleguide demo mirror that markup.
            - The Sass layer uses @import, not the Dart Sass @use/@forward module system. Follow the existing import style and ordering rather than introducing the newer one in one file.

            ## Styleguide Demos for CSS Components
            Hints:
            - All CSS components must be represented with demos in the styleguide extension.
            - New CSS components need a matching styleguide demo.
            - Changed CSS components should update an existing styleguide demo or add one when no demo exists.
            - Backend component demos usually live below typo3/sysext/styleguide/Resources/Private/Templates/Backend/Components/.
            - A demo covers what a reviewer would otherwise have to build themselves: the variants, the states, the sizes, with and without an icon, empty and disabled and mid-interaction, in both color schemes, and in RTL where the layout is direction-sensitive. A demo of the default state only shows the case nobody was worried about.
            Worked example: typo3/sysext/styleguide — typo3_reference_list for what it demonstrates and where an installation has it.

            ## Web Components and Element Styles
            Hints:
            - Styles for TYPO3 custom elements should start at the custom element host selector.
            - Keep custom element Sass below Build/Sources/Sass/element/ when the style belongs to a web component.
            - Use CSS custom properties, ::part(...), slots, and explicit host attributes as stable styling boundaries.
            - Do not style arbitrary internal DOM depth when a host selector, part, slot, or custom property can express the contract.

            ## CSS Class Naming
            Hints:
            - Use existing component naming conventions from nearby Sass files.
            - TYPO3 backend component classes usually use a short component root plus hyphenated elements or variants, for example .panel-heading, .toolbar-item, or .module-docheader.
            - Variants should customize the base component through custom properties whenever possible.
            - Do not introduce a new naming system such as BEM-style block__element--modifier unless the surrounding component already uses it.
            - Variants and sizes append a suffix to the root — .btn-sm, .card-size-large, .table-fit — and should mainly set the custom properties the base component consumes rather than duplicating a full rule set per variant.
            - State classes are explicit and consistent: .active, .disabled, .selected, and the .is-* and .has-* forms.
            - Avoid a generic name that can collide globally. There is one stylesheet and no scoping, so a .header or a .content in a component partial is a name taken from everybody.
            - Use t3js-* classes only as JavaScript hooks and keep them separate from visual styling selectors.

            Read at length, as a resource:
            - typo3://guides/any/assets/how-an-asset-reaches-a-page (extension-asset-build — How a Package's Asset Reaches a Page)
            - typo3://guides/any/backend/using-the-styleguide (css-styleguide-demos — Using the Backend Styleguide)

            What matched above is a guess at your words. The rest of these domains, closest first, requestable by id:
            - browser-test-accessibility — Checking Accessibility and Contrast From the Same Spec (PHP)
            - css-color-surface-tokens — Color and Surface Tokens (Backend CSS)
            - css-browser-target — CSS Browser Target (Backend CSS)
            - public-assets — Public Assets and the Publish Step (PHP)
            - css-bootstrap-transition — Bootstrap Transition in Backend CSS (Backend CSS)
            - css-accessibility-states — CSS Accessibility, Contrast, and States (Backend CSS)
            - css-tokens-specificity — CSS Tokens and Specificity (Backend CSS)
            - css-container-queries — Container Queries and Responsive Components (Backend CSS)
            - sitepackage-focus-contrast — Contrast and Visible Keyboard Focus on a Site Design (Fluid)
            - css-icon-text-layout-stability — Icons, Text, and Layout Stability (Backend CSS)
            - css-light-dark-mode — Light and Dark Mode CSS (Backend CSS)
            - css-minimal-reusable-components — Minimal CSS and Reusable Components (Backend CSS)
            - css-motion-transitions — Motion and Transitions (Backend CSS)
            - css-rtl-logical-properties — RTL and Logical CSS Properties (Backend CSS)
            - css-shadow-layering — Shadow Tokens and Layering (Backend CSS)
            - css-state-attributes — State Attributes and Semantic Selectors (Backend CSS)
            - css-z-index-layering — Z-Index and Overlay Layering (Backend CSS)

    .. tab:: Data

        .. code-block:: json

            {
                "task": "sass build",
                "paths": [],
                "scopes": [],
                "targetVersion": 14,
                "targetVersions": [
                    14
                ],
                "domains": [
                    "css"
                ],
                "withheldCategories": [],
                "hints": [
                    {
                        "id": "extension-asset-build",
                        "title": "Building Assets in a Project Extension",
                        "category": "PHP",
                        "scope": "extension",
                        "hints": [
                            {
                                "text": "An extension is responsible for its asset source, build tool and generated output; installing it into TYPO3 does not attach its Sass or TypeScript to the core's Build/Sources pipelines. Put only browser-consumable output below Resources/Public/ and keep the source where the extension's own package scripts name it.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Decide whether generated assets are committed. If they are, source and output change together; if they are not, the project deployment has to run the build. The extension's package.json and CI are the executable record of that decision.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The public-assets hint covers how Resources/Public files are published and referenced. The extension-declarative-files hint covers Configuration/JavaScriptModules.php for backend JavaScript import maps; neither implies a particular bundler.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "For a patch to the TYPO3 backend itself, css-source-build-boundaries and backend-typescript describe the core's source trees and generated pairs; those paths and commands do not transfer to an extension.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "css-source-build-boundaries",
                        "title": "CSS Source and Build Boundaries",
                        "category": "Backend CSS",
                        "scope": "core",
                        "hints": [
                            {
                                "text": "Treat Build/Sources/Sass/ as the source of truth when a Sass source exists.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "This is the core's asset pipeline. A project extension has a separate build; see extension-asset-build.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Do not hand-edit generated public CSS as the only change.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Not every asset comes out of the Sass build. The CKEditor CSS is built through Build/rollup/ckeditor.js, so a change there is not picked up by a CSS build and looks like nothing happened.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Verify generated assets are in sync when public assets are committed.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Use lintScss for TYPO3's stylelint setup and npm -- run build-css for a focused CSS build while iterating.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "css-components",
                        "title": "CSS Component Structure",
                        "category": "Backend CSS",
                        "scope": "core",
                        "hints": [
                            {
                                "text": "The backend stylesheet is a set of bundles. Each top-level entry file under Build/Sources/Sass/ without a leading underscore — backend.scss, dashboard.scss, adminpanel.scss, form.scss, workspace.scss and a few more — compiles to one generated public CSS file. Everything else is a partial named _name.scss and reaches a bundle only through an @import.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A partial is compiled only once something imports it. There is no glob and no index file. That is the step a new partial is forgotten at — the file exists, the Sass build passes, and none of it is in the output. Wire a foundational, reusable component into _minimal.scss and an app-specific one into backend.scss or whichever bundle contains the feature.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The backend bundle has two layers. _minimal.scss is the base — the Bootstrap foundation plus TYPO3's own foundational partials, component/buttons, badges, panel, table, nav, modal and the scaffold/* layout. backend.scss is the application layer: it imports _minimal, then the backend-specific partials, the element/* custom-element styles and the typo3/* glue.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The folders under Build/Sources/Sass/ each own a concern: component/ contains one partial per component, component/forms/ the form controls, component/scaffold/ the topbar, toolbar, module menu and sidebar, element/ the custom elements named after their host element, dashboard/ and module/ the area styles, variables/ and mixins/ the tokens and helpers. libs/ and typo3/ are third-party and legacy glue — no new component styles go there.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Prefer focused component partials in the existing Sass structure.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Name a partial after the class root it styles, _badges.scss for .badge. One partial styles one component; a component spread across partials is one nobody can find.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Keep selectors close to the UI component they style.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Use forms, scaffold, dashboard, and element folders for the concerns they are named after instead of creating broad global styles.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Document a component's canonical markup in a // Markup: block at the top of its partial, and let the styleguide demo mirror that markup.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "The Sass layer uses @import, not the Dart Sass @use/@forward module system. Follow the existing import style and ordering rather than introducing the newer one in one file.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "css-styleguide-demos",
                        "title": "Styleguide Demos for CSS Components",
                        "category": "Backend CSS",
                        "scope": "core",
                        "hints": [
                            {
                                "text": "All CSS components must be represented with demos in the styleguide extension.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "New CSS components need a matching styleguide demo.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Changed CSS components should update an existing styleguide demo or add one when no demo exists.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Backend component demos usually live below typo3/sysext/styleguide/Resources/Private/Templates/Backend/Components/.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "A demo covers what a reviewer would otherwise have to build themselves: the variants, the states, the sizes, with and without an icon, empty and disabled and mid-interaction, in both color schemes, and in RTL where the layout is direction-sensitive. A demo of the default state only shows the case nobody was worried about.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "css-web-components",
                        "title": "Web Components and Element Styles",
                        "category": "Backend CSS",
                        "scope": "core",
                        "hints": [
                            {
                                "text": "Styles for TYPO3 custom elements should start at the custom element host selector.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Keep custom element Sass below Build/Sources/Sass/element/ when the style belongs to a web component.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Use CSS custom properties, ::part(...), slots, and explicit host attributes as stable styling boundaries.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Do not style arbitrary internal DOM depth when a host selector, part, slot, or custom property can express the contract.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    },
                    {
                        "id": "css-class-naming",
                        "title": "CSS Class Naming",
                        "category": "Backend CSS",
                        "scope": "core",
                        "hints": [
                            {
                                "text": "Use existing component naming conventions from nearby Sass files.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "TYPO3 backend component classes usually use a short component root plus hyphenated elements or variants, for example .panel-heading, .toolbar-item, or .module-docheader.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Variants should customize the base component through custom properties whenever possible.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Do not introduce a new naming system such as BEM-style block__element--modifier unless the surrounding component already uses it.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Variants and sizes append a suffix to the root — .btn-sm, .card-size-large, .table-fit — and should mainly set the custom properties the base component consumes rather than duplicating a full rule set per variant.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "State classes are explicit and consistent: .active, .disabled, .selected, and the .is-* and .has-* forms.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Avoid a generic name that can collide globally. There is one stylesheet and no scoping, so a .header or a .content in a component partial is a name taken from everybody.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            },
                            {
                                "text": "Use t3js-* classes only as JavaScript hooks and keep them separate from visual styling selectors.",
                                "since": null,
                                "until": null,
                                "versions": "",
                                "scope": null
                            }
                        ]
                    }
                ],
                "bestCoverage": 1,
                "availableHints": [
                    {
                        "id": "browser-test-accessibility",
                        "title": "Checking Accessibility and Contrast From the Same Spec",
                        "category": "PHP"
                    },
                    {
                        "id": "css-color-surface-tokens",
                        "title": "Color and Surface Tokens",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-browser-target",
                        "title": "CSS Browser Target",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "public-assets",
                        "title": "Public Assets and the Publish Step",
                        "category": "PHP"
                    },
                    {
                        "id": "css-bootstrap-transition",
                        "title": "Bootstrap Transition in Backend CSS",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-accessibility-states",
                        "title": "CSS Accessibility, Contrast, and States",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-tokens-specificity",
                        "title": "CSS Tokens and Specificity",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-container-queries",
                        "title": "Container Queries and Responsive Components",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "sitepackage-focus-contrast",
                        "title": "Contrast and Visible Keyboard Focus on a Site Design",
                        "category": "Fluid"
                    },
                    {
                        "id": "css-icon-text-layout-stability",
                        "title": "Icons, Text, and Layout Stability",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-light-dark-mode",
                        "title": "Light and Dark Mode CSS",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-minimal-reusable-components",
                        "title": "Minimal CSS and Reusable Components",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-motion-transitions",
                        "title": "Motion and Transitions",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-rtl-logical-properties",
                        "title": "RTL and Logical CSS Properties",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-shadow-layering",
                        "title": "Shadow Tokens and Layering",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-state-attributes",
                        "title": "State Attributes and Semantic Selectors",
                        "category": "Backend CSS"
                    },
                    {
                        "id": "css-z-index-layering",
                        "title": "Z-Index and Overlay Layering",
                        "category": "Backend CSS"
                    }
                ],
                "availableHintsWithheld": 0,
                "documents": [
                    {
                        "uri": "typo3://guides/any/assets/how-an-asset-reaches-a-page",
                        "hint": "extension-asset-build"
                    },
                    {
                        "uri": "typo3://guides/any/backend/using-the-styleguide",
                        "hint": "css-styleguide-demos"
                    }
                ],
                "owed": [
                    "Worked example: typo3/sysext/styleguide — typo3_reference_list for what it demonstrates and where an installation has it."
                ]
            }

hints: miss
~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "task": "quantumflux"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Task: quantumflux
            Answered for TYPO3 v14: statements that are not true there are left out.
            Domains: php (a hint outside these domains is shown only where the task names its own vocabulary)

            Hints:
            No hint matched. Name a path or a more specific topic, or ask for one of the ids below.

            Hints that exist in these domains, closest first, requestable by id:
            - environment-placeholders — %env() in a YAML Configuration (PHP)
            - di-service-not-found — A Service the Container Cannot Find at Runtime (PHP)
            - user-defined-locale — A Site Language TYPO3 Does Not List (Labels)
            - frontend-access-restriction — Access Restricted Pages and extendToSubpages in the Frontend (PHP)
            - tca-core-palette — Adding a Field to a Core Palette (PHP)
            - record-xml-sitemap — An XML Sitemap of a Record Table (TypoScript)
            - site-error-handling — Answering a Not-Found With a Page of the Site (PHP)
            - extension-test-frontend-request — Asserting a Frontend Response in a Test (PHP)
            - authentication-permissions — Authentication and Permissions (PHP)
            - backend-modules — Backend Module and Route Registration (PHP)
            - backend-routing-internals — Backend Route Options, Sub-Route Identifiers, and Navigation Inheritance (PHP)
            - installation-boot — Booting the Installation a Project Repository Declares (PHP)
            - browser-tests — Browser Tests with Playwright (PHP)
            - project-build-and-scripts — Build/, the Scripts, and What Is Not Deployed (PHP)
            - extension-asset-build — Building Assets in a Project Extension (PHP)
            - caching — Caches (PHP)
            - public-api-surface — Changing a Public Method Signature (PHP)
            - browser-test-accessibility — Checking Accessibility and Contrast From the Same Spec (PHP)
            - configuration-reach — Configuration Belongs to Its Reach (PHP)
            - console-commands — Console Commands (PHP)
            - site-label-language — Core Labels on a Non-English Site (Labels)
            - fal-testing — Covering FAL Behaviour (PHP)
            - datahandler-basics — DataHandler Is the Write Path for Records (PHP)
            - extension-schema-sql — Declaring Tables and Columns (PHP)
            - core-tca-derived-schema — DefaultTcaSchema and the Columns It Derives (PHP)
            - deprecated-apis — Deprecated APIs (PHP)
            - interface-design — Designing an Interface in the Core (PHP)
            - extension-documentation — Documenting a Project Extension (Documentation)
            - form-framework — EXT:form Configuration and Runtime (PHP)
            - events-extension-points — Events and Extension Points (PHP)
            - fal-basics — Files Are Addressed Through FAL, Not by Path (PHP)
            - security-sinks — Following a Value to Its Sink (PHP)
            - formdata-providers — FormEngine Data Providers (PHP)
            - frontend-dataprocessors — Frontend DataProcessors (PHP)
            - fal-reading — Getting a File Object, and Its Metadata (PHP)
            - extension-repository-layout — How a Distributed Extension Repository Is Laid Out (PHP)
            - extbase-persistence-internals — How a Query Becomes SQL, and How Extbase Writes a Row (PHP)
            - project-repository-layout — How a TYPO3 Project Repository Is Laid Out (PHP)
            - extension-repository-installation — Installing TYPO3 Beneath the Extension Repository (PHP)
            - documentation-links — Linking Into the Official Documentation From a Template or From PHP (Documentation)
            - content-model-vs-markup — Markup Stored in a Field Is Not a Content Model (PHP)
            - extbase-domain-mapping — Models, Repositories and the Table Behind Them (PHP)
            - extbase-pagination — Paginating a List (PHP)
            - public-assets — Public Assets and the Publish Step (PHP)
            - fal-writing — Putting a File Into a Storage (PHP)
            - persistence-reading — Reading Records, and What Is Hidden From the Query (PHP)
            - frontend-records — Records in the Frontend Without Extbase (TypoScript)
            - content-elements — Registering a Content Element (PHP)
            - typoscript-condition-providers — Registering a TypoScript Condition Provider (TypoScript)
            - icon-usage — Rendering and Registering Icons (PHP)
            - content-element-selector-restriction — Restricting Which Content Elements an Editor May Create (TypoScript)
            - record-routing — Routing a Record Detail View (PHP)
            - routing-request-handling — Routing, Middleware, and Request Handling (PHP)
            - core-static-analysis — Satisfying PHPStan in a Core Patch (PHP)
            - datahandler-seeding — Seeding Records with a Script (PHP)
            - extension-static-analysis — Setting Up PHPStan for an Extension (PHP)
            - extension-coding-standards — Setting Up the Coding Standards Fixer for an Extension (PHP)
            - project-extension-tests — Setting a Test Suite Up in an Extension (PHP)
            - sitepackage-initial-content — Shipping Initial Content with an Extension (PHP)
            - site-sets — Site Sets (TypoScript)
            - fal-storages-drivers — Storages and the Drivers Behind Them (PHP)
            - tca-schema-api — TCA Schema API (PHP)
            - tca-formengine — TCA, FormEngine, and Backend Forms (PHP)
            - extension-reuse — Taking a Published Extension or Building Your Own (PHP)
            - datahandler-testing — Testing DataHandler Behaviour (PHP)
            - php-value-checks — Testing a Value Rather Than Its Falsiness (PHP)
            - content-element-preview — The Backend Preview of a Content Element (Fluid)
            - core-database-platforms — The Core's Own Database Platforms (PHP)
            - core-exception-codes — The Exception Code Every Core Throw Has (PHP)
            - extension-declarative-files — The Files an Extension Is Configured By (PHP)
            - install-tool-password — The Install Tool Password Is a Value of Its Own (PHP)
            - extension-repository-tests — The Instance an Extension Suite Builds Itself (PHP)
            - browser-tests-outside-core — The Site a Project Suite Runs Against (PHP)
            - autogenerated-site-configuration — The Site the Core Writes for a New Root Page (PHP)
            - record-page-title — The Title of a Record Detail Page (PHP)
            - extbase-plugin-registration — The Two Calls That Register a Plugin (PHP)
            - fresh-instance-seeding — The Ways a Package Fills a Fresh Instance (PHP)
            - tca-showitem — The showitem Grammar of a Record Type (PHP)
            - unit-test-doubles — Unit Tests, Test Doubles and Data Providers in PHPUnit (PHP)
            - upgrade-wizards — Upgrade Wizards (PHP)
            - installation-upgrade — Upgrading an Installation (PHP)
            - verifying-a-change-against-the-installation — Verifying a Change Against the Installation Rather Than Against Its Own Output (PHP)
            - extbase-arguments — What Arrives From a Request, and What Silently Does Not (PHP)
            - form-data-retention — What Deletes What a Form Stored (PHP)
            - extbase — What Extbase Is For, and When It Is Not Needed (PHP)
            - fal-processed-file-cache — What Keys a Processed Image, and What Clears It (PHP)
            - extension-manifest — What Makes a Directory an Extension (PHP)
            - upgrade-own-code — What No Wizard Touches (PHP)
            - extension-ter-release — What Publishing to the TER Requires of an Extension (PHP)
            - environment-runtime-readers — What Reads the Environment While It Runs (PHP)
            - extension-boot-files — What Still Runs at Boot, and What No Longer Does (PHP)
            - extension-repository-dependencies — What Such a Repository Commits, and What It Vendors (PHP)
            - initial-content-references — What Survives the Import, and What Points at a Stranger (PHP)
            - environment-variables — What TYPO3 Reads From the Environment (PHP)
            - content-element-shape — What a Content Element Stores (PHP)
            - datahandler-relations — What a Datamap Does to a Relation Field (PHP)
            - tca-datetime-storage — What a Datetime Column Stores, and When It Is Null (PHP)
            - installation-exception-output — What a Failing Installation Writes Down and What It Only Displays (PHP)
            - frontend-render-pipeline-state — What a Frontend Request Fills and Clears in PageRenderer (PHP)
            - page-not-found-within-a-site — What a Not-Found Means When the Site Was Matched (PHP)
            - record-system-properties — What a Record Object Contains, and What Moved Into _system (PHP)
            - content-element-record-row — What a Row Handed to lib.contentElement Must Contain (PHP)
            - service-state — What a Service Keeps in Its Properties (PHP)
            - typoscript-conditions — What a TypoScript Condition Is Handed (TypoScript)
            - tca-inline-children — What an Inline Child Table Needs (PHP)
            - site-search — What indexed_search Indexes Without a Crawler (PHP)
            - project-configuration-files — What the Installation Is Configured By (PHP)
            - tca-sub-schema — What the Schema of One Record Type Contains (PHP)
            - installation-setup — What typo3 setup Takes and What It Refuses (PHP)
            - system-extension-boundaries — Where One System Extension Ends and the Next Begins (PHP)
            - development-installation-page-object — Where a Development Installation Gets Its Page Object (TypoScript)
            - impexp-import-placement — Where an impexp Import Puts the Records It Writes (PHP)
            - breaking-without-a-moved-member — Whether a Change Is Breaking When No Member Moved (PHP)
            - page-cache-flushing — Which Caches a Change Invalidates, and What Clears the Rest (Fluid)
            - persistence-query-class — Which Class Contains a Database Query (PHP)
            - reverse-proxy — Which Client Address TYPO3 Reads Behind a Proxy (PHP)
            - extension-test-extensions — Which Extensions a Functional Test Loads (PHP)
            - backport-syntax-floor — Which PHP a Backported Patch Has to Parse Under (PHP)
            - php-versions — Which PHP a TYPO3 Version Requires and Is Tested On (PHP)
            - datahandler-placement — Which Page May Contain a New Record, and Where It Lands on It (PHP)
            - fal-processing — Which Processor Claims a File, and What Runs Below It (PHP)
            - backend-client-server-boundary — Which Side of a Backend Module Resolves a Resource (PHP)
            - site-base-collision — Which Site Answers When Two Bases Collide (PHP)
            - new-project-line — Which TYPO3 Line a New Project Starts On, and How It Is Installed (PHP)
            - initial-content-import-once — Why a Changed Data File Does Not Arrive (PHP)
            - dependency-injection — Wiring a Service (PHP)
            - core-tests — Writing Core Tests (PHP)
            - datahandler-writing — Writing Records with a Datamap (PHP)
            - extension-test-site — Writing a Site Configuration in a Test (PHP)
            - impexp-artifact — Writing the Export a Distribution Ships (PHP)
            - content-rendering-templates — contentRenderingTemplates and Where Plugin TypoScript Lands (PHP)

    .. tab:: Data

        .. code-block:: json

            {
                "task": "quantumflux",
                "paths": [],
                "scopes": [],
                "targetVersion": 14,
                "targetVersions": [
                    14
                ],
                "domains": [
                    "php"
                ],
                "withheldCategories": [],
                "hints": [],
                "bestCoverage": null,
                "availableHints": [
                    {
                        "id": "environment-placeholders",
                        "title": "%env() in a YAML Configuration",
                        "category": "PHP"
                    },
                    {
                        "id": "di-service-not-found",
                        "title": "A Service the Container Cannot Find at Runtime",
                        "category": "PHP"
                    },
                    {
                        "id": "user-defined-locale",
                        "title": "A Site Language TYPO3 Does Not List",
                        "category": "Labels"
                    },
                    {
                        "id": "frontend-access-restriction",
                        "title": "Access Restricted Pages and extendToSubpages in the Frontend",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-core-palette",
                        "title": "Adding a Field to a Core Palette",
                        "category": "PHP"
                    },
                    {
                        "id": "record-xml-sitemap",
                        "title": "An XML Sitemap of a Record Table",
                        "category": "TypoScript"
                    },
                    {
                        "id": "site-error-handling",
                        "title": "Answering a Not-Found With a Page of the Site",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-test-frontend-request",
                        "title": "Asserting a Frontend Response in a Test",
                        "category": "PHP"
                    },
                    {
                        "id": "authentication-permissions",
                        "title": "Authentication and Permissions",
                        "category": "PHP"
                    },
                    {
                        "id": "backend-modules",
                        "title": "Backend Module and Route Registration",
                        "category": "PHP"
                    },
                    {
                        "id": "backend-routing-internals",
                        "title": "Backend Route Options, Sub-Route Identifiers, and Navigation Inheritance",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-boot",
                        "title": "Booting the Installation a Project Repository Declares",
                        "category": "PHP"
                    },
                    {
                        "id": "browser-tests",
                        "title": "Browser Tests with Playwright",
                        "category": "PHP"
                    },
                    {
                        "id": "project-build-and-scripts",
                        "title": "Build/, the Scripts, and What Is Not Deployed",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-asset-build",
                        "title": "Building Assets in a Project Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "caching",
                        "title": "Caches",
                        "category": "PHP"
                    },
                    {
                        "id": "public-api-surface",
                        "title": "Changing a Public Method Signature",
                        "category": "PHP"
                    },
                    {
                        "id": "browser-test-accessibility",
                        "title": "Checking Accessibility and Contrast From the Same Spec",
                        "category": "PHP"
                    },
                    {
                        "id": "configuration-reach",
                        "title": "Configuration Belongs to Its Reach",
                        "category": "PHP"
                    },
                    {
                        "id": "console-commands",
                        "title": "Console Commands",
                        "category": "PHP"
                    },
                    {
                        "id": "site-label-language",
                        "title": "Core Labels on a Non-English Site",
                        "category": "Labels"
                    },
                    {
                        "id": "fal-testing",
                        "title": "Covering FAL Behaviour",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-basics",
                        "title": "DataHandler Is the Write Path for Records",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-schema-sql",
                        "title": "Declaring Tables and Columns",
                        "category": "PHP"
                    },
                    {
                        "id": "core-tca-derived-schema",
                        "title": "DefaultTcaSchema and the Columns It Derives",
                        "category": "PHP"
                    },
                    {
                        "id": "deprecated-apis",
                        "title": "Deprecated APIs",
                        "category": "PHP"
                    },
                    {
                        "id": "interface-design",
                        "title": "Designing an Interface in the Core",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-documentation",
                        "title": "Documenting a Project Extension",
                        "category": "Documentation"
                    },
                    {
                        "id": "form-framework",
                        "title": "EXT:form Configuration and Runtime",
                        "category": "PHP"
                    },
                    {
                        "id": "events-extension-points",
                        "title": "Events and Extension Points",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-basics",
                        "title": "Files Are Addressed Through FAL, Not by Path",
                        "category": "PHP"
                    },
                    {
                        "id": "security-sinks",
                        "title": "Following a Value to Its Sink",
                        "category": "PHP"
                    },
                    {
                        "id": "formdata-providers",
                        "title": "FormEngine Data Providers",
                        "category": "PHP"
                    },
                    {
                        "id": "frontend-dataprocessors",
                        "title": "Frontend DataProcessors",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-reading",
                        "title": "Getting a File Object, and Its Metadata",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-layout",
                        "title": "How a Distributed Extension Repository Is Laid Out",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-persistence-internals",
                        "title": "How a Query Becomes SQL, and How Extbase Writes a Row",
                        "category": "PHP"
                    },
                    {
                        "id": "project-repository-layout",
                        "title": "How a TYPO3 Project Repository Is Laid Out",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-installation",
                        "title": "Installing TYPO3 Beneath the Extension Repository",
                        "category": "PHP"
                    },
                    {
                        "id": "documentation-links",
                        "title": "Linking Into the Official Documentation From a Template or From PHP",
                        "category": "Documentation"
                    },
                    {
                        "id": "content-model-vs-markup",
                        "title": "Markup Stored in a Field Is Not a Content Model",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-domain-mapping",
                        "title": "Models, Repositories and the Table Behind Them",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-pagination",
                        "title": "Paginating a List",
                        "category": "PHP"
                    },
                    {
                        "id": "public-assets",
                        "title": "Public Assets and the Publish Step",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-writing",
                        "title": "Putting a File Into a Storage",
                        "category": "PHP"
                    },
                    {
                        "id": "persistence-reading",
                        "title": "Reading Records, and What Is Hidden From the Query",
                        "category": "PHP"
                    },
                    {
                        "id": "frontend-records",
                        "title": "Records in the Frontend Without Extbase",
                        "category": "TypoScript"
                    },
                    {
                        "id": "content-elements",
                        "title": "Registering a Content Element",
                        "category": "PHP"
                    },
                    {
                        "id": "typoscript-condition-providers",
                        "title": "Registering a TypoScript Condition Provider",
                        "category": "TypoScript"
                    },
                    {
                        "id": "icon-usage",
                        "title": "Rendering and Registering Icons",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-selector-restriction",
                        "title": "Restricting Which Content Elements an Editor May Create",
                        "category": "TypoScript"
                    },
                    {
                        "id": "record-routing",
                        "title": "Routing a Record Detail View",
                        "category": "PHP"
                    },
                    {
                        "id": "routing-request-handling",
                        "title": "Routing, Middleware, and Request Handling",
                        "category": "PHP"
                    },
                    {
                        "id": "core-static-analysis",
                        "title": "Satisfying PHPStan in a Core Patch",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-seeding",
                        "title": "Seeding Records with a Script",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-static-analysis",
                        "title": "Setting Up PHPStan for an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-coding-standards",
                        "title": "Setting Up the Coding Standards Fixer for an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "project-extension-tests",
                        "title": "Setting a Test Suite Up in an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "sitepackage-initial-content",
                        "title": "Shipping Initial Content with an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "site-sets",
                        "title": "Site Sets",
                        "category": "TypoScript"
                    },
                    {
                        "id": "fal-storages-drivers",
                        "title": "Storages and the Drivers Behind Them",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-schema-api",
                        "title": "TCA Schema API",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-formengine",
                        "title": "TCA, FormEngine, and Backend Forms",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-reuse",
                        "title": "Taking a Published Extension or Building Your Own",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-testing",
                        "title": "Testing DataHandler Behaviour",
                        "category": "PHP"
                    },
                    {
                        "id": "php-value-checks",
                        "title": "Testing a Value Rather Than Its Falsiness",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-preview",
                        "title": "The Backend Preview of a Content Element",
                        "category": "Fluid"
                    },
                    {
                        "id": "core-database-platforms",
                        "title": "The Core's Own Database Platforms",
                        "category": "PHP"
                    },
                    {
                        "id": "core-exception-codes",
                        "title": "The Exception Code Every Core Throw Has",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-declarative-files",
                        "title": "The Files an Extension Is Configured By",
                        "category": "PHP"
                    },
                    {
                        "id": "install-tool-password",
                        "title": "The Install Tool Password Is a Value of Its Own",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-tests",
                        "title": "The Instance an Extension Suite Builds Itself",
                        "category": "PHP"
                    },
                    {
                        "id": "browser-tests-outside-core",
                        "title": "The Site a Project Suite Runs Against",
                        "category": "PHP"
                    },
                    {
                        "id": "autogenerated-site-configuration",
                        "title": "The Site the Core Writes for a New Root Page",
                        "category": "PHP"
                    },
                    {
                        "id": "record-page-title",
                        "title": "The Title of a Record Detail Page",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-plugin-registration",
                        "title": "The Two Calls That Register a Plugin",
                        "category": "PHP"
                    },
                    {
                        "id": "fresh-instance-seeding",
                        "title": "The Ways a Package Fills a Fresh Instance",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-showitem",
                        "title": "The showitem Grammar of a Record Type",
                        "category": "PHP"
                    },
                    {
                        "id": "unit-test-doubles",
                        "title": "Unit Tests, Test Doubles and Data Providers in PHPUnit",
                        "category": "PHP"
                    },
                    {
                        "id": "upgrade-wizards",
                        "title": "Upgrade Wizards",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-upgrade",
                        "title": "Upgrading an Installation",
                        "category": "PHP"
                    },
                    {
                        "id": "verifying-a-change-against-the-installation",
                        "title": "Verifying a Change Against the Installation Rather Than Against Its Own Output",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase-arguments",
                        "title": "What Arrives From a Request, and What Silently Does Not",
                        "category": "PHP"
                    },
                    {
                        "id": "form-data-retention",
                        "title": "What Deletes What a Form Stored",
                        "category": "PHP"
                    },
                    {
                        "id": "extbase",
                        "title": "What Extbase Is For, and When It Is Not Needed",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-processed-file-cache",
                        "title": "What Keys a Processed Image, and What Clears It",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-manifest",
                        "title": "What Makes a Directory an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "upgrade-own-code",
                        "title": "What No Wizard Touches",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-ter-release",
                        "title": "What Publishing to the TER Requires of an Extension",
                        "category": "PHP"
                    },
                    {
                        "id": "environment-runtime-readers",
                        "title": "What Reads the Environment While It Runs",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-boot-files",
                        "title": "What Still Runs at Boot, and What No Longer Does",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-repository-dependencies",
                        "title": "What Such a Repository Commits, and What It Vendors",
                        "category": "PHP"
                    },
                    {
                        "id": "initial-content-references",
                        "title": "What Survives the Import, and What Points at a Stranger",
                        "category": "PHP"
                    },
                    {
                        "id": "environment-variables",
                        "title": "What TYPO3 Reads From the Environment",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-shape",
                        "title": "What a Content Element Stores",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-relations",
                        "title": "What a Datamap Does to a Relation Field",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-datetime-storage",
                        "title": "What a Datetime Column Stores, and When It Is Null",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-exception-output",
                        "title": "What a Failing Installation Writes Down and What It Only Displays",
                        "category": "PHP"
                    },
                    {
                        "id": "frontend-render-pipeline-state",
                        "title": "What a Frontend Request Fills and Clears in PageRenderer",
                        "category": "PHP"
                    },
                    {
                        "id": "page-not-found-within-a-site",
                        "title": "What a Not-Found Means When the Site Was Matched",
                        "category": "PHP"
                    },
                    {
                        "id": "record-system-properties",
                        "title": "What a Record Object Contains, and What Moved Into _system",
                        "category": "PHP"
                    },
                    {
                        "id": "content-element-record-row",
                        "title": "What a Row Handed to lib.contentElement Must Contain",
                        "category": "PHP"
                    },
                    {
                        "id": "service-state",
                        "title": "What a Service Keeps in Its Properties",
                        "category": "PHP"
                    },
                    {
                        "id": "typoscript-conditions",
                        "title": "What a TypoScript Condition Is Handed",
                        "category": "TypoScript"
                    },
                    {
                        "id": "tca-inline-children",
                        "title": "What an Inline Child Table Needs",
                        "category": "PHP"
                    },
                    {
                        "id": "site-search",
                        "title": "What indexed_search Indexes Without a Crawler",
                        "category": "PHP"
                    },
                    {
                        "id": "project-configuration-files",
                        "title": "What the Installation Is Configured By",
                        "category": "PHP"
                    },
                    {
                        "id": "tca-sub-schema",
                        "title": "What the Schema of One Record Type Contains",
                        "category": "PHP"
                    },
                    {
                        "id": "installation-setup",
                        "title": "What typo3 setup Takes and What It Refuses",
                        "category": "PHP"
                    },
                    {
                        "id": "system-extension-boundaries",
                        "title": "Where One System Extension Ends and the Next Begins",
                        "category": "PHP"
                    },
                    {
                        "id": "development-installation-page-object",
                        "title": "Where a Development Installation Gets Its Page Object",
                        "category": "TypoScript"
                    },
                    {
                        "id": "impexp-import-placement",
                        "title": "Where an impexp Import Puts the Records It Writes",
                        "category": "PHP"
                    },
                    {
                        "id": "breaking-without-a-moved-member",
                        "title": "Whether a Change Is Breaking When No Member Moved",
                        "category": "PHP"
                    },
                    {
                        "id": "page-cache-flushing",
                        "title": "Which Caches a Change Invalidates, and What Clears the Rest",
                        "category": "Fluid"
                    },
                    {
                        "id": "persistence-query-class",
                        "title": "Which Class Contains a Database Query",
                        "category": "PHP"
                    },
                    {
                        "id": "reverse-proxy",
                        "title": "Which Client Address TYPO3 Reads Behind a Proxy",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-test-extensions",
                        "title": "Which Extensions a Functional Test Loads",
                        "category": "PHP"
                    },
                    {
                        "id": "backport-syntax-floor",
                        "title": "Which PHP a Backported Patch Has to Parse Under",
                        "category": "PHP"
                    },
                    {
                        "id": "php-versions",
                        "title": "Which PHP a TYPO3 Version Requires and Is Tested On",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-placement",
                        "title": "Which Page May Contain a New Record, and Where It Lands on It",
                        "category": "PHP"
                    },
                    {
                        "id": "fal-processing",
                        "title": "Which Processor Claims a File, and What Runs Below It",
                        "category": "PHP"
                    },
                    {
                        "id": "backend-client-server-boundary",
                        "title": "Which Side of a Backend Module Resolves a Resource",
                        "category": "PHP"
                    },
                    {
                        "id": "site-base-collision",
                        "title": "Which Site Answers When Two Bases Collide",
                        "category": "PHP"
                    },
                    {
                        "id": "new-project-line",
                        "title": "Which TYPO3 Line a New Project Starts On, and How It Is Installed",
                        "category": "PHP"
                    },
                    {
                        "id": "initial-content-import-once",
                        "title": "Why a Changed Data File Does Not Arrive",
                        "category": "PHP"
                    },
                    {
                        "id": "dependency-injection",
                        "title": "Wiring a Service",
                        "category": "PHP"
                    },
                    {
                        "id": "core-tests",
                        "title": "Writing Core Tests",
                        "category": "PHP"
                    },
                    {
                        "id": "datahandler-writing",
                        "title": "Writing Records with a Datamap",
                        "category": "PHP"
                    },
                    {
                        "id": "extension-test-site",
                        "title": "Writing a Site Configuration in a Test",
                        "category": "PHP"
                    },
                    {
                        "id": "impexp-artifact",
                        "title": "Writing the Export a Distribution Ships",
                        "category": "PHP"
                    },
                    {
                        "id": "content-rendering-templates",
                        "title": "contentRenderingTemplates and Where Plugin TypoScript Lands",
                        "category": "PHP"
                    }
                ],
                "availableHintsWithheld": 0,
                "documents": [],
                "owed": [
                    "Name a path or a more specific topic, or ask for one of the ids below."
                ]
            }
