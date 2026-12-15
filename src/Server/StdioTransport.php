<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Server;

use Mcp\Server\Authorization\AccessToken;
use Mcp\Server\Transport\StdioTransport as SdkStdioTransport;
use Symfony\Component\Uid\Uuid;

/**
 * The SDK's stdio transport, minus the answer mcp/sdk v0.9 gives to a
 * notification that arrives before the connection has a session.
 *
 * v0.10 answers nothing by itself, so this class goes with the support for
 * v0.9 — `D-ANS-184`, `D-COD-009`. v0.9 has no `$principal` and ignores it.
 */
final class StdioTransport extends SdkStdioTransport
{
    protected function handleMessage(string $payload, ?Uuid $sessionId, ?AccessToken $accessToken = null, ?string $principal = null): void
    {
        $decoded = json_decode($payload, true);
        $isNotification = is_array($decoded) && !array_is_list($decoded)
            && is_string($decoded['method'] ?? null) && !array_key_exists('id', $decoded);

        if ($sessionId === null && $isNotification) {
            return;
        }

        parent::handleMessage($payload, $sessionId, $accessToken, $principal);
    }
}
