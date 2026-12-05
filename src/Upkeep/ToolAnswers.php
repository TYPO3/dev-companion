<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Upkeep;

use TYPO3\DevCompanion\Installation\Icons;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Installation\Typo3Cli;
use TYPO3\DevCompanion\Installation\Typo3Runtime;
use TYPO3\DevCompanion\Paths;
use TYPO3\DevCompanion\Tool\Registry;

/**
 * What every tool actually answered, once, written down: the half of a tool's
 * page below `## Answered`, where `ToolSurface` writes the half above it.
 *
 * A record and not a check, because it needs an installation and no test run
 * discovers one, `D-DOC-006`. The tools `ToolCalls::derived()` names read
 * nothing an installation contains, so `derivedSections()` writes their half
 * against `CoreFixture` and `tools:check` checks it. Of two working directories,
 * because neither fills the surface alone. The second answer goes on the pages
 * of the tools that declare `answeredBy`, `D-DOC-012`.
 */
final class ToolAnswers
{
    /**
     * What stands in for an absolute path, so the pages are not one machine's
     * layout. Deepest first, because an installation below this checkout has to
     * match before the checkout around it does.
     *
     * @var array<int, array{0: callable(): ?string, 1: string}>
     */
    private const REDACTED = [
        [[Instance::class, 'root'], '<installation>'],
        [[Paths::class, 'root'], '<repository>'],
    ];

    /** The width the rest of the documentation wraps at. */
    private const WIDTH = 79;

    /** The recorded half of a page as it stands, and nothing where there is none. */
    public static function recordedIn(string $file): string
    {
        if (!is_file($file)) {
            return '';
        }

        // The heading and the underline that makes it one, which is what tells
        // it from the word in a sentence.
        return preg_match('/^Answered\n-+\n.*/ms', (string) file_get_contents($file), $matched) === 1
            ? rtrim($matched[0]) . "\n"
            : '';
    }

    /**
     * The day an instant fell on in UTC, and today's where the caller names
     * none.
     *
     * Both days the drift report compares come through here. A comparison of
     * days is one only where both sides are on one clock, `D-DOC-059`. UTC
     * rather than the machine's, so the day a page carries does not depend on
     * where its recorder stood.
     */
    public static function day(?int $instant = null): string
    {
        return gmdate('Y-m-d', $instant ?? time());
    }

    /**
     * The day each recorded page says its answer came on, by tool.
     *
     * Read off the page rather than out of git. The page is what a reader gets,
     * and a second record that changed nothing is a day git never saw.
     *
     * @return array<string, string>
     */
    public static function recordedOn(): array
    {
        $days = [];
        foreach (ToolSurface::written() as $file) {
            $section = self::recordedIn($file->getPathname());
            if (preg_match('/^Recorded on (\d{4}-\d{2}-\d{2})/m', $section, $matched) === 1) {
                $days[$file->getBasename('.rst')] = $matched[1];
            }
        }
        ksort($days);

        return $days;
    }

    /**
     * The day this repository last moved what a recorded answer comes out of.
     *
     * `knowledge/` is what those answers consist of and `src/` is what composes
     * them. So a commit to either can move an answer while every check stays
     * green. `tools:check` reads a page down to its `## Answered` heading.
     * `ToolAnswersTest` checks what is below it to the schema and to nothing
     * about the content. Null where git cannot say, which is a checkout without
     * history rather than a record that is current.
     *
     * The question is the instant and the day comes from here. `%cs` would
     * answer in the committer's own zone, which is a third clock beside the
     * recorder's and this one, `D-DOC-059`.
     */
    public static function sourcesMovedOn(): ?string
    {
        [$exitCode, $said] = Checkouts::run(
            ['git', '-C', Paths::root(), 'log', '-1', '--format=%ct', '--', 'knowledge', 'src'],
        );

        return $exitCode === 0 && preg_match('/^\d+$/m', trim($said), $matched) === 1
            ? self::day((int) $matched[0])
            : null;
    }

