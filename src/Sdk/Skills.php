<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Sdk;

use Mcp\Server\Exception\ResourceNotFoundException;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;
use TYPO3\DevCompanion\Knowledge\Coverage;
use TYPO3\DevCompanion\Knowledge\Scope;
use TYPO3\DevCompanion\Paths;
use TYPO3\DevCompanion\Server\ExcludedTools;
use TYPO3\DevCompanion\Server\Installer;
use TYPO3\DevCompanion\Tool\ProjectDescribe;
use TYPO3\DevCompanion\Tool\SkillLookup;

/**
 * The published task skills, as the resource surface offers them.
 *
 * They are here rather than in `Knowledge\` because this is the only thing that
 * reads a skill body. `Server\Installer` copies the directory and never opens
 * it, and no tool answers from one. What a client picks up is the workflow
 * itself. For a client that never ran the install this resource is the one
 * route there is (`R-ANS-022`). The offer is `Installer::skills()` and never
 * the directory listing, so a skill the list leaves out does not come from here
 * either, `D-SKL-013`.
 */
final class Skills
{
    /**
     * What a client picks up, said in front of the skill's own description.
     *
     * A resource list is a list of pages everywhere else, and this one is not.
     * The file is an order of steps for the agent that does the work. That is
     * the confusion the sentence stands against, which is the one place a line
     * on what something is not belongs.
     */
    private const WHAT_IT_IS = 'A workflow an agent follows while doing the task, not a page to read. '
        . 'The references it sends you to are served beside it, one URI each.';

    /**
     * The order every task starts in, which is a file in a skill only once the
     * skill goes out.
     */
    public const BASE = 'references/base.md';

    /** @return array<int, array{id: string, title: string, summary: string, path: string}> */
    public static function skills(): array
    {
        return array_map(static fn(string $id): array => [
            'id' => $id,
            'title' => self::title($id),
            'summary' => self::summary($id),
            'path' => self::published($id),
        ], Installer::skills());
    }

    /**
     * The name the skill declares, which is what a client that loads it knows
     * it by.
     */
    public static function name(string $id): string
    {
        return self::frontMatter($id)['name'];
    }

    /**
     * What a client reads to understand the offer.
     *
     * The skill's own front matter says what the workflow is for, and its
     * author already keeps it true to the body it introduces. So it serves as
     * it is rather than gets a second description here. What joins it is what
     * the front matter cannot say: that this is a workflow rather than a page,
     * and whom its steps oblige.
     */
    public static function description(string $id): ?string
    {
        $covered = self::covered($id);
        if ($covered === null) {
            return null;
        }

        return self::WHAT_IT_IS . ' ' . self::summary($id) . ' ' . (self::isCoreOnly($id)
            ? "The TYPO3 core's own workflow, which does not transfer to extension or site work."
            : "Not the core's own workflow: it is followed in whichever repository the work is in.");
    }

    /**
     * Whether a skill is the core repository's own, read off the coverage for
     * the reason `Documents::isCoreOnly` is. `knowledge/server-scope.json`
     * already says what a topic's answers are worth outside the core, and a
     * second list here could disagree with it.
     */
    public static function isCoreOnly(string $id): bool
    {
        $covered = self::covered($id);

        return $covered === null || $covered['scope'] === Scope::Core;
    }

    public static function read(string $id): string
    {
        return (string) file_get_contents(self::published($id));
    }

    /**
     * The body as this server serves it, natively and through
     * `typo3_skill_lookup` alike (`D-DIS-042`).
     *
     * Where the two describe tools are not offered, the note that the order
     * continues at `typo3_task_guide` stands under the front matter, which a
     * host parses first. Every tool the server leaves out is marked with the
     * file that gives the same fact.
     */
    public static function served(string $id): string
    {
        $body = Coverage::inPlaceOfAbsentTools(self::read($id));
        $end = preg_match('/\A---\n.*?\n---\n/s', $body, $matter) === 1 ? strlen($matter[0]) : 0;
        $first = ExcludedTools::offers(ProjectDescribe::name()) ? '' : SkillLookup::WITHOUT_A_PROJECT . "\n\n";

        // Plain text: Claude Code escapes `>` as it does `<`, so a quote
        // arrived as `&gt;` (`D-DIS-042`).
        return substr($body, 0, $end) . "\n" . $first . self::order() . "\n" . substr($body, $end);
    }

    /**
     * The short order at the head of `base.md`, which every skill answer puts
     * in front of its body. The steps due after the first edit were lost at
     * the end of a long answer — `D-SKL-141`.
     */
    public static function order(): string
    {
        $base = (string) file_get_contents(Paths::root() . '/skills/base.md');

        return preg_match('/^In short:\n\n((?:\d+\. .*\n(?: {3}.*\n)*)+)/m', $base, $list) === 1
            ? Coverage::inPlaceOfAbsentTools("The order of every task, in short. references/base.md says each step.\n\n" . rtrim($list[1]))
            : '';
    }

    /** One reference as this server serves it, each left-out tool marked. */
    public static function servedReference(string $id, string $reference): string
    {
        return Coverage::inPlaceOfAbsentTools(self::reference($id, $reference));
    }

