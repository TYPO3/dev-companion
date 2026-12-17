:navigation-title: issue_report_guide

``typo3_issue_report_guide``
============================

*Draft a TYPO3 Core issue*

Draft a new issue for the TYPO3 Core project on forge.typo3.org, for a bug or a
task found on the way. Core only. The answer is the draft, the checks, and a
link that opens the tracker's new-issue form with every field filled in. The
fields are tracker, subject, description, TYPO3 Version, PHP Version, category,
priority, target version, complexity, Is Regression, tags and parent task.
Submitting stays yours: the form needs an account, and this tool files nothing.
Pass the description as Textile, or as its parts: problem and stepsToReproduce.
An issue says why something has to change, never how: the problem and its steps
for a Bug, the intention for every other tracker. It never proposes a solution,
so leave out the cause, the fix, the implementation and any diff. The checks
name those, what the tracker would render wrong, and a Bug without its steps or
its TYPO3 Version. They also name a category or target version the project does
not have. The same call lists possible duplicates: the issues worded most like
the subject and the description, or the issues that match searchFor. Every draft
has the tag dev-companion. typo3_forge_lookup reads issues that already exist,
and settles a negative this search leaves open. Answers from: knowledge,
network.

.. facts::

    :Answers from: :ref:`knowledge <answer-sources-knowledge>`, :ref:`network <answer-sources-network>`
    :readOnlyHint: ``true``
    :destructiveHint: ``false``
    :idempotentHint: ``true``
    :openWorldHint: ``true``

Takes
-----

.. code-block:: yaml

    # The title. Name the subsystem and what it does wrong, or the intention of a
    # task, not how to change it; a triage reads this line instead of the report.
    subject: string
    # One of: Bug, Feature, Task, Story, Epic. Bug for something broken. The core
    # project offers these five and no other.
    tracker: string  # optional
    # The whole description as Textile: the problem and the steps to reproduce it
    # for a Bug, the intention for every other tracker. Why, never how: no cause and
    # no solution. Left out, the draft composes it from problem and
    # stepsToReproduce.
    description: string  # optional
    # The symptom, in the words it showed in: an exception message, a wrong value, a
    # rendering that differs from the expected one. For every other tracker, the
    # intention: what is missing or in the way today, and why that matters. Why,
    # never how: no cause and no solution. Textile.
    problem: string  # optional
    # One step per entry, from a state somebody else can reach. The draft writes
    # them as an ordered list. A Bug needs them.
    stepsToReproduce: [string]  # optional
    # The TYPO3 major you saw it on, such as 14. A full release number is cut to its
    # major. A Bug does not go without it.
    typo3Version: string  # optional
    # The PHP major and minor you saw it on, such as 8.4. Optional.
    phpVersion: string  # optional
    # The area, in the tracker's own spelling. typo3_forge_lookup with category in
    # your own words answers that spelling.
    category: string  # optional
    # One of: Must have, Should have, Could have, Won't have this time. Left out,
    # the form keeps its default, Should have, which nearly every report has.
    priority: string  # optional
    # The form's Target version, by the name the form shows, such as
    # next-patchlevel. It is the schedule's call, so set it where you take the fix
    # on yourself.
    fixedVersion: string  # optional
    # Whether an earlier release did not have the defect.
    isRegression: boolean  # optional
    # One of: trivial, easy, medium, hard. A guess at the fix. Optional.
    complexity: string  # optional
    # Free tags. The draft adds dev-companion to every report.
    tags: [string]  # optional
    # The issue this one is a part of.
    parentIssue: integer  # optional
    # Two or three words of the symptom, for a duplicate search by words. Without
    # it, the call lists the issues worded most like the subject and the
    # description.
    searchFor: string  # optional
    # Accepted so that one targetVersion can go on every call, as the instructions
    # say. This tool answers the same for every TYPO3 version.
    targetVersion: string  # optional

Answers with
------------