    /**
     * What each tool's recorded answers cost a caller, worst first.
     *
     * The corpus is the one `tools:record` and `tools:index` already write, so
     * no call measures it. Bytes rather than tokens. A tokenizer is the
     * client's and differs between them, while the byte count is the same
     * number for everybody and moves the same way.
     *
     * Text and data count apart because a client hands the model one of
     * them, and which one is the client's — `D-EVI-011`. The data counts as
     * the compact JSON a client re-encodes it to, not as the pretty print the
     * record keeps it in. The record's indentation is a third of its bytes
     * and reaches no model.
     *
     * @return list<array{tool: string, calls: int, text: int, data: int, total: int}>
     */
    public static function measured(): array
    {
        $measured = [];
        foreach (ToolSurface::written() as $file) {
            $name = $file->getBasename('.rst');
            if ($name === 'readme') {
                continue;
            }

            $text = 0;
            $data = 0;
            $calls = 0;
            foreach (self::blocksIn(self::recordedIn($file->getPathname())) as [$label, $block]) {
                $calls += $label === 'Text' ? 1 : 0;
                $text += $label === 'Text' ? strlen($block) : 0;
                $data += $label === 'Data' ? strlen(ToolSurface::compact((array) json_decode($block, true))) : 0;
            }

            $measured[] = [
                'tool' => $name,
                'calls' => $calls,
                'text' => $text,
                'data' => $data,
                'total' => $text + $data,
            ];
        }

        usort($measured, static fn(array $a, array $b): int => $b['total'] <=> $a['total']);

        return $measured;
    }

    /**
     * The `Text` and `Data` tabs of a recorded section, each block as it stands
     * once the indent the directives nest it by is off.
     *
     * `Called with:` stays out: the arguments are the caller's own and cost
     * this server nothing to answer with.
     *
     * @return list<array{0: string, 1: string}>
     */
    private static function blocksIn(string $section): array
    {
        $blocks = [];
        $label = '';
        $block = null;
        $at = 0;

        foreach (preg_split('/\\R/', $section) ?: [] as $line) {
            $indent = strlen($line) - strlen(ltrim($line));
            // A directive includes every line indented past it, so a line at its
            // column or left of it is where the block ends.
            if ($block !== null && trim($line) !== '' && $indent <= $at) {
                $blocks[] = [$label, $block];
                $block = null;
            }
            if (preg_match('/^\s*\.\. tab:: (Text|Data)$/', $line, $matched) === 1) {
                $label = $matched[1];
                continue;
            }
            if (str_starts_with(ltrim($line), '.. code-block::')) {
                $block = $label !== '' ? '' : null;
                $at = $indent;
                continue;
            }
            if ($block !== null) {
                $block .= (trim($line) === '' ? '' : substr($line, $at + 4)) . "\n";
            }
        }
        if ($block !== null) {
            $blocks[] = [$label, $block];
        }

        return array_map(static fn(array $one): array => [$one[0], rtrim($one[1], "\n") . "\n"], $blocks);
    }

    /**
     * Every page of the surface, the recorded halves rewritten.
     *
     * Every call answers from `$primary`, and the calls of the
     * installation-backed tools answer a second time from `$installation`. This
     * points at both rather than the caller. The substitutions that keep a
     * machine's layout out of the pages read the installation root as it
     * stands. So an answer has to render while the root it came from is the
     * current one.
     *
     * `$tools` narrows the run to the tools named. What the caller does not
     * name keeps the section its page already carries. That is the only way to
     * answer for one tool without a loss of every answer this root cannot
     * produce.
     *
     * @param list<string> $tools
     * @param ?\Closure(string): void $each told the label of every call as it is answered, for a bar
     * @return array<string, string>
     */
    public static function rendered(
        string $today,
        string $primary,
        ?string $installation = null,
        array $tools = [],
        ?\Closure $each = null,
    ): array {
        $backed = self::installationBacked();
        if ($tools !== []) {
            $backed = array_values(array_intersect($backed, $tools));
        }

        $derived = self::derivedSections($tools);
        $recordings = [self::recordAgainst($primary, $tools, $each)];
        // No second record where the named tools have no installation-backed
        // one among them. An empty list means every tool to `recordAgainst`, so
        // a narrow set that answers the same from any root would otherwise
        // record the whole surface a second time and head every page it touched
        // with a second provenance it does not have.
        if ($installation !== null && $backed !== []) {
            $recordings[] = self::recordAgainst($installation, $backed, $each);
        }
        self::pointAt($primary);

        $pages = ToolSurface::standingPages();
        foreach (Registry::definitions() as $definition) {
            $name = $definition['name'];
            $answered = $derived[$name] ?? ($tools !== [] && !in_array($name, $tools, true)
                ? self::recordedIn(ToolSurface::file($name))
                : (isset($recordings[0]['answers'][$name]) ? self::recording($today, $name, $recordings) : ''));
            $pages[ToolSurface::file($name)] = ToolSurface::page($definition, $answered);
        }

        return $pages;
    }

