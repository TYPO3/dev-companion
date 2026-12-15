---
date: 2026-12-15T12:04:07+00:00
category: wrong-answer
status: closed
closed: 2026-12-15
model: claude-opus-5-5
tool: typo3_hint_lookup, typo3-core-patch-development
directory: /Users/benni/Development/TYPO3/Klaus-Dieter
---

# typed class constants are a second PHP 8.3 form that main writes and 14.3 cannot parse

## Observation

Task: the maintainer turned his review rules for TYPO3 Core into feedback for this server.

The hint backport-syntax-floor says that new X()->method() is "the one such form the core writes today". That is not correct. Main also writes typed class constants, for example "private const float MINIMAL_PERCENT_OF_FREE_MEMORY = 0.30;" in adminpanel MemoryUtility. Typed class constants need PHP 8.3. The 14.3 branch requires PHP ^8.2 and runs its jobs on PHP 8.2.

Measured on 2026-12-15: git grep -E 'const (array|string|int|bool|float) [A-Za-z_]+ ?=' over typo3/sysext finds 706 lines on origin/main and 0 lines on origin/14.3.

A cherry-pick from main to 14.3 takes such a constant with it. On PHP 8.2, the constant is a parse error, and the PHPUnit run stops. Gerrit change 98406 (2026-12-07) had this failure.

A second point: the hint says that "(new X())->method()" is not a stable form, because -s cgl removes the parentheses. That is true on main only. Build/php-cs-fixer/config.php on 14.3 does not enable new_expression_parentheses. So in a backport commit on 14.3, the parentheses stay.

## Query

typo3_hint_lookup task="backport to release branch PHP syntax minimum version tests that exist only on main", hint id backport-syntax-floor

## Suggestion

In backport-syntax-floor, name typed class constants beside new X()->method(). The fix on the older line is a constant without its type.

Do not call one form "the one such form". Tell the session to run lintPhp and the suites with -p at the floor of the oldest branch in the trailer.

Say that the parentheses problem applies to a patch written on main for both lines. A backport commit on 14.3 can keep "(new X())->method()", because the cgl config of 14.3 does not remove the parentheses.