.. code-block:: yaml

    # The title as the form gets it.
    subject: string
    # Bug, Feature, Task, Story or Epic.
    tracker: string
    # The description as Textile, as the form gets it unless descriptionInLink is
    # false.
    description: string
    # Every field the link fills, in the order the form shows them. A field that is
    # not here stays as the form leaves it: Assignee and Sprint Focus are set by
    # whoever takes the issue on.
    form:
      - # The label the form shows.
        field: string
        # What the link fills in.
        value: string
    # The tracker's new-issue form with these fields filled in. An anonymous reader
    # passes the login first, and the form arrives filled after it.
    url: string
    # False where the description is too long for a link the tracker accepts. The
    # link then fills every other field, and the description is pasted by hand.
    descriptionInLink: boolean
    duplicateSearch:
      # searchFor where the call gave it, and the subject where the search compared
      # the whole report.
      query: string
      # One of: answered, empty, unavailable.
      status: string
      # How many issues matched, which may be more than the list contains.
      total: integer
    # Issues that contain every word of the search. Empty is not a negative: a
    # wording reaches only the issues worded that way.
    possibleDuplicates:
      - # The issue number; typo3_forge_lookup with issue reads it whole.
        issue: integer
        subject: string
        tracker: string
        status: string
        # Where a person reads it.
        url: string
    checks:
      - # One of: error, warning, info.
        level: string
        # Stable identifier of the check, for example missing-typo3-version.
        code: string
        message: string
    # What the caller does with url, stated beside it: nothing is filed until a
    # person submits the form.
    urlOwed: string
    # What follows the draft, named as the call that answers it.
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

Recorded on 2026-12-05 by ``bin/cli tools:record``. Answered against
core-checkout, TYPO3 14.3.11-dev, the 14.3 core checkout below .checkouts/. Its
console is out of reach: <installation> has no TYPO3 console — none of
bin/typo3, vendor/bin/typo3 exists. Its dependencies are not installed —
vendor/autoload.php is not there either, and composer install writes both.
Nothing checks what is below this heading; everything above it is derived from
the class that answers the call, and ``bin/cli tools:check`` checks it.

