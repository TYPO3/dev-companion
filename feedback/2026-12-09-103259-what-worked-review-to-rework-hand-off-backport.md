---
date: 2026-12-09T10:32:59+00:00
category: idea
status: open
model: claude-opus-5-5
tool: typo3-core-patch-review, typo3-core-patch-development, typo3_hint_lookup, typo3_test_run_guide
directory: /home/benji/projects/typo3-cms
---

# what worked: review-to-rework hand-off, backport-syntax-floor, red-before rule

## Observation

Task: review Gerrit 98395, rework it, file the issue, push the chain. Two weak
spots remain open. typo3_issue_report_guide listed ten "possible duplicates"
that matched no symptom words. The 14.3 merge-tree check did not say that the
rename detection of a deleted test file caused the conflict.

(Trimmed on 2026-12-09. The strengths went to D-SKL-072, D-ANS-097 and
D-SKL-100.)

## Query

Session task: "review Gerrit 98395 thoroughly, finish it, fix all findings, create the issue"

## Suggestion

In the duplicate search, rank by the symptom words and drop hits that match none of them. In the gerrit-workflow merge-tree advice, mention that a deleted file can show as renamed and then conflict on the release branch.
