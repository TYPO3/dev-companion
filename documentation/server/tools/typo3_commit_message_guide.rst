:navigation-title: commit_message_guide

``typo3_commit_message_guide``
==============================

*Draft or check a commit message*

Draft and check a TYPO3 commit message. A person who wants to know what the
commit did reads the message. So write it in plain English and only as long as
that answer needs; the diff has the detail. Every message has a body of one or
two sentences: the decision behind the change, and what matters that the diff
does not show. A message has to stay true: after every change to the commit,
read it against the new diff, correct it and check it here again. Either
assemble one from parts (keyword plus summary) or pass a message you have to
check and correct it. The returned draft is ready to commit. Its body wraps at
72 characters, and at 71 for workflow="core". That is one under the hook,
because the core's own AGENTS.md says no line may reach 72. The checks name
every run of lines the wrap changed and every line it could not bring under the
width. Defaults to a repository of your own. There the subject and body
conventions apply, and nothing demands a Forge issue, a Releases: trailer or a
changelog. The draft still writes the issues you pass as Resolves: and Related:
trailers there. That is the form a TYPO3 repository on GitHub links a commit to
what it closes by. Pass workflow="core" for a patch against the TYPO3 core,
which requires the Forge issue and the Releases: trailer. Where the call passes
none, the answer names the branches for that trailer. That is the lines that
take a patch today, and the ones a change of this shape goes to. A change still
in work says so with workInProgress or with [WIP] in its own subject. The Forge
issue is no error there, since the merge is what requires the trailer. A core
body that counts what the change touched, so many files or so many spellings,
gets a check that says so. The core's own bodies do not count. So does a core
body that names a file path or a fully qualified class name. So does a body with
one list item that is a sentence. Answers from: knowledge.

.. facts::

    :Answers from: :ref:`knowledge <answer-sources-knowledge>`
    :readOnlyHint: ``true``
    :destructiveHint: ``false``
    :idempotentHint: ``true``
    :openWorldHint: ``false``

Takes
-----

.. code-block:: yaml

    # A complete commit message to check, subject and trailers included. The draft
    # keeps unknown trailers such as Change-Id, so an amended patch set stays valid.
    # The exception is workflow="core", which takes Co-Authored-By, Assisted-by,
    # Generated-by and an agent's own session trailer off the draft and reports each
    # as an error: a core commit message contains none of them. A Signed-off-by line
    # stays on the draft, and a core message without one is no error.
    message: string  # optional
    # One of: core, project. Which rules to apply. "project", the default, is any
    # repository of your own. The checks read the keyword, the 52/72 character
    # limits and the wrap. They demand and invent no trailer, the draft writes the
    # issues you pass out all the same, and they allow [SECURITY]. "core": a patch
    # against the TYPO3 core, with the Forge issue and the Releases: trailer
    # required.
    workflow: string  # optional
    # One of: BUGFIX, FEATURE, TASK, DOCS, SECURITY. TYPO3 commit message keyword.
    # [SECURITY] belongs to the TYPO3 Security Team, and only workflow="project"
    # accepts it.
    keyword: string  # optional
    # Summary text without the TYPO3 keyword prefix. Say what the commit did, in
    # words a reader understands from the log alone.
    summary: string  # optional
    # The issue this commit resolves, with or without # in front. That is the Forge
    # issue number for a core patch, the number in your own tracker otherwise. The
    # draft writes it as a Resolves: trailer in either workflow. For more than one,
    # write the message out and pass it as message, which keeps every trailer it
    # contains.
    issue: string  # optional
    # Issues this commit relates to and does not resolve, read as issue is and
    # written as Related: trailers.
    relatedIssues: [string]  # optional
    # Target releases, for example main or 13.4. Left out, the draft contains a
    # RELEASE_TARGET placeholder and the checks name the lines that take a patch
    # today. The tool guesses no release branch. It compares each one you pass with
    # those lines. A branch out of regular support is an error, since ELTS releases
    # come from the ELTS partners rather than from a patch to that branch.
    releases: [string]  # optional
    # The commit body, one or two sentences: the decision behind the change, and
    # what matters that the diff does not show. Leave out what the diff shows, such
    # as a class that now sits on an element. A message without a body gets a check
    # that says so, and so does a body of more than two sentences. The draft wraps
    # it at 72 characters, at 71 for workflow="core". Indent a block to keep the
    # line breaks you wrote, and keep those lines under the width yourself.
    body: string  # optional
    # Whether this is a breaking change that requires [!!!]. Left out, the checks
    # say the classification is an assumption: it is a property of the diff, which
    # this tool never sees.
    isBreaking: boolean  # optional
    # Whether this is a deprecation. Left out, it is an assumption the same way and
    # the checks say so.
    isDeprecation: boolean  # optional
    # Whether the change is still in work and not up for merge. True writes [WIP]
    # before the keyword, where [!!!] goes, and the Forge issue is no error then:
    # the merge is what requires the trailer. A message passed as message says this
    # in its own subject and needs no argument; the checks read [WIP] and [PoC]
    # there the same way.
    workInProgress: boolean  # optional
    # Accepted so that one targetVersion can go on every call, as the instructions
    # say. This tool answers the same for every TYPO3 version.
    targetVersion: string  # optional

