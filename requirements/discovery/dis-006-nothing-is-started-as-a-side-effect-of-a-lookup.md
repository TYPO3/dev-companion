---
id: R-DIS-006
title: 'Nothing is started as a side effect of a lookup'
status: tested
testedBy:
  - Typo3CliTest::aDdevProjectThatIsNotRunningIsReported
---

# R-DIS-006 — Nothing is started as a side effect of a lookup

**A lookup starts nothing on the caller's machine as a side effect; it reports a
stopped DDEV project with the command that would fix it.**
