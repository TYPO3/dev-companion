<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Sdk;

use Mcp\Server\Capability\Completion\ProviderInterface;

/**
 * Completes an argument with a closed set, in whatever case a person types it.
 *
 * The SDK's `ListCompletionProvider` compares case, so `b` found no `BUGFIX`.
 */
final readonly class ClosedSetProvider implements ProviderInterface
{
    /** @param array<int, string> $values */
    public function __construct(private array $values) {}

    /** @return array<int, string> */
    public function getCompletions(string $currentValue): array
    {
        return array_values(array_filter(
            $this->values,
            static fn(string $value): bool => str_starts_with(strtolower($value), strtolower($currentValue)),
        ));
    }
}
