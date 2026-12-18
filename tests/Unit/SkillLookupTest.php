<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Unit;

use Mcp\Server\ClientGateway;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\DevCompanion\Knowledge\Coverage;
use TYPO3\DevCompanion\Paths;
use TYPO3\DevCompanion\Sdk\ResourceHandler;
use TYPO3\DevCompanion\Sdk\SkillReferenceHandler;
use TYPO3\DevCompanion\Sdk\Skills;
use TYPO3\DevCompanion\Server\ExcludedTools;
use TYPO3\DevCompanion\Tests\Support\Decision;
use TYPO3\DevCompanion\Tool\Registry;
use TYPO3\DevCompanion\Tool\SkillLookup;
use TYPO3\DevCompanion\Tool\TaskGuide;

/** The task skills as a tool answers them, and as the instructions outside any repository name them. */
#[Decision('D-DIS-038')]
final class SkillLookupTest extends TestCase
{
    protected function tearDown(): void
    {
        putenv(ExcludedTools::VARIABLE);
    }

    #[Test]
    public function oneCallAnswersTheSkillAndTheOrderEveryTaskStartsIn(): void
    {
        $answer = Registry::call('typo3_skill_lookup', ['id' => 'typo3-extension-testing'])->data;

        self::assertSame(Skills::read('typo3-extension-testing'), $answer['body']);
        self::assertSame(Skills::reference('typo3-extension-testing', Skills::BASE), $answer['base']);
        self::assertNotContains(Skills::BASE, $answer['references']);
    }

    #[Test]
    public function theIdAnswersWithoutItsPrefix(): void
    {
        self::assertSame(
            'typo3-extension-health',
            Registry::call('typo3_skill_lookup', ['id' => 'extension-health'])->data['id'],
        );
    }

    #[Test]
    public function aReferenceTheSkillNamesAnswersAlone(): void
    {
        $skill = Registry::call('typo3_skill_lookup', ['id' => 'typo3-extension-health'])->data;
        $answer = Registry::call('typo3_skill_lookup', [
            'id' => 'typo3-extension-health',
            'reference' => $skill['references'][0],
        ])->data;

        self::assertSame(Skills::reference('typo3-extension-health', $skill['references'][0]), $answer['body']);
        self::assertSame('', $answer['base']);
    }

    #[Test]
    public function aCallWithoutAnIdListsEveryPublishedSkill(): void
    {
        $answer = Registry::call('typo3_skill_lookup', [])->data;

        self::assertSame(array_column(Skills::skills(), 'id'), array_column($answer['skills'], 'id'));
        self::assertSame($answer['skills'], Registry::call('typo3_skill_lookup', ['id' => 'no-such'])->data['skills']);
    }

    /** `skills/base.md` opens with two calls a server outside any project does not offer. */
    #[Test]
    public function aSkillSaysWhereItsOrderContinuesWithoutTheDescribeTools(): void
    {
        putenv(ExcludedTools::VARIABLE . '=typo3_project_describe,typo3_extension_describe');

        $answer = Registry::call('typo3_skill_lookup', ['id' => 'typo3-extension-testing']);

        self::assertSame('first', array_key_first($answer->data));
        self::assertStringContainsString('The order continues at typo3_task_guide', $answer->data['first']);
        // The constraint, as the instructions ask (`D-VER-010`). A run read
        // "pass the one the task is for" beside them as a contradiction.
        self::assertStringContainsString('as targetVersion the typo3/cms-core constraint from composer.json as written', $answer->data['first']);
        self::assertStringStartsWith($answer->data['first'], $answer->text);
    }

    /**
     * The native route served the raw files. Two interactive runs of
     * 2026-12-11 read `typo3_project_describe` as required and missing, and
     * one called `typo3_task_guide` ninth (`D-DIS-042`).
     */
    #[Decision('D-DIS-042')]
    #[Test]
    public function aSkillReadNativelyIsTheBodyTheToolServes(): void
    {
        putenv(ExcludedTools::VARIABLE . '=typo3_project_describe,typo3_extension_describe');
        $id = 'typo3-core-patch-checkout';
        $gateway = self::createStub(ClientGateway::class);

        $body = (new ResourceHandler())->read(ResourceHandler::skillUri($id), $gateway);
        self::assertStringStartsWith("---\nname: " . $id . "\n", $body);
        self::assertStringContainsString("---\n\n" . SkillLookup::WITHOUT_A_PROJECT . "\n", $body);

        $base = (new SkillReferenceHandler())->read(
            ResourceHandler::skillReferenceUri($id, Skills::BASE),
            ['skill' => $id, 'reference' => 'base.md'],
            $gateway,
        );
        self::assertStringContainsString('`typo3_project_describe` (not in your tool list here: read ', $base);
        self::assertSame(Registry::call('typo3_skill_lookup', ['id' => $id])->data['base'], $base);

        // A host checks every file against the digest skills/list declares.
        $manifest = array_column(Skills::manifest($id)['resources'], 'digest', 'uri');
        self::assertSame('sha256:' . hash('sha256', $body), $manifest[ResourceHandler::skillUri($id)]);
        self::assertSame('sha256:' . hash('sha256', $base), $manifest[ResourceHandler::skillReferenceUri($id, Skills::BASE)]);
    }

    #[Test]
    public function baseFalseLeavesTheSharedOrderOut(): void
    {
        $answer = Registry::call('typo3_skill_lookup', ['id' => 'typo3-extension-testing', 'base' => false]);

        self::assertSame('', $answer->data['base']);
        self::assertStringNotContainsString(Skills::reference('typo3-extension-testing', Skills::BASE), $answer->text);
    }

