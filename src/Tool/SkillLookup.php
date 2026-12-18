<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use TYPO3\DevCompanion\Knowledge\Coverage;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;
use TYPO3\DevCompanion\Sdk\Skills;
use TYPO3\DevCompanion\Server\ExcludedTools;

/**
 * The task skills, for a session whose project has none installed.
 *
 * The typo3://skill resources serve the same files. Eighteen recorded sessions
 * read none of them, also where a brief named the URI, and all of them called
 * tools. So the same bytes come from a tool.
 */
final class SkillLookup extends ReadOnlyTool
{
    /**
     * Said in front of a skill where the two describe tools are not offered.
     *
     * `skills/base.md` opens its order with them, and its step 3 leaves
     * `targetVersion` out. Three recorded sessions took the whole order as void
     * when the first call was not there. Behind the skill, four more read the
     * steps they could not take before they reached this.
     */
    public const WITHOUT_A_PROJECT = 'This server reads no project, so read this before the workflow. '
        . 'Every tool a step names that is not in your tool list reads an installation. The step says beside it '
        . 'which file in the checkout gives the same fact. Mark each declared command check, '
        . 'change or unknown yourself, from what it runs. The order continues at typo3_task_guide. Pass repository '
        . 'there, and as targetVersion the typo3/cms-core constraint from composer.json as written, also where a '
        . 'step says to leave targetVersion out: this server cannot read which majors the package declares. Pass a '
        . 'single version only for a task about one major.';

    public static function name(): string
    {
        return 'typo3_skill_lookup';
    }

    public static function title(): string
    {
        return 'Read a task skill';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        return [Source::Knowledge];
    }

    public static function description(): string
    {
        return 'Return a task skill: the workflow an agent follows for one kind of TYPO3 work, with the order of the steps and the call that answers each fact. Call it with the id typo3_task_guide names in skills, before you read the checkout further, where your project has no copy of that skill installed. The answer has the skill and the order every task starts in, so one call is the whole workflow. Call it with no id for the list of skills and what each is for. Pass reference for one of the files a skill names, or files for several in one answer. typo3_task_guide is the call that decides which skill a task belongs to, and it gives the checks and hints of that one task.';
    }

