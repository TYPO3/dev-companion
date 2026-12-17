<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tool;

use TYPO3\DevCompanion\Contribution\CitedCode;
use TYPO3\DevCompanion\Contribution\Forge;
use TYPO3\DevCompanion\Contribution\Forger;
use TYPO3\DevCompanion\Contribution\IssueTracker;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Result\Schema;
use TYPO3\DevCompanion\Result\ToolResult;
use TYPO3\DevCompanion\Result\Unreachable;

/**
 * What a Forge issue says, the part that decides it included.
 *
 * Four round trips and a trap by hand, and the decision sits in the journal
 * rather than in the description (`D-FBK-027`). The tool description opens on
 * what a hand-written request cannot do. The core's own `AGENTS.md` hands the
 * caller a `curl` recipe for this tracker (`D-AUD-014`). A number is not the
 * only way in. `query` searches the tracker by words, because whether somebody
 * else already reported this is the question before a patch (`D-ANS-038`).
 * `backlog` is the way in for a triage, which starts before there is an issue
 * in hand at all, from either end (`D-ANS-116`).
 */
final class ForgeLookup extends ReadOnlyTool
{
    /** The issue comes from the tracker at forge.typo3.org. */
    protected const OPEN_WORLD = true;

    /** @var list<string> */
    private const EMPTY_SEARCH = [
        'What no wording of the report reaches is enumerated instead: backlog "newest" with createdSince from the day '
            . 'the defect could first have been reported, and limit 50. Add category in your own words — "import '
            . 'export", "rte" — only where the area is certain: thousands of the open bugs have no Category at all, '
            . 'and an area filter reaches none of them.',
        'Those subjects settle whether somebody already reported this where total and the rows agree, and are the '
            . 'recent end of a larger set where they do not — narrow the window until they do.',
        'Where the words are a person, pass them as reportedBy or assignedTo with backlog.',
    ];

    /** @var list<string> */
    private const SEARCH_HIT = [
        'Read one whole by passing its number as issue.',
        'Where those words are a person\'s name, this is the issues that mention them and not the issues that are '
            . 'theirs: pass the name as reportedBy or assignedTo with backlog for that, which is a different set and '
            . 'regularly two orders of magnitude larger.',
    ];

    private const WIDEN = 'Widen the dates, drop the tracker, add words in the reporters\' own terms, or reach the '
        . 'closed ones with status.';

    /**
     * How many cited names a row prints; the rest are in the data.
     *
     * A reader scans a page to choose one row out of thirty. A stack trace with
     * a file per frame would take that page's whole screen.
     */
    private const CITED_PER_ROW = 6;

    /**
     * Why no answer came, in the caller's terms rather than the transport's.
     * One shape for all three ways in, because what a caller does about it is
     * the same whichever question it asked.
     */
    private const UNREACHABLE = [
        Unreachable::NOT_ANSWERING => 'The tracker did not answer. It is reachable at ' . Forge::HOST
            . ' in a browser; nothing here can answer this offline.',
        Unreachable::NOT_PARSEABLE => 'Something answered with a page rather than with the API. The tracker sits '
            . 'behind bot protection, and what it challenges is a browser-shaped request.',
    ];

    public static function name(): string
    {
        return 'typo3_forge_lookup';
    }

    public static function title(): string
    {
        return 'Read the issue tracker';
    }

    /** @return array<int, Source> */
    public static function answersFrom(): array
    {
        // The tracker answers the issue, and the files the installed packages
        // ship answer whether the code it names is still there — `D-ANS-122`.
        return [Source::Network, Source::Packages];
    }

    public static function description(): string
    {
        return 'Reads the TYPO3 issue tracker at forge.typo3.org through the bot protection the core\'s own AGENTS.md warns a hand-written request about. It tells a tracker that did not answer from a search that matched nothing. Read it before you write a patch. Three ways in, one per call. issue reads one issue whole: the report, the comments that decided it, and the issues and review changes it names. It says whether an installed package still ships the code the report cites. query finds the other issues that describe the same thing, which the relations of one issue name only where somebody linked them. backlog enumerates the core project\'s unresolved issues without a number or a wording: oldest filed, longest untouched or newest. Narrow it by tracker, area, date and person, and widen it with status. breakdown answers how a large set spreads instead of a page of it. A miss is an answer. An issue that does not exist gets that answer. Words that match nothing get a count one word at a time, which does not say that nobody reported it. A query reaches only text somebody wrote. So an issue whose description is empty is reachable by its subject alone, and a wording the code never uses reaches it from nowhere. That is why "has anybody attempted this before" goes to typo3_gerrit_lookup by repository path. The change comes back whatever its name, and the issue with it, off the trailers its commit message has. The patch for an issue on review.typo3.org is typo3_gerrit_lookup. This tool reads only, with no credential: you comment, assign and close yourself. A new issue is typo3_issue_report_guide, which drafts it and fills in the form.';
    }

