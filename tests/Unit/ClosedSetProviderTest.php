<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\DevCompanion\Sdk\ClosedSetProvider;

final class ClosedSetProviderTest extends TestCase
{
    /** @param array<int, string> $expected */
    #[DataProvider('typedValues')]
    #[Test]
    public function aValueIsCompletedInAnyCase(string $typed, array $expected): void
    {
        $provider = new ClosedSetProvider(['BUGFIX', 'TASK', 'core']);

        self::assertSame($expected, $provider->getCompletions($typed));
    }

    /** @return iterable<string, array{string, array<int, string>}> */
    public static function typedValues(): iterable
    {
        yield 'nothing typed' => ['', ['BUGFIX', 'TASK', 'core']];
        yield 'lower case for an upper-case value' => ['ta', ['TASK']];
        yield 'upper case for a lower-case value' => ['CO', ['core']];
        yield 'the case of the value' => ['BUG', ['BUGFIX']];
        yield 'a value outside the set' => ['x', []];
    }
}
