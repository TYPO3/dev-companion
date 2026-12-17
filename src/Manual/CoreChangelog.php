<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Manual;

use TYPO3\DevCompanion\Http\Fetch;
use TYPO3\DevCompanion\Installation\Changelog;
use TYPO3\DevCompanion\Knowledge\Versions;

/**
 * The changelog docs.typo3.org publishes, which is the source of an entry.
 *
 * docs.typo3.org renders the changelog after every merge, so it is ahead of
 * what a package ships and ahead of a checkout nobody pulled today. There is one
 * manual and it has no versions: every version in the URL of
 * `/c/typo3/cms-core/` redirects to `main`. What it publishes beside the pages
 * is one listing per major, as JSON, and every page as the Markdown the build
 * rendered from the RST (`D-ANS-165`). One read per covered major, cached under
 * its entity tag and revalidated per call, and one page read per entry an
 * answer shows, cached the same way. The listing also names the PHP classes each
 * page writes, so an identifier costs no read of its own (`D-ANS-190`).
 */
final class CoreChangelog
{
    /**
     * The manual docs.typo3.org publishes the core's changelog as. It is the
     * `cms-core` extension manual under `/c/`, not one of the books under `/m/`
     * — TYPO3 Explained indexes no changelog entry at all.
     */
    private const BASE = 'https://docs.typo3.org/c/typo3/cms-core/main/en-us/';

    /**
     * Each major's listing as it was last read, with the tag it came under.
     *
     * Static because the tool builds an instance per call and the manual is one
     * artefact for the process. `Documentation` caches its indexes the same way
     * and for the same reason.
     *
     * @var array<int, array{etag: string, entries: list<array{type: string, issue: string, version: string, key: string, source: string, stated: string, tags: list<string>, url: string, path: string, named: list<string>}>}>
     */
    private static array $index = [];

    /**
     * Each page as it was last read, under its URL, with the tag it came under.
     *
     * @var array<string, array{etag: string, body: string}>
     */
    private static array $pages = [];

    /**
     * Whether docs.typo3.org has already failed to answer in this process.
     *
     * A changelog lookup is the tool a session calls most. A call to a server
     * that is not there costs the connect timeout, so this asks once. A session
     * that starts offline spends three seconds once rather than three seconds a
     * question, and answers from the installation for the rest of it. A 404
     * for one major is an answer, and the next major is asked for.
     */
    private static bool $unreachable = false;

    private readonly Fetch $reader;

    /** @param (\Closure(string): ?string)|null $fetch */
    public function __construct(?\Closure $fetch = null)
    {
        $this->reader = new Fetch($fetch ?? self::$transport);
    }

    /** @var (\Closure(string): ?string)|null */
    private static ?\Closure $transport = null;

    /**
     * What a test hands in, so nothing it drives reaches docs.typo3.org.
     *
     * What this caches goes with it. Another reader is another server, and
     * entries kept across the two would answer for a changelog nobody read.
     *
     * @param (\Closure(string): ?string)|null $reader
     */
    public static function useReader(?\Closure $reader): void
    {
        self::$transport = $reader;
        self::$index = [];
        self::$pages = [];
        self::$unreachable = false;
    }

    /**
     * Every entry docs.typo3.org publishes, per covered major.
     *
     * The majors are the ones `knowledge/versions.json` covers, because nothing
     * on docs.typo3.org lists them for less than the whole table of contents. A
     * major it did not answer for is null under its number, which is a
     * different thing from a major it publishes nothing for. The answer tells
     * the caller that the gap is unread rather than that there is none.
     *
     * @return array<int, list<array{type: string, issue: string, version: string, key: string, source: string, stated: string, tags: list<string>, url: string, path: string, named: list<string>}>|null>
     */
    public function entries(): array
    {
        $read = [];
        foreach (Versions::majors() as $major) {
            $read[$major] = $this->major($major);
        }

        return $read;
    }

    /**
     * The listing of one major, in the shape the installation's own entries
     * have.
     *
     * A listing this caches is asked for again under its tag, and a 304 is the
     * cached one. So the second call of a session costs one round trip and no
     * payload for a listing that is still current, and a render after a merge
     * arrives with the next call.
     *
     * @return list<array{type: string, issue: string, version: string, key: string, source: string, stated: string, tags: list<string>, url: string, path: string, named: list<string>}>|null
     */
    private function major(int $major): ?array
    {
        $cached = self::$index[$major] ?? null;
        if ($cached === null && self::$unreachable) {
            return null;
        }

        $response = $this->reader->read(
            self::BASE . 'Changelog-' . $major . '.json',
            $cached === null ? [] : ['If-None-Match: ' . $cached['etag']],
        );

        if ($cached !== null && $response['status'] === 304) {
            return $cached['entries'];
        }

        // A server that gave nothing at all is not asked for the next major.
        // One that answered with something that is no listing is there, and
        // has no listing for this major: the knowledge covers a major
        // docs.typo3.org has not opened, or the other way round.
        if ($response['body'] === null) {
            self::$unreachable = $cached === null;

            return $cached['entries'] ?? null;
        }
        $entries = self::listed(Fetch::decode($response['body']));
        if ($entries === null) {
            return $cached['entries'] ?? null;
        }
        if (is_string($response['etag']) && $response['etag'] !== '') {
            self::$index[$major] = ['etag' => $response['etag'], 'entries' => $entries];
        }

        return $entries;
    }

