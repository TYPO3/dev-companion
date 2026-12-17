<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use TYPO3\DevCompanion\Contribution\Forge;
use TYPO3\DevCompanion\Contribution\IssueReport;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;

/**
 * A new TYPO3 Core issue on forge.typo3.org, drafted, checked and handed over
 * as a link to the form with every field filled in.
 */
final class IssueReportGuide extends ReadOnlyTool
{
    protected const OPEN_WORLD = true;

    private const NOT_FILED = 'Nothing was filed: open the link, read the form, submit.';

    public static function name(): string
    {
        return 'typo3_issue_report_guide';
    }

    public static function title(): string
    {
        return 'Draft a TYPO3 Core issue';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        return [Source::Knowledge, Source::Network];
    }

    public static function description(): string
    {
        return 'Draft a new issue for the TYPO3 Core project on forge.typo3.org, for a bug or a task found on the way. Core only. The answer is the draft, the checks, and a link that opens the tracker\'s new-issue form with every field filled in. The fields are tracker, subject, description, TYPO3 Version, PHP Version, category, priority, target version, complexity, Is Regression, tags and parent task. Submitting stays yours: the form needs an account, and this tool files nothing. Pass the description as Textile, or as its parts: problem and stepsToReproduce. An issue says why something has to change, never how: the problem and its steps for a Bug, the intention for every other tracker. It never proposes a solution, so leave out the cause, the fix, the implementation and any diff. The checks name those, what the tracker would render wrong, and a Bug without its steps or its TYPO3 Version. They also name a category or target version the project does not have. The same call lists possible duplicates: the issues worded most like the subject and the description, or the issues that match searchFor. Every draft has the tag dev-companion. typo3_forge_lookup reads issues that already exist, and settles a negative this search leaves open.';
    }

    public static function inputSchema(): array
    {
        $properties = [
            'subject' => ['type' => 'string', 'minLength' => 1, 'description' => 'The title. Name the subsystem and what it does wrong, or the intention of a task, not how to change it; a triage reads this line instead of the report.'],
            'tracker' => ['type' => 'string', 'enum' => array_keys(IssueReport::TRACKERS), 'default' => 'Bug', 'description' => 'Bug for something broken. The core project offers these five and no other.'],
            'description' => ['type' => 'string', 'description' => 'The whole description as Textile: the problem and the steps to reproduce it for a Bug, the intention for every other tracker. Why, never how: no cause and no solution. Left out, the draft composes it from problem and stepsToReproduce.'],
            'problem' => ['type' => 'string', 'description' => 'The symptom, in the words it showed in: an exception message, a wrong value, a rendering that differs from the expected one. For every other tracker, the intention: what is missing or in the way today, and why that matters. Why, never how: no cause and no solution. Textile.'],
            'stepsToReproduce' => ['type' => 'array', 'items' => ['type' => 'string'], 'description' => 'One step per entry, from a state somebody else can reach. The draft writes them as an ordered list. A Bug needs them.'],
            'typo3Version' => ['type' => 'string', 'description' => 'The TYPO3 major you saw it on, such as 14. A full release number is cut to its major. A Bug does not go without it.'],
            'phpVersion' => ['type' => 'string', 'description' => 'The PHP major and minor you saw it on, such as 8.4. Optional.'],
            'category' => ['type' => 'string', 'description' => 'The area, in the tracker\'s own spelling. typo3_forge_lookup with category in your own words answers that spelling.'],
            'priority' => ['type' => 'string', 'enum' => array_keys(IssueReport::PRIORITIES), 'description' => 'Left out, the form keeps its default, Should have, which nearly every report has.'],
            'fixedVersion' => ['type' => 'string', 'description' => 'The form\'s Target version, by the name the form shows, such as next-patchlevel. It is the schedule\'s call, so set it where you take the fix on yourself.'],
            'isRegression' => ['type' => 'boolean', 'description' => 'Whether an earlier release did not have the defect.'],
            'complexity' => ['type' => 'string', 'enum' => IssueReport::COMPLEXITIES, 'description' => 'A guess at the fix. Optional.'],
            'tags' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'Free tags. The draft adds dev-companion to every report.'],
            'parentIssue' => ['type' => 'integer', 'minimum' => 1, 'description' => 'The issue this one is a part of.'],
            'searchFor' => ['type' => 'string', 'description' => 'Two or three words of the symptom, for a duplicate search by words. Without it, the call lists the issues worded most like the subject and the description.'],
        ];

