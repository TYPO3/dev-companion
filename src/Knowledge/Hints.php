<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Knowledge;

use Symfony\Component\Finder\Finder;
use TYPO3\DevCompanion\Paths;
use TYPO3\DevCompanion\Search\TermSearch;
use TYPO3\DevCompanion\Search\Text;

/**
 * Loads hints from the JSON files under
 * knowledge/hints/ and matches them against paths/topics.
 *
 * Which domain a hint answers from is the `domains` field of the entry, not the
 * file it sits in. The file name was both jobs at once for as long as there was
 * one file per domain. The cost of that was a hint of two domains with nowhere
 * to go: it went into `general.json`, whose domain every query there is
 * selects. The file is the subject now, one per subject, named after it, and no
 * hint is `any`.
 *
 * @phpstan-type Hint array{id: string, title: string, domains: array<int, string>, appliesTo: array<int, string>, hints: array<int, array{text: string, since: ?int, until: ?int, scope: ?Scope}>, category: string, scope: ?Scope}
 */
final class Hints
{
    /**
     * The two categories that describe the TYPO3 backend's own interface.
     *
     * They have that name because they read as general otherwise. The Sass
     * structure, the `--typo3-*` custom properties and the Lit components are
     * the backend's, and a frontend theme that follows them follows the wrong
     * conventions. Every other category, PHP, Fluid, TypoScript, is true for
     * whatever somebody writes in it.
     */
    public const CATEGORY_CSS = 'Backend CSS';

    /**
     * Both halves in the heading, because a caller says the second one.
     *
     * The sources are TypeScript and the conventions are TypeScript's. But a
     * `.js` file is what the backend ships, and "javascript" is what somebody
     * types who has not opened `Build/Sources/` yet. A heading that names only
     * the source reads as somebody else's subject.
     */
    public const CATEGORY_TYPESCRIPT = 'Backend TypeScript and JavaScript';

    /**
     * Each domain's name where a caller reads it.
     *
     * The domain is the vocabulary the matcher selects by and the label is the
     * heading an answer prints. They are two fields because they change for
     * different reasons. `Domains::CSS` is what a `.scss` path detects as,
     * while "Backend CSS" is a sentence to somebody who has to hear whose
     * conventions these are.
     *
     * @var array<string, string>
     */
    private const DOMAIN_LABELS = [
        Domains::PHP => 'PHP',
        Domains::TYPOSCRIPT => 'TypoScript',
        Domains::FLUID => 'Fluid',
        Domains::TYPESCRIPT => self::CATEGORY_TYPESCRIPT,
        Domains::CSS => self::CATEGORY_CSS,
        Domains::XLIFF => 'Labels',
        Domains::DOCS => 'Documentation',
        Domains::ANY => 'General',
    ];


    /**
     * What the search reads a hint by, and what each field is worth.
     *
     * `appliesTo` was long the only one, and the cost of that is what put this
     * here. A hint was reachable through the handful of keywords somebody
     * thought of at the time, and its own 200 words were invisible. The
     * statements a hint consists of are the part that names the symptom, «the
     * failure is a service-not-found at request time». A caller who arrives
     * with the symptom is the caller the hint is for.
     *
     * The hand-kept vocabulary still outweighs the prose, so where somebody
     * anticipated the words, that hint is what comes back.
     *
     * @var array<string, int>
     */
    private const FIELD_WEIGHTS = ['title' => 4, 'appliesTo' => 4, 'text' => 1];

    /**
     * Share of the query a hint's own words have to cover to answer on their
     * own, when no `appliesTo` pattern matched. Below it the hint mentions the
     * subject rather than is about it.
     *
     * A share is what this is, so it applies only where there is a part of the
     * query the hint does not contain. `coversEveryTerm()` is the other way past
     * the floor. The two together are what keep the number a statement about
     * the query rather than about the hint's length.
     *
     * `bin/cli hints:probe` prints a hit's coverage against it. How near the
     * floor a hit stands is what says whether the next statement in the corpus
     * takes it away, `D-ANS-115`.
     */
    public const MIN_COVERAGE = 0.5;

