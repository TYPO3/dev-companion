<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Manual;

use TYPO3\DevCompanion\Http\Cache;
use TYPO3\DevCompanion\Http\Fetch;
use TYPO3\DevCompanion\Paths;

/**
 * Where docs.typo3.org publishes a manual, and the shortcode of each.
 *
 * The shortcode is what a permalink names a manual with. The host answers it in
 * both directions, so there is no list of them here — `D-ANS-216`. The permalink
 * route redirects `<shortcode>:start` to the manual, and the start page of a
 * manual declares the shortcode it goes by.
 */
final class Manuals
{
    /** Where the host publishes every manual this reads. */
    public const HOST = 'https://docs.typo3.org';

    /**
     * The collection that contains the manual of a package the core ships.
     *
     * `p` is the one beside it and contains everybody else's, which this does not
     * reach. Those manuals have versions per the extension's own releases
     * rather than TYPO3's, so a TYPO3 version would select the wrong branch of
     * one — `D-ANS-216`.
     */
    private const PACKAGE_COLLECTION = 'c';

    /** The collection of every other extension. */
    private const EXTENSION_COLLECTION = 'p';

    /**
     * A shortcode that names a package the core ships, in either spelling.
     *
     * Both reach the same manual. `typo3/cms-felogin` is what the manual
     * declares and `typo3-cms-felogin` is what the permalink route also
     * accepts, and the core writes both into its own source.
     */
    private const PACKAGE_SHORTCODE = '#^typo3[/-]((?:cms|theme)-[a-z0-9-]+)$#';

    /** The label every manual has on its start page. */
    private const START = 'start';

    /** The manuals the host lists in its menu, which is fewer than it publishes. */
    private const INDEX = self::HOST . '/h/typo3/docs-homepage/main/en-us/manuals.json';

    /** Where a manual stands, read off the URL of one of its pages. */
    private const PLACE = '#^' . self::HOST . '/(?<collection>[a-z]+)/(?<document>[^/]+/[^/]+)/[^/]+/en-us/#';

    /** What a rendered page states the manual's own shortcode as. */
    private const DECLARED = '/data-interlink-shortcode="([^"]+)"/';

    /**
     * Seconds an answer about a shortcode is kept. A manual changes its
     * shortcode about never, and a day bounds what a long-lived process serves
     * after one did.
     */
    private const CACHE_DURATION = 86400;

    /** @var array<string, array{title: string, collection: string}>|null */
    private static ?array $searched = null;

    /**
     * What leaves this process for a manual read, and the seam a unit test
     * takes instead.
     *
     * One seam for the whole source. `Documentation` and `Permalink` both build
     * their own instance from a tool, so neither has anywhere else to take a
     * transport. Two seams would let a test silence one reader and reach the
     * host through the other — `R-COD-003`.
     *
     * @var (\Closure(string): ?string)|null
     */
    private static ?\Closure $transport = null;

    /**
     * What a test hands in, so nothing it drives reaches docs.typo3.org. Null
     * puts the host back.
     *
     * What this caches goes with it. Another reader is another host, and an
     * inventory kept across the two would answer for a manual nobody read.
     *
     * @param (\Closure(string): ?string)|null $reader
     */
    public static function useReader(?\Closure $reader): void
    {
        self::$transport = $reader;
        Inventory::forget();
        Documentation::forget();
        Cache::clear();
    }

    /** @return (\Closure(string): ?string)|null */
    public static function reader(): ?\Closure
    {
        return self::$transport;
    }

