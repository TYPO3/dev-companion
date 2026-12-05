<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use Symfony\Component\Finder\Finder;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Knowledge\Domains;
use TYPO3\DevCompanion\Knowledge\Scope;
use TYPO3\DevCompanion\Knowledge\TestSuiteHints;
use TYPO3\DevCompanion\Knowledge\Versions;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;

/**
 * Which Build/Scripts/runTests.sh suites a change actually needs.
 */
final class TestRunGuide extends ReadOnlyTool
{
    public static function name(): string
    {
        return 'typo3_test_run_guide';
    }

    public static function title(): string
    {
        return 'Plan a core test run';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        return [Source::Knowledge];
    }

    public static function description(): string
    {
        return 'Say what this core checkout needs before a test can run at all, and which Build/Scripts/runTests.sh commands to run once it can. Ask it before you check for vendor/bin/phpunit by hand. The suites run in containers, so the shell\'s PHP is not their interpreter, and a missing vendor directory means far less than it looks like. Pass the changed paths and the answer narrows to the suites that can fail on them. A Sass-only change gets the CSS suites, not the PHP ones. Every suite comes back marked by what a run does to the checkout. check hands it back as it was, and change rewrites files. git runs `git add *` over the working tree, and unknown means the body does not say. A task told not to change files reads that before it pastes a command, and the frontend build is a change rather than a check. Which suites the script offers changes between majors, so the answer leaves out a suite that branch does not have. The script belongs to the core repository. So paths that read as a project or third-party extension get no suite at all rather than commands that cannot run there. The script\'s own notes are typo3_script_lookup: the commands it offers per subject, and what the pre-commit hook does to a commit.';
    }

