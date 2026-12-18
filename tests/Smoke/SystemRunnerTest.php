<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Smoke;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\DevCompanion\Process\SystemRunner;

/**
 * The real runner against a real child, because what a signal does to one is
 * what no double shows.
 */
final class SystemRunnerTest extends TestCase
{
    /**
     * `exec` keeps the ignored signal, so the child is one process that only
     * SIGKILL ends.
     */
    #[Test]
    public function aChildThatIgnoresTheStopSignalEndsAtTheTimeout(): void
    {
        $started = microtime(true);
        $result = (new SystemRunner())->run(['sh', '-c', 'trap "" TERM; exec sleep 20'], null, 1);

        self::assertFalse($result['ok']);
        self::assertSame('timed out after 1 seconds', $result['error']);
        self::assertLessThan(10, microtime(true) - $started);
    }
}
