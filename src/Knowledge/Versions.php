<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Knowledge;

use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Installation\Project;
use TYPO3\DevCompanion\Paths;

/**
 * The TYPO3 versions this knowledge base covers, and what a statement bound to
 * one of them is worth to a given caller.
 *
 * A convention is not timeless. The one that is current on the development line
 * may not exist on the LTS a site runs. A handover of it anyway produces code
 * that fails at runtime, silently: a translation domain that resolves to
 * nothing, a content column nothing can address. So a statement has the
 * majors it is true for, and the answer either drops it or renders the range
 * beside it.
 *
 * knowledge/versions.json declares the covered versions, and everything that
 * needs the list reads it from there.
 */
final class Versions
{
    /**
     * One comparator of a Composer constraint: an optional operator, a major,
     * and an optional minor that may be a wildcard.
     *
     * Shared by the two reads below so they cannot drift apart on a form. One
     * asks which majors a constraint serves, the other what its lowest version
     * is, and both are the same comparator read to a different depth.
     */
    private const COMPARATOR = '/^(\^|~|>=|<=|>|<|=|v)?\s*v?(\d+)(?:\.(\d+|\*|x))?/i';

    /** The status of a line with long-term support, as `knowledge/versions.json` writes it. */
    public const LTS = 'lts';

    /** What `knowledge/versions.json` calls the line that has no release. */
    public const DEVELOPMENT = 'development';

    /**
     * Never empty. A server that covers no version has no answer to give, and
     * every read that asks for the newest or the oldest would get `false`. The
     * file is where that settles, so the failure is a wrong file rather than an
     * answer built on nothing.
     *
     * @return non-empty-list<array{major: int, branch: string, status: string}>
     */
    public static function covered(): array
    {
        $decoded = json_decode((string) file_get_contents(Paths::knowledgeFile('versions.json')), true);
        if (!is_array($decoded) || !isset($decoded['covers']) || !is_array($decoded['covers']) || $decoded['covers'] === []) {
            throw new \RuntimeException('Invalid versions.json');
        }

        $covered = array_map(static fn(array $entry): array => [
            'major' => (int) $entry['major'],
            'branch' => (string) $entry['branch'],
            'status' => (string) ($entry['status'] ?? ''),
        ], $decoded['covers']);
        usort($covered, static fn(array $a, array $b): int => $a['major'] <=> $b['major']);

        return $covered;
    }

    /**
     * The newest covered line that has a release. `main` is covered too and is
     * the development line, which no installation in use runs. Null where the
     * file covers no released line.
     *
     * @return array{major: int, branch: string, status: string}|null
     */
    public static function newestReleased(): ?array
    {
        $released = array_filter(self::covered(), static fn(array $version): bool => $version['status'] !== self::DEVELOPMENT);

        return $released === [] ? null : end($released);
    }

    /**
     * The newest covered line with long-term support, which is the line TYPO3
     * recommends a new project start on — `D-FBK-057`. Null where no covered
     * line has that status.
     *
     * @return array{major: int, branch: string, status: string}|null
     */
    public static function newestLts(): ?array
    {
        $lts = array_filter(self::covered(), static fn(array $version): bool => $version['status'] === self::LTS);

        return $lts === [] ? null : end($lts);
    }

    /** @return array<int, int> */
    public static function majors(): array
    {
        return array_column(self::covered(), 'major');
    }

    /**
     * The version an answer composes for: what the caller stated, else what the
     * installation at hand runs, else nothing.
     *
     * Nothing is a legitimate state and not an error. A knowledge base with no
     * installation around it still answers. Then every statement comes back
     * with the range it is true for instead of a filter by one.
     */
    public static function target(?string $stated = null): ?int
    {
        $admitted = self::stated($stated);
        if ($admitted !== null) {
            return $admitted === [] ? null : max($admitted);
        }

        return self::major($stated) ?? Instance::typo3Major();
    }

    /**
     * The covered majors a stated Composer constraint admits, or null where the
     * caller stated a version or nothing.
     *
     * A server that reads no checkout cannot see the declaration, so the caller
     * passes it as written: `^14.3 || 15.*.*@dev`. A version names one major and
     * a constraint names a range. Only the second contains an operator, a
     * wildcard or an alternative.
     *
     * @return array<int, int>|null
     */
    public static function stated(?string $stated): ?array
    {
        $stated = trim((string) $stated);
        if ($stated === '' || preg_match('/^v?\d+(\.\d+){0,2}$/', $stated) === 1 || self::branchMajor($stated) !== null) {
            return null;
        }

        return self::declared($stated);
    }