    /**
     * The manuals `typo3_documentation_lookup` searches, keyed by document.
     *
     * Four rather than all of them, and each of the last two for a reason. The
     * TCA reference is its own manual and TYPO3 Explained does not repeat it.
     * So a question about `inline`, `foreign_field` or a column type reached
     * two manuals that describe everything around TCA and never TCA itself. No
     * manual above documents a ViewHelper either, so `f:if` got whatever prose
     * contains the word rather than `Global/If.html` (`D-ANS-023`).
     *
     * @return array<string, array{title: string, collection: string}>
     */
    public static function searched(): array
    {
        if (self::$searched !== null) {
            return self::$searched;
        }

        $decoded = json_decode((string) file_get_contents(Paths::knowledgeFile('manuals.json')), true);
        if (!is_array($decoded) || !is_array($decoded['searched'] ?? null) || $decoded['searched'] === []) {
            throw new \RuntimeException('Invalid manuals.json');
        }

        $searched = [];
        foreach ($decoded['searched'] as $manual) {
            $searched[(string) $manual['document']] = [
                'title' => (string) $manual['title'],
                'collection' => (string) $manual['collection'],
            ];
        }

        return self::$searched = $searched;
    }

    /**
     * The manual a shortcode names, or null for one the host does not place and
     * for the manual of an extension outside the core.
     *
     * The permalink route reads a shortcode case-insensitively, so this does
     * too. A package name needs no request, because the host publishes the
     * manual under that name. It is also the only way to the two core packages
     * whose manual has no start label. The host's index answers where the route
     * did not.
     *
     * @return array{shortcode: string, collection: string, document: string}|null
     */
    public static function byShortcode(string $shortcode, Fetch $reader): ?array
    {
        $shortcode = mb_strtolower(trim($shortcode));
        if (preg_match(self::PACKAGE_SHORTCODE, $shortcode, $package) === 1) {
            $name = 'typo3/' . $package[1];

            return ['shortcode' => $name, 'collection' => self::PACKAGE_COLLECTION, 'document' => $name];
        }

        $route = sprintf('%s/permalink/%s:%s', self::HOST, rawurlencode($shortcode), self::START);
        $url = self::kept($route, static fn(): ?string => $reader->location($route))
            ?? self::index($reader)[$shortcode]
            ?? '';
        if (preg_match(self::PLACE, $url, $place) !== 1 || $place['collection'] === self::EXTENSION_COLLECTION) {
            return null;
        }

        return ['shortcode' => $shortcode, 'collection' => $place['collection'], 'document' => $place['document']];
    }

    /** The shortcode the manual at one place declares, or null where it was not read or is an extension's. */
    public static function shortcodeOf(string $collection, string $document, Fetch $reader): ?string
    {
        if ($collection === self::EXTENSION_COLLECTION) {
            return null;
        }
        $page = self::base($collection, $document, 'main') . 'Index.html';

        return self::kept($page, static function () use ($reader, $page): ?string {
            return preg_match(self::DECLARED, (string) $reader->get($page), $stated) === 1 ? $stated[1] : null;
        });
    }

    /**
     * The manuals the host lists: the URL of each, keyed by shortcode. Empty
     * where the host did not answer.
     *
     * @return array<string, string>
     */
    public static function index(Fetch $reader): array
    {
        return self::kept(self::INDEX, static function () use ($reader): ?array {
            $listed = [];
            foreach (Fetch::decode($reader->get(self::INDEX))['manuals'] ?? [] as $shortcode => $manual) {
                $base = $manual['versions'][0]['base'] ?? null;
                if (is_string($base)) {
                    $listed[mb_strtolower((string) $shortcode)] = $base;
                }
            }

            return $listed === [] ? null : $listed;
        }) ?? [];
    }

    /**
     * One answer of the host, read again once it is a day old. A miss is never
     * kept, because the next call may reach the host.
     *
     * @template T
     * @param \Closure(): (T|null) $read
     * @return T|null
     */
    private static function kept(string $url, \Closure $read): mixed
    {
        $answer = Cache::get($url, self::CACHE_DURATION);
        if ($answer === null) {
            $answer = $read();
            if ($answer !== null) {
                Cache::put($url, $answer);
            }
        }

        return $answer;
    }

    /** Where the host publishes one manual, at one branch. */
    public static function base(string $collection, string $document, string $branch): string
    {
        return sprintf('%s/%s/%s/%s/en-us/', self::HOST, $collection, $document, rawurlencode($branch));
    }
}