    /**
     * What a skill's body links to, at the paths it links to them by.
     *
     * `references/base.md` is in every one of them and is a file in no skill.
     * `Installer` writes it at publication from `skills/base.md` (`D-SKL-001`).
     * The same copy is what comes from here, so the resource is the file the
     * client would have had after an install.
     *
     * @return array<int, string>
     */
    public static function references(string $id): array
    {
        $references = [self::BASE];

        $directory = dirname(self::published($id)) . '/references';
        if (is_dir($directory)) {
            foreach (Finder::create()->files()->in($directory)->depth(0)->name('*.md')->sortByName() as $file) {
                $references[] = 'references/' . $file->getFilename();
            }
        }

        return $references;
    }

    /** One reference of a skill, named the way its body links to it. */
    public static function reference(string $id, string $reference): string
    {
        if (!in_array($id, Installer::skills(), true) || !in_array($reference, self::references($id), true)) {
            throw new ResourceNotFoundException(ResourceHandler::skillReferenceUri($id, $reference));
        }

        return (string) file_get_contents($reference === self::BASE
            ? Paths::root() . '/skills/base.md'
            : dirname(self::published($id)) . '/' . $reference);
    }

    /** The body of a skill this server publishes, and of nothing else. */
    private static function published(string $id): string
    {
        if (!in_array($id, Installer::skills(), true)) {
            throw new ResourceNotFoundException(ResourceHandler::skillUri($id));
        }

        return Paths::root() . '/skills/' . $id . '/SKILL.md';
    }

    /**
     * The covered topic that names this skill as its source, where one does.
     *
     * @return array{topic: string, depth: string, tools: array<int, string>, source: string, scope: Scope}|null
     */
    private static function covered(string $id): ?array
    {
        foreach (Coverage::read()['covers'] as $entry) {
            if (str_contains($entry['source'], ResourceHandler::skillUri($id))) {
                return $entry;
            }
        }

        return null;
    }

    private static function title(string $id): string
    {
        foreach (preg_split('/\R/', self::read($id)) ?: [] as $line) {
            if (str_starts_with($line, '# ')) {
                return trim(substr($line, 2));
            }
        }

        return $id;
    }

    /**
     * The task the skill declares itself for, as YAML readers receive it.
     *
     * This stands beside the title because the documentation index needs both.
     * A read from the front matter keeps that catalog on the declaration the
     * skill itself makes.
     */
    private static function summary(string $id): string
    {
        return self::frontMatter($id)['description'];
    }

    /**
     * The front matter as a YAML reader receives it, whole.
     *
     * Whole because the Skills extension hands every field on unchanged, and a
     * host compares them one by one against the body it then reads. A field
     * picked out here by a regex would be a second parser for the same block.
     * The block comes out first, so a line of the body that opens with the
     * same word does not read as the declaration.
     *
     * @return array<string, mixed>&array{name: string, description: string}
     */
    public static function frontMatter(string $id): array
    {
        if (preg_match('/\A---\R(.*?)\R---\R/s', self::read($id), $block) !== 1) {
            throw new \RuntimeException(sprintf('The %s skill has no front matter.', $id));
        }

        try {
            $matter = Yaml::parse($block[1]);
        } catch (ParseException $exception) {
            throw new \RuntimeException(sprintf(
                'The %s skill has invalid front matter: %s',
                $id,
                $exception->getMessage(),
            ));
        }

        foreach (['name', 'description'] as $field) {
            $value = is_array($matter) ? ($matter[$field] ?? null) : null;
            if (!is_string($value) || $value === '') {
                throw new \RuntimeException(sprintf('The %s skill declares no %s.', $id, $field));
            }
        }

        /** @var array<string, mixed>&array{name: string, description: string} $matter */
        return $matter;
    }

    /**
     * The skill as the Skills extension lists it: its front matter, and every
     * file it consists of with the digest and the size of the bytes a read
     * returns.
     *
     * The manifest is computed from what `read()` and `reference()` serve
     * rather than from the directory, because `references/base.md` is in no
     * directory here. A host verifies each file against this before it uses
     * it, so the digest has to be of the bytes that go over the wire.
     *
     * @return array{
     *     uri: string,
     *     frontmatter: array<string, mixed>,
     *     resources: array<int, array{uri: string, digest: string, size: int}>,
     * }
     */
    public static function manifest(string $id): array
    {
        $resources = [self::manifestEntry(ResourceHandler::skillUri($id), self::served($id))];
        foreach (self::references($id) as $reference) {
            $resources[] = self::manifestEntry(
                ResourceHandler::skillReferenceUri($id, $reference),
                self::servedReference($id, $reference),
            );
        }

        return [
            'uri' => ResourceHandler::skillUri($id),
            'frontmatter' => self::frontMatter($id),
            'resources' => $resources,
        ];
    }

    /** @return array{uri: string, digest: string, size: int} */
    private static function manifestEntry(string $uri, string $bytes): array
    {
        return [
            'uri' => $uri,
            'digest' => 'sha256:' . hash('sha256', $bytes),
            'size' => strlen($bytes),
        ];
    }
}
