<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use TYPO3\DevCompanion\Knowledge\Documents;
use TYPO3\DevCompanion\Knowledge\Hints;
use TYPO3\DevCompanion\Knowledge\Scope;
use TYPO3\DevCompanion\Knowledge\Versions;
use TYPO3\DevCompanion\Result\MatchedHints;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;
use TYPO3\DevCompanion\Result\VersionScope;

/**
 * Hints for TYPO3 core paths or task topics, grouped by section.
 */
final class HintLookup extends ReadOnlyTool
{
    private const NAME_THE_BACKEND = 'Frontend theming: https://docs.typo3.org. Name the backend in the task if you '
        . 'are styling a backend module, or the styleguide if the work is a backend component and its demo.';

    private const NAME_MORE = 'Name a path or a more specific topic, or ask for one of the ids below.';

    private const LIST_WITHHELD = 'call again with availableHints true to list them.';

    /**
     * The most hints one call answers with, and the ceiling of `limit`.
     *
     * A brief matches a second time at this number to name what its own slice
     * dropped (`R-GUI-012`). So what it points at is what this tool would hand
     * back rather than a longer list nothing answers with.
     */
    public const MAX_HINTS = 10;

    public static function name(): string
    {
        return 'typo3_hint_lookup';
    }

    public static function title(): string
    {
        return 'Find hints for a path';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        return [Source::Knowledge];
    }

    public static function description(): string
    {
        return 'Return hints for TYPO3 core paths or task topics, grouped by section. A hint is a convention at the code itself: what to write at a path, which idiom a subsystem uses, what a finding costs. A procedure in steps is typo3_rule_lookup instead. That is the commit message conventions, the changelog entry a change needs, the Gerrit push and amend workflow, the setup of an extension manual. The checklist a change needs, with the hints its paths match beside it, is typo3_task_guide. Where the paths read as a project or third-party extension the hints still come back, because the conventions transfer. The "Backend CSS" and "Backend TypeScript and JavaScript" sections describe the TYPO3 backend interface. The answer withholds them, with the reason, where the task names the frontend. The subjects are ' . implode(', ', Hints::subjects()) . '.';
    }