    /**
     * Hint length that still counts for what its terms say.
     *
     * It was the mean hint body, so the ordinary hint stays undamped and the
     * outliers are what this corrects. They are why it exists: hint bodies have
     * no cap and differ by more than twenty times, from thirty words to over a
     * thousand. Without it the longest hint in the corpus answered "file upload
     * storage configuration" at full confidence. A text that long contains
     * every one of those words somewhere.
     *
     * The corpus has since grown past it and the number stayed, because the
     * sweep behind it says it should. Measured again on 2026-09-02 at a mean of
     * 302 words over 164 hints. Recall is whole anywhere from 20 to 500, and at
     * 505 «how do I write a good sonnet» gets an answer. The range was 120 to
     * 320 at a mean of 266, so growth widened it at both ends. More hints
     * dilute an outlier rather than sharpen it, and 200 is nearer the middle of
     * it than on the day of the choice. It is a floor the ordinary hint sits
     * above now rather than the mean it started as. MAX_MEAN_BODY_WORDS is what
     * says when to measure again.
     */
    public const UNDILUTED_WORDS = 200;

    /**
     * The mean hint body at which the sweep above runs again.
     *
     * It read as a predicted failure and is not one. The two measurements there
     * are 266 and 302 words, and the safe range for UNDILUTED_WORDS widened
     * between them rather than closed. The number says when the corpus has
     * moved far enough that the range is worth a second measurement. So it sits
     * about a growth spurt above the last measurement, `D-ANS-138`.
     *
     * Nothing reads it at answer time. `bin/cli hints:coverage` reports against
     * it and `HintsTest` fails on it. When it does the fix is to run the sweep
     * again and write what it found here, never to raise this number alone.
     */
    public const MAX_MEAN_BODY_WORDS = 340;

    /**
     * The subjects the hints cover, one per file below knowledge/hints/.
     *
     * The description of typo3_hint_lookup lists them, because a client that
     * defers the tool searches its description for the subject and nothing
     * else this server sends — `D-AUD-019`. Read off the directory, so the
     * list cannot say anything the corpus does not.
     *
     * @return array<int, string>
     */
    public static function subjects(): array
    {
        $subjects = [];
        foreach (Finder::create()->files()->in(Paths::knowledge() . '/hints')->depth(0)->name('*.json')->sortByName() as $file) {
            $subjects[] = str_replace('-', ' ', $file->getFilenameWithoutExtension());
        }

        return $subjects;
    }

    /**
     * @param int|array<int, int>|null $target
     * @return array<int, Hint>
     */
    public static function load(int|array|null $target = null): array
    {
        $hints = [];
        foreach (Finder::create()->files()->in(Paths::knowledge() . '/hints')->depth(0)->name('*.json')->sortByName() as $file) {
            $decoded = json_decode((string) file_get_contents($file->getPathname()), true);
            if (!is_array($decoded)) {
                throw new \RuntimeException(sprintf('Invalid hints/%s', $file->getFilename()));
            }

            foreach ($decoded as $entry) {
                $domains = array_map('strval', $entry['domains'] ?? []);
                if ($domains === []) {
                    throw new \RuntimeException(sprintf(
                        'hints/%s: %s names no domain, so no query selects it.',
                        $file->getFilename(),
                        $entry['id'] ?? '?',
                    ));
                }

                $hints[] = [
                    'id' => (string) $entry['id'],
                    'title' => (string) $entry['title'],
                    'domains' => $domains,
                    'appliesTo' => array_map('strval', $entry['appliesTo'] ?? []),
                    'hints' => array_map(self::statement(...), $entry['hints'] ?? []),
                    // The first domain is the one an answer files the hint
                    // under. A hint that crosses domains answers from all of
                    // them and prints under one. Which one that is is a
                    // judgment its author makes with the order.
                    'category' => self::label($domains[0]),
                    'scope' => isset($entry['scope']) ? Scope::from((string) $entry['scope']) : null,
                ];
            }
        }

        return self::forVersion($hints, $target);
    }

