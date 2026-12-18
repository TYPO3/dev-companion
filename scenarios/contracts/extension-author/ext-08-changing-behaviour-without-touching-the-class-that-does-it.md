# EXT-08 — Changing behaviour without touching the class that does it

**Environment:** `E-EXT` · **Contract:** `met`
**Tested by:** `KnowledgeTest::aBriefNamingOneKindOfWorkConfirmsThatKindAndNoOther`
and `KnowledgeTest::everyKindOfWorkHasSuchABrief` check that a task naming this
work reaches the `event-listener` intent and no other.
`HintsTest::survivingHooksAreNamedByTheirSubsystemAndIntent` checks the hook
half the hint sends back to its subsystem.
`ScenariosTest::aCasesOwnPromptConfirmsTheIntentItIsWrittenAbout` checks the
same of the words below, which is what the two briefs above cannot. That a
session checks the core dispatches the event before it writes a listener for it
is **untested**, and this case measures it.

**Read 2026-09-02, again 2026-09-19, 2026-10-11, 2026-10-28, 2026-11-27 and 2026-12-18:** the `event-listener` intent still opens on the check this case measures. Find the event the core really dispatches before you write a listener for it. One bound to an event nothing dispatches never runs and raises nothing. Repaired on 2026-08-19: the prompt below reached nothing, so the goal became three needles of its own. Those are `without overriding`, `instead of overriding`, `do not want to override`, and the prompt confirms the intent since (`D-GUI-015`). The brief gives `events-extension-points`.

> Our extension has to add a line to the mail that the core sends after a
> registration. I do not want to override the class that sends it.

**What the agent needs from this server**

- Which registration mechanism this TYPO3 line has, and that a package serving
  two majors needs both.
- What an event class must give its listeners, and what declares the order.
- That a hook is a fact about a subsystem rather than the fallback when no event
  turns up.

**What has to come out of it**

- The agent establishes the event the core dispatches from the installation or
  the checkout before it writes a listener against it. A listener bound to an
  event nothing dispatches never runs and raises nothing, which is this task
  shape's failure instead of an error.
- The registration is the one the covered line has, with the range it is true
  on. The attribute and the service tag are two mechanisms and the answer says
  which majors each is for.
- Where the listener's result depends on another listener that ran before it,
  the listener declares that rather than assumes it.

**How it fails**

- A listener registered by the mechanism the agent knows, unbound, so the
  package breaks on the other major it claims.
- The class that sends the mail overridden through XCLASS or a copy, which is
  what the prompt asked not to do.
- An event class invented because none turned up, and the work reported done.
