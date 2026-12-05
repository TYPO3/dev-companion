---
id: R-GUI-002
title: 'The commit rules are available without the Gerrit trailers'
status: tested
testedBy:
  - ToolContractTest
---

# R-GUI-002 — The commit rules are available without the Gerrit trailers

**The TYPO3 commit message rules are available without the Gerrit trailers.
People use the conventions well outside the core and the trailers not at all.**

This is
[R-AUD-003](../audience/aud-003-commit-conventions-differ-by-audience.md) for
the one guide that has the problem today. Which of the two rule sets the guide
applied is part of the answer, in the text and in the data.

## From

The same feedback.

## Tested by

- the three tests above, and
- `ToolContractTest` for the `workflow` field the output schema now requires.
