---
date: 2026-12-15T11:41:09+00:00
category: missing-knowledge
status: closed
closed: 2026-12-15
model: claude-opus-5-5
tool: typo3_rule_lookup, typo3_hint_lookup, typo3-core-patch-review, typo3-core-patch-development
directory: /Users/benni/Development/TYPO3/Klaus-Dieter
---

# a changed constructor of a DI-wired service class is not breaking

## Observation

Task: the maintainer turned his review rules for TYPO3 Core into feedback for this server.

No rule or hint says what a changed constructor of a service class needs. typo3_rule_lookup "constructor change dependency injection breaking changelog" matched only a runTests.sh section. The hint dependency-injection says nothing about a changelog entry.

The section "Changed Signatures" in core/contribution/commit-messages fills the gap in the wrong direction. It says that each changed method of a class that is not final owes a Breaking entry. A session applies this to __construct. Then it asks for a Breaking entry and a [!!!] prefix for a new constructor dependency.

The core maintainers do not apply the rule to a constructor of a service class. The container wires a service class through dependency injection. No extension calls its constructor. So a changed constructor dependency needs no changelog entry and no [!!!]. Gerrit change 95027 (2026-11-23) is the reference. There the maintainer wrote: "a change in DI does not justify a RST". The change gave EmailFinisher a MailerFactory in place of a MailerInterface.

The reason in PHP: PHP does not check a constructor signature against the parent class. A subclass with an old constructor does not fatal. The fatal from "Changed Signatures" does not apply to __construct. One exception exists: a constructor that an interface or an abstract method declares.

The rule has limits:
1. It applies to service classes only. It does not apply to a DTO, a value object or an event. Extension code creates those with new.
2. It does not apply to a service class that extensions often extend. EmailFinisher is an example. There a changed constructor breaks the subclasses, and the maintainers kept the old constructor compatible in 95027.

## Query

typo3_rule_lookup query="constructor change dependency injection breaking changelog"; typo3_hint_lookup ids=["dependency-injection","breaking-without-a-moved-member"]; section "Changed Signatures" of documentId core/contribution/commit-messages

## Suggestion

Add a statement to "Changed Signatures" and to the hint dependency-injection.

A changed constructor of a service class that the container wires needs no changelog entry and no [!!!]. This includes an added, a removed and a replaced dependency. A review does not report a missing Breaking entry for it.

The statement does not apply to a DTO, a value object or an event, because code creates those with new. It does not apply to a service class that extensions often extend, for example a form finisher. There the patch keeps the old constructor compatible, or it owes a Breaking entry.

Say also that PHP does not check a constructor against the parent. Only a constructor in an interface or an abstract constructor makes a subclass fatal.
