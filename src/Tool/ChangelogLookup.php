<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use Symfony\Component\Finder\Finder;
use TYPO3\DevCompanion\Installation\Changelog;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Knowledge\Versions;
use TYPO3\DevCompanion\Manual\CoreChangelog;
use TYPO3\DevCompanion\Result\Miss;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;
use TYPO3\DevCompanion\Result\Unsupported;
use TYPO3\DevCompanion\Search\LabelSearch;

/**
 * What a TYPO3 version changed, from the changelog docs.typo3.org renders.
 *
 * The one question the knowledge base cannot answer from conventions. What a
 * given release broke, deprecated or added is a list. docs.typo3.org renders
 * it after every merge, and every installation ships the source of it on
 * disk, which is where the answer comes from when docs.typo3.org does not
 * answer.
 */
final class ChangelogLookup extends ReadOnlyTool
{
    /** The entries come from docs.typo3.org, and from disk only where it did not answer. */
    protected const OPEN_WORLD = true;

    /**
     * What an entry that states no removal leaves unsaid.
     *
     * The removal version is what an upgrade audit decides on, and an empty
     * field beside a populated one reads as "no removal planned". That is the
     * silence-as-verdict failure `D-ANS-009` stands against. So the rule that
     * covers the silence travels with the answer as data and not only as text,
     * which is what `R-ANS-002` stands against. It stands as a statement and
     * never applies per entry. A number derived from the rule would have been
     * wrong where the core kept an entry that skips a major.
     */
    private const REMOVAL_RULE = 'A deprecated API keeps working until the next major release. An entry that '
        . 'states a removal version overrides that, and some state one more than a major away. An empty removal '
        . 'is what the entry states, not a promise that no removal is planned.';

    public static function name(): string
    {
        return 'typo3_changelog_lookup';
    }

    public static function title(): string
    {
        return 'Search the core changelog';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        return [Source::Packages, Source::Network];
    }


    public static function description(): string
    {
        return 'Search the TYPO3 changelog: one entry per breaking change, deprecation, feature and important note, in the version of its release. This reads the entries. An entry for a core patch of your own is the other direction, and it is typo3_rule_lookup with documentId "core/contribution/changelog". Answers "what did this version deprecate", "what changed about X", "which release introduced Y". This is the first stop when you build on a major you have not built on recently. What separates a current answer from a two-major-old one stands here and almost nowhere else. A deprecation names the version it stops to work in where the entry states one, and the rule that answers the rest beside it. The tool reads the entries from docs.typo3.org, which renders them after every merge. So a version you have not installed and a change merged today are both in reach. Where docs.typo3.org does not answer, it reads the core package on disk. An entry has to contain every word of the query; narrow further with type and version. A version and a type with the query omitted list whole under a raised limit. That is the deprecation sweep of one major in a single call. A method or class you found in the code is a query of its own. An identifier reaches the entries that name it, whether or not the change has its title. A PHP class or method does so in every version, by the classes docs.typo3.org lists for each entry. Any other identifier, a constant or a configuration key, does so only where the installation answers for the version, from the text on disk.';
    }