    public static function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'issue' => [
                    'type' => 'integer',
                    'minimum' => 1,
                    'description' => 'Forge issue number, for example 110348. Reads that one issue whole, comments included; narrow those with notes when you read many. Not with query or backlog.',
                ],
                'query' => [
                    'type' => 'string',
                    'minLength' => 1,
                    'description' => 'Words to search the tracker for, for example "image cache busting". A full-text search over subject, description and comments, which is the one way to find a duplicate nobody has linked. Forger, which this server asks first, finds any of the words with their stems and ranks the hits by relevance; source says when the tracker itself answered instead. There every word has to be in the same issue, a term nobody would have written empties the answer, and nothing ranks the hits. Pass the two or three words that name the subject rather than every word you have. A miss counts what each word reaches on its own, in terms. One wording does not settle it: ask again in the reporter\'s words as well as your own. A person\'s name matches only where somebody wrote it, so pass it as reportedBy or assignedTo with backlog instead. Not with issue or backlog.',
                ],
                'backlog' => [
                    'type' => 'string',
                    'enum' => ['oldest', 'stale', 'newest'],
                    'description' => 'Enumerate the core project\'s unresolved issues instead of a read of one or a match of words. "oldest" orders them by filing date, "stale" by how long nobody has touched them, "newest" by what came in last. The filing date describes the report, and how long it has gone untouched describes the attention it got. An issue that is both is the candidate a triage looks for. "stale" with tracker and category is where a triage of the backlog starts. "newest" is where a duplicate of a defect somebody has just found is. A wording reaches only the issues with that wording. So a read of the subjects filed since the defect could have appeared is what settles a negative. Pair it with createdSince, which turns that end into a set the count says you have seen the whole of. Unresolved is the tracker\'s own set of open statuses: New, Accepted, Under Review, Needs Feedback, On Contain and Postponed. tracker, category, words, createdBefore, createdSince, updatedBefore, reportedBy, assignedTo, involving, breakdown and offset narrow this way in and no other; status widens it. Not with issue or query.',
                ],
                'notes' => [
                    'type' => 'string',
                    'enum' => ['all', 'people'],
                    'default' => 'all',
                    'description' => 'Which comments come back with an issue. "all" is every one of them, which is what a read of a single issue wants. The comments are where the decision is, and the one that settles it is regularly the last of sixteen. "people" drops the patch-set pings a review bot wrote, which on some issues is half the volume. reviews keeps the change numbers in them either way, so nothing is lost. Ask for it when you read candidates one issue at a time. There the cost of ten such reads decides whether you read the comments at all. The answer says how many it dropped whichever you ask for. Narrows issue; query and backlog ignore it.',
                ],
                'tracker' => [
                    'type' => 'string',
                    'enum' => ['Bug', 'Feature', 'Major Feature', 'Support', 'Task', 'Story', 'Suggestion', 'Impediment', 'Epic', 'Work Package', 'Topic'],
                    'description' => 'Only issues filed under this tracker, for example "Bug". Set it before you read a set: an old Bug claims something is broken today, an old Feature that somebody wanted something once.',
                ],
                'category' => [
                    'type' => 'string',
                    'minLength' => 1,
                    'description' => 'Only issues the core files under this area, in your own words: "rte", "backend ui", "workspaces", "fluid". Matched against the project\'s own category names one word at a time, so a half-remembered name reaches the right area. A word that names several — "backend" — selects all of them and says which. It is the way in for "are there known bugs in the RTE" and "the oldest issues in the backend UI". It answers "has somebody already reported this" too: enumerate the area and read the subjects. Where a system extension key names no area itself, it resolves to the area that contains that extension\'s issues. "impexp" reads "Import/Export (T3D)". A word that names none or several gets every area the project has as its answer. categoriesUsed gives the tracker\'s own spelling of the areas reached, which a report filed by hand has to use. Pass "*" for the list of areas on its own, which reads no issues.',
                ],
                'createdBefore' => [
                    'type' => 'string',
                    'pattern' => '^\d{4}-\d{2}-\d{2}$',
                    'description' => 'Only issues filed before this day, as YYYY-MM-DD. With createdSince it is the far end of one window rather than a second filter.',
                ],
                'createdSince' => [
                    'type' => 'string',
                    'pattern' => '^\d{4}-\d{2}-\d{2}$',
                    'description' => 'Only issues filed on or after this day, as YYYY-MM-DD. It is what makes the recent end a set instead of a page. limit stops at 50 against thousands of open issues, so a day to count from brings the page and the set together. total says whether it did. It also reaches where category cannot. An issue filed under no Category is in no area at all, and the report you look for is regularly one of those.',
                ],
                'updatedBefore' => [
                    'type' => 'string',
                    'pattern' => '^\d{4}-\d{2}-\d{2}$',
                    'description' => 'Only issues nobody has touched since this day, as YYYY-MM-DD. It finds the report everybody has walked past, which age alone does not. An issue filed in 2009 and commented on last month is in work.',
                ],
                'reportedBy' => [
                    'type' => 'string',
                    'minLength' => 1,
                    'description' => 'Only issues this person filed, by their name rather than a tracker id: "Frank Nägler", or "nägler". This answers "what has this person reported", which query cannot. query matches text, and a name in the text is as often somebody else who wrote it. The tool resolves the name against the core project\'s members. Where they contain no membership, it resolves it against the reporters and assignees of the issues that name it. A name that reaches several people resolves to none of them, and the answer says which they were. Pair it with status "all" for everything somebody has ever filed, and with breakdown for the shape of it rather than the first page. involving is the union of this and assignedTo.',
                ],
                'assignedTo' => [
                    'type' => 'string',
                    'minLength' => 1,
                    'description' => 'Only issues assigned to this person, by their name, resolved the same way as reportedBy. What somebody reported is their history; what is assigned to them is what the tracker expects of them. An assignee on an old issue is usually who last touched it rather than who works on it. Both of these together are the issues somebody filed and is assigned; involving is their union.',
                ],
                'involving' => [
                    'type' => 'string',
                    'minLength' => 1,
                    'description' => 'Only issues this person is on either side of — what they filed and what is assigned to them, as one set. The tracker cannot answer this: it ANDs its filters, so reportedBy and assignedTo together mean filed AND assigned, a set nobody wants. Pass it instead of those two, not beside them. Each row\'s reportedBy and assignedTo say which side it came in on.',
                ],
                'words' => [
                    'type' => 'string',
                    'minLength' => 1,
                    'description' => 'Only issues whose subject or description contains one of these words at the start of a word, for example "translat l10n overlay fallback" — "translat" reaches translation and translated. Any of the words is enough, because the words of a topic are its synonyms. This is the topic inside an area, where category alone selects a hundred issues and query cannot take a category. The tool reads the whole set the other filters select, up to a thousand issues, and total counts the matches. wordsScan says how many it read. Narrows backlog; not with query.',
                ],
                'offset' => [
                    'type' => 'integer',
                    'minimum' => 0,
                    'default' => 0,
                    'description' => 'How many issues of the set to pass over before the page starts, so limit 50 and offset 50 is the second page. That is the way through a set larger than 50 a page at a time. Narrows backlog; a search and a read ignore it.',
                ],
                'breakdown' => [
                    'type' => 'boolean',
                    'default' => false,
                    'description' => 'Answer how the matched set spreads instead of the rows of it: how many issues per status, per tracker, per area, per year filed and per year last touched. The last one says which updatedBefore makes the set fit a page. A set of 50 or fewer comes back with its rows beside the counts. For a person this is the answer rather than a summary of it. "621 filed, 617 closed, 4 open, concentrated 2014-2016, mostly Backend User Interface" says what a page of 50 out of 621 cannot. Ask for it whenever the question is what somebody or some area has been about. Ask for the rows once the question is which issue to read. It costs a read per hundred issues and stops at a thousand, and it says so where it did.',
                ],
                'status' => [
                    'type' => 'string',
                    'enum' => ['open', 'closed', 'all'],
                    'default' => 'open',
                    'description' => 'Which statuses the enumeration covers. "open", the default, is the tracker\'s own unresolved set; "closed" is what it has marked closed, Rejected included; "all" is both. A question about a person needs "all". What somebody has filed over the years is mostly closed, and an enumeration that hides those answers 4 where the number is 621.',
                ],
                'limit' => [
                    'type' => 'integer',
                    'minimum' => 1,
                    'maximum' => 50,
                    'default' => 15,
                    'description' => 'How many entries come back. A search answers with at most 25 whatever you ask for. Other words reach a set that needs a page, and more of these do not. An enumeration stops at 50 a page; offset reaches the next one, and breakdown answers how a larger set spreads.',
                ],
            ],
            'oneOf' => [
                ['title' => 'Read an issue', 'required' => ['issue']],
                ['title' => 'Search', 'required' => ['query']],
                ['title' => 'Enumerate the backlog', 'required' => ['backlog']],
            ],
        ];
    }

    public static function outputSchema(): array
    {
        return Schema::object([
            'status' => Schema::answerStatus(),
            'source' => Schema::string('The host that answered: Forger, the index of the tracker, or the tracker itself where Forger did not answer. The issue URLs point at the tracker either way.'),
            'url' => Schema::string('What the call read, so you can ask the same question again by hand. A union is two reads, and both stand here with a space between them.'),
            'query' => Schema::string('The words the search sent to the tracker, so you can ask a set that looks too narrow again in other words. Empty on a read by number and on an enumeration.'),
            'placedAgainst' => Schema::string('The TYPO3 version of the installation the tool placed the names in cites against, so a verdict about a symbol has a version. Empty where the tool found no installation, and then every cited name is unplaced: a statement about this machine and not about the code.'),
            'total' => Schema::integer('How many issues matched in total, of which results contains at most limit. Where the two differ the answer is a page and not the set. A narrower filter reaches more of it, and a bigger limit does not. Zero on a read by number.'),
            'terms' => Schema::termCounts('What each word of the query reaches on its own, which says which of them emptied the answer. Two class names look alike from here and the tracker may know only one, so the tool reads this rather than guesses. It asks on a miss alone, one read per word. That is why a query contains more than one word and no more than a few. Empty otherwise, and short of the query where the tracker stopped its answers partway through it.'),
            'categories' => Schema::listOf(Schema::string(), 'Every area the core files its issues under, read from the project itself. You correct a category word that matches none or several from the answer rather than from a second call. Answered where category did not resolve to exactly one area, and where it is "*". Empty otherwise, which says nothing about the project: the project administers the vocabulary and a copy here goes stale.'),
            'categoriesUsed' => Schema::listOf(Schema::string(), 'The categories the category word resolved to, in the tracker\'s own spelling. Empty where the call named none. Empty too where the word matched none, which answers no issues and is a statement about the word rather than about the backlog.'),
            'people' => Schema::listOf(Schema::object([
                'filter' => ['type' => 'string', 'enum' => ['reportedBy', 'assignedTo', 'involving'], 'description' => 'Which argument the entry answers for.'],
                'asked' => Schema::string('The name the call passed, as it passed it.'),
                'name' => Schema::string('The person it resolved to, in the tracker\'s own spelling. Empty where it resolved to nobody, which answers no issues and is a statement about the name rather than about the backlog.'),
                'id' => Schema::integer('The tracker\'s own user id, which is what it filters by and the only thing it takes. Zero where the name resolved to nobody.'),
                'candidates' => Schema::listOf(Schema::string(), 'The people the name could have meant, where it reached more than one. A name that reaches two resolves to neither and the tool reads nothing. Two people merged into one backlog is a wrong answer nothing says is wrong. Ask again with one of these. Empty where the name resolved, and where nothing here has it. That is a name this server cannot place rather than a person who has filed nothing.'),
            ], ['filter', 'asked', 'name', 'id', 'candidates']), 'What reportedBy, assignedTo and involving resolved to, one entry per name the call passed, in that order. The tool resolves a name against the core project\'s members. Where they contain no membership, it resolves it against the reporters and assignees of the issues that name it. Empty where the call passed no name.'),
            'breakdown' => Schema::nullable([
                'type' => 'object',
                'description' => 'How the matched set spreads, where breakdown is true. Null otherwise. results contains the rows beside it where the set is complete and contains 50 or fewer.',
                'properties' => [
                    'read' => Schema::integer('How many issues the counts are over. Equal to total where the read covered the whole set.'),
                    'complete' => ['type' => 'boolean', 'description' => 'Whether that is the whole matched set. False where the bound cut the read. Then the counts are over the first issues read in the order asked for, the oldest or the longest untouched. That is a shape of that end and not of the set. Narrow the filters for the whole one.'],
                    'counts' => Schema::listOf(Schema::object([
                        'dimension' => ['type' => 'string', 'enum' => ['status', 'tracker', 'category', 'year', 'touched'], 'description' => 'The dimension the count runs over. year is the filing year, touched the year anything last moved on the issue.'],
                        'buckets' => Schema::listOf(Schema::object([
                            'name' => Schema::string('The value, or "none" for the issues that have none. An issue filed under no area is a bucket rather than a row left out, so the buckets add up to read.'),
                            'count' => Schema::integer(),
                        ], ['name', 'count']), 'The largest buckets first, and by name where two are the same size.'),
                        'withheldBuckets' => Schema::integer('How many further buckets this dimension has, zero where it has none. The tail of an area count is subsystems with one issue each.'),
                        'withheldCount' => Schema::integer('How many issues those contain together, so the listed buckets and this add up to read.'),
                    ], ['dimension', 'buckets', 'withheldBuckets', 'withheldCount']), 'One entry per dimension, always the five.'),
                ],
                'required' => ['read', 'complete', 'counts'],
            ]),
            'wordsScan' => Schema::nullable([
                'type' => 'object',
                'description' => 'What words were matched against, where the call passed words. Null otherwise.',
                'properties' => [
                    'read' => Schema::integer('How many issues the other filters selected and the words were matched against.'),
                    'complete' => ['type' => 'boolean', 'description' => 'Whether that is the whole set the other filters select. False where the read stopped at a thousand. Then total counts the matches in that part and is a floor.'],
                ],
                'required' => ['read', 'complete'],
            ]),
            'issue' => Schema::nullable([
                'type' => 'object',
                'description' => 'The issue, where status says answered and the call named a number. Null otherwise.',
                'properties' => [
                    'id' => Schema::integer(),
                    'subject' => Schema::string(),
                    'status' => Schema::string('New, Accepted, Resolved, Closed, Rejected — the tracker\'s own word.'),
                    'tracker' => Schema::string('Bug, Feature, Task, Epic.'),
                    'priority' => Schema::string(),
                    'assignedTo' => Schema::string('Who the tracker says this is assigned to, empty where nobody is. An assignee is not a promise that somebody works on it. On an issue nothing has moved on for years it is usually who last did.'),
                    'targetVersion' => Schema::string('The release the tracker schedules it for, empty where it names none.'),
                    'typo3Version' => Schema::string('The TYPO3 version the report names, which is not the version it still reproduces on.'),
                    'phpVersion' => Schema::string(),
                    'createdOn' => Schema::string(),
                    'updatedOn' => Schema::string(),
                    'url' => Schema::string('Where a person reads it.'),
                    'description' => Schema::string('The report as the reporter wrote it, which is what the reporter saw and not what the triage decided.'),
                    'relations' => Schema::listOf(self::relation(), 'Issues the tracker relates this one to, which is where it names a duplicate, a blocker, and the issue of a revert. Each gives its subject, so you decide from here which of them is worth a read, rather than from one call each.'),
                    'mentioned' => Schema::listOf(Schema::object(
                        self::cited(),
                        array_keys(self::cited()),
                    ), 'The issues the description and the comments cite and no relation names, written as #NNNN or as a URL. A relation is somebody\'s triage; this is the writer\'s own claim about prior art. On an old report that claim regularly makes the case and is regularly wrong. Read it before you frame a patch against it, and never pass this issue over as a duplicate on its strength. Only a number the tracker answered for is here, which keeps a version out of it. Empty where the texts cite nothing and where every citation is already a relation.'),
                    'reviews' => Schema::listOf(Schema::object(
                        self::knownReview(),
                        array_keys(self::knownReview()),
                    ), 'Every change on review.typo3.org the tool knows this issue to have, joined from two sources. One is the handles the description and the journal name, lifted out of the prose. The other is the changes whose commit message names the issue number, asked of the review server. Neither half contains the other, so an empty list means neither source has one. A change the prose named has the patch set and the date of that prose, while the state beside it is the review server\'s. What a reviewer objected to is the argument on the change, which is a typo3_gerrit_lookup call. An ABANDONED is grounds to read that argument rather than to pass the issue over.'),
                    'attachments' => Schema::listOf(self::attachment(), 'The files on the issue. On a report about a render these are usually screenshots and regularly where the evidence is. A comment made of !image.jpg! references reads as empty otherwise. Empty where the issue has none.'),
                    'cites' => self::cites('Read from the subject, the description and every comment, which is where a reproduction regularly names the class the description never did.'),
                    'preNamespaceNames' => Schema::listOf(Schema::string(), 'The class and file names the subject, the description and the comments write from before the core had namespaces, such as tslib_fe or class.t3lib_div.php. cites places none of them. Empty where the texts write none.'),
                    'preNamespaceNamesOwed' => Schema::string('What the caller does with preNamespaceNames, stated beside them: search for the names that outlive them. Empty where preNamespaceNames is.'),
                    'noteCount' => Schema::integer('How many comments the issue has in total.'),
                    'botNoteCount' => Schema::integer('How many of those a review bot wrote, which notes: "people" is what drops. Answered whichever value notes has. A journal full of patch-set pings that answers zero here means the list of bot names has gone stale, not that nobody pushed a patch.'),
                    'notes' => Schema::listOf(Schema::object([
                        'author' => Schema::string(),
                        'on' => Schema::string(),
                        'note' => Schema::string(),
                    ], ['author', 'on', 'note']), 'The most recent comments, oldest first. A closure, a reassignment and a "we will not do this" are here rather than in the description.'),
                ],
                'required' => ['id', 'subject', 'status', 'tracker', 'priority', 'assignedTo', 'targetVersion', 'typo3Version', 'phpVersion', 'createdOn', 'updatedOn', 'url', 'description', 'relations', 'mentioned', 'attachments', 'reviews', 'cites', 'preNamespaceNames', 'preNamespaceNamesOwed', 'noteCount', 'botNoteCount', 'notes'],
            ]),
            'results' => Schema::listOf(Schema::object([
                'issue' => Schema::integer('The issue number, which is what this tool reads whole.'),
                'subject' => Schema::string(),
                'tracker' => Schema::string('Bug, Feature, Task, Epic.'),
                'status' => Schema::string('Where it stands: New, Accepted, Under Review, Resolved, Closed, Rejected.'),
                'category' => Schema::string('The area the core files it under, empty where it names none. A search hit is a title and has none of the five fields below, so one further call reads them for the whole page. Empty here can mean that call did not reach the tracker rather than that the issue has no area.'),
                'reportedBy' => Schema::string('Who filed it. This is the dimension reportedBy selects on, and a read of it off a set answers who reports a backlog without a call per row.'),
                'assignedTo' => Schema::string('Who the tracker says this is assigned to, empty where nobody is. What it decides for a triage is whether the issue is free to take. On an old one it is usually who last touched it rather than who is on it.'),
                'createdOn' => Schema::string('When it was filed.'),
                'updatedOn' => Schema::string('When anything last moved on it, which is the measure of neglect rather than of age.'),
                'url' => Schema::string('Where a person reads it.'),
                'relations' => Schema::listOf(self::relation(), 'The issues the tracker relates this one to, each with its subject, so a row that duplicates something already decided shows without a read. Answered on an enumeration and empty on a search hit, where nothing asked for them.'),
                'attachments' => Schema::listOf(self::attachment(), 'The files on the issue, which on a report about a render are usually where the evidence is. A report whose evidence is a screenshot is a different candidate to one whose evidence is prose. Answered on an enumeration and empty on a search hit, where nothing asked for them.'),
                'cites' => self::cites('Read from the subject and the description, which is what the page contains. An enumerated row contains no comment, so a report that names its code only in one cites nothing here. Empty on a search hit, where nothing asks for it.'),
                'reviews' => Schema::listOf(Schema::object(
                    Schema::changeReference('NEW while the change is open, MERGED once it landed, ABANDONED once somebody gave it up: where it stood at the read of the page. Empty where the review server named no state.'),
                    ['change', 'status', 'url'],
                ), 'The changes whose commit message names this issue, each with the state it is in. One query to the review server reads them for the whole page. A state and not a verdict: what a reviewer objected to is the argument on the change, which is a typo3_gerrit_lookup call. An ABANDONED says to read that argument rather than pass the issue over. The approach can be the rejected part while the defect is real. Empty where nothing on the review server names the issue and where the review server did not answer, which this does not separate. Empty on a search hit too, where nothing asks for it.'),
                'reviewAbandoned' => ['type' => 'boolean', 'description' => 'True where the issue stands Under Review and every change in reviews is ABANDONED. The status then claims a review nobody runs. False everywhere else, a search hit included.'],
                'lastNoteOn' => Schema::string('When a person last wrote a comment on it, bots left out. updatedOn moves on any edit, a field somebody changed on many issues at once included, so this is the measure of attention on the stale end. Read from the journal, one read per row, on backlog "stale" alone. Empty everywhere else, and where nobody ever commented.'),
            ], ['issue', 'subject', 'tracker', 'status', 'category', 'reportedBy', 'assignedTo', 'createdOn', 'updatedOn', 'url', 'relations', 'attachments', 'cites', 'reviews', 'reviewAbandoned', 'lastNoteOn']), 'The issues the query matched or the enumeration selected, in the tracker\'s own order — nothing here ranks them. An enumerated row also has its relations, its attachments and its reviews. Those three say whether somebody answered it elsewhere or already attempted it, without a read of the whole row. Empty on a read by number.'),
            'readAt' => Schema::readAt('the tracker', Forge::CACHE_DURATION, 'updatedOn says when the issue last moved, and this says how old the read of it is. The list of areas and of people is cached for a day and does not count here.'),
            'unavailable' => Schema::unavailable([
                'source-not-answering' => 'the tracker did not answer this time.',
                'source-not-parseable' => 'something answered with a page rather than with the API, which is what '
                    . 'the bot protection in front of it looks like from here.',
            ]),
        ], ['status', 'source', 'url', 'query', 'placedAgainst', 'total', 'terms', 'categories', 'categoriesUsed', 'people', 'breakdown', 'wordsScan', 'issue', 'results', 'readAt', 'unavailable']);
    }

    /**
     * An issue the prose cites, which a relation is not.
     *
     * A relation is somebody's triage and this is the writer's own claim about
     * prior art. So the two have the same five fields and one more each.
     *
     * @return array<string, array<string, mixed>>
     */
    private static function cited(): array
    {
        return Schema::issueReference(
            'The issue the text cites.',
            'Where the cited issue stands, which is what says whether the prior art was dealt with.',
        ) + ['where' => ['type' => 'string', 'enum' => ['description', 'note'], 'description' => 'Which text cites it. A number both of them cite is a description, which is where the reporter framed the report.']];
    }

    /**
     * A change this issue has on record, with what the prose said about it.
     *
     * The row of an enumeration has the reference alone; an issue read
     * whole adds what the journal named beside it.
     *
     * @return array<string, array<string, mixed>>
     */
    private static function knownReview(): array
    {
        return Schema::changeReference('NEW while the change is open, MERGED once it landed, ABANDONED once somebody gave it up. That is where it stood at the call to the review server. Empty where the tool did not ask or the server named no state, which includes every change only the prose names.')
            + [
                'changeId' => Schema::string('The Change-Id the commit message has, empty where no note named one. typo3_gerrit_lookup takes this too, and it is what survives a rebase onto another branch.'),
                'patchSet' => Schema::integer('The highest patch set a note mentioned, zero where none did. The review server may be further along.'),
                'on' => Schema::string('The date of the last note that names this change, which is how old the reference is and not when the change last moved.'),
            ];
    }

    /**
     * One related issue, in the one shape both answers give it in.
     *
     * A row of an enumeration and an issue read whole name the same thing. A
     * caller that reads two shapes for it reads the second one wrong.
     *
     * @return array<string, mixed>
     */
    private static function relation(): array
    {
        $properties = Schema::issueReference('The other issue.', 'Where the other issue stands.')
            + ['relation' => Schema::string('duplicates, relates, blocked, precedes.')];

        return Schema::object($properties, array_keys($properties));
    }

    /**
     * The code a report names, as the section an issue read whole prints it
     * in: one line per name, with where it is.
     *
     * @param list<array<string, mixed>> $cites
     * @return list<string>
     */
    private static function citedSection(array $cites, string $version): array
    {
        if ($cites === []) {
            return [];
        }

        $lines = [
            '',
            sprintf('## Code this report names (%d)', count($cites)),
            'Where each of them is in the packages this installation ships'
                . ($version !== '' ? ', at TYPO3 ' . $version : '')
                . '. That is where a symbol is and not whether the defect still reproduces: a report whose names are'
                . ' all gone is a candidate to drop, and one whose names all stand is a candidate to read. A name'
                . ' nothing here could place is unplaced rather than gone.' . self::placedNowhere(),
        ];
        foreach ($cites as $entry) {
            $lines[] = '- ' . implode(' · ', array_filter([
                self::citedName($entry),
                self::stands($entry),
                implode(', ', array_column($entry['in'], 'path')),
            ]));
        }

        return $lines;
    }

    /**
     * The same names on one line, which is what a row of an enumeration has
     * room for. The paths are in the data either way.
     *
     * @param list<array<string, mixed>> $cites
     */
    public static function citedLine(array $cites): string
    {
        $shown = array_slice($cites, 0, self::CITED_PER_ROW);

        return 'Cites: ' . implode(' · ', [
            ...array_map(
                static fn(array $entry): string => implode(' — ', array_filter([self::citedName($entry), self::stands($entry)])),
                $shown,
            ),
            ...(count($cites) > count($shown) ? [sprintf('and %d more in the data', count($cites) - count($shown))] : []),
        ]);
    }

    /**
     * Why every name came back unplaced, where that is what happened.
     *
     * The states alone read as a statement about the code, and this one is
     * about the machine. A client started outside an installation has nothing
     * to place a name in and nothing about the list says so.
     */
    private static function placedNowhere(): string
    {
        return Instance::isAvailable()
            ? ''
            : ' No installation was found from here, so every name is unplaced: this is what the reports name and'
                . ' not what is still there.';
    }

    /** @param array<string, mixed> $entry */
    private static function citedName(array $entry): string
    {
        return $entry['name'] . ($entry['method'] !== '' ? '::' . $entry['method'] : '');
    }

    /**
     * What one cited name's state says, in the words a triage decides on.
     *
     * Empty for an unplaced name where no installation was found. The header
     * says that once for every name, and a suffix on each reads as "removed".
     *
     * @param array<string, mixed> $entry
     */
    private static function stands(array $entry): string
    {
        $extensions = implode(' and ', array_unique(array_column($entry['in'], 'extension')));

        return match (true) {
            $entry['state'] === CitedCode::SHIPPED => 'shipped by ' . $extensions,
            $entry['state'] === CitedCode::UNPLACED => Instance::isAvailable() ? 'no installed package declares it' : '',
            $entry['in'] !== [] => $extensions . ' ships the class and not the method',
            default => 'no installed package ships it',
        };
    }

    /**
     * The code a report names, in the one shape both answers give it in.
     *
     * What a caller does with it is rank candidates, so the field says where a
     * symbol stands and stops there, `D-ANS-122`. The two ways it may not read
     * stand on the states themselves, because that is where a client reads
     * them.
     *
     * @return array<string, mixed>
     */
    private static function cites(string $read): array
    {
        return Schema::listOf(Schema::object([
            'name' => Schema::string('The class, or the path of the file, as the report names it: a namespace without the backslash in front, and a path from typo3/sysext/.'),
            'kind' => [
                'type' => 'string',
                'enum' => [CitedCode::QUALIFIED, CitedCode::UNQUALIFIED, CitedCode::FILE],
                'description' => 'How the report named it. "qualified" is a class with its namespace, which places it without a guess. "unqualified" is a bare class name, placed by the name of its file. It can land on a package the report was never about, and one that matches two packages names both. The tool takes a bare name only where the report marks it as code or an installed package ships one under it. A capitalised word is as often the label of a button. "file" is a path in the core tree, as a pasted stack trace writes it.',
            ],
            'method' => Schema::string('The method the report names on that class, empty where it names none. A ::class and a ::CONSTANT are not one, and the answer gives the class alone.'),
            'state' => [
                'type' => 'string',
                'enum' => [CitedCode::SHIPPED, CitedCode::NOT_SHIPPED, CitedCode::UNPLACED],
                'description' => '"shipped" is a name an installed package contains, the method included where the report named one. "notShipped" is a name nothing installed contains. A name the core removed and one from an extension you never installed look the same, and the report does not tell the two apart. Where in has entries, the class stands and the method named on it does not. "unplaced" is a name the tool could not place at all: no installed package declares the namespace, or there is no installation to read here. Never read unplaced as gone.',
            ],
            'in' => Schema::listOf(Schema::object([
                'extension' => Schema::string('The extension key of the package that contains it.'),
                'path' => Schema::string('Where the file sits, from the installation root, so you open it without a search.'),
            ], ['extension', 'path']), 'Where the tool found it, one entry per package that contains it. Several where a bare name matches more than one, and the choice between those is the caller\'s. Empty where the tool found nothing and where nothing could place it.'),
        ], ['name', 'kind', 'method', 'state', 'in']), 'The classes, methods and core files this report names, each with where it is in the packages this installation ships. A stale issue\'s status has not moved by definition, so this is what says a 2015 report is about code rewritten since. Read it before you open the checkout, as where a symbol is rather than whether the defect reproduces. ' . $read . ' Empty where the text names none, which is the ordinary case for a report about a TCA key, a TypoScript path or a table column.');
    }

    /**
     * One file attached to an issue, in the one shape both answers give it in.
     *
     * @return array<string, mixed>
     */
    private static function attachment(): array
    {
        return Schema::object([
            'filename' => Schema::string('The file name of the upload, which is also how a comment refers to it: Redmine writes an inline image as !name.png! and says nothing else about it.'),
            'contentType' => Schema::string('image/png, image/jpeg, text/plain.'),
            'size' => Schema::integer('Bytes.'),
            'on' => Schema::string('The date of the upload, which says which comment it belongs to.'),
            'url' => Schema::string('Where the file itself is. It answers without a credential, and the read is the caller\'s: nothing here fetches or transcribes one.'),
        ], ['filename', 'contentType', 'size', 'on', 'url']);
    }

    /** @param array<string, mixed> $args */
    public static function answer(array $args): ToolResult
    {
        $issue = is_int($args['issue'] ?? null) ? $args['issue'] : 0;
        $query = is_string($args['query'] ?? null) ? trim($args['query']) : '';
        $backlog = is_string($args['backlog'] ?? null) ? trim($args['backlog']) : '';
        $limit = is_int($args['limit'] ?? null) ? $args['limit'] : 15;
        $reportedBy = is_string($args['reportedBy'] ?? null) ? trim($args['reportedBy']) : '';
        $assignedTo = is_string($args['assignedTo'] ?? null) ? trim($args['assignedTo']) : '';
        $involving = is_string($args['involving'] ?? null) ? trim($args['involving']) : '';

        if ($issue > 0) {
            return self::read($issue, is_string($args['notes'] ?? null) ? trim($args['notes']) : 'all');
        }
        // A person filter narrows the enumeration and the schema says so. One
        // without `backlog` is a call no schema allows. What a client that
        // validates nothing would otherwise reach is a search for the empty
        // string rather than the question it plainly asked.
        if ($backlog !== '' || $reportedBy !== '' || $assignedTo !== '' || $involving !== '') {
            return self::enumerated(
                $backlog !== '' ? $backlog : 'oldest',
                is_string($args['tracker'] ?? null) ? trim($args['tracker']) : '',
                is_string($args['category'] ?? null) ? trim($args['category']) : '',
                is_string($args['createdBefore'] ?? null) ? trim($args['createdBefore']) : '',
                is_string($args['createdSince'] ?? null) ? trim($args['createdSince']) : '',
                is_string($args['updatedBefore'] ?? null) ? trim($args['updatedBefore']) : '',
                $limit,
                is_string($args['status'] ?? null) ? trim($args['status']) : 'open',
                $reportedBy,
                $assignedTo,
                $involving,
                ($args['breakdown'] ?? false) === true,
                is_string($args['words'] ?? null) ? trim($args['words']) : '',
                is_int($args['offset'] ?? null) ? max(0, $args['offset']) : 0,
            );
        }

        return self::searched($query, $limit);
    }

    /** One issue, whole, which is what a number asks for. */
    private static function read(int $issue, string $notes): ToolResult
    {
        $forge = new IssueTracker();
        $answer = $forge->issue($issue, $notes);

        $data = [
            'status' => $answer['status'],
            'source' => $forge->source(),
            'url' => $answer['url'],
            'query' => '',
            'placedAgainst' => Instance::typo3Version() ?? '',
            'total' => 0,
            'terms' => [],
            'categories' => [],
            'categoriesUsed' => [],
            'people' => [],
            'breakdown' => null,
            'wordsScan' => null,
            'issue' => $answer['issue'],
            'results' => [],
            'readAt' => $forge->readAt(),
            'unavailable' => Unreachable::of($answer['cause'], self::UNREACHABLE),
        ];

        if ($answer['status'] === 'unavailable') {
            return ToolResult::create('TYPO3 issue tracker: ' . $answer['url'] . "\nCould not answer: " . $data['unavailable']['reason'], $data);
        }
        if ($answer['status'] === 'empty') {
            return ToolResult::create('TYPO3 issue tracker: no issue ' . $issue . ' at ' . $forge->source() . '.', $data);
        }

        $found = $answer['issue'];
        $lines = [
            sprintf('#%d %s', $found['id'], $found['subject']),
            sprintf('%s · %s · priority %s · %s', $found['tracker'], $found['status'], $found['priority'], $found['url']),
        ];
        $lines[] = $found['assignedTo'] !== ''
            ? 'Assigned to ' . $found['assignedTo'] . ' — which says what the tracker records and not that somebody is working on it.'
            : 'Assigned to nobody.';
        if ($found['targetVersion'] !== '') {
            $lines[] = 'Target version: ' . $found['targetVersion'];
        }
        if ($found['typo3Version'] !== '') {
            $lines[] = 'Reported against TYPO3 ' . $found['typo3Version']
                . ($found['phpVersion'] !== '' ? ', PHP ' . $found['phpVersion'] : '')
                . ' — which is what the reporter had, not what it still reproduces on.';
        }
        foreach ($found['relations'] as $relation) {
            $lines[] = self::relationLine($relation);
        }
        // Beside the relations and on every issue that has one, because a
        // citation says the same kind of thing. Where `relations` is empty this
        // is the whole of what the answer had to say about prior art, which is
        // the sentence behind `D-ANS-123`.
        $due = [];
        if ($found['mentioned'] !== []) {
            $lines[] = $due[] = 'Cited in the text below and filed as no relation, so this is the writer\'s own'
                . ' claim about prior art rather than somebody\'s triage. It is regularly wrong: read it before framing'
                . ' a patch against it, and never pass this issue over as a duplicate of it.';
            foreach ($found['mentioned'] as $mention) {
                $lines[] = sprintf(
                    'Mentioned in the %s: #%d — %s',
                    $mention['where'],
                    $mention['issue'],
                    implode(' · ', array_filter([$mention['tracker'], $mention['status'], $mention['subject'], $mention['url']])),
                );
            }
        }
        $lines[] = '';
        $lines[] = '## Reported';
        $lines[] = $found['description'];
        array_push($lines, ...self::citedSection($found['cites'], $data['placedAgainst']));
        if ($found['preNamespaceNames'] !== []) {
            $lines[] = '';
            $lines[] = 'Pre-namespace names: ' . implode(', ', $found['preNamespaceNames']);
            $lines[] = $found['preNamespaceNamesOwed'];
        }
        if ($found['reviews'] !== []) {
            $lines[] = '';
            $lines[] = sprintf('## Changes on review.typo3.org (%d)', count($found['reviews']));
            $due[] = 'What a reviewer objected to is the argument on the change — pass the number as change to'
                . ' typo3_gerrit_lookup, or the Change-Id, which is what survives a rebase onto another branch.';
            $lines[] = 'Two sources joined: the handles the report and the comments name, and the changes whose commit'
                . ' message names this issue, asked of the review server. Neither half contains the other, so this'
                . ' list being empty is what says no change is in flight. A patch set and a date are what the prose'
                . ' said the day it was written; the state beside them is where the change stood just now. '
                . end($due);
            foreach ($found['reviews'] as $review) {
                $lines[] = '- ' . implode(' · ', array_filter([
                    $review['change'] > 0 ? 'change ' . $review['change'] : '',
                    $review['status'],
                    $review['patchSet'] > 0 ? 'patch set ' . $review['patchSet'] : '',
                    $review['changeId'],
                    $review['on'] !== '' ? 'named ' . substr($review['on'], 0, 10) : '',
                    $review['url'],
                ]));
            }
        }
        if ($found['attachments'] !== []) {
            $lines[] = '';
            $lines[] = sprintf('## Attachments (%d)', count($found['attachments']));
            $lines[] = 'On a report about rendering these are usually where the evidence is, and Redmine writes an'
                . ' inline image into a comment as !filename! — so a comment below that is nothing but a filename is'
                . ' referring to one of these. Read the ones the report turns on; this server does not fetch them.';
            foreach ($found['attachments'] as $file) {
                $lines[] = sprintf(
                    '- %s · %s · %s',
                    $file['filename'],
                    implode(' · ', array_filter([
                        $file['contentType'],
                        $file['size'] > 0 ? sprintf('%.0f kB', $file['size'] / 1000) : '',
                        $file['on'] !== '' ? substr($file['on'], 0, 10) : '',
                    ])),
                    $file['url'],
                );
            }
        }
        if ($found['notes'] !== []) {
            $lines[] = '';
            $lines[] = sprintf('## Comments (%d of %d, oldest first)', count($found['notes']), $found['noteCount']);
            $lines[] = 'What was decided is here rather than above.';
            if ($notes === 'people') {
                $lines[] = sprintf(
                    '%d of them a review bot wrote and they were dropped. The changes they named are above. Ask for'
                        . ' notes "all" to read them; a count of 0 on an issue with patch-set pings means this filter'
                        . ' does not know the bot that wrote them.',
                    $found['botNoteCount'],
                );
            }
            foreach ($found['notes'] as $note) {
                $lines[] = '';
                $lines[] = sprintf('**%s**, %s', $note['author'], $note['on']);
                $lines[] = $note['note'];
            }
        }

        return ToolResult::create(implode("\n", $lines), $data, $due);
    }

    /**
     * One relation, with the subject that decides whether to read it and the
     * URL that reaches it. So which of them is worth an issue read settles here
     * rather than after a read of all of them. The number a reader repeats
     * comes with where it points (`D-ANS-103`). Apart from the two answers that
     * print it so a test can run it without a tracker.
     *
     * @param array<string, mixed> $relation
     */
    public static function relationLine(array $relation): string
    {
        return sprintf(
            'Relation: %s #%d — %s',
            $relation['relation'],
            $relation['issue'],
            implode(' · ', array_filter([$relation['tracker'], $relation['status'], $relation['subject'], $relation['url']])),
        );
    }

    /**
     * The issues a set of words matches, with what a caller has to know about
     * the set. These words found it, and other words find other issues.
     *
     * An empty answer is where that matters most. A report in other words is
     * invisible to a word match. So no match is a statement about the query and
     * never about whether the bug has a report, `D-ANS-038`. What it offers is
     * the other way in and not other words. `backlog`, as a call to compose,
     * `R-ANS-006`, and which end of it is `D-ANS-116`. Which of the caller's
     * own words emptied it comes from the tracker rather than from a guess.
     */
    private static function searched(string $query, int $limit): ToolResult
    {
        $forge = new IssueTracker();
        $answer = $forge->search($query, $limit);

        $data = [
            'status' => $answer['status'],
            'source' => $forge->source(),
            'url' => $answer['url'],
            'query' => $answer['query'],
            'placedAgainst' => '',
            'total' => $answer['total'],
            'terms' => $answer['terms'],
            'categories' => [],
            'categoriesUsed' => [],
            'people' => [],
            'breakdown' => null,
            'wordsScan' => null,
            'issue' => null,
            'results' => $answer['results'],
            'readAt' => $forge->readAt(),
            'unavailable' => Unreachable::of($answer['cause'], self::UNREACHABLE),
        ];

        if ($answer['status'] === 'unavailable') {
            return ToolResult::create(
                'TYPO3 issue tracker, searched for "' . $answer['query'] . "\"\nCould not answer: " . $data['unavailable']['reason'],
                $data,
            );
        }
        if ($answer['status'] === 'empty') {
            return ToolResult::create(implode("\n", array_merge(
                [
                    'TYPO3 issue tracker: no issue matches "' . $answer['query'] . '" at ' . $forge->source() . '.',
                    'These words matched nothing, which is not that nobody reported it: an issue worded differently is '
                        . 'invisible to a full-text search.',
                    $forge->source() === Forger::HOST
                        ? 'Forger finds any of the words with their stems, so no word of the query is in any issue it contains.'
                        : 'Every word has to be in the same issue, so one word nobody wrote empties the answer whatever '
                            . 'else is in it.',
                ],
                self::reached($answer['terms']),
                self::EMPTY_SEARCH,
            )), $data, self::EMPTY_SEARCH);
        }

        $lines = [
            sprintf('TYPO3 issue tracker: %d issues match "%s"', count($answer['results']), $answer['query']),
            'A full-text match over subject, description and comments, '
                . ($forge->source() === Forger::HOST
                    ? 'on any of the words with their stems, ranked by Forger\'s relevance.'
                    : 'in the tracker\'s own order and unranked.')
                . ' Another wording finds another set, so this is which issues mention it rather than which one it'
                . ' duplicates. ' . self::SEARCH_HIT[0],
            self::SEARCH_HIT[1],
        ];
        foreach ($answer['results'] as $hit) {
            $lines[] = '';
            $lines[] = sprintf('## #%d %s', $hit['issue'], $hit['subject']);
            // The tracker and the status where the title gave them, which is
            // every hit the tracker words as it words its own. The area, the
            // assignee and the two dates where the fields behind them were in
            // reach.
            $lines[] = implode(' · ', array_filter([
                $hit['tracker'],
                $hit['status'],
                $hit['category'],
                $hit['reportedBy'] !== '' ? 'filed by ' . $hit['reportedBy'] : '',
                $hit['assignedTo'] !== '' ? 'assigned to ' . $hit['assignedTo'] : '',
                $hit['createdOn'] !== '' ? 'filed ' . substr($hit['createdOn'], 0, 10) : '',
                $hit['updatedOn'] !== '' ? 'last touched ' . substr($hit['updatedOn'], 0, 10) : '',
                $hit['url'],
            ]));
        }

        return ToolResult::create(implode("\n", $lines), $data, self::SEARCH_HIT);
    }

    /**
     * What each word reached on its own, which is what says which of them
     * emptied the answer.
     *
     * The generic advice cannot. It names a class as the kind of term that
     * empties a query. On the query behind this one class name reached five
     * issues while the other reached none (`D-ANS-038`). So the counts lead and
     * the advice is what remains where none came in.
     *
     * @param list<array{term: string, matchCount: int}> $terms
     * @return list<string>
     */
    private static function reached(array $terms): array
    {
        if ($terms === []) {
            return ['Ask again with the two or three words that name the subject: a term nobody would have written — '
                . 'a method name, a class — is regularly the one that emptied it.'];
        }

        $absent = [];
        $narrowest = null;
        foreach ($terms as $term) {
            if ($term['matchCount'] === 0) {
                $absent[] = '"' . $term['term'] . '"';
            } elseif ($narrowest === null || $term['matchCount'] < $narrowest['matchCount']) {
                $narrowest = $term;
            }
        }

        $lines = [sprintf('Asked one word at a time: %s.', implode(' · ', array_map(
            static fn(array $term): string => sprintf('"%s" reaches %d', $term['term'], $term['matchCount']),
            $terms,
        )))];
        if ($absent !== []) {
            $lines[] = sprintf(
                'No issue on the tracker contains %s. A query %s is in is empty whatever else is in it, so drop %s.',
                implode(' or ', $absent),
                count($absent) === 1 ? 'it' : 'one of them',
                count($absent) === 1 ? 'it' : 'them',
            );
        }
        if ($narrowest !== null) {
            $lines[] = sprintf(
                '"%s" is the narrowest of the rest and reaches something: ask it on its own, then read the subjects.',
                $narrowest['term'],
            );
        }

        return $lines;
    }

    /**
     * The workflow a caller with a page of the backlog is in, and the reads
     * that decide a row.
     *
     * `D-SKL-038` is the placement, in the shape `GerritLookup::workflow()`
     * took, and `D-SKL-031` the five reads. The two calls named with them are
     * the ones `feedback/2026-08-24-173116` says it never made. The `issue`
     * form takes none of this, and neither does the recent end. A caller who
     * ordered by `newest` asks whether a defect has a report already. The
     * choice from the page is the one step that question cannot pass on
     * (`D-ANS-116`). Apart from `answer()` so a test can run it without a
     * tracker.
     */
    public static function workflow(string $status, string $order): ?string
    {
        if ($status !== 'answered' || !in_array(trim($order), ['oldest', 'stale'], true)) {
            return null;
        }

        return "## What a page of the backlog opens\n"
            . '`typo3-core-issue-triage` is the workflow a caller with this page is in, and opening it comes '
            . 'before deciding anything about a row. Pass the page on rather than choosing from it: triaging a '
            . 'backlog and triaging one issue are two jobs, and the second takes a number. Where the choice is '
            . "yours, read these in order and stop at the first that decides:\n"
            . '- What has already happened to it. The row names the change and the state it is in; the '
            . 'reading is the argument under that state. `typo3_gerrit_lookup` answers it by the number, before '
            . "the checkout is opened, and an ABANDONED is grounds to read it rather than to pass the row over.\n"
            . '- Whether the code it names is still there. The row lists every class, method and core file its text '
            . 'cites with where each is in the packages installed here, so a report whose names are all gone is '
            . "settled without opening the checkout. A name it could not place decides nothing.\n"
            . '- The category, against the branch you are standing on. One naming a subsystem the branch no longer '
            . "ships settles the issue unread.\n"
            . '- Where the symptom appears. A rendered fragment, a stored row or a resolved value needs no '
            . "installation; one that shows only after a backend interaction needs one standing up.\n"
            . '- How far the mechanism reaches. One class and the behaviour in it is the settleable shape, and '
            . "several with the order between them is an interaction.\n"
            . '- What the suite already models. A case added to a test file that exists is a reproduction with no '
            . "fixture to build.\n"
            . '`typo3_changelog_lookup` is what says whether the area was reworked since, which is what turns a valid '
            . 'report into one about code that is gone. Say which reading decided, and say of the rows you passed '
            . 'over that you passed over them.';
    }

    /**
     * The shape of a set rather than a page of it, which for a person is the
     * answer and not a summary of one.
     *
     * A page of 50 out of 621 leaves the rest reachable by nothing. There are
     * no other words to narrow a person's history by. Every filter that would
     * make it fit answers a smaller question than the one asked
     * (`feedback/2026-08-19-134651`).
     *
     * @param array<string, mixed> $breakdown
     */
    private static function shaped(array $breakdown, int $total, string $selection, bool $withRows): string
    {
        $lines = [
            sprintf('TYPO3 issue tracker: %d %s', $total, $selection),
            $breakdown['complete']
                ? sprintf('Counted over all %d of them, as the shape of the set rather than its rows.', $breakdown['read'])
                : sprintf(
                    'Counted over %d of %d — the read stops there. That is one end of the set and not a shape of the'
                        . ' whole of it, so narrow the filters before reading anything off the proportions.',
                    $breakdown['read'],
                    $total,
                ),
            $withRows
                ? 'The set fits a page, so its rows follow the counts.'
                : 'Ask again without breakdown, narrowed to the part this points at, for the issues themselves.',
        ];
        foreach ($breakdown['counts'] as $counted) {
            $named = implode(' · ', array_map(
                static fn(array $bucket): string => $bucket['name'] . ' ' . $bucket['count'],
                $counted['buckets'],
            ));
            $lines[] = sprintf(
                '%s: %s%s',
                match ($counted['dimension']) {
                    'status' => 'Status',
                    'tracker' => 'Tracker',
                    'category' => 'Area',
                    'touched' => 'Last touched in',
                    default => 'Filed in',
                },
                $named !== '' ? $named : 'nothing',
                $counted['withheldBuckets'] > 0
                    ? sprintf(' · and %d more containing %d', $counted['withheldBuckets'], $counted['withheldCount'])
                    : '',
            );
        }

        return implode("\n", $lines);
    }

    /**
     * How the selection names the person one of the two filters resolved to.
     *
     * @param list<array<string, mixed>> $people
     */
    private static function filedBy(array $people, string $filter): string
    {
        foreach ($people as $person) {
            if ($person['filter'] === $filter && $person['name'] !== '') {
                return match ($filter) {
                    'reportedBy' => 'filed by ',
                    'assignedTo' => 'assigned to ',
                    default => 'filed by or assigned to ',
                } . $person['name'];
            }
        }

        return '';
    }

    /**
     * The issues of the core project, in the order of the caller's question
     * about them.
     *
     * What this must tell a caller beyond the entries is the size of what it
     * looks at. A backlog
 answers a filter with thousands. A page of thirty read as
     * the set is a triage that believes it has seen the problem. So the count
     * of everything that matched leads, and where it is larger than the page
     * the answer says which way to make it smaller. A narrower filter and not a
     * larger limit, because the order is the tracker's and more of it is more
     * of the same end.
     */
    private static function enumerated(
        string $order,
        string $tracker,
        string $category,
        string $createdBefore,
        string $createdSince,
        string $updatedBefore,
        int $limit,
        string $status,
        string $reportedBy,
        string $assignedTo,
        string $involving,
        bool $breakdown,
        string $words,
        int $offset,
    ): ToolResult {
        $forge = new IssueTracker();
        $answer = $forge->backlog(
            order: $order,
            tracker: $tracker,
            category: $category,
            createdBefore: $createdBefore,
            createdSince: $createdSince,
            updatedBefore: $updatedBefore,
            limit: $limit,
            status: $status,
            reportedBy: $reportedBy,
            assignedTo: $assignedTo,
            involving: $involving,
            breakdown: $breakdown,
            words: $words,
            offset: $offset,
        );

        $data = [
            'status' => $answer['status'],
            'source' => $forge->source(),
            'url' => $answer['url'],
            'query' => '',
            'placedAgainst' => Instance::typo3Version() ?? '',
            'total' => $answer['total'],
            'terms' => [],
            'categories' => $answer['categories'],
            'categoriesUsed' => $answer['categoriesUsed'],
            'people' => $answer['people'],
            'breakdown' => $answer['breakdown'],
            'wordsScan' => $answer['wordsScan'],
            'issue' => null,
            'results' => $answer['results'],
            'readAt' => $forge->readAt(),
            'unavailable' => Unreachable::of($answer['cause'], self::UNREACHABLE),
        ];

        $narrowed = implode(', ', array_filter([
            $tracker !== '' ? 'tracker ' . $tracker : '',
            $answer['categoriesUsed'] !== [] ? 'in ' . implode(' and ', $answer['categoriesUsed']) : '',
            $words !== '' ? 'about any of "' . $words . '"' : '',
            self::filedBy($answer['people'], 'reportedBy'),
            self::filedBy($answer['people'], 'assignedTo'),
            self::filedBy($answer['people'], 'involving'),
            $createdSince !== '' ? 'filed since ' . $createdSince : '',
            $createdBefore !== '' ? 'filed before ' . $createdBefore : '',
            $updatedBefore !== '' ? 'untouched since ' . $updatedBefore : '',
        ]));
        $selection = match ($status) {
            'closed' => 'closed issues of the TYPO3 Core project',
            'all' => 'issues of the TYPO3 Core project whatever their status',
            default => 'open issues of the TYPO3 Core project',
        }
        . ($narrowed !== '' ? ', ' . $narrowed : '')
        . ', ' . match ($order) {
            'stale' => 'longest untouched first',
            'newest' => 'newest filed first',
            default => 'oldest filed first',
        };

        if ($answer['status'] === 'unavailable') {
            return ToolResult::create(
                'TYPO3 issue tracker, ' . $selection . "\nCould not answer: " . $data['unavailable']['reason'],
                $data,
            );
        }
        // The areas the caller asked for rather than a correction into them.
        // What a report filed by hand needs is the tracker's own spelling.
        // Until this the only way to it was a word wrong enough to fail
        // (`D-KNW-113`).
        if ($category === IssueTracker::EVERY_AREA) {
            return ToolResult::create(
                'TYPO3 issue tracker: the ' . count($answer['categories']) . ' areas the core files its issues'
                . " under, read from the project itself. No issue was read.\n"
                . 'The spelling here is what the Category field of a new issue takes, and passing one of these as '
                . "category enumerates what stands open in it.\n"
                . 'An area is where an issue was filed and not everything it is about, so a report about one subject '
                . "regularly sits under another.\n"
                . implode(', ', $answer['categories']),
                $data,
            );
        }
        // A word that named no category is a different answer to a filter that
        // excluded everything. To read it as an empty backlog is the one
        // mistake this path can make.
        if ($category !== '' && $answer['categoriesUsed'] === []) {
            return ToolResult::create(
                'TYPO3 issue tracker: "' . $category . '" names no area the core files issues under, so nothing was'
                . " read. That is about the word and not about the backlog.\nThe areas are: "
                . implode(', ', $answer['categories']),
                $data,
            );
        }
        // A name that named nobody is a different answer to a filter that
        // excluded everything, the same way a word that names no area is. The
        // set it would otherwise get is the backlog of everybody.
        foreach ($answer['people'] as $person) {
            if ($person['id'] > 0) {
                continue;
            }

            return ToolResult::create(
                'TYPO3 issue tracker: "' . $person['asked'] . '" as ' . $person['filter'] . ' names '
                . ($person['candidates'] === [] ? 'nobody this server can place' : 'more than one person')
                . ", so nothing was read. That is about the name and not about the backlog.\n"
                . ($person['candidates'] === []
                    ? 'A name is resolved against the core project\'s members, and against the people the issues'
                        . ' with that name were filed by or handed to. Somebody who is neither is not reachable'
                        . ' by name here: read one issue of theirs and take the person off it.'
                    : 'Ask again with one of: ' . implode(', ', $person['candidates'])),
                $data,
            );
        }
        if ($answer['status'] === 'empty') {
            return ToolResult::create(
                'TYPO3 issue tracker: nothing matches ' . $selection . ".\n"
                . 'The filters excluded everything, which is an answer about them and not about the backlog. '
                . self::WIDEN . self::scanned($answer['wordsScan'], $answer['total']),
                $data,
                [self::WIDEN],
            );
        }

        if ($answer['breakdown'] !== null) {
            $lines = [self::shaped($answer['breakdown'], $answer['total'], $selection, $answer['results'] !== [])];
            $scanned = self::scanned($answer['wordsScan'], $answer['total']);
            if ($scanned !== '') {
                $lines[] = ltrim($scanned);
            }
            if ($answer['results'] !== []) {
                $lines = [...$lines, ...self::rows($answer['results'])];
            }

            return ToolResult::create(implode("\n", $lines), $data);
        }

        $due = [];
        $shown = count($answer['results']);
        $lines = [
            $offset > 0
                ? sprintf('TYPO3 issue tracker: %d to %d of %d %s', $offset + 1, $offset + $shown, $answer['total'], $selection)
                : sprintf('TYPO3 issue tracker: %d of %d %s', $shown, $answer['total'], $selection),
        ];
        $scanned = self::scanned($answer['wordsScan'], $answer['total']);
        if ($scanned !== '') {
            $lines[] = ltrim($scanned);
        }
        if ($offset + $shown >= $answer['total']) {
            $lines[] = $offset > 0 ? 'That is the last page of the set on these filters.' : 'That is the whole set on these filters.';
        } elseif ($answer['people'] !== []) {
            // Other words narrow a backlog and nothing narrows a person's
            // history. Every filter that would make it fit answers a smaller
            // question than the one asked (`feedback/2026-08-19-134651`).
            $lines[] = sprintf(
                'This is a page and not the set. offset=%d reads the next page, and breakdown answers how the whole set'
                    . ' is distributed — a tracker or a date answers a smaller question than the one asked.',
                $offset + $shown,
            );
        } elseif ($order === 'newest') {
            // The narrower filter that reaches the rest of this end is a later
            // day and never an earlier one. That is what the sentence below
            // would have said (`D-ANS-116`).
            $lines[] = 'This is a page and not the set, and what it leaves out is older than its last row. A question'
                . ' about whether something has been reported is settled by a whole window rather than by more of this'
                . ' page: pass createdSince from the day the defect could first have been reported — a later day where'
                . ' you passed one already — until total and the rows agree, and then the subjects here are every issue'
                . ' filed since that day.';
        } else {
            $lines[] = sprintf(
                'This is a page and not the set. offset=%d reads the next page. words narrows it to a topic, and a'
                    . ' narrower filter — an earlier date, one tracker — to a part of it. breakdown answers how the whole'
                    . ' of it is distributed.',
                $offset + $shown,
            );
        }
        $lines[] = $due[] = $order === 'newest'
            ? 'A subject that reads like yours is a candidate and never a duplicate: read it whole by passing its'
                . ' number as issue, and what it actually reports is decided there. Nothing here decides that for you.'
            : 'Age is a candidate and never a finding: read one whole by passing its number as issue, and what it'
                . ' still claims is established in the checkout rather than off this list.';
        $due[] = 'An ABANDONED change on a row is grounds to read the argument on it with typo3_gerrit_lookup, where'
            . ' the objection was written down and is regularly to the approach rather than to the defect.';
        $lines[] = 'A row shows what the page came back with: the issues it is filed against, the files hanging off'
            . ' it, and the changes on review.typo3.org whose commit message names it, each with the state it is in.'
            . ' That state is where a change is and not a verdict on the issue: an ABANDONED one is grounds to read'
            . ' the argument on it with typo3_gerrit_lookup, where the objection was written down and is regularly to'
            . ' the approach rather than to the defect. A row with no such line is one nothing there names — or one the'
            . ' review server did not answer for, which this list does not separate.';
        // Only where a row names something. A page whose reports are all about
        // a TCA key or a TypoScript path has no such line to read.
        if (array_filter(array_column($answer['results'], 'cites')) !== []) {
            $lines[] = 'A row that names code lists it: the classes, methods and core files its own text cites,'
                . ' each with whether the packages installed here still contain it'
                . ($data['placedAgainst'] !== '' ? ', at TYPO3 ' . $data['placedAgainst'] : '')
                . '. A report whose names are all gone is a candidate to drop without opening the checkout, and one'
                . ' whose names all stand is a candidate to read. It is read from the subject and the description,'
                . ' because the page contains no comment, and a name it could not place is unplaced rather than gone.'
                . self::placedNowhere();
        }
        if ($answer['categoriesUsed'] !== []) {
            // Where the reporter filed it, which is not everything about the
            // subject. Three of the RTE reports a session searched for on
            // 2026-08-05 sat under System/Bootstrap/Configuration and under
            // Link Handling.
            $lines[] = $due[] = 'An area is where an issue was filed and not everything it is about. A report about this one'
                . ' regularly sits under another area, so what came back is a floor rather than the set — query the'
                . ' words as well where the question is about a subject. An issue with no Category at all is in no'
                . ' area, and thousands of the open bugs have none, so no wording
 of this reaches one: ask again'
                . ' without category, narrowed by createdSince instead, where the question is whether it was reported.';
        }
        if ($order === 'stale') {
            $lines[] = 'On this end a row also says when a person last commented. last touched moves on any edit, a field'
                . ' somebody changed on many issues at once included, so the comment is the measure of attention.';
        }
        $lines = [...$lines, ...self::rows($answer['results'])];
        // Under the rows and nowhere else. A breakdown returned above contains no
        // candidates, and the paths that answered nothing have no row to decide.
        $workflow = self::workflow($answer['status'], $order);
        if ($workflow !== null) {
            $lines[] = '';
            $lines[] = $workflow;
            $due[] = substr($workflow, strpos($workflow, "\n") + 1);
        }

        return ToolResult::create(implode("\n", $lines), $data, $due);
    }

    /**
     * One block per issue of an enumeration.
     *
     * @param list<array<string, mixed>> $results
     * @return list<string>
     */
    private static function rows(array $results): array
    {
        $lines = [];
        foreach ($results as $entry) {
            $lines[] = '';
            $lines[] = sprintf('## #%d %s', $entry['issue'], $entry['subject']);
            $lines[] = implode(' · ', array_filter([
                $entry['tracker'],
                $entry['status'],
                $entry['category'],
                $entry['reportedBy'] !== '' ? 'filed by ' . $entry['reportedBy'] : '',
                $entry['assignedTo'] !== '' ? 'assigned to ' . $entry['assignedTo'] : 'unassigned',
                $entry['createdOn'] !== '' ? 'filed ' . substr($entry['createdOn'], 0, 10) : '',
                $entry['updatedOn'] !== '' ? 'last touched ' . substr($entry['updatedOn'], 0, 10) : '',
                $entry['lastNoteOn'] !== '' ? 'last comment ' . substr($entry['lastNoteOn'], 0, 10) : '',
                $entry['url'],
            ]));
            foreach ($entry['relations'] as $relation) {
                $lines[] = self::relationLine($relation);
            }
            if ($entry['attachments'] !== []) {
                // Named and not linked. The files come after the issue, and a
                // reader scans a page of thirty rows to choose which one that
                // is.
                $lines[] = sprintf(
                    'Files (%d): %s',
                    count($entry['attachments']),
                    implode(', ', array_column($entry['attachments'], 'filename')),
                );
            }
            if ($entry['cites'] !== []) {
                $lines[] = self::citedLine($entry['cites']);
            }
            foreach ($entry['reviews'] as $review) {
                $lines[] = 'Review: ' . implode(' · ', array_filter([
                    'change ' . $review['change'],
                    $review['status'],
                    $review['url'],
                ]));
            }
            if ($entry['reviewAbandoned']) {
                $lines[] = 'Under Review with every change abandoned: nobody runs the review the status claims.';
            }
        }

        return $lines;
    }

    /**
     * What words were matched against, where they were, and nothing
     * otherwise.
     *
     * @param array{read: int, complete: bool}|null $scan
     */
    private static function scanned(?array $scan, int $total): string
    {
        if ($scan === null) {
            return '';
        }

        return $scan['complete']
            ? sprintf(' The words matched %d of the %d issues the other filters select.', $total, $scan['read'])
            : sprintf(
                ' The words matched %d of the first %d issues the other filters select, where the read stops. The'
                    . ' count is a floor; narrow the other filters for the whole of it.',
                $total,
                $scan['read'],
            );
    }
}