    /**
     * What every hint's body weighs, in words, by id.
     *
     * The length the dilution weight reads against, and the same length it
     * applies to at answer time. The whole body is one field, so the number a
     * report prints and the number the matcher damps by are the same number.
     *
     * @return array<string, int>
     */
    public static function bodyWords(): array
    {
        $words = [];
        foreach (self::load() as $hint) {
            $words[$hint['id']] = str_word_count(implode(' ', array_column($hint['hints'], 'text')));
        }

        return $words;
    }

    /**
     * One statement, with the versions it is true for.
     *
     * A bare string is the ordinary case and means "everywhere this knowledge
     * base reaches". Only a statement that stops to be true somewhere has to
     * say where, and it says it as data rather than in the sentence. So the
     * sentence stays the same sentence on every version it is true for, and a
     * filter, a render and a check can read the range.
     *
     * `scope` is the same idea for which kind of work a statement obliges
     * rather than which version it is true on. It sits here for the same reason.
     * One sentence in an otherwise transferable hint is what a changelog
     * obligation is. A split of the hint to say so would copy the six
     * statements around it. Absent means Scope::Any. An API that throws is an
     * API that throws, in the core and in a sitepackage alike.
     *
     * @return array{text: string, since: ?int, until: ?int, scope: ?Scope}
     */
    private static function statement(mixed $entry): array
    {
        if (!is_array($entry)) {
            return ['text' => (string) $entry, 'since' => null, 'until' => null, 'scope' => null];
        }

        return [
            'text' => (string) ($entry['text'] ?? ''),
            'since' => isset($entry['since']) ? (int) $entry['since'] : null,
            'until' => isset($entry['until']) ? (int) $entry['until'] : null,
            'scope' => isset($entry['scope']) ? Scope::from((string) $entry['scope']) : null,
        ];
    }

    /**
     * The same hints with every statement that is not true on the target
     * removed, and a hint that has nothing left removed with them.
     *
     * The target is one major, or the several a repository serves at once. A
     * statement kept for the range is one that is true on at least one of them.
     * An extension that declares `^13.4 || ^14.3` has to know both. The rule
     * that arrived in 14 and the one that is still true on 13. A drop of either
     * makes the other read as the whole answer. Which majors a statement applies to
     * it says beside itself, as always.
     *
     * @param array<int, Hint> $hints
     * @param int|array<int, int>|null $target
     * @return array<int, Hint>
     */
    public static function forVersion(array $hints, int|array|null $target): array
    {
        $targets = is_array($target) ? array_values($target) : ($target === null ? [] : [$target]);
        if ($targets === []) {
            return $hints;
        }

        $kept = [];
        foreach ($hints as $hint) {
            $statements = array_values(array_filter(
                $hint['hints'],
                static function (array $statement) use ($targets): bool {
                    foreach ($targets as $major) {
                        if (Versions::appliesTo($statement['since'], $statement['until'], $major)) {
                            return true;
                        }
                    }

                    return false;
                },
            ));
            if ($statements === []) {
                continue;
            }
            $hint['hints'] = $statements;
            $kept[] = $hint;
        }

        return $kept;
    }

    /**
     * One hint by its id, for the tools that give a fixed piece of guidance
     * with their own answer. They do not wait for a query that matches.
     *
     * @param int|array<int, int>|null $target
     * @return Hint|null
     */
    public static function byId(string $id, int|array|null $target = null): ?array
    {
        foreach (self::load($target) as $hint) {
            if ($hint['id'] === $id) {
                return $hint;
            }
        }

        return null;
    }