issue report: a bug drafted from its parts
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "subject": "Styleguide TCA generator hashes every demo password again",
        "problem": "styleguide:generate -c tca hashes the same demo password once per record.",
        "stepsToReproduce": [
            "Install EXT:styleguide",
            "Run @vendor/bin/typo3 styleguide:generate -c tca@"
        ],
        "typo3Version": "14",
        "phpVersion": "8.4",
        "category": "styleguide",
        "isRegression": false,
        "searchFor": "styleguide password"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Forge issue draft for the TYPO3 Core project. Nothing was filed: open the link, read the form, submit.

            - Tracker: Bug
            - Subject: Styleguide TCA generator hashes every demo password again
            - TYPO3 Version: 14
            - PHP Version: 8.4
            - Is Regression: No
            - Tags: dev-companion

            Description, which the link fills in:
            ```textile
            h2. Problem

            styleguide:generate -c tca hashes the same demo password once per record.

            h2. Steps to reproduce

            # Install EXT:styleguide
            # Run @vendor/bin/typo3 styleguide:generate -c tca@
            ```

            The form, filled in: https://forge.typo3.org/projects/typo3cms-core/issues/new?issue%5Btracker_id%5D=1&issue%5Bsubject%5D=Styleguide%20TCA%20generator%20hashes%20every%20demo%20password%20again&issue%5Bcustom_field_values%5D%5B4%5D=14&issue%5Bcustom_field_values%5D%5B5%5D=8.4&issue%5Bcustom_field_values%5D%5B15%5D=0&issue%5Bcustom_field_values%5D%5B3%5D=dev-companion&issue%5Bdescription%5D=h2.%20Problem%0A%0Astyleguide%3Agenerate%20-c%20tca%20hashes%20the%20same%20demo%20password%20once%20per%20record.%0A%0Ah2.%20Steps%20to%20reproduce%0A%0A%23%20Install%20EXT%3Astyleguide%0A%23%20Run%20%40vendor%2Fbin%2Ftypo3%20styleguide%3Agenerate%20-c%20tca%40

            Checks:
            - ERROR: The core project has no category "styleguide", so it stays out of the form. typo3_forge_lookup with category in your own words answers the tracker's spelling.
            - WARNING: 1379 issues match "styleguide password". Read them before you file this one.

            Possible duplicates:
            - #97250 · Bug · Closed · Adjust password field acceptance test · https://forge.typo3.org/issues/97250
            - #111427 · Task · Resolved · Reduce repeated fixture setup in functional tests · https://forge.typo3.org/issues/111427
            - #55819 · Task · Closed · UL+OL styling · https://forge.typo3.org/issues/55819
            - #105688 · Bug · Closed · EXT:styleguide "Progress trackers" has no active class in navigation · https://forge.typo3.org/issues/105688
            - #91966 · Bug · Closed · readOnly rendering of input is missing placeholder · https://forge.typo3.org/issues/91966
            - #105504 · Bug · Rejected · styleguide: Dependency Injection fails with classic TYPO3 installation · https://forge.typo3.org/issues/105504
            - #97418 · Task · Closed · Update typo3/cms-styleguide · https://forge.typo3.org/issues/97418
            - #75553 · Task · Rejected · Add acceptance test for open styleguide · https://forge.typo3.org/issues/75553
            - #93431 · Feature · Rejected · Introduce renderType 'default' to all TCA fields · https://forge.typo3.org/issues/93431
            - #99138 · Bug · Closed · Avoid undefined array key access in ContentObjectRenderer · https://forge.typo3.org/issues/99138

            typo3_forge_lookup — with issue and the number of each possible duplicate, and with backlog="newest" and createdSince where the search matched nothing.
            typo3_commit_message_guide — with workflow="core" and the number the tracker gives the issue, for the Resolves: line of the patch that fixes it.

    .. tab:: Data

        .. code-block:: json

            {
                "subject": "Styleguide TCA generator hashes every demo password again",
                "tracker": "Bug",
                "description": "h2. Problem\n\nstyleguide:generate -c tca hashes the same demo password once per record.\n\nh2. Steps to reproduce\n\n# Install EXT:styleguide\n# Run @vendor/bin/typo3 styleguide:generate -c tca@",
                "form": [
                    {
                        "field": "Tracker",
                        "value": "Bug"
                    },
                    {
                        "field": "Subject",
                        "value": "Styleguide TCA generator hashes every demo password again"
                    },
                    {
                        "field": "TYPO3 Version",
                        "value": "14"
                    },
                    {
                        "field": "PHP Version",
                        "value": "8.4"
                    },
                    {
                        "field": "Is Regression",
                        "value": "No"
                    },
                    {
                        "field": "Tags",
                        "value": "dev-companion"
                    }
                ],
                "url": "https://forge.typo3.org/projects/typo3cms-core/issues/new?issue%5Btracker_id%5D=1&issue%5Bsubject%5D=Styleguide%20TCA%20generator%20hashes%20every%20demo%20password%20again&issue%5Bcustom_field_values%5D%5B4%5D=14&issue%5Bcustom_field_values%5D%5B5%5D=8.4&issue%5Bcustom_field_values%5D%5B15%5D=0&issue%5Bcustom_field_values%5D%5B3%5D=dev-companion&issue%5Bdescription%5D=h2.%20Problem%0A%0Astyleguide%3Agenerate%20-c%20tca%20hashes%20the%20same%20demo%20password%20once%20per%20record.%0A%0Ah2.%20Steps%20to%20reproduce%0A%0A%23%20Install%20EXT%3Astyleguide%0A%23%20Run%20%40vendor%2Fbin%2Ftypo3%20styleguide%3Agenerate%20-c%20tca%40",
                "descriptionInLink": true,
                "duplicateSearch": {
                    "query": "styleguide password",
                    "status": "answered",
                    "total": 1379
                },
                "possibleDuplicates": [
                    {
                        "issue": 97250,
                        "subject": "Adjust password field acceptance test",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/97250"
                    },
                    {
                        "issue": 111427,
                        "subject": "Reduce repeated fixture setup in functional tests",
                        "tracker": "Task",
                        "status": "Resolved",
                        "url": "https://forge.typo3.org/issues/111427"
                    },
                    {
                        "issue": 55819,
                        "subject": "UL+OL styling",
                        "tracker": "Task",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/55819"
                    },
                    {
                        "issue": 105688,
                        "subject": "EXT:styleguide \"Progress trackers\" has no active class in navigation",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/105688"
                    },
                    {
                        "issue": 91966,
                        "subject": "readOnly rendering of input is missing placeholder",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/91966"
                    },
                    {
                        "issue": 105504,
                        "subject": "styleguide: Dependency Injection fails with classic TYPO3 installation",
                        "tracker": "Bug",
                        "status": "Rejected",
                        "url": "https://forge.typo3.org/issues/105504"
                    },
                    {
                        "issue": 97418,
                        "subject": "Update typo3/cms-styleguide",
                        "tracker": "Task",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/97418"
                    },
                    {
                        "issue": 75553,
                        "subject": "Add acceptance test for open styleguide",
                        "tracker": "Task",
                        "status": "Rejected",
                        "url": "https://forge.typo3.org/issues/75553"
                    },
                    {
                        "issue": 93431,
                        "subject": "Introduce renderType 'default' to all TCA fields",
                        "tracker": "Feature",
                        "status": "Rejected",
                        "url": "https://forge.typo3.org/issues/93431"
                    },
                    {
                        "issue": 99138,
                        "subject": "Avoid undefined array key access in ContentObjectRenderer",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/99138"
                    }
                ],
                "checks": [
                    {
                        "level": "error",
                        "code": "unknown-category",
                        "message": "The core project has no category \"styleguide\", so it stays out of the form. typo3_forge_lookup with category in your own words answers the tracker's spelling."
                    },
                    {
                        "level": "warning",
                        "code": "possible-duplicates",
                        "message": "1379 issues match \"styleguide password\". Read them before you file this one."
                    }
                ],
                "urlOwed": "Nothing was filed: open the link, read the form, submit.",
                "nextTools": [
                    {
                        "tool": "typo3_forge_lookup",
                        "when": "with issue and the number of each possible duplicate, and with backlog=\"newest\" and createdSince where the search matched nothing."
                    },
                    {
                        "tool": "typo3_commit_message_guide",
                        "when": "with workflow=\"core\" and the number the tracker gives the issue, for the Resolves: line of the patch that fixes it."
                    }
                ],
                "owed": []
            }

