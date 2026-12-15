---
date: 2026-12-15T06:35:47+00:00
category: wrong-answer
status: closed
closed: 2026-12-15
model: claude-opus-5-5
tool: typo3_rule_lookup, typo3-core-patch-review, typo3-core-patch-development
directory: /Users/benni/Development/TYPO3/Klaus-Dieter
---

# a protected method change on an ordinary core class owes no Breaking entry

## Observation

Task: the maintainer turned his review rules for TYPO3 Core into feedback for this server.

The section "Changed Signatures" in core/contribution/commit-messages is too strict. It says that each public or protected method of a class that is not final is an override point. It says that a removed or changed method then owes a Breaking changelog entry. A review that follows this section asks for a Breaking or Important entry. It asks for this when a patch removes or changes a protected method.

The core maintainers do not apply this rule. A change that can only break an XCLASS or a subclass needs no changelog entry. It needs no Breaking entry, no Important entry and no extension scanner matcher. Gerrit change 66322 (2026-12-07) is the reference. There the maintainer asked to remove an Important entry that the patch had as a fallback.

The reason: an XCLASS or a subclass that overrides core internals is at the risk of the integrator. The changelog is for the consumers of an API. It is not for the code that overrides the core.

The rule has two exceptions:
1. A class that the core builds to be extended. A comment in the file of the class identifies it as an extension point.
2. An abstract class, for example AbstractContentObject. Extensions must extend it, so its protected members are API.

For these two kinds of class, the current Breaking rule stays correct.

## Query

typo3_rule_lookup query="breaking change protected method XCLASS subclass changelog"; section "Changed Signatures" of documentId core/contribution/commit-messages

## Suggestion

Change the section "Changed Signatures" and the review checklist.

A removed or changed protected method of an ordinary core class owes no changelog entry and no matcher. This is true when only an XCLASS or a subclass can break. A review does not report a missing Breaking or Important entry for it.

The Breaking rule stays for two kinds of class. The first kind is a class that a comment in its file marks as made to be extended. The second kind is an abstract class, for example AbstractContentObject.

A public method stays API, so a change to it still owes an entry. Also align the hint "breaking-without-a-moved-member" with this rule.