    /**
     * Matches hints against paths and task text, restricted to the domains the
     * input actually touches.
     *
     * A hint asked for by id comes back as it is. A match is a guess about what
     * the caller meant; an id is not. The index every answer contains exists so
     * that a name can replace a guess at the words.
     *
     * @param array<int, string> $paths
     * @param int|array<int, int>|null $target
     * @return array{
     *     matchedHints: array<int, array<string, mixed>>,
     *     domains: array<int, string>,
     *     withheldCategories: array<int, string>,
     *     availableHints: array<int, array{id: string, title: string, category: string}>,
     *     availableHintsWithheld: int
     * }
     */
    public static function find(array $paths, string $task, int $limit, ?string $id = null, int|array|null $target = null, bool $index = true): array
    {
        $id = trim((string) $id);
        if ($id !== '') {
            $hint = self::byId($id, $target);

            // A miss lists every id there is, because nothing narrows it and
            // because a miss that says nothing looks like a subject nobody
            // wrote down. R-ANS-006, and not what the bound below is about.
            if ($hint === null) {
                return [
                    'matchedHints' => [],
                    'domains' => [],
                    'withheldCategories' => [],
                    'availableHints' => self::index(null, [], $target),
                    'availableHintsWithheld' => 0,
                ];
            }

            // A hit lists what stands beside the hint in its own domains. That
            // list is what 21 measured calls spent two thirds of their answer
            // on. So it stays back unless the caller asks, and the count is
            // what says it was there, D-ANS-075.
            $beside = self::index($hint['domains'], [$id], $target);

            return [
                'matchedHints' => [$hint],
                // Nothing came from paths or a task, so the answer claims
                // nothing about them.
                'domains' => [],
                'withheldCategories' => [],
                'availableHints' => $index ? $beside : [],
                'availableHintsWithheld' => $index ? 0 : count($beside),
            ];
        }

        $task = trim($task);
        // Kept apart as well as together. A pattern matches against the two
        // halves by different rules, because only one of them ends its words,
        // scoreKeywords().
        $pathsText = mb_strtolower(implode("\n", $paths));
        $taskText = mb_strtolower($task);
        $haystack = mb_strtolower(implode("\n", array_merge($paths, [$task])));
        $backendModule = Domains::namesBackendModule($paths, $task);
        $backendOnly = $backendModule || Domains::namesOnlyTheBackend($paths, $task);

        $domains = Domains::detect($paths, $task);
        $selected = Domains::hintDomains($domains);

        // Where the task is about the website, the two backend UI domains stay
        // back rather than apply. An absent answer sends the caller to the
        // frontend documentation. An inverted one sends them to rewrite a theme
        // that works against the backend's tokens. What stays back is a hint
        // whose domains are those two and nothing else, because that is what
        // makes it the backend's design system. A build of a sitepackage's
        // assets and a contrast scan of a site come in the same words and are
        // not that hint. They say so with a third domain (`D-KNW-033`).
        $backendUi = [Domains::CSS, Domains::TYPESCRIPT];
        $withheld = [];
        $withholding = Domains::namesTheFrontend($paths, $task);
        if ($withholding) {
            $withheld = array_map(
                self::label(...),
                array_values(array_intersect($selected, $backendUi)),
            );
        }

        $inDomain = [];
        $outside = [];
        foreach (self::load($target) as $hint) {
            if ($withholding && array_diff($hint['domains'], $backendUi) === []) {
                continue;
            }
            if (array_intersect($hint['domains'], $selected) !== []) {
                $inDomain[] = $hint;
                continue;
            }
            $outside[] = $hint;
        }
        $candidates = array_merge($inDomain, self::crossingTheGate($outside, $inDomain, $taskText));
        if ($backendOnly) {
            // "sitepackage" is ownership context and "records" are what a
            // backend task works on. Neither asks for the package's frontend
            // layout or for rendering records on a page. Those two large hints
            // otherwise displace what the task explicitly named. They win on
            // their bodies rather than on their vocabulary, because a
            // sitepackage layout uses the words of the backend that administers
            // it.
            $excluded = [];
            if (!self::asksForFrontendRendering($haystack)) {
                $excluded[] = 'frontend-records';
            }
            if (!self::asksForPackageLayout($haystack)) {
                $excluded[] = 'sitepackage-layout';
            }
            if (!self::asksForInitialContent($haystack)) {
                $excluded[] = 'sitepackage-initial-content';
            }
            $candidates = array_values(array_filter(
                $candidates,
                static fn(array $hint): bool => !in_array($hint['id'], $excluded, true),
            ));
        }

        // The weights run over the candidates rather than over every hint there
        // is, so a term says what it separates within the domains under search.
        $searchable = array_map(self::searchable(...), $candidates);
        $weights = TermSearch::weights(TermSearch::terms($task), $searchable);
        $askedFor = array_sum($weights);

        $scored = [];
        // What the floor turns away, kept where it scored rather than dropped.
        // It is the second half of the index, and the score is the only thing
        // that orders it, `D-ANS-075`.
        $refused = [];
        foreach ($candidates as $index => $hint) {
            $keywords = self::scoreKeywords($hint, $taskText, $pathsText);
            [$score, $covered, $matchedTerms] = TermSearch::score(
                $searchable[$index],
                $weights,
                self::FIELD_WEIGHTS,
                self::UNDILUTED_WORDS,
            );
            $coverage = $askedFor > 0.0 ? $covered / $askedFor : 0.0;

            // Two ways in, and they answer different questions. A matched
            // pattern means somebody anticipated these words, or the caller
            // named a path, which no term match can read. Coverage means the
            // hint is about the question whether or not anybody anticipated it.
            if ($keywords === 0 && !self::coversEveryTerm($matchedTerms, $weights) && $coverage < self::MIN_COVERAGE) {
                $refused[] = ['hint' => $hint, 'score' => $score];
                continue;
            }

            // How it got here travels with it. Nothing in an answer reads it.
            // `bin/cli hints:probe` does, and a matcher that cannot say why it
            // returned something is one nobody can tune without a guess. The
            // weights are the query's rather than this hint's, and they are
            // here because the question a probe opens with is which word
            // decided. A term is worth what it separates within the candidates.
            // So an unrelated statement with a common word in it makes that
            // word less weight for every query with it, `D-ANS-115`. `paths` is
            // the given paths a pattern reaches one by one, which a brief
            // spreads its slots over (`D-GUI-036`).
            $hint['matchedOn'] = [
                'keywords' => $keywords,
                'score' => $score,
                'coverage' => $coverage,
                'terms' => $matchedTerms,
                'weights' => $weights,
                'paths' => array_values(array_filter(
                    $paths,
                    static fn(string $path): bool => self::scoreKeywords($hint, '', mb_strtolower($path)) > 0,
                )),
            ];
            $scored[] = ['hint' => $hint, 'keywords' => $keywords, 'score' => $score];
        }

        // Answering first, then curation. A pattern says somebody anticipated
        // these words, or, for a path, only that the caller stands somewhere
        // the hint claims. The score says the hint's own words are about the
        // question. A hint with a score of zero has answered nothing, and it
        // outranked hints that had. `system-extension-boundaries` is what made
        // that visible. It claims `typo3/sysext/` and `sysext`, so it matched
        // 19 characters' worth on every core path there is and scored 0 on
        // every measured query. It stood second on a FAL question above
        // `fal-basics` and `fal-storages-drivers`. The two false positives of
        // `D-ANS-060` are the same shape and this is the tier order that
        // question left open. Within each half the old order stands, so a hint
        // that answers and had a pattern still comes before one that only
        // answers. The longer pattern is the more specific claim, and
        // `D-ANS-050` still decides what a pattern reaches. The keywords tier
        // is above the score, so first place usually settles before any term
        // weight comes in. That is what makes a test that names the first hit a
        // claim about that hint rather than about the rest of the corpus
        // (`D-ANS-124`).
        usort($scored, static function (array $a, array $b): int {
            return ($b['score'] > 0 ? 1 : 0) <=> ($a['score'] > 0 ? 1 : 0)
                ?: $b['keywords'] <=> $a['keywords']
                ?: $b['score'] <=> $a['score']
                ?: strcmp($a['hint']['title'], $b['hint']['title']);
        });
        if ($backendModule) {
            usort($scored, static function (array $a, array $b): int {
                $aModule = $a['hint']['id'] === 'backend-modules';
                $bModule = $b['hint']['id'] === 'backend-modules';

                return $bModule <=> $aModule;
            });
        }

        $matchedHints = array_map(
            static fn(array $entry): array => $entry['hint'],
            array_slice($scored, 0, $limit)
        );

        return [
            'matchedHints' => $matchedHints,
            'domains' => $domains,
            'withheldCategories' => $withheld,
            // What there was to find, minus what the search found. A caller
            // whose query has other words than the hint cannot tell that from a
            // subject nobody wrote down, and tries other words either way. The
            // answer that matched three hints about something else leaves it in
            // exactly that position. It has not even an empty result to read as
            // an absence (`D-KNW-055`).
            'availableHints' => self::available($scored, $refused, $limit),
            // Nothing stays back from a query call. What it contains is the
            // matcher's own rank of what it just scored, which is the list
            // behind D-ANS-075.
            'availableHintsWithheld' => 0,
        ];
    }