    /**
     * Every call answered from one root, with the sentence that says which.
     *
     * `$only` narrows it to the tools whose answers that root records; empty
     * means all of them.
     *
     * @param list<string> $only
     * @param ?\Closure(string): void $each
     * @return array{against: string, shortly: string, answers: array<string, array<string, array{0: string, 1: string}>>}
     */
    private static function recordAgainst(string $root, array $only = [], ?\Closure $each = null): array
    {
        self::pointAt($root);

        $answers = [];
        foreach (ToolCalls::all() as $label => [$name, $arguments]) {
            if ($only !== [] && !in_array($name, $only, true)) {
                continue;
            }
            // A derived answer is not evidence about this root, and a record of
            // it would put a second one under the same heading that says so.
            if (in_array($name, ToolCalls::derived(), true)) {
                continue;
            }
            $answers[$name][$label] = self::answer($name, $arguments);
            if ($each !== null) {
                $each($label);
            }
        }

        return ['against' => self::against(), 'shortly' => self::shortly(), 'answers' => $answers];
    }

    /**
     * Moves every read of an installation to this one.
     *
     * Discovery is the only one of these a caller normally sets, because in a
     * session there is one installation and one discovery. A record moves
     * between two in one process, and each of the three below memoizes what it
     * read from the last one. The console invocation, the booted runtime's
     * answer, the icon registry. A reset of the discovery alone leaves the
     * second record with the first installation's registries under the second
     * one's head.
     */
    private static function pointAt(?string $root): void
    {
        Instance::discoverFrom($root);
        Typo3Cli::forget();
        Typo3Runtime::forget();
        Icons::forget();
    }

    /**
     * The tools whose answer depends on the installation, as they say so
     * themselves. `answeredBy` is the field a tool declares when its answer has
     * two provenances. The booted installation, or the packages read as files
     * because the console did not answer. That is precisely the property that
     * makes a second record worth its lines. So it comes off the registry
     * rather than from a second list here. A list would be the thing that still
     * names a tool after the field left it.
     *
     * @return list<string>
     */
    private static function installationBacked(): array
    {
        $names = [];
        foreach (Registry::definitions() as $definition) {
            if (isset($definition['outputSchema']['properties']['answeredBy'])) {
                $names[] = $definition['name'];
            }
        }

        return $names;
    }

    /**
     * What the record is of, in as many sentences as it has roots.
     *
     * One root reads as it always did. Two say so first, because a reader who
     * meets a second answer further down has to know there is one. And because
     * "recorded against a checkout" was the sentence that made the installation
     * half of this surface look like it had no filled answer.
     *
     * @param list<array{against: string, shortly: string, answers: array<string, array<string, array{0: string, 1: string}>>}> $recordings
     */
    private static function of(array $recordings): string
    {
        if (count($recordings) === 1) {
            return $recordings[0]['against'];
        }

        return 'Of two working directories, because what this server answers depends on the one a client '
            . 'stands in. Neither fills the whole surface. '
            . implode(' ', array_column($recordings, 'against'))
            . ' The tools that declare ``answeredBy`` carry an answer from each, under a heading that names which. '
            . 'Every other answer comes from the first alone, because nothing in it would differ.';
    }

    /**
     * The recorded half of one tool's page: what it is of, then every call.
     *
     * It says which day and which installation it came from. A record that does
     * not is an assertion about nothing, and the derived half above it may not
     * make that claim for it, `D-DOC-006`. A call is the unit whether it has
     * one answer or two. So the second answer goes under the same heading and
     * the arguments stand once: two answers 600 lines apart are not a
     * comparison.
     *
     * @param list<array{against: string, shortly: string, answers: array<string, array<string, array{0: string, 1: string}>>}> $recordings
     */
    private static function recording(string $today, string $name, array $recordings): string
    {
        $of = array_values(array_filter($recordings, static fn(array $r): bool => isset($r['answers'][$name])));

        return self::answered($name, sprintf(
            'Recorded on %s by ``bin/cli tools:record``. %s Nothing checks what is below this heading; everything '
            . 'above it is derived from the class that answers the call, and ``bin/cli tools:check`` checks it.',
            $today,
            self::of($of),
        ), $of);
    }

