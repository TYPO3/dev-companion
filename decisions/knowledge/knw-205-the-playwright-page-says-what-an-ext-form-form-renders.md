---
id: D-KNW-205
title: The Playwright page says what an ext:form form renders
date: 2026-12-17
status: open
coveredBy:
  - KnowledgeTest::aFormSpecFindsWhatExtFormRenders
---

# D-KNW-205 — The Playwright page says what an ext:form form renders

**`project/testing/playwright` has a form spec and a section on the five
properties of ext:form a spec depends on.**

## Evidence

A session wrote Playwright specs for an ext:form form on 14.3. Three specs
failed first on properties of the framework, and the page said nothing on a
form. A read of `typo3/sysext/form` on 12.4, 13.4 and 14.3 on 2026-12-17 found:

- `Partials/Field/Required` appends `<span>*</span>` to the label of a required
  field.
- The form editor writes `fluidAdditionalAttributes.required` for a required
  field. No core template sets `novalidate`.
- `Partials/Field/Field` puts the errors into a `<span role="alert">`.
- `Templates/Form` gives the form `section="{form.identifier}"`. The Redirect
  finisher answers with 303 and its own `fragment` option.
- The honeypot is a text field with `aria-hidden`, `tabindex="-1"` and an
  off-screen style. Its Empty validator sends a filled form back.

`aria-invalid` and `aria-describedby` are on the field in 14.3 and absent in
13.4, so that section has its own bound.

## Decided

- The page has a `form.spec.ts` with a spec of the server's validation and a
  spec of the confirmation.
- The feedback said the form renders with `novalidate`. The core templates do
  not, so the page says to set it in the spec instead.

## Assumed

- A site form uses the core's frontend templates or a copy that keeps these
  properties.

## Wrong if

- A form spec on a site with the core templates still fails first on one of the
  five properties.
- A later major moves the required mark out of the label.