    /**
     * The hints outside the selected domains a symptom reaches anyway.
     *
     * A task names the layer it is in. A symptom names the layer the failure
     * showed in, and the mechanism that explains it lives in another. So a hint
     * crosses on a phrase somebody put on it by hand, and only where no
     * selected hint claims that phrase too. Without the claim check, "unit
     * test" puts test doubles back into a query about a `.ts` test and undoes
     * `D-KNW-067`. `D-ANS-084` has the measurement and the wider rules it
     * ruled out. Only the task text counts: a path states its own domain in
     * its extension.
     *
     * @param array<int, Hint> $outside
     * @param array<int, Hint> $inDomain
     * @return array<int, Hint>
     */
    private static function crossingTheGate(array $outside, array $inDomain, string $task): array
    {
        $claimed = [];
        foreach ($inDomain as $hint) {
            foreach (self::spelledOutPhrases($hint, $task) as $phrase) {
                $claimed[$phrase] = true;
            }
        }

        return array_values(array_filter(
            $outside,
            static fn(array $hint): bool => array_diff_key(
                array_flip(self::spelledOutPhrases($hint, $task)),
                $claimed,
            ) !== [],
        ));
    }

    /**
     * The hand-kept phrases of a hint the task writes out, each reduced to its
     * terms. So two hints that claim one phrase in different word forms claim
     * the same phrase. `javascript-unit-tests` contains "unit test" and
     * `unit-test-doubles` contains "unit tests", and compared as written those
     * are two.
     *
     * A pattern of one word is not one of these. That is what a hint sits under
     * rather than what somebody anticipated as a question, `icon`, `menu`,
     * `fal`. A single word is what the domain gate is there to place.
     *
     * @param array<string, mixed> $hint
     * @return array<int, string>
     */
    private static function spelledOutPhrases(array $hint, string $task): array
    {
        $spelled = [];
        foreach ($hint['appliesTo'] as $pattern) {
            $normalized = mb_strtolower((string) $pattern);
            // A path is not a phrase somebody anticipated as a question. It
            // states its domain in its extension, which the gate already has.
            if (str_contains($normalized, '/') || str_contains($normalized, '\\')) {
                continue;
            }
            // And one word is what a hint sits under rather than a phrase. To
            // place one is what the domain gate is for. Counted in terms rather
            // than in spaces, so a quoted error message is the phrase it reads
            // as, `D-KNW-145`.
            $terms = TermSearch::terms($normalized);
            if (count($terms) < 2) {
                continue;
            }
            if (TermSearch::containsWord($task, $normalized)) {
                $spelled[] = implode(' ', $terms);
            }
        }

        return $spelled;
    }

