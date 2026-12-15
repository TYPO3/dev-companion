---
date: 2026-12-15T11:41:09+00:00
category: missing-knowledge
status: closed
closed: 2026-12-15
model: claude-opus-5-5
tool: typo3_hint_lookup, typo3-core-patch-review, typo3-core-patch-development
directory: /Users/benni/Development/TYPO3/Klaus-Dieter
---

# an interface never declares a constructor, and no abstract class implements a whole interface

## Observation

Task: the maintainer turned his review rules for TYPO3 Core into feedback for this server.

No hint says how to design an interface in the core. A review does not find two patterns that the core maintainer forbids.

Pattern 1: an interface that declares __construct. The maintainer says: never do this. An interface describes what a caller uses. The constructor is how the container or a factory builds an object. In an interface, the constructor locks every implementation to one signature. PHP then checks the constructor of each implementation, so an extension implementation fatals when the core changes the signature. Also, dependency injection cannot give an implementation the dependencies it needs.

Examples that exist in the core checkout today:
- core/Classes/Pagination/PaginationInterface.php: __construct(PaginatorInterface $paginator)
- core/Classes/Locking/LockingStrategyInterface.php: __construct($subject)
- core/Classes/Resource/OnlineMedia/Helpers/OnlineMediaHelperInterface.php: __construct($extension)
- core/Classes/Error/ErrorHandlerInterface.php and ExceptionHandlerInterface.php
- install/Classes/FolderStructure/NodeInterface.php and StructureFacadeInterface.php
- form ConverterInterface, ValidatorInterface and ExtractorInterface below Domain/Configuration

Pattern 2: an interface together with an abstract class that implements all methods of the interface. The maintainer calls this bad too. Each extension then extends the abstract class and not the interface. The abstract class becomes the real API, and its protected members become API as well. The interface does not separate anything any more. Examples to check: AbstractOnlineMediaHelper with OnlineMediaHelperInterface, AbstractPaginator with PaginatorInterface.

## Query

typo3_hint_lookup ids=["dependency-injection","breaking-without-a-moved-member"]; no hint covers interface design

## Suggestion

Add a hint for a new or a changed interface in the core, and use it in typo3-core-patch-review.

1. An interface never declares __construct. A review reports a new one as a blocker. To remove an existing one is a breaking change, so it goes to main with a Breaking entry.
2. Do not add an abstract class that implements all methods of an interface. Put shared code in a trait or a service that the implementation receives. A review reports a new one.
3. Existing cases in the core are technical debt. A patch does not copy them as a precedent.
