---
id: D-ANS-215
title: The process that serves many callers limits their calls
date: 2026-12-18
status: open
coveredBy: []
---

# D-ANS-215 — The process that serves many callers limits their calls

**This package limits no tool call. Over stdio it serves one client, and an
endpoint that serves many callers sets the limit in front of it.**

The specification says that a server MUST rate limit tool invocations. This
package does not do that, and nothing said so until this entry.

## Evidence

- **Read on 2026-12-18**: the tools page of the specification at 2026-07-28. It
  lists "Rate limit tool invocations" under **Security Considerations**, as a
  MUST, and names no number and no transport.
- No class below `src/` counts or delays a call, and mcp/sdk v0.10 gives a
  refused call no code of its own.
- A client starts the stdio server as its own subprocess, with the rights of the
  person who runs it. A loop of calls loads that machine alone.
- Some calls read public TYPO3 services. `D-ANS-049` caches what Forge and
  Gerrit answered for a short time, and reads a miss again every time.

## Decided

- The maintainer chose on 2026-12-18 to add no limit to this package. A limit
  needs to know who calls, and the package does not know that.
- An endpoint over HTTP knows its callers by their key or their address. So the
  limit belongs there, before the call reaches `Server\Factory`. This package
  does not check that an endpoint has one.
- `coveredBy: []`. No test here can check a limit that another repository sets.

## Assumed

- That a client stops a model that calls in a loop, or that the person does.
  Nobody has measured that.

## Wrong if

- A TYPO3 service refuses or throttles the reads of one local session. Then the
  package needs a limit on what it reads outside this process.
- An endpoint runs for callers it does not know and has no limit. Then this
  entry named a place that nobody filled.