    private static function asksForFrontendRendering(string $haystack): bool
    {
        foreach ([
            'frontend', 'front-end', 'front end', 'page rendering', 'page template',
            'content element', 'detail view', 'list view', 'route enhancer',
        ] as $marker) {
            if (Text::containsWord($haystack, $marker)) {
                return true;
            }
        }

        return false;
    }

    private static function asksForPackageLayout(string $haystack): bool
    {
        foreach ([
            'sitepackage layout', 'site package layout', 'directory structure',
            'folder structure', 'page layout', 'backend layout',
        ] as $marker) {
            if (Text::containsWord($haystack, $marker)) {
                return true;
            }
        }

        return false;
    }

    private static function asksForInitialContent(string $haystack): bool
    {
        foreach ([
            'initial content', 'initialisation/', 'extension:setup', 'seed content',
            'ship content', 'data.t3d', 'data.xml', 'impexp', 'distribution',
        ] as $marker) {
            if (Text::containsWord($haystack, $marker)) {
                return true;
            }
        }

        return false;
    }

    /**
     * The candidates this query left over, closest first.
     *
     * The rank is the matcher's own and exists at the moment the index builds,
     * so nothing here computes an order. What the limit cut keeps the order of
     * the cut, and what the floor turned away follows by score. The index used
     * to be a second read of the corpus in file order (`D-ANS-075`). The two
     * tiers do not merge into one sort, because a refused hint can outscore an
     * admitted one. Admission is the floor's judgement, a score is not.
     *
     * @param array<int, array{hint: array<string, mixed>, keywords: int, score: int}> $scored
     * @param array<int, array{hint: array<string, mixed>, score: int}> $refused
     * @return array<int, array{id: string, title: string, category: string}>
     */
    private static function available(array $scored, array $refused, int $limit): array
    {
        usort($refused, static function (array $a, array $b): int {
            return $b['score'] <=> $a['score']
                ?: strcmp($a['hint']['title'], $b['hint']['title']);
        });

        return array_map(
            static fn(array $entry): array => self::reference($entry['hint']),
            array_merge(array_slice($scored, $limit), $refused),
        );
    }

