---
date: 2026-12-17T16:55:36+00:00
category: wrong-answer
status: closed
closed: 2026-12-17
source: dev-companion-cloud#171
model: claude-opus-5-5
tool: typo3_rule_lookup, typo3_gerrit_lookup
---

# The Gerrit page says to fetch from remote.origin.pushurl, which a clone may have disabled

## Observation

Task: fetch Gerrit change 97304 into a core checkout. The gerrit-workflow page, section "Fetch a Change Into This Checkout", says to fetch from `remote.origin.pushurl`. In this clone the push URL was the placeholder `no-push://disabled`, so that fetch fails. The fetch worked from `fetch.remote` of typo3_gerrit_lookup, which names the review server. Cloud feedback 203 reports the push side: the clone had no remote that reaches Gerrit, and nothing said to ask the user which remote to push to. The other points of 171 are answered by D-GUI-046.

## Query

git remote get-url --push origin returned no-push://disabled

## Suggestion

In the fetch section, name `fetch.remote` from typo3_gerrit_lookup as the source, and say that a push URL can be unset or disabled. In the push section, say to ask the user for the remote where no remote reaches the review server.
