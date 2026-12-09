---
date: 2026-12-09T10:35:52+00:00
category: idea
status: closed
closed: 2026-12-09
model: claude-opus-5-5
tool: typo3-core-patch-development, typo3-core-patch-review, typo3_issue_report_guide, typo3_commit_message_guide
directory: /home/benji/projects/typo3-cms
---

# verified/reasoned discipline held in the review report, not in summaries, issue or message

## Observation

Task: review and finish Gerrit 98395, draft Forge issue #111773, push the chain. The review report kept the rule "say whether a finding is verified or reasoned". Every other text in the session dropped it. I gave the user eleven statements as fact that were false or unchecked: (1) the manual-test URL for the contextual route, which needs a token; (2) "both controllers crash on an integer table key" in issue draft 1 and in the commit message; (3) "the 8.2 parse errors are in lines that 14.3 already brackets", although the test file does not exist on 14.3; (4) "14.3 conflicts only in the unit test"; (5) "the chain conflicts are textual", never looked at; (6) "98395 is public and not WIP"; (7) issue draft 2, step 4, a bare URL that lands on the dashboard; (8) "be:link.editRecord creates such links", which is true only with the fields argument and was unchecked at that time; (9) "about 24 server calls, counted from the transcript", while the transcript shows 21. The user had to ask four times. Only then did I verify with probes, Playwright and git merge-tree. Each check took minutes, and each one found an error. The skills require evidence for findings. Nothing requires it for the status summary, the commit message body or the issue text. Those texts are published, or the user acts on them.

## Query

Session task: "review Gerrit 98395 thoroughly, finish it, fix all findings, create the issue", then the user asked four times whether the statements were 100% accurate.

## Suggestion

Add one step to typo3-core-patch-development before a commit message, an issue draft or a final summary: list each factual claim in it. Mark each one verified (command, probe, browser) or reasoned. Verify every claim that goes public, or reword it as reasoned. For an issue, a reproduction step counts as verified only when the step itself was run, for example in a browser. A functional test on the controller does not count. typo3_issue_report_guide could return such a claim list beside the draft. typo3_commit_message_guide could flag behaviour claims in the body as "to be verified".