    public static function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => ['type' => 'string', 'description' => 'Words the entry has to contain, matched against its file name and the words that name spells. Where no entry contains all of them by name, the search reads the title inside the file as well. That reaches a method name the file name leaves out. A class, method or constant name reaches the entries that write it in their text. So you ask for a removed API by the identifier you have, in any spelling: bare, qualified by its class, or fully qualified. The issue number is among the words of a file name. So a deprecation\'s own number reaches every entry filed under it, the Feature that announced the replacement with its release version among them. When nothing contains all of them there either, the answer names the largest part of the query that does reach entries. That is what to ask again with. Omit to list a version or a type as a whole.'],
                'type' => ['type' => 'string', 'enum' => ['breaking', 'deprecation', 'feature', 'important'], 'description' => 'Restrict to one kind of change. Breaking and deprecation are what affects code you have.'],
                'version' => ['type' => 'string', 'description' => 'Restrict to a version, by prefix: "14" covers 14.0 through 14.3.x, "13.4" covers 13.4 and 13.4.x.'],
                'targetVersion' => ['type' => 'string', 'description' => 'The same as version, under the word the other tools take. Where a call passes both, version answers.'],
                'excludeTags' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'Leave out the entries with any of these index tags. A package that ships no PHP sweeps with PHP-API here, because those entries are about calls it cannot make.'],
                'tags' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'Restrict to entries with any of these index tags, together with tag where both are passed. A package sweeps the major once with the kinds of file it ships, for example TypoScript, TSConfig, Fluid, YAML and Frontend, rather than reads every entry. Such a filter leaves out an entry tagged only with its system extension, the deprecation of ext_emconf.php among them. So ask for each file the package ships by its name, as a query of its own.'],
                'tag' => ['type' => 'string', 'description' => 'Restrict to entries with this index tag. "ext:form" is the system extension a change is in. "FullyScanned" or "NotScanned" is what the Extension Scanner has a matcher for. "PHP-API", "TCA", "Backend" and "Frontend" are the surface. This bounds one question inside a version and a type. The sweep of a major does not need it. That version and type come back whole under a raised limit, and every entry lists its own tags to read by. The changelog says nothing about which third-party extension a change affects, so an extension key of your own matches no tag.'],
                'paths' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'The PHP of your own code, as files or directories, absolute or relative to the directory the session runs in. The answer keeps the entries that name a class this PHP imports or writes fully qualified, and each one names the files. It also keeps the entries that name no class at all, because nothing here can compare those with PHP. That is the sweep of a major compared with the code in one call: pass the package\'s Classes directory with the version and the type.'],
                'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 200, 'default' => 20, 'description' => 'Maximum number of entries. Raise it to list a version and a type whole. The largest covered major contains 128 deprecations, and that sweep is one call rather than one per tag.'],
            ],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::installationAnswer([
            'query' => Schema::string(),
            'matchCount' => Schema::integer('Entries that contain every word of the query and the tag, before the limit.'),
            'matchedIn' => Schema::string('Where the query matched. "name" is the entry names. "body" is where no name contained it and the inside of the file did. That is the title as the file states it, or an identifier the text writes. A body match can name the identifier and not be about it, so read the title of each. Returned where the answer contains entries.'),
            'tags' => Schema::listOf(Schema::string(), 'Every index tag the entries of this version and type have, with the ones already filtered by among them. Returned where the call named a tag, so you replace a tag that matched nothing with one that exists.'),
            'entries' => Schema::listOf(Schema::object([
                'type' => ['type' => 'string', 'enum' => ['Breaking', 'Deprecation', 'Feature', 'Important']],
                'version' => Schema::string('The version directory of its release.'),
                'issue' => Schema::string('Forge issue number.'),
                'title' => Schema::string(),
                'removal' => Schema::string('The version a Deprecation states the deprecated thing stops to work in, which is what an upgrade decides on. Empty on the other three types, and on a deprecation whose entry states none. That is most of a major and does not mean "no removal planned"; removalRule answers it there.'),
                'name' => Schema::string('The name of the entry\'s page, which as the query reaches this entry alone. An issue number can reach several, a Breaking and the Feature beside it.'),
                'description' => Schema::string('What changed, as the entry\'s own Description section states it: the names it removes or deprecates. Returned where the call reached one entry, like migration, and empty otherwise.'),
                'impact' => Schema::string('What the change does to code that still uses the old way, as the entry\'s own Impact section states it. Returned where the call reached one entry, like migration, and empty otherwise.'),
                'migration' => Schema::string('What to write instead, as the entry\'s own Migration section states it, code blocks included. Returned where the call reached one entry: by its name, or by any query that matched one. A sweep of seventy-five is a list of titles and not seventy-five migrations. Empty on every entry of a longer answer, and on an entry whose file states no migration.'),
                'tags' => Schema::listOf(Schema::string(), 'Index tags. FullyScanned or PartiallyScanned means the extension scanner has a matcher for it.'),
                'file' => Schema::string('Where to read the entry whole: an EXT: reference where the installation ships the entry, and the docs.typo3.org URL where it does not.'),
                'url' => Schema::string('The entry as docs.typo3.org renders it, on every entry.'),
                'publishedIn' => Schema::string('Which side the entry came from. "manual" is docs.typo3.org, which renders the changelog after every merge and is the ordinary source. "installation" is the core package on disk, read where docs.typo3.org did not answer or does not list the version. An entry for a major without a release yet moves either way.'),
                'touches' => Schema::listOf(Schema::object([
                    'class' => Schema::string('The class as the code spells it, without its namespace.'),
                    'files' => Schema::listOf(Schema::string(), 'The files that import it or write it fully qualified, in the form the call gave the path.'),
                ], ['class', 'files']), 'The classes of the code at paths this entry names. Empty where the call gave no paths, and on an entry that names no class.'),
            ], ['type', 'version', 'issue', 'title', 'name', 'removal', 'description', 'impact', 'migration', 'tags', 'file', 'url', 'publishedIn'])),
            'filesRead' => Schema::integer('The PHP files read at paths. Returned where the call gave paths, so 0 says that nothing was compared with the code.'),
            'termCounts' => Schema::termCounts('What each word of the query reaches on its own, inside the version and the type the call named. A word at 0 is the one that emptied the answer: a misspelt word, or nothing here contains its name. Returned on a miss that named words. These are counts and not a query; termSubsets is what you ask outright.'),
            'termCountsWithoutTheNarrowing' => Schema::termCounts('The same words counted over the whole changelog rather than inside the version and the type. Returned only where a word reaches there and nothing inside the narrowed set. Then the filter emptied this answer rather than the words: ask again without it.'),
            'termSubsets' => Schema::listOf(Schema::object([
                'terms' => Schema::listOf(Schema::string(), 'Words of the query, as a query to ask again with.'),
                'matchCount' => Schema::integer('Entries that contain every word of this subset, inside the same version and type.'),
            ], ['terms', 'matchCount']), 'The largest parts of the query that do reach entries, narrowest first. Every one of them, because the one a tie-break puts first is not always the one you look for. Withheld where the call names a tag. The count runs off the entry names and a tag sits inside the file. So a subset offered there promises entries the same call does not return.'),
            'removalRule' => Schema::string('When a deprecation stops to work where the entry itself does not say. Returned where the answer contains a deprecation.'),
            'versions' => Schema::listOf(Schema::string(), 'The versions this installation ships changelog entries for, newest first. Empty where no installation was found.'),
            'versionsFromTheManual' => Schema::listOf(Schema::string(), 'The versions read from docs.typo3.org, newest first, inside the version and the type the call named. Absent where docs.typo3.org did not answer, which is the one case this answer lacks a version rather than the changelog.'),
            'answeredBy' => Schema::answeredBy(self::answersFrom()),
        ], ['query', 'matchCount', 'entries', 'versions', 'answeredBy'], ['query']);
    }

    /**
     * The one system extension every match sits in, where the query never
     * named it.
     *
     * `extendToSubpages` is the TCA column and the natural word for inherited
     * frontend access restriction. The changelog answers it with a single 12.0
     * Breaking that removes an Indexed Search option that happens to spell it.
     * The answer is arguably correct, that area never saw a rework, and a
     * changelog records change events. But a session that started from the
     * column name and stopped there reads one hit as evidence about the area
     * (`feedback/2026-08-07-233553`).
     *
     * Only where the query does not name it. A caller who asks about indexed
     * search gets `ext:indexed_search` entries and learns nothing from a
     * reminder of it. Matched a word at a time, since nobody types the key with
     * its underscore.
     *
     * `ext:core` is never it. Most of what the changelog records is in there.
     * So "every one of these is in ext:core" is a statement about the corpus
     * rather than about the query.
     *
     * @param array<int, array<string, mixed>> $entries
     */
    private static function oneSystemExtension(array $entries, string $query): ?string
    {
        if ($entries === []) {
            return null;
        }

        $only = null;
        foreach ($entries as $entry) {
            $tags = array_values(array_filter(
                array_map('strval', $entry['tags'] ?? []),
                static fn(string $tag): bool => str_starts_with($tag, 'ext:'),
            ));
            // An entry in two of them is a change across system extensions and
            // says nothing about a wrong extension in the answer.
            if (count($tags) !== 1 || ($only !== null && $only !== $tags[0])) {
                return null;
            }
            $only = $tags[0];
        }

        $key = mb_strtolower(substr((string) $only, 4));
        if ($key === '' || $key === 'core') {
            return null;
        }

        $asked = mb_strtolower($query);
        foreach (explode('_', $key) as $word) {
            if (!str_contains($asked, $word)) {
                return $only;
            }
        }

        return null;
    }

    public static function answer(array $args): ToolResult
    {
        $query = trim((string) ($args['query'] ?? ''));
        $type = trim((string) ($args['type'] ?? ''));
        $version = trim((string) ($args['version'] ?? $args['targetVersion'] ?? ''));
        // Any of several tags in one call, so a sweep keeps the kinds of file a
        // package ships rather than reads the whole major (`D-ANS-189`).
        $wanted = array_values(array_unique(array_filter(
            array_map(static fn(mixed $one): string => trim((string) $one), [$args['tag'] ?? '', ...($args['tags'] ?? [])]),
            static fn(string $one): bool => $one !== '',
        )));
        $tag = implode('" or "', $wanted);
        $excluded = array_values(array_filter(
            array_map(static fn(mixed $one): string => trim((string) $one), $args['excludeTags'] ?? []),
            static fn(string $one): bool => $one !== '',
        ));
        $limit = (int) ($args['limit'] ?? 20);
        $paths = array_values(array_filter(
            array_map(static fn(mixed $one): string => trim((string) $one), $args['paths'] ?? []),
            static fn(string $one): bool => $one !== '',
        ));

        $terms = LabelSearch::terms($query);
        $installed = Changelog::versions();

        // One listing per covered major from docs.typo3.org, and null under a
        // major it did not answer for. A version an answered listing contains
        // is docs.typo3.org's, because it renders the changelog after every
        // merge and a package or a checkout is behind it. Every other version
        // on disk is the installation's: the ones below what the knowledge
        // covers, and the ones under a major docs.typo3.org did not answer for.
        // Offline, that is
        // the whole changelog the installation ships — `D-ANS-165`.
        $manual = new CoreChangelog();
        $listings = $manual->entries();
        $answered = array_filter($listings, static fn(?array $entries): bool => $entries !== null);
        $unread = array_keys(array_diff_key($listings, $answered));
        $all = [];
        $fromHost = [];
        foreach ($answered as $entries) {
            foreach ($entries as $entry) {
                $fromHost[$entry['version']] = true;
                $all[] = $entry + ['publishedIn' => 'manual'];
            }
        }
        foreach (Changelog::entries() as $entry) {
            if (!isset($fromHost[$entry['version']])) {
                $all[] = $entry + ['publishedIn' => 'installation', 'url' => CoreChangelog::url($entry['version'], $entry['key'])];
            }
        }
        if ($all === [] && $installed === []) {
            return Unsupported::because(
                $answered === []
                    ? 'no TYPO3 installation was found whose core package ships the changelog, and docs.typo3.org did not answer'
                    : 'no TYPO3 installation was found whose core package ships the changelog, and docs.typo3.org lists nothing',
                ['query' => $query],
            );
        }

        $narrowed = array_values(array_filter($all, static function (array $entry) use ($type, $version): bool {
            if ($version !== '' && !str_starts_with($entry['version'], $version)) {
                return false;
            }

            return $type === '' || $entry['type'] === ucfirst(strtolower($type));
        }));
        $ahead = [];
        foreach ($narrowed as $entry) {
            if ($entry['publishedIn'] === 'manual') {
                $ahead[] = $entry['version'];
            }
        }
        $ahead = array_values(array_unique($ahead));
        usort($ahead, static fn(string $a, string $b): int => version_compare($b, $a));

        $matching = LabelSearch::matchingEvery($narrowed, $terms);

        // The names answer first and the file only where they answered nothing.
        // So a call that hits today costs no read and nothing that matches today
        // stops to match. A read of every file costs an order of magnitude more
        // than a scan of the names. Where the names answer nothing there is no
        // answer to slow down. `D-ANS-041`, and `D-ANS-042` for what the same
        // read takes out of the body. Two things come out of that one read,
        // because the file is open either way. The title as the file states it,
        // which the name spells differently, and the identifiers the body
        // writes, which the name leaves out. The counts and subsets a miss
        // prints run over the same enriched entries, so they say what the
        // search covered. The manual's half of that read is free and its other
        // half is not. The listing already contains the stated title, so a title
        // search costs nothing there. The identifiers are in the body, and a
        // read of thousands of bodies over the network is the wrong side of a
        // minute. The listing names the PHP classes and members of each page,
        // and nothing else — `D-ANS-190`.
        $read = false;
        if ($matching === [] && $terms !== []) {
            $narrowed = array_map(
                static function (array $entry): array {
                    if ($entry['publishedIn'] === 'manual') {
                        return $entry + [
                            'title' => $entry['stated'],
                            'identifiers' => implode(' ', $entry['named']),
                        ];
                    }

                    /** @var array{file: string} $entry */
                    return $entry + ['identifiers' => implode(' ', Changelog::identifiers($entry))];
                },
                self::titled($narrowed),
            );
            $matching = LabelSearch::matchingEvery($narrowed, $terms);
            $read = $matching !== [];
        }

        // An installed entry's tags are inside the file, so a filter by one
        // costs a read of every entry that survived the type and the version.
        // That is 23 ms for the deprecations of one major, six hundred for the
        // whole changelog. That read is why it is a field of its own rather
        // than more words in the query. It bounds one question rather than a
        // sweep. A major comes back whole from the version and the type under
        // a raised `limit`, which `D-ANS-093` measured against eleven tag
        // calls. A manual entry lists its tags in the listing, so its half
        // of the filter reads nothing — `D-ANS-165`.
        $tags = [];
        if ($tag !== '') {
            $tagged = [];
            foreach ($matching as $entry) {
                $entryTags = self::tags($entry);
                foreach ($entryTags as $entryTag) {
                    $tags[$entryTag] = true;
                }
                foreach ($entryTags as $entryTag) {
                    foreach ($wanted as $one) {
                        if (strcasecmp($entryTag, $one) === 0) {
                            $tagged[] = $entry;
                            break 2;
                        }
                    }
                }
            }
            $matching = $tagged;
        }
        // A sitepackage ships no PHP, and the entries about a PHP hook were
        // most of what its tagged sweep returned (`D-ANS-189`).
        if ($excluded !== []) {
            $matching = array_values(array_filter($matching, static function (array $entry) use ($excluded): bool {
                foreach (self::tags($entry) as $carriedTag) {
                    foreach ($excluded as $one) {
                        if (strcasecmp($carriedTag, $one) === 0) {
                            return false;
                        }
                    }
                }

                return true;
            }));
        }
        // A review that got the 41 breaking entries of 15 compared 10 of them
        // with the code, and the one its code calls was among the rest
        // (`D-ANS-192`).
        $filesRead = null;
        $beforePaths = count($matching);
        if ($paths !== []) {
            [$used, $filesRead] = self::classesUsed($paths);
            $matching = array_values(array_filter(array_map(
                static function (array $entry) use ($used): ?array {
                    $named = self::named($entry);
                    $touches = [];
                    foreach ($named as $identifier) {
                        if (isset($used[$identifier])) {
                            $touches[] = $used[$identifier];
                        }
                    }

                    return $named !== [] && $touches === [] ? null : $entry + ['touches' => $touches];
                },
                $matching,
            )));
        }
        ksort($tags);
        usort($matching, static fn(array $a, array $b): int => version_compare($b['version'], $a['version'])
            ?: strcmp($a['key'], $b['key']));

        $shown = array_slice($matching, 0, $limit);
        // The sections are what a session went to the file for, and they come
        // over where the answer is about one entry — `D-ANS-139`, `D-ANS-209`.
        $whole = count($shown) === 1;
        $entries = array_map(static function (array $entry) use ($manual, $whole): array {
            $read = self::body($entry, $manual);

            return [
                'type' => $entry['type'],
                'version' => $entry['version'],
                'issue' => $entry['issue'],
                'title' => $read['title'] === '' ? $entry['source'] : $read['title'],
                'name' => $entry['key'],
                'removal' => $read['removal'],
                'description' => $whole ? $read['description'] : '',
                'impact' => $whole ? $read['impact'] : '',
                'migration' => $whole ? $read['migration'] : '',
                'tags' => $read['tags'],
                'file' => $entry['publishedIn'] === 'manual'
                    ? $entry['url']
                    : 'EXT:core/Documentation/Changelog/' . $entry['version'] . '/' . $entry['key'] . '.rst',
                'url' => $entry['url'],
                'publishedIn' => $entry['publishedIn'],
                'touches' => $entry['touches'] ?? [],
            ];
        }, $shown);

        $versions = $installed;
        if ($entries === []) {
            $narrowing = self::narrowing($type, $version);
            $counts = LabelSearch::perTermCounts($narrowed, $terms);
            $reached = array_values(array_filter(
                $counts,
                static fn(array $term): bool => $term['matchCount'] > 0,
            ));
            // Every count on this miss runs inside the version and the type,
            // and reads as a fact about the changelog. The reported miss said
            // "preview reaches 1 entry" at `version: "15"` where all four words
            // reach without it. The session concluded the tool could not reach
            // the entry at all. So where a word reaches outside the filter and
            // nothing inside it, the filter is what emptied the answer. That is
            // the first sentence, `D-ANS-016`. The second scan is the whole
            // changelog and costs 48 ms for the 3795 entries of
            // `/home/benji/projects/typo3-cms`, on a narrowed miss alone. It
            // reads the names and not the titles, because what it establishes
            // is which filter emptied the answer. The whole-file read is what
            // the caller spends once it asks again without that filter.
            $outside = [];
            if ($narrowing !== [] && $terms !== []) {
                $inside = array_column($counts, 'matchCount', 'term');
                $reaching = array_values(array_filter(
                    LabelSearch::perTermCounts($all, $terms),
                    static fn(array $term): bool => $term['matchCount'] > 0,
                ));
                $emptied = array_filter(
                    $reaching,
                    static fn(array $term): bool => ($inside[$term['term']] ?? 0) === 0,
                );
                $outside = $emptied === [] ? [] : $reaching;
            }

            $lines = [sprintf(
                'No changelog entry in this installation %s%s.',
                $terms === [] ? 'matched those filters' : 'contains all of ' . LabelSearch::quoted($terms),
                $tag === '' ? '' : sprintf(' and the tag "%s"', $tag),
            )];
            if ($filesRead !== null && $beforePaths > 0) {
                $lines[0] = sprintf(
                    'None of the %d entries this call matched names a class the %d PHP files at those paths use.',
                    $beforePaths,
                    $filesRead,
                );
            }
            if ($outside !== []) {
                $lines[] = sprintf(
                    'Narrowed to %s — %s what emptied this, not the words: without %s, %s. Ask again without %s.',
                    implode(' and ', $narrowing),
                    count($narrowing) === 1 ? 'that filter is' : 'those filters are',
                    count($narrowing) === 1 ? 'it' : 'them',
                    Miss::reaching($outside, 'entry', 'entries'),
                    count($narrowing) === 1 ? 'it' : 'them',
                );
            }
            if ($tag !== '') {
                $lines[] = $tags === []
                    ? 'Nothing narrowed by that version and type has any tag at all.'
                    : 'The tags those entries have: ' . implode(', ', array_keys($tags)) . '.';
            }
            // What the caller can act on is a query rather than five numbers:
            // the words that do reach something together. Offered where the
            // caller asked for no tag, because the peel reads file names while
            // a tag is inside the file. A subset counted without the tag would
            // promise entries the same call does not return. On the narrowed
            // set, for the same reason.
            $subsets = $tag === '' ? LabelSearch::largestReachingSubsets($narrowed, $terms) : [];
            $due = [];
            if (count($terms) > 1 && $reached !== []) {
                $lines[] = ($narrowing === [] ? 'On its own, ' : sprintf('Inside %s, on its own, ', implode(' and ', $narrowing)))
                    . Miss::reaching($reached, 'entry', 'entries')
                    . ($subsets === [] && $outside === [] ? ' — ask again with the one that narrows best.' : '.');
            }
            if ($subsets !== []) {
                $lines[] = Miss::largestReaching(
                    $subsets,
                    count($terms),
                    'entry',
                    'entries',
                    $narrowing === [] ? '' : 'inside ' . implode(' and ', $narrowing),
                );
                // Where the offered re-query comes back empty too, what is
                // absent is the corpus and not the words. `D-ANS-010`, which
                // routes "does it still work" to the manual. After the offer
                // and never in place of it. The reported miss did contain the
                // entry its review turned on, one subset away. A sentence that
                // names the manual first is what would have routed that session
                // away from it (`D-ANS-043`). Offered nowhere else, because
                // "that" is the re-query and a miss with none has nothing for
                // this sentence to follow.
                $due[] = 'Where that comes back empty too, ask typo3_documentation_lookup with targetVersion: a '
                    . 'changelog records change events, so a mechanism nobody changed has no entry here, and '
                    . 'whether one is still true in a version is what the manual answers.';
                $lines[] = end($due);
            } elseif ($terms !== [] && $outside === [] && $tag === '') {
                // Nothing came out to ask this corpus again with, so the next
                // call is a different corpus rather than a different query.
                // `R-ANS-018`, which the branch above covered alone. Both of them,
                // because a miss says nothing about which of the two shapes the
                // question had. A caller with no re-query left cannot recover
                // from a route to the wrong one, `D-ANS-110`. Not where a
                // filter or a tag emptied the answer. Those name their own way
                // back into this corpus, and a route out of it ahead of a
                // re-query that answers is what `D-ANS-043` declined.
                $due[] = 'A changelog records change events, so a miss can mean the question belongs to another '
                    . 'corpus. Whether a mechanism nobody changed is still true is typo3_documentation_lookup with '
                    . 'targetVersion; whether a core patch of your own needs an entry is typo3_rule_lookup with '
                    . 'documentId "core/contribution/changelog".';
                $lines[] = end($due);
            }
            $lines[] = self::covers($versions, $ahead, $listings);
            // A term an uncovered major changed has no entry here, and the
            // miss read as "never changed" to sessions on 10.4, `D-ANS-208`.
            if ($terms !== []) {
                $due[] = self::olderMajors();
                $lines[] = end($due);
            }

            // What the miss worked out is a field as well as a line. A session
            // read `matchCount: 0` and the five fields beside it. It reported
            // that nothing came back to ask again with, and settled its
            // question by grep. All the while the text of that same answer
            // offered the subset that returns the entry its review turned on
            // (`D-ANS-043`). `R-ANS-002` is for the client that renders
            // `structuredContent` and drops the text block. Each field is
            // present where the miss computed it and absent where it left it
            // back, under the two conditions the text already states. The subsets
            // never travel beside a `tag`. A count says which side of the
            // filter it stands on by which of the two fields contains it.
            $data = [
                'query' => $query,
                'matchCount' => 0,
                'tags' => array_keys($tags),
                'entries' => [],
                'versions' => $versions,
                'answeredBy' => 'packages',
            ];
            if ($answered !== []) {
                $data['versionsFromTheManual'] = $ahead;
            }
            if ($filesRead !== null) {
                $data['filesRead'] = $filesRead;
            }
            if ($counts !== []) {
                $data['termCounts'] = $counts;
            }
            if ($outside !== []) {
                $data['termCountsWithoutTheNarrowing'] = $outside;
            }
            if ($subsets !== []) {
                $data['termSubsets'] = $subsets;
            }

            return ToolResult::create(implode("\n", $lines), $data, $due);
        }

        $lines = [sprintf(
            '%d changelog entr%s%s%s:',
            count($matching),
            count($matching) === 1 ? 'y' : 'ies',
            $query === '' ? '' : sprintf(' with %s', LabelSearch::quoted($terms)),
            count($matching) > count($entries) ? sprintf(' — showing the first %d', count($entries)) : '',
        )];
        $due = [];
        if ($read) {
            $due[] = 'What happened to one class since is the history of its file: typo3_gerrit_lookup with its '
                . 'path answers every change that touched it, and a casual bugfix or a task among them needs no '
                . 'changelog entry.';
            $lines[] = 'No entry is named after that, so these are the ones that contain it inside the file — in the '
                . 'title as it is stated, or as an identifier their text writes. Naming it is not the same as '
                . 'being about it: the title says what each one changed. ' . end($due);
        }
        $only = self::oneSystemExtension($entries, $query);
        if ($only !== null) {
            $due[] = 'Ask again in the words the changelog writes that subject in, which are not always the ones '
                . 'the code uses.';
            $lines[] = sprintf(
                'Every one of these is in %s, which the query did not name. A changelog records change events, so an '
                . 'area nobody has reworked has no entry at all — an answer that comes from one system extension is '
                . 'usually the place that happens to spell the word rather than the subject. %s',
                $only,
                end($due),
            );
        }
        if ($tag !== '') {
            $lines[0] = sprintf(
                '%d of the %d entries narrowed by version and type are tagged "%s"%s:',
                count($matching),
                count($narrowed),
                $tag,
                count($matching) > count($entries) ? sprintf(' — showing the first %d', count($entries)) : '',
            );
        }
        if ($filesRead !== null) {
            $unnamed = count(array_filter($matching, static fn(array $entry): bool => $entry['touches'] === []));
            $lines[] = sprintf(
                'Compared with the %d PHP files at those paths: %d of the %d entries name a class they use, and %d '
                . 'name no class at all, so read %s against the rest of the code yourself.',
                $filesRead,
                count($matching) - $unnamed,
                $beforePaths,
                $unnamed,
                $unnamed === 1 ? 'that one' : 'those',
            );
        }
        foreach ($entries as $entry) {
            $lines[] = sprintf(
                '- %s %s: %s (#%s)%s',
                $entry['version'],
                $entry['type'],
                $entry['title'],
                $entry['issue'],
                $entry['removal'] === '' ? '' : sprintf(' — removed in v%s', $entry['removal']),
            );
            $lines[] = '  ' . $entry['file'] . ($entry['tags'] === [] ? '' : ' — ' . implode(', ', $entry['tags']));
            foreach ($entry['touches'] as $touched) {
                // `GeneralUtility` is in 32 files of one package, and the data
                // lists them all.
                $more = count($touched['files']) - 3;
                $lines[] = '  names ' . $touched['class'] . ': ' . implode(', ', array_slice($touched['files'], 0, 3))
                    . ($more > 0 ? sprintf(' and %d more', $more) : '');
            }
            foreach (['Description' => $entry['description'], 'Impact' => $entry['impact'], 'Migration' => $entry['migration']] as $heading => $section) {
                if ($section !== '') {
                    $lines[] = '';
                    $lines[] = $heading;
                    $lines[] = $section;
                }
            }
        }
        $lines[] = '';
        $lines[] = $due[] = count($entries) === 1
            ? 'The description, the impact and the migration above are the entry\'s own sections. A '
                . 'Deprecation or Breaking entry tagged FullyScanned or PartiallyScanned has an extension scanner '
                . 'matcher behind it, so the Install Tool can find the call sites for you.'
            : sprintf(
                'Read the file for the description and the migration, or ask again with the name of one entry as '
                . 'the query, such as "%s". That reaches the one entry and returns its description, impact and migration whole. A '
                . 'Deprecation or Breaking entry tagged FullyScanned or PartiallyScanned has an extension scanner '
                . 'matcher behind it, so the Install Tool can find the call sites for you.',
                $entries[0]['name'],
            );
        // A hit says nothing about what it could not see, and that is the one
        // silence this must not leave. Entries came back, so the answer looks
        // complete, while the versions an upgrade is about never came in.
        if ($answered === []) {
            $lines[] = 'docs.typo3.org did not answer, so this answer comes from the installation alone: nothing '
                . 'above ' . ($versions[0] ?? 'what it ships') . ' is in it, and that is missing from this answer '
                . 'rather than from the changelog.';
        } elseif ($unread !== []) {
            $lines[] = self::unanswered($unread);
        }
        if ($installed === []) {
            $lines[] = 'No TYPO3 installation was found, so this answer comes from docs.typo3.org alone. An '
                . 'identifier search reaches the PHP classes and methods its listing names.';
        }
        // Only where the answer actually contains one. A caller who reads
        // entries from its own installation reads what it runs, and the
        // sentence would be about nothing.
        if (in_array('manual', array_column($entries, 'publishedIn'), true)) {
            $lines[] = 'An entry marked manual is what docs.typo3.org renders today, after every merge, and it '
                . 'links by URL. For a major that is not released yet it is still being written. An identifier '
                . 'search reaches it by the PHP classes and methods it names, and by no other identifier.';
        }
        $data = [
            'query' => $query,
            'matchCount' => count($matching),
            'matchedIn' => $read ? 'body' : 'name',
            'tags' => array_keys($tags),
            'entries' => $entries,
            'versions' => $versions,
            'answeredBy' => 'packages',
        ];
        if ($answered !== []) {
            $data['versionsFromTheManual'] = $ahead;
        }
        if ($filesRead !== null) {
            $data['filesRead'] = $filesRead;
        }
        if (in_array('Deprecation', array_column($entries, 'type'), true)) {
            $lines[] = self::REMOVAL_RULE;
            $data['removalRule'] = self::REMOVAL_RULE;
        }

        return ToolResult::create(implode("\n", $lines), $data, $due);
    }

    /**
     * The classes the PHP at the given paths imports or writes fully
     * qualified, under the name in an entry's identifiers, and the number of
     * files read.
     *
     * The name without its namespace, lowercased, because that is the form
     * `Changelog::named()` gives an entry on both sides. A method name is left
     * out: `makeInstance` is in most of a package and in many entries, and
     * matched 19 of 41 entries where the classes matched 17 (`D-ANS-192`).
     *
     * @param list<string> $paths
     * @return array{0: array<string, array{class: string, files: list<string>}>, 1: int}
     */
    private static function classesUsed(array $paths): array
    {
        $base = Instance::startedFrom();
        $files = [];
        foreach ($paths as $given) {
            $path = str_starts_with($given, '/') || $base === null ? $given : $base . '/' . $given;
            if (is_file($path)) {
                $files[$given] = $path;
            } elseif (is_dir($path)) {
                foreach (Finder::create()->files()->in($path)->name('*.php')->sortByName() as $file) {
                    $files[rtrim($given, '/') . '/' . $file->getRelativePathname()] = $file->getPathname();
                }
            }
        }

        $used = [];
        foreach ($files as $shown => $file) {
            // The namespace declaration names the file's own namespace and no
            // class it uses.
            $code = (string) preg_replace('/^\s*namespace\s+[^;{]+[;{]/m', '', (string) file_get_contents($file));
            preg_match_all('/\\\\?(?:[A-Za-z_][A-Za-z0-9_]*\\\\)+([A-Za-z_][A-Za-z0-9_]*)/', $code, $qualified);
            preg_match_all('/^\s*use\s+[^;{]+\\\\\{([^}]*)\}/m', $code, $grouped);
            $names = $qualified[1];
            foreach ($grouped[1] as $group) {
                foreach (explode(',', $group) as $member) {
                    $names[] = (string) preg_replace('/^.*\\\\|\s+as\s+.*$/', '', trim($member));
                }
            }
            foreach ($names as $name) {
                $key = strtolower($name);
                $used[$key] ??= ['class' => $name, 'files' => []];
                if (!in_array($shown, $used[$key]['files'], true)) {
                    $used[$key]['files'][] = $shown;
                }
            }
        }

        return [$used, count($files)];
    }

    /**
     * The identifiers one entry names, lowercased, from the side that lists it.
     *
     * @param array<string, mixed> $entry
     * @return list<string>
     */
    private static function named(array $entry): array
    {
        if ($entry['publishedIn'] === 'manual') {
            /** @var list<string> $named */
            $named = $entry['named'];

            return $named;
        }

        /** @var array{file: string} $entry */
        return array_values(array_unique(array_map('strtolower', Changelog::identifiers($entry))));
    }

    private static function olderMajors(): string
    {
        $oldest = Versions::covered()[0]['major'];

        return sprintf(
            'docs.typo3.org is read for TYPO3 %d and later. A term a major before %d changed has no entry in this '
            . 'answer. The directory typo3/sysext/core/Documentation/Changelog/ of a core checkout keeps the older majors.',
            $oldest,
            $oldest,
        );
    }

    /**
     * What this answer could see, and where each half came from.
     *
     * The two are never one list. An entry from docs.typo3.org is what it
     * renders today, and for a major without a release that is a target that
     * moves. An
     * entry from disk is the source the installation ships. An answer that
     * presented both as "the changelog" would hide the distinction an upgrade
     * turns on.
     *
     * @param array<int, string> $installed
     * @param array<int, string> $ahead
     * @param array<int, array<int, mixed>|null> $listings docs.typo3.org per covered major, null where it did not answer
     */
    private static function covers(array $installed, array $ahead, array $listings): string
    {
        $unread = array_keys(array_filter($listings, static fn(?array $entries): bool => $entries === null));
        $ships = $installed === []
            ? 'No TYPO3 installation was found, so nothing comes from disk.'
            : sprintf('This installation ships %s and older.', implode(', ', array_slice($installed, 0, 8)));
        if (count($unread) === count($listings)) {
            return $ships . ' docs.typo3.org did not answer, so this answer comes from the installation alone. The '
                . 'versions above what it ships are missing from this answer rather than from the changelog — ask '
                . 'again, or read them at https://docs.typo3.org.';
        }
        $published = $ahead === []
            ? 'docs.typo3.org lists nothing inside those filters.'
            : sprintf(
                '%s %s read from docs.typo3.org — what it renders today, after every merge, which for a major '
                . 'that is not released yet is still being written.',
                implode(', ', $ahead),
                count($ahead) === 1 ? 'is' : 'are',
            );

        return $published . ' ' . $ships . ($unread === [] ? '' : ' ' . self::unanswered($unread));
    }

    /**
     * The majors docs.typo3.org did not answer for, where it answered others.
     *
     * A major read per listing can be missing on its own, and a hit that
     * contains the others looks complete without this sentence.
     *
     * @param array<int, int> $unread
     */
    private static function unanswered(array $unread): string
    {
        return sprintf(
            'docs.typo3.org did not answer for %s, so %s from this installation where it ships %s, and %s missing '
            . 'from this answer rather than from the changelog where it does not.',
            implode(' and ', $unread),
            count($unread) === 1 ? 'that major comes' : 'those majors come',
            count($unread) === 1 ? 'it' : 'them',
            count($unread) === 1 ? 'it is' : 'they are',
        );
    }

    /**
     * The tags of one entry, from the side that publishes it.
     *
     * A manual entry brought them in its listing, and an installed one keeps
     * them inside the file — `D-ANS-165`.
     *
     * @param array<string, mixed> $entry
     * @return array<int, string>
     */
    private static function tags(array $entry): array
    {
        if ($entry['publishedIn'] === 'manual') {
            /** @var array<int, string> $tags */
            $tags = $entry['tags'];

            return $tags;
        }

        return Changelog::read([
            'file' => (string) $entry['file'],
            'version' => (string) $entry['version'],
            'type' => (string) $entry['type'],
        ])['tags'];
    }

    /**
     * The title, the tags, the stated removal and the three sections of one
     * entry.
     *
     * The title and the tags come from the side that listed the entry. The
     * body comes from the page docs.typo3.org rendered, whichever side listed
     * it, because the RST on disk is the source the build ran on and not its
     * result. Offline, the RST on disk is what there is — `D-ANS-165`.
     *
     * @param array<string, mixed> $entry
     * @return array{title: string, tags: array<int, string>, removal: string, description: string, impact: string, migration: string}
     */
    private static function body(array $entry, CoreChangelog $manual): array
    {
        $version = (string) $entry['version'];
        $type = (string) $entry['type'];
        $rendered = $manual->rendered(['version' => $version, 'key' => (string) $entry['key'], 'type' => $type]);

        if ($entry['publishedIn'] === 'manual') {
            /** @var array{stated: string, tags: list<string>} $entry */
            return ['title' => $entry['stated'], 'tags' => $entry['tags']] + ($rendered ?? ['removal' => '', 'description' => '', 'impact' => '', 'migration' => '']);
        }

        $read = Changelog::read(['file' => (string) $entry['file'], 'version' => $version, 'type' => $type]);

        return $rendered === null ? $read : array_replace($read, $rendered);
    }

    /**
     * The same entries, each with the title its own side states.
     *
     * The installation's are a file read apiece and the manual's came with the
     * inventory. So this is where the free half comes in, and `Changelog` stays
     * unaware of the other side.
     *
     * @param array<int, array<string, mixed>> $entries
     * @return array<int, array<string, mixed>>
     */
    private static function titled(array $entries): array
    {
        $installed = array_values(array_filter(
            $entries,
            static fn(array $entry): bool => $entry['publishedIn'] !== 'manual',
        ));
        $published = array_values(array_filter(
            $entries,
            static fn(array $entry): bool => $entry['publishedIn'] === 'manual',
        ));

        /** @var array<int, array{type: string, issue: string, version: string, key: string, source: string, file: string}> $installed */
        return [...Changelog::titled($installed), ...$published];
    }

    /**
     * The axes that narrowed the call, as a miss names them back.
     *
     * The tag is not one of them. It comes from inside the file rather than off
     * the name, so the counts a miss prints never saw it. The tags those
     * entries do have are what the answer offers there instead.
     *
     * @return array<int, string>
     */
    private static function narrowing(string $type, string $version): array
    {
        $narrowing = [];
        if ($version !== '') {
            $narrowing[] = sprintf('version "%s"', $version);
        }
        if ($type !== '') {
            $narrowing[] = sprintf('type "%s"', $type);
        }

        return $narrowing;
    }
}
