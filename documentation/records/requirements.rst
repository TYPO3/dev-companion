:navigation-title: Requirements

What a requirement is
=====================

This page covers what an entry in ``requirements/`` is, where its demand comes
from, and what its three states mean. :doc:`writing-a-requirement` says where an
entry goes and how to write it.

.. split::
    :align: center

    .. half::

        A requirement is one thing that must be true of this server. It says
        where the demand came from and which test checks it. Where there is no
        test, it says ``untested``.

        A requirement has to stay true while everything around it changes. That
        makes it worth a file of its own, rather than a sentence in the change
        that established it. The change ends, and the demand does not.

        Requirements are the base. What a change assumed and what would show it
        wrong is a decision. A requirement names the decisions it depends on in
        its own ``dependsOn:``, see :doc:`what a decision is <decisions>`.

    .. figure:: ../images/robot-with-a-scanner-and-two-ticks.webp
        :alt: The robot has a scanner in its hand and a tick for each eye
        :plain:

A feedback is one route a demand arrives by, and the most common one. It is not
the purpose of this directory. A reader reads an entry long after the question
that produced it had its answer. A demand arrives as readily from a review, from
a recorded run, or from a read that found no test for a rule everybody assumed.

What the state means
--------------------

``status`` is ``tested`` or ``open``, and a third state derives from them:

* **open**: accepted and not built yet. It comes out beside **untested**, not in
  a list of its own. A requirement nobody has implemented and one that could
  silently regress are the same kind of thing.

* **untested**: built, and ``testedBy`` names no test. This state never appears
  in the front matter. An entry may not claim it of itself, and it is what a
  claim of ``tested`` turns out to be. It is the honest answer for a requirement
  no test can check. ``bin/cli unresolved:list`` shows it.

* **tested**: built, and the tests it names check it. The tests name themselves.
  A test has ``#[Requirement]``, and ``bin/cli requirements:cover`` writes
  ``testedBy`` from it. So the state follows the tests, not a list somebody
  keeps.

The three states are the ``RequirementState`` enum.
``bin/cli requirements:check`` cannot fail on **open** or **untested**, because
both are legitimate. :doc:`bin/cli unresolved:list <index>` reads them out
instead, together with the decision about each.

That decision is a todo that names the id, or a ``judged:`` date. The date says
that a session read the entry and left it as it is, see
:ref:`judging one <judging-a-requirement>`. Nothing in ``requirements/`` reaches
the order of the work on its own. That listing is the only link between the two.