    /**
     * The stated removal and the three sections of one entry, out of the Markdown
     * docs.typo3.org renders, or null where it did not answer.
     *
     * The page is the body, rendered: every include resolved and every role a
     * link, where the RST on disk is the source the build ran on. So it is the
     * body of every shown entry, whichever side listed it, and the RST on disk
     * is what remains offline.
     *
     * @param array{version: string, key: string, type: string} $entry
     * @return array{removal: string, description: string, impact: string, migration: string}|null
     */
    public function rendered(array $entry): ?array
    {
        if (self::$unreachable) {
            return null;
        }
        $body = $this->page(self::BASE . 'Changelog/' . $entry['version'] . '/' . $entry['key'] . '.md');

        return $body === null ? null : [
            'removal' => Changelog::removal($body, $entry),
            'description' => self::section($body, 'Description'),
            'impact' => self::section($body, 'Impact'),
            'migration' => self::section($body, 'Migration'),
        ];
    }

    /**
     * The PHP classes and members one entry of the listing names.
     *
     * The listing names a class once per section that writes it, inline or in
     * a code block, with the members that follow it. Each is read as one
     * inline literal. So the rule `Changelog::named()` applies to a body
     * applies here: a word with a hump or an underscore, and the case merged
     * that the listing keeps apart in `\TYPO3\CMS\core\…` — `D-ANS-190`.
     *
     * @return list<string>
     */
    private static function identifiers(mixed $classes): array
    {
        $written = [];
        foreach (is_array($classes) ? $classes : [] as $class => $places) {
            foreach (is_array($places) ? $places : [] as $place) {
                $members = is_array($place) && is_array($place['members'] ?? null) && $place['members'] !== []
                    ? $place['members']
                    : [''];
                foreach ($members as $member) {
                    $written[] = '`' . $class . (string) $member . '`';
                }
            }
        }

        return array_values(array_unique(array_map('strtolower', Changelog::named(implode(' ', $written)))));
    }

    /** Where a caller reads the entry itself. */
    public static function url(string $version, string $key): string
    {
        return self::BASE . 'Changelog/' . $version . '/' . $key . '.html';
    }

    /** The name of the entry a URL is the page of, and null where it is no entry of this manual. */
    public static function entryAt(string $url): ?string
    {
        $pattern = '#^' . preg_quote(self::BASE . 'Changelog/', '#') . '[^/]+/([^/]+)\.html(?:\#.*)?$#';

        return preg_match($pattern, $url, $entry) === 1 ? $entry[1] : null;
    }

    /** One page, cached under its tag and asked for again the way a listing is. */
    private function page(string $url): ?string
    {
        $cached = self::$pages[$url] ?? null;
        $response = $this->reader->read($url, $cached === null ? [] : ['If-None-Match: ' . $cached['etag']]);
        if ($cached !== null && $response['status'] === 304) {
            return $cached['body'];
        }
        if ($response['body'] === null) {
            return $cached['body'] ?? null;
        }
        if (is_string($response['etag']) && $response['etag'] !== '') {
            self::$pages[$url] = ['etag' => $response['etag'], 'body' => $response['body']];
        }

        return $response['body'];
    }

    /**
     * One section of a rendered page, whole.
     *
     * A heading is `## Migration {#migration}`, and the section runs to the
     * next heading of the same level or to the end. The anchor the renderer
     * appends is not part of the name.
     */
    private static function section(string $markdown, string $heading): string
    {
        $section = [];
        $inside = false;
        foreach (preg_split('/\R/', $markdown) ?: [] as $line) {
            if (preg_match('/^## +(.+?)(?: *\{#[^}]*\})? *$/', $line, $named) === 1) {
                if ($inside) {
                    break;
                }
                $inside = trim($named[1]) === $heading;
                continue;
            }
            if ($inside) {
                $section[] = $line;
            }
        }

        return trim(implode("\n", $section));
    }

    /**
     * The entries of one major's listing.
     *
     * The type, the issue, the version and the tags are fields of the listing.
     * The stated title is the page title, which is the same title
     * `Changelog::read()` finds inside the file on disk. So a title and a tag
     * cost no read here, which is what lets a search and a tag filter compose
     * an answer without one entry read.
     *
     * @param array<mixed>|null $listing
     * @return list<array{type: string, issue: string, version: string, key: string, source: string, stated: string, tags: list<string>, url: string, path: string, named: list<string>}>|null
     */
    private static function listed(?array $listing): ?array
    {
        if (!is_array($listing['entries'] ?? null)) {
            return null;
        }

        $entries = [];
        foreach ($listing['entries'] as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $type = ucfirst(strtolower((string) ($entry['type'] ?? '')));
            $path = (string) ($entry['path'] ?? '');
            $version = (string) ($entry['typo3-version'] ?? '');
            if (!in_array($type, Changelog::TYPES, true) || $version === '' || preg_match('#^Changelog/[^/]+/([^/]+)$#', $path, $page) !== 1) {
                continue;
            }
            $key = $page[1];
            $entries[] = [
                'type' => $type,
                'issue' => (string) ($entry['issue'] ?? ''),
                'version' => $version,
                'key' => $key,
                'source' => Changelog::words(explode('-', $key, 3)[2] ?? $key),
                // "Deprecation: #110148 - Experimental backend ViewHelpers" is
                // what the title contains, and the two fields in front of it are
                // fields of their own here. It is `stated` and not `title`
                // because a search reads `title` and the installation's entries
                // gain theirs only from a file read. Under that name it would
                // match a manual entry in the pass where the search still reads
                // the installed one by its file name alone.
                'stated' => trim((string) preg_replace('/^(?:Breaking|Deprecation|Feature|Important):\s*(?:#\d+\s*-\s*)?/', '', (string) ($entry['title'] ?? ''))),
                'tags' => array_values(array_filter(array_map('strval', is_array($entry['tags'] ?? null) ? $entry['tags'] : []))),
                'url' => self::BASE . $path . '.html',
                'path' => $path,
                'named' => self::identifiers($entry['classes'] ?? null),
            ];
        }

        return $entries;
    }
}