Answers with
------------

.. code-block:: yaml

    # The commit message, ready to use.
    message: string
    # What the caller does with message: read it against the final diff, and again
    # after every change to the commit.
    messageOwed: string
    checks:
      - # One of: error, warning, info.
        level: string
        # Stable identifier of the check, for example summary-too-long.
        code: string
        message: string
    # One of: core, project. Which rules the draft follows and the checks read it
    # against. "core" adds the Forge issue and the Releases: trailer and demands
    # them. "project" applies the subject and body rules and writes only the
    # trailers the call passed.
    workflow: string
    # The workflow this commit is one step of, named as the call that answers it. A
    # message is the last act of a piece of work rather than the whole of it. What
    # the work needs beside the message is not in this answer.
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

commit: from parts
~~~~~~~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "keyword": "BUGFIX",
        "summary": "Show hidden records in the import preview",
        "body": "The preview reads the records the import writes, hidden ones included.",
        "issue": "106123"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Commit message draft:
            ```text
            [BUGFIX] Show hidden records in the import preview

            The preview reads the records the import writes, hidden ones included.

            Resolves: #106123
            ```

            Checks:
            - INFO: No commit message readiness issues found by the local checks.

            This tool never sees the diff, so it cannot say whether the message is true. Read each statement of the message against the final diff before you commit. After every later change to the commit, do that again, correct what is no longer true, and pass the message to this tool again.

            Checked without the core workflow: keyword, 52/72 limits and wrapping apply, no Forge issue and no Releases: trailer are demanded, and the Resolves: and Related: lines name the issues this call passed. workflow="core" for a patch against the TYPO3 core.

            typo3_task_guide — with the paths this commit touches. This commit is one step of work in your own repository, and the brief names the core conventions that transfer to it and the hints for those paths.

    .. tab:: Data

        .. code-block:: json

            {
                "message": "[BUGFIX] Show hidden records in the import preview\n\nThe preview reads the records the import writes, hidden ones included.\n\nResolves: #106123",
                "messageOwed": "This tool never sees the diff, so it cannot say whether the message is true. Read each statement of the message against the final diff before you commit. After every later change to the commit, do that again, correct what is no longer true, and pass the message to this tool again.",
                "checks": [
                    {
                        "level": "info",
                        "code": "no-issues-found",
                        "message": "No commit message readiness issues found by the local checks."
                    }
                ],
                "workflow": "project",
                "nextTools": [
                    {
                        "tool": "typo3_task_guide",
                        "when": "with the paths this commit touches. This commit is one step of work in your own repository, and the brief names the core conventions that transfer to it and the hints for those paths."
                    }
                ],
                "owed": []
            }

commit: from a message
~~~~~~~~~~~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "message": "[TASK] Do a thing\n\nBody.\n\nResolves: #1\nReleases: main"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Commit message, corrected:
            ```text
            [TASK] Do a thing

            Body.

            Resolves: #1
            Releases: main
            ```

            Checks:
            - INFO: No commit message readiness issues found by the local checks.

            This tool never sees the diff, so it cannot say whether the message is true. Read each statement of the message against the final diff before you commit. After every later change to the commit, do that again, correct what is no longer true, and pass the message to this tool again.

            Checked without the core workflow: keyword, 52/72 limits and wrapping apply, no Forge issue and no Releases: trailer are demanded, and the Resolves: and Related: lines name the issues this call passed. workflow="core" for a patch against the TYPO3 core.

            typo3_task_guide — with the paths this commit touches. This commit is one step of work in your own repository, and the brief names the core conventions that transfer to it and the hints for those paths.

    .. tab:: Data

        .. code-block:: json

            {
                "message": "[TASK] Do a thing\n\nBody.\n\nResolves: #1\nReleases: main",
                "messageOwed": "This tool never sees the diff, so it cannot say whether the message is true. Read each statement of the message against the final diff before you commit. After every later change to the commit, do that again, correct what is no longer true, and pass the message to this tool again.",
                "checks": [
                    {
                        "level": "info",
                        "code": "no-issues-found",
                        "message": "No commit message readiness issues found by the local checks."
                    }
                ],
                "workflow": "project",
                "nextTools": [
                    {
                        "tool": "typo3_task_guide",
                        "when": "with the paths this commit touches. This commit is one step of work in your own repository, and the brief names the core conventions that transfer to it and the hints for those paths."
                    }
                ],
                "owed": []
            }
