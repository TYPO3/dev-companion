<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use TYPO3\DevCompanion\Feedback\Channel;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Installation\Project;
use TYPO3\DevCompanion\Knowledge\Coverage;
use TYPO3\DevCompanion\Knowledge\Documents;
use TYPO3\DevCompanion\Knowledge\Domains;
use TYPO3\DevCompanion\Knowledge\Hints;
use TYPO3\DevCompanion\Knowledge\Scope;
use TYPO3\DevCompanion\Knowledge\TaskIntents;
use TYPO3\DevCompanion\Knowledge\TestSuiteHints;
use TYPO3\DevCompanion\Knowledge\Versions;
use TYPO3\DevCompanion\Result\MatchedHints;
use TYPO3\DevCompanion\Result\Prose;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;
use TYPO3\DevCompanion\Result\VersionScope;
use TYPO3\DevCompanion\Sdk\ResourceHandler;
use TYPO3\DevCompanion\Search\Text;
use TYPO3\DevCompanion\Server\ExcludedTools;
use TYPO3\DevCompanion\Server\Installer;

/**
 * A task checklist, enriched with the hints and core checks that
 * match it.
 */
final class TaskGuide extends ReadOnlyTool
{
    /** The premise under every checklist below, stated once (R-GUI-008). */
    public const PRODUCT_PREMISE = 'A change is judged by what the editor and the visitor get once it is in '
        . 'place — that is what they must get. Where that outcome is wrong, the outcome is the defect, and the '
        . 'error it throws is the symptom.';

    /**
     * How many hints a brief gives for one group of paths.
     *
     * Fewer than the hint lookup's own default, because the hints are one
     * section of a brief there and the whole answer here. It is a named
     * constant so that the number the answer states and the number it slices by
     * are the same number.
     */
    public const HINTS_PER_GROUP = 4;

    /**
     * How many statements of each hint a brief for a review, a triage or a
     * diagnosis quotes.
     *
     * Such a brief is a map of what to look at, not the rules a change has to
     * meet. An audit of a sitepackage quoted 25 KB of hints in a 36 KB brief,
     * and eight of the sixteen the session read produced no finding.
     */
    public const STATEMENTS_PER_HINT_IN_A_REVIEW = 3;

    /**
     * The share of the task's words, by weight, that a hint no path reached
     * must match to be quoted in a brief that writes. The hint that names the
     * query class matched 0.47 of its task, and the noise stayed below 0.40
     * (`D-GUI-061`).
     */
    private const WORDS_THAT_REACH = 0.45;

    /**
     * How many suites a brief names, out of the list `typo3_test_run_guide`
     * returns for the same paths.
     *
     * Named for the same reason as the constant above it. The schema says how
     * many the answer contains, and it says the number that cuts the answer.
     */
    public const SUITES_PER_BRIEF = 4;

    /**
     * Whose the hints in a brief are, said where they print (R-GUI-009).
     *
     * They are `typo3_hint_lookup`'s corpus, matched by the same matcher and
     * quoted statement for statement. And a selection of it, which is the half
     * a caller cannot see from here. The fifth recorded `REVIEW-03` run cited
     * two of them as that lookup without a call to it. The attribution was
     * right, nothing in the answer had said so, and the reader went to a tool
     * that did not answer.
     */
    public const HINTS_SOURCE = 'The hints below are typo3_hint_lookup\'s, matched for these paths and quoted '
        . 'whole. A finding that cites one of these rules is citing that lookup rather than this guide.';

    /**
     * The second half of `HINTS_SOURCE`, said only where it is true.
     *
     * It printed without condition and claimed the lookup contains more whenever a
     * brief contained hints at all. Beside it stood an `omittedHints` that was
     * empty and said the opposite in the same payload, which is the pointer
     * `R-GUI-012` exists to fill.
     */
    public const HINTS_TRUNCATED = 'A brief names the %d strongest per group of paths, which is not '
        . 'everything the lookup returns for them — call it for the rest, by path, with a larger limit, or by id.';

    /**
     * The same half where the brief did contain everything the lookup matched.
     *
     * A caller that has to find out with a call spends a round trip to hear
     * nothing. The brief replaces the step a skill prescribes next, so the
     * answer says which it was.
     */
    public const HINTS_COMPLETE = 'These are everything typo3_hint_lookup matches for these paths, so calling '
        . 'it again by path adds nothing; a subject it contains under another path or id is still a call away.';

    /**
     * What a brief without paths says in place of the three sentences above
     * (`D-SKL-141`).
     */
    public const HINTS_WITHOUT_PATHS = 'The hints below are typo3_hint_lookup\'s, quoted whole and matched for the '
        . 'task text alone, because this call named no paths. A finding that cites one of these rules is citing that '
        . 'lookup rather than this guide. The call with the paths before the first test, check or commit adds the '
        . 'hints that match the files themselves.';

    /**
     * Which hints the brief left, said before the brief rather than inside it
     * (`R-GUI-012`, `D-ANS-146`).
     *
     * A subsystem the brief did not reach is invisible until the lookup runs.
     * The review that lost `dependency-injection` on a patch that injects a new
     * service read four hint bodies. It established the rule from a grep over
     * three call sites in the checkout instead (`feedback/2026-08-03-144410`).
     * A line under the `Hints:` heading was not enough. A second session read
     * the four blocks below it, moved on to the code, and made about a hundred
     * further calls. The id never came back.
     */
    /**
     * The hints a brief matched on words of the task alone, said apart from the
     * ones still due (`D-GUI-042`, `D-GUI-061`). A word like "inline"
     * or "icons" reached a hint the checkout had no subject for, and a careful
     * session would have spent a call on each.
     */
    public const HINTS_OMITTED_BY_WORDS = 'Matched on words of the task alone, and not quoted below: %s. Call one '
        . 'only where the task or the checkout has its subject. One you pass over needs no line in a report.';

    public const HINTS_OMITTED = 'Still due after this brief, and not quoted below: %s. Each is the one '
        . 'typo3_hint_lookup call by id its entry names as lookup, and an id left out of a batch is still due. '
        . 'A subject named here and not below is one this brief did not reach.';

    /**
     * Where the task belongs, said in the answer that recognized it
     * (`D-SKL-013`).
     *
     * This server cannot see whether the project contains a copy, so the line
     * names both ways in. A session in opencode got the name alone and read
     * no resource (`D-DIS-034`). What the skill is worth is the order it
     * gives, and a brief is one call inside that order.
     */
    /**
     * Why a diagnosis names no skill, said where the skill would stand. A
     * session read an empty list as "no workflow applies" while its own
     * installation was stopped (`D-GUI-058`).
     */
    public const SKILLS_NONE_FOR_A_DIAGNOSIS = 'No skill is responsible for a diagnosis: the fix is the next task, and the brief for '
        . 'it names one.';

    /** The second half of the sentence above, outside the core. */
    public const SKILLS_INSTALLATION_FOR_A_DIAGNOSIS = 'Where no running installation shows the symptom, '
        . 'typo3-development-installation brings one up first.';

    public const SKILLS_OWNING = 'Owned by: %s. Load it now, before the next step: from your skill list, where '
        . 'its name may carry the server name as a prefix, %sor read %s. The skill gives the working order for this kind of work, and this brief is one call inside it.';

    /**
     * The same line where the task reads something and then changes it
     * (`D-SKL-081`).
     *
     * Two names without an order are two names to pick one of, and the session
     * behind this picked neither. The order is the work's: what establishes
     * what is there comes before what writes the change.
     */
    public const SKILLS_IN_ORDER = 'Owned by: %s — in that order, because this task establishes what is there '
        . 'before it changes it. Load each now, before the next step: from your skill list, where its name may '
        . 'carry the server name as a prefix, %sor read %s. '
        . 'Each gives the working order for its part, and this brief is one call inside the first.';

    /**
     * Said where the skill's name stands, for the copy this project has of it
     * (`D-SKL-086`).
     *
     * The same line stands once at initialize, before any task, and a session
     * read it there and worked four such skills anyway. This is the last moment
     * this server controls: the load itself is a call it cannot see.
     */
    public const SKILLS_STALE = 'Behind what this server publishes, in this project: %s. Run '
        . 'typo3-dev-companion update before loading %s, or say in any report which copy you read.';

    /**
     * The sweep a change must get, said in the brief that classified it
     * (`D-GUI-013`).
     *
     * It is step 5 of `skills/base.md`, and the paragraph before it exempts the
     * task that produces no change. So a session that walked the order on a 404
     * and then wrote four PHP files has read the step and taken the exemption.
     * What stands here is the obligation, its axes and the condition that skips
     * it (`D-GUI-025`); the step's reasons stay where they are.
     */
    public const DEPRECATION_SWEEP = 'Sweep the deprecations before writing: typo3_changelog_lookup with '
        . 'type "deprecation" and the query omitted, %s. Only a change touching no TYPO3 API skips it, a CI '
        . 'file being the shape of one, and how small the diff is decides nothing. One call per tag: the ext: '
        . 'tag of each system extension this package calls into, and TCA, Fluid, Backend or Frontend for the '
        . 'kinds of file it ships. Every call also returns the tags that major has, so the second '
        . 'onwards is read off the first.';

    /**
     * The ext: tags the paths name, said beside the sweep (`D-GUI-013`).
     *
     * A session wrote a fixture below typo3/sysext/form/ and learned from an
     * error log what the sweep with ext:form would have said.
     *
     * @param list<string> $paths
     */
    private static function sweepTagsOf(array $paths): string
    {
        $tags = [];
        foreach ($paths as $path) {
            if (preg_match('#(?:^|/)typo3/sysext/([a-z0-9_]+)/#', $path, $match) === 1) {
                $tags['ext:' . $match[1]] = true;
            }
        }

        return $tags === [] ? '' : ' Tags the paths name: ' . implode(', ', array_keys($tags)) . '.';
    }

    /**
     * The page that writes this kind of work up, said in the same place
     * (`D-GUI-012`).
     *
     * The pointer arrives with the work instead of before it, where the `guides`
     * key of `typo3_project_describe` names the corpus once a session. Named as
     * the call rather than as the `typo3://guides` address, because a client
     * that lists no resources cannot act on an address (`D-ANS-061`).
     */
    public const GUIDES_OWNING = 'Written up in the pages below, each one typo3_rule_lookup call with that '
        . 'documentId, no resource list needed — the procedure for this kind of work, which this brief does not '
        . 'repeat. Read the one whose sentence names the work you are about to do:';