    /**
     * The majors an answer has to be true on at once.
     *
     * One installation runs one version, and for a site project that is the
     * whole question. An extension is the other case. It declares
     * `"typo3/cms-core": "^13.4 || ^14.3"` and one codebase serves both, so a
     * statement bound to either major is one the author needs. The difference
     * between them is not noise, it is the constraint the code lives under. A
     * filter of such a repository to the installed major answers as if the
     * other one did not exist. What comes back then reads as drift: the file
     * kept for the older major, the interface not yet replaced, the suppressed
     * deprecation.
     *
     * What the caller states still wins and stays a single major, because
     * somebody who says "14" asks about 14. A constraint the caller states is
     * the declaration itself, read by a server that has no checkout to read it
     * from. Only where the caller stated nothing does the repository's own
     * declaration decide. Where there is no declaration this
     * is the installed version, exactly as before.
     *
     * @return array<int, int>
     */
    public static function targets(?string $stated = null): array
    {
        $admitted = self::stated($stated);
        if ($admitted !== null && $admitted !== []) {
            return $admitted;
        }
        $major = self::major($stated);
        if ($major !== null) {
            return [$major];
        }

        $declared = self::declared(Project::coreConstraint());
        if (count($declared) > 1) {
            return $declared;
        }

        $installed = Instance::typo3Major();

        return $installed === null ? [] : [$installed];
    }

    /**
     * The covered majors a Composer constraint admits.
     *
     * A constraint this cannot read yields nothing, and the caller falls back
     * to the installed version. A wrong range would be worse than the single
     * version this has always used.
     *
     * @return array<int, int>
     */
    public static function declared(?string $constraint): array
    {
        // A `dev-main` alternative admits the line that branch carries. Here and
        // not in admits(), which also reads constraints on other packages.
        $branches = array_filter(array_map(
            static fn(string $alternative): ?int => self::branchMajor($alternative),
            preg_split('/\s*\|\|?\s*/', trim((string) $constraint)) ?: [],
        ));

        return array_values(array_filter(
            self::majors(),
            static fn(int $major): bool => in_array($major, $branches, true) || self::admits($constraint, $major),
        ));
    }

