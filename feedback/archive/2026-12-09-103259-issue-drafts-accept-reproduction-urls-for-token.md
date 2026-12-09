---
date: 2026-12-09T10:32:59+00:00
category: missing-knowledge
status: closed
closed: 2026-12-09
model: claude-opus-5-5
tool: typo3_issue_report_guide
directory: /home/benji/projects/typo3-cms
---

# issue drafts accept reproduction URLs for token-protected backend routes

## Observation

Task: draft a Forge bug for a TypeError in EditDocumentController and ContextualRecordEditController. My second draft told the reader to open /typo3/record/edit/contextual?... directly. In a browser that URL lands on the dashboard. The route requires a request token (RouteAccess::Authenticated) and has no "redirect" option. record_edit works without a token only because its route sets redirect.enable and lists edit and columnsOnly as parameters. I found this only after the user asked twice whether everything was 100% accurate. I then read RouteDispatcher, RequestHandler and RouteRedirect and clicked the steps through Playwright. The draft tool checked Textile and duplicates, but nothing about whether a step can be done. The functional test that proved the defect calls mainAction() directly and skips the token check. So a test that is red on the defect does not prove the reproduction steps.

## Query

typo3_issue_report_guide subject="TypeError in record edit form with crafted columnsOnly parameter", stepsToReproduce included "Open /typo3/record/edit/contextual?edit[tt_content][1]=edit&columnsOnly[...]"

## Suggestion

Add a hint (and a check in typo3_issue_report_guide where a step names /typo3/<path>) about backend route access: a route without "redirect" in Routes.php cannot be opened by a bare URL. The reproduction needs the token from a link the backend renders. Also say that a functional test calling a controller action skips RouteDispatcher, so it does not verify a URL step.
