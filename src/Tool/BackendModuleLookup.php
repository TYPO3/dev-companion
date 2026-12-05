<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use TYPO3\DevCompanion\Installation\Icons;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Installation\Labels;
use TYPO3\DevCompanion\Installation\Typo3Runtime;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;
use TYPO3\DevCompanion\Result\Unsupported;

/**
 * The backend modules the installation has registered.
 *
 * Read from the booted container rather than from `debug:backend:modules`. Its
 * CSV contains neither the navigation component a module resolves to nor any
 * route beyond the module's own path. The two maintained LTS lines do not have
 * it at all, because the command is TYPO3 v14 and up. `D-ANS-077`.
 */
final class BackendModuleLookup extends ReadOnlyTool
{
    public static function name(): string
    {
        return 'typo3_backend_module_lookup';
    }

    public static function title(): string
    {
        return 'List the backend modules';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        return [Source::Installation];
    }

    public static function description(): string
    {
        return 'List the backend modules registered in the TYPO3 installation you work in. Each comes with the extension that declares it, its place in the module tree, its labels and its access level. Each comes with the route identifier it answers on and every sub-route identifier it registers, as the registry composed them. That is the evidence for how a module\'s route names are built, which a read of the code that builds them only infers. It gives the navigation component as the module tree resolves it, which is the value a Configuration/Backend/Modules.php cannot give you. A module inherits it from its parent, so a read of the registration files says a module has no page tree when it has one. A project extension\'s modules are in it, because the tool boots and asks the installation rather than reads a snapshot.';
    }