issue report: Markdown where the tracker reads Textile
~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~

Called with:

.. code-block:: json

    {
        "subject": "Something renders wrong",
        "description": "## Problem\n\nThe `Foo::bar()` call fails.\n\n```php\nfoo();\n```"
    }

.. tabs::

    .. tab:: Text

        .. code-block:: text

            Forge issue draft for the TYPO3 Core project. Nothing was filed: open the link, read the form, submit.

            - Tracker: Bug
            - Subject: Something renders wrong
            - Tags: dev-companion

            Description, which the link fills in:
            ```textile
            ## Problem

            The `Foo::bar()` call fails.

            ```php
            foo();
            ```
            ```

            The form, filled in: https://forge.typo3.org/projects/typo3cms-core/issues/new?issue%5Btracker_id%5D=1&issue%5Bsubject%5D=Something%20renders%20wrong&issue%5Bcustom_field_values%5D%5B3%5D=dev-companion&issue%5Bdescription%5D=%23%23%20Problem%0A%0AThe%20%60Foo%3A%3Abar%28%29%60%20call%20fails.%0A%0A%60%60%60php%0Afoo%28%29%3B%0A%60%60%60

            Checks:
            - ERROR: Three backticks render as three backticks. A code block is <pre><code class="php"> … </code></pre>.
            - WARNING: A backtick renders as a backtick. Inline code is @Foo::bar()@.
            - WARNING: A line that starts with ## is a nested list item in Textile. A heading is h2. or h3.
            - ERROR: A Bug does not go without its TYPO3 Version: the major you saw it on. Pass typo3Version.
            - WARNING: 12803 issues match "Something renders wrong". Read them before you file this one.

            Possible duplicates:
            - #90544 · Bug · Closed · Cleanup AssetCollector · https://forge.typo3.org/issues/90544
            - #47332 · Bug · Closed · Something was wrong with FORM CE · https://forge.typo3.org/issues/47332
            - #79576 · Bug · Closed · master: Password fields in Backend show data (not marked as type="password") · https://forge.typo3.org/issues/79576
            - #33802 · Feature · Closed · "something went wrong" in typo3/js/loginrefresh.js · https://forge.typo3.org/issues/33802
            - #66912 · Bug · Closed · There is something wrong while creating pages in pagetree · https://forge.typo3.org/issues/66912
            - #52491 · Bug · Closed · index.php/something/something will cause error in frontend · https://forge.typo3.org/issues/52491
            - #16970 · Bug · Closed · Wrong rendering of <PRE> · https://forge.typo3.org/issues/16970
            - #72806 · Bug · Closed · Upload file does not work when language is set to german · https://forge.typo3.org/issues/72806
            - #77688 · Bug · Closed · debug helper falsely stops dumping with 'see above' · https://forge.typo3.org/issues/77688
            - #16830 · Bug · Closed · Comment in TYPOSCRIPT can prevent T3 from rendering template · https://forge.typo3.org/issues/16830

            typo3_forge_lookup — with issue and the number of each possible duplicate, and with backlog="newest" and createdSince where the search matched nothing.
            typo3_commit_message_guide — with workflow="core" and the number the tracker gives the issue, for the Resolves: line of the patch that fixes it.

    .. tab:: Data

        .. code-block:: json

            {
                "subject": "Something renders wrong",
                "tracker": "Bug",
                "description": "## Problem\n\nThe `Foo::bar()` call fails.\n\n```php\nfoo();\n```",
                "form": [
                    {
                        "field": "Tracker",
                        "value": "Bug"
                    },
                    {
                        "field": "Subject",
                        "value": "Something renders wrong"
                    },
                    {
                        "field": "Tags",
                        "value": "dev-companion"
                    }
                ],
                "url": "https://forge.typo3.org/projects/typo3cms-core/issues/new?issue%5Btracker_id%5D=1&issue%5Bsubject%5D=Something%20renders%20wrong&issue%5Bcustom_field_values%5D%5B3%5D=dev-companion&issue%5Bdescription%5D=%23%23%20Problem%0A%0AThe%20%60Foo%3A%3Abar%28%29%60%20call%20fails.%0A%0A%60%60%60php%0Afoo%28%29%3B%0A%60%60%60",
                "descriptionInLink": true,
                "duplicateSearch": {
                    "query": "Something renders wrong",
                    "status": "answered",
                    "total": 12803
                },
                "possibleDuplicates": [
                    {
                        "issue": 90544,
                        "subject": "Cleanup AssetCollector",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/90544"
                    },
                    {
                        "issue": 47332,
                        "subject": "Something was wrong with FORM CE",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/47332"
                    },
                    {
                        "issue": 79576,
                        "subject": "master: Password fields in Backend show data (not marked as type=\"password\")",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/79576"
                    },
                    {
                        "issue": 33802,
                        "subject": "\"something went wrong\" in typo3/js/loginrefresh.js",
                        "tracker": "Feature",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/33802"
                    },
                    {
                        "issue": 66912,
                        "subject": "There is something wrong while creating pages in pagetree",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/66912"
                    },
                    {
                        "issue": 52491,
                        "subject": "index.php/something/something will cause error in frontend",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/52491"
                    },
                    {
                        "issue": 16970,
                        "subject": "Wrong rendering of <PRE>",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/16970"
                    },
                    {
                        "issue": 72806,
                        "subject": "Upload file does not work when language is set to german",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/72806"
                    },
                    {
                        "issue": 77688,
                        "subject": "debug helper falsely stops dumping with 'see above'",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/77688"
                    },
                    {
                        "issue": 16830,
                        "subject": "Comment in TYPOSCRIPT can prevent T3 from rendering template",
                        "tracker": "Bug",
                        "status": "Closed",
                        "url": "https://forge.typo3.org/issues/16830"
                    }
                ],
                "checks": [
                    {
                        "level": "error",
                        "code": "markdown-fence",
                        "message": "Three backticks render as three backticks. A code block is <pre><code class=\"php\"> … </code></pre>."
                    },
                    {
                        "level": "warning",
                        "code": "markdown-code",
                        "message": "A backtick renders as a backtick. Inline code is @Foo::bar()@."
                    },
                    {
                        "level": "warning",
                        "code": "markdown-heading",
                        "message": "A line that starts with ## is a nested list item in Textile. A heading is h2. or h3."
                    },
                    {
                        "level": "error",
                        "code": "missing-typo3-version",
                        "message": "A Bug does not go without its TYPO3 Version: the major you saw it on. Pass typo3Version."
                    },
                    {
                        "level": "warning",
                        "code": "possible-duplicates",
                        "message": "12803 issues match \"Something renders wrong\". Read them before you file this one."
                    }
                ],
                "urlOwed": "Nothing was filed: open the link, read the form, submit.",
                "nextTools": [
                    {
                        "tool": "typo3_forge_lookup",
                        "when": "with issue and the number of each possible duplicate, and with backlog=\"newest\" and createdSince where the search matched nothing."
                    },
                    {
                        "tool": "typo3_commit_message_guide",
                        "when": "with workflow=\"core\" and the number the tracker gives the issue, for the Resolves: line of the patch that fixes it."
                    }
                ],
                "owed": []
            }
