:navigation-title: Initialize

What a client gets at initialize
================================

This page covers the answer this server sends to ``initialize``, as the server
sends it. It also covers the three lists a client fetches right after it.

.. split::
    :align: center

    A client starts this server as a subprocess and sends ``initialize`` before
    anything else. The answer is the first text the model reads from this
    server. For most sessions it is also the only text that arrives without a
    call. A client that defers its tools sends the model only their names —
    `D-AUD-003
    <../../decisions/audience/aud-003-the-instructions-state-the-entry-point-because-the-tool-descriptions-never-arrive.md>`_.

    .. figure:: ../images/robot-takes-a-bow.webp
        :alt: The robot takes a bow
        :plain:

The four members
----------------

* ``protocolVersion`` — the newest revision the handshake reaches. A client that
  offers a newer one gets this one back, not a refusal, and ``StdioServerTest``
  checks that.

  A client that opens with ``server/discover`` instead gets ``2026-07-28``, and
  the same capabilities and instructions —
  `D-ANS-175 <../../decisions/answers/ans-175-stdio-serves-the-modern-revision-through-the-sdks-dispatcher.md>`_.

* ``capabilities`` — what `Factory <../../src/Server/Factory.php>`_ declares,
  which is what the server does. That is tools, resources, prompts, and the
  completion of the two closed arguments of the ``commit_message`` prompt —
  `D-ANS-166 <../../decisions/answers/ans-166-initialize-declares-the-capabilities-the-server-honours.md>`_.

  ``extensions`` has the Skills extension, and
  :doc:`resources/ <resources/index>` says what it adds. No list has
  ``listChanged``, because nothing here changes a list during a session. No
  capability has ``logging`` or ``subscribe``, because this server sends no log
  message and no resource update.

* ``serverInfo`` — the name, the version, the title, the description and the
  site that ``Factory`` declares, and the mark at two optical sizes. The mark
  comes as ``data:`` URIs, because a stdio server has no origin a client could
  fetch it from.

* ``instructions`` — the statement that
  `Coverage <../../src/Knowledge/Coverage.php>`_ builds from
  ``knowledge/server-scope.json``. It has four parts: the first paragraph, the
  index of which tool answers what, the note under the index, and the paragraphs
  that close it.

What the instructions say
-------------------------

The instructions open with the first call of any task, because a deferred
session does not read the tool descriptions. Then they route the questions a
session asks most, name the skills, and say that the server answers in English.

The whole text fits the 2048 characters the recorded client keeps —
`R-ANS-013 <../../requirements/answers/ans-013-the-instructions-fit-what-a-client-keeps.md>`_.
A client cuts the text past that limit and tells neither side. So the budget
covers everything the server builds, prefix and suffix included.

Four things change the text from one start to the next:

* **A notice at the start.** Where the task skills published into the project
  are stale, ``Installer`` puts them back. The instructions then open with one
  sentence that says so —
  `D-DIS-021 <../../decisions/discovery/dis-021-a-stale-publication-is-put-back-where-the-server-starts.md>`_.

  Where ``install`` never ran in the project, the sentence says that no task
  skills are installed. It names the ``skill://`` resource that serves each
  one —
  `D-DIS-034 <../../decisions/discovery/dis-034-a-project-without-skills-is-sent-to-the-skill-resources.md>`_.

* **A different start outside a repository.** Where the server starts in no
  repository, the first paragraph, the note and the call of an index entry
  change. The first paragraph then asks for ``targetVersion`` on every call, not
  for ``typo3_project_describe`` —
  `D-DIS-033 <../../decisions/discovery/dis-033-a-start-outside-any-repository-is-told-to-state-the-version.md>`_.

* **The exclusion before the routing.** Where
  ``TYPO3_DEV_COMPANION_EXCLUDE_TOOLS`` names tools, the instructions name the
  tools the server leaves out. They drop every index entry that routed to one —
  `R-SCO-009 <../../requirements/scope/sco-009-individual-tools-can-be-excluded.md>`_.
  Where the names do not fit the budget, the instructions give their count
  instead.

* **The write sentence at the end.** A standalone checkout offers
  ``typo3_feedback_record``, and the last sentence of the instructions says so.
  A project that installed the server as a dependency gets neither the tool nor
  the sentence. The section "The initialize result" shows the form of the
  checkout.

What arrives after
------------------

* ``tools/list`` — every tool with its description, its two schemas and its
  annotations. That is all of :doc:`tools/ <tools/index>`.

  A client that follows the guidance of the API defers a list of this size. It
  then searches the list by name and description when the model names a subject
  —
  `D-AUD-019 <../../decisions/audience/aud-019-a-lookups-description-names-the-subjects-it-covers.md>`_.