    /**
     * What a review brief asks of the surfaces it lists (`D-SKL-103`).
     *
     * It is in the data beside the list, because Claude Code gives the
     * model that half alone (`D-EVI-011`, `R-ANS-002`). The list goes into the
     * reply in every case: a client whose task tool is deferred never loads it.
     * The report contains the lookups, because a field the session reads is not a
     * step it takes.
     */
    public const SURFACES_OWED = 'Surfaces: write this list into your reply now, one line per surface with the '
        . 'lookup its entry names, before any other lookup or read. A client with a task or todo list takes the '
        . 'items there too. It is the floor of the work list, and the coverage the report closes on: mark every '
        . 'entry ' . self::SURFACE_STATUSES . ', and drop none. A subsystem the checkout ships that no entry names '
        . 'gets a row of its own. Make each lookup before you judge its surface. An assessed row cites that call, '
        . 'and a surface without it is unassessed:';

    /** The call one surface entry needs, its task item's second half. */
    private const SURFACE_LOOKUP = 'typo3_hint_lookup with the paths the checkout has for %s, or with ids %s where '
        . 'its files have no path to name. They are about: %s. Where the checkout ships nothing for it, the surface '
        . 'is not applicable and needs no lookup';

    /** The call one omitted hint needs. */
    private const OMITTED_LOOKUP = 'typo3_hint_lookup with id "%s"';

    /**
     * The words a surface's status takes, the same list the **Status** cell of
     * `typo3-extension-health`'s report gives.
     */
    public const SURFACE_STATUSES = 'assessed, unassessed, not requested or not applicable';

    /**
     * What a review must check on a declared major above the installed one
     * (`D-SKL-108`).
     *
     * The sweep's exemption covers what a package will have to stop calling.
     * This is what already fails on a major the package declares, and no read of
     * the installed core shows it.
     */
    public const BREAKING_ABOVE_INSTALLED = 'This repository declares TYPO3 %1$s, which the installation does '
        . 'not run, and the deprecation sweep\'s exemption does not cover it. Due before the reading: '
        . 'typo3_changelog_lookup with type "breaking", the query omitted, limit raised and paths naming the '
        . 'package\'s PHP directories, once with version %2$s. Compare each entry with the files its touches '
        . 'names, and ask one you doubt under its own name. A check that runs on the installed major clears '
        . 'none of these entries. Read each file an entry\'s touches names, or report the entry under Open.';

    /**
     * The change type of a task that changes nothing, and the id of the intent
     * that recognizes one described rather than classified. They are the same
     * word because a caller states one or writes the other.
     */
    private const AUDIT = 'audit';

    /**
     * The other change type that writes no file, and the intent it reaches.
     *
     * The two differ because the intent stands beside `installation-setup` and
     * `installation-upgrade` as the third thing somebody does to an
     * installation. It is not what a caller states about the work
     * (`D-GUI-008`).
     */
    private const OPERATIONS = 'operations';
    private const OPERATIONS_INTENT = 'installation-operations';

    /**
     * The third change type that writes no file, and the intent it is the id of.
     *
     * It exists because a session on the triage of a core report picked
     * `audit`, the one documented as the type that writes no file. The answer
     * was what a review of a diff needs, and the session used none of it because
     * a triage produces no diff (`D-GUI-011`). So `audit` keeps its meaning.
     * What withholds the diff items is that neither intent matches the other's
     * words, rather than a rule about which items apply.
     */
    private const TRIAGE = 'triage';

    /**
     * The fourth, and the id of the intent it reaches (`D-SKL-065`).
     *
     * A defect reported by its symptom, where the request is the file and the
     * cause and no change is due yet. It is the shape with the worst answer of
     * the four, measured on 2026-08-19. A content element that renders wrong
     * got the workflow to add one. A page that answers with an error matched
     * nothing at all and came back with the steps a patch needs. The value
     * exists for the same reason `triage` does. A caller who classifies rather
     * than describes reaches for the one documented as the type that writes no
     * file. `audit` is what they picked last time (`D-GUI-011`).
     */
    private const DIAGNOSIS = 'diagnosis';

    /**
     * A question about TYPO3 that changes nothing, such as an overview of the
     * breaking changes of a major. It got the patch workflow and five checks
     * (`D-GUI-057`).
     */
    private const QUESTION = 'question';

    /**
     * The intent that recognizes the caller's own act, the change they write,
     * and the one that ends every shape above where a brief contains it.
     *
     * It is the discriminator `D-SKL-039` had no word for. A review names the
     * change it is about, and the words of that change are the words of its
     * author. "And fix it" is the caller's own word on what they will do.
     */
    private const PATCH = 'patch';

    /**
     * The intents that build one kind of thing. In a review of code that names
     * no change, the word for one of them is a subject (`D-GUI-043`).
     */
    private const BUILDS = [
        'backend-module', 'backend-ui', 'icons', 'labels', 'content-element', 'tca-field', 'sitepackage',
        'site-setting', 'site-language', 'event-listener', 'asset-build', 'distribution-content', 'content-relaunch',
    ];

    /** The first next call where the brief names a skill (`D-GUI-044`). */
    private const SKILL_FIRST = 'typo3_skill_lookup with id "%s", before anything else below, unless your skill list '
        . 'has it — it gives the working order for this task, and this brief is one call inside it';

    /** The condition of a build intent a review demoted. */
    private const BUILD_IN_A_REVIEW = 'Only where the review turns into building this. Here the word names a '
        . 'subject to look at.';

    /** Words that name a change under review rather than a body of code. */
    private const CHANGE_WORDS = ['patch', 'pull request', 'merge request', 'diff', 'commit', 'gerrit', 'branch'];

    /**
     * The intent a stated change type names, where it names one.
     *
     * A caller states the type instead of a description of the work, and the
     * four that write no file are only reachable that way. So the route is real
     * and what it may not be is a word appended to the task text. That made
     * every intent with the type as a needle a strong match. `cleanup` names
     * two different pieces of work. A mechanical patch, which is what the enum
     * value means and what the arm below answers. And a whole repository put
     * right, which is the intent (`D-GUI-027`). `bugfix`, `feature` and
     * `cleanup` name no intent: what those tasks are about is the sentence.
     *
     * @var array<string, string>
     */
    private const CHANGE_TYPE_INTENT = [
        self::AUDIT => self::AUDIT,
        self::TRIAGE => self::TRIAGE,
        self::OPERATIONS => self::OPERATIONS_INTENT,
        self::DIAGNOSIS => self::DIAGNOSIS,
        'deprecation' => 'deprecation',
        'documentation' => 'documentation',
        'test' => 'tests',
    ];

    /** @var array<string, array<int, string>> */
    private const CHANGE_TYPE_CHECKLIST = [
        'bugfix' => [
            'Reproduce the bug first, ideally with a failing test that the fix turns green.',
            // The checkout a caller works in is regularly the one branch, so
            // this asked for a read nobody could make. A session answered it
            // from typo3_commit_message_guide instead and said so
            // (`D-GUI-023`). That tool states which lines take the change and
            // who decides about an older one. Which of them have the
            // defect is still the caller's read, on whatever branches they
            // have.
            'Settle which release branches the fix goes to with typo3_commit_message_guide, which names the '
                . 'lines a change of this type takes and says when the developer decides about an older one. Whether the '
                . 'defect is on them is your reading, and a checkout containing one branch cannot make it.',
            // The obligation the core's own conventions file leaves at
            // "user-facing changes need an entry". A session on a bugfix
            // answered it with a guess and said so (`D-AUD-014`). The directory
            // is here for the same reason and is the second half of
            // `D-KNW-132`. The four types and the boundary against Breaking
            // stay the page's.
            'A bugfix needs a changelog entry only where it changes what an installation renders, is configured '
                . 'by, or has documented, and then it is an Important below typo3/sysext/core/Documentation/'
                . 'Changelog/. Write it into the <lts>.x directory of the oldest branch the Releases: trailer '
                . 'names, and into both .x directories where two maintained lines take the change. The whole '
                . 'rule is one typo3_rule_lookup call with documentId "core/contribution/changelog".',
        ],
        'feature' => [
            // A session built its own table for what georgringer/news does,
            // and nothing in its brief asked (`D-ANS-193`).
            'Before the first file, search the published extensions for this feature with typo3_ter_lookup and '
                . 'query, and weigh the best match against your own build with typo3_hint_lookup and '
                . 'id="extension-reuse".',
            'Add a changelog feature file under typo3/sysext/core/Documentation/Changelog/ for public API additions.',
            'Cover the new behaviour with functional tests, not only unit tests.',
        ],
        'cleanup' => ['Keep the cleanup mechanical; avoid mixing behavioural changes into the same patch.'],
        'test' => ['Confirm the test fails without the fix and passes with it; avoid asserting on incidental output.'],
        'documentation' => ['Run ./Build/Scripts/runTests.sh -s checkRst to validate ReST syntax.'],
        // The one type whose rules stand elsewhere. It names the `deprecation`
        // intent above, which already gives them to the caller who describes
        // the work instead of classifies it. A block here would print every one
        // of those items a second time.
        'deprecation' => [],
        // The type that changes nothing. What a review needs is the audit
        // intent's, for the same reason. What it does not need is the checklist
        // this one never joins, see answer().
        self::AUDIT => [],
        // The other one. What the operation of an installation needs is the
        // intent's, which this value names above. What it does not need is the
        // skeleton of a review, see answer().
        self::OPERATIONS => [],
        // The third, and the same arrangement. The triage intent states what a
        // triage needs, and this value is how a caller reaches it by a
        // classification rather than a description.
        self::TRIAGE => [],
        // The fourth, and the same arrangement again. What the search for a
        // cause needs is the diagnosis intent's. This value is how a caller
        // reaches it by a classification rather than a description.
        self::DIAGNOSIS => [],
        'unknown' => [],
    ];

    /** Extra domain signal that the change type itself gives. */
    private const CHANGE_TYPE_TERMS = [
        'documentation' => 'documentation changelog rst',
        'test' => 'unit test functional test',
        'feature' => 'changelog',
        'deprecation' => 'deprecation changelog rst deprecated api',
        'bugfix' => '',
        'cleanup' => '',
        self::AUDIT => '',
        // Empty, and measured rather than assumed. The terms here reach
        // Domains::detect() for this brief alone, while Hints::find() matches
        // the hints from the paths and the task text. `frontend build
        // sitepackage`, the vocabulary of a request for an asset build, left
        // the four hints of `feedback/2026-08-03-154508` identical. It moved
        // the brief to buildCss, lintScss and the component lookup, which is
        // what writes backend markup rather than what boots an installation.
        self::OPERATIONS => '',
        self::TRIAGE => '',
        self::DIAGNOSIS => '',
        'unknown' => '',
    ];