    /**
     * The answered half of one tool: what it is of, then every call it drives.
     *
     * Both halves of the surface come through here, a record of one or two
     * roots, and a derived section of exactly one. What a reader compares is
     * the same thing either way: the call, then what came back. Only the first
     * sentence says which kind of evidence the reader has.
     *
     * @param list<array{against: string, shortly: string, answers: array<string, array<string, array{0: string, 1: string}>>}> $of
     */
    private static function answered(string $name, string $opening, array $of): string
    {
        $lines = [...Rst::heading('Answered', 1), ...self::wrapped($opening), ''];

        foreach (ToolCalls::all() as $label => [$tool, $arguments]) {
            if ($tool !== $name) {
                continue;
            }
            array_push($lines, ...Rst::heading($label, 2));
            $lines[] = 'Called with:';
            $lines[] = '';
            array_push($lines, ...self::fenced('json', self::json($arguments === [] ? new \stdClass() : $arguments)));

            foreach ($of as $recording) {
                // The heading only where there is something to tell apart.
                if (count($of) > 1) {
                    array_push($lines, ...Rst::heading('From ' . $recording['shortly'], 3));
                }
                [$text, $data] = $recording['answers'][$name][$label];
                array_push($lines, ...Rst::tabs([
                    ['Text', self::fenced('', $text)],
                    ['Data', self::fenced('json', $data)],
                ]));
            }
        }

        return implode("\n", $lines);
    }

    /**
     * The answered half of every derived tool, against the root that declares
     * nothing but its identity.
     *
     * It points at that root and puts back the previous one, because both
     * callers reach this in the middle of something else. `tools:index` and
     * `tools:check` stand wherever they started, and `tools:record` is between
     * its two records.
     *
     * @param list<string> $only the tools a caller narrowed the run to, empty for all of them
     * @return array<string, string>
     */
    public static function derivedSections(array $only = []): array
    {
        $names = ToolCalls::derived();
        if ($only !== []) {
            $names = array_values(array_intersect($names, $only));
        }
        if ($names === []) {
            return [];
        }

        $was = Instance::startedFrom();
        self::pointAt(CoreFixture::write());

        $opening = sprintf(
            'Derived by ``bin/cli tools:index``, and ``bin/cli tools:check`` checks it, the same as everything above '
            . 'this heading. This tool reads nothing an installation contains. What reaches its answer is the '
            . 'bundled knowledge and which TYPO3 major the caller is on. So what comes back stands in a file rather '
            . 'than in a recording from one machine\'s checkout. Answered against %s, which declares TYPO3 %s.',
            self::describeRoot(CoreFixture::root()),
            CoreFixture::typo3Version(),
        );

        $sections = [];
        foreach ($names as $name) {
            $sections[$name] = self::answered($name, $opening, [[
                'against' => $opening,
                'shortly' => '',
                'answers' => [$name => self::answersOf($name)],
            ]]);
        }

        self::pointAt($was);

        return $sections;
    }

    /**
     * Every call one tool drives, answered from wherever this points.
     *
     * @return array<string, array{0: string, 1: string}>
     */
    private static function answersOf(string $name): array
    {
        $answers = [];
        foreach (ToolCalls::all() as $label => [$tool, $arguments]) {
            if ($tool === $name) {
                $answers[$label] = self::answer($name, $arguments);
            }
        }

        return $answers;
    }

    /** The installation these answers came out of, in one sentence. */
    private static function against(): string
    {
        $installation = Instance::describe();
        $root = $installation['root'] ?? null;

        return sprintf(
            'Answered against %s.',
            $root === null
                ? 'no installation: the recording ran where nothing was found above the working directory'
                : sprintf(
                    '%s, TYPO3 %s, %s. Its console %s',
                    $installation['kind'] ?? 'an installation',
                    Instance::typo3Version() ?? 'of an unread version',
                    self::describeRoot((string) $root),
                    Typo3Cli::isAvailable()
                        ? 'answers'
                                                : 'is out of reach: ' . self::withoutAbsolutePaths(rtrim(Typo3Cli::reason(), '.')),
                ),
        );
    }

    /**
     * The same, short enough to head one answer among several.
     *
     * A reader meets a heading in the contents list beside every other heading
     * of the page. So it carries the one thing a reader tells apart: which of
     * the two roots. Where it sits, which version it declares and whether its
     * console answered stand in the sentence above, once. In every heading they
     * were longer than several of the answers under them.
     */
    private static function shortly(): string
    {
        $root = Instance::describe()['root'] ?? null;

        return $root === null ? 'no installation' : self::root((string) $root)[0];
    }

    /** The same root, as the sentence that says what it is. */
    private static function describeRoot(string $root): string
    {
        return self::root($root)[1];
    }

