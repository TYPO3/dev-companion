---
id: D-GUI-038
title: An issue draft warns on a step that opens a backend route by URL
date: 2026-12-09
status: open
coveredBy:
  - IssueReportTest::aStepThatOpensABackendRouteByItsUrlIsACheck
---

# D-GUI-038 — An issue draft warns on a step that opens a backend route by URL

**`typo3_issue_report_guide` answers the check `backend-url-step` where the
description names a backend path below `/typo3/` other than a module.** A
session drafted a Forge bug whose step opened `/typo3/record/edit/contextual`
by hand. That URL lands on the dashboard.

## Evidence

- `feedback/2026-12-09-103259-issue-drafts-accept-reproduction-urls-for-token`
  reports the draft. The session found the fault only after the user asked twice
  whether the report was accurate, and then clicked the steps through
  Playwright.
- Read on 2026-12-09 in the checkouts of 12.4, 13.4, 14.3 and `main`.
  `RequestHandler::handle()` sends a request without a token to the login, with
  the route as the redirect. `RouteRedirect::resolve()` then lets a module
  through, and a route only where its `redirect` option has `enable` true. It
  drops every parameter the option does not list.
- `record_edit` sets `redirect.enable` on all four lines. The route
  `record_edit_contextual` exists on 14.3 and `main` and sets nothing.
- `RouteDispatcher::assertRequestToken()` is where the token check runs. A
  functional test that calls `mainAction()` does not pass through it.
- `bin/cli hints:probe "reproduction steps backend route URL request token redirect issue report"`
  matched nothing.

## Decided

- Step 1a, the knowledge is absent. `knowledge/documents/core/contribution/reporting-an-issue.md`
  now says it under "Steps to reproduce", where the guide's draft takes its
  headings from.
- A check as well, because the draft is where the step is written. The check
  reads the path alone and cannot read the route's options from here. So it is
  a warning that tells the caller to check the route or to name the link. A
  module path and the login do not trigger it.

## Assumed

- That a step with a backend URL is rare enough that a warning on the modules'
  neighbours costs less than a wrong report.

## Wrong if

- A session reports the warning on a route that a bare URL opens. Then the
  check needs the route's options, which only the installation has.
- A report still goes out with a URL step that cannot be done, and the draft
  had the warning. Then the wording does not take.