    /**
     * Whether a Composer constraint admits any release of a major.
     *
     * Read with a question to the constraint about one major rather than a
     * parse into a range. The question is only ever "does this serve v13", and
     * the answer is the same for every form that admits any 13.x. Which majors
     * are worth a question is the caller's: the covered ones for
     * `typo3/cms-core`, the ones a Fluid engine could stand for in `bin/cli
     * components:check`.
     */
    public static function admits(?string $constraint, int $major): bool
    {
        $constraint = trim((string) $constraint);
        if ($constraint === '') {
            return false;
        }

        foreach (preg_split('/\s*\|\|?\s*/', $constraint) ?: [] as $alternative) {
            if (self::alternativeAdmits(trim($alternative), $major)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether one alternative of a constraint admits any release of a major.
     *
     * Every comparator in it has to, because within one alternative they
     * combine with and. `>=13.4 <15` is one alternative, not two.
     */
    private static function alternativeAdmits(string $alternative, int $major): bool
    {
        if ($alternative === '') {
            return false;
        }
        if ($alternative === '*') {
            return true;
        }

        // Composer takes a space between an operator and its version, and a
        // package in the wild writes it that way. `georgringer/news` requires
        // php `>= 8.1 < 8.5`. A split on whitespace first would read that as
        // four comparators, none of them a version. The constraint would answer
        // for no major at all.
        $alternative = (string) preg_replace('/(>=|<=|>|<|=|\^|~)\s+/', '$1', $alternative);

        $comparators = preg_split('/[\s,]+/', $alternative) ?: [];
        foreach ($comparators as $comparator) {
            if (!self::comparatorAdmits(trim($comparator), $major)) {
                return false;
            }
        }

        return $comparators !== [];
    }

    /** Whether one comparator admits any release of a major. */
    private static function comparatorAdmits(string $comparator, int $major): bool
    {
        if ($comparator === '') {
            return true;
        }
        if (preg_match(self::COMPARATOR, $comparator, $matches) !== 1) {
            return false;
        }

        $operator = strtolower($matches[1]);
        $stated = (int) $matches[2];
        $minor = $matches[3] ?? null;

        return match ($operator) {
            // Both pin the major: a caret above 1.0, and a tilde because the
            // digit it lets grow is never the first one. TYPO3 has no 0.x.
            '^', '~' => $major === $stated,
            '>=' => $major >= $stated,
            '>' => $major >= $stated,
            // An exclusive upper bound on x.0 excludes that major, and on any
            // later minor it still admits it. 14.0 serves <14.3.
            '<' => $minor === null || $minor === '0' ? $major < $stated : $major <= $stated,
            '<=' => $major <= $stated,
            default => $major === $stated,
        };
    }

    /**
     * The lowest version a Composer constraint admits, as `major.minor`, or
     * null where it names none.
     *
     * `admits()` one level down, and for a subject that is not TYPO3. A PHP
     * constraint stands against another and against the interpreter an
     * environment runs, and `^8.3` against `^8.2` is a difference the major
     * does not have. The minor is the whole of the depth, because a floor
     * stands against a DDEV `php_version`. Null rather than a number wherever
     * the read is not certain. A constraint with no lower bound, an alternative
     * that states none, a comparator this does not read. `D-ANS-082` is wrong
     * if this states the wrong relation with the answer's authority.
     */
    public static function floor(?string $constraint): ?string
    {
        $constraint = trim((string) $constraint);
        if ($constraint === '') {
            return null;
        }

        $floor = null;
        foreach (preg_split('/\s*\|\|?\s*/', $constraint) ?: [] as $alternative) {
            $lowest = self::alternativeFloor(trim($alternative));
            // An alternative that admits anything below is what the whole
            // constraint admits, so there is no floor left to name.
            if ($lowest === null) {
                return null;
            }
            $floor = $floor === null || version_compare($lowest, $floor, '<') ? $lowest : $floor;
        }

        return $floor;
    }

    /**
     * The lowest version one alternative admits.
     *
     * Its comparators combine with and, so the floor is the highest lower bound
     * among them. `>=7.1 <9.0` starts at 7.1, and the upper bound beside it
     * states no floor of its own.
     */
    private static function alternativeFloor(string $alternative): ?string
    {
        if ($alternative === '' || $alternative === '*') {
            return null;
        }
        $alternative = (string) preg_replace('/(>=|<=|>|<|=|\^|~)\s+/', '$1', $alternative);

        $floor = null;
        foreach (preg_split('/[\s,]+/', $alternative) ?: [] as $comparator) {
            $comparator = trim($comparator);
            if ($comparator === '') {
                continue;
            }
            if (preg_match(self::COMPARATOR, $comparator, $matches) !== 1) {
                return null;
            }
            // An upper bound reads and states nothing about the floor.
            if (strtolower($matches[1]) === '<' || strtolower($matches[1]) === '<=') {
                continue;
            }

            $minor = $matches[3] ?? '';
            $lowest = $matches[2] . '.' . (ctype_digit($minor) ? $minor : '0');
            $floor = $floor === null || version_compare($lowest, $floor, '>') ? $lowest : $floor;
        }

        return $floor;
    }

    /**
     * What a caller hears where the target lies outside `versions.json`.
     * Every statement is checked on the covered lines only, `D-ANS-208`.
     */
    public static function outsideCoverage(?int $target): ?string
    {
        if ($target === null) {
            return null;
        }
        $covered = self::covered();
        $oldest = $covered[0]['major'];
        $newest = $covered[count($covered) - 1]['major'];
        if ($target >= $oldest && $target <= $newest) {
            return null;
        }

        return sprintf(
            'TYPO3 %d is outside the majors this server covers, %d to %d. A statement it marks as true on every '
            . 'version is true on those, and may not be on %d. Check each one against the installation.',
            $target,
            $oldest,
            $newest,
            $target,
        );
    }

    /** The major in a version string, or null when there is none to read. */
    public static function major(?string $version): ?int
    {
        $version = trim((string) $version);
        if (preg_match('/^v?(\d+)/', $version, $matches) !== 1) {
            return self::branchMajor($version);
        }

        return (int) $matches[1];
    }

    /**
     * The major of a covered line named by its branch, `main` or `dev-main`.
     *
     * A session that works on the core's development branch names it that way.
     * Read as nothing, `main` filtered no statement, and a brief for 15 listed
     * a suite that ends with 12 (`D-VER-011`).
     */
    private static function branchMajor(string $version): ?int
    {
        $branch = strtolower((string) preg_replace('/^dev-/i', '', trim($version)));
        if ($branch === '' || preg_match('/^\d/', $branch) === 1) {
            return null;
        }
        foreach (self::covered() as $line) {
            if (strtolower($line['branch']) === $branch) {
                return $line['major'];
            }
        }

        return null;
    }

    /**
     * Whether a statement bound to [since, until] is true on the target version.
     *
     * Without a target nothing filters out. The caller gets the range instead,
     * which is the honest answer when nobody said which version this is for.
     */
    public static function appliesTo(?int $since, ?int $until, ?int $target): bool
    {
        if ($target === null) {
            return true;
        }

        return ($since === null || $target >= $since) && ($until === null || $target <= $until);
    }

    /**
     * How a bound statement says what binds it, or an empty string when nothing
     * does.
     *
     * Rendered beside the statement rather than woven into it, so the sentence
     * stays the same sentence on every version it is true for.
     */
    public static function label(?int $since, ?int $until): string
    {
        if ($since === null && $until === null) {
            return '';
        }
        if ($until === null) {
            return sprintf('TYPO3 v%d and newer', $since);
        }
        if ($since === null) {
            return sprintf('up to TYPO3 v%d', $until);
        }
        if ($since === $until) {
            return sprintf('TYPO3 v%d only', $since);
        }

        return sprintf('TYPO3 v%d to v%d', $since, $until);
    }

    /**
     * The branch that covers a major, as a pointer at what to verify against.
     */
    public static function branch(int $major): ?string
    {
        foreach (self::covered() as $entry) {
            if ($entry['major'] === $major) {
                return $entry['branch'];
            }
        }

        return null;
    }
}
