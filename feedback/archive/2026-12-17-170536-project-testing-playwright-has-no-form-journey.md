---
date: 2026-12-17T17:05:36+00:00
category: missing-knowledge
status: closed
closed: 2026-12-17
source: dev-companion-cloud#77
model: claude-fable-5-2
tool: typo3_rule_lookup, typo3_hint_lookup
---

# project/testing/playwright has no form journey for an ext:form form

## Observation

Task: Playwright coverage for a frontend page and its ext:form form on TYPO3 14.3. The guide gives a frontend page template and backend locators, but nothing for a form, the most common thing a site suite asserts. Three form specs failed first on properties of the framework: a required field's label is "Name *", so getByLabel('Name', {exact: true}) matches nothing; the form renders with novalidate, so the browser's own required-field check never fires; the action URL and fragment after submit differ from the page URL.

## Query

typo3_rule_lookup documentId=project/testing/playwright

## Suggestion

Add a form-journey section or a hint: label names with the required marker, novalidate and server-side validation, the URL and fragment after submit and after the Redirect finisher, role=alert and aria-invalid on errors, and the honeypot field.