    /**
     * A recorded root, named by what it is rather than by where it sits. What a
     * heading calls it, and what a sentence says it is.
     *
     * The three this repository can produce carry that name. `bin/cli
     * tools:record` writes the fixture itself, `bin/cli checkouts:update` makes
     * a core checkout and `bin/cli environment:create` an environment. So the
     * name says how to record the same thing again. Anything else is somebody's
     * machine, and the path to it is not evidence anybody else can use.
     *
     * The fixture comes first and as one. What it answers is true of it and of
     * nothing else. A reader who cannot see that from the heading has a page of
     * two answers it looks like one machine gave.
     *
     * Both sides resolve first. A worktree reaches the checkouts through a
     * symlink, so the record made in one would otherwise call this repository's
     * own checkout somebody's machine.
     *
     * @return array{0: string, 1: string}
     */
    private static function root(string $root): array
    {
        $root = (string) (realpath($root) ?: $root);

        $fixture = (string) realpath(Fixture::root());
        if ($fixture !== '' && $root === $fixture) {
            return ['the fixture installation', 'the installation this repository writes below .fixtures/'];
        }

        $checkout = (string) realpath(CoreFixture::root());
        if ($checkout !== '' && $root === $checkout) {
            return ['the fixture core checkout', 'the core checkout this repository writes below .fixtures/'];
        }

        $checkouts = (string) realpath(Checkouts::directory());
        if ($checkouts !== '' && str_starts_with($root, $checkouts)) {
            $line = trim(substr($root, strlen($checkouts)), '/');

            return ['the ' . $line . ' core checkout', 'the ' . $line . ' core checkout below .checkouts/'];
        }

        $environments = (string) realpath(Environments::directory());
        if ($environments !== '' && str_starts_with($root, $environments)) {
            $name = strtoupper(basename($root));

            return ['the ' . $name . ' environment', 'the ' . $name . ' this repository makes below .environments/'];
        }

        return ['an outside installation', 'an installation outside this repository'];
    }

    /**
     * One call, as its two halves, with this root's paths already written out.
     *
     * The substitution happens here rather than at render time because it reads
     * the installation root as it stands. By the time a page composes, both
     * roots have had their turn.
     *
     * @param array<string, mixed> $arguments
     * @return array{0: string, 1: string}
     */
    private static function answer(string $name, array $arguments): array
    {
        $result = Registry::call($name, $arguments);

        return [
            self::withoutAbsolutePaths(rtrim($result->text)),
            self::withoutAbsolutePaths(self::json($result->data)),
        ];
    }

    /**
     * A block whose fence is longer than anything inside it.
     *
     * Several of these answers are markdown themselves. The script notes hand
     * back commands in fenced blocks, and a knowledge section comes back as its
     * author wrote it. Three backticks around that ends the block at the
     * answer's own fence and renders the rest of the page as prose.
     *
     * @return list<string>
     */
    private static function fenced(string $language, string $content): array
    {
        // A recorded answer carries whatever the tool said, fences and
        // directives included, and none of it can end the block: the content of
        // a directive is what stands indented under it, so there is no close
        // marker for the content to imitate. Counting backtick runs to outrun
        // the longest was what the markdown this replaced needed — `D-DOC-029`.
        return Rst::code($language === '' ? 'text' : $language, $content);
    }

    /**
     * The two roots, written as what they are.
     *
     * Several of these answers name where they looked. A record that kept those
     * paths would commit one machine's directory layout into pages every reader
     * of this package gets. What the answer shows is that it says where it
     * looked, which survives the substitution.
     *
     * It runs over the rendered JSON rather than over the values behind it.
     * Slashes stay unescaped, so a path is the same characters in a data block
     * as in a text one, and one substitution reaches both.
     */
    private static function withoutAbsolutePaths(string $text): string
    {
        foreach (self::REDACTED as [$root, $name]) {
            $path = $root();
            if (is_string($path) && $path !== '') {
                $text = str_replace($path, $name, $text);
            }
        }

        // Everything above the checkout is the machine rather than the record,
        // and it reaches the page through the directories discovery walked on
        // its way up.
        $home = (string) getenv('HOME');

        return $home === '' ? $text : str_replace($home, '<home>', $text);
    }

    private static function json(mixed $value): string
    {
        return (string) json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private static function wrap(string $text, string $continuation = ''): string
    {
        return wordwrap($text, self::WIDTH - strlen($continuation), "\n" . $continuation);
    }

    /**
     * The same, as the lines it becomes. So a caller that assembles a page by
     * lines does not put a wrapped paragraph back together to split it again.
     *
     * @return list<string>
     */
    private static function wrapped(string $text, string ...$rest): array
    {
        return explode("\n", self::wrap($rest === [] ? $text : sprintf($text, ...$rest)));
    }
}