    /**
     * The tool that answers a matched subject from the installation instead of
     * from memory. Sessions invent or misregister these in bulk when nobody
     * points at them, and they fail at runtime rather than at build time.
     *
     * @var array<string, string>
     */
    private const HINT_TOOLS = [
        'backend-modules' => 'typo3_backend_module_lookup, to compare the declaration with modules registered '
            . 'by the active installation',
        'language-files' => 'typo3_label_lookup with the XLF resource used at the consuming code, while writing '
            . 'labels: a matching label elsewhere in the installation is not reusable in that context',
        'icon-usage' => 'typo3_icon_lookup, before writing an icon identifier: an unknown one renders an empty box',
    ];

    public static function name(): string
    {
        return 'typo3_task_guide';
    }

    public static function title(): string
    {
        return 'Compose a task checklist';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        return [Source::Knowledge];
    }

    public static function description(): string
    {
        return 'Answers what one change needs, which a repository\'s own conventions file cannot. That file states its rules once for every task. This narrows them to the kind of change, the paths and the TYPO3 majors in front of you. It goes down to whether this fix needs a changelog entry. Where such a rule stays general it names the call that settles it, the branches a Releases: trailer takes among them. The answer is a task checklist with the hints and core checks that match. Not only for work that ends in a patch. Whether an open bug report is still true is changeType "triage", and a review of a body of code is "audit". An audit of a project or an extension comes back with the surfaces to write down before the first read. A boot of an installation is "operations", and the cause of a defect before anybody changes it is "diagnosis". All four get a brief of their own rather than the steps a patch needs. Built from bundled conventions only: it does not read your checkout, so it also names what you have to establish there yourself. It routes to the lookups that fit the task. It names the task skill that covers the work where a published one does. It names the guide that writes the work up where this server has one. The hints for a set of paths without the checklist around them are typo3_hint_lookup, and a procedure read whole is typo3_rule_lookup. Work that reads as a project or third-party extension gets what transfers only. The answer leaves out the core checks, checklist items and steps that name something only the core repository has.';
    }

    /**
     * What a caller can state its repository as: `repository` in the schema.
     *
     * Six of fourteen recorded sessions outside any repository called before
     * they knew a path. Each got the core's checks for an extension or a
     * project, although each knew which of the three it sat in.
     */
    private const REPOSITORIES = [Scope::Core, Scope::Project, Scope::Extension];

