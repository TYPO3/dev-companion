<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Sdk;

/**
 * The names mcp/sdk v0.10 gave its classes, for an installation on v0.9.
 *
 * TYPO3 12.4 and 13.4 rule v0.10 out, so both lines are supported —
 * `D-COD-009`. The autoloader runs after Composer's, so on v0.10 nothing
 * reaches it.
 */
final class LegacyNames
{
    private const NAMES = [
        'Mcp\Schema\Exception\InvalidArgumentException' => 'Mcp\Exception\InvalidArgumentException',
        'Mcp\Server\Capability\Attribute\CompletionProvider' => 'Mcp\Capability\Attribute\CompletionProvider',
        'Mcp\Server\Capability\Completion\ProviderInterface' => 'Mcp\Capability\Completion\ProviderInterface',
        'Mcp\Server\Capability\Discovery\SchemaValidator' => 'Mcp\Capability\Discovery\SchemaValidator',
        'Mcp\Server\Capability\Registry\ResourceTemplateReference' => 'Mcp\Capability\Registry\ResourceTemplateReference',
        'Mcp\Server\Exception\RegistryException' => 'Mcp\Exception\RegistryException',
        'Mcp\Server\Exception\ResourceNotFoundException' => 'Mcp\Exception\ResourceNotFoundException',
        'Mcp\Server\Extension\ServerExtensionInterface' => 'Mcp\Schema\Extension\ExtensionInterface',
        'Mcp\Server\Server' => 'Mcp\Server',
    ];

    public static function register(): void
    {
        spl_autoload_register(static function (string $name): void {
            $legacy = self::NAMES[$name] ?? null;
            if ($legacy !== null && (class_exists($legacy) || interface_exists($legacy))) {
                class_alias($legacy, $name);
            }
        });
    }
}