* ``prompts/list`` — the prompts a user picks by name. ``debrief`` is there
  where the feedback channel is, and nowhere else —
  `D-FBK-048 <../../decisions/feedback/fbk-048-the-debrief-is-offered-as-a-prompt-where-the-channel-is.md>`_.

* ``resources/list`` and ``resources/templates/list`` — the surface a user picks
  from, where the model does not call. :doc:`resources/ <resources/index>`
  describes it whole.

What checks it
--------------

``bin/cli tools:index`` writes everything after the marker. It reads it from a
session it runs against ``Factory::create()`` in its own process.
``bin/cli tools:check`` and ``ToolSurfaceTest`` fail where the page says
something other than what the server answers. ``StdioServerTest`` reads the same
answer over stdio. So a count on this page is what the server answered at the
commit that wrote it.

.. What follows is written by ``bin/cli tools:index``.

The initialize result
---------------------

.. code-block:: json

    {
        "protocolVersion": "2025-11-25",
        "capabilities": {
            "completions": {},
            "prompts": {},
            "resources": {},
            "tools": {},
            "extensions": {
                "io.modelcontextprotocol/skills": {}
            }
        },
        "serverInfo": {
            "name": "typo3-dev-companion",
            "version": "0.3.0",
            "description": "Guides a coding agent through TYPO3 implementation, review and verification with version-bound knowledge and the facts of the project it runs in.",
            "icons": [
                {
                    "src": "data:image/svg+xml;base64,…",
                    "mimeType": "image/svg+xml",
                    "sizes": [
                        "16x16"
                    ]
                },
                {
                    "src": "data:image/svg+xml;base64,…",
                    "mimeType": "image/svg+xml",
                    "sizes": [
                        "32x32"
                    ]
                }
            ],
            "websiteUrl": "https://typo3.github.io/dev-companion/",
            "title": "TYPO3 Dev Companion"
        }
    }

The two icon sources stand shortened. Each is one of the signets the site draws,
``images/signet-s.svg`` and ``images/signet-l.svg``, as base64 in a ``data:``
URI.

The fourth member is ``instructions``, and it reads:

.. code-block:: text

    Start every task with typo3_project_describe. It answers the TYPO3 version, the project's own extensions, its sites, and the commands the repository declares. A check you recommend that the repository does not declare is a wrong answer however sensible it sounds. Then call typo3_task_guide for the workflow the task belongs to. Call it again at the first test, check, commit or shipped file the task did not name. Not every task ends in a patch. It also answers a triage of the backlog, whether a report still reproduces, and what a fix costs. What changed, which branch you are on, whether a path still exists, and how the core implements something are yours to read in the checkout.

    What to call for what:
    - backend markup or a CSS class: typo3_component_lookup with the targetVersion
    - a backend icon identifier: typo3_icon_lookup
    - a label, added or reworded: typo3_label_lookup with the XLF resource the code at hand uses; a match elsewhere is not reusable
    - what a version broke, deprecated or added, on a major you have not built on lately: typo3_changelog_lookup
    - the commit message, yours as much as the core's, and its branches: typo3_commit_message_guide
    - the whole procedure, not one fact out of it: typo3_rule_lookup with a documentId typo3_project_describe lists

    Activate the typo3-* skill that covers the task: it makes these calls.

    targetVersion or the version the server read filters the answers, and a statement that is not true on every covered line states its range.

    Query this server in English whatever language you speak with the user. Its match is lexical, so a query in another language reaches only the loanwords. Translate the subject before you call, and the answer back.

    typo3_server_scope says what it covers, by which tool, and which installation it reads. Every tool here is read-only except typo3_feedback_record, which creates a new markdown feedback under feedback/ and writes nothing else.

1,933 characters of the 2,048 a client keeps, ``Coverage::INSTRUCTIONS_BUDGET``.

The prompts
-----------

- ``commit_message`` — Draft a TYPO3 commit message. Turn a summary into the
  checked commit-message draft already provided by typo3_commit_message_guide.
  Takes ``summary``, and ``keyword``, ``workflow`` and ``issue`` where given.
- ``debrief`` — Debrief the session that has just finished. Ask a finished
  session what this server did for it and what it lacked, and have it record
  what it found with typo3_feedback_record. Run it after the work, in a message
  of its own. Takes nothing.

The tool list
-------------

``tools/list`` returns 33 tools. Each entry is the ``name``, ``title``,
``description``, ``inputSchema``, ``outputSchema`` and ``annotations`` the
tool's own page under :doc:`tools/ <tools/index>` states.
``bin/cli tools:measure`` prints what each entry weighs on the wire, and what
all of them weigh together.

The resource template
---------------------

- ``skill://{skill}/references/{reference}`` — What a TYPO3 task workflow passes
  on at a step. What a skill under skill:// links to: the order every task
  starts in, its checklist, and the implementation guide for the layer it
  settled on. Read the one its body sends you to, at the step that sends you.