        return [
            'type' => 'object',
            'properties' => $properties,
            'required' => ['subject'],
            'anyOf' => [
                Schema::branch('With a written description', $properties, ['description']),
                Schema::branch('With the description in parts', $properties, ['problem']),
            ],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::object([
            'subject' => Schema::string('The title as the form gets it.'),
            'tracker' => Schema::string('Bug, Feature, Task, Story or Epic.'),
            'description' => Schema::string('The description as Textile, as the form gets it unless descriptionInLink is false.'),
            'form' => Schema::listOf(Schema::object([
                'field' => Schema::string('The label the form shows.'),
                'value' => Schema::string('What the link fills in.'),
            ], ['field', 'value']), 'Every field the link fills, in the order the form shows them. A field that is not here stays as the form leaves it: Assignee and Sprint Focus are set by whoever takes the issue on.'),
            'url' => Schema::string('The tracker\'s new-issue form with these fields filled in. An anonymous reader passes the login first, and the form arrives filled after it.'),
            'descriptionInLink' => ['type' => 'boolean', 'description' => 'False where the description is too long for a link the tracker accepts. The link then fills every other field, and the description is pasted by hand.'],
            'duplicateSearch' => Schema::object([
                'query' => Schema::string('searchFor where the call gave it, and the subject where the search compared the whole report.'),
                'status' => ['type' => 'string', 'enum' => ['answered', 'empty', 'unavailable']],
                'total' => Schema::integer('How many issues matched, which may be more than the list contains.'),
            ], ['query', 'status', 'total']),
            'possibleDuplicates' => Schema::listOf(Schema::object([
                'issue' => Schema::integer('The issue number; typo3_forge_lookup with issue reads it whole.'),
                'subject' => Schema::string(),
                'tracker' => Schema::string(),
                'status' => Schema::string(),
                'url' => Schema::string('Where a person reads it.'),
            ], ['issue', 'subject', 'tracker', 'status', 'url']), 'Issues that contain every word of the search. Empty is not a negative: a wording reaches only the issues worded that way.'),
            'checks' => Schema::listOf(Schema::object([
                'level' => ['type' => 'string', 'enum' => ['error', 'warning', 'info']],
                'code' => Schema::string('Stable identifier of the check, for example missing-typo3-version.'),
                'message' => Schema::string(),
            ], ['level', 'code', 'message'])),
            'urlOwed' => Schema::string('What the caller does with url, stated beside it: nothing is filed until a person submits the form.'),
            'nextTools' => Schema::listOf(Schema::nextTool(), 'What follows the draft, named as the call that answers it.'),
        ], ['subject', 'tracker', 'description', 'form', 'url', 'descriptionInLink', 'duplicateSearch', 'possibleDuplicates', 'checks', 'urlOwed', 'nextTools']);
    }

    public static function answer(array $args): ToolResult
    {
        $draft = IssueReport::draft($args, new Forge());
        $next = [
            ['tool' => 'typo3_forge_lookup', 'when' => 'with issue and the number of each possible duplicate, and with backlog="newest" and createdSince where the search matched nothing.'],
            ['tool' => 'typo3_commit_message_guide', 'when' => 'with workflow="core" and the number the tracker gives the issue, for the Resolves: line of the patch that fixes it.'],
        ];

        $lines = ['Forge issue draft for the TYPO3 Core project. ' . self::NOT_FILED, ''];
        foreach ($draft['form'] as $field) {
            $lines[] = '- ' . $field['field'] . ': ' . $field['value'];
        }
        $lines[] = '';
        $lines[] = $draft['descriptionInLink'] ? 'Description, which the link fills in:' : 'Description, to paste into the form:';
        $lines[] = '```textile';
        $lines[] = $draft['description'];
        $lines[] = '```';
        $lines[] = '';
        $lines[] = 'The form, filled in: ' . $draft['url'];
        $lines[] = '';
        $lines[] = 'Checks:';
        foreach ($draft['checks'] as $check) {
            $lines[] = '- ' . strtoupper($check['level']) . ': ' . $check['message'];
        }
        if ($draft['possibleDuplicates'] !== []) {
            $lines[] = '';
            $lines[] = 'Possible duplicates:';
            foreach ($draft['possibleDuplicates'] as $hit) {
                $lines[] = sprintf('- #%d · %s · %s · %s · %s', $hit['issue'], $hit['tracker'], $hit['status'], $hit['subject'], $hit['url']);
            }
        }
        $lines[] = '';
        foreach ($next as $tool) {
            $lines[] = $tool['tool'] . ' — ' . $tool['when'];
        }

        return ToolResult::create(implode("\n", $lines), $draft + ['urlOwed' => self::NOT_FILED, 'nextTools' => $next]);
    }
}