    public static function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'id' => ['type' => 'string', 'description' => 'The id of one skill, for example typo3-extension-testing. The typo3- prefix is optional. Leave it out for the list of every skill.'],
                'base' => ['type' => 'boolean', 'default' => true, 'description' => 'false leaves references/base.md out. It is the same file in every skill, so pass false for every skill after the first in a session.'],
                'reference' => ['type' => 'string', 'description' => 'One file the skill names, for example references/audit-contract.md, in place of the skill itself. The answer for a skill lists the ones it has.'],
                'files' => ['type' => 'array', 'items' => ['type' => 'string', 'minLength' => 1], 'minItems' => 1, 'description' => 'Several files the skill names, in place of the skill itself, in one answer and in this order. An audit reads references/checklist.md and references/report.md of typo3-extension-health this way. Not with reference.'],
            ],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::object([
            'first' => Schema::string('What to read before body where this server reads no project: what replaces the calls a step names and this server does not offer. Empty where it offers them.'),
            'order' => Schema::string('The short order of every task from references/base.md, the calls due after the first edit among them. With SKILL.md, empty otherwise.'),
            'id' => Schema::nullableString('The skill the answer is for. Null where the call named none, or one this server does not publish.'),
            'file' => Schema::nullableString('The file in body, as the skill names it: SKILL.md or a reference. Where files named several, they in their order, separated by commas. Null where the answer is the list.'),
            'body' => Schema::string('The file, whole. Where files named several, each whole under a heading with its path. Empty where the answer is the list.'),
            'base' => Schema::string('references/base.md, the order every task starts in, which every skill sends its reader to first. Here with SKILL.md, empty otherwise and where base was false.'),
            'references' => Schema::listOf(Schema::string(), 'The other files this skill names, each one a value for reference.'),
            'skills' => Schema::listOf(Schema::object([
                'id' => Schema::string(),
                'summary' => Schema::string('The work the skill is for, in its own words.'),
            ], ['id', 'summary']), 'Every skill this server publishes, where the call named none or missed.'),
        ], ['first', 'order', 'id', 'file', 'body', 'base', 'references', 'skills']);
    }

    public static function answer(array $args): ToolResult
    {
        $asked = trim((string) ($args['id'] ?? ''));
        $published = array_column(Skills::skills(), 'summary', 'id');
        $id = isset($published[$asked]) ? $asked : 'typo3-' . $asked;

        if (!isset($published[$id])) {
            $skills = [];
            $lines = [$asked === '' ? 'The task skills this server publishes:' : sprintf(
                'No skill has the id %s. The task skills this server publishes:',
                $asked,
            )];
            foreach ($published as $skill => $summary) {
                $skills[] = ['id' => $skill, 'summary' => $summary];
                $lines[] = '- ' . $skill . ': ' . $summary;
            }

            return ToolResult::create(implode("\n", $lines), [
                'first' => '',
                'order' => '',
                'id' => null,
                'file' => null,
                'body' => '',
                'base' => '',
                'references' => [],
                'skills' => $skills,
            ], ['Call typo3_skill_lookup again with the id of the skill that covers the task.']);
        }

        $references = array_values(array_diff(Skills::references($id), [Skills::BASE]));
        // Several references in one call: an audit read the skill, its
        // checklist and its report skeleton in three (`D-SKL-142`).
        $wanted = is_array($args['files'] ?? null)
            ? array_values(array_filter(array_map(static fn(mixed $file): string => trim(is_string($file) ? $file : ''), $args['files'])))
            : [];
        $reference = $wanted === [] ? trim((string) ($args['reference'] ?? '')) : implode(', ', $wanted);
        $unknown = array_values(array_filter(
            $wanted === [] ? array_filter([$reference]) : $wanted,
            static fn(string $file): bool => $file !== Skills::BASE && !in_array($file, $references, true),
        ));
        if ($unknown !== []) {
            return ToolResult::create(sprintf('%s names no file %s.', $id, implode(', ', $unknown)), [
                'first' => '',
                'order' => '',
                'id' => $id,
                'file' => null,
                'body' => '',
                'base' => '',
                'references' => $references,
                'skills' => [],
            ], ['Pass one of references, or leave reference out for the skill itself.']);
        }

        $body = Coverage::inPlaceOfAbsentTools(match (true) {
            $reference === '' => Skills::read($id),
            count($wanted) > 1 => implode("\n\n---\n\n", array_map(
                static fn(string $file): string => '# ' . $file . "\n\n" . Skills::reference($id, $file),
                $wanted,
            )),
            default => Skills::reference($id, $wanted[0] ?? $reference),
        });
        $base = $reference === '' && ($args['base'] ?? true) !== false
            ? Coverage::inPlaceOfAbsentTools(Skills::reference($id, Skills::BASE))
            : '';
        $first = $reference === '' && !ExcludedTools::offers(ProjectDescribe::name()) ? self::WITHOUT_A_PROJECT : '';
        $order = $reference === '' ? Skills::order() : '';

        return ToolResult::create(
            ($first === '' ? '' : $first . "\n\n---\n\n")
                . ($order === '' ? '' : $order . "\n\n---\n\n")
                . $body . ($base === '' ? '' : "\n\n---\n\n" . Skills::BASE . "\n\n" . $base),
            [
                'first' => $first,
                'order' => $order,
                'id' => $id,
                'file' => $reference === '' ? 'SKILL.md' : $reference,
                'body' => $body,
                'base' => $base,
                'references' => $references,
                'skills' => [],
            ],
            $reference === '' ? ['Follow this workflow from its first step. base is where it starts.'] : [],
        );
    }
}