    public static function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'query' => ['type' => 'string', 'description' => 'Module identifier, label, route, navigation component, or extension name to filter by. Omit to list every module.'],
                'file' => ['type' => 'string', 'description' => 'A Configuration/Backend/Modules.php to check instead of listing the registry: which parent, which iconIdentifier and which labels it names that this installation does not have. Answered without a cache flush and without a save of the file into an installation. The registry needs both before it can say anything. The tool reads the file as text and executes nothing in it. So it reports a value a variable or a constant computes as unresolvable rather than follows it. Not with query.'],
            ],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::installationAnswer([
            'query' => Schema::string(),
            'matchCount' => Schema::integer(),
            'answeredBy' => Schema::answeredBy(self::answersFrom()),
            'checked' => Schema::listOf(Schema::object([
                'identifier' => Schema::string('The module the file declares, as its key spells it.'),
                'parent' => Schema::string('The parent it names. Empty where it names none, which makes it a first-level module and registers no route unless it also declares standalone.'),
                'parentRegistered' => Schema::nullable(['type' => 'boolean', 'description' => 'Whether this installation has a module under that identifier. Null where the entry names no parent, and null where the value was not a plain string in the file.']),
                'iconIdentifier' => Schema::string('The icon it names. Empty where it names none.'),
                'iconRegistered' => Schema::nullable(['type' => 'boolean', 'description' => 'Whether the registry here contains that identifier. Null where the entry names no icon, and null where the value is not a plain string.']),
                'labels' => Schema::string('The translation domain or LLL reference it names, as written. Empty where it names none, and empty where the value was not a plain string.'),
                'labelsResource' => Schema::string('The XLF file this installation has behind that reference. Empty where none does, which for a domain means no label file here derives it.'),
                'labelsRegistered' => Schema::nullable(['type' => 'boolean', 'description' => 'Whether the trans-unit the module title comes from is in that file: mlang_tabs_tab behind an LLL reference, title behind a domain. False with no labelsResource means nothing here resolves the reference at all. False with one means the file is here and the unit is not. Either way the module renders an empty title. Null where the entry names no labels, and null where the value is not a plain string.']),
            ], ['identifier', 'parent', 'parentRegistered', 'iconIdentifier', 'iconRegistered', 'labels', 'labelsResource', 'labelsRegistered']), 'One entry per module the named file declares, in the order it declares them. Empty where the call named no file.'),
            'modules' => Schema::listOf(Schema::object([
                'identifier' => Schema::string(),
                'parents' => Schema::listOf(Schema::string(), 'The modules it sits under, outermost first.'),
                'extension' => Schema::string('The package that declares it.'),
                'labels' => Schema::string('Its label, with the translation domain reference behind it.'),
                'path' => Schema::string('The backend route it answers on.'),
                'position' => Schema::string('Its declared before/after position, if any.'),
                'navigationComponent' => Schema::string('The navigation component as resolved, inheritance included — "@typo3/backend/tree/page-tree-element" is the page tree. Empty where the module has none. The value differs between TYPO3 versions, which is why it comes from the installation.'),
                'access' => Schema::string('Who may call it: "user", "admin", "systemMaintainer".'),
                'routes' => Schema::listOf(Schema::object([
                    'name' => Schema::string('The name the registration gives it; "_default" is what the module opens with.'),
                    'identifier' => Schema::string('The route identifier the registry contains it under: the module identifier for "_default", "<module>.<name>" for every other one.'),
                    'path' => Schema::string(),
                    'target' => Schema::string('Controller::method it dispatches to.'),
                ], ['name', 'identifier', 'path', 'target']), 'Every route the module registers. Empty for a first-level module that is not standalone, which registers none.'),
            ], ['identifier', 'parents', 'extension', 'path', 'navigationComponent', 'routes'])),
        ], ['query', 'matchCount', 'answeredBy', 'modules', 'checked'], ['query']);
    }

    public static function answer(array $args): ToolResult
    {
        $query = mb_strtolower(trim((string) ($args['query'] ?? '')));
        $file = trim((string) ($args['file'] ?? ''));

        $topic = Typo3Runtime::topic('modules');
        if (!is_array($topic) || !is_array($topic['modules'] ?? null)) {
            $reason = Typo3Runtime::reason();
            if ($reason === '') {
                // The boot came up and this one topic did not, and the probe
                // says why. Every other topic of the same read answered.
                $reason = is_array($topic) && is_string($topic['unavailable'] ?? null)
                    ? 'the installation booted and its module registry could not be read: ' . $topic['unavailable']
                    : 'the installation booted and answered nothing about its backend modules';
            }

            return Unsupported::because($reason, ['query' => $query]);
        }

        if ($file !== '') {
            return self::check($file, $topic['modules']);
        }

        $modules = [];
        foreach ($topic['modules'] as $module) {
            if (!is_array($module)) {
                continue;
            }
            $module = self::shape($module);
            $haystack = mb_strtolower(implode(' ', array_merge(
                $module['parents'],
                array_column($module['routes'], 'identifier'),
                [
                    $module['identifier'],
                    $module['extension'],
                    $module['labels'],
                    $module['path'],
                    $module['navigationComponent'],
                ],
            )));
            if ($query !== '' && !str_contains($haystack, $query)) {
                continue;
            }
            $modules[] = $module;
        }

        if ($modules === []) {
            return ToolResult::create(
                sprintf('No backend module in this installation matches "%s".', $query),
                ['query' => $query, 'matchCount' => 0, 'modules' => [], 'checked' => [], 'answeredBy' => 'installation'],
            );
        }

        $lines = [sprintf('%d backend module(s)%s:', count($modules), $query === '' ? '' : ' matching "' . $query . '"')];
        foreach ($modules as $module) {
            $lines[] = '- ' . implode(' > ', array_merge($module['parents'], [$module['identifier']]));
            $lines[] = '  ' . $module['path'] . '  (' . $module['extension'] . ')';
            if ($module['labels'] !== '') {
                $lines[] = '  ' . $module['labels'];
            }
            if ($module['navigationComponent'] !== '') {
                $lines[] = '  navigation: ' . $module['navigationComponent'];
            }
            foreach ($module['routes'] as $route) {
                if ($route['name'] === '_default') {
                    continue;
                }
                $lines[] = '  route ' . $route['identifier'] . '  ' . $route['path'];
            }
        }
        $lines[] = '';
        $lines[] = 'A module is declared in its extension\'s Configuration/Backend/Modules.php; the label in '
            . 'brackets is a translation domain reference. The navigation component is the resolved one: a module '
            . 'inherits its parent\'s, so the registration file of a page-tree navigated module often names none.';

        return ToolResult::create(implode("\n", $lines), [
            'query' => $query,
            'matchCount' => count($modules),
            'modules' => $modules,
            'checked' => [],
            'answeredBy' => 'installation',
        ]);
    }

    /**
     * What a registration file names that this installation does not have.
     *
     * An installation with a rebuild behind it caught each of five registration
     * mistakes in one session. The cycle was: edit the file, flush the cache,
     * ask the registry, `D-FBK-055`. This is the half that needs neither. It is
     * the half whose three fields fail when a user opens the module and never
     * on a read of the file.
     *
     * The file comes in as text. To execute it would run the caller's own PHP
     * in this process, which nothing here does. So a value a constant or a
     * variable computes comes back as unread rather than followed.
     *
     * @param array<int, mixed> $registered
     */
    private static function check(string $file, array $registered): ToolResult
    {
        if (!is_file($file)) {
            return ToolResult::create(
                sprintf('No file at %s. Name the Configuration/Backend/Modules.php to check.', $file),
                ['query' => '', 'matchCount' => 0, 'modules' => [], 'checked' => [], 'answeredBy' => 'installation'],
            );
        }

        $identifiers = [];
        foreach ($registered as $module) {
            if (is_array($module) && is_string($module['identifier'] ?? null)) {
                $identifiers[$module['identifier']] = true;
            }
        }

        $checked = [];
        $notes = [];
        foreach (self::entries((string) file_get_contents($file)) as $identifier => $entry) {
            $parent = $entry['parent'] ?? null;
            $icon = $entry['iconIdentifier'] ?? null;
            $labels = self::labels($entry['labels'] ?? null);
            $notes[(string) $identifier] = $labels['note'];
            $checked[] = [
                'identifier' => (string) $identifier,
                'parent' => (string) ($parent ?? ''),
                'parentRegistered' => $parent === null ? null : isset($identifiers[$parent]),
                'iconIdentifier' => (string) ($icon ?? ''),
                'iconRegistered' => $icon === null ? null : Icons::find($icon) !== null,
                'labels' => (string) ($entry['labels'] ?? ''),
                'labelsResource' => $labels['resource'],
                'labelsRegistered' => $labels['registered'],
            ];
        }

        $lines = [sprintf('%d module(s) declared in %s:', count($checked), $file)];
        foreach ($checked as $entry) {
            $lines[] = '- ' . $entry['identifier'];
            $lines[] = $entry['parentRegistered'] === null
                ? '  no parent — a first-level module registers no route unless it declares standalone'
                : sprintf(
                    '  parent %s — %s',
                    $entry['parent'],
                    $entry['parentRegistered'] ? 'registered here' : 'NOT registered here',
                );
            if ($entry['iconRegistered'] !== null) {
                $lines[] = sprintf(
                    '  icon %s — %s',
                    $entry['iconIdentifier'],
                    $entry['iconRegistered'] ? 'registered here' : 'NOT registered here',
                );
            }
            if ($entry['labels'] !== '') {
                $lines[] = '  labels ' . $entry['labels'] . ' — ' . $notes[$entry['identifier']];
            }
        }
        $lines[] = '';
        $lines[] = 'Read as text: nothing in the file was executed, so a value a constant or a variable computes is '
            . 'not seen. The labels are resolved against the label files this installation ships rather than against '
            . 'the registry, which is what makes them answerable before the module is registered.';

        return ToolResult::create(implode("\n", $lines), [
            'query' => '',
            'matchCount' => count($checked),
            'modules' => [],
            'checked' => $checked,
            'answeredBy' => 'installation',
        ]);
    }

    /**
     * What the labels of one entry resolve to in this installation.
     *
     * `BaseModule` reads the module title out of one trans-unit, and which one
     * follows from the form. An `LLL:` reference gets `mlang_tabs_tab`
     * appended, a translation domain gets `title`. A value that is neither
     * matches no branch and leaves the module without a title at all. Read in
     * `.checkouts/12.4`, `13.4`, `14.3` and `main`, which differ in the domain
     * branch alone. It arrived with the domains themselves, so below that
     * version the same value names nothing.
     *
     * Each of these fails when a user opens the module and never on a read of
     * the file. That is what `D-FBK-055` had the check built for.
     *
     * @return array{resource: string, registered: ?bool, note: string}
     */
    private static function labels(?string $labels): array
    {
        if ($labels === null || $labels === '') {
            return ['resource' => '', 'registered' => null, 'note' => ''];
        }

        $empty = ' — the module renders an empty title';
        if (str_starts_with($labels, 'LLL:')) {
            $unit = 'mlang_tabs_tab';
        } elseif (!str_contains($labels, ':') && str_contains($labels, '.')) {
            $unit = 'title';
            $major = Instance::typo3Major();
            if ($major !== null && $major < TranslationDomainLookup::SINCE) {
                return [
                    'resource' => '',
                    'registered' => false,
                    'note' => sprintf(
                        'TYPO3 %d resolves no translation domains, so this names no file%s. Reference the XLF '
                        . 'itself: LLL:EXT:<key>/Resources/Private/Language/locallang_mod.xlf',
                        $major,
                        $empty,
                    ),
                ];
            }
        } else {
            return [
                'resource' => '',
                'registered' => false,
                'note' => 'neither an LLL: reference nor a translation domain' . $empty,
            ];
        }

        $file = Labels::file($labels);
        if ($file === null) {
            return [
                'resource' => '',
                'registered' => false,
                'note' => 'no label file here answers to that' . $empty,
            ];
        }

        $registered = isset(Labels::units($file['absolute'])[$unit]);

        return [
            'resource' => $file['resource'],
            'registered' => $registered,
            'note' => $registered
                ? $file['resource'] . ', which contains ' . $unit
                : $file['resource'] . ' contains no ' . $unit . ' unit' . $empty,
        ];
    }

    /**
     * The entries of a declarative registration file, by identifier.
     *
     * A top-level key opens at one indent and its fields sit at two. That is
     * the form of every one of these files and what the parser here stands on.
     * A file in another form reads as no entries, which is an answer rather
     * than a wrong one.
     *
     * @return array<string, array<string, string>>
     */
    private static function entries(string $contents): array
    {
        preg_match_all(
            "/^    '([A-Za-z0-9_]+)' => \\[\r?\n(.*?)^    \\],/ms",
            $contents,
            $blocks,
            PREG_SET_ORDER,
        );

        $entries = [];
        foreach ($blocks as $block) {
            $fields = [];
            foreach (['parent', 'iconIdentifier', 'labels'] as $field) {
                if (preg_match("/'" . $field . "' => '([^']*)'/", $block[2], $value) === 1) {
                    $fields[$field] = $value[1];
                }
            }
            $entries[$block[1]] = $fields;
        }

        return $entries;
    }

    /**
     * One module of the topic, in the shape the schema declares.
     *
     * @param array<mixed> $module
     * @return array{identifier: string, parents: array<int, string>, extension: string, labels: string, path: string, position: string, navigationComponent: string, access: string, routes: array<int, array{name: string, identifier: string, path: string, target: string}>}
     */
    private static function shape(array $module): array
    {
        $routes = [];
        foreach (is_array($module['routes'] ?? null) ? $module['routes'] : [] as $route) {
            if (!is_array($route)) {
                continue;
            }
            $routes[] = [
                'name' => (string) ($route['name'] ?? ''),
                'identifier' => (string) ($route['identifier'] ?? ''),
                'path' => (string) ($route['path'] ?? ''),
                'target' => (string) ($route['target'] ?? ''),
            ];
        }

        return [
            'identifier' => (string) ($module['identifier'] ?? ''),
            'parents' => array_values(array_map(
                'strval',
                is_array($module['parents'] ?? null) ? $module['parents'] : [],
            )),
            'extension' => (string) ($module['extension'] ?? ''),
            'labels' => (string) ($module['labels'] ?? ''),
            'path' => (string) ($module['path'] ?? ''),
            'position' => (string) ($module['position'] ?? ''),
            'navigationComponent' => (string) ($module['navigationComponent'] ?? ''),
            'access' => (string) ($module['access'] ?? ''),
            'routes' => $routes,
        ];
    }
}