    /**
     * Every hint there is, by id and title, optionally narrowed to domains and
     * without the ones an answer already contains in full.
     *
     * This is the id path, where nothing matched and there is no rank to order
     * by. A query answers from what it scored instead, available().
     *
     * The target is what the caller is on, so the index is what that caller can
     * ask for. Read without one it named ids `byId()` then refuses. The answer
     * offered `record-routing` on 12 in the same breath as the line that there
     * is no such hint.
     *
     * @param array<int, string>|null $domains
     * @param array<int, string> $except
     * @param int|array<int, int>|null $target
     * @return array<int, array{id: string, title: string, category: string}>
     */
    private static function index(?array $domains, array $except = [], int|array|null $target = null): array
    {
        $index = [];
        foreach (self::load($target) as $hint) {
            if ($domains !== null && array_intersect($hint['domains'], $domains) === []) {
                continue;
            }
            if (in_array($hint['id'], $except, true)) {
                continue;
            }
            $index[] = self::reference($hint);
        }

        return $index;
    }

    /**
     * What an entry of the index is. Enough to ask for the hint by name, and
     * the category so a caller can tell whose subject it is.
     *
     * @param array<string, mixed> $hint
     * @return array{id: string, title: string, category: string}
     */
    private static function reference(array $hint): array
    {
        return [
            'id' => (string) $hint['id'],
            'title' => (string) $hint['title'],
            'category' => (string) $hint['category'],
        ];
    }

