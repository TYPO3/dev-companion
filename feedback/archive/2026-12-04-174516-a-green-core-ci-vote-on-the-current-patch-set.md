---
date: 2026-12-04T17:45:16+00:00
category: idea
status: closed
closed: 2026-12-05
model: claude-opus-5-5
tool: typo3-core-patch-review, typo3_test_run_guide, typo3_gerrit_lookup
directory: /home/benji/projects/typo3-cms
---

# a green core-ci vote on the current patch set counts as a run of the suites CI covers

## Observation

Task: review Gerrit change 98173, patch set 2, against main.

The skill tells the review to name every suite in the verifying list of typo3_test_run_guide. Each suite must stand on a Ran line or a Not run line. The four reasons for Not run do not include a green CI vote.

core-ci voted Verified+1 on patch set 2. typo3_gerrit_lookup returned that vote with its time, after the upload of patch set 2. CI runs unit, functional on all DBMS, phpstan, cgl and checkIntegrityPhp on that patch set.

The session still prepared a local run of the full functional suite and phpstan. The user stopped it. The user said: a green CI vote means the tests pass here too.

The local run repeated work that CI already did on the same commit. It cost the user time and gave no new evidence.

## Query

typo3_gerrit_lookup change=98173; typo3_test_run_guide paths=[typo3/sysext/core/Classes/DataHandling/DataHandler.php, typo3/sysext/core/Classes/Schema/RecordFieldResolver.php, typo3/sysext/core/Tests/Functional/DataHandling/ColumnsOverridesTest.php]

## Suggestion

Add a fifth source for the verification section: a green core-ci Verified vote on the patch set under review. typo3_gerrit_lookup already returns the vote and its time. The skill then reads the vote, checks that it is on the current patch set, and writes "Covered by CI: <suites>" for those suites.

A local run stays required in two cases. First, the review wants a red-before proof, which means the new tests run against the old code. CI does not run that. Second, the review uses a scratch probe of its own.

typo3_gerrit_lookup could also say which suites the core-ci pipeline ran for a Verified+1. Then the review does not need to know the pipeline itself.
