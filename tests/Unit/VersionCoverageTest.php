<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Unit;

use Mcp\Server\ClientGateway;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use TYPO3\DevCompanion\Knowledge\Versions;
use TYPO3\DevCompanion\Sdk\ToolHandler;
use TYPO3\DevCompanion\Tests\Support\Decision;
use TYPO3\DevCompanion\Tool\ChangelogLookup;

/**
 * Sessions on TYPO3 10.4 got statements true on every covered major, and
 * nothing said that 10 is not one of them — `D-ANS-208`.
 */
#[Decision('D-ANS-208')]
final class VersionCoverageTest extends TestCase
{
    #[TestWith(['10.4', true])]
    #[TestWith(['11', true])]
    #[TestWith(['99', true])]
    #[TestWith(['12.4', false])]
    #[TestWith(['14', false])]
    #[Test]
    public function anAnswerSaysWhereTheTargetIsOutsideTheCoveredMajors(string $target, bool $outside): void
    {
        $result = (new ToolHandler('typo3_hint_lookup'))->execute(
            ['ids' => ['sitepackage-initial-content'], 'targetVersion' => $target],
            self::createStub(ClientGateway::class),
        );
        self::assertIsArray($result->structuredContent);
        $owed = implode("\n", $result->structuredContent['owed'] ?? []);

        $notice = sprintf('TYPO3 %d is outside the majors this server covers', (int) $target);
        $outside
            ? self::assertStringContainsString($notice, $owed)
            : self::assertStringNotContainsString('is outside the majors this server covers', $owed);
    }

    #[Test]
    public function aChangelogMissNamesWhereTheOlderMajorsAre(): void
    {
        $oldest = Versions::covered()[0]['major'];
        $method = new \ReflectionMethod(ChangelogLookup::class, 'olderMajors');

        $sentence = (string) $method->invoke(null);

        self::assertStringContainsString(sprintf('A term a major before %d changed has no entry in this answer', $oldest), $sentence);
        self::assertStringContainsString('typo3/sysext/core/Documentation/Changelog/', $sentence);
    }
}