    #[Decision('D-DIS-039')]
    #[Test]
    public function anAnswerThatNamesAnAbsentToolNamesTheFileThatReplacesIt(): void
    {
        putenv(ExcludedTools::VARIABLE . '=typo3_project_describe,typo3_icon_lookup');

        $notice = Coverage::absentToolsNotice('Call typo3_project_describe first, then typo3_hint_lookup.');

        self::assertStringContainsString('- typo3_project_describe: composer.json', $notice);
        self::assertSame('', Coverage::absentToolsNotice('typo3_hint_lookup answers it.'));

        // A skill says it in the step, so nothing in front repeats it.
        $skill = Registry::call('typo3_skill_lookup', ['id' => 'typo3-extension-testing'])->text;
        self::assertStringContainsString('`typo3_project_describe` (not in your tool list here: read composer.json', $skill);
        self::assertStringNotContainsString('typo3_project_describe:', Coverage::absentToolsNotice($skill));
    }

    /**
     * An audit read the skill, its checklist and its report skeleton in
     * three calls (`dev-companion-cloud#98`).
     */
    #[Decision('D-SKL-142')]
    #[Test]
    public function anAuditReadsBothReferencesInOneCall(): void
    {
        $files = ['references/checklist.md', 'references/report.md'];
        $both = Registry::call('typo3_skill_lookup', ['id' => 'typo3-extension-health', 'files' => $files])->data;

        self::assertSame(implode(', ', $files), $both['file']);
        foreach ($files as $file) {
            self::assertStringContainsString('# ' . $file . "\n\n" . Skills::reference('typo3-extension-health', $file), $both['body']);
        }
        self::assertSame('', $both['base']);

        $missed = Registry::call('typo3_skill_lookup', ['id' => 'typo3-extension-health', 'files' => ['references/none.md']]);
        self::assertSame('', $missed->data['body']);
        self::assertStringContainsString('names no file references/none.md', $missed->text);
    }

    /**
     * A console command stands beside the file, guarded by whether the console
     * lists it rather than by a version (`dev-companion-cloud#81`).
     */
    #[Decision('D-DIS-043')]
    #[Test]
    public function aStepWithAnAbsentRegistryToolNamesTheConsoleCommandThatPrintsIt(): void
    {
        putenv(ExcludedTools::VARIABLE . '=typo3_backend_module_lookup,typo3_configuration_lookup,typo3_project_describe');

        $notice = Coverage::absentToolsNotice('typo3_backend_module_lookup, typo3_configuration_lookup and typo3_project_describe');
        self::assertStringContainsString('run the console command `debug:backend:modules` where the console lists it', $notice);
        self::assertStringContainsString('`configuration:show <path> --type=active` where the console lists it', $notice);
        self::assertStringContainsString('the console commands `site:list` and `site:show` for the sites', $notice);

        $skill = Registry::call('typo3_skill_lookup', ['id' => 'typo3-backend-module-development'])->text;
        self::assertStringContainsString(
            '`typo3_backend_module_lookup` (not in your tool list here: read Configuration/Backend/Modules.php',
            $skill,
        );
        self::assertStringContainsString('`debug:backend:modules` where the console lists it)', $skill);
    }

    #[Test]
    public function theInstructionsOutsideAnyRepositoryNameEveryPublishedSkill(): void
    {
        $instructions = Coverage::instructions('', true);

        self::assertStringContainsString('Call typo3_task_guide first, with the task, repository', $instructions);
        foreach (Skills::skills() as $skill) {
            self::assertStringContainsString(
                "\n- " . substr($skill['id'], strlen('typo3-')) . ': ',
                $instructions,
            );
        }
    }

    /** An interactive Claude Code lists the server's skills itself, and SKILL-16 still went through the tool. */
    #[Decision('D-DIS-040')]
    #[Test]
    public function theInstructionsOutsideAnyRepositoryLetAListedSkillLoadDirectly(): void
    {
        self::assertStringContainsString(
            'Then follow it from your skill list or typo3_skill_lookup.',
            Coverage::instructions('', true),
        );
    }

    /**
     * The interactive SKILL-16 of 2026-12-11 had all three owed skills in its
     * list and loaded none. The brief said "where this project has them
     * installed" and "Load both" over three names.
     */
    #[Decision('D-DIS-041')]
    #[Test]
    public function theBriefNamesTheSkillListAsTheFirstWayIn(): void
    {
        foreach ([TaskGuide::SKILLS_OWNING, TaskGuide::SKILLS_IN_ORDER] as $line) {
            self::assertStringContainsString('now, before the next step: from your skill list', $line);
            self::assertStringContainsString('the server name as a prefix', $line);
            self::assertStringNotContainsString('installed', $line);
        }
        self::assertStringNotContainsString('both', TaskGuide::SKILLS_IN_ORDER);
        self::assertStringContainsString(
            'for each skill after the first',
            (string) file_get_contents(Paths::root() . '/src/Tool/TaskGuide.php'),
        );
    }

    /** The tools a hosted server leaves out, which is the longest form the statement takes. */
    #[Test]
    public function theInstructionsOutsideAnyRepositoryFitWhatAClientKeeps(): void
    {
        putenv(ExcludedTools::VARIABLE . '=typo3_label_lookup,typo3_fluid_namespace_list,'
            . 'typo3_configuration_lookup,typo3_schema_lookup,typo3_record_lookup,typo3_service_lookup,'
            . 'typo3_flexform_lookup,typo3_backend_module_lookup,typo3_icon_lookup,typo3_project_describe,'
            . 'typo3_extension_describe');

        $instructions = Coverage::instructions('', true);

        self::assertLessThanOrEqual(Coverage::INSTRUCTIONS_BUDGET, mb_strlen($instructions));
        self::assertStringEndsWith('typo3_server_scope names them.', $instructions);
    }
}