    public static function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'paths' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'File paths related to the task, as they are in the repository they belong to. The answer places each on its own, so a core path and an extension path in one call match separately. It labels a statement where it obliges the other one.'],
                'task' => ['type' => 'string', 'description' => 'Short task description or topic, in English. A symptom is a query this takes as readily as a subject. The search reads a hint by its own statements. A phrase in its index reaches it from the layer that explains the failure rather than the one the failure showed in. Matching is lexical against English text, so another language reaches only the loanwords.'],
                'id' => ['type' => 'string', 'description' => 'Ask for one hint by its id, for example language-files, instead of a match. Every answer lists the ids it did not return. So you request a subject a query missed by name rather than guess at it in other words.'],
                'ids' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'Ask for several hints by their ids in one call, where a brief or a skill names more than one. The answer gives each of them whole, in the order given, together with id where both are passed.'],
                'targetVersion' => ['type' => 'string', 'description' => 'The TYPO3 version the answer has to be true for, for example "13.4" or "14". The answer leaves out statements that are not true there, those the repository needs for another major it declares included. Defaults to every major this repository declares typo3/cms-core for, or to the installation this server started in where there is no declaration. Where there is neither, nothing filters and every statement names the versions it is true for. Or pass the typo3/cms-core constraint of the package\'s composer.json as written, for example "^13.4 || ^14.3", to be answered for every major it admits.'],
                'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => self::MAX_HINTS, 'default' => 6, 'description' => 'Maximum number of hints.'],
                'availableHints' => ['type' => 'boolean', 'default' => false, 'description' => 'Ask for the index of the ids beside it on a call that names an id. The answer withholds it there by default. A caller who names an id has already chosen, and the list was two thirds of what such an answer contained. A call that matches by paths or task returns it either way, and so does an id that matched nothing.'],
            ],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::object([
            'task' => Schema::nullableString(),
            'paths' => Schema::listOf(Schema::string()),
            'scopes' => Schema::scopes('Which kind of work each path is. Paths of different scope match separately, so a hint that came back for one of them is about that path.'),
            'targetVersion' => Schema::nullable(['type' => 'integer', 'description' => 'The TYPO3 major this repository runs — stated by the caller, or read from the installation. Null means no version filtered anything and every statement names its own range. Where the repository serves several majors, targetVersions is what the answer is true for.']),
            'targetVersions' => Schema::listOf(['type' => 'integer'], 'Every TYPO3 major the answer is true for. One entry is the ordinary case. Several mean this repository declares typo3/cms-core for more than one of them, so the answer keeps a statement that is true on any. Where two statements about the same subject differ, the difference is the constraint the code lives under rather than drift. Empty when no version filtered anything.'),
            'domains' => Schema::listOf(Schema::string(), 'A hint outside these domains comes back only where the task spells out a phrase in its index and no hint inside them claims it. That is how a symptom reaches the layer that explains it.'),
            'withheldCategories' => Schema::listOf(Schema::string(), 'Categories that matched the domains and stay out because the task names the frontend. "Backend CSS" and "Backend TypeScript and JavaScript" describe the TYPO3 backend interface and are wrong advice for what a website renders. See docs.typo3.org for a frontend theme.'),
            'hints' => Schema::listOf(Schema::hintRecord()),
            'bestCoverage' => Schema::nullable(['type' => 'number', 'description' => 'How much of the task the closest hint above covers, between 0 and 1, where 1 is every word of it. A hint answers on its own from 0.5. Below that it is here because it claims one of the paths you named or a phrase somebody anticipated. That is not the same as an answer to the question. Six well-formed hints that all got in that way read exactly like six that answer you, and this is what tells them apart. Null on a call that named an id, which is not a guess at anybody\'s words.']),
            'availableHints' => Schema::listOf(Schema::hintReference(), 'The hints that exist in the searched domains, minus the ones above, closest first. What the limit cut stands before what matched too little to return. That order is the matcher\'s, so it contains where a query matched, which is every call except one that names an id. An id that matched nothing lists every id there is, in corpus order. An id that matched leaves this empty unless the call asked for it, and availableHintsWithheld says how many stay out.'),
            'availableHintsWithheld' => ['type' => 'integer', 'description' => 'How many ids beside it stay out of availableHints. Non-zero only on a call that named an id and matched one without a request for the index; pass availableHints true to receive them.'],
            'documents' => Schema::listOf(Schema::object([
                'uri' => Schema::string(),
                'hint' => Schema::string('The returned hint this document is the long form of.'),
            ], ['uri', 'hint']), 'Knowledge documents that declare themselves the long form of a hint above. A hint is the convention in short and the document is the same subject at length. Where it gives a file, it is the file itself.'),
        ], ['paths', 'domains', 'withheldCategories', 'scopes', 'hints', 'bestCoverage', 'availableHints', 'availableHintsWithheld', 'documents']);
    }

    /**
     * How much of the query the closest returned hint covers, or null where no
     * words took part in the match at all.
     *
     * Read off what the matcher already recorded per hit rather than scored
     * again. `D-ANS-115` put it there for the probe, and this is the same
     * number in the answer. The unmatched words of the query were the other
     * candidate and are worse. A term weighs by how few hints contain it, so the
     * rarest unmatched word of a real query was "via".
     *
     * @param array<int, array<string, mixed>> $hints
     */
    private static function bestCoverage(array $hints): ?float
    {
        $best = null;
        foreach ($hints as $hint) {
            $on = $hint['matchedOn'] ?? null;
            if (!is_array($on) || !is_float($on['coverage'] ?? null)) {
                continue;
            }
            $best = max($best ?? 0.0, $on['coverage']);
        }

        return $best === null ? null : round($best, 2);
    }

    /**
     * The matched hints of a core path without those written for a project or
     * an extension, which move to the front of the available ones.
     *
     * @param array{matchedHints: array<int, array<string, mixed>>, availableHints: array<int, array<string, mixed>>} $result
     * @return array{matchedHints: array<int, array<string, mixed>>, availableHints: array<int, array<string, mixed>>}
     */
    private static function withoutOutsideHints(array $result): array
    {
        $kept = [];
        $named = [];
        foreach ($result['matchedHints'] as $hint) {
            if (($hint['scope'] ?? null) instanceof Scope && $hint['scope']->isOutsideTheCore()) {
                $named[] = [
                    'id' => (string) $hint['id'],
                    'title' => (string) $hint['title'],
                    'category' => (string) $hint['category'],
                ];
                continue;
            }
            $kept[] = $hint;
        }
        $result['matchedHints'] = $kept;
        $result['availableHints'] = [...$named, ...$result['availableHints']];

        return $result;
    }

    public static function answer(array $args): ToolResult
    {
        $paths = array_map('strval', $args['paths'] ?? []);
        $task = isset($args['task']) ? (string) $args['task'] : null;
        $limit = (int) ($args['limit'] ?? 6);
        $id = isset($args['id']) ? trim((string) $args['id']) : '';
        // Several by id in one call rather than one call each, which repeated
        // the same envelope six times for a sitepackage (`D-ANS-188`).
        $ids = array_values(array_unique(array_filter(
            array_map(static fn(mixed $one): string => trim((string) $one), [$id, ...($args['ids'] ?? [])]),
            static fn(string $one): bool => $one !== '',
        )));
        $index = (bool) ($args['availableHints'] ?? false);
        $stated = isset($args['targetVersion']) ? (string) $args['targetVersion'] : null;
        $target = Versions::target($stated);
        $targets = Versions::targets($stated);

        // Paths of different scope get separate questions, so a statement that
        // declares whose it is can get a label against the paths it matched
        // for. Matched together, an extension path would get its answer under
        // the core path's scope.
        $scopes = Scope::ofEach($paths, $task ?? '');
        $groups = Scope::groups($paths, $scopes, $task ?? '');
        $outside = Scope::pathsOf($scopes, Scope::Project, Scope::Extension);
        $outsideCore = count($groups) === 1 && $groups[0]['scope']->isOutsideTheCore();

        $found = [];
        foreach ($groups as $group) {
            foreach ($ids === [] ? [''] : $ids as $one) {
                $matched = Hints::find($group['paths'], $task ?? '', $limit, $one, $targets, $index);
                // Matched by core paths alone, a project or extension convention
                // is named, not quoted. A CKEditor patch got the build scripts of
                // a project and the asset build of an extension in full, a third
                // of the answer. A query that asks for one still gets it, with
                // the label that says whose it is (`D-GUI-047`).
                if ($group['scope'] === Scope::Core && $one === '' && trim($task ?? '') === '') {
                    $matched = self::withoutOutsideHints($matched);
                }
                $found[] = ['scope' => $group['scope'], 'paths' => $group['paths'], 'result' => $matched];
            }
        }
        $result = MatchedHints::merged($found);

        $lines = [];
        $due = [];
        if ($outsideCore) {
            $lines[] = Scope::OUTSIDE_CORE_NOTICE . ' The hints below are conventions that may transfer. '
                . 'typo3_server_scope states the boundary.';
            $lines[] = '';
        } elseif ($outside !== []) {
            $lines[] = Scope::outsideCoreAmong($outside) . ' The conventions matched there transfer.';
            $lines[] = '';
        }
        if (Scope::pathsOf($scopes, Scope::Uncertain) !== []) {
            $lines[] = Scope::UNCERTAIN_NOTICE;
            $lines[] = '';
        }
        if ($result['withheldCategories'] !== []) {
            $lines[] = sprintf(
                'This task names the frontend, so %s is withheld: it describes the TYPO3 backend interface — its '
                . 'Sass sources, its --typo3-* properties, its color schemes — and would be inverted advice for '
                . 'what a website renders. %s',
                implode(' and ', $result['withheldCategories']),
                self::NAME_THE_BACKEND,
            );
            $lines[] = '';
            $due[] = self::NAME_THE_BACKEND;
        }
        if ($ids !== []) {
            $lines[] = (count($ids) === 1 ? 'Hint requested by id: ' : 'Hints requested by id: ') . implode(', ', $ids);
        }
        if ($task !== null && $task !== '') {
            $lines[] = 'Task: ' . $task;
        }
        if ($paths !== []) {
            $lines[] = "Paths:\n" . implode("\n", array_map(
                static fn(array $entry): string => '- ' . $entry['path']
                    . ($entry['scope'] === Scope::Core ? '' : ' (' . $entry['scope']->value . ')'),
                $scopes,
            ));
        }
        $lines[] = VersionScope::line($targets, $stated);
        if ($result['domains'] !== []) {
            $lines[] = 'Domains: ' . implode(', ', $result['domains'])
                . ' (a hint outside these domains is shown only where the task names its own vocabulary'
                . ($result['withheldCategories'] === []
                    ? ')'
                    : ', and ' . implode(' and ', $result['withheldCategories']) . ' was withheld inside them)');
        }
        $lines[] = '';
        $lines[] = 'Hints:';

        // Before the hints rather than after them, because it is what says how
        // to read them, `D-ANS-130`. A caller that got six adjacent hints and
        // no sign of the miss spent three calls on one question. Was any of
        // them about the question at all.
        $coverage = self::bestCoverage($result['matchedHints']);
        if ($coverage !== null && $coverage < Hints::MIN_COVERAGE) {
            // The next call stands whole, with its arguments: a caller who
            // read "where none of them is it" decided it was, and never
            // searched the manual (`D-ANS-130`).
            $next = sprintf(
                'The next call is typo3_documentation_lookup with queries %s and targetVersion "%s".',
                (string) json_encode([$task !== null && $task !== '' ? $task : 'your question'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                $stated ?? ($target === null ? 'your TYPO3 version' : (string) $target),
            );
            $lines[] = sprintf(
                'The closest of these covers %d%% of your question. Each got here by claiming a path you named or '
                . 'a phrase this corpus anticipated, rather than by being about what you asked. So these hints '
                . 'are the nearest subjects and not the answer. %s',
                (int) round($coverage * 100),
                $next,
            );
            $lines[] = '';
            $due[] = $next;
        }

        if ($result['matchedHints'] !== []) {
            // One block per scope, and the heading only where there is more
            // than one of them. The caller asked about two repositories, and
            // which half of the answer is about which path is the answer.
            $sectionTexts = [];
            foreach ($found as $group) {
                if ($group['result']['matchedHints'] === []) {
                    continue;
                }
                if (count($found) > 1) {
                    $sectionTexts[] = sprintf(
                        '# For %s%s',
                        implode(' and ', $group['paths']),
                        $group['scope'] === Scope::Core ? '' : ' — ' . $group['scope']->value,
                    );
                }
                $sectionTexts[] = MatchedHints::sections(
                    $group['result']['matchedHints'],
                    $group['scope'],
                    $target,
                );
            }
            $lines[] = implode("\n\n", $sectionTexts);
            $due = [...$due, ...MatchedHints::due($result['matchedHints'], $target)];
        } elseif ($result['withheldCategories'] !== []) {
            $lines[] = 'Nothing is left to show: the only domain this task touched is one this server answers for '
                . 'the backend alone.';
        } elseif ($id !== '') {
            $lines[] = sprintf('There is no hint with the id "%s".', $id);
        } else {
            $lines[] = 'No hint matched. ' . self::NAME_MORE;
            $due[] = self::NAME_MORE;
        }

        // The long form of a returned hint, where a document declares itself as
        // one, `D-KNW-057`. Declared on the document rather than in every hint
        // that has one. So the crossing `D-KNW-008` describes is one statement
        // instead of a sentence per cell.
        $expanding = [];
        foreach ($result['matchedHints'] as $hint) {
            foreach (Documents::forHint($hint['id']) as $document) {
                $expanding[$document['id']] = $hint['id'] . ' — ' . $document['title'];
            }
        }
        if ($expanding !== []) {
            $lines[] = '';
            $lines[] = 'Read at length, as a resource:';
            foreach ($expanding as $documentId => $label) {
                $lines[] = '- ' . Documents::uri($documentId) . ' (' . $label . ')';
            }
        }

        // The index is the difference between "nothing matched your words" and
        // "nobody wrote this down". Without it both answers read the same. The
        // caller tries other words for a subject that does not exist, or gives
        // up on one that does. It travels on an answer that matched as well,
        // because a match is a guess at the caller's words. Three hints about
        // something else read as a subject nobody wrote down, and that answer
        // has not even an empty result to read as one. The order is the
        // matcher's, so the first entry is the one the limit cut, and the copy
        // says so. A list read as a catalogue is a list nobody reads past
        // (`D-ANS-075`).
        if ($result['availableHints'] !== []) {
            $lines[] = '';
            $lines[] = match (true) {
                $result['matchedHints'] === [] && $id !== '' => 'The ids there are:',
                $result['matchedHints'] === [] => 'Hints that exist in these domains, closest first, requestable by id:',
                $id !== '' => 'The hints alongside it, requestable by id:',
                default => 'What matched above is a guess at your words. The rest of these domains, closest first, requestable by id:',
            };
            foreach ($result['availableHints'] as $entry) {
                $lines[] = '- ' . $entry['id'] . ' — ' . $entry['title'] . ' (' . $entry['category'] . ')';
            }
        }

        // What stayed out counts either way (`R-ANS-030`), because a caller
        // cannot ask for a list it never heard of.
        if ($result['availableHintsWithheld'] > 0) {
            $lines[] = '';
            $lines[] = sprintf(
                '%d more hints stand beside this one in its domains. They are left out because you named an id '
                . 'rather than searched; %s',
                $result['availableHintsWithheld'],
                self::LIST_WITHHELD,
            );
            $due[] = self::LIST_WITHHELD;
        }

        return ToolResult::create(implode("\n", $lines), [
            'task' => $task === '' ? null : $task,
            'paths' => array_values($paths),
            'scopes' => $scopes,
            'targetVersion' => $target,
            'targetVersions' => $targets,
            'domains' => $result['domains'],
            'withheldCategories' => $result['withheldCategories'],
            'hints' => MatchedHints::records($result['matchedHints']),
            'bestCoverage' => $coverage,
            'availableHints' => $result['availableHints'],
            'availableHintsWithheld' => $result['availableHintsWithheld'],
            'documents' => array_map(
                static fn(string $documentId): array => [
                    'uri' => Documents::uri($documentId),
                    'hint' => strtok($expanding[$documentId], ' '),
                ],
                array_keys($expanding),
            ),
        ], $due);
    }
}
