<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Upkeep;

/**
 * Whether a requirement stands in the code, and whether a test checks it.
 *
 * Two of the three stand in the front matter and the third derives, which is
 * why this is not simply the `status` field. A requirement that says it is
 * `tested` and names no test has no test. None of the three is an error,
 * because whether an entry is worth the work is a judgement, `D-FBK-001`.
 */
enum RequirementState: string
{
    /** Written down and not built. */
    case Open = 'open';

    /** Built, and nothing would catch it when it goes wrong. */
    case Untested = 'untested';

    /** Built, and the tests it names check it. */
    case Tested = 'tested';

    /**
     * The states the front matter may carry. `untested` is never one of
     * them. It is what a claim of `tested` turns out to be when the entry names
     * no test. An entry may not claim it of itself.
     *
     * @return array<int, self>
     */
    public static function written(): array
    {
        return [self::Open, self::Tested];
    }

    /**
     * @return array<int, string>
     */
    public static function writtenValues(): array
    {
        return array_map(static fn(self $state): string => $state->value, self::written());
    }

    /** Whether something would fail if the sentence stopped to be true. */
    public function isTested(): bool
    {
        return $this === self::Tested;
    }
}
