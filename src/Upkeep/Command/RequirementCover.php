<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Upkeep\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\DevCompanion\Upkeep\Entry;
use TYPO3\DevCompanion\Upkeep\Requirements;
use TYPO3\DevCompanion\Upkeep\Sources;
use TYPO3\DevCompanion\Upkeep\Voice;

/**
 * Writes each entry's `testedBy` from the `#[Requirement]` attributes the tests
 * declare.
 *
 * The same one-way generation `decisions:cover` does, for the corpus that says
 * what must be true — `D-DOC-049`. What stays in the `## Tested by` section is
 * what is not a test. A `bin/cli` command, a clause that says what one of them
 * checks, a half no test checks.
 */
#[AsCommand(
    name: 'requirements:cover',
    description: 'write testedBy in each entry from the #[Requirement] attributes the tests declare',
)]
final class RequirementCover
{
    public function __invoke(OutputInterface $output): int
    {
        $testNames = Sources::testNames('Requirement');
        $written = 0;
        foreach (Requirements::files() as $path) {
            $contents = (string) file_get_contents($path);
            $covered = Entry::withNames($contents, 'testedBy', $testNames[Requirements::read($path)['id']] ?? []);
            if ($covered === $contents) {
                continue;
            }
            file_put_contents($path, $covered);
            Voice::row($output, basename(dirname($path)) . '/' . basename($path));
            $written++;
        }

        Voice::ok($output, sprintf(
            '%d entries rewritten, %d with %d tests in all',
            $written,
            count($testNames),
            array_sum(array_map(count(...), $testNames)),
        ));

        return 0;
    }
}
