<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Finder\Finder;
use TYPO3\DevCompanion\Knowledge\Coverage;
use TYPO3\DevCompanion\Knowledge\Documents;
use TYPO3\DevCompanion\Knowledge\Hints;
use TYPO3\DevCompanion\Knowledge\Scope;
use TYPO3\DevCompanion\Knowledge\TaskIntents;
use TYPO3\DevCompanion\Knowledge\TestSuiteHints;
use TYPO3\DevCompanion\Knowledge\Versions;
use TYPO3\DevCompanion\Paths;
use TYPO3\DevCompanion\Result\Prose;
use TYPO3\DevCompanion\Tests\Support\Decision;
use TYPO3\DevCompanion\Tests\Support\Requirement;
use TYPO3\DevCompanion\Tool\Registry;

final class KnowledgeTest extends TestCase
{
    /**
     * The suites whose script asks git for the files to inspect.
     *
     * Both take the last commit's files from `git diff-tree` and treat an empty
     * answer as nothing to do. `checkGitSubmodule` asks git too and fails
     * loudly instead, which a session can see. A report named
     * `checkExtensionScannerRst` as a suspect, and it reads the files itself.
     */
    private const GIT_DRIVEN_SUITES = ['cglGit', 'cglHeaderGit'];

    /**
     * The suites whose script ends in a keypress it reads from `/dev/tty`.
     *
     * `runPlaywright()` waits there on every branch that has them, and the read
     * is not a container flag `CI=true` can drop.
     */
    private const WAITING_SUITES = ['e2e-prepare', 'e2e-browser'];

    /**
     * A corpus of this test's own, because nothing can test `D-VER-005` on
     * the real one. No bundled document declares a bound. One written with a
     * `**Since:**` for a test would be a statement in the knowledge base whose
     * purpose is the test.
     */
    private ?string $corpus = null;

    protected function tearDown(): void
    {
        Paths::useDocuments(null);
        $directories = [];
        if ($this->corpus !== null) {
            foreach (Finder::create()->files()->in($this->corpus) as $file) {
                unlink($file->getPathname());
            }
            foreach (iterator_to_array(Finder::create()->directories()->in($this->corpus), false) as $directory) {
                // Deepest first, because a directory only goes once it is empty.
                $directories[] = $directory->getPathname();
            }
            rsort($directories);
            foreach ($directories as $directory) {
                rmdir($directory);
            }
            rmdir($this->corpus);
            $this->corpus = null;
        }

        parent::tearDown();
    }

    /**
     * A second document with a vocabulary of its own comes with every corpus.
     * The matcher weighs a term by how far it separates one section from the
     * next. So in a corpus where every section says the same words nothing
     * separates, every weight is zero and the coverage threshold drops the lot.
     * That is a property of the fixture rather than of the bound.
     *
     * @param array<string, string> $documents Filename without .md, to content.
     */
    private function useCorpus(array $documents): void
    {
        $this->corpus = sys_get_temp_dir() . '/typo3-mcp-documents-' . bin2hex(random_bytes(6));
        mkdir($this->corpus);
        $documents['core/contribution/contrast'] = <<<'MD'
            # Contrast

            ## Pushing a patch

            the review server, the change id the hook writes, and amending

            ## The subject line

            which keyword opens it and how long a body line may be
            MD;
        foreach ($documents as $id => $content) {
            $file = $this->corpus . '/' . $id . '.md';
            if (!is_dir(dirname($file))) {
                mkdir(dirname($file), 0777, true);
            }
            file_put_contents($file, $content);
        }
        Paths::useDocuments($this->corpus);
    }

    #[Decision('D-VER-005')]
    #[Test]
    public function aBoundSectionIsKeptOnTheMajorItAppliesTo(): void
    {
        $this->useCorpus(['extension/testing/bound' => <<<'MD'
            # Bound

            ## Build/UnitTests.xml

            **Since:** 14

            the fourteen variant of the phpunit configuration

            ## Build/UnitTests.xml

            **Until:** 13

            the thirteen variant of the phpunit configuration
            MD]);

        $bodies = static fn(?int $target): array => array_column(
            Documents::search('phpunit configuration variant', [], 6, $target),
            'body',
        );

        self::assertCount(1, $bodies(14));
        self::assertStringContainsString('fourteen', $bodies(14)[0]);
        self::assertCount(1, $bodies(13));
        self::assertStringContainsString('thirteen', $bodies(13)[0]);

        // A package serving both majors needs both, and the range beside each
        // is what says which is which. Two variants of one file handed over
        // with nothing between them is `D-VER-005`'s first **Wrong if**. So the
        // rendered answer is what the range has to reach.
        self::assertCount(2, $bodies(null));
        $both = Documents::search('phpunit configuration variant', [], 6, [13, 14]);
        self::assertCount(2, $both);

        $rendered = Prose::sections($both, false);
        self::assertStringContainsString('[TYPO3 v14 and newer]', $rendered);
        self::assertStringContainsString('[up to TYPO3 v13]', $rendered);
        self::assertSame(
            ['TYPO3 v14 and newer', 'up to TYPO3 v13'],
            array_column(Prose::records($both), 'versions'),
        );
    }

    /**
     * The Since and Until lines are what filters a section and never part of
     * what comes back. So a caller reads the rule and not its records —
     * `D-VER-005`.
     */
    #[Decision('D-VER-005')]
    #[Test]
    public function theBindingDoesNotReachTheCallerAsPartOfWhatItBinds(): void
    {
        $this->useCorpus(['extension/testing/bound' => <<<'MD'
            # Bound

            ## Build/UnitTests.xml

            **Since:** 14
            **Until:** 14

            ```xml
            <phpunit/>
            ```
            MD]);

        $match = Documents::search('build unittests xml', [], 6, 14)[0];

        self::assertStringStartsWith('```xml', $match['body']);
        self::assertStringNotContainsString('**Since:**', $match['body']);
        self::assertStringNotContainsString('**Until:**', $match['body']);
        self::assertSame(14, $match['since']);
        self::assertSame(14, $match['until']);
    }

    #[Decision('D-VER-005')]
    #[Test]
    public function aDeclarationBelowTheFirstLineOfContentBindsNothing(): void
    {
        // The declaration has one place, so a reader never has to search a
        // section for the range it is true on. A sentence that happens to start
        // that way stays prose — `D-VER-005`.
        $this->useCorpus(['extension/testing/loose' => <<<'MD'
            # Loose

            ## A section

            a first line of content

            **Since:** 14
            MD]);

        $match = Documents::search('first line of content', [], 6, 13)[0];

        self::assertNull($match['since']);
        self::assertStringContainsString('**Since:** 14', $match['body']);
    }

    #[Decision('D-KNW-057')]
    #[Test]
    public function theFrontMatterDescribesTheDocumentAndReachesNoAnswer(): void
    {
        $this->useCorpus(['extension/testing/declared' => <<<'MD'
            ---
            description: >-
              What the page is, in one sentence.
            whenToUse: >-
              When the harness has to be established.
            hints:
              - project-extension-tests
            ---

            # Declared

            ## Build/UnitTests.xml

            ```xml
            <phpunit/>
            ```
            MD]);

        $document = array_values(array_filter(
            Documents::documents(),
            static fn(array $candidate): bool => $candidate['id'] === 'extension/testing/declared',
        ))[0];
        self::assertSame('What the page is, in one sentence.', $document['description']);
        self::assertSame(['project-extension-tests'], $document['hints']);

        // It says what the page is rather than answers a query, so a query
        // about it must not reach it. The section above the first heading is
        // one this corpus returns, and the front matter lands in it —
        // `D-KNW-057`.
        foreach (Documents::search('description whenToUse hints') as $match) {
            self::assertStringNotContainsString('whenToUse', $match['body']);
        }
        self::assertStringNotContainsString(
            'description:',
            Documents::search('build unittests xml')[0]['body'],
        );
    }

    /**
     * A document id is `<scope>/<topic>/<name>`, and the scope is the directory.
     *
     * A move between the scope directories is how a document changes scope, so
     * nothing else states it and the two cannot drift apart. A fourth segment
     * or a directory that is not a scope means a caller who learned to read one
     * `typo3://guides/` URI cannot predict the next. `D-KNW-058`.
     */
    #[Decision('D-KNW-058')]
    #[Test]
    public function everyDocumentIsScopeThenTopicThenName(): void
    {
        $scopes = implode('|', array_map(static fn(Scope $scope): string => $scope->value, Scope::cases()));

        foreach (Documents::documents() as $document) {
            self::assertMatchesRegularExpression(
                '#^(' . $scopes . ')/[a-z0-9-]+/[a-z0-9-]+$#',
                $document['id'],
                $document['id'] . ' is not a scope, a topic and a name',
            );
            self::assertSame(
                explode('/', $document['id'])[0],
                Documents::scopeOf($document['id'])->value,
                $document['id'] . ' is scoped by something other than the directory it sits in',
            );
        }
    }

    /**
     * The card a client lists is the front matter plus who the document is for.
     * So a document declares itself once and nothing states it a second time —
     * `D-KNW-057`.
     */
    #[Decision('D-KNW-057')]
    #[Test]
    public function theResourceCardIsWhatTheDocumentDeclaresPlusWhoItIsFor(): void
    {
        $card = (string) Documents::description('extension/testing/phpunit');

        self::assertStringContainsString('PHPUnit configuration files a package writes', $card);
        self::assertStringContainsString('no test harness yet', $card);
        self::assertStringContainsString('Answers for a package', $card);
    }

    #[Decision('D-KNW-057')]
    #[Test]
    public function everyHintADocumentSaysItExpandsExists(): void
    {
        // A document naming an id nothing answers to is a crossing that goes
        // nowhere, and nothing but this would report it — `D-KNW-057`.
        $ids = array_column(Hints::load(), 'id');

        foreach (Documents::documents() as $document) {
            foreach ($document['hints'] as $hint) {
                self::assertContains($hint, $ids, $document['id'] . ' says it expands ' . $hint);
            }
        }
    }

    /**
     * A hint that a document is the long form of names it in the answer. So the
     * caller reaches the whole of it by the call rather than by the scheme —
     * `D-KNW-057`.
     */
    #[Decision('D-KNW-057')]
    #[Test]
    public function aHintAnswerNamesTheDocumentThatExpandsIt(): void
    {
        $result = Registry::call('typo3_hint_lookup', ['id' => 'project-extension-tests']);

        self::assertSame(
            [['uri' => 'typo3://guides/extension/testing/phpunit', 'hint' => 'project-extension-tests']],
            $result->data['documents'],
        );
        self::assertStringContainsString('typo3://guides/extension/testing/phpunit', $result->text);
    }

    /**
     * The split `D-KNW-095` made: the document orders the run and the hint
     * keeps the facts it runs on.
     *
     * `installation-boot` was the procedure, since its first statement
     * enumerated the four steps. A session that read the guides list found no
     * installation entry among the eleven and assembled one out of a skill and
     * two hint ids. Two orderings that release together are the pair that
     * disagrees, so the hint may not grow the order back.
     */
    #[Decision('D-KNW-095')]
    #[Test]
    public function theBootRunIsOrderedInTheDocument(): void
    {
        self::assertStringContainsString(
            '## The Order the Steps Go In',
            Documents::read('project/installation/booting-a-clone'),
        );

        $hint = Registry::call('typo3_hint_lookup', ['id' => 'installation-boot']);
        self::assertStringNotContainsString('four steps', $hint->text);

        // The document alone declares the cross — `D-KNW-057`. So this is what
        // a caller who reached the hint hears the run is in.
        self::assertContains(
            ['uri' => 'typo3://guides/project/installation/booting-a-clone', 'hint' => 'installation-boot'],
            $hint->data['documents'],
        );
    }