    public static function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => ['type' => 'string', 'description' => 'Test or script topic, for example functional, phpstan, TypeScript, composer, or CGL.'],
                'paths' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'The changed file paths, as they are in the repository they belong to. Given, only suites that touch their domains come back. The answer places each path on its own. One outside the core narrows nothing, and the answer names it, because runTests.sh is not in its repository. The answer names one no suite covers too, so you read a path nothing checks off the answer rather than out of its silence.'],
                'targetVersion' => ['type' => 'string', 'description' => 'The TYPO3 version the commands have to run on, for example "13.4" or "14". The answer leaves out suites that branch\'s runTests.sh does not have. Defaults to the version of the installation this server started in; where there is none, every suite comes back.'],
            ],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::object([
            'query' => Schema::nullableString(),
            'paths' => Schema::listOf(Schema::string(), 'The paths that narrowed the answer, given ones and ones named in the query.'),
            'scopes' => Schema::scopes('Which kind of work each path is. Only core paths can run a suite. runTests.sh is not in a project or an extension repository, so the answer names the others and they narrow nothing.'),
            'domains' => Schema::listOf(Schema::string(), 'Domains those paths touch. Empty means nothing narrowed the answer.'),
            'uncoveredPaths' => Schema::listOf(Schema::string(), 'Given paths no suite covers. A path reaches a suite '
                . 'through its domain, and these reach none. So nothing in suites is about them and '
                . 'nothing in it fails on them.'),
            'missingPaths' => Schema::listOf(Schema::object([
                'path' => Schema::string('The given path, which the checkout does not have.'),
                'extension' => Schema::string('The system extension the path is in.'),
                'layers' => Schema::listOf(Schema::string(), 'The directories its Tests/ does have, for example Tests/Unit. Empty where it has no Tests/ at all.'),
            ], ['path', 'extension', 'layers']), 'Given paths below a system extension\'s Tests/ that the checkout does not have. runTests.sh hands such a path to PHPUnit, which prints Test file "…" not found, and the summary reads FAILURE. That is a missing path and no test that failed. Empty where every such path exists, and where no core checkout was found to look in.'),
            'withheld' => Schema::object([
                'domains' => Schema::listOf(Schema::string(), 'Domains no given path reached. A path that lands in one of them means a second call, because this answer is true for the path set the call gave it.'),
                'suites' => Schema::integer('How many suites those domains are true on the target version. A count rather than a list: the list is what the narrowed answer exists to avoid.'),
            ], ['domains', 'suites'], 'What the narrowed answer left out. Both empty where nothing narrowed it.'),
            'suites' => Schema::listOf(Schema::testSuiteRecord(), 'Every suite of the domains above, the base ones '
                . 'first. Where query scores on some of them, those alone, strongest first. This is the list typo3_task_guide narrows '
                . 'two ways. Its checks is what a task in these domains runs whatever it turns out to be. Its '
                . 'testSuites is the strongest few against the task text.'),
            'verifying' => Schema::listOf(Schema::string(), 'The suites above that verify, by name and in their order: '
                . 'every one marked verifies. Empty where suites is.'),
            'verifyingOwed' => Schema::string('What a report on the change does with verifying, stated beside it. Empty '
                . 'where verifying is.'),
            'invocation' => Schema::object([
                'preconditions' => Schema::listOf(Schema::string(), 'What has to be true before any suite runs: the container the script starts, and the vendor/ and bin/ the checkout may not have. This is the question a caller has at the moment it starts to check for vendor/bin/phpunit by hand. The shell\'s PHP is not the interpreter the answer is about.'),
                'beforeYouRun' => Schema::string('The one note about lost work rather than about a suite. '
                    . 'It says what a run can take with it, and what to do before you start one. Carried by '
                    . 'typo3_task_guide as well, because that is the call that hands over a command first.'),
                'notes' => Schema::listOf(Schema::string()),
                'options' => Schema::listOf(Schema::object([
                    'option' => Schema::string(),
                    'description' => Schema::string(),
                ], ['option', 'description'])),
                'examples' => Schema::listOf(Schema::object([
                    'purpose' => Schema::string(),
                    'command' => Schema::string(),
                ], ['purpose', 'command'])),
            ], ['preconditions', 'beforeYouRun', 'notes', 'options', 'examples']),
        ], ['scopes', 'uncoveredPaths', 'missingPaths', 'withheld', 'suites', 'verifying', 'verifyingOwed', 'invocation']);
    }

    public static function answer(array $args): ToolResult
    {
        $query = isset($args['query']) ? (string) $args['query'] : null;

        /** @var array<int, string> $paths */
        $paths = array_map('strval', $args['paths'] ?? []);
        $paths = array_values(array_unique(array_merge($paths, Domains::pathsIn((string) $query))));
        $target = Versions::target(isset($args['targetVersion']) ? (string) $args['targetVersion'] : null);

        // Every suite this guide knows is a Build/Scripts/runTests.sh
        // invocation, and that script is part of the core repository. A
        // handover to a site package is worse than a refusal: the commands look
        // ready to paste and none of them exists there. Which paths those are
        // is a decision one by one, because the other half of a call is not
        // evidence about this path.
        $scopes = Scope::ofEach($paths, (string) $query);
        $outside = Scope::pathsOf($scopes, Scope::Project, Scope::Extension);
        // A path nothing placed answers from the core, which is where a call
        // that says nothing answers from at all. Unless the call already sits
        // outside it. Then the unplaced path is in that repository too rather
        // than in the one with the script (`D-SCO-016`).
        $runnable = Scope::everyPlacedPathIsOutsideTheCore(Scope::groups($paths, $scopes, (string) $query))
            ? []
            : Scope::pathsOf($scopes, Scope::Core, Scope::Uncertain);
        $domains = Domains::fromPaths($runnable);

        // The domains of the paths select a suite, so a path that reaches none
        // selected nothing and is not what any command below runs over. Nothing
        // said so, and the session that reported it worked out by hand that no
        // suite covers an XML reference file (`D-GUI-022`).
        $uncovered = array_values(array_filter(
            $runnable,
            static fn(string $path): bool => Domains::fromPaths([$path]) === [],
        ));

        // Nothing here can run a suite: every path given is outside the core,
        // or none was and what the query says is.
        $nothingRunnable = $paths === []
            ? Scope::of('', (string) $query)->isOutsideTheCore()
            : $runnable === [];
        if ($nothingRunnable) {
            return ToolResult::create(
                Scope::OUTSIDE_CORE_NOTICE . ' Build/Scripts/runTests.sh is part of the core repository, so the '
                . 'suites this guide knows cannot be run from here and are left out rather than handed over. '
                . self::OUTSIDE_THE_CORE . ' typo3_server_scope states the boundary.',
                [
                    'query' => $query,
                    'paths' => $paths,
                    'scopes' => $scopes,
                    'domains' => $domains,
                    'uncoveredPaths' => $uncovered,
                    'missingPaths' => [],
                    'withheld' => TestSuiteHints::withheld($domains, $target),
                    'suites' => [],
                    'verifying' => [],
                    'verifyingOwed' => '',
                    'invocation' => ['preconditions' => [], 'beforeYouRun' => '', 'notes' => [], 'options' => [], 'examples' => []],
                ],
                [self::OUTSIDE_THE_CORE],
            );
        }

        $hints = TestSuiteHints::find($query, $domains, $target);
        // The mount contains the worktree and not its gitdir, so a suite that asks
        // git for its files reads none and reports SUCCESS (`D-SKL-109`).
        if (self::gitdirOutsideTheCheckout()) {
            $hints = array_map(
                static fn(array $hint): array => $hint['filesFromGit'] ? ['verifies' => false] + $hint : $hint,
                $hints,
            );
        }
        // A list nobody ranked opens on the suites every change in these
        // domains runs. Twenty-four suites in file order put the five a fix
        // needs among the browser ones (`feedback/2026-10-22-105711`).
        $ranked = trim((string) $query) !== '';
        if (!$ranked) {
            usort($hints, static fn(array $a, array $b): int => $b['base'] <=> $a['base']);
        }
        $verifying = array_column(array_filter($hints, static fn(array $hint): bool => $hint['verifies']), 'suite');

        $blocks = [];
        $owed = [];
        // The other half of the same answer. The suites below are for the paths
        // that can run them. The paths that cannot stand by name rather than
        // read the answer as theirs.
        if ($outside !== []) {
            $blocks[] = Scope::outsideCoreAmong($outside) . ' Build/Scripts/runTests.sh is not there, so no suite '
                . 'below is about ' . (count($outside) === 1 ? 'that path' : 'those paths') . '. '
                . self::OUTSIDE_THE_CORE;
            $owed[] = self::OUTSIDE_THE_CORE;
        }
        // A call that named no path answers from the core root, and every
        // command below says so itself. A named path that nothing could place
        // is the case worth a sentence: the caller believes it said which
        // repository this is.
        if (Scope::pathsOf($scopes, Scope::Uncertain) !== []) {
            $blocks[] = Scope::UNCERTAIN_NOTICE;
        }
        // Before the suites rather than after them. A caller who reaches for
        // `ls` and `command -v` has not got as far as a choice of one
        // (`D-AUD-009`).
        $blocks[] = self::preconditionBlock();
        $withheld = TestSuiteHints::withheld($domains, $target);
        if ($domains !== []) {
            $narrowing = sprintf(
                'Narrowed to the %s domain(s) the given paths touch. Suites outside them cannot fail on this change; '
                . 'call again without paths to see all of them.',
                self::named($domains)
            );
            // The half a session that has this answer through a rework needs.
            // A path set grows. An answer that names only what it kept reads as
            // the suites for the change rather than for the given paths
            // (`D-ANS-074`).
            if ($withheld['domains'] !== []) {
                $narrowing .= sprintf(
                    ' No given path reached %s, which leaves %s out. A path landing in one of those domains means '
                    . 'calling again.',
                    self::named($withheld['domains']),
                    $withheld['suites'] === 1 ? 'one suite' : $withheld['suites'] . ' suites',
                );
            }
            $blocks[] = $narrowing;
        }
        // Beside the filter rather than after the suites, because both
        // sentences answer the same question. Which of the given paths this
        // list of commands is about (`D-GUI-022`).
        $missing = self::missing($runnable);
        if ($missing !== []) {
            $blocks[] = implode(' ', array_map(
                static fn(array $entry): string => sprintf(
                    '%s is not in this checkout: %s has %s.',
                    $entry['path'],
                    $entry['extension'],
                    $entry['layers'] === [] ? 'no Tests/ at all' : implode(' and ', $entry['layers']),
                ),
                $missing,
            )) . ' runTests.sh hands a missing path to PHPUnit, which prints Test file "…" not found, and the summary'
                . ' reads FAILURE. That is a missing path and no test that failed.';
        }
        if ($uncovered !== []) {
            $blocks[] = sprintf(
                'No runTests.sh suite covers %s. A suite is reached through the domain of a path and %s, so '
                . 'nothing below runs over %s.',
                self::named($uncovered),
                count($uncovered) === 1 ? 'that one reaches none' : 'those reach none',
                count($uncovered) === 1 ? 'it' : 'them',
            );
        }
        if ($hints === []) {
            $blocks[] = sprintf(
                'No runTests.sh suite matched "%s". Try "unit", "functional", "phpstan", "checkRst", "build", "composer", or "npm".',
                (string) $query
            );
        } else {
            $base = array_column(array_filter($hints, static fn(array $hint): bool => $hint['base']), 'suite');
            if ($base !== [] && $domains !== []) {
                $owed[] = sprintf(
                    'Every change in these domains runs %s, and typo3_task_guide makes %s its checks. The rest can '
                    . 'fail on these paths and needs a reason of its own.',
                    self::named($base),
                    count($base) === 1 ? 'it' : 'them',
                );
                $blocks[] = sprintf(
                    'Every change in these domains runs %s, and typo3_task_guide makes %s its checks. %s The rest '
                    . 'can fail on these paths and needs a reason of its own.',
                    self::named($base),
                    count($base) === 1 ? 'it' : 'them',
                    $ranked ? 'Each carries base below.' : (count($base) === 1 ? 'It comes first.' : 'They come first.'),
                );
            }
            // A list rather than a mark on every entry. A review built its Not
            // run line from the marks and left five suites off both lines
            // (`D-SKL-107`).
            if ($verifying !== []) {
                $blocks[] = 'The suites that verify: ' . self::named($verifying) . '. ' . self::VERIFYING_OWED;
            }
            foreach ($hints as $hint) {
                $block = [
                    '## ' . $hint['suite'],
                    'Command from the TYPO3 core root:',
                    '`' . $hint['command'] . '`',
                    self::runsLine($hint['runs']),
                ];
                if ($hint['base']) {
                    $block[] = 'Base: every change in its domains runs it.';
                }
                // Beside the command, because a review's Not run line is built
                // from this list (`D-SKL-105`).
                if (!$hint['verifies']) {
                    $block[] = $hint['filesFromGit']
                        ? 'Verifies nothing here: this checkout is a git worktree, so the suite reads no file and '
                            . 'reports SUCCESS. A report owes it no Not run line.'
                        : 'Verifies nothing: a run says nothing about the change, so a report owes it no Not run line.';
                }
                if ($hint['targeted'] !== null) {
                    $block[] = 'Targeted run while iterating:';
                    $block[] = '`' . $hint['targeted'] . '`';
                }
                $block[] = '';
                $block[] = $hint['description'];
                $block[] = $hint['whenToUse'];
                $blocks[] = implode("\n", $block);
            }

            // An e2e suite puts a browser in front of the change and stops
            // there. What to do with it is the page named below (`D-KNW-069`).
            // So is what to do when that styleguide instance has not got the
            // content the defect needs.
            $browser = array_filter($hints, static fn(array $hint): bool => str_starts_with($hint['suite'], 'e2e'));
            if ($browser !== []) {
                $blocks[] = self::BROWSER_CHECK_GUIDE;
                $owed[] = self::withoutHeading(self::BROWSER_CHECK_GUIDE);
            }

            // A functional suite says whether it passed and not what it
            // rendered. The page that says how to see the second one sits
            // behind a TypoScript gate everywhere else (`D-KNW-122`).
            $functional = array_filter($hints, static fn(array $hint): bool => str_starts_with($hint['suite'], 'functional'));
            if ($functional !== []) {
                $blocks[] = self::RENDERING_PROBE_GUIDE;
                $owed[] = self::withoutHeading(self::RENDERING_PROBE_GUIDE);
            }
        }

        $blocks[] = self::invocationBlock();
        $blocks[] = self::SCRIPTS_GUIDE;

        return ToolResult::create(implode("\n\n", $blocks), [
            'query' => $query,
            'paths' => $paths,
            'scopes' => $scopes,
            'domains' => $domains,
            'uncoveredPaths' => $uncovered,
            'missingPaths' => $missing,
            'withheld' => $withheld,
            'suites' => TestSuiteHints::records($hints),
            'verifying' => $verifying,
            'verifyingOwed' => $verifying === [] ? '' : self::VERIFYING_OWED,
            'invocation' => TestSuiteHints::invocation(),
        ], [...$owed, self::withoutHeading(self::SCRIPTS_GUIDE)]);
    }

    /** A guide block as the data carries it, where no heading stands above a list entry. */
    private static function withoutHeading(string $guide): string
    {
        return substr($guide, strpos($guide, "\n") + 1);
    }

    /**
     * The paths below a system extension's Tests/ that the checkout does not
     * have, each with the layers that extension does have.
     *
     * A session ran the functional suite on belog, which has unit tests alone.
     * It filtered the output to the summary and read FAILURE as a regression
     * (`D-GUI-032`). Only a core checkout carries typo3/sysext, so nothing
     * else is looked in.
     *
     * @param array<int, string> $paths
     * @return list<array{path: string, extension: string, layers: list<string>}>
     */
    private static function missing(array $paths): array
    {
        $root = Instance::root();
        if ($root === null || !is_dir($root . '/typo3/sysext')) {
            return [];
        }

        $missing = [];
        foreach ($paths as $path) {
            $path = trim($path, '/');
            if (preg_match('~^typo3/sysext/([a-z0-9_]+)/Tests(?:/|$)~', $path, $named) !== 1 || file_exists($root . '/' . $path)) {
                continue;
            }
            $tests = $root . '/typo3/sysext/' . $named[1] . '/Tests';
            $layers = [];
            if (is_dir($tests)) {
                foreach (Finder::create()->directories()->in($tests)->depth(0)->sortByName() as $layer) {
                    $layers[] = 'Tests/' . $layer->getFilename();
                }
            }
            $missing[] = ['path' => $path, 'extension' => $named[1], 'layers' => $layers];
        }

        return $missing;
    }

    /**
     * Whether the checkout this server reads keeps its git directory outside
     * itself, as a worktree does. runTests.sh mounts the checkout alone.
     */
    private static function gitdirOutsideTheCheckout(): bool
    {
        $root = Instance::root();
        if ($root === null || !is_file($root . '/.git')) {
            return false;
        }
        $line = trim((string) file_get_contents($root . '/.git'));
        if (!str_starts_with($line, 'gitdir:')) {
            return false;
        }
        $gitdir = trim(substr($line, 7));
        $gitdir = str_starts_with($gitdir, '/') ? $gitdir : $root . '/' . $gitdir;

        return !str_starts_with((realpath($gitdir) ?: $gitdir) . '/', $root . '/');
    }

    /**
     * What a run of the command above does to the checkout, beside the command
     * rather than under the description.
     *
     * A review told to change nothing got `-s build` first and worked out by
     * hand that it regenerates the committed JavaScript (`R-ANS-034`). The word
     * is the one the data carries, so a caller who reads the text filters on
     * the same value as one who reads `runs`.
     */
    private static function runsLine(string $runs): string
    {
        return 'Running it: ' . match ($runs) {
            'check' => 'check — it reports and hands the checkout back as it was.',
            'change' => 'change — it rewrites files in the checkout.',
            'git' => 'git — it runs git over the working tree, so the index and uncommitted edits are at stake.',
            default => 'unknown — the body does not say what it does to the checkout.',
        };
    }

    /**
     * A list of domains as a sentence reads it: commas, and "and" before the
     * last. The withheld line names five of them on an ordinary call.
     *
     * @param array<int, string> $words
     */
    private static function named(array $words): string
    {
        if (count($words) < 3) {
            return implode(' and ', $words);
        }

        $last = array_pop($words);

        return implode(', ', $words) . ' and ' . $last;
    }

    /**
     * The document this answer is the short form of, named where it is in use.
     *
     * A session that had every `runTests.sh` question answered here never
     * reached `typo3_script_lookup`. Its description reads as a subset of this
     * one, so the session never saw the guide either (`D-ANS-061`). The moment
     * a caller is about to run something is the one moment they certainly read.
     * That is why the pointer sits here rather than waits for somebody to ask
     * what exists.
     */
    private const OUTSIDE_THE_CORE = 'What such a repository needs instead — its own phpunit suite, the browser '
        . 'tests beside it, and the static analysis the phpstan suite is the core\'s half of — is typo3_hint_lookup '
        . 'with id=project-extension-tests, id=browser-tests and id=extension-static-analysis.';

    private const VERIFYING_OWED = 'A report on the change names each of them on a Ran line or on a Not run line, so '
        . 'its Not run line is this list minus what ran.';

    public const SCRIPTS_GUIDE = "## The whole procedure\n"
        . 'This is the suites and how to invoke them. The rest is one call away — typo3_rule_lookup with '
        . "documentId \"core/testing/scripts\", which needs no resource list.\n"
        . '- Why a suite runs against the `vendor/` and `bin/` of the directory it was started from, and what '
        . "`exec: line 9: bin/phpunit: not found` means — it names phpunit rather than the directory.\n"
        . '- Why `-s cglGit` reports SUCCESS having read no file from a git worktree, and that `-s cgl` is the '
        . 'one that works from either.';

    /**
     * The page the e2e suites hand the caller over to, named where they are.
     *
     * A session on a backend CSS patch had `any/testing/browser-check` and
     * never opened it. It told its reader five times it could not judge the
     * change visually (`D-KNW-069`). The suite was already in front of it; the
     * page that says what to do with a styleguide instance without the content
     * was not.
     */
    public const BROWSER_CHECK_GUIDE = "## Looking at it rather than asserting it\n"
        . 'The suites above start a browser and stop there. The rest is one call away — typo3_rule_lookup with '
        . "documentId \"any/testing/browser-check\", which needs no resource list.\n"
        . '- The instance `-s e2e-prepare` installs is a styleguide and carries no content beyond the components '
        . 'it demonstrates. Where the defect needs content, the installation that has it is the one to look at, '
        . 'and a browser in a container reaches a running DDEV site over `ddev_default` rather than over '
        . "`host.docker.internal`.\n"
        . '- Where the harness and its screenshots go: `Build/typo3temp/` is not ignored, so one written there '
        . 'lands in the next commit.';

    /**
     * The page a functional suite hands the caller over to, named where that
     * suite is.
     *
     * A review of a PHP diff read the gate that names this page for TypoScript
     * and skipped it. It then built the same harness by hand over six container
     * rounds (`D-KNW-122`). A suite answers whether it passed. A finding about
     * a render turns on what came out. That is the other question, and the one
     * a caller contains at the moment it writes the test.
     */
    public const RENDERING_PROBE_GUIDE = "## Seeing what it rendered rather than whether it passed\n"
        . 'A functional suite answers pass or fail, and a finding that turns on what a rendering contains needs '
        . 'the output itself. The procedure is one call away — typo3_rule_lookup with documentId '
        . "\"core/testing/proving-a-rendering\", which needs no resource list.\n"
        . '- How the output is got out of a run that would otherwise print nothing, and why what a content object '
        . "echoes may never arrive.\n"
        . '- One marker per region of the response, so a rendering says which part of it changed rather than that '
        . 'it changed, and how what a service contains mid-request is printed.';

    /**
     * What has to be true before any of the suites below can run.
     *
     * A session that had to establish whether a bug reproduced reached for `ls`
     * and `command -v`. It found no `vendor/bin/phpunit`, and reported the
     * functional suite as not run. This tool was in its list and its schema
     * never loaded. Both facts it needed were in this answer and both were
     * below every suite block (`D-AUD-009`).
     */
    private static function preconditionBlock(): string
    {
        $lines = ['## Before a suite can run'];
        foreach (TestSuiteHints::invocation()['preconditions'] as $note) {
            $lines[] = '- ' . $note;
        }

        return implode("\n", $lines);
    }

    /**
     * The invocation rules that apply to every suite. Emitted with every answer:
     * without CI=true and the passthrough form, a suite command alone is rarely
     * what a patch actually needs.
     */
    private static function invocationBlock(): string
    {
        $invocation = TestSuiteHints::invocation();

        $lines = ['## Invoking runTests.sh'];
        // First, because it is the only one about work that can be lost rather
        // than about a run that can fail — `D-ANS-145`.
        $lines[] = '- ' . $invocation['beforeYouRun'];
        foreach ($invocation['notes'] as $note) {
            $lines[] = '- ' . $note;
        }

        $lines[] = '';
        $lines[] = 'Options:';
        foreach ($invocation['options'] as $option) {
            $lines[] = '- `' . $option['option'] . '` — ' . $option['description'];
        }

        $lines[] = '';
        $lines[] = 'Examples:';
        foreach ($invocation['examples'] as $example) {
            $lines[] = '- ' . $example['purpose'] . ':';
            $lines[] = '  `' . $example['command'] . '`';
        }

        return implode("\n", $lines);
    }
}
