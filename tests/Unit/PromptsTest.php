<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Unit;

use Mcp\Schema\JsonRpc\Error;
use Mcp\Server\Exception\RegistryException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\DevCompanion\Sdk\Prompts;
use TYPO3\DevCompanion\Tests\Support\Requirement;

final class PromptsTest extends TestCase
{
    #[DataProvider('refusedArguments')]
    #[Requirement('R-GUI-005')]
    #[Test]
    public function anArgumentTheGuideRefusesIsInvalidParams(
        string $argument,
        string $summary,
        string $keyword,
        string $workflow,
    ): void {
        $this->expectException(RegistryException::class);
        $this->expectExceptionCode(Error::INVALID_PARAMS);
        $this->expectExceptionMessage('`' . $argument . '`');

        Prompts::commitMessage($summary, $keyword, $workflow);
    }

    /** @return iterable<string, array{string, string, string, string}> */
    public static function refusedArguments(): iterable
    {
        yield 'an empty summary' => ['summary', '', 'TASK', 'core'];
        yield 'a summary of spaces' => ['summary', '   ', 'TASK', 'core'];
        yield 'an unknown keyword' => ['keyword', 'Explain it', 'NOPE', 'core'];
        yield 'an unknown workflow' => ['workflow', 'Explain it', 'TASK', 'nope'];
    }
}
