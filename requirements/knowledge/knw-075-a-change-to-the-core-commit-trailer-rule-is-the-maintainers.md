---
id: R-KNW-075
title: "A change to the core commit trailer rule is the maintainer's"
status: open
restsOn: [D-KNW-167]
testedBy: untested
judged: 2026-08-28
---

# R-KNW-075 — A change to the core commit trailer rule is the maintainer's

**This repository settles which trailers a core commit message contains, and a
session that would change it asks the maintainer first.**

No checkout derives the rule. For four weeks it rested on the opposite of what
the core's own `AGENTS.md` says. Then it agreed with that file, and now it
leaves the sign-off open. No state was readable off the files, because each move
was the maintainer's (`D-KNW-167`).

What follows is that nothing derives the trailer list. It comes out of
`core/contribution/commit-messages` and out of `typo3_commit_message_guide`,
both of which name the same trailers. A session that believes one more is due
brings that to the maintainer rather than to the file.

## From

The maintainer's ruling on 2026-08-24, given in the session that recorded
`feedback/2026-08-24-170208` and worked the queue around it. The commit rules
are to follow strictly, and a change to them is theirs to approve.

Exercised on 2026-08-25, which is what the requirement is for. The maintainer
brought the TYPO3 Association board's statement on GPL and AI-generated code and
reversed the sign-off rule. Two sessions had reported the check as wrong against
the core's `AGENTS.md` and neither could have reached that source (`D-KNW-125`).

Exercised again on 2026-10-07. The maintainer made the sign-off optional, and
the session that recorded it asked for nothing beyond the ruling (`D-KNW-167`).

## Tested by

Nothing guards it. A test can check what the list is, which
`CommitMessageTest::aCoreDraftRefusesTheTrailersTheProjectDoesNotSet` does, and
no test can check that somebody asked before a change.

Read on 2026-08-28 and left as it is. `open` is what "nothing to build" reads as
here. What would make it `tested` is a mechanism and there is none. What keeps
it instead is that it saw use: the reversal of 2026-08-25 came from the
maintainer with a source no session could reach. What would show it wrong is a
session that changes the trailer list without a question. That is the event the
requirement names and nothing here can see.