    /**
     * The half `D-VER-007` took on: the question reaches the procedure, and the
     * procedure hands the reading over rather than the answer.
     *
     * A session wrote against a Schema API on an installation of one major, for
     * a package that declares two. It settled the other one with five core
     * files it fetched itself. Nothing here said how to do that, so the words
     * that describe the situation have to arrive at the page that does.
     */
    #[Decision('D-VER-007')]
    #[Test]
    public function aQuestionAboutADeclaredMajorReachesTheReadingThatSettlesIt(): void
    {
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'does this API exist on a declared major that is not installed',
        ]);

        self::assertContains(
            'extension/compatibility/a-declared-major-that-is-not-installed',
            array_column($result->data['matches'], 'documentId'),
        );
    }

    /**
     * What the same page may not become — `D-VER-007`, and the strength the
     * same session reported half an hour later. A scope that says plainly "this
     * is not mine" is worth more than a half-answer, because the half-answer is
     * the one a reader believes.
     *
     * So the page names the invocation and contains no core symbol of its own. A
     * signature written here is right on its day, and nothing in the answer
     * would tell a caller which day that was.
     */
    #[Decision('D-VER-007')]
    #[Test]
    public function theCrossMajorPageGivesTheReadingAndNoSignature(): void
    {
        $page = Documents::read('extension/compatibility/a-declared-major-that-is-not-installed');

        self::assertStringContainsString('git show <branch>:', $page);
        self::assertStringNotContainsString('TYPO3\\CMS\\', $page);
        self::assertDoesNotMatchRegularExpression('/function \w+\(.*\): /', $page);
    }

    /**
     * What the patch may not contain, where the review judges it.
     *
     * `D-KNW-141`. The section said to avoid unrelated refactoring in a bug fix
     * and stopped there. So the array collapsed on the way past and the file
     * rewritten instead of edited were noise nothing names. Nothing catches
     * either: the core's fixer normalises the trailing comma per form and takes
     * no position on which form an array has.
     */
    #[Decision('D-KNW-141')]
    #[Test]
    public function theRulesSayWhatShapeAPatchIsLeftIn(): void
    {
        // Unwrapped, because the sentences asserted on cross a line break.
        $rules = (string) preg_replace('/\s+/', ' ', Documents::read('core/contribution/rules'));

        self::assertStringContainsString('The diff is what a reviewer reads', $rules);
        self::assertStringContainsString('Edit the file that is there rather than rewrite it', $rules);
        self::assertStringContainsString('unless that is the change', $rules);
        self::assertStringContainsString('Write a new array expanded, one key per line', $rules);
        self::assertStringContainsString('Merge an assertion into the test that already', $rules);
    }

    #[Test]
    public function everyBundledDocumentIsListedWithATitle(): void
    {
        $documents = Documents::documents();
        $ids = array_column($documents, 'id');

        self::assertContains('core/contribution/rules', $ids);
        self::assertContains('core/testing/scripts', $ids);
        self::assertContains('core/contribution/gerrit-workflow', $ids);

        foreach ($documents as $document) {
            self::assertNotSame('', $document['title'], $document['id'] . ' has no title');
            self::assertFileExists($document['path']);
        }
    }

    /**
     * A brief names the page that writes up the recognized work (`D-GUI-012`),
     * and an id that answers nothing is worse than no pointer. The caller spends
     * a `typo3_rule_lookup` call to hear that the document does not exist. One
     * direction only. A document no intent names still stands at orientation
     * and serves as its resource. The skills the same file routes to have no
     * equivalent of that — `D-GUI-018`.
     */
    #[Requirement('R-GUI-013')]
    #[Decision('D-GUI-012')]
    #[Decision('D-GUI-018')]
    #[Test]
    public function everyGuideAnIntentNamesIsADocument(): void
    {
        $ids = array_column(Documents::documents(), 'id');

        $named = [];
        foreach (TaskIntents::load() as $intent) {
            foreach (['guide', 'guideCore'] as $key) {
                if ($intent[$key] !== '') {
                    $named[] = [$intent['id'], $intent[$key]];
                }
            }
        }
        self::assertNotSame([], $named, 'no intent names the guide its work is written up in');

        foreach ($named as [$intent, $guide]) {
            self::assertContains($guide, $ids, $intent . ' names ' . $guide . ', which is no document here');
        }
    }

    /**
     * The side that names a guide is the side it answers for.
     *
     * `guide` applies where nothing in the call is core work and `guideCore`
     * where everything is. So a core-only page under `guide` is the core's own
     * process handed to somebody's package. That is what the brief measured in
     * `D-GUI-012` did with `core/contribution/rules`.
     */
    #[Requirement('R-GUI-013')]
    #[Test]
    public function aGuideNamedOutsideTheCoreIsNotTheCoresOwn(): void
    {
        foreach (TaskIntents::load() as $intent) {
            if ($intent['guide'] === '') {
                continue;
            }

            self::assertFalse(
                Documents::isCoreOnly($intent['guide']),
                $intent['id'] . ' names ' . $intent['guide'] . ' for work outside the core',
            );
        }
    }

    #[Test]
    public function readReturnsTheDocumentAndRejectsUnknownIds(): void
    {
        self::assertStringContainsString('# TYPO3 Core Contribution Rules', Documents::read('core/contribution/rules'));

        $this->expectException(\RuntimeException::class);
        Documents::read('does-not-exist');
    }

    #[Test]
    public function aMatchedSectionHasItsSourceAndCoverage(): void
    {
        $results = Documents::search('deprecation');

        self::assertNotSame([], $results);
        foreach ($results as $result) {
            self::assertGreaterThanOrEqual(0.5, $result['coverage'], 'sections below the coverage threshold are noise');
            self::assertNotSame('', $result['body']);
        }
    }

    #[Requirement('R-KNW-023')]
    #[Decision('D-VER-005')]
    #[Test]
    public function noProseDocumentDatesAStatementInItsSentence(): void
    {
        // The same rule VersionsTest checks the hints to. A section can declare
        // since/until since `D-VER-005`, and that is the whole of how it says
        // what it is true for. A version inside the sentence is still invisible
        // to the filter, so it reaches a caller on any branch. That is how
        // "Since TYPO3 v14.1 a label marked that way raises an
        // E_USER_DEPRECATED" answered a 13.4 question, a sentence the bound
        // would have contained. A version inside an example command is a
        // different thing and stays: "git push origin HEAD:refs/for/13.4" is
        // the command — `D-VER-002`.
        foreach (Documents::documents() as $document) {
            self::assertDoesNotMatchRegularExpression(
                '/\bTYPO3 v\d|\bsince v?\d|\bfrom v\d/i',
                (string) file_get_contents($document['path']),
                $document['id'] . ' dates a statement in its prose, where nothing can bind it',
            );
        }
    }

    #[Requirement('R-KNW-024')]
    #[Decision('D-VER-005')]
    #[Test]
    public function noProseDocumentNamesACheckOnlySomeBranchesHave(): void
    {
        // The other half of the rule above, for the statement that dates itself
        // without a digit in it. `-s checkIntegrityXliff` reads as timeless and
        // arrives in 14. A 12.4 contributor who asked typo3_script_lookup about
        // language files got it, plus `-s normalizeXliff` and `-s build`, none
        // of which that branch has. A section bound could filter that now and
        // still must not. The range of a suite already lives on the suite in
        // test-suite-hints.json. A declaration here as well is one fact in two
        // places that can disagree. So a prose document may only name a suite
        // every covered major has. Anything narrower stays where
        // typo3_test_run_guide filters it by targetVersion — `D-VER-002`,
        // `D-VER-005`.
        $everywhere = array_intersect(...array_map(TestSuiteHints::availableOn(...), Versions::majors()));

        foreach (Documents::documents() as $document) {
            preg_match_all('/-s\s+([A-Za-z0-9_-]+)/', (string) file_get_contents($document['path']), $matches);
            foreach (array_unique($matches[1]) as $suite) {
                self::assertContains(
                    $suite,
                    $everywhere,
                    $document['id'] . ' gives -s ' . $suite . '; prose may only name a suite that '
                        . 'test-suite-hints.json declares on every covered major',
                );
            }
        }
    }

    #[Requirement('R-ANS-007')]
    #[Test]
    public function theDiscriminatingTermsOfAQueryDecideTheAnswer(): void
    {
        // "site set settings definitions" got the backend's Sass class names at
        // a confident three quarters of the query terms. "content", "structure"
        // and "element" are everywhere, and every term counted the same. The
        // subject now lives in the hint corpus rather than in prose, and the
        // weights are the same weights. So the case asks the corpus that has
        // the answer.
        $result = Hints::find([], 'site set settings definitions', 6);

        self::assertSame('site-sets', $result['matchedHints'][0]['id']);
        foreach ($result['matchedHints'] as $hint) {
            self::assertNotSame(
                Hints::CATEGORY_CSS,
                $hint['category'],
                $hint['id'] . ' answers a TypoScript question with backend CSS',
            );
        }
    }

    #[Requirement('R-ANS-007')]
    #[Test]
    public function aTermMatchesAWholeWord(): void
    {
        // "set" used to match "offset" and "reset", "site" to match
        // "composite". Stems still match every form of their word.
        $carriers = static fn(string $query): array => array_column(Documents::search($query), 'heading');

        self::assertContains('Release Branches and Backports', $carriers('release branches'));
        self::assertSame([], Documents::search('ffset'));
    }

    #[Requirement('R-KNW-004')]
    #[Test]
    public function anAnswerAboutAuthoringPointsAtTheReadingSideOfTheSameThing(): void
    {
        // "deprecation" got how to write one. That is correct for a core
        // contributor and inverted for the reader who wants to know what a
        // version deprecated. Nothing said which of the two it was.
        $bodies = implode("\n", array_column(Documents::search('deprecation'), 'body'));

        self::assertStringContainsString('Extension Scanner', $bodies);
    }

    #[Requirement('R-KNW-051')]
    #[Decision('D-KNW-039')]
    #[Decision('D-KNW-111')]
    #[Test]
    public function aChangelogQuestionIsToldWhichTypeTheChangeNeeds(): void
    {
        // R-KNW-051. The list of four says nothing about which one the session
        // writes, and the type is the one part checkRst does not report. A
        // session that guessed it passes every suite. The corpus answered with
        // five bullets that named a Task- prefix no branch's validator accepts.
        // The session behind feedback/2026-08-02-145315 picked the type from a
        // read of entries nearby — `D-KNW-039`.
        $bodies = implode("\n", array_column(Documents::search('changelog file'), 'body'));

        // Four aspects of one search result rather than four cases: a
        // provider would run the same search four times and say nothing more.
        foreach (['Breaking', 'Deprecation', 'Feature', 'Important'] as $type) {
            self::assertStringContainsString($type, $bodies, 'no changelog type ' . $type);
        }
        self::assertStringContainsString('last resort', $bodies, 'nothing separates Important from the other three');

        $intent = array_values(array_filter(
            TaskIntents::load(),
            static fn(array $entry): bool => $entry['id'] === 'changelog',
        ))[0] ?? [];
        self::assertStringNotContainsString(
            'Task-',
            implode("\n", $intent['checklist'] ?? []),
            'the changelog intent gives a prefix checkRst rejects',
        );
    }

    #[Decision('D-KNW-111')]
    #[Test]
    public function theChangelogProcedureIsFoundUnderItsOwnName(): void
    {
        // D-KNW-111. Two sessions read the guides list, saw no name for the
        // changelog and assembled the conventions from the core checkout. The
        // rules sat in the page named for commit messages. The split is worth it only
        // if the changelog query still lands, so this test checks both ends. The page
        // has its own id, and a backport question reaches it.
        self::assertContains(
            'core/contribution/changelog',
            array_column(Documents::documents(), 'id'),
        );

        $matches = Documents::search('which directory does a backported changelog file go into');
        self::assertContains('core/contribution/changelog', array_column($matches, 'id'));
        self::assertStringContainsString('<lts>.x', implode("\n", array_column($matches, 'body')));

        // A message-shaped query lands on the commit-message page, which names
        // the page with the entry the message announces.
        self::assertStringContainsString(
            'documentId="core/contribution/changelog"',
            Documents::read('core/contribution/commit-messages'),
        );
    }

    #[Decision('D-KNW-132')]
    #[Test]
    public function theChangelogDirectoryArrivesWhereTheFileIsWritten(): void
    {
        // D-KNW-132. The rule was reachable from a question about the directory
        // and from nothing a session that writes the file asks. So it arrived
        // after the file had gone into the release under development. This
        // covers both queries and both surfaces, because the words of its own
        // body are what reach the section.
        foreach (['write a changelog entry for a bugfix', 'add a changelog file'] as $query) {
            self::assertContains(
                'Where a Changelog File Goes',
                array_column(Documents::search($query), 'heading'),
                $query . ' reaches the sections around the directory and not the directory',
            );
        }

        $brief = Registry::call('typo3_task_guide', [
            'task' => 'Fix a wrong label in the backend and backport it',
            'paths' => ['typo3/sysext/backend/Classes/Controller/EditDocumentController.php'],
            'changeType' => 'bugfix',
        ]);
        self::assertStringContainsString('<lts>.x', $brief->text);

        self::assertStringContainsString(
            '`{lts}.x` directory',
            (string) file_get_contents(Paths::root() . '/skills/typo3-core-patch-development/SKILL.md'),
        );
    }

    /**
     * The page a task that writes files needs, and the one a task that writes
     * none does not.
     *
     * A session writes its comments in the register it spent the task in. Three
     * reports traced a patch's twice-rejected comments back to this server's
     * own surfaces — `D-DOC-068`. No intent covers the page, so it hangs off the
     * property every writing intent shares.
     */
    #[Decision('D-DOC-068')]
    #[Test]
    public function aTaskThatWritesFilesNeedsThePageAboutItsProse(): void
    {
        $writing = Registry::call('typo3_task_guide', [
            'task' => 'Fix FormEngine client-side validation for TCA type=email fields',
            'paths' => ['typo3/sysext/backend/Classes/Form/AbstractNode.php'],
            'changeType' => 'bugfix',
        ]);
        self::assertContains(
            'any/writing/the-prose-a-patch-carries',
            array_column($writing->data['guides'], 'id'),
        );

        $reading = Registry::call('typo3_task_guide', [
            'task' => 'Review the open changes touching the imaging subsystem',
            'changeType' => 'audit',
        ]);
        self::assertNotContains(
            'any/writing/the-prose-a-patch-carries',
            array_column($reading->data['guides'], 'id'),
            'a task that writes nothing hands a reviewer no prose',
        );
    }

    #[Decision('D-KNW-113')]
    #[Test]
    public function aReportBeingWrittenIsToldWhichMarkupTheDescriptionRenders(): void
    {
        // D-KNW-113. A session wrote a Forge issue out of its memory of the
        // form and wrapped every code block in raw <pre>. Nothing here said
        // which markup the field renders. That is a hedge for one line it could
        // have heard. The markup is what that session could not derive at all,
        // so it is the end the query ends at.
        $matches = Documents::search('does a forge issue description render textile or markdown');

        self::assertContains('core/contribution/reporting-an-issue', array_column($matches, 'id'));
        $bodies = implode("\n", array_column($matches, 'body'));
        self::assertStringContainsString('Textile', $bodies);
        self::assertStringContainsString('<pre><code class="php">', $bodies);

        // The three fields it guessed, in the page that answers them.
        $page = Documents::read('core/contribution/reporting-an-issue');
        foreach (['TYPO3 Version', 'Category', 'Target version'] as $field) {
            self::assertStringContainsString($field, $page, 'the page names no ' . $field);
        }
        // The areas are the tracker's and the call that reads them names them,
        // because a copy of an administered list goes stale in silence.
        self::assertStringContainsString('category="*"', $page);
        self::assertStringNotContainsString('Linkvalidator', $page);
    }

    #[Decision('D-GUI-030')]
    #[Test]
    #[DataProvider('aRequestForANewIssueInLooseWords')]
    public function aRequestForANewIssueReachesTheIssueReportGuide(string $task): void
    {
        $intents = array_column(TaskIntents::detect($task), 'confidence', 'id');
        $top = Documents::search($task)[0]['id'] ?? '';

        self::assertArrayHasKey('reporting', $intents);
        if (!str_contains($task, 'forge')) {
            self::assertNotSame('strong', $intents['triage'] ?? null, 'a new issue reads as a triage of an old one');
        }
        self::assertSame('core/contribution/reporting-an-issue', $top);
    }

    /** @return array<string, array{string}> */
    public static function aRequestForANewIssueInLooseWords(): array
    {
        $tasks = [
            'write me an issue',
            'draft an issue',
            'prepare an issue',
            'prepare an issue for the core',
            'prepare a bug report',
            'write a bug report',
            'write up this bug',
            'file this on forge.typo3.org',
            'make a ticket for this bug',
        ];

        return array_combine($tasks, array_map(static fn(string $task): array => [$task], $tasks));
    }

    #[Requirement('R-ANS-017')]
    #[Decision('D-ANS-035')]
    #[Test]
    public function theBreakingRouteStatesWhatTheScannerMatcherRequires(): void
    {
        // R-ANS-017. The matcher stood under Deprecations alone. So a reviewer
        // who asked about a removal got the [!!!] marker and the changelog file
        // and nothing else — D-ANS-029. The query comes off the intent rather
        // than stands here, because that is the one a removal arrives on —
        // `D-ANS-035`.
        $breaking = array_values(array_filter(
            TaskIntents::load(),
            static fn(array $intent): bool => $intent['id'] === 'breaking',
        ));

        $bodies = implode("\n", array_column(Documents::search($breaking[0]['rulesQuery']), 'body'));

        self::assertStringContainsString('Configuration/ExtensionScanner/Php/', $bodies);
        self::assertStringContainsString('FullyScanned', $bodies);
    }

    /**
     * One brief per kind of work, each reaching its own kind and no other.
     *
     * A needle grows to reach a task that named its work, and nothing said
     * before this what that cost the intents beside it. A word broad enough to
     * reach one brief reaches several. The second intent arrives as fact with a
     * checklist and a skill behind it (`D-SKL-051`). The briefs stand here
     * rather than come from `scenarios/`. A scenario prompt is a whole task and
     * half of them name two kinds of work on purpose — `D-GUI-018`,
     * `D-SKL-066`, `D-GUI-014`.
     */
    #[Decision('D-GUI-014')]
    #[Decision('D-GUI-018')]
    #[Decision('D-SKL-051')]
    #[Decision('D-SKL-066')]
    #[Test]
    #[DataProvider('aBriefForEachKindOfWork')]
    public function aBriefNamingOneKindOfWorkConfirmsThatKindAndNoOther(string $id, string $task): void
    {
        self::assertSame(
            [$id],
            array_column(TaskIntents::confirmed(TaskIntents::detect($task)), 'id'),
            'the brief for ' . $id . ' is recognized as something else as well',
        );
    }

    /**
     * A procedure a kind of work needs, named without a second intent firing.
     *
     * A session had `any/testing/browser-check` in the guides list its first
     * call returned. It never matched it against a task it did not have yet,
     * and wrote its own throwaway spec fifteen times. Its own words never say
     * "browser", and a wider intent that reaches them is what `D-SKL-051`
     * refuses. The second intent arrives with a checklist and a skill behind it
     * — `D-ANS-140`.
     */
    #[Decision('D-ANS-140')]
    #[Decision('D-SKL-051')]
    #[Test]
    public function aChangeThatEndsInABackendUiIsNamedTheBrowserCheck(): void
    {
        $task = 'Add a backend module for editing the newsletter records';
        $confirmed = TaskIntents::confirmed(TaskIntents::detect($task . ' feature'));

        // The brief still recognizes one kind of work.
        self::assertSame(['backend-module'], array_column($confirmed, 'id'));
        self::assertContains(
            'any/testing/browser-check',
            TaskIntents::guides($confirmed, false, false),
            'the procedure a backend module needs',
        );

        // And a change that ends in nothing to look at needs it nowhere. It
        // still needs the page every writing task does — `D-DOC-068` — so the
        // assertion is about this procedure rather than about the list.
        self::assertNotContains(
            'any/testing/browser-check',
            TaskIntents::guides(
                TaskIntents::confirmed(TaskIntents::detect('Fix a typo in a comment cleanup')),
                false,
                false,
            ),
        );
    }

    /**
     * And the set is every intent. So an intent added without a brief fails
     * here rather than at the first widened needle that swallows it with no
     * measure — `D-SKL-051`.
     */
    #[Decision('D-SKL-051')]
    #[Test]
    public function everyKindOfWorkHasSuchABrief(): void
    {
        self::assertSame(
            array_column(TaskIntents::load(), 'id'),
            array_keys(self::aBriefForEachKindOfWork()),
        );
    }

    /**
     * A site saying which major it is on is not a package declaring a range.
     *
     * The two have the same ordinary words, and the brief above cannot catch
     * the cross because the text that breaks it matches `installation-upgrade`
     * on nothing. Measured at the time of `compatibility`, a strong "runs on
     * typo3" made the compatibility brief the whole answer to a site upgrade.
     * Not a second one beside it. The subject inside the needle is what
     * separates them (`D-GUI-012`) — `D-GUI-018`.
     */
    #[Decision('D-GUI-018')]
    #[Test]
    public function anInstallationSayingWhichMajorItIsOnIsNotCompatibilityWork(): void
    {
        self::assertNotContains(
            'compatibility',
            array_column(TaskIntents::confirmed(TaskIntents::detect(
                'this site runs on TYPO3 12 and we need to be on 13 before support ends',
            )), 'id'),
        );
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function aBriefForEachKindOfWork(): array
    {
        $briefs = [
            'deprecation' => 'Deprecate the public method Foo::bar() and migrate its callers',
            'breaking' => 'Remove a public api method nothing outside the core calls',
            'compatibility' => 'Make the package compatible with a TYPO3 major it does not declare yet',
            'changelog' => 'Write the changelog entry for the feature that landed',
            'documentation' => 'Document the public workflow this extension ships, for the people who install it',
            'labels' => 'Add the XLF trans-unit for the new label',
            'backend-module' => 'Add a backend module for editing the newsletter records',
            'backend-ui' => 'Style the new card component in the backend markup',
            'icons' => 'Register an icon for the new record type',
            'tests' => 'Add test coverage for the new validator',
            'browser-tests' => 'Add a Playwright end-to-end spec for the login form',
            'browser-check' => 'Look at the change in the browser on the installation that shows it',
            'coding-standards' => 'Set up php-cs-fixer with the TYPO3 coding standards',
            'reporting' => 'Write the issue title and the issue description for a core bug nobody has filed yet',
            'performance' => 'Check whether the patch makes the setup command faster, as its message claims',
            'submission' => 'Push the patch to Gerrit for review',
            'patch-checkout' => 'Check out the patch from review and see whether it still applies',
            'triage' => 'Triage an old open core bug report and say whether it still happens',
            'patch' => 'Write the patch this task needs',
            'audit' => 'Review this extension for TYPO3 conformance',
            'question' => 'Give me an overview of what the last two majors brought, for information only',
            'diagnosis' => 'Find out what is causing the error one page answers with, and change nothing',
            'cleanup' => 'Clean up the repository and work off the findings',
            'patch-review' => 'Say what stops this pull request being merged',
            'distribution-content' => 'Ship the page tree of this site as initial content in the package',
            'content-relaunch' => 'Relaunch the association website on TYPO3 and carry the content over',
            'installation-setup' => 'Set up a new TYPO3 installation for development',
            'installation-upgrade' => 'Upgrade the installation to the new major',
            'installation-operations' => 'Boot the local environment from a fresh clone',
            'content-element' => 'Add a content element for an editor-owned carousel',
            'tca-field' => 'Add a TCA column to a table an extension already ships',
            'sitepackage' => 'Create a new sitepackage with the page templates and backend layouts of this site',
            'site-setting' => 'Add a setting to the site set a sitepackage ships',
            'site-language' => 'Add Kiswahili as a second language of the site',
            'event-listener' => 'Register an event listener for the PSR-14 event a package dispatches',
            'asset-build' => 'Update the npm dependencies of this extension and rebuild its assets',
        ];

        $cases = [];
        foreach ($briefs as $id => $task) {
            $cases[$id] = [$id, $task];
        }

        return $cases;
    }

    #[Decision('D-ANS-035')]
    #[Test]
    public function theMatcherListSaysWhatItsMissingRowsDoNotMean(): void
    {
        // R-ANS-017. The five rows name a visibility twice, on the property
        // half, and a reviewer read the list as closed over visibilities. No
        // row for a protected method, therefore no matcher can exist for one,
        // therefore the entry gets NotScanned. It reported that to a core
        // reviewer as a finding and filed the list's silence as the thing that
        // corrected it (`feedback/2026-08-03-144316`, D-ANS-035). The method
        // matchers are a weak match on the call site and never see a
        // visibility. So what the list omits is what needs no row.
        $bodies = implode("\n", array_column(Documents::search('breaking change'), 'body'));

        self::assertStringContainsString('Visibility decides the matcher file for a property, never for a method', $bodies);
        self::assertStringContainsString('getRendererInstances', $bodies);
    }

    #[Decision('D-KNW-123')]
    #[Test]
    public function aPromotedMemberIsAnsweredAsTheMoveTheCoreFilesNothingFor(): void
    {
        // The section said what a wider parameter needs and nothing about a
        // wider visibility. So a reviewer with a protected-to-public promotion
        // read a submittable patch as unsubmittable. The sweep that settled it
        // is in the entry: promotions have no changelog file and reach
        // maintained release lines, which a breaking change cannot.
        $bodies = implode("\n", array_column(Documents::search('breaking change'), 'body'));

        self::assertStringContainsString('promoted from protected to public', $bodies);
        self::assertStringContainsString('which a breaking change cannot', $bodies);
        // The direction the changelog does contain, so the reader is not left to
        // read the silence as an omission.
        self::assertStringContainsString('Deprecation-86047', $bodies);
    }

    /**
     * R-KNW-057. The query is the skill's own step on arrival.
     * `typo3-core-patch- development` makes the visible-or-unlisted question
     * mandatory and tells the caller the Gerrit lookup "has both forms". The
     * corpus had the one that publishes alone. Six sections on this query
     * and `%private` in none of them (`D-SKL-005`, 2026-08-03).
     */
    #[Requirement('R-KNW-057')]
    #[Test]
    public function theUnlistedPushIsAnsweredBesideTheOneThatPublishes(): void
    {
        $bodies = implode("\n", array_column(Documents::search('gerrit push private change'), 'body'));

        self::assertStringContainsString('%private', $bodies);
        self::assertStringContainsString('%wip', $bodies);
        // The two are a choice rather than a lookup, so the answer says what
        // each one does to the change and not only its form.
        self::assertStringContainsString('View Private Changes', $bodies, 'nothing says who can see a private change');
        // The flag that does not come off by omitting it is the one a caller
        // cannot guess the way back out of.
        self::assertStringContainsString('%remove-private', $bodies, 'the flag that sticks is offered with no way back');
    }

    /**
     * R-KNW-057. The three reads around the same push. Where this checkout
     * sends it, whether the refspec applies from a worktree, and what the state
     * of the issue behind it means. One test rather than three, because they
     * are three aspects of the step the skill calls irreversible.
     */
    #[Requirement('R-KNW-057')]
    #[Test]
    public function theWriteDirectionIsAnsweredAroundThePushItself(): void
    {
        $bodies = static fn(string $query): string => implode(
            "\n",
            array_column(Documents::search($query), 'body'),
        );

        // Read rather than set. The corpus had `git remote set-url --push`,
        // which is what a human runs once per clone. It had no way to ask a
        // checkout where it already points.
        $where = $bodies('where does this checkout push');
        self::assertStringContainsString('remote.origin.pushurl', $where);
        self::assertStringContainsString('.gitreview', $where);

        $worktree = $bodies('push from a git worktree');
        self::assertStringContainsString('refs/for/main', $worktree);
        self::assertStringContainsString('commit-msg', $worktree, 'nothing says the hook reaches a worktree');

        // The hook checks that a Resolves: line is there, not what state the
        // issue named in it is in, so nothing refuses the push.
        self::assertStringContainsString('Resolves:', $bodies('forge issue closed change'));
    }

    /**
     * The same asymmetry from the read side, which no requirement names and
     * which nothing here checked. A core clone fetches the mirror and pushes the
     * review server. So `git fetch origin refs/changes/…` reports a ref that
     * does not exist in the one checkout whose push would reach it. `D-SKL-021`
     * measured the two fetches, and `feedback/2026-08-13-214838` is the session
     * that would have run the failing one and read it as an absent change.
     */
    #[Decision('D-SKL-128')]
    #[TestWith(['amend the bottom change of a relation chain'])]
    #[TestWith(['make one change current inside a local stack of changes'])]
    #[Test]
    public function aChangeInsideAChainHasASectionOfItsOwn(string $task): void
    {
        $section = Documents::search($task)[0];

        self::assertSame('A Change Inside a Relation Chain', $section['heading']);
        self::assertStringContainsString('git rebase --onto', $section['body']);
        self::assertStringContainsString('git range-diff', $section['body']);
        self::assertStringContainsString('Push the top link once', $section['body']);
    }

    /**
     * A suite needs an instance it may overwrite, and the page said nothing
     * on one — `D-KNW-206`.
     */
    #[Decision('D-KNW-206')]
    #[Test]
    public function aBrowserSuiteFindsTheInstanceItRunsAgainst(): void
    {
        $section = Documents::search('playwright test database instance seed')[0];

        self::assertSame('The instance the suite runs against', $section['heading']);
        self::assertStringContainsString('In the development checkout, do not run `typo3 setup`.', $section['body']);
        self::assertStringContainsString('`ddev import-db --database=test --file=<dump>`', $section['body']);
        self::assertStringContainsString('Do not build an empty database with `typo3 extension:setup`.', $section['body']);

        $served = Documents::search('playwright ddev site reads the test database host name')[0];
        self::assertSame('The site that reads the test database', $served['heading']);
    }

    /**
     * Three form specs failed first on properties of ext:form, and the
     * Playwright page had nothing on a form — `D-KNW-205`.
     */
    #[Decision('D-KNW-205')]
    #[TestWith(['playwright ext:form form required field label'])]
    #[TestWith(['playwright form honeypot'])]
    #[Test]
    public function aFormSpecFindsWhatExtFormRenders(string $task): void
    {
        $section = Documents::search($task)[0];

        self::assertSame('What an ext:form form renders', $section['heading']);
        self::assertStringContainsString('So the accessible name is "Name *"', $section['body']);
        self::assertStringContainsString('`role="alert"`', $section['body']);
        self::assertStringContainsString('The honeypot is a text field.', $section['body']);
    }

    #[Decision('D-SKL-021')]
    #[Test]
    public function theFetchDirectionNamesTheRemoteTheChangeRefIsOn(): void
    {
        $fetch = implode(
            "\n",
            array_column(Documents::search('fetch a gerrit change into this checkout'), 'body'),
        );

        self::assertStringContainsString('refs/changes/', $fetch);
        self::assertStringContainsString('not on GitHub', $fetch, 'nothing says which remote has the ref');
        self::assertStringContainsString('https://review.typo3.org/Packages/TYPO3.CMS', $fetch, 'nothing says what to fetch from instead');
        self::assertStringContainsString('no-push://disabled', $fetch, 'nothing says why the push URL is no fetch source');
        // The date is the half `feedback/2026-08-24-183447` names as what made
        // it trust the page over its own habit with no test of the claim. A
        // rule it could have been wrong about, with the day somebody was not.
        self::assertStringContainsString('Measured on 2026-08-05', $fetch, 'the claim no longer says when it was true');
        self::assertStringContainsString('refs/changes/02/95102/2', $fetch, 'nothing says which ref was measured');
    }

    /**
     * Where the cherry-pick lands, and how a session takes it back.
     *
     * `D-SKL-041` gave the local result a name because the alternative is the
     * contribution guide's own cherry-pick page. That runs after `git reset
     * --hard origin/main` and writes somebody else's patch onto the branch that
     * tracks the core. `feedback/2026-08-24-183447` used the branch form, the
     * https URL and the undo, and nothing here checked any of the three.
     */
    #[Decision('D-SKL-041')]
    #[Test]
    public function theMoveOntoCurrentCodeNamesTheBranchItLandsOnAndTheUndo(): void
    {
        $moved = implode(
            "\n",
            array_column(Documents::search('carry a gerrit change onto current code'), 'body'),
        );

        self::assertStringContainsString('git switch -c review/', $moved, 'nothing says the move goes on a branch');
        self::assertStringContainsString('origin/main', $moved, 'nothing says where that branch starts');
        self::assertStringContainsString('git branch -D', $moved, 'nothing says how the move is taken back');
        self::assertStringContainsString('refuses to drop it as merged', $moved, 'nothing says why -d will not do');
        // The URL a reader without an account can actually fetch over, which
        // the ssh one above it is not.
        self::assertStringContainsString('https://review.typo3.org/Packages/TYPO3.CMS', $moved);
        self::assertStringContainsString('no account configured', $moved, 'nothing says the https URL needs none');
    }

    /**
     * The page described the amend of a change of your own and stopped there. So
     * a session asked twice to put local work on somebody else's open change
     * worked out the mechanics and the etiquette alone — `D-KNW-129`.
     *
     * The four claims below are what it had to establish. That the practice
     * exists, what the amend does to the two names, what survives it. And what
     * the upload gives the author on the change itself.
     */
    #[Decision('D-KNW-129')]
    #[Decision('D-KNW-131')]
    #[Test]
    public function aPatchSetOnSomebodyElsesChangeSaysWhatItMustGiveThatAuthor(): void
    {
        $foreign = implode(
            "\n",
            array_column(Documents::search('open a patch set on somebody else\'s change'), 'body'),
        );

        // The contribution guide makes it a condition rather than a courtesy,
        // and it is the half no reading of git would have supplied.
        self::assertStringContainsString('ask first', $foreign, 'nothing says the author is asked');
        self::assertStringContainsString('git commit --amend', $foreign);
        self::assertStringContainsString('committer', $foreign, 'nothing says which of the two names moves');
        // The page names `--reset-author` to refuse it rather than to keep it
        // for a rare case — `D-KNW-131`. Asserted on a phrase short enough to
        // survive a rewrap, which the refusal's own sentence is not.
        self::assertStringContainsString('--reset-author', $foreign, 'nothing names the overwrite this is not');
        self::assertStringContainsString('stays its author', $foreign, 'the overwrite is named without being refused');
        self::assertStringContainsString('Change-Id', $foreign, 'nothing says the id survives the amend');
        // What the diff between two patch sets cannot show, and therefore what
        // the change itself has to be told.
        self::assertStringContainsString('comment on the change', $foreign);
        // The same rule as the fetch direction above. A claim measured on a day
        // says which day, so the next session can be wrong about it on purpose.
        self::assertStringContainsString('Measured on 2026-08-27', $foreign, 'the claim does not say when it was true');
    }

    #[Decision('D-ANS-037')]
    #[Test]
    public function aQueryThatNamesItsDocumentReachesTheSectionThatAnswersIt(): void
    {
        // D-ANS-037. "commit message summary line length" returned two Gerrit
        // workflow sections at coverage 0.525 and score 38. The section with
        // the 52-character rule sat at 0.429. The two words that name the
        // document were in no field the matcher read. So the section they
        // belong to paid for them, and the sections that merely say the
        // subject's name did not.
        $results = Documents::search('commit message summary line length');

        self::assertSame(
            ['core/contribution/commit-messages', 'Summary Line'],
            [$results[0]['id'] ?? null, $results[0]['heading'] ?? null],
        );
    }

    #[Decision('D-ANS-037')]
    #[Test]
    public function everyDocumentIsReachedByItsOwnTitle(): void
    {
        // The weakest question this corpus can take, and only two of the five
        // documents did it. "TYPO3 Core Script Help" returned nothing, and
        // another document answered three titles first — `D-ANS-037`.
        foreach (Documents::documents() as $document) {
            $results = Documents::search($document['title']);

            self::assertSame(
                $document['id'],
                $results[0]['id'] ?? null,
                $document['title'] . ' does not reach ' . $document['id'],
            );
        }
    }

    #[Decision('D-ANS-037')]
    #[Test]
    public function anUnrelatedQueryAnswersWithNothing(): void
    {
        self::assertSame([], Documents::search('quantum entanglement pineapple'));

        // The floor is what stops whatever is nearest from an answer to a query
        // the corpus cannot answer. It stayed where it is when the title joined
        // the weights — D-ANS-037. This is the query that measured it for the
        // hint corpus in D-ANS-025: long enough that something always contains
        // part of it.
        self::assertSame([], Documents::search('how do I write a good sonnet'));
    }

    #[Test]
    public function wordFormsOfTheSameWordFindTheSameSection(): void
    {
        $headings = static fn(string $query): array => array_column(Documents::search($query), 'heading');

        self::assertSame($headings('deprecation'), $headings('deprecations'));
        self::assertSame($headings('deprecation'), $headings('deprecate'));
    }

    #[Test]
    public function theSearchCanBeRestrictedToDocuments(): void
    {
        $results = Documents::search('functional tests', ['core/testing/scripts']);

        self::assertNotSame([], $results);
        foreach ($results as $result) {
            self::assertSame('core/testing/scripts', $result['id']);
        }
    }

    #[Decision('D-KNW-056')]
    #[Test]
    public function codeFencesSurviveTheSectionSplit(): void
    {
        $results = Documents::search('unit tests', ['core/testing/scripts']);

        $bodies = implode("\n", array_column($results, 'body'));
        self::assertStringContainsString('```', $bodies, 'commands are only usable with their code fence intact');
        self::assertSame(0, substr_count($bodies, '```') % 2, 'a section must not end inside a code fence');
    }

    #[Test]
    public function everyDocumentReportsTheTopicsItCovers(): void
    {
        foreach (Documents::topics() as $document) {
            self::assertNotSame([], $document['topics'], $document['id'] . ' reports no topics');
        }
    }

    /**
     * The query `feedback/2026-08-01-115115` worked on, asked from the core
     * checkout it came from. Nothing matched, nothing stayed back, and the
     * answer blamed the boundary for both. `D-ANS-029` then quoted that back as
     * what the tool answers a core query (`D-ANS-037`).
     */
    #[Requirement('R-ANS-006')]
    #[Decision('D-ANS-037')]
    #[Test]
    public function aMissInsideTheCoreNamesTheWords(): void
    {
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'review of core patch replacing GD error thumbnails with SVG placeholder',
        ]);

        self::assertSame(0, $result->data['matchCount']);
        self::assertSame(Scope::Core->value, $result->data['scope']);
        self::assertSame([], $result->data['withheldDocuments'], 'nothing was withheld, so nothing was left out for the boundary');
        self::assertStringNotContainsString('is true outside the core', $result->text);
        self::assertStringContainsString('No knowledge section matched', $result->text);
        self::assertStringContainsString('This knowledge base covers:', $result->text);
        self::assertStringContainsString('ask again with the one that narrows best', $result->text);
        // The hints that matched are what this path already had, and they are
        // the reason it was not the miss answer in the first place.
        self::assertNotSame([], $result->data['alsoInHints']);
        self::assertStringContainsString('typo3_hint_lookup', $result->text);
    }

    /**
     * `R-ANS-028`. A section answers the query and the rest of the page answers
     * the next question, and reaching it may not depend on the client.
     *
     * `feedback/2026-08-07-132446` queried twice for what each change type needs
     * as a changelog entry and got `Release Targets` both times. The section it
     * wanted, `## Changelog Files`, is in the same document, whose uri the
     * answer contained and which the session never fetched. It says nothing in
     * the answer presented the uri as something to do (`D-ANS-061`).
     */
    #[Requirement('R-ANS-028')]
    #[Test]
    public function aDocumentIdReadsTheWholePageWithoutAResourceList(): void
    {
        $search = Registry::call('typo3_rule_lookup', [
            'query' => 'bugfix changelog entry obligation and review readiness',
        ]);

        $documentIds = array_column($search->data['matches'], 'documentId');
        self::assertContains('core/contribution/commit-messages', $documentIds);
        // The offer, as a call rather than as a uri nothing presents.
        self::assertStringContainsString('typo3_rule_lookup with documentId', $search->text);
        self::assertStringContainsString('core/contribution/commit-messages', $search->text);
        // A section is a cut of the page whether or not it is the right cut.
        // The rank half of this report is
        // aQueryForTheChangelogObligationReachesTheSectionThatStatesIt. This
        // checks that the rest of the page is reachable either way, because the
        // next question is regularly in it.
        self::assertNotSame([], $search->data['matches']);

        $whole = Registry::call('typo3_rule_lookup', [
            'documentId' => 'core/contribution/commit-messages',
        ]);

        self::assertSame(1, $whole->data['matchCount']);
        self::assertSame(Scope::Core->value, $whole->data['scope']);
        self::assertSame(
            'core/contribution/commit-messages',
            $whole->data['matches'][0]['documentId'],
        );
        // Whole means whole: the section two queries missed is in it.
        self::assertStringContainsString('## Release Targets', $whole->text);
        self::assertStringContainsString(Documents::read('core/contribution/commit-messages'), $whole->text);
    }

    /**
     * `D-ANS-114`. The hints a page declares are the other corpus on its
     * subject. A reader who has reached the foot of the page has no query of
     * its own left to find them with.
     *
     * `feedback/2026-08-24-225022` read `any/testing/browser-check` whole and
     * then spent roughly five round trips on the fact that a backend module
     * renders in an iframe. `browser-tests`, the hint that page declares,
     * states that verbatim. The ids were in the answer as `alsoInHints` data
     * and in the raw front matter, and no sentence said what they were.
     */
    #[Decision('D-ANS-114')]
    #[Test]
    public function aPageReadWholeNamesTheHintsItDeclares(): void
    {
        $whole = Registry::call('typo3_rule_lookup', ['documentId' => 'any/testing/browser-check']);

        self::assertContains('browser-tests', array_column($whole->data['alsoInHints'], 'id'));
        // The same line the search answer contains, so the ids arrive as a call
        // rather than as metadata.
        self::assertStringContainsString('call typo3_hint_lookup with the id', $whole->text);
        self::assertStringContainsString('- browser-tests — ', $whole->text);
        // Under the page, not instead of it.
        self::assertStringContainsString(Documents::read('any/testing/browser-check'), $whole->text);
    }

    /**
     * `R-ANS-028` over every tool that renders this corpus, not one of them.
     *
     * The offer is `Prose::sections()`'s own line, so the rule lookup, the
     * script lookup and the task guide contain it with no wire of their own. That
     * is also why the brief needs no map of its own. A search of the caller's
     * task text for a document, measured on 2026-08-07, is not usable. "add a
     * content element to a sitepackage" reaches the Playwright guide at 0.60.
     * "style a backend module with Sass" reaches the core script notes at 0.56.
     * So no threshold tells a right answer from a plausible one. The intent's
     * own curated `rulesQuery` already decided.
     */
    #[Decision('D-ANS-076')]
    #[Test]
    public function everyToolThatRendersASectionOffersThePageAsACall(): void
    {
        $answers = [
            // Spread over three documents on purpose. A query whose matches sit
            // in one page gets the page and has nothing left to offer
            // (`D-ANS-076`). "push a patch for review" became one of those.
            Registry::call('typo3_rule_lookup', ['query' => 'review readiness for a typo3/sysext/core patch']),
            Registry::call('typo3_script_lookup', ['task' => 'run the functional tests', 'targetVersion' => '15']),
            Registry::call('typo3_task_guide', [
                'task' => 'Write the patch for a core bugfix, cover it and push it to Gerrit',
                'paths' => ['typo3/sysext/extbase/Classes/Persistence/Generic/Backend.php'],
                'changeType' => 'bugfix',
                'targetVersion' => '15',
            ]),
        ];

        foreach ($answers as $answer) {
            self::assertStringContainsString('typo3_rule_lookup with documentId', $answer->text);
            // Said once. It was two blocks saying the same thing in one answer
            // while the rule lookup had its own copy.
            self::assertSame(1, substr_count($answer->text, 'typo3_rule_lookup with documentId'));
        }
    }

    #[Requirement('R-ANS-028')]
    #[Test]
    public function anUnknownDocumentIdNamesTheOnesThereAre(): void
    {
        $result = Registry::call('typo3_rule_lookup', ['documentId' => 'core/contribution/nope']);

        self::assertSame(0, $result->data['matchCount']);
        self::assertStringContainsString('No knowledge document is called', $result->text);
        foreach (Documents::documents() as $document) {
            self::assertStringContainsString($document['id'], $result->text);
        }
    }

    /**
     * The same document, offered where a session is certainly reading.
     *
     * `feedback/2026-08-07-130058` got every `runTests.sh` question answered by
     * this tool, never reached `typo3_script_lookup`, and so never saw the
     * guide. That contains the two things below and this answer does not.
     */
    #[Requirement('R-ANS-028')]
    #[Test]
    public function theTestRunGuideNamesTheScriptsDocument(): void
    {
        $result = Registry::call('typo3_test_run_guide', [
            'query' => 'functional',
            'paths' => ['typo3/sysext/extbase/Classes/Persistence/Generic/Backend.php'],
            'targetVersion' => '15',
        ]);

        self::assertStringContainsString('core/testing/scripts', $result->text);
        self::assertStringContainsString('typo3_rule_lookup with documentId', $result->text);

        // What it claims the guide contains, compared with the guide.
        $guide = Documents::read('core/testing/scripts');
        self::assertStringContainsString('bin/phpunit: not found', $guide);
        self::assertStringContainsString('SUCCESS', $guide);

        // The other page is about the e2e suites, which this answer has none
        // of.
        self::assertStringNotContainsString('any/testing/browser-check', $result->text);
    }

    /**
     * A fix in one ViewHelper got every suite of its domains in file order, the
     * browser ones among them. The suites every change there runs stood
     * nowhere apart (`feedback/2026-10-22-105711`, `D-ANS-185`).
     */
    #[Decision('D-ANS-185')]
    #[Test]
    public function theTestRunGuideOpensOnTheBaseSuitesOfThePaths(): void
    {
        $paths = [
            'typo3/sysext/fluid/Classes/ViewHelpers/Form/SelectViewHelper.php',
            'typo3/sysext/fluid/Tests/Functional/ViewHelpers/Form/SelectViewHelperTest.php',
        ];
        $result = Registry::call('typo3_test_run_guide', ['paths' => $paths, 'targetVersion' => '14']);

        $base = TestSuiteHints::baseFor($result->data['domains'], 14);
        self::assertNotSame([], $base);
        $suites = $result->data['suites'];
        $leading = array_slice($suites, 0, count($base));
        self::assertSame($base, array_column($leading, 'command'), 'the base suites do not open the list');
        self::assertSame([true], array_values(array_unique(array_column($leading, 'base'))));
        self::assertNotContains(true, array_column(array_slice($suites, count($base)), 'base'));
        self::assertStringContainsString('typo3_task_guide makes them its checks', $result->text);

        // A query ranks the list, and the ranking stays the caller's.
        $ranked = Registry::call('typo3_test_run_guide', ['query' => 'e2e', 'paths' => $paths, 'targetVersion' => '14']);
        self::assertStringStartsWith('e2e', $ranked->data['suites'][0]['suite']);
    }

    /**
     * The e2e suites give the page saying what to do with the browser.
     *
     * `feedback/2026-08-10-182417` reviewed a backend CSS patch and took `-s
     * e2e-prepare` out of this answer each time. It told its reader five times
     * that it could not judge the change visually. `any/testing/browser-check`
     * sat unopened in the first answer it received. The paths below are that
     * session's own (`D-KNW-069`).
     */
    #[Decision('D-KNW-069')]
    #[Requirement('R-ANS-028')]
    #[Test]
    public function theTestRunGuideNamesTheBrowserCheckDocumentWithTheE2eSuites(): void
    {
        $result = Registry::call('typo3_test_run_guide', [
            'query' => 'backend CSS sticky positioning',
            'paths' => ['Build/Sources/Sass/component/module.scss'],
            'targetVersion' => '15',
        ]);

        self::assertContains('e2e-prepare', array_column($result->data['suites'], 'suite'));
        self::assertStringContainsString('any/testing/browser-check', $result->text);
        self::assertStringContainsString('typo3_rule_lookup with documentId', $result->text);

        // What it claims the page contains, compared with the page.
        $guide = Documents::read('any/testing/browser-check');
        self::assertStringContainsString('styleguide', $guide);
        self::assertStringContainsString('ddev_default', $guide);
        self::assertStringContainsString('Build/typo3temp/', $guide);
    }

    /**
     * A functional suite gives the page that says what it rendered.
     *
     * `feedback/2026-08-24-183345` reviewed a PHP diff, an error handler and a
     * page renderer. It read the review skill's gate, which names the page for
     * TypoScript, and built the same harness by hand. The path below is that
     * session's own. The route to the page is the evidence the review needed
     * rather than the diff that made it necessary (`D-KNW-122`).
     */
    #[Decision('D-KNW-122')]
    #[Requirement('R-ANS-028')]
    #[Test]
    public function theTestRunGuideNamesTheRenderingProbeWithTheFunctionalSuite(): void
    {
        $result = Registry::call('typo3_test_run_guide', [
            'query' => 'functional',
            'paths' => ['typo3/sysext/core/Classes/Error/PageErrorHandler/PageContentErrorHandler.php'],
            'targetVersion' => '15',
        ]);

        self::assertContains('functional', array_column($result->data['suites'], 'suite'));
        self::assertStringContainsString('core/testing/proving-a-rendering', $result->text);
        self::assertStringContainsString('typo3_rule_lookup with documentId', $result->text);

        // What it claims the page contains, compared with the page.
        $guide = Documents::read('core/testing/proving-a-rendering');
        self::assertStringContainsString('fwrite(STDERR', $guide);
        self::assertStringContainsString('PROBE-HEADERDATA', $guide);
        self::assertStringContainsString('getState()', $guide);
    }

    /**
     * A review asked about performance, and the session wrote the probe, the
     * warm-up and the caveats itself because no page contained them —
     * `D-KNW-158`. The page is reached by the question in the reviewer's words
     * and by the shape of the probe.
     */
    #[Decision('D-KNW-158')]
    #[Test]
    public function timingACodePathIsAnsweredWithTheProbeAndWhatItLeavesOut(): void
    {
        foreach ([
            'is the patch slower than its parent',
            'we also have to address performance',
            'measure how long a call takes on both revisions of a core change',
        ] as $query) {
            $result = Registry::call('typo3_rule_lookup', ['query' => $query, 'targetVersion' => '15.0']);
            self::assertContains(
                'core/testing/timing-a-code-path',
                array_column($result->data['matches'], 'documentId'),
                $query,
            );
        }

        $page = Documents::read('core/testing/timing-a-code-path');
        self::assertStringContainsString('hrtime(true)', $page, 'the clock');
        self::assertStringContainsString('The call before the loop is the warm-up', $page, 'what stays outside the loop');
        self::assertStringContainsString('The finding is the ratio between the patch', $page, 'what the finding is');
        self::assertStringContainsString('SQLite unless `-d` says otherwise', $page, 'the database caveat');
        self::assertStringContainsString('TransientMemoryBackend', $page, 'the runtime cache caveat');
        self::assertStringContainsString('no concurrency', $page, 'the one-process caveat');
    }

    /**
     * The gate that leads to the page names the evidence rather than the diff.
     *
     * Four places named a TypoScript diff and the session that needed the page
     * was reviewing PHP (`D-KNW-122`). This reads both halves, because a page
     * gated twice routes twice.
     */
    #[Decision('D-KNW-122')]
    #[Test]
    public function everyGateOnTheRenderingProbeNamesTheEvidence(): void
    {
        $gates = [];
        foreach (Documents::documents() as $document) {
            if ($document['id'] === 'core/testing/proving-a-rendering') {
                $gates['whenToUse'] = $document['whenToUse'];
            }
        }
        foreach (Coverage::read()['routing'] as $entry) {
            if (str_contains($entry['call'], 'core/testing/proving-a-rendering')) {
                $gates['routing'] = $entry['when'];
            }
        }
        $gates['skill'] = (string) file_get_contents(Paths::root() . '/skills/typo3-core-patch-review/SKILL.md');

        self::assertSame(['whenToUse', 'routing', 'skill'], array_keys($gates));
        foreach ($gates as $name => $gate) {
            self::assertMatchesRegularExpression(
                '/request pipeline|error handler|page renderer/',
                $gate,
                $name . ' gates the page on the diff rather than on the evidence',
            );
        }
    }

    /**
     * The words a patch author has reach the changelog obligation.
     *
     * `feedback/2026-08-07-132446` asked twice and got `Release Targets` both
     * times, from a section that never uses the word in that sense. The section
     * that answers stood in the corpus's words rather than the caller's. `bug
     * fix` where the commit keyword is `BUGFIX`, and nothing that named the
     * thing in question as an obligation. It is a page of its own since
     * `D-KNW-111`, and the query has to reach it there.
     */
    #[Decision('D-KNW-111')]
    #[Test]
    public function aQueryForTheChangelogObligationReachesTheSectionThatStatesIt(): void
    {
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'bugfix changelog entry obligation and review readiness',
        ]);

        self::assertContains(
            'Which Change Needs a Changelog File',
            array_column($result->data['matches'], 'heading'),
        );
        // The two it used to answer with instead.
        self::assertNotContains('Release Targets', array_column($result->data['matches'], 'heading'));

        // What the section has to say, since a review has to answer either way.
        // A demand for an entry where none is due is a defect of its own. The
        // last two are what `feedback/2026-08-08-224455` and `-224426` report
        // as the sentences that stopped an entry "to be safe". An answer cut to
        // the `A BUGFIX` sentence settles the common case and leaves a review with
        // nothing to say about the exception. Matched against the corpus
        // unwrapped, since both cross a line break.
        $body = (string) preg_replace('/\s+/', ' ', Documents::read('core/contribution/changelog'));
        self::assertStringContainsString('A `BUGFIX` needs none', $body);
        self::assertStringContainsString(
            '`Important` is the last resort, and the only one of the four an LTS release may contain',
            $body,
        );
        self::assertStringContainsString(
            'A review that asks for an entry on a `BUGFIX` that changes none of the three is wrong',
            $body,
        );
        // The condition the refusal used to have was `removes nothing public`.
        // A fix that removes a configured option passes that and needs an entry
        // all the same — `feedback/2026-08-24-100635`, `D-KNW-073`.
        self::assertStringContainsString(
            'changes nothing an installation renders, is configured by, or has documented',
            $body,
        );
    }

    /**
     * The release-targets answer refuses the source a caller would otherwise
     * read the branches off, and says what naming an unsupported one is.
     *
     * Two sessions report the refusal as what stopped them.
     * `feedback/2026-08-08-224426` had run `git branch -r` one turn earlier.
     * `-224455` left 12.4 out of a review as correctly excluded ELTS instead of
     * a question about it. Both sentences are the part a section cut down to
     * "`Releases:` names the maintained lines" would lose. The read it leaves
     * behind is wrong in a way no check reports: `git branch -r` answers, and
     * what it answers reaches back to `TYPO3_3-6`.
     */
    #[Test]
    public function theReleaseTargetsAnswerRefusesTheBranchListInTheCheckout(): void
    {
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'which release branches does a bugfix target',
        ]);

        self::assertContains('Release Targets', array_column($result->data['matches'], 'heading'));

        $body = (string) preg_replace('/\s+/', ' ', Documents::read('core/contribution/commit-messages'));
        self::assertStringContainsString('The branch list in a checkout does not answer this', $body);
        self::assertStringContainsString('`git branch -r` reaches back to `TYPO3_3-6`', $body);
        // The other half: a line out of regular support is an error rather
        // than a line one may name and leave to the release managers.
        self::assertStringContainsString('reports a branch that is out of regular support as an error', $body);
        self::assertStringContainsString('A patch you push to Gerrit does not reach those releases', $body);
    }

    /**
     * The two wrong moves this document exists to stop, checked as sentences.
     *
     * A session asked for one query, got both sections back, and reports that
     * each of them stopped an action already in flight. An `Important-*.rst`
     * written "to be safe", and the release targets about to come off `git
     * branch -r` (`D-ANS-058`).
     *
     * The obligation itself has two checks, the rank test above and the section
     * lead it asserts. What depended on nobody's rewrite is the half that says
     * what a reviewer may not demand. And the half that says the checkout does
     * not answer the branch question — `D-KNW-111`.
     */
    #[Decision('D-KNW-111')]
    #[Test]
    public function theMovesTheCommitRulesStopAreStillStated(): void
    {
        // Unwrapped, since the refusal crosses a line break.
        $body = (string) preg_replace('/\s+/', ' ', Documents::read('core/contribution/commit-messages'));
        // The changelog half moved to its own page with `D-KNW-111`; both
        // sentences are still due, one per page.
        $changelog = (string) preg_replace('/\s+/', ' ', Documents::read('core/contribution/changelog'));

        self::assertStringContainsString(
            'A review that asks for an entry on a `BUGFIX` that changes none of the three',
            $changelog,
            'the changelog page states the obligation without the demand it refuses',
        );
        self::assertStringContainsString(
            '`git branch -r` reaches',
            $body,
            'the release targets section does not say the checkout answers this wrongly',
        );
        self::assertStringContainsString('TYPO3_3-6', $body, 'the branch list is refused without what makes it wrong');
    }

    /**
     * The section left behind by the split states the obligation rather than
     * only pointing at the page that contains it.
     *
     * `feedback/2026-08-24-225153` asked for `changelog entry` and acted on the
     * sentence this section leads with, twice hours apart. That query answers
     * with this page first. So a rewrite that cut the section to its pointer
     * would leave the top match to say where the rule is. Not what it is.
     * `D-KNW-111` moved the rest of the page for that and did not intend it
     * here.
     */
    #[Decision('D-KNW-111')]
    #[Test]
    public function aCommitMessageQueryIsAnsweredWithTheObligationAndNotOnlyThePage(): void
    {
        $result = Registry::call('typo3_rule_lookup', ['query' => 'changelog entry']);

        self::assertSame(
            ['core/contribution/commit-messages', 'The Changelog Entry a Message Announces'],
            [$result->data['matches'][0]['documentId'], $result->data['matches'][0]['heading']],
        );
        // Unwrapped, since the sentence crosses a line break.
        self::assertStringContainsString(
            'A casual bug fix adds none, because the commit message informs the reader',
            (string) preg_replace('/\s+/', ' ', $result->data['matches'][0]['body']),
        );
    }

    /**
     * The trailers a core commit message contains, and the two it does not.
     *
     * `feedback/2026-08-24-110851` asked for the sign-off and got one unrelated
     * page back. The certificate is optional since `D-KNW-167`, so the page has
     * to say so, how the line is written, and what the signature claims. A
     * caller in a core checkout reads its `AGENTS.md` demand first.
     */
    #[Decision('D-KNW-167')]
    #[Test]
    public function theTrailerAnswerStatesTheRuleAndWhatLeavesItUnenforced(): void
    {
        // The report's own call, version and all.
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'signed-off-by',
            'targetVersion' => '15.0',
        ]);

        self::assertSame('core/contribution/commit-messages', $result->data['matches'][0]['documentId'] ?? null);
        self::assertContains('The Trailers A Core Commit Has', $result->data['matchedHeadings']);

        // Unwrapped, since each of them crosses a line break.
        $body = (string) preg_replace('/\s+/', ' ', Documents::read('core/contribution/commit-messages'));
        self::assertStringContainsString(
            '`Signed-off-by:` is optional',
            $body,
            'the rule the maintainer settled is not stated',
        );
        self::assertStringContainsString(
            'git commit -s',
            $body,
            'the rule stands without the command that runs it',
        );
        self::assertStringContainsString(
            'publish the contribution under GPL v2',
            $body,
            'nothing says what signing the certificate claims',
        );
        self::assertStringContainsString(
            'In a review, a patch without a sign-off is no finding',
            $body,
            'a reviewer is left to report the absent trailer as a defect',
        );
        self::assertStringContainsString(
            '2026-07-20',
            $body,
            'the rule names no source, which is what sends a session to the checkout instead',
        );
        self::assertStringContainsString(
            'A core patch has no `Co-Authored-By:`, `Assisted-by:` or `Generated-by:`',
            $body,
            'the trailer an agent writes about itself is left out of the rule',
        );
        self::assertStringContainsString(
            'That is no precedent for a patch you write',
            $body,
            'the merged history that breaks the rule reads as permission to break it — D-KNW-161',
        );
        self::assertStringContainsString(
            'Only the maintainer can change these rules',
            $body,
            'nothing says who the rule belongs to, which is what sends a session to the checkout instead',
        );
        self::assertStringContainsString(
            'asks for the trailer in one place and checks it nowhere',
            $body,
            'the rule stands without what leaves a reviewer striking the line rather than a check rejecting it',
        );
        self::assertStringContainsString(
            '`AGENTS.md` says to sign off every commit',
            $body,
            'the one file in the checkout that asks for the trailer is not named as agreeing',
        );
        // A rate with no date went stale under a reviewer who rated a finding by
        // it. The boundary and the command stay, and the number has its day.
        self::assertStringContainsString(
            'reached `main` on 2026-08-23',
            $body,
            'the practice the rule replaces is left out, which is what a caller counts for themselves',
        );
        self::assertStringContainsString(
            'git rev-list --count --since=2026-08-23 origin/main',
            $body,
            'the rate stands without the command that measures it again',
        );
    }

    /**
     * The third of them, and the one that already returned the guide.
     *
     * It returns a cut, and `truncated: true` is the field a caller has no way
     * to act on where the client lists no resources. The same session, same
     * call, `feedback/2026-08-07-130058`.
     */
    #[Requirement('R-ANS-028')]
    #[Test]
    public function aCutScriptSectionSaysHowToReadThePageWhole(): void
    {
        // Neither the query the report made nor the one that replaced it. The
        // first came back cut and reaches `The Pre-Commit Hook` whole, and the
        // second reaches the section the install symptoms moved into
        // (`D-ANS-102`). This test checks the rule rather than any of those calls. A
        // section this tool had to cut gives the way to the rest of the page.
        // `Common Commands` is the one that is still longer than the budget.
        $result = Registry::call('typo3_script_lookup', [
            'task' => 'run the unit and functional suites in the container',
            'targetVersion' => '15',
        ]);

        self::assertNotSame([], array_filter(
            $result->data['matches'],
            static fn(array $match): bool => $match['truncated'],
        ), 'the case this covers is a truncated section, and nothing was truncated');
        self::assertStringContainsString('typo3_rule_lookup with documentId', $result->text);
        self::assertStringContainsString('core/testing/scripts', $result->text);
    }

    /**
     * The call `feedback/2026-08-08-224406` made, which had the offer above and
     * searched no further — `D-ANS-070`.
     *
     * What it gets now is the share and the headings it did not see, because
     * the next query comes out of those. The share is in headings rather
     * than in `##` lines. That is the only count of a page two sections under
     * one heading do not make ambiguous.
     *
     * The query is that report's with a word more, because its own reaches one
     * document and gets the page instead (`D-ANS-076`). This test checks the answer
     * that really is a cut: two pages, part of each.
     */
    #[Decision('D-ANS-070')]
    #[Decision('D-ANS-076')]
    #[Test]
    public function aCutAnswerNamesTheHeadingsOfThePageItLeft(): void
    {
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'which release branches does a bugfix target',
            'targetVersion' => '15',
        ]);

        $headings = Documents::headings('core/contribution/commit-messages');
        $returned = array_column($result->data['matches'], 'heading');
        $left = array_values(array_diff($headings, $returned));
        $covered = array_intersect($headings, $returned);
        self::assertNotEmpty($covered, 'the case this covers is a part of a page');
        self::assertLessThan(count($headings), count($covered), 'the case this covers is a part of a page');

        self::assertStringContainsString(
            sprintf(
                '- core/contribution/commit-messages — TYPO3 Core Commit Message Rules: '
                    . '%d of its %d headings are not above — %s.',
                count($left),
                count($headings),
                implode(', ', $left),
            ),
            $result->text,
        );
    }

    /**
     * The two calls `feedback/2026-08-10-182523` made, minutes apart, into one
     * page it never opened — `D-ANS-076`.
     *
     * Each matched one heading of `core/contribution/commit-messages`, and the
     * first answer already contains what the second went looking for. So one of
     * the two gets the page, and the second search is what the cut costs.
     *
     * Which of the two moves with every change to the corpus, because a term's
     * weight comes from the sections in front of the query. `D-KNW-095`,
     * `D-KNW-111`, `D-KNW-129`, `D-KNW-132` and `D-DOC-070` each moved it. So
     * the test checks the half it always checked: the cut spans more than one page
     * and the changelog page is in it.
     */
    #[Decision('D-ANS-076')]
    #[Decision('D-KNW-111')]
    #[Decision('D-KNW-129')]
    #[Decision('D-KNW-132')]
    #[Test]
    public function aSearchWhoseMatchesAreAllInOnePageAnswersWithThePage(): void
    {
        $first = Registry::call('typo3_rule_lookup', [
            'query' => 'release branches taking patches changelog entry required for TASK',
            'targetVersion' => '15.0',
        ]);

        $pages = array_values(array_unique(array_column($first->data['matches'], 'documentId')));
        self::assertContains('core/contribution/changelog', $pages);
        self::assertGreaterThan(1, count($pages), 'the cut spans one page, so the second call has nothing to remove');
        // What the second call goes for is on a page this one excerpts and
        // gives whole.
        self::assertStringContainsString('## Which Change Needs a Changelog File', $first->text);
        self::assertStringContainsString('typo3_rule_lookup with documentId', $first->text);

        $second = Registry::call('typo3_rule_lookup', [
            'query' => 'changelog rst file template sections checkRst',
            'targetVersion' => '15.0',
        ]);
        self::assertSame(
            ['What a Changelog File Contains', 'What a Changelog File Is Called'],
            $second->data['matchedHeadings'],
        );
        self::assertSame(1, $second->data['matchCount']);
        self::assertSame('core/contribution/changelog', $second->data['matches'][0]['documentId']);
        self::assertStringContainsString(Documents::read('core/contribution/changelog'), $second->text);

        // The offer to read the page is what a cut answer must give, and there is
        // no cut in the answer that is a page.
        self::assertStringNotContainsString('typo3_rule_lookup with documentId', $second->text);
    }

    /**
     * How much of the question the closest hint contains. And the sentence that
     * says so where it is under the floor a hint answers on its own from.
     *
     * A path admits a hint whatever its words say. So an answer assembled from
     * path matches alone is well-formed, adjacent and about something else.
     * That is what six hints looked like to the session that reported this
     * (`D-ANS-130`). The two calls below are the two sides. One whose subject
     * the corpus contains, and one that names a path and asks about something
     * nobody wrote down.
     */
    #[Decision('D-ANS-130')]
    #[Test]
    public function aHintAnswerSaysHowMuchOfTheQuestionItContains(): void
    {
        $covered = Registry::call('typo3_hint_lookup', [
            'task' => 'restrict which content element types editors can select through page TSconfig',
            'targetVersion' => '14',
        ]);
        self::assertGreaterThanOrEqual(Hints::MIN_COVERAGE, $covered->data['bestCoverage']);
        self::assertStringNotContainsString('of your question', $covered->text);

        $adjacent = Registry::call('typo3_hint_lookup', [
            'task' => 'measure the memory a content element costs while rendering',
            'paths' => ['packages/x/Configuration/TCA/Overrides/tt_content.php'],
            'targetVersion' => '14',
        ]);
        self::assertNotSame([], $adjacent->data['hints'], 'the path matched nothing, so there is no answer to read');
        self::assertLessThan(Hints::MIN_COVERAGE, $adjacent->data['bestCoverage']);
        self::assertStringContainsString('of your question', $adjacent->text);
        // The next call stands whole, so a caller makes it rather than decides
        // it is not needed (`D-ANS-130`).
        self::assertStringContainsString(
            'The next call is typo3_documentation_lookup with queries ["measure the memory a content element costs '
            . 'while rendering"] and targetVersion "14".',
            $adjacent->text,
        );
        // Above the hints, because it says how to read them.
        self::assertLessThan(
            strpos($adjacent->text, '### '),
            strpos($adjacent->text, 'of your question'),
        );

        // An id is not a guess at a phrasing, so there is no coverage to state.
        $named = Registry::call('typo3_hint_lookup', ['id' => 'content-elements', 'targetVersion' => '14']);
        self::assertNull($named->data['bestCoverage']);
    }

    /**
     * The floor `D-ANS-101` puts under `D-ANS-076`.
     *
     * `feedback/2026-08-24-110851` asked for `signed-off-by` and got
     * `any/testing/proving-a-condition` whole, on one body with "signed in".
     * The other half of that feedback wrote the trailer rule, so the query now
     * concentrates on the commit-messages page: two sections, one page, handed
     * over. `xdebug` is the thin match that stands for the second instance
     * `D-ANS-101` names, one section and a whole page on one occurrence of the
     * word. The corpus moved both cases more than once; the entry has the
     * account, and its evidence has what the floor costs over
     * `Documents::topics()`.
     */
    #[Decision('D-ANS-101')]
    #[Test]
    public function onlyMoreThanOneMatchedSectionHandsThePageOver(): void
    {
        $reported = Registry::call('typo3_rule_lookup', [
            'query' => 'signed-off-by',
            'targetVersion' => '15.0',
        ]);

        // The two rank close, and which comes first moves with a sentence in
        // either. What the case checks is that both match.
        self::assertEqualsCanonicalizing(
            ['The Trailers A Core Commit Has', 'What The Commit Hook Writes'],
            $reported->data['matchedHeadings'],
            'two sections of one page match, so the page is handed over',
        );
        self::assertStringContainsString(Documents::read('core/contribution/commit-messages'), $reported->text);

        $thin = Registry::call('typo3_rule_lookup', [
            'query' => 'xdebug',
            'targetVersion' => '15.0',
        ]);

        self::assertSame(1, $thin->data['matchCount']);
        self::assertSame([], $thin->data['matchedHeadings']);
        self::assertSame('Invoking runTests.sh', $thin->data['matches'][0]['heading']);
        self::assertStringNotContainsString(
            Documents::read('core/testing/scripts'),
            $thin->text,
            'a page is pushed on the evidence of one word',
        );
        // The cut must give the offer, which is how the page is still reachable.
        self::assertStringContainsString('typo3_rule_lookup with documentId', $thin->text);

        $query = 'changelog rst file template sections checkRst';
        $page = Registry::call('typo3_rule_lookup', ['query' => $query, 'targetVersion' => '15.0']);

        self::assertGreaterThan(1, count(Documents::search($query, [], 6, [15])));
        self::assertSame(1, $page->data['matchCount']);
        self::assertStringContainsString(Documents::read('core/contribution/changelog'), $page->text);
    }

    /**
     * The pair that ranks a match, on the two answers that hand a page over.
     *
     * The session above read the `score: 0` beside its answer as "nothing
     * matched" and was right by accident. The zero was a constant, and the
     * search had scored that match 48. The `coverage: 1.0` beside it was the
     * constant nothing caught, since it asserts that the page covers the whole
     * query — `D-ANS-101`.
     */
    #[Decision('D-ANS-101')]
    #[Test]
    public function aPageRecordHasWhatTheSearchMeasured(): void
    {
        $query = 'Releases trailer maintained versions changelog entry breaking change deprecation';
        $page = Registry::call('typo3_rule_lookup', ['query' => $query, 'targetVersion' => '15.0']);
        $matched = Documents::search($query, [], 6, [15]);

        self::assertSame($matched[0]['score'], $page->data['matches'][0]['score']);
        self::assertSame(round($matched[0]['coverage'], 3), $page->data['matches'][0]['coverage']);
        // The query this page answers four fifths of, where the constant
        // asserted all of it.
        self::assertLessThan(1.0, $page->data['matches'][0]['coverage']);

        // A page the caller named matched against nothing, and both halves of
        // the pair say so.
        $named = Registry::call('typo3_rule_lookup', ['documentId' => 'core/contribution/commit-messages']);
        self::assertSame(0, $named->data['matches'][0]['score']);
        self::assertSame(0.0, $named->data['matches'][0]['coverage']);
    }

    /**
     * The two calls reported on 2026-08-14, which read "of which the query
     * matched The Probe, ." — the text above a page's first heading is a
     * section this corpus returns, and it has no heading.
     *
     * It gets its name for what it is rather than a drop, which the second call
     * checks. The first matched the first section alone, and a page has one such
     * section, so `D-ANS-101`'s floor makes that answer the cut.
     *
     * Both queries differ from the ones that session sent, because the page
     * grew three sections in `D-KNW-122`. This test checks the shape they went out
     * for, a first section matched alone and one matched beside one heading.
     */
    #[Decision('D-ANS-101')]
    #[Test]
    public function aMatchedOpeningIsNamedForWhatItIs(): void
    {
        $headings = count(Documents::headings('core/testing/proving-a-rendering'));

        $opening = Registry::call('typo3_rule_lookup', [
            'query' => 'the constellation no test covers and the diff that changed the rendering',
            'targetVersion' => '15.0',
        ]);
        self::assertSame([], $opening->data['matchedHeadings']);
        self::assertStringNotContainsString(
            Documents::read('core/testing/proving-a-rendering'),
            $opening->text,
            'one matched section is below the floor and the page is not handed over',
        );
        self::assertStringContainsString('## Proving What a Rendering Change Renders', $opening->text);
        self::assertSame(
            'Proving What a Rendering Change Renders',
            $opening->data['matches'][0]['heading'],
        );

        $both = Registry::call('typo3_rule_lookup', [
            'query' => 'throwaway probe with one page row and one sys_template row',
            'targetVersion' => '15.0',
        ]);
        self::assertSame(['The Probe'], $both->data['matchedHeadings']);
        self::assertStringContainsString(
            sprintf('%d headings, of which the query matched The Probe, and the opening above the first heading.', $headings),
            $both->text,
        );
    }

    /**
 * A page every section of which is above says that, rather than naming none —
 * `D-ANS-070`.
 */
    #[Decision('D-ANS-070')]
    #[Test]
    public function anAnswerContainingEveryHeadingOfAPageSaysThatToo(): void
    {
        $headings = Documents::headings('core/contribution/sources');
        $rendered = Prose::sections(array_map(static fn(string $heading): array => [
            'id' => 'core/contribution/sources',
            'title' => 'TYPO3 Contribution Sources',
            'heading' => $heading,
            'body' => 'The section as it was matched.',
            'since' => null,
            'until' => null,
            'score' => 10,
            'coverage' => 1.0,
            'truncated' => false,
        ], $headings), false);

        self::assertStringContainsString(
            sprintf(
                'core/contribution/sources — TYPO3 Contribution Sources: all %d of its headings are above.',
                count($headings),
            ),
            $rendered,
        );
    }

    /**
     * The two symptoms `feedback/2026-08-07-125950` and `-130007` reported,
     * reachable by the words the session arrived with.
     *
     * Both are failures whose message names something other than their cause. A
     * header error printed because a script exited non-zero for an unrelated
     * reason, and a class-not-found that names a fixture rather than the
     * autoloader. Verified against `.checkouts/main` before the write.
     */
    #[Test]
    public function theScriptsGuideHasTheTwoUnreadableSymptoms(): void
    {
        $hook = Registry::call('typo3_script_lookup', [
            'task' => 'git hooks, commit and coding guidelines check before committing',
            'targetVersion' => '15',
        ]);
        self::assertContains('The Pre-Commit Hook', array_column($hook->data['matches'], 'heading'));

        $guide = Documents::read('core/testing/scripts');
        // The hook runs on the host, so the header error it reports is false.
        self::assertStringContainsString('missing or wrong php file header', $guide);
        self::assertStringContainsString('platform_check.php', $guide);
        self::assertStringContainsString('TYPO3_GIT_HOOK_ABORT_ON_ERROR', $guide);
        // And the stale autoloader, whose fix is not a reinstall.
        self::assertStringContainsString('autoload_psr4.php', $guide);
        self::assertStringContainsString('-s composer -- dumpautoload', $guide);
    }

    /**
     * The other miss path: outside the core, with a document dropped for the
     * boundary. That is the one case the sentence is true in, and it stays —
     * `D-ANS-037`.
     */
    #[Requirement('R-ANS-006')]
    #[Decision('D-ANS-037')]
    #[Test]
    public function aMissThatWithheldADocumentSaysTheBoundaryEmptiedIt(): void
    {
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'how do I push a patch for review from my site package',
        ]);

        self::assertSame(0, $result->data['matchCount']);
        self::assertContains('core/contribution/gerrit-workflow', array_column($result->data['withheldDocuments'], 'id'));
        self::assertStringContainsString('No section that is true outside the core matched', $result->text);
    }

    /**
     * A miss offers what would have hit rather than the boundary it thought it
     * met. Every subset it names returns sections on a call — `D-ANS-037`.
     */
    #[Requirement('R-ANS-006')]
    #[Decision('D-ANS-037')]
    #[Test]
    public function whatAMissOffersToAskAgainWithReturnsSections(): void
    {
        $result = Registry::call('typo3_rule_lookup', [
            'query' => 'review of core patch replacing GD error thumbnails with SVG placeholder',
        ]);

        preg_match_all('/"([^"]+)" reaches \d+ sections?/', $result->text, $offered);
        self::assertNotSame([], $offered[1], 'the miss names no part of the query that would have reached anything');

        foreach ($offered[1] as $subset) {
            self::assertGreaterThan(
                0,
                Registry::call('typo3_rule_lookup', ['query' => $subset])->data['matchCount'],
                $subset . ' is offered as the next call and returns nothing',
            );
        }
    }

    /**
     * The offered subset is in the caller's own words, because a re- query it
     * has to translate first is one more round trip — `D-ANS-037`.
     */
    #[Requirement('R-ANS-006')]
    #[Decision('D-ANS-037')]
    #[Test]
    public function aSubsetIsNamedInTheWordsTheQueryWasWrittenIn(): void
    {
        $query = 'review of core patch replacing GD error thumbnails with SVG placeholder';
        $written = preg_split('/\s+/', mb_strtolower($query)) ?: [];

        $subsets = Documents::largestReachingSubsets($query);

        self::assertNotSame([], $subsets);
        foreach ($subsets as $subset) {
            foreach ($subset['terms'] as $term) {
                self::assertContains($term, $written, 'a miss hands back the stem rather than the word that was typed');
            }
        }
    }

    /**
     * The four vocabularies are one now, the `Scope` enum. `D-KNW-003` is where
     * the last of them stood apart and `D-KNW-005` where it went.
     *
     * This is what limits it to one. Every scope written anywhere in the corpus
     * has to be a case of it, and a statement may not claim `uncertain`. That
     * belongs to a path nothing placed rather than to a sentence somebody
     * wrote.
     */
    #[Decision('D-KNW-005')]
    #[Requirement('R-SCO-006')]
    #[Test]
    public function everyScopeInTheCorpusIsOneTheEnumDeclares(): void
    {
        $written = [];
        foreach (Hints::load() as $hint) {
            foreach (array_merge([$hint], $hint['hints']) as $entry) {
                $written[] = $entry['scope'] ?? null;
            }
        }
        foreach (TaskIntents::load() as $intent) {
            $written[] = $intent['scope'];
        }
        foreach (Coverage::read()['covers'] as $entry) {
            $written[] = $entry['scope'];
        }

        foreach (array_filter($written) as $scope) {
            self::assertContains(
                $scope,
                Scope::ofKnowledge(),
                $scope->value . ' is written in the corpus and is not a scope a statement may declare',
            );
        }
    }

    /**
     * A suite that takes its file list from git has the condition it applies
     * under, wherever an answer recommends it.
     *
     * `cglGit` reports SUCCESS with no file read when it runs from a git
     * worktree. `cglFixMyCommit.sh` asks git for the files of the last commit
     * and `runTests.sh` mounts the checkout alone. A worktree keeps its gitdir
     * outside that mount, and an empty list is "all is well" to the script. A
     * false green is the one failure a session that reads cannot see. So the
     * entry that offers the command says where it is not true. In the same
     * entry, because nothing takes a caller from one to the next —
     * `D-KNW-036`.
     */
    #[Requirement('R-KNW-049')]
    #[Decision('D-KNW-036')]
    #[Test]
    public function aSuiteThatAsksGitForItsFilesNamesWhereItDoesNotApply(): void
    {
        $unqualified = [];
        foreach (Finder::create()->files()->in(Paths::knowledge())->name('*.json') as $file) {
            $data = json_decode((string) file_get_contents($file->getPathname()), true, 512, JSON_THROW_ON_ERROR);
            foreach (self::entriesNaming(is_array($data) ? $data : []) as $entry) {
                if (!str_contains(strtolower(json_encode($entry, JSON_THROW_ON_ERROR)), 'worktree')) {
                    $unqualified[] = $file->getFilename() . ': ' . json_encode($entry, JSON_THROW_ON_ERROR);
                }
            }
        }

        foreach (Finder::create()->files()->in(Paths::knowledge() . '/documents')->name('*.md') as $file) {
            foreach (preg_split('/^## /m', (string) file_get_contents($file->getPathname())) ?: [] as $section) {
                $names = array_filter(
                    self::GIT_DRIVEN_SUITES,
                    static fn(string $suite): bool => str_contains($section, $suite),
                );
                if ($names !== [] && !str_contains(strtolower($section), 'worktree')) {
                    $unqualified[] = $file->getFilename() . ': ' . substr($section, 0, 60);
                }
            }
        }

        self::assertSame([], $unqualified, 'a git-driven suite is recommended without the condition it applies under');
    }

    /**
     * The invocation notes say what a checkout has to contain before any suite
     * runs, and name the command that puts it there.
     *
     * `runTests.sh` mounts the started-from directory alone, so a suite finds
     * the `vendor/` of that directory or none at all. A git worktree has none,
     * and the run stops at `bin/phpunit: not found`, which names phpunit rather
     * than the directory. The note contains the symptom for that reason. It sits
     * under `preconditions` rather than in one suite entry, because it applies
     * for every suite the script offers. A caller reads it before the choice of
     * one, which is where `typo3_test_run_guide` prints it (`D-AUD-009`).
     */
    #[Requirement('R-KNW-052')]
    #[Decision('D-AUD-009')]
    #[Test]
    public function theInvocationNotesNameTheInstallAFreshCheckoutNeeds(): void
    {
        $notes = implode("\n", TestSuiteHints::invocation()['preconditions']);

        self::assertStringContainsString('vendor/', $notes, 'the notes do not say what a suite runs against');
        self::assertStringContainsString('composerInstall', $notes, 'the notes name no command that puts one there');
        self::assertStringContainsString(
            'bin/phpunit: not found',
            $notes,
            'the notes contain the precondition without the symptom it is recognised by',
        );
        // The other half of the precondition, and the one the session that
        // reached for `command -v` lacked. The suite runs inside a container,
        // so the shell's PHP is not the interpreter.
        self::assertStringContainsString('container', $notes, 'the preconditions do not say what runs the suite');
        // The checkout the docblock above is about. A fresh clone is the
        // obvious case and a worktree is the one that surprises. The session in
        // `feedback/2026-08-08-224455` had just made one, and the copy it came
        // from has both directories.
        self::assertStringContainsString('worktree', $notes, 'the preconditions name only the checkout nobody is surprised by');
        // The third case, `D-KNW-159`: a worktree that has both directories
        // because tooling copied them, from a checkout whose lock differs. The
        // session compared the lock files by hand before its first suite.
        self::assertStringContainsString('behind this branch\'s `composer.lock`', $notes, 'the preconditions do not say a copied vendor/ can be stale');
        self::assertStringContainsString('-s composer -- install --dry-run', $notes, 'the preconditions name no command that says whether it is');

        foreach (Versions::majors() as $major) {
            self::assertContains(
                'composerInstall',
                TestSuiteHints::availableOn($major),
                'the notes give a suite ' . $major . ' does not have',
            );
        }

        // The prose document offering the install says the same thing. Its
        // Install Dependencies section used to offer host `composer install`
        // "after cloning TYPO3 core or changing PHP dependencies". That is
        // neither of the two cases that stop a run.
        $section = '';
        foreach (preg_split('/^#{2,3} /m', Documents::read('core/testing/scripts')) ?: [] as $candidate) {
            if (str_starts_with($candidate, 'Install Dependencies')) {
                $section = $candidate;
            }
        }

        self::assertStringContainsString('composerInstall', $section, 'the install section names no containerised form');
        self::assertStringContainsString('worktree', $section, 'the install section does not name the checkout that needs one');
    }

    /**
     * The e2e answer says what a change to one spec costs.
     *
     * Every e2e case builds its Playwright command from the project alone and
     * reaches no `"$@"`. So nothing a caller writes after `--` arrives, where
     * `-s unit` and `-s functional` pass a path and a filter through. A
     * Playwright-only diff therefore costs the whole suite, and the entry says
     * so beside the command. A session read the old words as an offer to narrow
     * and got no reportable evidence out of it (`D-KNW-068`).
     *
     * The local commands the prepare suite prints keep their place and keep
     * what they need. They run on the host, where the browsers are an install
     * of their own, while the container path never asks.
     */
    #[Requirement('R-KNW-067')]
    #[Decision('D-KNW-162')]
    #[Test]
    public function theE2eAnswerStatesThePriceOfAPlaywrightOnlyChange(): void
    {
        $suites = array_column(TestSuiteHints::load(), null, 'suite');

        $e2e = $suites['e2e']['whenToUse'];
        self::assertStringContainsString('passes through', $e2e, 'the e2e entry does not say what it takes');
        self::assertStringContainsString('whole suite', $e2e, 'the e2e entry does not say what a narrow change costs');
        // The script forwards a spec path on the majors that have
        // 4d2b838490, so the entry names what to read rather than a claim
        // that is true on one branch — D-KNW-162.
        self::assertStringContainsString('PLAYWRIGHT_TEST_ARGS', $e2e, 'the e2e entry names nothing to read in the script');
        $targeted = static fn(int $major): bool => str_contains(
            Registry::call('typo3_hint_lookup', ['id' => 'browser-tests', 'targetVersion' => $major . '.0'])->text,
            'runTests.sh -s e2e <spec path>',
        );
        self::assertTrue($targeted(14), 'a major whose script forwards a spec path gets no targeted form');
        self::assertFalse($targeted(13), 'a major whose script forwards nothing is offered a spec path');

        $prepare = $suites['e2e-prepare']['whenToUse'];
        self::assertStringContainsString(
            'playwright:install',
            $prepare,
            'the prepare entry offers a local run without the browsers it needs',
        );
        self::assertStringContainsString('-s e2e', $prepare, 'the prepare entry does not name the run a review reports');
    }

    /**
     * A suite that waits for a keypress says it needs a terminal.
     *
     * `runPlaywright()` ends in `read ... </dev/tty`, which no container flag
     * removes. Without a control terminal the redirect fails and the wait ends.
     * The cleanup takes the instance the suite exists to leave up, and the exit
     * code is still the one from before the wait. So the run reports SUCCESS
     * after the opposite of what the caller asked, which is the failure a
     * session that reads cannot see. The same shape `cglGit` has above.
     * `feedback/2026-08-13-214729` lost the instance that way with `CI=true`
     * set, which the note beside it read as covering exactly this.
     *
     * The note names the cleanup rather than its outcome, because the outcome
     * is true for the run that reaches it and for no other. A run killed earlier
     * leaves both containers up and in service. A session read the unqualified
     * sentence as "the instance is gone" while it still answered
     * (`feedback/2026-08-24-225044`). So the notes say how to read what runs
     * and how to stop it.
     */
    #[Requirement('R-KNW-068')]
    #[Test]
    public function aSuiteThatWaitsForAKeypressSaysItNeedsATerminal(): void
    {
        $suites = array_column(TestSuiteHints::load(), null, 'suite');

        foreach (self::WAITING_SUITES as $suite) {
            $whenToUse = $suites[$suite]['whenToUse'];
            self::assertStringContainsString('/dev/tty', $whenToUse, $suite . ' does not say where it waits');
            self::assertStringContainsString(
                'controlling terminal',
                $whenToUse,
                $suite . ' does not say what the wait needs',
            );
            self::assertStringContainsString(
                'SUCCESS',
                $whenToUse,
                $suite . ' does not say that the run without one reports a green',
            );
            self::assertStringContainsString(
                'cleanup',
                $whenToUse,
                $suite . ' states the removal as an outcome rather than as the cleanup that does it',
            );
        }

        $notes = implode("\n", TestSuiteHints::invocation()['notes']);
        self::assertStringContainsString(
            '/dev/tty',
            $notes,
            'the CI=true note still reads as covering every non-interactive run',
        );
        self::assertStringContainsString(
            'script -qec',
            $notes,
            'the notes name no way to reach a waiting suite without a terminal',
        );
        self::assertStringContainsString(
            'docker ps',
            $notes,
            'the notes say nothing about reading what a run actually left behind',
        );
        self::assertStringContainsString(
            'docker rm -f',
            $notes,
            'the notes name no way to stop the containers a run left standing',
        );
    }

    /**
     * The innermost entries that name such a suite, so the search for the
     * condition reads beside the command rather than anywhere in the file.
     *
     * @param array<mixed> $data
     *
     * @return list<array<mixed>>
     */
    private static function entriesNaming(array $data): array
    {
        $found = [];
        $children = array_filter($data, is_array(...));
        foreach ($children as $child) {
            $found = [...$found, ...self::entriesNaming($child)];
        }
        if ($found !== []) {
            return $found;
        }

        foreach (self::GIT_DRIVEN_SUITES as $suite) {
            if (str_contains(json_encode($data, JSON_THROW_ON_ERROR), $suite)) {
                return [$data];
            }
        }

        return [];
    }
}