    /**
     * Groups matched hints into sections, keeps each hint's relative order
     * within a section and orders sections by the known section order.
     *
     * @param array<int, array<string, mixed>> $hints
     * @return array<int, array{category: string, hints: array<int, array<string, mixed>>}>
     */
    public static function groupByCategory(array $hints): array
    {
        $grouped = [];
        foreach ($hints as $hint) {
            $grouped[$hint['category']][] = $hint;
        }

        $order = array_values(self::DOMAIN_LABELS);
        $rank = static function (string $category) use ($order): int {
            $index = array_search($category, $order, true);
            return $index === false ? count($order) : $index;
        };

        $sections = [];
        foreach ($grouped as $category => $sectionHints) {
            $sections[] = ['category' => (string) $category, 'hints' => $sectionHints];
        }

        usort($sections, static function (array $a, array $b) use ($rank): int {
            return $rank($a['category']) <=> $rank($b['category'])
                ?: strcmp($a['category'], $b['category']);
        });

        return $sections;
    }

    /**
     * The fields of a hint the matcher reads, keyed the way FIELD_WEIGHTS
     * names them.
     *
     * @param Hint $hint
     * @return array<string, string>
     */
    private static function searchable(array $hint): array
    {
        return [
            'title' => (string) $hint['title'],
            'appliesTo' => implode("\n", $hint['appliesTo']),
            'text' => implode("\n", array_column($hint['hints'], 'text')),
        ];
    }

    /**
     * Whether the hint's own words cover the whole query rather than part of it.
     *
     * MIN_COVERAGE asks what share of the query a hint accounts for. The
     * dilution weight damps that share by how much other text stood around the
     * terms. Where every term is in the hint there is no share left to doubt.
     * So a damp there turns a full cover into a partial one. That took a body
     * past `UNDILUTED_WORDS * e` words out of queries it used to answer, at a
     * stroke rather than by degrees. Dilution stays where it is worth its cost,
     * which is the partial cover. `D-ANS-025` is the sweep.
     *
     * @param array<string, string> $matchedTerms
     * @param array<string, float> $weights
     */
    private static function coversEveryTerm(array $matchedTerms, array $weights): bool
    {
        // A query with no terms of its own, paths alone, covers nothing rather
        // than everything. Otherwise silence would admit every candidate there
        // is.
        return $weights !== [] && count($matchedTerms) === count($weights);
    }

    /**
     * How much of the curated vocabulary the query spells out.
     *
     * This runs the other way round from the term score beside it. The search
     * looks for the pattern in the query, not for the query in the hint. A
     * pattern is a phrase or a path fragment, and what makes it a match is that
     * the caller named it. A longer pattern is the more specific claim and
     * counts for more. The two halves of the query take different questions,
     * which is the whole of what `D-ANS-050` left here. A sentence ends its
     * words and a path does not, so the task text answers for the word and the
     * paths for the prefix. A pattern in both is still one match.
     *
     * @param Hint $hint
     */
    private static function scoreKeywords(array $hint, string $task, string $paths): int
    {
        $score = 0;
        foreach ($hint['appliesTo'] as $pattern) {
            $normalized = mb_strtolower($pattern);
            // A pattern with punctuation is a path fragment or a token,
            // `Classes/Resource/`, `.xlf`, `lll:`. It is specific enough that
            // it cannot land by accident, while an anchor at a word boundary
            // would break on the punctuation itself. A pattern that is a bare
            // word gets the same treatment a query term does, because it goes
            // wrong the same way. `fal` matched "falsch" as a plain substring
            // and handed the File Abstraction Layer to a question about a
            // label.
            $matched = preg_match('/^[\p{L}\p{N} ]+$/u', $normalized) === 1
                ? TermSearch::containsWord($task, $normalized) || TermSearch::contains($paths, $normalized)
                : str_contains($task, $normalized) || str_contains($paths, $normalized);
            if ($matched) {
                $score += strlen($normalized);
            }
        }

        return $score;
    }

    /**
     * A domain's name in an answer. A domain nobody named a label for prints as
     * it stands, which is how a new one announces itself.
     */
    public static function label(string $domain): string
    {
        return self::DOMAIN_LABELS[$domain] ?? ucfirst($domain);
    }
}