    public static function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'task' => ['type' => 'string', 'minLength' => 1, 'description' => 'Short description of the TYPO3 core task, in English.'],
                'paths' => ['type' => 'array', 'items' => ['type' => 'string'], 'default' => [], 'description' => 'The files the task is about, as they are in the repository they belong to. Pass them where the work touches more than one place. The answer places each on its own, so a core path and an extension path in one call get two verdicts. An extension key counts as a path. A subsystem with no path to name belongs in task, because the answer reads every entry here as a file.'],
                'repository' => ['type' => 'string', 'enum' => ['core', 'project', 'extension'], 'description' => 'The kind of repository the work is in: the TYPO3 core, the site repository around an installation, or a package. Pass it where the call names no path yet. A path and the repository this server started in decide before it. Without any of the three, the answer is the one for the core.'],
                'targetVersion' => ['type' => 'string', 'description' => 'The TYPO3 version this task is for, for example "13.4" or "14". The answer leaves out conventions that are not true there, those the repository needs for another major it declares included. Defaults to every major this repository declares typo3/cms-core for, or to the installation this server started in where there is no declaration. Or pass the typo3/cms-core constraint of the package\'s composer.json as written, for example "^13.4 || ^14.3", to be answered for every major it admits.'],
                'changeType' => ['type' => 'string', 'enum' => ['bugfix', 'feature', 'cleanup', 'test', 'documentation', 'deprecation', self::AUDIT, self::TRIAGE, self::OPERATIONS, self::DIAGNOSIS, 'unknown'], 'default' => 'unknown', 'description' => 'What kind of change the task is. Four of them write no file and get a brief of their own instead of the steps a patch needs. audit asks for what a review of a body of code needs. triage asks for what a decision on an open bug report needs. That is whether it still happens, what a previous attempt cost, and what a maintainer needs before it can move. operations asks for what a run of an installation needs. That is the boot of the environment a repository declares, the import of its data and the build of its assets. diagnosis asks for what the search for the cause of a reported defect needs, before anybody has agreed what to change. A review of a report against code, a review of a diff and the reason something is broken are three briefs and not one. A task that describes any of the four gets that shape without the type stated. A question that changes nothing, such as a summary of what a version changed, gets a brief of its own from its words: no skill, no check, and the lookups that answer it.'],
            ],
            'required' => ['task'],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::object([
            'task' => Schema::string(),
            'paths' => Schema::listOf(Schema::string(), 'The paths this brief is for. Empty where the call named none.'),
            'scopes' => Schema::scopes('Which kind of work each path is. Where every path is outside the core, the whole brief leaves out the core checks, the core-only checklist items and the submission route.'),
            'changeType' => Schema::string(),
            'targetVersion' => Schema::nullable(['type' => 'integer', 'description' => 'The TYPO3 major this repository runs — stated by the caller, or read from the installation. Null means no version filtered anything. Where the repository serves several majors, targetVersions is what the answer is true for.']),
            'targetVersions' => Schema::listOf(['type' => 'integer'], 'Every TYPO3 major the answer is true for. One entry is the ordinary case. Several mean this repository declares typo3/cms-core for more than one of them, so the answer keeps a statement that is true on any. Where two statements about the same subject differ, the difference is the constraint the code lives under rather than drift. Empty when no version filtered anything.'),
            'domains' => Schema::listOf(Schema::string()),
            'scope' => Schema::scope('Which kind of work the call as a whole reads as. Anything but core means the answer contains core conventions that may transfer, not a checklist for the task. Where the paths disagree, scopes is the answer and this is what the task text alone says.'),
            'intents' => Schema::listOf(Schema::object([
                'id' => Schema::string(),
                'title' => Schema::string(),
                'confidence' => ['type' => 'string', 'enum' => ['strong', 'weak'], 'description' => 'weak: a word named the subject and not the work, or the intent is core-only and nothing in the task says this is core work. Either way it applies only under its condition.'],
                'condition' => Schema::string('When a weakly matched intent applies. Empty for a strong match.'),
            ], ['id', 'title', 'confidence', 'condition']), 'The kinds of core work recognized in the task text.'),
            'staleSkills' => Schema::listOf(Schema::string(), 'Which of the skills above this project contains an older copy of, read from what stands published there against what this server writes now. Empty where every named copy is current, where this server never installed into this project, and where skills names none. So it is a subset of skills and never a statement that one is missing. What to do about it is one command, typo3-dev-companion update, and what it costs is a change to the caller\'s own checkout.'),
            'skills' => Schema::listOf(Schema::string(), 'The task skills that cover the recognized work, named so that a caller who reached this server without one can load it. This server cannot see whether your project contains a copy, so skillsOwed names the skill:// resource it serves each one at as well. A review, a triage, a boot and a diagnosis name only the workflows that change nothing either. intents still recognizes the kind of change under review, and the workflow that writes one is not the one you are in. Empty means no published skill covers what the brief recognized, which is not a statement that the work has no workflow.'),
            'skillsOwed' => Schema::string('What the caller does with skills, stated beside them: load them, and in which order. Empty where skills is, except in a diagnosis, where it says why no skill is responsible for the work.'),
            'staleSkillsOwed' => Schema::string('What the caller does with staleSkills, stated beside them: the command that updates them, or which copy a report names. Empty where staleSkills is.'),
            'guides' => Schema::listOf(Schema::guideReference(), 'The whole procedures that write this work up or that it needs. They are the corpus typo3_project_describe lists at orientation and this server serves as typo3://guides resources. Needs is the second half and the one a task text never asks for. A change that ends in a backend UI needs the browser check whether or not it says so. Named rather than quoted: a brief is one call inside a procedure, and the page is one typo3_rule_lookup call by documentId. Empty means no page here writes up what the brief recognized. It does not say that none of them is worth a read; the whole list is in that orientation call.'),
            'surfaces' => Schema::listOf(Schema::object([
                'surface' => Schema::string(),
                'hints' => Schema::listOf(Schema::string(), 'The hint ids typo3_hint_lookup answers this surface by where the checkout has no paths for it.'),
                'lookup' => Schema::string('The call this surface needs before anybody judges it, for the task item that names the surface.'),
            ], ['surface', 'hints', 'lookup']), 'The surfaces a review of a project or an extension writes into its reply before the first read, and closes on with each marked ' . self::SURFACE_STATUSES . '. Empty for every other brief, and for a review of the core, whose skill lists surfaces of its own.'),
            'surfacesOwed' => Schema::string('What the caller does with surfaces, stated beside them. Empty where surfaces is.'),
            'hints' => Schema::listOf(Schema::hintRecord(), 'What typo3_hint_lookup answers for these paths, quoted whole here, except in a review, a triage or a diagnosis, which quotes the first statements and counts the rest in statementsLeft — the strongest few per group of paths, not everything it is true on them. A brief that writes and got paths quotes a hint that a path, an intent or most words of the task reached, and names the others in omittedHints. The hint a recognized kind of work names first opens the list, fetched by id where the paths do not reach it. A hint that declares a different kind of repository from the paths given ranks below the ones that bind them. A rule taken from one of these belongs to that lookup. So a report that cites it names typo3_hint_lookup, and a caller who needs more of the subject calls it directly. omittedHints names what the brief left out.'),
            'hintsOwed' => Schema::string('Whose the hints are, and whether typo3_hint_lookup contains more of them for these paths or nothing more. Where no hint matched, the call to make once the paths are known.'),
            'omittedHints' => Schema::listOf(Schema::object([
                ...Schema::hintReference()['properties'],
                'lookup' => Schema::string('The call this hint still needs, one per id.'),
                'owed' => ['type' => 'boolean', 'description' => 'Whether the call is due. False for a hint only words of the task reached, neither a path nor a confirmed intent. A brief that writes and got no paths marks every hint true. Call a false one only where the task or the checkout has its subject.'],
            ], ['id', 'title', 'category', 'lookup', 'owed']), 'What typo3_hint_lookup also returns for these paths and this brief did not name, named rather than counted. A hint declared for another kind of repository is here for that reason rather than for a weak match. Empty means what hints contains is everything that matched. A subject listed here and not in hints is one the brief did not reach. It is the gap the pointer to that lookup stands for.'),
            'omittedHintsOwed' => Schema::string('What the caller does with omittedHints, stated beside them: the lookup of each entry. Empty where omittedHints is.'),
            'rules' => Schema::listOf(Schema::knowledgeMatch(), 'Rule sections that apply to this task.'),
            'checks' => Schema::listOf(Schema::string(), 'Commands to run, ready to execute from the core root. They '
                . 'are the base suites of the domains above, which run whatever the task turns out to be, plus the '
                . 'ones the recognized work names. This is the list to run. testSuites narrows the same corpus a '
                . 'second way, and a suite named there and not here is one to decide about.'),
            'checksOwed' => Schema::string('Where the work is outside the core and checks is empty for that reason, what to verify with instead. Empty inside the core.'),
            'conditionalChecks' => Schema::listOf(Schema::object([
                'title' => Schema::string(),
                'condition' => Schema::string(),
                'checks' => Schema::listOf(Schema::string()),
            ], ['title', 'condition', 'checks']), 'Checks that only apply if the task really is the kind of work a weakly matched intent suggests.'),
            'testSuites' => Schema::listOf(Schema::testSuiteRecord(), sprintf(
                'The suites of those same domains that rank strongest against the task text, %d at most. A selection '
                . 'to pick a targeted run from rather than a list to run. What the task needs in any case is checks '
                . 'above, and neither list contains the other. typo3_test_run_guide called with these paths returns the '
                . 'whole list these come out of.',
                self::SUITES_PER_BRIEF,
            )),
            'beforeYouRun' => Schema::string('What a suite can take with it, and what to do before you start one. '
                . 'Present where testSuites is, because this is the answer that gives the command; empty '
                . 'where no suite matched. typo3_test_run_guide states the same sentence.'),
            'checklist' => Schema::listOf(Schema::string()),
            'checkoutDiscovery' => Schema::listOf(Schema::object([
                'establish' => Schema::string(),
                'how' => Schema::string(),
            ], ['establish', 'how']), 'What this server cannot see and the agent has to establish itself.'),
            'nextTools' => Schema::listOf(Schema::nextTool()),
        ], ['task', 'changeType', 'domains', 'skills', 'skillsOwed', 'staleSkills', 'staleSkillsOwed', 'guides', 'surfaces', 'surfacesOwed', 'hints', 'hintsOwed', 'omittedHints', 'omittedHintsOwed', 'checks', 'checksOwed', 'checklist', 'beforeYouRun', 'nextTools']);
    }

    public static function answer(array $args): ToolResult
    {
        $task = (string) ($args['task'] ?? '');
        $changeType = (string) ($args['changeType'] ?? 'unknown');

        $paths = array_values(array_filter(array_map(
            static fn(mixed $path): string => trim((string) $path),
            $args['paths'] ?? [],
        )));
        $domains = Domains::detect($paths, $task . ' ' . (self::CHANGE_TYPE_TERMS[$changeType] ?? ''));

        // Several of the conventions below, the changelog, the Gerrit workflow,
        // the runTests.sh suites, do not exist outside the core. A checklist of
        // them for a project extension is worse than a line that says the
        // question is outside what this server knows. The decision is per path,
        // because a call is not one piece of work, and the brief states it once
        // for what every path shares. The checklist, the checks and the
        // discovery steps drop out where nothing in the call is core work. The
        // notice names the paths they are not for where something is
        // (D-SCO-009).
        $stated = Scope::tryFrom((string) ($args['repository'] ?? ''));
        $stated = in_array($stated, self::REPOSITORIES, true) ? $stated : null;
        $scopes = Scope::ofEach($paths, $task, $stated);
        $groups = Scope::groups($paths, $scopes, $task, $stated);
        $outside = Scope::pathsOf($scopes, Scope::Project, Scope::Extension);
        // One group is the ordinary call, and its scope is the call's. Where
        // the paths disagree there is no one answer, so the whole-call verdict
        // falls back to what the task text says on its own. A group that placed
        // nothing is not that disagreement and does not veto the placement
        // either. It takes the one the rest of the call has (`D-SCO-016`).
        $placed = Scope::placed($groups);
        $scope = count($placed) === 1 ? $placed[0]['scope'] : Scope::of('', $task, $stated);
        $outsideCore = Scope::everyPlacedPathIsOutsideTheCore($groups);

        // A caller who states the core states core work, where nothing in
        // the call placed it elsewhere (`D-SCO-020`).
        $coreWork = Scope::isCoreWork($paths, $task) || ($stated === Scope::Core && $scope === Scope::Core);
        $statedIntent = self::CHANGE_TYPE_INTENT[$changeType] ?? '';
        $statedIntents = $statedIntent === '' ? [] : [$statedIntent];
        $intents = TaskIntents::limitedToPaths(
            TaskIntents::scoped(TaskIntents::detect($task, $statedIntents), $scope, $coreWork),
            $paths,
            $statedIntents,
        );
        // A stated change type is the caller's own classification and it keeps
        // the skeleton. "Review the patch that deprecates X" is author's work
        // in the reviewer's words. A brief that answered it as a review would
        // leave out the steps that patch needs. The same is true for the boot half
        // of "fix the post-start hook so the import runs". What the words add
        // stays, because the other caller is real too. That one states the type
        // of the patch under review rather than of their own work. An appendix
        // is what costs neither of them a step (`D-GUI-009`).
        $stated = !in_array($changeType, [self::AUDIT, self::TRIAGE, self::OPERATIONS, self::DIAGNOSIS, 'unknown'], true);
        $confirmed = TaskIntents::confirmed($intents);
        $confirmedIds = array_column($confirmed, 'id');
        // A task may read and then write, and "find an old Forge issue and fix
        // it" is the shape two sessions asked for. Where the words name the
        // caller's own change, the skeleton is the patch's and the read half
        // arrives as its intent's own items beside it. One brief, with what the
        // change needs (`D-SKL-081`). A stated change type says the same thing
        // by classification and already does this.
        $writes = in_array(self::PATCH, $confirmedIds, true);
        $reading = !$stated && !$writes;
        $triages = $reading && in_array(self::TRIAGE, $confirmedIds, true);
        // A triage comes before a review, because a task that reads as both is
        // the one behind this. "Review this old bug report" reviews a report
        // and not a diff, and the review arm is the answer that was wrong.
        $reviews = $reading && !$triages && in_array(self::AUDIT, $confirmedIds, true);
        $operates = $reading && in_array(self::OPERATIONS_INTENT, $confirmedIds, true);
        // Last of the four, so a task that reads as a boot and as a diagnosis
        // is a boot. The boot is what makes the cause readable, and the
        // diagnosis intent's own items arrive in that brief anyway.
        $diagnoses = $reading && !$operates && in_array(self::DIAGNOSIS, $confirmedIds, true);
        // After the four, because each of them is work on a checkout and a
        // question is not.
        $questions = $reading && !$triages && !$reviews && !$operates && !$diagnoses
            && in_array(self::QUESTION, $confirmedIds, true);
        $changesNothing = $reviews || $triages || $operates || $diagnoses || $questions;
        // The three that judge code rather than boot it. Their hints are a map
        // of what to look at, not rules a change has to meet (`D-GUI-041`).
        $judges = $reviews || $triages || $diagnoses;
        // In a review of code that names no change under review, a word for
        // something one builds names a subject to look at, not work to do. A
        // security audit listed "ViewHelpers, TypoScript, TCA" and got six
        // checklist items about adding a field (`D-GUI-043`).
        if ($reviews && !self::namesAChange($task, $confirmedIds)) {
            $intents = array_map(
                static fn(array $intent): array => in_array($intent['id'], self::BUILDS, true) && !in_array($intent['id'], $statedIntents, true)
                    ? [...$intent, 'confidence' => 'weak', 'condition' => self::BUILD_IN_A_REVIEW]
                    : $intent,
                $intents,
            );
            $confirmed = TaskIntents::confirmed($intents);
            $confirmedIds = array_column($confirmed, 'id');
        }
        // Both halves recognized, which is what makes the two names an order
        // rather than a choice between them.
        // A stated change type that writes is the caller's own work, and in the
        // core it keeps the patch workflow first beside a review it also names.
        // "Finish and review a core bugfix patch" lost it to the review (`D-GUI-044`).
        $writes = $writes || ($stated && $changeType !== 'unknown');
        $spansBoth = $writes && array_intersect(
            [self::TRIAGE, self::AUDIT, self::OPERATIONS_INTENT, self::DIAGNOSIS],
            $confirmedIds,
        ) !== [];
        $conditional = array_values(array_filter(
            $intents,
            static fn(array $intent): bool => !in_array($intent, $confirmed, true)
        ));
        // The weak intents whose items stay, under their guard. A boot can
        // include the setup steps (`D-GUI-040`), and a core-only intent asks
        // for evidence rather than silence (`D-SCO-002`). Every other brief
        // names a weak intent in one line (`D-GUI-054`).
        $guarded = $judges ? [] : array_values(array_filter(
            $conditional,
            static fn(array $intent): bool => $operates || $intent['scope'] !== null,
        ));
        // The core's own skills own the work only where nothing in the call is
        // outside it. A path in an extension settles the side, and the word
        // "core" in a task text about a sitepackage does not. A brief that
        // changes nothing routes only the workflows that change nothing either.
        // The words of the change under review name what it is about, not what
        // the caller does (`D-SKL-039`).
        $skills = TaskIntents::skills($confirmed, $coreWork && !$outsideCore, $changesNothing, $writes);
        $guides = self::guideRecords(TaskIntents::guides($confirmed, $coreWork && !$outsideCore, $changesNothing));
        // The core's review has a checklist of other surfaces, so only the
        // side `typo3-extension-health` covers gets these.
        $surfaces = [];
        if ($reviews && !($coreWork && !$outsideCore)) {
            foreach ($confirmed as $intent) {
                if ($intent['id'] === self::AUDIT) {
                    $surfaces = array_map(static fn(array $surface): array => [
                        ...$surface,
                        // With the titles, so a session can tell a surface it
                        // has no files for before it fetches the hints. One
                        // fetched 29 by id and used about nine (`D-SKL-116`).
                        'lookup' => sprintf(
                            self::SURFACE_LOOKUP,
                            $surface['surface'],
                            json_encode($surface['hints'], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                            implode('; ', array_map(
                                static fn(string $id): string => $id . ' ' . (string) (Hints::byId($id)['title'] ?? ''),
                                $surface['hints'],
                            )),
                        ),
                    ], $intent['surfaces']);
                }
            }
        }

        $stated = isset($args['targetVersion']) ? (string) $args['targetVersion'] : null;
        $target = Versions::target($stated);
        $targets = Versions::targets($stated);
        // Matched per group, because a hint matched for a core path and one
        // matched for an extension path are answers to different questions.
        // Matched at the lookup's own ceiling and cut here rather than there.
        // The tier below decides which hints a brief names. Applied to a
        // slice already taken it would only reorder what it was meant to
        // choose. The same list is what the brief names as left rather than
        // counts (R-GUI-012), so the pointer names what that tool returns for
        // these paths.
        $found = [];
        $listed = [];
        $leads = self::leadHintIds($confirmed);
        // A review the task focuses on security reads the hints of that
        // surface whole and first. They are the rules each finding is checked
        // against, not a map of where to look (`D-GUI-055`).
        $focus = $reviews && preg_match('/\bsecurity\b/i', $task) === 1 ? self::surfaceHints($confirmed, 'Security') : [];
        $leads = array_values(array_unique([...$focus, ...$leads]));
        $quoted = [];
        // The listed hints a path or an intent of this brief reached. The rest
        // matched words of the task alone.
        $named = self::namedHintIds([...$confirmed, ...$guarded]);
        $owing = array_fill_keys([...$leads, ...$named], true);
        foreach ($groups as $group) {
            $matched = Hints::find($group['paths'], $task, HintLookup::MAX_HINTS, null, $targets);
            $groupLeads = array_diff($leads, $quoted);
            $ranked = self::bindingFirst(
                self::oneForEachPath(self::leadsFirst($matched['matchedHints'], $groupLeads, $targets), $groupLeads),
                $group['scope'],
            );
            foreach ($ranked as $hint) {
                $listed[(string) $hint['id']] ??= [
                    'id' => (string) $hint['id'],
                    'title' => (string) $hint['title'],
                    'category' => (string) $hint['category'],
                ];
                if (($hint['matchedOn']['paths'] ?? []) !== []) {
                    $owing[(string) $hint['id']] = true;
                }
            }
            // A hint for the core stays named, not quoted, in a call outside it.
            // Ranked last, it still filled a free place. A PHPStan setup for an
            // extension got the core's phpstan.neon rules whole (`D-GUI-039`).
            // The same holds the other way round. A core patch got the DDEV
            // setup of an extension's test suite quoted whole (`D-GUI-046`).
            $quotable = match (true) {
                $group['scope']->isOutsideTheCore() => array_values(array_filter(
                    $ranked,
                    static fn(array $hint): bool => ($hint['scope'] ?? null) !== Scope::Core,
                )),
                $group['scope'] === Scope::Core => array_values(array_filter(
                    $ranked,
                    static fn(array $hint): bool => !(($hint['scope'] ?? null) instanceof Scope
                        && $hint['scope']->isOutsideTheCore()),
                )),
                default => $ranked,
            };
            // And a hint another group already quotes is not quoted again. An
            // audit of a project and its sitepackage got the same upgrade hint
            // twice, once per group.
            $quotable = array_values(array_filter(
                $quotable,
                static fn(array $hint): bool => !in_array((string) $hint['id'], $quoted, true),
            ));
            // With paths, a brief that writes names a hint that a few words
            // alone reached and quotes the others. It quotes them all where no
            // other is left (`D-GUI-061`).
            if (!$judges && $group['paths'] !== []) {
                $reached = array_values(array_filter(
                    $quotable,
                    static fn(array $hint): bool => isset($owing[(string) $hint['id']])
                        || ($hint['matchedOn']['coverage'] ?? 0) >= self::WORDS_THAT_REACH,
                ));
                $quotable = $reached === [] ? $quotable : $reached;
            }
            $matched['matchedHints'] = array_map(
                static fn(array $hint): array => in_array($hint['id'], $focus, true) ? [...$hint, 'whole' => true] : $hint,
                array_slice($quotable, 0, self::HINTS_PER_GROUP),
            );
            $quoted = [...$quoted, ...array_column($matched['matchedHints'], 'id')];
            $found[] = ['scope' => $group['scope'], 'paths' => $group['paths'], 'result' => $matched];
        }
        $hints = MatchedHints::merged($found);
        // Per call rather than per group: a hint the brief quotes for one group
        // of paths is in the answer, whichever group left it.
        // And the hints the brief's own intents name by id, which the paths may
        // not reach at all. The list is the one base.md says the caller still
        // has to call, so a hint named and in neither list is one nobody asks for
        // (`D-GUI-033`).
        // A brief leaves the checklist of a weak intent out (`D-GUI-040`,
        // `D-GUI-054`), so the hints that checklist names are not owed either.
        // An audit of a sitepackage was told twenty ids were still due, forms
        // and site search among them, from a weak sitepackage match.
        foreach ($named as $id) {
            $hint = Hints::byId($id, $targets);
            if ($hint !== null) {
                $listed[$id] ??= ['id' => $id, 'title' => (string) $hint['title'], 'category' => (string) $hint['category']];
            }
        }
        $omitted = array_map(
            static fn(array $hint): array => [
                ...$hint,
                'lookup' => sprintf(self::OMITTED_LOOKUP, $hint['id']),
                'owed' => (!$judges && $paths === []) || isset($owing[$hint['id']]),
            ],
            array_values(array_diff_key($listed, array_flip(array_column($hints['matchedHints'], 'id')))),
        );
        $testHints = array_slice(TestSuiteHints::find($task, $domains, $target), 0, self::SUITES_PER_BRIEF);

        $lines = [];
        $due = [];
        if ($outsideCore) {
            $due[] = 'Take what follows as conventions that may transfer, not as a checklist for this task.';
            $lines[] = Scope::OUTSIDE_CORE_NOTICE . ' ' . end($due) . ' typo3_server_scope states the boundary.';
            $lines[] = '';
        } elseif ($outside !== []) {
            $lines[] = Scope::outsideCoreAmong($outside)
                . ' The checks below, the changelog and the submission route belong to the core repository, so '
                . 'they are steps for the paths that are in it and for none of the others.';
            $lines[] = '';
        }
        // The checklist below is the one payload of this server that states a
        // process as the process. So where nothing placed the work it says so
        // first. The changelog and the Gerrit route are steps a caller in their
        // own repository cannot take at all.
        if ($scope === Scope::Uncertain) {
            $lines[] = $due[] = Scope::UNCERTAIN_NOTICE . ' Name a path the work touches, and this brief is '
                . 'composed for the repository it is in.';
            $lines[] = '';
        }
        // Said once, because the steps a caller expects and does not find are
        // the ones they search for a second time.
        if ($changesNothing) {
            $lines[] = $due[] = 'This is a brief for work that changes nothing, so what a patch needs — the deprecation '
                . 'sweep, the focused diff, the test coverage, the commit message — is left out below. Pass '
                . 'changeType where the task does change something.';
            $lines[] = '';
        }
        $installed = Instance::typo3Major();
        $above = $reviews && $installed !== null ? array_values(array_filter(
            Versions::declared(Project::coreConstraint()),
            static fn(int $major): bool => $major > $installed,
        )) : [];
        if ($above !== []) {
            $lines[] = $due[] = sprintf(
                self::BREAKING_ABOVE_INSTALLED,
                VersionScope::majorList($above),
                implode(' and once with version ', array_map(static fn(int $major): string => '"' . $major . '"', $above)),
            );
            $lines[] = '';
        }

        // Above the brief rather than under its `Hints:` heading. A caller
        // reads what is still due while they decide what to do, and a line
        // below a payload after they have decided (`D-ANS-146`).
        $owedHints = array_values(array_filter($omitted, static fn(array $hint): bool => $hint['owed']));
        $wordHints = array_values(array_filter($omitted, static fn(array $hint): bool => !$hint['owed']));
        $omittedHintsOwed = implode(' ', array_filter([
            $owedHints === [] ? '' : sprintf(self::HINTS_OMITTED, implode(', ', array_column($owedHints, 'id'))),
            $wordHints === [] ? '' : sprintf(self::HINTS_OMITTED_BY_WORDS, implode(', ', array_column($wordHints, 'id'))),
        ]));
        foreach ([[$owedHints, self::HINTS_OMITTED], [$wordHints, self::HINTS_OMITTED_BY_WORDS]] as [$part, $sentence]) {
            if ($part === []) {
                continue;
            }
            $lines[] = sprintf($sentence, implode(', ', array_column($part, 'id')));
            foreach ($part as $hint) {
                $lines[] = '- ' . $hint['lookup'] . ' — ' . $hint['title'];
            }
            $lines[] = '';
        }

        $lines = array_merge($lines, [
            'Task: ' . $task,
            'Change type: ' . $changeType,
            'Domains: ' . implode(', ', $domains),
        ]);
        // Named with the placement of each. The point of the pass is that the
        // caller can tell which half of the brief is about which of its files.
        // Also where there is one: the verdict on it is what filtered every
        // list below.
        if ($paths !== []) {
            $lines[] = "Paths:\n" . implode("\n", array_map(
                static fn(array $entry): string => '- ' . $entry['path']
                    . ($entry['scope'] === Scope::Core ? '' : ' (' . $entry['scope']->value . ')'),
                $scopes,
            ));
        }
        // Silent on the ordinary task, where one version is the whole question
        // and a line about it is noise. It speaks for the repository that
        // serves several majors. Whether the answer is true for all of them, or
        // narrows to one because the caller stated it.
        // And for the caller that stated one major to a server that read no
        // checkout, which is the one case where nothing else says what the
        // narrowed answer left out.
        if (count($targets) > 1 || VersionScope::severalDeclared() !== [] || ($stated !== null && Instance::describe() === null)) {
            $lines[] = VersionScope::line($targets, $stated);
        }
        if ($confirmed !== []) {
            $lines[] = 'Recognized as: ' . implode(', ', array_map(
                static fn(array $intent): string => (string) $intent['title'],
                $confirmed
            ));
        }
        // Three sessions read eighteen items of a weak match in one audit
        // brief (`D-GUI-040`), and three more read seven in a test brief
        // (`D-GUI-054`).
        foreach ($conditional as $intent) {
            $lines[] = 'Possibly also: ' . $intent['title'] . ', ' . $intent['condition'] . '. ' . match (true) {
                in_array($intent, $guarded, true) => 'Its checklist items are marked as conditional below and its checks are listed separately.',
                $judges => 'Its checklist is left out, because this work changes nothing. Call typo3_task_guide again if the work turns into it.',
                default => 'Its checklist is left out, because the task names it only weakly. Call typo3_task_guide again if the work turns into it.',
            };
        }
        // Above the payload rather than under it. A caller in the wrong
        // workflow is in it for the whole answer, and the line is worth nothing
        // once the read has started.
        $stale = Installer::behind(Instance::startedFrom() ?? '', $skills);
        $inOrder = $spansBoth && count($skills) > 1;
        $lookup = self::skillsInstalled() ? '' : ($inOrder
            ? 'or else call typo3_skill_lookup with each id, '
            : 'or else call typo3_skill_lookup with that id, ');
        $skillsOwed = $skills === [] ? '' : sprintf(
            $inOrder ? self::SKILLS_IN_ORDER : self::SKILLS_OWNING,
            implode(', ', $skills),
            $lookup,
            implode(' and ', array_map(
                static fn(string $skill): string => ResourceHandler::SKILL_PREFIX . $skill . '/SKILL.md',
                $skills,
            )),
        );
        // Each answer has base.md whole, and it is longer than most skills.
        if ($lookup !== '' && count($skills) > 1 && ExcludedTools::offers(SkillLookup::name())) {
            $skillsOwed .= ' Pass base=false to typo3_skill_lookup for each skill after the first: the first answer has base.md.';
        }
        $staleSkillsOwed = $stale === [] ? '' : sprintf(
            self::SKILLS_STALE,
            implode(', ', $stale),
            count($stale) === 1 ? 'it' : 'them',
        );
        if ($skills === [] && $diagnoses) {
            $skillsOwed = self::SKILLS_NONE_FOR_A_DIAGNOSIS . ($coreWork && !$outsideCore
                ? ''
                : ' ' . self::SKILLS_INSTALLATION_FOR_A_DIAGNOSIS);
        }
        if ($skillsOwed !== '') {
            $lines[] = $skillsOwed;
        }
        if ($stale !== []) {
            $lines[] = $staleSkillsOwed;
        }
        // Under the skill and above the payload for the same reason, and two
        // lines rather than one. The skill is a file in the caller's own
        // project and the guide is a page here. So a session that has neither
        // installed nor listed still gets the one it can reach.
        if ($guides !== []) {
            $lines[] = self::GUIDES_OWNING;
            foreach ($guides as $guide) {
                $lines[] = sprintf(
                    '- %s (%s) — %s. %s',
                    $guide['id'],
                    $guide['scope'],
                    $guide['title'],
                    $guide['when'],
                );
            }
        }

        if ($surfaces !== []) {
            $lines[] = '';
            $lines[] = self::SURFACES_OWED;
            foreach ($surfaces as $surface) {
                $lines[] = '- ' . $surface['surface'] . ' — ' . $surface['lookup'];
            }
        }

        $lines[] = '';
        $lines[] = 'Hints:';
        if ($hints['matchedHints'] !== []) {
            // Said above the blocks rather than under them. What it corrects is
            // a citation, and the citation happens while the reader is in the
            // block.
            // Which of the two follows is what the brief did, not a standing
            // disclaimer. A caller told there is more when there is not spends
            // the call the pointer promised on nothing.
            $hintsOwed = $paths === [] ? self::HINTS_WITHOUT_PATHS : self::HINTS_SOURCE . ' ' . ($omitted !== []
                ? sprintf(self::HINTS_TRUNCATED, self::HINTS_PER_GROUP)
                : self::HINTS_COMPLETE);
            $lines[] = $paths === [] ? self::HINTS_WITHOUT_PATHS : self::HINTS_SOURCE;
            if ($paths !== []) {
                $lines[] = $omitted !== [] ? sprintf(self::HINTS_TRUNCATED, self::HINTS_PER_GROUP) : self::HINTS_COMPLETE;
            }
            $lines[] = '';
            // One block per group, and the heading only where there is more
            // than one. The caller named two repositories, and which half of
            // the brief is about which path is half of the answer.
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
                    $judges ? self::STATEMENTS_PER_HINT_IN_A_REVIEW : null,
                );
            }
            $lines[] = implode("\n\n", $sectionTexts);
            $due = [...$due, ...MatchedHints::due($hints['matchedHints'], $target)];
        } else {
            $hintsOwed = 'No hint matched this task text. That means no convention was recognized, not that none '
                . 'applies: call typo3_hint_lookup again with the concrete file paths once they are known.';
            $lines[] = '- ' . $hintsOwed;
        }

        // Only the confirmed intents may state a rule as one that applies. A
        // conditional match would fill the whole section with rules for work
        // the task may not contain at all.
        $rules = TaskIntents::rules($confirmed, 2, $targets);
        if ($rules !== []) {
            $lines[] = '';
            $lines[] = 'Rules that apply to this task:';
            $lines[] = '';
            $lines[] = Prose::sections($rules, $outsideCore);
            $due = [...$due, ...Prose::dueBySections($outsideCore)];
        }

        // The checks of a matched hint belong in the list as much
        // as the ones an intent names. Leaving them out dropped the functional
        // suite from a FormEngine brief while the FormEngine hint that names it
        // was right there in the same answer.
        $checks = self::mergedChecks($confirmed, $domains, $target, $paths !== []);
        $conditionalChecks = self::conditionalChecks($conditional, $checks, $target);

        // Every check this server knows is a runTests.sh invocation against a
        // script in the core repository. A scope outside the core and then a
        // list of four of them was the whole complaint. The flag said the
        // answer knew, and the payload said it had not acted on it. A question
        // changes nothing to check (`D-GUI-057`).
        if ($outsideCore || $questions) {
            $checks = [];
            $conditionalChecks = [];
            $testHints = [];
        }

        $lines[] = '';
        $checksOwed = $outsideCore
            ? 'None of the core\'s own apply here, so none is listed. Verify with what this repository provides — the '
                . 'scripts in its composer.json, its package.json, and its CI configuration are where its own suites '
                . 'are declared.'
            : ($questions ? 'A question changes nothing, so no check is due.' : '');
        if ($outsideCore || $questions) {
            $lines[] = 'Checks: ' . $checksOwed;
        } else {
            $lines[] = 'Relevant TYPO3 core checks — the list to run, whatever this task turns out to be:';
            foreach ($checks as $check) {
                $lines[] = '- `' . $check . '`';
            }
            if ($testHints !== []) {
                // The two lists sit next to each other and are two cuts of one
                // corpus, which is what the reporter had no way to read. It
                // took the shorter one for the authoritative one and the longer
                // one for suites the first had dropped (`D-ANS-108`).
                $lines[] = '';
                $lines[] = $due[] = 'Suites that match this task, strongest first. Each is one to decide about '
                    . 'rather than one the list above left out, and typo3_test_run_guide contains the rest for these paths.';
                // The one caveat that belongs to the answer that gives the
                // command rather than to the one a session may never call. A
                // suite can take untracked work with it, and this brief is step
                // 3 of the order while the run guide is optional (`D-ANS-145`).
                $lines[] = 'Before running one: ' . TestSuiteHints::invocation()['beforeYouRun'];
                foreach ($testHints as $hint) {
                    $lines[] = '## ' . $hint['suite'];
                    $lines[] = '`' . $hint['command'] . '`';
                    if ($hint['targeted'] !== null) {
                        $lines[] = 'Targeted: `' . $hint['targeted'] . '`';
                    }
                    $lines[] = $hint['whenToUse'];
                }
            } elseif ($checks === []) {
                $lines[] = '- No topic-specific check matched. Run the narrowest relevant suite, then broaden before review.';
            }

            foreach ($conditionalChecks as $entry) {
                $lines[] = '';
                $lines[] = 'Checks for ' . $entry['title'] . ', ' . $entry['condition'] . ':';
                foreach ($entry['checks'] as $check) {
                    $lines[] = '- `' . $check . '`';
                }
            }
        }

        // Three of the five in the last arm are steps a review does not take,
        // and their handover to one was the whole of R-GUI-006. What replaces
        // them is the read a finding comes from rather than a second copy of an
        // audit workflow. What the review is about is the audit intent's
        // checklist. The arms before it are each other's counterparts. A review
        // reports the gaps it left, a boot reports what it produced, a diagnosis
        // reports the read each half of its answer came from. None reports the
        // others', which is why the shapes that write no file are five arms
        // rather than one (D-GUI-008, D-SKL-065). Each arm states only what its
        // intent does not. This is the skeleton the intent's own items follow, and a
        // match on that intent chooses the arm. The premise opens every arm.
        // R-GUI-008 is about every brief, and the review is the case behind it.
        // A session that never asks what the change does to the editor and the
        // visitor reads a report as an API question. It answers the wrong one.
        if ($triages) {
            $checklist = [
                self::PRODUCT_PREMISE,
                'Inspect nearby code, tests, and established subsystem conventions. What the report describes is '
                    . 'usually reachable from the test the subsystem already has, and a defect the suite keeps '
                    . 'switched off is the reproduction that costs least.',
                'Report what the triage did not reach — a version it was not tried on, a configuration the report '
                    . 'names and nothing here could build. Silence there reads as a verdict.',
            ];
        } elseif ($reviews) {
            $checklist = [
                self::PRODUCT_PREMISE,
                'Establish what this repository is before reading a file: the TYPO3 and PHP versions it supports, '
                    . 'and the commands it declares. Whether a finding is true is a property of them.',
                'Inspect nearby code, tests, and established subsystem conventions.',
                'Report what the review did not reach — a surface the request left out, a subsystem this '
                    . 'repository does not ship, a claim no read code settles. Silence there reads as coverage.',
            ];
        } elseif ($operates) {
            $checklist = [
                self::PRODUCT_PREMISE,
                'Establish what this repository declares before running anything: the TYPO3 and PHP it runs, the '
                    . 'environment it ships, and the commands it declares to start, import and build. What boots '
                    . 'this installation is those files rather than a procedure that is true for every project.',
                'Read the state you are starting from: which steps have run already, and what a failed attempt '
                    . 'left behind. A command that is safe against an empty installation is not safe against a '
                    . 'half-built one.',
                'Report what nobody else can see afterwards: the URL the installation answers on, the backend '
                    . 'user that now exists with the values you chose for it, and every step you had to correct '
                    . 'by hand. What is not written down is derived again by the next session.',
            ];
        } elseif ($diagnoses) {
            $checklist = [
                self::PRODUCT_PREMISE,
                // A session searched a log for a request nobody had named
                // (`D-GUI-058`).
                'Establish which request fails before anything else: the URL, whether the visitor or the editor was '
                    . 'logged in, and what the response showed. Where the failing installation is not one you can '
                    . 'read, ask its owner for those three and for the log entry of that moment.',
                'Establish what this installation is before opening a file: the TYPO3 and PHP it runs, which '
                    . 'extensions are active in it, and which of them are this project\'s own. Whether a cause '
                    . 'is even reachable is a property of those three.',
                'Name the file and the reason together, each with the reading it was established from. A cause '
                    . 'that can name neither is a hypothesis, and reporting it as one is the answer rather than '
                    . 'a weaker version of it.',
                'Stop at the finding. The fix is the next task and needs what a patch needs, so say what it would '
                    . 'change and what would prove it — and change nothing here.',
                'Report what the diagnosis did not reach: a reading that was not available, a half the evidence '
                    . 'does not settle. Silence there reads as the cause being established.',
            ];
        } elseif ($questions) {
            $checklist = [
                self::PRODUCT_PREMISE,
                'Answer from the lookups rather than from memory. A list of changes comes from typo3_changelog_lookup, '
                    . 'and how a subsystem works comes from typo3_documentation_lookup.',
                'Name the TYPO3 version each statement is true for, and the changelog entry or the page it comes from.',
                'Change nothing and run no check. The answer is the text, and a step of a patch is not part of it.',
            ];
        } else {
            $checklist = [
                self::PRODUCT_PREMISE,
                $outsideCore
                    ? 'Where this repository is under version control, confirm the target branch and the issue context.'
                    : 'Confirm the target TYPO3 core branch and issue context.',
                'Inspect nearby code, tests, and established subsystem conventions.',
                sprintf(
                    self::DEPRECATION_SWEEP,
                    $targets === []
                        ? 'at each TYPO3 major this repository declares'
                        : 'at TYPO3 ' . VersionScope::majorList($targets),
                ) . self::sweepTagsOf($paths),
                'Keep the patch focused on the stated task.',
                // Outside the core a project may declare no test at all, and two
                // runs read these as due anyway (`D-GUI-034`).
                $outsideCore
                    ? 'Where the project declares tests, add or update the narrowest useful test coverage.'
                    : 'Add or update the narrowest useful test coverage.',
                $outsideCore
                    ? 'Where the project declares tests, run the targeted ones first; broaden to CGL, functional, or npm checks when relevant.'
                    : 'Run targeted tests first; broaden to CGL, functional, or npm checks when relevant.',
            ];
        }
        foreach (self::CHANGE_TYPE_CHECKLIST[$changeType] ?? [] as $entry) {
            // The same condition the generic test items have (`D-GUI-034`).
            $checklist[] = $outsideCore && str_contains($entry, ' tests')
                ? 'Where the project declares tests, ' . lcfirst($entry)
                : $entry;
        }
        // An intent may have an item a change type has too, and the brief
        // says it once (`D-KNW-185`). A question takes no item of an intent
        // that writes (`D-GUI-057`).
        foreach ($questions ? array_filter($confirmed, static fn(array $intent): bool => $intent['changesNothing']) : $confirmed as $intent) {
            foreach ($intent['checklist'] as $entry) {
                if (!in_array($entry, $checklist, true)) {
                    $checklist[] = (string) $entry;
                }
            }
        }
        foreach ($guarded as $intent) {
            foreach ($intent['checklist'] as $entry) {
                if (!in_array($entry, $checklist, true)) {
                    $checklist[] = ucfirst((string) $intent['condition']) . ': ' . lcfirst((string) $entry);
                }
            }
        }
        // Without a change type, the reuse item of a feature came only from a
        // weak build intent, and that intent now leaves its items out
        // (`D-KNW-185`, `D-GUI-054`).
        $reuse = self::CHANGE_TYPE_CHECKLIST['feature'][0];
        if ($changeType === 'unknown' && !$changesNothing && !in_array($reuse, $checklist, true)) {
            foreach ($conditional as $intent) {
                if (in_array($reuse, $intent['checklist'], true)) {
                    $checklist[] = 'Where the task adds a feature: ' . lcfirst($reuse);
                    break;
                }
            }
        }
        if (!$changesNothing) {
            $checklist[] = $outsideCore
                ? 'Write the commit message with typo3_commit_message_guide: '
                    . 'summarize the changed behavior, the affected area and the commands you ran, and it '
                    . 'hands back a draft that is wrapped and checked.'
                : 'Write the commit message with typo3_commit_message_guide and workflow="core": summarize the changed behavior, '
                    . 'the affected area and the commands you ran, and it returns a draft that has '
                    . 'the keyword, the trailers and the wrapping.';
        }

        // Per line, not per section. A checklist mixes "reproduce the bug with
        // a failing test", true anywhere, with a changelog file below
        // typo3/sysext/. That is a path the caller's repository does not have.
        if ($outsideCore) {
            $checklist = array_values(array_filter(
                $checklist,
                static fn(string $entry): bool => !Scope::isCoreOnly($entry)
            ));
        }

        $lines[] = '';
        $lines[] = 'Suggested checklist:';
        foreach ($checklist as $entry) {
            $lines[] = '- ' . $entry;
        }

        // The brief consists of bundled knowledge alone, so everything that
        // depends on the working tree is the agent's job. A line on which parts
        // those are, and how to get them, is more useful. The alternative is a
        // checklist that reads as if the brief had already looked.
        $checkoutDiscovery = Coverage::read()['checkoutDiscovery'];
        if ($outsideCore) {
            $checkoutDiscovery = array_values(array_filter(
                $checkoutDiscovery,
                static fn(array $entry): bool => !Scope::isCoreOnly($entry['establish'] . ' ' . $entry['how'])
            ));
        }
        $lines[] = '';
        $lines[] = 'Establish in your checkout — this server cannot see it:';
        foreach ($checkoutDiscovery as $entry) {
            $lines[] = '- ' . $entry['establish'] . "\n  " . $entry['how'];
        }

        $nextTools = self::nextTools(
            $questions ? array_values(array_filter($intents, static fn(array $intent): bool => $intent['changesNothing'])) : $intents,
            $domains,
            array_column($hints['matchedHints'], 'id'),
            $target,
            $outsideCore,
            $changesNothing,
            $skills,
            $targets,
        );
        // A question runs no suite (`D-GUI-057`).
        if ($questions) {
            $nextTools = array_values(array_filter(
                $nextTools,
                static fn(array $next): bool => $next['tool'] !== 'typo3_test_run_guide',
            ));
        }
        $lines[] = '';
        $lines[] = 'Next lookups for this task:';
        foreach ($nextTools as $suggestion) {
            $lines[] = '- ' . $suggestion['tool']
                . ($suggestion['when'] === '' ? '' : ' — ' . $suggestion['when']);
        }

        return ToolResult::create(implode("\n", $lines), [
            'task' => $task,
            'paths' => $paths,
            'scopes' => array_map(static fn(array $entry): array => [
                'path' => $entry['path'],
                'scope' => $entry['scope']->value,
            ], $scopes),
            'changeType' => $changeType,
            'targetVersion' => $target,
            'targetVersions' => $targets,
            'domains' => $domains,
            'scope' => $scope->value,
            'intents' => array_map(static fn(array $intent): array => [
                'id' => (string) $intent['id'],
                'title' => (string) $intent['title'],
                'confidence' => (string) $intent['confidence'],
                'condition' => (string) $intent['condition'],
            ], $intents),
            'skills' => $skills,
            'skillsOwed' => $skillsOwed,
            'staleSkills' => $stale,
            'staleSkillsOwed' => $staleSkillsOwed,
            'guides' => $guides,
            'surfaces' => $surfaces,
            'surfacesOwed' => $surfaces === [] ? '' : self::SURFACES_OWED,
            'hints' => MatchedHints::records($hints['matchedHints'], $judges ? self::STATEMENTS_PER_HINT_IN_A_REVIEW : null),
            'hintsOwed' => $hintsOwed,
            'omittedHints' => $omitted,
            'omittedHintsOwed' => $omittedHintsOwed,
            'rules' => Prose::records($rules),
            'checks' => $checks,
            'checksOwed' => $checksOwed,
            'conditionalChecks' => $conditionalChecks,
            'testSuites' => TestSuiteHints::records($testHints),
            'beforeYouRun' => $testHints === [] ? '' : TestSuiteHints::invocation()['beforeYouRun'],
            'checklist' => $checklist,
            'checkoutDiscovery' => $checkoutDiscovery,
            'nextTools' => $nextTools,
        ], $due);
    }

    /**
     * The documents an intent named, with the titles a caller picks one by.
     *
     * A document whose file is gone drops out rather than gets a name. An id
     * that answers nothing is worse than no pointer, and `KnowledgeTest` fails
     * on the same mapping so nobody finds out here.
     *
     * @param array<int, string> $ids
     * @return array<int, array{id: string, title: string, when: string, scope: string, tool: string}>
     */
    private static function guideRecords(array $ids): array
    {
        $documents = array_column(Documents::documents(), null, 'id');

        $records = [];
        foreach ($ids as $id) {
            if (isset($documents[$id])) {
                $records[] = Documents::reference($documents[$id]);
            }
        }

        return $records;
    }

    /**
     * The hint ids the intents' checklists and tools name as `id=<hint>`.
     *
     * @param array<int, array<string, mixed>> $intents
     * @return array<int, string>
     */
    private static function namedHintIds(array $intents): array
    {
        $text = '';
        foreach ($intents as $intent) {
            foreach ([...($intent['checklist'] ?? []), ...($intent['tools'] ?? [])] as $item) {
                $text .= ' ' . (is_string($item) ? $item : '');
            }
        }
        preg_match_all('/\bid=["\']?([a-z0-9-]+)/', $text, $matches);

        return array_values(array_unique($matches[1]));
    }

    /**
     * The hint ids one review surface of the confirmed intents names.
     *
     * @param array<int, array<string, mixed>> $intents
     * @return array<int, string>
     */
    private static function surfaceHints(array $intents, string $surface): array
    {
        foreach ($intents as $intent) {
            foreach ($intent['surfaces'] ?? [] as $entry) {
                if ($entry['surface'] === $surface) {
                    return $entry['hints'];
                }
            }
        }

        return [];
    }

    /**
     * The first hint each confirmed intent names by id, in intent order.
     *
     * Only the first, because an intent names its subject first and a
     * sitepackage intent names six. All six took every slot from the hint the
     * paths reached (`D-GUI-035`).
     *
     * @param array<int, array<string, mixed>> $intents
     * @return array<int, string>
     */
    private static function leadHintIds(array $intents): array
    {
        $leads = [];
        foreach ($intents as $intent) {
            $leads = [...$leads, ...array_slice(self::namedHintIds([$intent]), 0, 1)];
        }

        return array_values(array_unique($leads));
    }

    /**
     * The lead hints of the confirmed intents, then the matched rest.
     *
     * The matcher ranks a hint on the words of the task, and those name the
     * subject rather than the work. A mail listener matched `backend-modules`
     * and left `events-extension-points`, which the `event-listener` intent
     * names (`D-GUI-035`). A lead the paths do not reach comes in by id.
     *
     * @param array<int, array<string, mixed>> $matched
     * @param array<int, string> $leads
     * @param array<int, int> $targets
     * @return array<int, array<string, mixed>>
     */
    private static function leadsFirst(array $matched, array $leads, array $targets): array
    {
        $byId = array_column($matched, null, 'id');
        $first = [];
        foreach ($leads as $id) {
            $hint = $byId[$id] ?? Hints::byId($id, $targets);
            if ($hint !== null) {
                $first[$id] = $hint;
            }
        }

        return [...array_values($first), ...array_values(array_diff_key($byId, $first))];
    }

    /**
     * The hints that reach a path no earlier hint reached, then the rest.
     *
     * The keyword tier sums over every path, so seven backend paths took all
     * four slots and `DataHandler.php` got none (`D-GUI-036`). A lead stays in
     * front and counts for the paths it reaches. Each half keeps its order.
     *
     * @param array<int, array<string, mixed>> $hints
     * @param array<int, string> $leads
     * @return array<int, array<string, mixed>>
     */
    private static function oneForEachPath(array $hints, array $leads): array
    {
        $first = [];
        $reached = [];
        foreach ($hints as $index => $hint) {
            $paths = $hint['matchedOn']['paths'] ?? [];
            if (in_array($hint['id'], $leads, true) || array_diff($paths, $reached) !== []) {
                $first[$index] = $hint;
                $reached = [...$reached, ...$paths];
            }
        }

        return [...array_values($first), ...array_values(array_diff_key($hints, $first))];
    }

    /**
     * The matched hints with the ones declared for another repository last.
     *
     * A brief quotes `HINTS_PER_GROUP` per group, and there a hint about
     * somebody else's repository takes the place of one the caller needs. A
     * build has the same words wherever it runs, so `extension-asset-build`
     * outranked `backend-typescript` on a core patch (`D-ANS-097`,
     * `R-ANS-033`). Nothing drops out: `D-KNW-007` stands, and what moves past
     * the slice the brief names in `omittedHints`.
     *
     * What moves down is what `MatchedHints::scopeNotice()` has something to
     * say about. So the order and the notice above a block answer one question
     * and not two. Within each tier the order it is handed stands.
     *
     * @param array<int, array<string, mixed>> $hints
     * @return array<int, array<string, mixed>>
     */
    private static function bindingFirst(array $hints, Scope $of): array
    {
        $binding = [];
        $elsewhere = [];
        foreach ($hints as $hint) {
            if (MatchedHints::scopeNotice($hint, $of) === null) {
                $binding[] = $hint;
                continue;
            }
            $elsewhere[] = $hint;
        }

        return array_merge($binding, $elsewhere);
    }

    /**
     * The checks a brief states as due: the base suites of the domains the task
     * is in, then those of the confirmed intents, each once.
     *
     * The base suites come first because they are true whatever the task turns out
     * to be, and because nothing else states them. An intent comes from the
     * words of the task, and a bugfix in FormEngine names no suite in any of
     * its words.
     *
     * @param array<int, array<string, mixed>> $intents
     * @param array<int, string> $domains
     * @return array<int, string>
     */
    private static function mergedChecks(array $intents, array $domains, ?int $target, bool $placed): array
    {
        $checks = [];
        foreach (TestSuiteHints::baseFor($domains, $target) as $command) {
            $checks[$command] = true;
        }
        foreach ($intents as $intent) {
            foreach ($intent['checks'] as $check) {
                // A check of the whole change for another domain than the
                // paths placed reads none of it, like cgl on TypeScript
                // (`D-GUI-053`).
                $of = TestSuiteHints::domainsOf((string) $check, $target);
                if (!$placed || !$intent['checksReadTheChange'] || $of === [] || array_intersect($of, $domains) !== []) {
                    $checks[(string) $check] = true;
                }
            }
        }

        // An intent names suites that a given branch's runTests.sh may not have.
        return TestSuiteHints::checksFor(array_keys($checks), $target);
    }

    /**
     * The checks of the conditional intents, minus the ones already stated as
     * due.
     *
     * @param array<int, array<string, mixed>> $intents
     * @param array<int, string> $stated
     * @return array<int, array{title: string, condition: string, checks: array<int, string>}>
     */
    private static function conditionalChecks(array $intents, array $stated, ?int $target): array
    {
        $entries = [];
        foreach ($intents as $intent) {
            $checks = array_values(array_diff(
                TestSuiteHints::checksFor(array_map('strval', $intent['checks']), $target),
                $stated,
            ));
            if ($checks === []) {
                continue;
            }
            $entries[] = [
                'title' => (string) $intent['title'],
                'condition' => (string) $intent['condition'],
                'checks' => $checks,
            ];
        }

        return $entries;
    }

    /** Whether `install` put the task skills into the project the server started in. */
    private static function skillsInstalled(): bool
    {
        $project = Instance::startedFrom();

        return $project !== null && !Installer::absent($project);
    }

    /**
     * Routes to the specialised tools, so an agent that starts here learns that
     * they exist instead of writes markup or label keys from memory.
     *
     * @param array<int, array<string, mixed>> $intents
     * @param array<int, string> $domains
     * @param array<int, string> $hintIds ids of the hints this brief matched
     * @param array<int, string> $skills the skills the brief names
     * @param array<int, int> $targets every major the stated constraint admits
     * @return array<int, array{tool: string, when: string}>
     */
    private static function nextTools(
        array $intents,
        array $domains,
        array $hintIds,
        ?int $target,
        bool $outsideCore,
        bool $changesNothing,
        array $skills = [],
        array $targets = [],
    ): array {
        // The skill first, where the brief names one. A session on a core
        // patch read a brief that named typo3-core-patch-development, followed
        // this list from its top, and never loaded the skill (`D-GUI-044`).
        // Where the project has the skills installed, the skill list has them
        // and the tool is a call too many (`D-GUI-060`).
        $candidates = $skills === [] || self::skillsInstalled() ? [] : [sprintf(
            self::SKILL_FIRST,
            implode('", then "', $skills),
        )];
        foreach ($intents as $intent) {
            foreach ($intent['tools'] as $tool) {
                $candidates[] = (string) $tool;
            }
        }
        // A package that declares several majors runs on one of them here.
        // base.md names the rule only in a section a session skips — `D-GUI-051`.
        if ($outsideCore && count($targets) > 1) {
            $candidates[] = sprintf(
                'typo3_rule_lookup with documentId="extension/compatibility/a-declared-major-that-is-not-installed", '
                    . 'where one of the declared majors %s is not installed',
                implode(', ', $targets),
            );
        }

        if (array_intersect([Domains::CSS, Domains::FLUID], $domains) !== []) {
            $candidates[] = 'typo3_component_lookup, before writing backend markup or CSS classes';
        }
        // A subject whose hint matched is a subject the caller is about to
        // write in. Both of these answer from the installation rather than from
        // memory. The pointer is in the hint text as well, which is exactly the
        // place nobody reads again at the fortieth label key.
        foreach (self::HINT_TOOLS as $hintId => $suggestion) {
            if (in_array($hintId, $hintIds, true)) {
                $candidates[] = $suggestion;
            }
        }
        $candidates[] = $target === null
            ? 'typo3_changelog_lookup, for what the version you are building on changed about this area'
            : sprintf(
                'typo3_changelog_lookup, for what %d changed about this area — the first stop when you have not '
                    . 'built on it recently, not only a lookup after the fact',
                $target
            );
        $candidates[] = 'typo3_hint_lookup with the concrete file paths, once they are known';
        // What the round trip gives, and nothing more. The `testSuites` above
        // are the strongest few of the list it returns. So what it adds is the
        // rest of them and the invocation notes (`D-KNW-067`).
        $candidates[] = 'typo3_test_run_guide, for the targeted runTests.sh invocation — it lists every suite these domains contain, of which the testSuites above are the strongest few';
        // The one step this brief describes and never pointed at. A caller who
        // read the routing table at the start of a session commits hours later,
        // from this list. Outside the core it is the follow-up call that has to
        // state the workflow. The guide defaults to the core's and cannot read
        // a repository off a commit message. The checklist above says it; a
        // list of calls that leaves it out is one answer at odds with itself
        // about the same step. That is why a review, whose checklist ends
        // without it, does not point at it either.
        if (!$changesNothing) {
            $candidates[] = $outsideCore
                ? 'typo3_commit_message_guide, before committing — its default is this repository\'s case and '
                    . 'demands neither an issue number nor a release trailer'
                : 'typo3_commit_message_guide with workflow="core", before committing — the default is a '
                    . 'repository of your own and demands no Forge issue or release trailer';
        }
        // This call again. It happens once, against the request, which is the
        // moment nobody knows the least about the work. So what the brief adds
        // is the acts to ask at. Those are the caller's own and have names
        // without a look at the checkout (`D-SKL-062`). The instructions give
        // the same acts in a shorter form, for the session that never asked for
        // a brief.
        $candidates[] = 'typo3_task_guide again, where the work enters a subject this task did not name — the '
            . 'first file under a test directory, the first run of a check the repository declares, the first '
            . 'branch or commit, the first edit to code or documentation the package ships';
        if (Channel::isAvailable()) {
            $candidates[] = 'typo3_feedback_record, when one of these answers was wrong or incomplete';
        }

        // What only the core has goes before that, not after it. An intent's
        // own wording is what the check reads. The generic candidate for the
        // same tool, which does name the artefact, is what would remain to
        // guide the caller outside the core (`D-SCO-015`).
        if ($outsideCore) {
            $candidates = array_filter(
                $candidates,
                static fn(string $candidate): bool => !Scope::isCoreOnly($candidate)
            );
        }

        // One entry per tool: an intent that already suggested a tool keeps its
        // own wording, and the generic fallback for that tool goes. A tool this
        // server does not offer is no next call.
        $suggestions = [];
        foreach ($candidates as $candidate) {
            $tool = strtok($candidate, ' ,');
            if ($tool === false || !ExcludedTools::offers($tool)) {
                continue;
            }
            // A rule document named by id is a call of its own, not the
            // generic fallback for its tool.
            $key = preg_match('/documentId="([^"]+)"/', $candidate, $document) === 1 ? $tool . '#' . $document[1] : $tool;
            if (isset($suggestions[$key])) {
                continue;
            }
            $suggestions[$key] = [
                'tool' => $tool,
                // The candidates stand as one sentence, "tool, when", so the
                // separator has to come off with the tool name. Otherwise both
                // halves have it and the answer reads "tool , when".

                'when' => ltrim(substr($candidate, strlen($tool)), ' ,'),
            ];
        }

        return array_values($suggestions);
    }

    /**
     * Whether the task names a change under review, by its words or by the
     * intent that checks one out or reviews one.
     *
     * @param array<int, string> $confirmedIds
     */
    private static function namesAChange(string $task, array $confirmedIds): bool
    {
        if (array_intersect(['patch-review', 'patch-checkout', self::PATCH], $confirmedIds) !== []) {
            return true;
        }
        $text = mb_strtolower($task);
        foreach (self::CHANGE_WORDS as $word) {
            if (Text::containsWord($text, $word)) {
                return true;
            }
        }

        return false;
    }
}
