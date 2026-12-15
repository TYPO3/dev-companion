---
date: 2026-12-15T12:06:35+00:00
category: missing-knowledge
status: closed
closed: 2026-12-15
model: claude-opus-5-5
tool: typo3_hint_lookup, typo3-core-patch-review, typo3-core-patch-development
directory: /Users/benni/Development/TYPO3/Klaus-Dieter
---

# a service class keeps no state between calls

## Observation

Task: the maintainer turned his review rules for TYPO3 Core into feedback for this server.

No hint states the code style rule "no state in service classes". The hint dependency-injection says how to wire a service. It does not say what a service may keep in its properties. typo3_hint_lookup with the task "stateless service class no instance state runtime cache shared service side effects" returned only the hint caching, with a coverage of 0.19.

So a session writes a property that collects state during one run. Examples are collected messages, counters and buffers per operation. Gerrit change 97649 (2026-12-14) did this. It collected the flash messages of a file deletion in two protected array properties of ExtendedFileUtility. The maintainer wrote in the review: "In general I do not want to keep state here."

The core code style:
1. A class that acts as a service keeps no state. Its properties hold only its injected dependencies and its configuration.
2. A cache for a computed value goes into the runtime cache. The service gets it through injection: #[Autowire(service: 'cache.runtime')]. The core already does this in 42 places, for example DataMapFactory.
3. State of one run goes into a worker object, a context object or a result object. The caller creates it and hands it into each call. Or the service returns it. So the service cannot cause a side effect on a later call.
4. The reason: a service without state can be a shared service. The container then creates it once. This is the goal, so the core can use shared services as much as possible.

Classes such as DataHandler and ExtendedFileUtility keep state today. That is legacy. A new patch does not add more of it.

## Query

typo3_hint_lookup task="stateless service class no instance state runtime cache shared service side effects" (only hint caching matched, coverage 0.19); hint dependency-injection

## Suggestion

Add a hint for the state of a service class, and use it in typo3-core-patch-review.

A service class keeps no state between calls. A value computed once goes into the injected runtime cache: #[Autowire(service: 'cache.runtime')]. The state of one operation goes into an object that the caller hands in, or that the service returns.

A review reports a new property that collects state during a run. It proposes an object that the caller hands in or the service returns. Existing stateful classes such as DataHandler are legacy, not a precedent.

Name the reason: a service without state can be a shared service.
