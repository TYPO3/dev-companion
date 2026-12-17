<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Tests\Unit;

use PHPUnit\Framework\Attributes\After;
use PHPUnit\Framework\Attributes\Before;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\DevCompanion\Contribution\Forge;
use TYPO3\DevCompanion\Contribution\IssueTracker;
use TYPO3\DevCompanion\Http\Cache;
use TYPO3\DevCompanion\Installation\Instance;
use TYPO3\DevCompanion\Tests\Support\Decision;
use TYPO3\DevCompanion\Tests\Support\Requirement;
use TYPO3\DevCompanion\Tests\Support\TemporaryInstallation;
use TYPO3\DevCompanion\Tool\ForgeLookup;
use TYPO3\DevCompanion\Tool\Registry;

/**
 * The tracker is somebody else's host, so this test checks what this side does with
 * what comes back. The fields of the answer, the journal the decision sits in,
 * the relation that names two issues and means one. The title a search hit
 * has its triage state in, and the page a bot protection answers 200 with.
 */
final class ForgeTest extends TestCase
{
    use TemporaryInstallation;

    /** The tracker alone, so what a test hands `Forge` is what the tool reads. */
    #[Before]
    public function askTheTrackerAlone(): void
    {
        IssueTracker::useProviders([Forge::class]);
    }

    #[After]
    public function emptyTheCache(): void
    {
        Cache::clear();
        IssueTracker::useProviders(null);
        Forge::useReader(null);
        Instance::discoverFrom(null);
    }

    /**
     * A search answer as the tracker sends it, in the shape measured on
     * 2026-08-03: the hits, then the envelope saying how many there were.
     */
    private const HITS = [
        'results' => [
            [
                'id' => 105403,
                'title' => 'Bug #105403 (Under Review): f:image and cache busting issue',
                'type' => 'issue',
                'url' => 'https://forge.typo3.org/issues/105403',
                'description' => 'Since 13.4 the generated image URI has a timestamp.',
            ],
            [
                'id' => 107869,
                'title' => 'Feature #107869 (Closed): Add option to not add cache busting to generated URIs',
                'type' => 'issue-closed',
                'url' => 'https://forge.typo3.org/issues/107869',
                'description' => 'There are legitimate cases where not adding cache busting is required.',
            ],
        ],
        'total_count' => 2,
        'offset' => 0,
        'limit' => 15,
    ];

    /**
     * The issues those two hits are, as `/issues.json` answers a list of ids.
     * Fields where a search hit has a title, which is what makes the area, the
     * assignee and the two dates answerable at all.
     */
    private const FIELDS = [
        'issues' => [
            [
                'id' => 105403,
                'subject' => 'f:image and cache busting issue',
                'tracker' => ['name' => 'Bug'],
                'status' => ['name' => 'Under Review'],
                'category' => ['name' => 'Fluid'],
                'author' => ['id' => 2737, 'name' => 'Nicole Zingg'],
                'assigned_to' => ['name' => 'Andreas Kienast'],
                'created_on' => '2024-10-23T08:42:11Z',
                'updated_on' => '2026-08-02T17:24:18Z',
            ],
            [
                'id' => 107869,
                'subject' => 'Add option to not add cache busting to generated URIs',
                'tracker' => ['name' => 'Feature'],
                'status' => ['name' => 'Closed'],
                'created_on' => '2025-10-27T19:48:27Z',
                'updated_on' => '2025-12-02T12:04:41Z',
            ],
        ],
        'total_count' => 2,
    ];

    private const ISSUE = [
        'id' => 110348,
        'subject' => 'Rework AdminPanel "imagesOnPage" feature',
        'status' => ['name' => 'Resolved'],
        'tracker' => ['name' => 'Task'],
        'priority' => ['name' => 'Should have'],
        'fixed_version' => ['name' => '15.0'],
        'created_on' => '2026-07-30T10:00:00Z',
        'updated_on' => '2026-08-02T20:40:50Z',
        'description' => "The feature is older than git.\n",
        'custom_fields' => [
            ['name' => 'PHP Version', 'value' => '8.4'],
            ['name' => 'TYPO3 Version', 'value' => '15'],
        ],
        'relations' => [
            ['issue_id' => 105403, 'issue_to_id' => 110348, 'relation_type' => 'relates'],
            ['issue_id' => 110348, 'issue_to_id' => 105953, 'relation_type' => 'duplicates'],
        ],
        'attachments' => [
            [
                'id' => 34363,
                'filename' => 'ckeditor-3-p-tags.png',
                'filesize' => 15472,
                'content_type' => 'image/png',
                'created_on' => '2019-06-13T13:35:40Z',
                'content_url' => 'https://forge.typo3.org/attachments/download/34363/ckeditor-3-p-tags.png',
            ],
            ['id' => 37897, 'filename' => 'db_field_value.jpg', 'content_url' => 'https://forge.typo3.org/attachments/download/37897/db_field_value.jpg'],
        ],
        'journals' => [
            ['user' => ['name' => 'Gerrit Code Review'], 'created_on' => '2026-07-31T19:23:24Z', 'notes' => 'Patch set 1 has been pushed.'],
            ['user' => ['name' => 'Somebody'], 'created_on' => '2026-08-01T06:13:04Z', 'notes' => ''],
            ['user' => ['name' => 'Benni Mack'], 'created_on' => '2026-08-02T20:40:50Z', 'notes' => 'Closing, the rework landed.'],
        ],
    ];

    #[Test]
    public function anIssueIsReadIntoTheFieldsAQuestionAboutItIsAsked(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(['issue' => self::ISSUE]));

        $issue = $forge->issue(110348)['issue'];

        self::assertSame('Rework AdminPanel "imagesOnPage" feature', $issue['subject']);
        self::assertSame('Resolved', $issue['status']);
        self::assertSame('Task', $issue['tracker']);
        self::assertSame('15.0', $issue['targetVersion']);
        // The version of the report is a custom field, found by the name it
        // has rather than by a position in a list.
        self::assertSame('15', $issue['typo3Version']);
        self::assertSame('8.4', $issue['phpVersion']);
    }

    /**
     * What decides an issue is in its journal: a closure, a "we will not do
     * this", a reassignment. Never in the description, which is what the
     * reporter wrote before any of that happened.
     */
    #[Test]
    public function theCommentsComeBackAndTheFieldChangesDoNot(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(['issue' => self::ISSUE]));

        $issue = $forge->issue(110348)['issue'];

        self::assertSame(2, $issue['noteCount']);
        self::assertSame(['Gerrit Code Review', 'Benni Mack'], array_column($issue['notes'], 'author'));
        self::assertSame('Closing, the rework landed.', $issue['notes'][1]['note']);
    }

    /**
     * The answer names the files, and the bytes are the caller's to read.
     *
     * Redmine writes an inline image into a comment as `!name.jpg!`. So the
     * text of such a comment is a bare filename that refers to something the
     * answer otherwise never mentions exists. On #88556 two attachments decided
     * the triage and the text alone was actively misleading
     * (`feedback/2026-08-05-033846`) — `D-ANS-057`.
     */
    #[Requirement('R-ANS-025')]
    #[Decision('D-ANS-057')]
    #[Test]
    public function theFilesHangingOffAnIssueAreNamed(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;

            return (string) json_encode(['issue' => self::ISSUE]);
        });

        $attachments = $forge->issue(110348)['issue']['attachments'];

        self::assertStringContainsString('include=journals,relations,attachments', $asked[0]);
        self::assertSame(['ckeditor-3-p-tags.png', 'db_field_value.jpg'], array_column($attachments, 'filename'));
        self::assertSame('image/png', $attachments[0]['contentType']);
        self::assertSame(15472, $attachments[0]['size']);
        self::assertSame(
            'https://forge.typo3.org/attachments/download/34363/ckeditor-3-p-tags.png',
            $attachments[0]['url'],
        );
        // A field the tracker did not state is absent rather than guessed at,
        // and the file is still named.
        self::assertSame('', $attachments[1]['contentType']);
        self::assertSame(0, $attachments[1]['size']);
    }

    /**
     * A relation names both issues, so which one is the other depends on who
     * filed it. Reading one field reports the issue as related to itself, which
     * is what the first live call did.
     */
    #[Test]
    public function aRelationNamesTheOtherIssueAndNeverThisOne(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(['issue' => self::ISSUE]));

        $relations = $forge->issue(110348)['issue']['relations'];

        self::assertSame([105403, 105953], array_column($relations, 'issue'));
        self::assertSame(['relates', 'duplicates'], array_column($relations, 'relation'));
    }

    /**
     * A number and a word cost one issue read to evaluate, so a caller with
     * four of them evaluates none. On 15984 the one that answered what a fix
     * would cost was among them (`D-ANS-064`). What makes it a fix rather than
     * a trade is that one call fills the whole set.
     */
    #[Requirement('R-ANS-029')]
    #[Test]
    public function aRelationHasEnoughOfTheOtherIssueToJudgeWhetherToReadIt(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;

            return (string) json_encode(str_contains($url, 'issue_id=') ? self::RELATED : ['issue' => self::ISSUE]);
        });

        $relations = $forge->issue(110348)['issue']['relations'];

        // Three: the issue, the review server, and the one bulk read that
        // fills every relation. A single issue goes to the review server since
        // `D-ANS-125` made `reviews` mean the same on both paths.
        self::assertCount(3, $asked);
        self::assertStringContainsString('review.typo3.org', $asked[1]);
        self::assertStringContainsString('issue_id=105403%2C105953', $asked[2]);
        // A relation is usually to something closed, and the default of that
        // endpoint is the open issues.
        self::assertStringContainsString('status_id=%2A', $asked[2]);
        self::assertSame('Massive Memory Leak in 4.5.8+ / 4.6', $relations[0]['subject']);
        self::assertSame('Bug', $relations[0]['tracker']);
        self::assertSame('Closed', $relations[0]['status']);
        self::assertSame('https://forge.typo3.org/issues/105953', $relations[1]['url']);
    }

    /**
     * The relation is where this answer names an issue by its number alone, and
     * a person handed one has nothing to open — `D-ANS-103`. The record has
     * had the URL since the relation first had a fill, and the line printed
     * less than it printed from.
     */
    #[Decision('D-ANS-103')]
    #[Test]
    public function theRelationLineHasTheUrlOfTheIssueItNames(): void
    {
        $forge = self::over(fn(string $url): string => (string) json_encode(
            str_contains($url, 'issue_id=') ? self::RELATED : ['issue' => self::ISSUE],
        ));

        $relations = $forge->issue(110348)['issue']['relations'];

        self::assertSame(
            'Relation: duplicates #105953 — Task · New · Rework AdminPanel · https://forge.typo3.org/issues/105953',
            ForgeLookup::relationLine($relations[1]),
        );
    }

    /**
     * An issue that answered is not turned into an outage by a second call that
     * did not.
     */
    #[Requirement('R-ANS-029')]
    #[Test]
    public function aRelationTheFillCouldNotReachIsStillTheRelationThatWasFiled(): void
    {
        $forge = self::over(fn(string $url): ?string => str_contains($url, 'issue_id=')
            ? null
            : (string) json_encode(['issue' => self::ISSUE]));

        $relations = $forge->issue(110348)['issue']['relations'];

        self::assertSame([105403, 105953], array_column($relations, 'issue'));
        self::assertSame(['', ''], array_column($relations, 'subject'));
    }

    /**
     * An issue whose prose cites others, in the shape #76202 has. A forge URL
     * in the first line of the description, Redmine's own `#NNNN` in a comment,
     * a number a relation already has. A three-digit number that is no
     * issue, an exception code that is ten digits. And a review URL in the
     * report rather than in the journal.
     */
    private const CITING = [
        'id' => 76202,
        'subject' => 'ObjectStorage::attach() is slow on large storages',
        'author' => ['id' => 990, 'name' => 'Sascha Egerer'],
        'created_on' => '2016-05-19T09:12:00Z',
        'description' => "seems bug from 6.2 version https://forge.typo3.org/issues/62553 is still in typo3 7.6\n"
            . "It throws #1234567890, the server answers #404, and the patch is at https://review.typo3.org/c/Packages/TYPO3.CMS/+/48211\n"
            . 'Related to #105403.',
        'relations' => [
            ['issue_id' => 76202, 'issue_to_id' => 105403, 'relation_type' => 'relates'],
        ],
        'journals' => [
            [
                'user' => ['name' => 'Markus Klein'],
                'created_on' => '2016-06-01T10:00:00Z',
                'notes' => 'See #105953 for the same on the read path, and #62553 again.',
            ],
        ],
    ];

    /** What the bulk read answers for those numbers, #404 among them being none. */
    private const CITED = [
        'issues' => [
            [
                'id' => 105403,
                'subject' => 'Massive Memory Leak in 4.5.8+ / 4.6',
                'tracker' => ['name' => 'Bug'],
                'status' => ['name' => 'Closed'],
            ],
            [
                'id' => 62553,
                'subject' => 'ObjectStorage::offsetExists() breaks on numeric keys',
                'tracker' => ['name' => 'Bug'],
                'status' => ['name' => 'Closed'],
            ],
            [
                'id' => 105953,
                'subject' => 'Rework AdminPanel',
                'tracker' => ['name' => 'Task'],
                'status' => ['name' => 'New'],
            ],
        ],
        'total_count' => 3,
    ];

    /**
     * A reporter's "this is the 6.2 bug still in 7.6" is the claim the patch
     * stands against. It sits in a sentence while the answer says `relations:
     * []` — `D-ANS-123`. So the citations are a field, resolved in the read the
     * relations already make.
     */
    #[Decision('D-ANS-123')]
    #[Test]
    public function theIssuesAnIssuesProseCitesAreLiftedOutOfIt(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;

            return (string) json_encode(str_contains($url, 'issue_id=') ? self::CITED : ['issue' => self::CITING]);
        });

        $mentioned = $forge->issue(76202)['issue']['mentioned'];

        // The URL form and Redmine's own, and neither the exception code nor
        // the three digits that answer for no issue. #105403 stays with the
        // relation, which says more about it than a citation does.
        self::assertSame([62553, 105953], array_column($mentioned, 'issue'));
        self::assertSame(['description', 'note'], array_column($mentioned, 'where'));
        self::assertSame('ObjectStorage::offsetExists() breaks on numeric keys', $mentioned[0]['subject']);
        self::assertSame('Closed', $mentioned[0]['status']);
        self::assertSame('Bug', $mentioned[0]['tracker']);
        self::assertSame('https://forge.typo3.org/issues/105953', $mentioned[1]['url']);
        // One read for the relations and the citations together, which is what
        // makes the field cost nothing on an issue that has both.
        $filling = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, 'issue_id=')));
        self::assertCount(1, $filling);
        self::assertStringContainsString('issue_id=105403%2C62553%2C404%2C105953', $filling[0]);
    }

    /**
     * A review URL in the report is the handle a URL in a comment is. The
     * journal was the only text read, so 5 of the 100 newest open bugs named a
     * change no answer had — `D-ANS-123`.
     */
    #[Decision('D-ANS-123')]
    #[Test]
    public function aReviewChangeTheReportNamesIsAHandleTheSameWay(): void
    {
        $forge = self::over(static fn(string $url): string => (string) json_encode(
            str_contains($url, 'issue_id=') ? self::CITED : ['issue' => self::CITING],
        ));

        $reviews = $forge->issue(76202)['issue']['reviews'];

        self::assertSame([48211], array_column($reviews, 'change'));
        // The day of the reference, which for a description is the day of the
        // issue.
        self::assertSame('2016-05-19T09:12:00Z', $reviews[0]['on']);
    }

    /**
     * The text half says it where `relations` is empty, which is the sentence
     * the report was about. A session read `relations: []` as nothing linked
     * while the first line of the description named the issue its whole frame
     * depended on — `D-ANS-123`.
     */
    #[Decision('D-ANS-123')]
    #[Test]
    public function anIssueWithNoRelationsStillSaysWhatItsProseCites(): void
    {
        Forge::useReader(static fn(string $url): string => (string) json_encode(
            str_contains($url, 'issue_id=') ? self::CITED : ['issue' => ['relations' => []] + self::CITING],
        ));

        $result = Registry::call('typo3_forge_lookup', ['issue' => 76202]);

        self::assertSame([], $result->data['issue']['relations']);
        self::assertStringContainsString(
            'Mentioned in the description: #62553 — Bug · Closed · ObjectStorage::offsetExists() breaks on numeric'
                . ' keys · https://forge.typo3.org/issues/62553',
            $result->text,
        );
        self::assertStringContainsString('Mentioned in the note: #105953', $result->text);
        // What the field is not. The reporter's claim was wrong on the measured
        // issue, and a citation read as a duplicate is the same failure in the
        // other direction.
        self::assertStringContainsString('never pass this issue over as a duplicate', $result->text);
    }

    /**
     * The journal of 15984, in the words measured on 2026-08-08. The bot names
     * both handles, and a human names the number alone three months later. One
     * comment is a query for a topic rather than a change.
     */
    private const REVIEWED = [
        'id' => 15984,
        'journals' => [
            ['user' => ['name' => 'Steffen Kamper'], 'created_on' => '2011-03-17T11:32:20Z', 'notes' => 'https://review.typo3.org/#q,status:open+project:TYPO3v4/Core+topic:3129,n,z'],
            ['user' => ['name' => 'Mr. Hudson'], 'created_on' => '2011-04-10T12:19:56Z', 'notes' => "Patch set 3 of change I98ea123ccdf1e370f28103546191b0a7234076f4 has been pushed to the review server.\nIt is available at http://review.typo3.org/1186"],
            ['user' => ['name' => 'Mr. Hudson'], 'created_on' => '2011-06-06T17:17:34Z', 'notes' => "Patch set 1 of change I459aa01a8aba89ce361accd3dd84ea0329c5d1e4 has been pushed to the review server.\nIt is available at http://review.typo3.org/2545"],
            ['user' => ['name' => 'Markus Klein'], 'created_on' => '2011-10-06T01:13:23Z', 'notes' => "Patch for 4.5 is still pending, but has enough votes!\n\nhttps://review.typo3.org/2545"],
        ],
    ];

    /**
     * A change reference is in the payload already and only inside a sentence,
     * where it reads as history rather than as a handle. The session that
     * triaged this issue never loaded `typo3_gerrit_lookup`'s schema.
     */
    #[Requirement('R-ANS-029')]
    #[Test]
    public function aReviewChangeIsLiftedOutOfTheProseThatContainsIt(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(['issue' => self::REVIEWED]));

        $reviews = $forge->issue(15984)['issue']['reviews'];

        self::assertSame([1186, 2545], array_column($reviews, 'change'));
        self::assertSame([3, 1], array_column($reviews, 'patchSet'));
        self::assertSame('I98ea123ccdf1e370f28103546191b0a7234076f4', $reviews[0]['changeId']);
        self::assertSame('https://review.typo3.org/c/1186', $reviews[0]['url']);
        // The last note that names it, which is how old the reference is. The
        // change id the bot gave it three months earlier is still on it.
        self::assertSame('2011-10-06T01:13:23Z', $reviews[1]['on']);
        self::assertSame('I459aa01a8aba89ce361accd3dd84ea0329c5d1e4', $reviews[1]['changeId']);
    }

    /**
     * The changes the review server is true for 15984, one of which the journal
     * above already names and one of which it never mentions.
     */
    private const CHANGES_FOR_15984 = ")]}'\n"
        . '[{"project":"Packages/TYPO3.CMS","branch":"main","subject":"[BUGFIX] The one a comment named",'
        . '"status":"ABANDONED","_number":1186,"current_revision_number":4,"current_revision":"a1","revisions":{'
        . '"a1":{"commit":{"message":"[BUGFIX] The one a comment named\n\nResolves: #15984\nChange-Id: I1\n"}}}},'
        . '{"project":"Packages/TYPO3.CMS","branch":"main","subject":"[BUGFIX] The one nobody mentioned here",'
        . '"status":"NEW","_number":90210,"current_revision_number":2,"current_revision":"b2","revisions":{'
        . '"b2":{"commit":{"message":"[BUGFIX] The one nobody mentioned here\n\nResolves: #15984\nChange-Id: I9\n"}}}}]';

    /**
     * A session read `reviews: []` on the issue it was about to patch and took
     * it as evidence that nothing was in flight. It had trusted the same field
     * on enumerated rows an hour earlier. There it is the review server's
     * answer rather than a parse of the text (`feedback/2026-08-27-145448`).
     */
    #[Decision('D-ANS-125')]
    #[Test]
    public function aSingleIssueJoinsTheProseHandlesWithWhatTheReviewServerHas(): void
    {
        $forge = self::over(static fn(string $url): string => str_contains($url, 'review.typo3.org')
            ? self::CHANGES_FOR_15984
            : (string) json_encode(['issue' => self::REVIEWED]));

        $reviews = $forge->issue(15984)['issue']['reviews'];

        // 1186 is in both halves and is one change; 2545 only the prose has;
        // 90210 only the review server has.
        self::assertSame([1186, 2545, 90210], array_column($reviews, 'change'));
        self::assertSame(['ABANDONED', '', 'NEW'], array_column($reviews, 'status'));
        // The prose fields survive the join, and the one the prose never named
        // has none of them.
        self::assertSame(3, $reviews[0]['patchSet']);
        self::assertSame('I98ea123ccdf1e370f28103546191b0a7234076f4', $reviews[0]['changeId']);
        self::assertSame(0, $reviews[2]['patchSet']);
        self::assertSame('', $reviews[2]['on']);
    }

    /**
     * The journal is the most valuable thing in the payload and it is also why
     * a second issue costs too much. Neither half is wrong (`D-ANS-064`). So
     * the bound is opt-in: a caller who reads one issue keeps exactly what it
     * had.
     */
    #[Requirement('R-ANS-030')]
    #[Test]
    public function theJournalComesBackWholeUnlessACallerAsksForLessOfIt(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(['issue' => self::REVIEWED]));

        $issue = $forge->issue(15984)['issue'];

        self::assertCount(4, $issue['notes']);
        self::assertSame(4, $issue['noteCount']);
        self::assertSame(2, $issue['botNoteCount']);
    }

    /**
     * The patch-set pings are half the volume of 14858 and have nothing a
     * reader would use. The change numbers in them are a field of their own by
     * the time the drop happens.
     */
    #[Requirement('R-ANS-030')]
    #[Test]
    public function thePingsAreWhatALimitedReaderDropsAndTheChangesSurviveThem(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(['issue' => self::REVIEWED]));

        $issue = $forge->issue(15984, 'people')['issue'];

        self::assertSame(['Steffen Kamper', 'Markus Klein'], array_column($issue['notes'], 'author'));
        // The total is what the issue has and not what came back, so the
        // two counts together say what the drop took.
        self::assertSame(4, $issue['noteCount']);
        self::assertSame(2, $issue['botNoteCount']);
        self::assertSame([1186, 2545], array_column($issue['reviews'], 'change'));
    }

    /**
     * `review.typo3.org/#q,…+topic:3129,n,z` names a topic. Matching digits
     * anywhere in a review URL would report it as change 3129, which is a
     * change that exists and is about something else.
     */
    #[Requirement('R-ANS-029')]
    #[Test]
    public function aQueryUrlNamesNoChangeAndIsNotReportedAsOne(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(['issue' => self::REVIEWED]));

        self::assertNotContains(3129, array_column($forge->issue(15984)['issue']['reviews'], 'change'));
    }

    /** The two relations of the fixture, as `/issues.json` answers a list of ids. */
    private const RELATED = [
        'issues' => [
            [
                'id' => 105403,
                'subject' => 'Massive Memory Leak in 4.5.8+ / 4.6',
                'tracker' => ['name' => 'Bug'],
                'status' => ['name' => 'Closed'],
            ],
            [
                'id' => 105953,
                'subject' => 'Rework AdminPanel',
                'tracker' => ['name' => 'Task'],
                'status' => ['name' => 'New'],
            ],
        ],
        'total_count' => 2,
    ];

    /**
     * The protection in front of the tracker answers a browser-shaped request
     * with 200 and a challenge page. Reading that as "no such issue" would be a
     * false answer rather than a missing one, so it is neither.
     */
    #[Test]
    public function aChallengePageIsNeitherAnIssueNorAnAbsence(): void
    {
        $calls = 0;
        $forge = self::over(function () use (&$calls): string {
            $calls++;

            return '<!doctype html><title>Making sure you are not a bot!</title>';
        });

        $answer = $forge->issue(110348);

        self::assertSame('unavailable', $answer['status']);
        self::assertSame('source-not-parseable', $answer['cause']);
        // Asked twice: the retry is the plainer agent, because that is the way
        // past a protection that challenges what looks like a browser.
        self::assertSame(2, $calls);
    }

    #[Test]
    public function aTrackerThatDoesNotAnswerIsSaid(): void
    {
        $forge = self::over(fn(): ?string => null);

        $answer = $forge->issue(110348);

        self::assertSame('unavailable', $answer['status']);
        self::assertSame('source-not-answering', $answer['cause']);
    }

    /**
     * The words are what the search reads, and `issues=1` is what keeps a wiki
     * page out of an answer whose entries are issue numbers.
     */
    #[Test]
    public function theSearchAsksTheTrackerForIssuesMatchingTheWords(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;

            return (string) json_encode(str_contains($url, '/issues.json') ? self::FIELDS : self::HITS);
        });

        $answer = $forge->search('  cache busting  ', 3);

        self::assertStringContainsString('q=cache%20busting', $asked[0]);
        self::assertStringContainsString('issues=1', $asked[0]);
        self::assertStringContainsString('limit=3', $asked[0]);
        // The query comes back as the caller asked it. A caller with two hits
        // has to see which words produced them before it concludes anything
        // from how few there are.
        self::assertSame('cache busting', $answer['query']);
        self::assertSame('answered', $answer['status']);
    }

    /**
     * The title has the tracker and the triage state: `Bug #105403 (Under
     * Review): …`. So a set of hits says what kind each one is and where it
     * stands without a call per hit.
     */
    #[Test]
    public function aHitIsReadOutOfTheTitleTheTrackerWordsItIn(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(self::HITS));

        $results = $forge->search('cache busting')['results'];

        self::assertSame([105403, 107869], array_column($results, 'issue'));
        self::assertSame(['Bug', 'Feature'], array_column($results, 'tracker'));
        // A triage state of two words, and the closing bracket is what ends it
        // rather than the first space.
        self::assertSame(['Under Review', 'Closed'], array_column($results, 'status'));
        self::assertSame('f:image and cache busting issue', $results[0]['subject']);
        self::assertSame('https://forge.typo3.org/issues/105403', $results[0]['url']);
    }

    /**
     * A title in some other shape is a hit with less read off it, not a broken
     * one. The number and the URL are fields of their own, and the title stands
     * as the subject.
     */
    #[Test]
    public function aTitleThatIsNotInThatShapeStillAnswersWithTheIssue(): void
    {
        $forge = self::over(fn(): string => (string) json_encode([
            'results' => [['id' => 105403, 'title' => 'f:image and cache busting issue']],
        ]));

        $hit = $forge->search('cache busting')['results'][0];

        self::assertSame(105403, $hit['issue']);
        self::assertSame('f:image and cache busting issue', $hit['subject']);
        self::assertSame('', $hit['tracker']);
        self::assertSame('https://forge.typo3.org/issues/105403', $hit['url']);
    }

    /**
     * The fields a hit is not made of, read for the whole page in one call.
     *
     * A record with them empty is a false statement rather than an absent one.
     * 50 of 50 rows read as issues nobody has categorised and nothing has moved
     * on. Every one of them had an area and a date
     * (`feedback/2026-08-05-033902`). The search path is also where a triage
     * asks about age, which no title states — `D-ANS-056`.
     */
    #[Requirement('R-ANS-024')]
    #[Decision('D-ANS-056')]
    #[Test]
    public function aSearchHitIsFilledFromTheIssuesTheHitsAre(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;

            return (string) json_encode(str_contains($url, '/issues.json') ? self::FIELDS : self::HITS);
        });

        $results = $forge->search('cache busting')['results'];

        // One further call for the page, not one per hit.
        self::assertCount(2, $asked);
        self::assertStringContainsString('issue_id=105403%2C107869', $asked[1]);
        // A search answers with closed issues, and the default of that endpoint
        // is the open ones.
        self::assertStringContainsString('status_id=%2A', $asked[1]);

        self::assertSame('Fluid', $results[0]['category']);
        self::assertSame('Nicole Zingg', $results[0]['reportedBy']);
        self::assertSame('Andreas Kienast', $results[0]['assignedTo']);
        self::assertSame('2024-10-23T08:42:11Z', $results[0]['createdOn']);
        self::assertSame('2026-08-02T17:24:18Z', $results[0]['updatedOn']);
        // What the title already stated stands: the tracker words its own
        // titles, and the fields are what the title did not state.
        self::assertSame('Under Review', $results[0]['status']);
        self::assertSame('Bug', $results[0]['tracker']);
    }

    /**
     * A second call that did not answer does not turn a search that did into an
     * outage. The hits stand with the fields the title had — `D-ANS-056`.
     */
    #[Requirement('R-ANS-024')]
    #[Decision('D-ANS-056')]
    #[Test]
    public function aPageThatCouldNotBeFilledIsStillTheHitsThatMatched(): void
    {
        $forge = self::over(static fn(string $url): ?string => str_contains($url, '/issues.json')
            ? null
            : (string) json_encode(self::HITS));

        $answer = $forge->search('cache busting');

        self::assertSame('answered', $answer['status']);
        self::assertSame([105403, 107869], array_column($answer['results'], 'issue'));
        self::assertSame('', $answer['results'][0]['category']);
    }

    /**
     * Nothing matching is an answer about the words. It is the read `D-ANS-038`
     * stands against, an empty search taken for "nobody reported this". So it
     * is `empty` rather than an absence with no cause, and never `unavailable`.
     */
    #[Test]
    public function wordsThatMatchNothingAreEmpty(): void
    {
        $forge = self::over(fn(): string => (string) json_encode([
            'results' => [],
            'total_count' => 0,
            'offset' => 0,
            'limit' => 15,
        ]));

        $answer = $forge->search('quantumflux transponder');

        self::assertSame('empty', $answer['status']);
        self::assertSame([], $answer['results']);
        self::assertNull($answer['cause']);
    }

    /**
     * What the miss offers is the other way into the tracker and not another
     * wording. A new form of words is the loop the caller is already in. The
     * session behind `D-ANS-038` went round eight times, and the enumeration
     * settled it on its ninth call. So the answer names the call it could have
     * composed from what it already had.
     */
    #[Requirement('R-ANS-006')]
    #[Decision('D-ANS-038')]
    #[Decision('D-ANS-116')]
    #[Test]
    public function aMissNamesTheEnumerationAsACallToCompose(): void
    {
        Forge::useReader(static fn(): string => (string) json_encode([
            'results' => [],
            'total_count' => 0,
            'offset' => 0,
            'limit' => 15,
        ]));

        $result = Registry::call('typo3_forge_lookup', ['query' => 'writePagesOrder importNewIdPids']);

        self::assertSame('empty', $result->data['status']);
        self::assertStringContainsString('backlog "newest" with createdSince', $result->text);
        // What that call delivers and no more. The promise it replaces came
        // from an area with 26 open issues and overstates what a page of 50
        // settles above the bound (`D-ANS-116`).
        self::assertStringContainsString('where total and the rows agree', $result->text);
        // The rule that makes an identifier query empty whatever else is in it,
        // which is the other half of what the caller does next
        // (`feedback/2026-08-24-163235`).
        self::assertStringContainsString('Every word has to be in the same issue', $result->text);
    }

    /**
     * Which of the caller's words emptied the answer is a fact only the tracker
     * contains, so the miss reads it rather than advising around it.
     *
     * The query is the one `feedback/2026-08-24-163235` reported.
     * `RendererRegistry` and `FileRendererInterface` are both class names and
     * the tracker knew one of them on 2026-08-25. So the rule the miss already
     * states, that an identifier empties a query, would have thrown away the
     * word that answers.
     */
    #[Requirement('R-ANS-006')]
    #[Decision('D-ANS-038')]
    #[Test]
    public function aMissNamesWhatEachWordReachesOnItsOwn(): void
    {
        $reaches = ['renderer' => 1173, 'rendererregistry' => 5];
        Forge::useReader(static function (string $url) use ($reaches): string {
            $asked = strtolower(urldecode((string) parse_url($url, PHP_URL_QUERY)));
            $total = 0;
            foreach ($reaches as $word => $reach) {
                if (str_contains($asked, 'q=' . $word . '&')) {
                    $total = $reach;
                }
            }

            return (string) json_encode(['results' => [], 'total_count' => $total, 'offset' => 0, 'limit' => 1]);
        });

        $result = Registry::call('typo3_forge_lookup', ['query' => 'renderer RendererRegistry FileRendererInterface']);

        self::assertSame('empty', $result->data['status']);
        self::assertSame(
            [
                ['term' => 'renderer', 'matchCount' => 1173],
                ['term' => 'RendererRegistry', 'matchCount' => 5],
                ['term' => 'FileRendererInterface', 'matchCount' => 0],
            ],
            $result->data['terms'],
        );
        self::assertStringContainsString('No issue on the tracker contains "FileRendererInterface"', $result->text);
        // The narrowest word that still reaches something, which is the call to
        // make next and is not the one the identifier rule would have kept.
        self::assertStringContainsString('"RendererRegistry" is the narrowest', $result->text);
    }

    /**
     * One word has nothing to tell apart and a long query answers to fewer
     * words, so neither spends a read.
     */
    #[Decision('D-ANS-038')]
    #[Test]
    public function aMissOutsideTheBoundAsksTheTrackerNothingFurther(): void
    {
        $calls = 0;
        $forge = self::over(function () use (&$calls): string {
            $calls++;

            return (string) json_encode(['results' => [], 'total_count' => 0, 'offset' => 0, 'limit' => 15]);
        });

        self::assertSame([], $forge->search('RendererRegistry')['terms']);
        self::assertSame([], $forge->search('one two three four five six seven')['terms']);
        self::assertSame(2, $calls);
    }

    /**
     * A search that answered spends nothing on the words. Every word of it is
     * in an issue by definition, and the counts would name no better call. The
     * six common words `feedback/2026-08-24-163235` reported as the answer to
     * one irrelevant issue reach between 337 and 4661 apiece.
     */
    #[Decision('D-ANS-038')]
    #[Test]
    public function aSearchThatAnsweredIsNotCountedWordByWord(): void
    {
        $forge = self::over(fn(): string => (string) json_encode(self::HITS));

        self::assertSame([], $forge->search('cache busting')['terms']);
    }

    /**
     * The protection sits in front of the whole host. So the search meets the
     * challenge page the issue read does, and answers it the same way.
     */
    #[Test]
    public function aChallengePageIsNotASearchThatFoundNothing(): void
    {
        $calls = 0;
        $forge = self::over(function () use (&$calls): string {
            $calls++;

            return '<!doctype html><title>Making sure you are not a bot!</title>';
        });

        $answer = $forge->search('cache busting');

        self::assertSame('unavailable', $answer['status']);
        self::assertSame('source-not-parseable', $answer['cause']);
        self::assertSame(2, $calls);
    }

    #[Test]
    public function aTrackerThatDoesNotAnswerASearchIsSaid(): void
    {
        $forge = self::over(fn(): ?string => null);

        $answer = $forge->search('cache busting');

        self::assertSame('unavailable', $answer['status']);
        self::assertSame('source-not-answering', $answer['cause']);
    }

    /** @param \Closure(string): ?string $transport */
    private static function over(\Closure $transport): IssueTracker
    {
        return new IssueTracker([new Forge($transport)]);
    }

    /**
     * The four calls an enumeration makes, answered by URL. The project has
     * the areas and the issues have the page. The id list fills the relations
     * of the whole page, and the review server says which rows have a change.
     *
     * @param list<string> $asked
     * @return \Closure(string): string
     */
    private static function tracker(array &$asked): \Closure
    {
        return function (string $url) use (&$asked): string {
            $asked[] = $url;
            if (str_contains($url, 'review.typo3.org')) {
                return self::CHANGES;
            }
            if (str_contains($url, 'issue_id=')) {
                return (string) json_encode(self::RELATED_ROWS);
            }
            if (str_contains($url, '/memberships.json')) {
                return (string) json_encode(self::MEMBERS);
            }

            return (string) json_encode(str_contains($url, '/issues.json') ? self::PAGE : self::PROJECT);
        };
    }

    /** The issue of the first row of the page. */
    private const RELATED_ROWS = [
        'issues' => [
            [
                'id' => 90676,
                'subject' => 'Clipboard related bugs and features',
                'tracker' => ['name' => 'Epic'],
                'status' => ['name' => 'Accepted'],
            ],
        ],
        'total_count' => 1,
    ];

    /**
     * What one batched query answers, in the shape review.typo3.org sends. Two
     * changes that name the first row, one of them given up, and the change
     * whose own number is the second row's. That is the false positive the
     * `message:` index answers with whatever the question.
     */
    private const CHANGES = ")]}'\n"
        . '[{"project":"Packages/TYPO3.CMS","branch":"main","subject":"[FEATURE] Make the copy mode configurable",'
        . '"status":"NEW","_number":38419,"current_revision_number":3,"current_revision":"a1","revisions":{'
        . '"a1":{"commit":{"message":"[FEATURE] Make the copy mode configurable\n\nResolves: #14858\nChange-Id: I1\n"}}}},'
        . '{"project":"Packages/TYPO3.CMS","branch":"main","subject":"[BUGFIX] An earlier attempt at the same thing",'
        . '"status":"ABANDONED","_number":76606,"current_revision_number":1,"current_revision":"c3","revisions":{'
        . '"c3":{"commit":{"message":"[BUGFIX] An earlier attempt at the same thing\n\nResolves: #14858\nChange-Id: I2\n"}}}},'
        . '{"project":"Packages/TYPO3.CMS","branch":"main","subject":"[BUGFIX] Something else entirely",'
        . '"status":"MERGED","_number":23633,"current_revision_number":9,"current_revision":"b2","revisions":{'
        . '"b2":{"commit":{"message":"[BUGFIX] Something else entirely\n\nResolves: #106318\nReviewed-on: https://review.typo3.org/c/Packages/TYPO3.CMS/+/23633\n"}}}}]';

    private const PROJECT = [
        'project' => [
            'id' => 27,
            'identifier' => 'typo3cms-core',
            'issue_categories' => [
                ['id' => 971, 'name' => 'Backend API'],
                ['id' => 972, 'name' => 'Backend User Interface'],
                ['id' => 1001, 'name' => 'RTE (rtehtmlarea + ckeditor)'],
                ['id' => 977, 'name' => 'Frontend'],
                // Named after no extension key, which is what the catalog's
                // forgeCategory is for.
                ['id' => 1015, 'name' => 'Import/Export (T3D)'],
                // Contains "rte" as a substring and not as a word, which is what
                // separates the two matchers.
                ['id' => 1005, 'name' => 'Performance Reporter'],
            ],
        ],
    ];

    /** A page of `/issues.json`, whose entries are fields rather than a title. */
    private const PAGE = [
        'issues' => [
            [
                'id' => 14858,
                'subject' => 'extended clipboard: setCopyMode can`t be set to copy by default',
                'tracker' => ['name' => 'Bug'],
                'status' => ['name' => 'New', 'is_closed' => false],
                'category' => ['name' => 'Backend User Interface'],
                'author' => ['id' => 52, 'name' => 'Frank Nägler'],
                'assigned_to' => ['name' => 'Sacha Vorbeck'],
                'created_on' => '2005-07-11T10:22:33Z',
                'updated_on' => '2026-01-23T08:11:00Z',
                // What `include=relations,attachments` adds to a row, which the
                // index answers for nothing where the call asks for it.
                'relations' => [
                    ['issue_id' => 14858, 'issue_to_id' => 90676, 'relation_type' => 'relates'],
                ],
                'attachments' => [
                    [
                        'id' => 1277,
                        'filename' => 'clipboard.png',
                        'filesize' => 2048,
                        'content_type' => 'image/png',
                        'created_on' => '2005-07-11T10:22:33Z',
                        'content_url' => 'https://forge.typo3.org/attachments/download/1277/clipboard.png',
                    ],
                ],
            ],
            [
                'id' => 23633,
                'subject' => 'regex in TCA eval function',
                'tracker' => ['name' => 'Feature'],
                'status' => ['name' => 'New', 'is_closed' => false],
                'category' => ['name' => 'Backend API'],
                'created_on' => '2010-09-28T11:00:00Z',
                'updated_on' => '2023-07-04T09:00:00Z',
            ],
        ],
        'total_count' => 479,
        'offset' => 0,
        'limit' => 2,
    ];

    /**
     * The filters go to the tracker and the entries come back as fields.
     *
     * What this compares with the search above is where a triage state comes
     * from. A search hit has it in a title and an enumeration has it in
     * fields. That is why the two dates are answerable here at all —
     * `D-ANS-054`.
     */
    #[Decision('D-ANS-054')]
    #[Test]
    public function theEnumerationAsksForTheOpenIssuesAndReadsThemAsFields(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog('stale', 'Bug', createdBefore: '2015-01-01', updatedBefore: '2020-01-01', limit: 2);

        $issues = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/issues.json')));
        self::assertStringContainsString('status_id=open', $issues[0]);
        self::assertStringContainsString('sort=updated_on%3Aasc', $issues[0]);
        self::assertStringContainsString('tracker_id=1', $issues[0]);
        self::assertStringContainsString('created_on=%3C%3D2015-01-01', $issues[0]);
        self::assertStringContainsString('updated_on=%3C%3D2020-01-01', $issues[0]);

        self::assertSame('answered', $answer['status']);
        self::assertSame([14858, 23633], array_column($answer['results'], 'issue'));
        self::assertSame('Backend User Interface', $answer['results'][0]['category']);
        self::assertSame('Sacha Vorbeck', $answer['results'][0]['assignedTo']);
        // Who an issue is assigned to is what says whether it is free to take,
        // and nobody assigned is a state rather than a missing field.
        self::assertSame('', $answer['results'][1]['assignedTo']);
        self::assertSame('2005-07-11T10:22:33Z', $answer['results'][0]['createdOn']);
        self::assertSame('2026-01-23T08:11:00Z', $answer['results'][0]['updatedOn']);
    }

    /**
     * The relations and the files come back with the page, and cost nothing
     * beyond the call already made.
     *
     * A triage narrows a page of thirty to the few worth a whole read, and
     * `D-ANS-069` measured what it narrowed on. Over 36 stale Bugs, 19 had
     * a relation and 6 had a file, and the answer dropped all of them.
     */
    #[Decision('D-ANS-069')]
    #[Test]
    public function aRowHasWhatTheOneCallAlreadyAnsweredAboutIt(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $results = $forge->backlog('stale', limit: 2)['results'];

        // The page is the first read, because a call that names no area reads
        // no list of areas.
        self::assertStringContainsString('include=relations%2Cattachments', $asked[0]);
        self::assertSame([90676], array_column($results[0]['relations'], 'issue'));
        self::assertSame(['clipboard.png'], array_column($results[0]['attachments'], 'filename'));
        self::assertSame('image/png', $results[0]['attachments'][0]['contentType']);
        // A row the tracker answered nothing for has neither, which is the
        // issue having none rather than the call not asking.
        self::assertSame([], $results[1]['relations']);
        self::assertSame([], $results[1]['attachments']);
    }

    /**
     * A relation on a row gets the same judgement as a relation on an issue,
     * and by the same bulk read — `R-ANS-029`. One call for the whole page,
     * whatever the rows have between them.
     */
    #[Requirement('R-ANS-029')]
    #[Test]
    public function theRelationsOfAWholePageAreFilledInOneCall(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $relation = $forge->backlog('stale', limit: 2)['results'][0]['relations'][0];

        $filling = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, 'issue_id=')));
        self::assertCount(1, $filling);
        self::assertStringContainsString('issue_id=90676', $filling[0]);
        self::assertSame('Clipboard related bugs and features', $relation['subject']);
        self::assertSame('Epic', $relation['tracker']);
        self::assertSame('Accepted', $relation['status']);
        self::assertSame('https://forge.typo3.org/issues/90676', $relation['url']);
    }

    /**
     * Whether somebody has already pushed a patch is the signal a triage stops
     * on, and no row had it. The change reference lives in the journal, and
     * the index answers no journal whatever the question (`D-ANS-069`).
     *
     * One query for the page and not one per row. The false positive the
     * `message:` index answers with, a change whose own number the question
     * named, drops by the rule a single-issue lookup already applies.
     */
    #[Requirement('R-ANS-029')]
    #[Decision('D-ANS-069')]
    #[Test]
    public function aRowSaysWhetherTheReviewServerHasAChangeThatNamesIt(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $results = $forge->backlog('stale', limit: 2)['results'];

        $review = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, 'review.typo3.org')));
        self::assertCount(1, $review);
        self::assertStringContainsString('q=message%3A14858%20OR%20message%3A23633', $review[0]);
        // The commit message is what the answer stands against, so the query
        // asks for it here as it does for a single issue.
        self::assertStringContainsString('o=CURRENT_COMMIT', $review[0]);

        self::assertSame([38419, 76606], array_column($results[0]['reviews'], 'change'));
        self::assertSame('https://review.typo3.org/c/Packages/TYPO3.CMS/+/38419', $results[0]['reviews'][0]['url']);
        // Change 23633 is the second row's own number wearing a change's shape,
        // and its message names another issue entirely.
        self::assertSame([], $results[1]['reviews']);
    }

    /**
     * The state of a change is in the payload the batched query already
     * answered. A row that drops it costs the caller a call to learn that the
     * one attempt on the issue died (`D-ANS-069`).
     *
     * What it does not say is whether the issue is worth taking. The session
     * that raised this read the review under an `ABANDONED` and fixed the issue
     * anyway, because the rejection was of the approach.
     */
    #[Decision('D-ANS-069')]
    #[Test]
    public function aRowSaysWhichStateEachOfItsChangesIsIn(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $reviews = $forge->backlog('stale', limit: 2)['results'][0]['reviews'];

        self::assertSame(['NEW', 'ABANDONED'], array_column($reviews, 'status'));
        // One query for the page, and the state came out of it rather than out
        // of a second one.
        self::assertCount(1, array_filter($asked, static fn(string $url): bool => str_contains($url, 'review.typo3.org')));
    }

    /**
     * A second host that did not answer turns no page that did into an outage.
     * That is what the two fills above already promise of the tracker's own.
     */
    #[Test]
    public function aReviewServerThatDidNotAnswerLeavesTheRowsAsTheyCameBack(): void
    {
        $asked = [];
        $tracker = self::tracker($asked);
        $forge = self::over(static fn(string $url): ?string => str_contains($url, 'review.typo3.org')
            ? null
            : $tracker($url));

        $answer = $forge->backlog('stale', limit: 2);

        self::assertSame('answered', $answer['status']);
        self::assertSame([14858, 23633], array_column($answer['results'], 'issue'));
        self::assertSame([], $answer['results'][0]['reviews']);
    }

    /**
     * A page is not the set, and only the tracker's own count says which of the
     * two the caller has — `D-ANS-054`.
     */
    #[Decision('D-ANS-054')]
    #[Test]
    public function theCountOfEverythingThatMatchedComesBackWithThePage(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog('oldest', limit: 2);

        self::assertSame(479, $answer['total']);
        self::assertCount(2, $answer['results']);
    }

    /**
     * The neglected end is two questions and the answer keeps them apart. Filed
     * long ago is about the report, untouched for years is about the attention
     * it got.
     *
     * `feedback/2026-08-26-223414` used both on one backlog and reports that
     * they returned materially different sets, which a re-run of its own calls
     * shows. `stale` under `updatedBefore` reaches none of the issues `oldest`
     * puts on its page that somebody touched last year. Only the `stale` half
     * had an assertion. The arm that orders by the day of the report is a
     * default nothing would have failed on.
     */
    #[Decision('D-ANS-054')]
    #[Test]
    public function theNeglectedEndIsOrderedByTwoThingsAndNotOne(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $forge->backlog('oldest', limit: 2);
        $forge->backlog('stale', limit: 2);

        self::assertStringContainsString('sort=created_on%3Aasc', self::pageRead($asked)[0]);
        self::assertStringContainsString('sort=updated_on%3Aasc', self::pageRead($asked)[1]);
    }

    /**
     * The other end of the same backlog, which is where a duplicate of a defect
     * somebody has just found is. `oldest` and `stale` are both orderings of
     * the neglected end, so neither of them reaches it — `D-ANS-116`.
     */
    #[Decision('D-ANS-116')]
    #[Test]
    public function theRecentEndIsOrderedByWhatWasFiledLast(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $forge->backlog('newest', limit: 2);

        self::assertStringContainsString('sort=created_on%3Adesc', self::pageRead($asked)[0]);
    }

    /**
     * A day to count from is what turns that end into a set. It is the filter
     * that remains where an area cannot be one. An issue under no Category is
     * in no area at all — `D-ANS-116`.
     *
     * Both ends of the field are one range and never two filters. The tracker
     * takes one value per field, so a second `created_on` would replace the
     * first and answer a window nobody asked for.
     */
    #[Decision('D-ANS-116')]
    #[Test]
    public function theWindowIsOneFilterHoweverManyEndsItHas(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $forge->backlog('newest', createdSince: '2026-08-01', limit: 2);
        $forge->backlog('newest', createdBefore: '2026-08-20', createdSince: '2026-08-01', limit: 2);

        $reads = self::pageRead($asked);
        self::assertStringContainsString('created_on=%3E%3D2026-08-01', $reads[0]);
        self::assertStringContainsString('created_on=%3E%3C2026-08-01%7C2026-08-20', $reads[1]);
    }

    /**
     * Which way the rest of the set lies, said at the end the caller asked
     * about. What this page leaves out is older than its last row, so what
     * closes the gap is a later day. The sentence every other order has
     * points at an earlier one — `D-ANS-116`.
     */
    #[Decision('D-ANS-116')]
    #[Test]
    public function theRecentEndSaysWhichWayTheRestOfTheSetLies(): void
    {
        $asked = [];
        Forge::useReader(self::tracker($asked));

        $page = Registry::call('typo3_forge_lookup', ['backlog' => 'newest', 'limit' => 2]);

        self::assertStringContainsString('2 of 479', $page->text);
        self::assertStringContainsString('newest filed first', $page->text);
        self::assertStringContainsString('older than its last row', $page->text);
        self::assertStringContainsString('pass createdSince', $page->text);
        self::assertStringNotContainsString('an earlier date', $page->text);
        // Which the caller decides, and this does not: a subject that reads
        // like the report in hand is a candidate for one call more.
        self::assertStringContainsString('never a duplicate', $page->text);
    }

    /**
     * An issue under no Category is in no area. So a duplicate check narrowed
     * by one answers about the part of the backlog under an area. It looks like
     * an answer about the whole of it. #110533 — the issue the session that
     * asked for this could not find — has none, read from the tracker on
     * 2026-08-27 — `D-ANS-116`.
     */
    #[Decision('D-ANS-116')]
    #[Test]
    public function anAreaSaysThatTheIssuesUnderNoneAreOutsideIt(): void
    {
        $asked = [];
        Forge::useReader(self::tracker($asked));

        $narrowed = Registry::call('typo3_forge_lookup', ['backlog' => 'newest', 'category' => 'rte', 'limit' => 2]);

        self::assertStringContainsString('no Category at all is in no area', $narrowed->text);
        self::assertStringContainsString('ask again without category', $narrowed->text);
    }

    /**
     * The workflow that covers a page of the backlog opens with the word that the
     * choice from it is not the caller's. That is the one thing a duplicate
     * check cannot give. So the recent end has none of it
     * (`D-ANS-116`), and the two orders a triage reads have it as they did
     * (`D-SKL-038`).
     */
    #[Decision('D-ANS-116')]
    #[Decision('D-SKL-038')]
    #[Test]
    public function theRecentEndHasNoTriageWorkflow(): void
    {
        self::assertNull(ForgeLookup::workflow('answered', 'newest'));
        self::assertNotNull(ForgeLookup::workflow('answered', 'oldest'));
        self::assertNotNull(ForgeLookup::workflow('answered', 'stale'));
    }

    /**
     * The page reads of an enumeration, which is what the filter assertion
     * stood against. The fill of a page's relations is `/issues.json` too, and
     * it has none of them.
     *
     * @param list<string> $asked
     * @return list<string>
     */
    private static function pageRead(array $asked): array
    {
        return array_values(array_filter(
            $asked,
            static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json'),
        ));
    }

    /**
     * `D-SKL-038`. A caller with a page of the backlog is in one workflow,
     * and the readings that decide a row are `D-SKL-031`'s five.
     *
     * `feedback/2026-08-24-173116` is the session that shows what the answer
     * was short of. It enumerated the backlog here, chose ten candidates itself
     * and found four of them already fixed, with code reads and throwaway
     * tests. `typo3-core-issue-triage` stood published in its checkout and
     * stayed shut, and the two calls the tail names are the two it says it
     * never made.
     */
    #[Decision('D-SKL-038')]
    #[Test]
    public function aPageOfTheBacklogIsHandedTheWorkflowThatCoversIt(): void
    {
        $said = ForgeLookup::workflow('answered', 'oldest');

        self::assertNotNull($said);
        self::assertStringContainsString('typo3-core-issue-triage', $said);
        // The five reads, least costly first, which is what decides a row and what
        // age does not.
        self::assertStringContainsString('already happened to it', $said);
        self::assertStringContainsString('The category, against the branch', $said);
        self::assertStringContainsString('Where the symptom appears', $said);
        self::assertStringContainsString('How far the mechanism reaches', $said);
        self::assertStringContainsString('What the suite already models', $said);
        // The two calls that make the first and the last of them cost little, which
        // the reporting session made neither of.
        self::assertStringContainsString('typo3_gerrit_lookup', $said);
        self::assertStringContainsString('typo3_changelog_lookup', $said);
        // And not the tool that session proposed for a statement: a name nobody
        // invokes is what `D-ANS-061` ruled out.
        self::assertStringNotContainsString('typo3_server_scope', $said);

        // The issue and the query forms enumerate nothing and take none of it.
        // "Has somebody already fixed this" precedes triage, patch development
        // and review alike, so there is no one workflow to name.
        self::assertNull(ForgeLookup::workflow('answered', ''));
        // Nothing to give where no row came back.
        self::assertNull(ForgeLookup::workflow('empty', 'oldest'));
        self::assertNull(ForgeLookup::workflow('unavailable', 'oldest'));
    }

    /**
     * The tail stands under the rows and nowhere else.
     *
     * A breakdown is the shape of a set rather than the candidates in it. An
     * issue read by number is the other question — `D-SKL-038`.
     */
    #[Decision('D-SKL-038')]
    #[Test]
    public function theWorkflowStandsUnderThePageOfCandidates(): void
    {
        $asked = [];
        Forge::useReader(self::tracker($asked));

        $page = Registry::call('typo3_forge_lookup', ['backlog' => 'oldest', 'limit' => 2]);
        $shape = Registry::call('typo3_forge_lookup', ['backlog' => 'oldest', 'limit' => 2, 'breakdown' => true]);
        $issue = Registry::call('typo3_forge_lookup', ['issue' => 14858]);

        self::assertStringContainsString('typo3-core-issue-triage', $page->text);
        self::assertStringNotContainsString('typo3-core-issue-triage', $shape->text);
        self::assertStringNotContainsString('typo3-core-issue-triage', $issue->text);
    }

    /**
     * The first read names the call the row does not spare, which is
     * `D-ANS-069`'s first **Wrong if** and what it fired on.
     * `feedback/2026-08-26-223414` read four `ABANDONED` rows off one page,
     * called them attempts that died and opened none of the changes. The state
     * is on the row; what the reading turns on is the argument under it.
     */
    #[Decision('D-ANS-069')]
    #[Test]
    public function theFirstReadingNamesWhatTheRowLeavesToACall(): void
    {
        $said = ForgeLookup::workflow('answered', 'stale');

        self::assertNotNull($said);
        self::assertStringContainsString('the reading is the argument under that state', $said);
        self::assertStringContainsString('typo3_gerrit_lookup', $said);
        self::assertStringContainsString('grounds to read it rather than to pass the row over', $said);
    }

    /**
     * The comment filter names the read it narrows, because the words that
     * invited it are what a caller matches its own call against. The session of
     * `feedback/2026-08-26-223414` called its enumeration a sweep of
     * candidates, passed `notes` with it, and credited a filter that never ran
     * (`D-FBK-018`).
     */
    #[Decision('D-FBK-018')]
    #[Test]
    public function theCommentFilterInvitesTheReadingItNarrows(): void
    {
        $notes = ForgeLookup::inputSchema()['properties']['notes']['description'];

        self::assertStringContainsString('one issue at a time', $notes);
        self::assertStringContainsString('Narrows issue; query and backlog ignore it.', $notes);
    }

    /**
     * A date the tracker cannot read stays out rather than goes over the wire.
     * Redmine answers an unparseable filter with the unfiltered set, which is a
     * set about everything wearing the shape of a set about one thing.
     */
    #[Test]
    public function onlyADateReachesTheDateFilter(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $forge->backlog('oldest', createdBefore: 'last year', limit: 2);

        $issues = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/issues.json')));
        self::assertStringNotContainsString('created_on=', $issues[0]);
    }

    /**
     * Nobody types "RTE (rtehtmlarea + ckeditor)", so the caller's own word
     * matches against the project's names. At a word boundary, because a
     * substring match answers "rte" with every category that contains "Reporter"
     * — `D-ANS-054`.
     */
    #[Decision('D-ANS-054')]
    #[Test]
    public function anAreaIsNamedInTheCallersWordsAndMatchedAtAWordBoundary(): void
    {
        $categories = [
            'Backend API' => 971,
            'Backend User Interface' => 972,
            'RTE (rtehtmlarea + ckeditor)' => 1001,
            'Performance Reporter' => 1005,
        ];

        self::assertSame(['RTE (rtehtmlarea + ckeditor)'], IssueTracker::named($categories, 'rte'));
        // Every word beats one word: an exact name is not widened by the
        // fallback that makes a half-remembered one work at all.
        self::assertSame(['Backend API'], IssueTracker::named($categories, 'backend api'));
        // And a word that several selects contain selects them all rather than guessing
        // which was meant.
        self::assertSame(
            ['Backend API', 'Backend User Interface'],
            IssueTracker::named($categories, 'backend ui'),
        );
        self::assertSame([], IssueTracker::named($categories, 'quantumflux'));
    }

    /** The areas selected reach the tracker as its own alternation, in one call. */
    #[Test]
    public function anAreaNamingSeveralCategoriesIsOneCallAndSaysWhichItUsed(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog('oldest', category: 'backend', limit: 2);

        $issues = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        self::assertCount(1, $issues);
        self::assertStringContainsString('category_id=971%7C972', $issues[0]);
        self::assertSame(['Backend API', 'Backend User Interface'], $answer['categoriesUsed']);
    }

    /**
     * The word a caller in a checkout has.
     *
     * Half the system extension keys name no area, and `impexp` is one. The
     * catalog says where that extension's issues go, so the call reads them
     * instead of answers the vocabulary (`D-ANS-142`).
     */
    #[Decision('D-ANS-142')]
    #[Test]
    public function aSystemExtensionKeyReachesTheAreaItsIssuesAreFiledUnder(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog('oldest', category: 'impexp', limit: 2);

        self::assertSame(['Import/Export (T3D)'], $answer['categoriesUsed']);
        // Resolved, so the vocabulary is not enumerated beside it.
        self::assertSame([], $answer['categories']);

        // The Composer package is the other spelling of the same word.
        $package = $forge->backlog('oldest', category: 'typo3/cms-impexp', limit: 2);
        self::assertSame(['Import/Export (T3D)'], $package['categoriesUsed']);

        // An extension whose issues land in the general areas has none, and
        // that word gets the vocabulary as before.
        $unmapped = $forge->backlog('oldest', category: 'lowlevel', limit: 2);
        self::assertSame([], $unmapped['categoriesUsed']);
        self::assertContains('Frontend', $unmapped['categories']);
    }

    /**
     * The areas asked for rather than arrived at by a word that failed.
     *
     * Somebody at the Category field of a new report wants the list and has no
     * subject to narrow by. The only route to it was a word wrong enough to
     * name none — `D-KNW-113`. It reads no issue, because the enumeration is
     * the answer and not a filter on one.
     */
    #[Decision('D-KNW-113')]
    #[Test]
    public function theAreasAreEnumeratedWithoutAWordThatHasToFail(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog('oldest', category: '*', limit: 2);

        self::assertSame([], array_filter($asked, static fn(string $url): bool => str_contains($url, '/issues.json')));
        self::assertSame('answered', $answer['status']);
        self::assertSame([], $answer['categoriesUsed']);
        self::assertContains('RTE (rtehtmlarea + ckeditor)', $answer['categories']);
        self::assertContains('Frontend', $answer['categories']);
    }

    /**
     * A project that did not answer is an outage and not a project with no
     * areas. That is what an empty list read as the vocabulary would say.
     */
    #[Decision('D-KNW-113')]
    #[Test]
    public function areasThatCouldNotBeReadAreSaidToBeUnreachable(): void
    {
        $forge = self::over(static fn(): ?string => null);

        $answer = $forge->backlog('oldest', category: '*', limit: 2);

        self::assertSame('unavailable', $answer['status']);
        self::assertSame('source-not-answering', $answer['cause']);
        self::assertSame([], $answer['categories']);
    }

    /**
     * A word naming no area is an answer about the word. Sent on without a
     * filter it would come back as the whole backlog. That reads as "everything
     * is about the RTE" and is the one mistake this path can make —
     * `D-ANS-054`.
     */
    #[Decision('D-ANS-054')]
    #[Test]
    public function awordThatNamesNoAreaReadsNothingAndSaysWhichAreasExist(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog('oldest', category: 'quantumflux', limit: 2);

        self::assertSame([], array_filter($asked, static fn(string $url): bool => str_contains($url, '/issues.json')));
        self::assertSame('empty', $answer['status']);
        self::assertSame([], $answer['categoriesUsed']);
        self::assertContains('RTE (rtehtmlarea + ckeditor)', $answer['categories']);
    }

    /**
     * The areas come from the project rather than from a list here. So a
     * category the core adds is one this can filter by without a release —
     * `D-ANS-054`.
     */
    #[Decision('D-ANS-054')]
    #[Test]
    public function theAreasAreReadFromTheProjectAndCached(): void
    {
        $calls = 0;
        $forge = new Forge(function (string $url) use (&$calls): string {
            $calls++;

            return (string) json_encode(str_contains($url, '/issues.json') ? self::PAGE : self::PROJECT);
        });

        self::assertArrayHasKey('RTE (rtehtmlarea + ckeditor)', $forge->categories());
        $forge->categories();

        self::assertSame(1, $calls, 'the project was read again for a list that changes between releases');
    }

    /**
     * The two pages of memberships the project answers with, in the shape
     * measured on 2026-08-19: 185 members, a hundred to a page.
     */
    private const MEMBERS = [
        'memberships' => [
            ['id' => 193, 'user' => ['id' => 320, 'name' => 'Benni Mack'], 'roles' => [['id' => 7, 'name' => 'Leader']]],
            ['id' => 210, 'user' => ['id' => 52, 'name' => 'Frank Nägler'], 'roles' => [['id' => 4, 'name' => 'Member']]],
            ['id' => 244, 'user' => ['id' => 61, 'name' => 'Daniel Goerz'], 'roles' => [['id' => 4, 'name' => 'Member']]],
            ['id' => 245, 'user' => ['id' => 77, 'name' => 'Daniel Siepmann'], 'roles' => [['id' => 4, 'name' => 'Member']]],
            // A group contains no issues, and reading its name as a person's is a
            // filter that answers nothing.
            ['id' => 300, 'group' => ['id' => 9, 'name' => 'Security Team'], 'roles' => [['id' => 4, 'name' => 'Member']]],
        ],
        'total_count' => 4,
    ];

    /**
     * The tracker takes a numeric user id and answers no public user list. So
     * the name a caller has resolves here or the question cannot go out at
     * all — `D-ANS-089`.
     */
    #[Decision('D-ANS-089')]
    #[Test]
    public function aPersonIsResolvedAgainstTheProjectsOwnMembers(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog(reportedBy: 'Frank Nägler', assignedTo: 'Benni Mack', limit: 2);

        $issues = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        self::assertStringContainsString('author_id=52', $issues[0]);
        self::assertStringContainsString('assigned_to_id=320', $issues[0]);
        self::assertSame(
            [
                ['filter' => 'reportedBy', 'asked' => 'Frank Nägler', 'name' => 'Frank Nägler', 'id' => 52, 'candidates' => []],
                ['filter' => 'assignedTo', 'asked' => 'Benni Mack', 'name' => 'Benni Mack', 'id' => 320, 'candidates' => []],
            ],
            $answer['people'],
        );
    }

    /**
     * Half a name is not a person. Two people merged into one backlog is a
     * wrong answer nothing about it says is wrong. So the answer picks neither
     * and names both, which is what a caller asks again with — `D-ANS-089`.
     */
    #[Decision('D-ANS-089')]
    #[Test]
    public function aNameTwoPeopleHaveResolvesToNeitherAndAnswersWithBoth(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $answer = $forge->backlog(reportedBy: 'daniel', limit: 2);

        self::assertSame([], array_filter($asked, static fn(string $url): bool => str_contains($url, 'author_id=')));
        self::assertSame('empty', $answer['status']);
        self::assertSame(['Daniel Goerz', 'Daniel Siepmann'], $answer['people'][0]['candidates']);
    }

    /**
     * A quarter of the reporters have no membership, 24 of the 100 newest
     * issues on 2026-08-19. So the members alone would answer "no such person"
     * about people who have filed dozens — `D-ANS-089`.
     */
    #[Decision('D-ANS-089')]
    #[Test]
    public function aNameNoMemberHasIsResolvedFromTheIssuesThatNameIt(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;
            if (str_contains($url, '/memberships.json')) {
                return (string) json_encode(self::MEMBERS);
            }
            if (str_contains($url, '/search.json')) {
                return (string) json_encode(self::HITS);
            }
            if (str_contains($url, 'issue_id=')) {
                return (string) json_encode(self::FIELDS_BY_A_REPORTER);
            }

            return (string) json_encode(self::PAGE);
        });

        $answer = $forge->backlog(reportedBy: 'Nicole Zingg', limit: 2);

        self::assertSame('Nicole Zingg', $answer['people'][0]['name']);
        self::assertSame(2737, $answer['people'][0]['id']);
        $issues = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        self::assertStringContainsString('author_id=2737', $issues[0]);
    }

    /** The issues a search for a name matched, filed by the person named. */
    private const FIELDS_BY_A_REPORTER = [
        'issues' => [
            [
                'id' => 105403,
                'subject' => 'f:image and cache busting issue',
                'tracker' => ['name' => 'Bug'],
                'status' => ['name' => 'Under Review'],
                'author' => ['id' => 2737, 'name' => 'Nicole Zingg'],
            ],
        ],
        'total_count' => 1,
    ];

    /**
     * A name nothing here has is an answer about the name. Sent on without
     * a filter it would be the backlog of everybody. That is the mistake the
     * guard on a word that names no area exists for — `D-ANS-089`.
     */
    #[Decision('D-ANS-089')]
    #[Test]
    public function aNameNothingHereHasReadsNothing(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;
            if (str_contains($url, '/memberships.json')) {
                return (string) json_encode(self::MEMBERS);
            }
            if (str_contains($url, '/search.json')) {
                return (string) json_encode(['results' => [], 'total_count' => 0]);
            }

            return (string) json_encode(self::PROJECT);
        });

        $answer = $forge->backlog(reportedBy: 'Konrad Michalik', limit: 2);

        self::assertSame([], array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        self::assertSame('empty', $answer['status']);
        self::assertSame([], $answer['people'][0]['candidates']);
        self::assertSame(0, $answer['people'][0]['id']);
    }

    /**
     * What somebody has filed over the years is mostly closed, and the
     * enumeration the tracker answers by default hides all of it — `D-ANS-089`.
     */
    #[Decision('D-ANS-089')]
    #[Test]
    public function theStatusIsWhatPutsWhatAPersonAlreadyFiledInReach(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $forge->backlog(status: 'all', reportedBy: 'Frank Nägler', limit: 2);
        $forge->backlog(status: 'closed', reportedBy: 'Frank Nägler', limit: 2);

        $issues = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        self::assertStringContainsString('status_id=%2A', $issues[0]);
        self::assertStringContainsString('status_id=closed', $issues[1]);
    }

    /**
     * The dimension the filter selects on stands on the row as well. So a page
     * says who reports it without a call per row — `D-ANS-089`.
     */
    #[Decision('D-ANS-089')]
    #[Test]
    public function aRowSaysWhoFiledIt(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $results = $forge->backlog('oldest', limit: 2)['results'];

        self::assertSame('Frank Nägler', $results[0]['reportedBy']);
        // A row the tracker named nobody on has none, which is the answer
        // it gave rather than a call that was not made.
        self::assertSame('', $results[1]['reportedBy']);
    }

    /**
     * A page contains a hundred and the project has more, so a member on the
     * second page would otherwise be a person nobody can name.
     */
    #[Test]
    public function theMembersAreReadUntilTheProjectsOwnCountIsCovered(): void
    {
        $asked = [];
        $forge = new Forge(function (string $url) use (&$asked): string {
            $asked[] = $url;

            return (string) json_encode(['memberships' => [], 'total_count' => 185]);
        });

        $forge->people('Benni Mack');
        // A name no member has goes on to the issues that name it, which
        // is not what this counts.
        $asked = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/memberships.json')));

        self::assertCount(2, $asked);
        self::assertStringContainsString('offset=0', $asked[0]);
        self::assertStringContainsString('offset=100', $asked[1]);
    }

    /**
     * The members come in once and stay. A membership arrives when somebody
     * joins, and a session that filters by person asks for the same names on
     * every call it makes.
     */
    #[Test]
    public function theMembersAreReadOncePerProcess(): void
    {
        $calls = 0;
        $forge = new Forge(function (string $url) use (&$calls): string {
            $calls++;

            return (string) json_encode(self::MEMBERS);
        });

        self::assertSame(['Benni Mack' => 320], $forge->people('Benni Mack'));
        $forge->people('Benni Mack');

        self::assertSame(1, $calls, 'the memberships were read again for a list that changes between releases');
    }

    /**
     * The tracker ANDs its filters. So the question somebody says, everything
     * of this person's, is two reads and a merge here. Or two calls and a merge
     * in the caller (`feedback/2026-08-19-134706`) — `D-ANS-090`.
     */
    #[Decision('D-ANS-090')]
    #[Test]
    public function aUnionIsTwoReadsMergedAndCountedWithoutTheIssuesBothHave(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;
            if (str_contains($url, '/memberships.json')) {
                return (string) json_encode(self::MEMBERS);
            }
            if (str_contains($url, 'review.typo3.org') || str_contains($url, 'issue_id=')) {
                return (string) json_encode(['issues' => [], 'total_count' => 0]);
            }
            if (str_contains($url, 'author_id=52&assigned_to_id=52') || str_contains($url, 'assigned_to_id=52&author_id=52')) {
                return (string) json_encode(['issues' => [], 'total_count' => 3]);
            }

            return (string) json_encode(str_contains($url, 'author_id=') ? self::FILED : self::ASSIGNED);
        });

        $answer = $forge->backlog(involving: 'Frank Nägler', limit: 5);

        $reads = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        self::assertCount(3, $reads, 'the union was not two reads and the count of what they share');
        // The issue both reads have is one row and counted once.
        self::assertSame([14858, 23633, 89326], array_column($answer['results'], 'issue'));
        self::assertSame(9, $answer['total'], '6 and 6 less the 3 both have');
        self::assertSame('involving', $answer['people'][0]['filter']);
    }

    /**
     * A merge keeps the end the caller asked for. Both reads come back newest
     * first. A merge in the other order would answer the two oldest rows of a
     * page the caller asked the newest of — `D-ANS-116`.
     */
    #[Decision('D-ANS-116')]
    #[Test]
    public function aMergedUnionKeepsTheEndItWasAskedFor(): void
    {
        $forge = self::over(static function (string $url): string {
            if (str_contains($url, '/memberships.json')) {
                return (string) json_encode(self::MEMBERS);
            }
            if (str_contains($url, 'review.typo3.org') || str_contains($url, 'issue_id=')) {
                return (string) json_encode(['issues' => [], 'total_count' => 0]);
            }

            return (string) json_encode(str_contains($url, 'author_id=') ? self::FILED : self::ASSIGNED);
        });

        $newest = $forge->backlog('newest', involving: 'Frank Nägler', limit: 2);
        $oldest = $forge->backlog('oldest', involving: 'Frank Nägler', limit: 2);

        self::assertSame([89326, 23633], array_column($newest['results'], 'issue'));
        self::assertSame([14858, 23633], array_column($oldest['results'], 'issue'));
    }

    /** What the author read answers, one row of it shared with the other. */
    private const FILED = [
        'issues' => [
            ['id' => 14858, 'subject' => 'One', 'created_on' => '2005-07-11T10:22:33Z', 'updated_on' => '2026-01-23T08:11:00Z'],
            ['id' => 23633, 'subject' => 'Two', 'created_on' => '2010-09-28T11:00:00Z', 'updated_on' => '2023-07-04T09:00:00Z'],
        ],
        'total_count' => 6,
    ];

    /** What the assignee read answers. */
    private const ASSIGNED = [
        'issues' => [
            ['id' => 23633, 'subject' => 'Two', 'created_on' => '2010-09-28T11:00:00Z', 'updated_on' => '2023-07-04T09:00:00Z'],
            ['id' => 89326, 'subject' => 'Three', 'created_on' => '2019-10-01T07:00:00Z', 'updated_on' => '2023-11-09T10:00:00Z'],
        ],
        'total_count' => 6,
    ];

    /**
     * A person's history has no other words to narrow it by, so a page of 50
     * out of 621 leaves the rest reachable by nothing. What answers it is the
     * distribution of the set (`feedback/2026-08-19-134651`) — `D-ANS-090`.
     */
    #[Decision('D-ANS-090')]
    #[Test]
    public function aBreakdownCountsTheWholeSet(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;
            if (str_contains($url, '/memberships.json')) {
                return (string) json_encode(self::MEMBERS);
            }
            if (!str_contains($url, '/issues.json')) {
                return (string) json_encode(self::PROJECT);
            }

            return (string) json_encode(self::COUNTED);
        });

        $answer = $forge->backlog(status: 'all', reportedBy: 'Frank Nägler', breakdown: true);

        $reads = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        // A thousand rows are read for four fields, and the few a page contains
        // are read again with what decides which one to open.
        self::assertStringNotContainsString('include=', $reads[0]);
        $again = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, 'issue_id=1%2C2%2C3')));
        self::assertStringContainsString('include=relations%2Cattachments', $again[0] ?? '');
        // A set a page contains comes back with its rows beside the counts. A
        // session asked for those 18 rows a second time (`D-ANS-090`).
        self::assertSame([1, 2, 3], array_column($answer['results'], 'issue'));
        self::assertSame(3, $answer['breakdown']['read']);
        self::assertTrue($answer['breakdown']['complete']);
        self::assertSame(
            [
                ['dimension' => 'status', 'buckets' => [['name' => 'Closed', 'count' => 2], ['name' => 'New', 'count' => 1]], 'withheldBuckets' => 0, 'withheldCount' => 0],
                ['dimension' => 'tracker', 'buckets' => [['name' => 'Bug', 'count' => 2], ['name' => 'Task', 'count' => 1]], 'withheldBuckets' => 0, 'withheldCount' => 0],
                // An issue under no area is a bucket rather than a row left
                // out, so the areas add up to what the read took.
                ['dimension' => 'category', 'buckets' => [['name' => 'Backend API', 'count' => 1], ['name' => 'Fluid', 'count' => 1], ['name' => 'none', 'count' => 1]], 'withheldBuckets' => 0, 'withheldCount' => 0],
                ['dimension' => 'year', 'buckets' => [['name' => '2015', 'count' => 2], ['name' => '2024', 'count' => 1]], 'withheldBuckets' => 0, 'withheldCount' => 0],
                // The year anything last moved, which is what an updatedBefore
                // that makes the set fit a page is chosen by.
                ['dimension' => 'touched', 'buckets' => [['name' => '2020', 'count' => 1], ['name' => '2026', 'count' => 1]], 'withheldBuckets' => 0, 'withheldCount' => 0],
            ],
            $answer['breakdown']['counts'],
        );
    }

    /** What a counted read answers: the fields the four dimensions come off. */
    private const COUNTED = [
        'issues' => [
            [
                'id' => 1,
                'status' => ['name' => 'Closed'],
                'tracker' => ['name' => 'Bug'],
                'category' => ['name' => 'Fluid'],
                'created_on' => '2015-03-01T10:00:00Z',
                'updated_on' => '2020-05-01T10:00:00Z',
            ],
            [
                'id' => 2,
                'status' => ['name' => 'Closed'],
                'tracker' => ['name' => 'Task'],
                'created_on' => '2015-06-01T10:00:00Z',
            ],
            [
                'id' => 3,
                'status' => ['name' => 'New'],
                'tracker' => ['name' => 'Bug'],
                'category' => ['name' => 'Backend API'],
                'created_on' => '2024-01-01T10:00:00Z',
                'updated_on' => '2026-08-06T15:50:22Z',
            ],
        ],
        'total_count' => 3,
    ];

    /**
     * A hundred rows is what one request answers. A set larger than that comes
     * page by page rather than as a count off the first of them — `D-ANS-090`.
     */
    #[Decision('D-ANS-090')]
    #[Test]
    public function theCountedReadPagesUntilTheWholeMatchedSetIsRead(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            if (str_contains($url, '/issues.json')) {
                $asked[] = $url;

                return (string) json_encode(['issues' => [], 'total_count' => 150]);
            }

            return (string) json_encode(self::PROJECT);
        });

        $forge->backlog(breakdown: true);

        self::assertCount(2, $asked);
        self::assertStringContainsString('limit=100', $asked[0]);
        self::assertStringContainsString('offset=100', $asked[1]);
    }

    /**
     * A topic inside an area, which category alone answers with a hundred
     * issues and query cannot reach by area. A session left the tool for curl
     * and a regex of six stems (`D-ANS-180`).
     */
    #[Decision('D-ANS-180')]
    #[Test]
    public function wordsNarrowTheWholeSetToTheIssuesAboutThem(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;
            if (str_contains($url, 'review.typo3.org')) {
                return ")]}'\n[]";
            }
            if (!str_contains($url, '/issues.json')) {
                return (string) json_encode(self::PROJECT);
            }

            return (string) json_encode(['issues' => [
                ['id' => 11, 'subject' => 'Overlay of a translated record loses its relation', 'description' => ''],
                ['id' => 12, 'subject' => 'Repository count is wrong', 'description' => 'Only with l10n_mode exclude.'],
                ['id' => 13, 'subject' => 'Validator message is cut', 'description' => 'Nothing about languages.'],
                ['id' => 14, 'subject' => 'Untranslatable property', 'description' => 'A mid-word match is no match.'],
            ], 'total_count' => 4]);
        });

        $answer = $forge->backlog('stale', category: 'backend api', words: 'translat l10n', limit: 1, offset: 1);

        $reads = array_values(array_filter($asked, static fn(string $url): bool => str_contains($url, '/projects/typo3cms-core/issues.json')));
        // The whole set the filters select, and no page of it.
        self::assertStringContainsString('limit=100', $reads[0]);
        self::assertStringNotContainsString('include=', $reads[0]);
        // Any of the words at the start of a word, so the stem reaches the
        // subject and the field name reaches the description.
        self::assertSame(2, $answer['total']);
        self::assertSame(['read' => 4, 'complete' => true], $answer['wordsScan']);
        // The second of the two matches, read again with its relations.
        self::assertSame([12], array_column($answer['results'], 'issue'));
        self::assertNotEmpty(array_filter($asked, static fn(string $url): bool => str_contains($url, 'issue_id=12&')));
    }

    /**
     * A page past the first, which the tracker pages itself on one read
     * (`D-ANS-180`).
     */
    #[Decision('D-ANS-180')]
    #[Test]
    public function anOffsetReadsThePageAfterTheOnesBeforeIt(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        $forge->backlog('oldest', limit: 50, offset: 50);

        $read = self::pageRead($asked)[0];
        self::assertStringContainsString('limit=50', $read);
        self::assertStringContainsString('offset=50', $read);
        self::assertStringContainsString('include=relations%2Cattachments', $read);
    }

    /**
     * The stale end measured by what a person wrote, and a review the status
     * claims while every change under it was given up (`D-ANS-181`).
     *
     * Four issues one person touched within minutes and without a word came
     * back as fresh. The journal here contains a person's comment, a bot's ping
     * after it, and a field edit after both.
     */
    #[Decision('D-ANS-181')]
    #[Test]
    public function theStaleEndSaysWhenAPersonLastCommented(): void
    {
        $asked = [];
        $forge = self::over(function (string $url) use (&$asked): string {
            $asked[] = $url;
            if (str_contains($url, 'review.typo3.org')) {
                return ")]}'\n"
                    . '[{"project":"Packages/TYPO3.CMS","branch":"main","subject":"[BUGFIX] Given up",'
                    . '"status":"ABANDONED","_number":90001,"current_revision_number":1,"current_revision":"a1","revisions":{'
                    . '"a1":{"commit":{"message":"[BUGFIX] Given up\n\nResolves: #21\nChange-Id: I9\n"}}}}]';
            }
            if (str_contains($url, '/issues/21.json')) {
                return (string) json_encode(['issue' => ['id' => 21, 'journals' => [
                    ['user' => ['name' => 'Garvin Hicking'], 'notes' => 'Still happens on main.', 'created_on' => '2026-04-23T07:56:51Z'],
                    ['user' => ['name' => 'Gerrit Code Review'], 'notes' => 'Patch set 2 was pushed.', 'created_on' => '2026-05-01T09:00:00Z'],
                    ['user' => ['name' => 'Georg Ringer'], 'notes' => '', 'created_on' => '2026-08-06T15:50:22Z'],
                ]]]);
            }
            if (!str_contains($url, '/issues.json')) {
                return (string) json_encode(self::PROJECT);
            }

            return (string) json_encode(['issues' => [[
                'id' => 21,
                'subject' => 'Copy of a record keeps its slug',
                'status' => ['name' => 'Under Review'],
                'updated_on' => '2026-08-06T15:50:22Z',
            ]], 'total_count' => 1]);
        });

        $row = $forge->backlog('stale')['results'][0];
        self::assertSame('2026-08-06T15:50:22Z', $row['updatedOn']);
        self::assertSame('2026-04-23T07:56:51Z', $row['lastNoteOn']);
        self::assertTrue($row['reviewAbandoned']);

        // One read per row, on the stale end alone.
        $asked = [];
        self::assertSame('', $forge->backlog('oldest')['results'][0]['lastNoteOn']);
        self::assertSame([], array_filter($asked, static fn(string $url): bool => str_contains($url, '/issues/21.json')));
    }

    /**
     * A read that stops is a shape of one end of the set. A caller who reads
     * proportions off it would read them off the oldest thousand — `D-ANS-090`.
     */
    #[Decision('D-ANS-090')]
    #[Test]
    public function aBreakdownSaysWhereTheBoundCutTheRead(): void
    {
        $reads = 0;
        $forge = self::over(function (string $url) use (&$reads): string {
            if (str_contains($url, '/memberships.json')) {
                return (string) json_encode(self::MEMBERS);
            }
            if (!str_contains($url, '/issues.json')) {
                return (string) json_encode(self::PROJECT);
            }
            $reads++;

            return (string) json_encode([
                'issues' => [['id' => $reads, 'status' => ['name' => 'Closed'], 'created_on' => '2015-01-01T00:00:00Z']],
                'total_count' => 5000,
            ]);
        });

        $answer = $forge->backlog(status: 'all', reportedBy: 'Frank Nägler', breakdown: true);

        self::assertSame(10, $reads, 'the read is not bounded');
        self::assertFalse($answer['breakdown']['complete']);
        self::assertSame(5000, $answer['total']);
        self::assertSame(10, $answer['breakdown']['read']);
    }

    /**
     * The tail of an area count is subsystems containing one issue each, and what
     * it says is already said by the head. What it is not is silently dropped —
     * `D-ANS-090`.
     */
    #[Decision('D-ANS-090')]
    #[Test]
    public function theLargestBucketsAreAnsweredAndTheTailIsCounted(): void
    {
        $issues = [];
        foreach (range(1, 20) as $number) {
            $issues[] = [
                'id' => $number,
                'category' => ['name' => 'Area ' . $number],
                'created_on' => '2015-01-01T00:00:00Z',
            ];
        }
        $forge = self::over(static fn(string $url): string => (string) json_encode(
            str_contains($url, '/issues.json') ? ['issues' => $issues, 'total_count' => 20] : self::PROJECT,
        ));

        $areas = $forge->backlog(breakdown: true)['breakdown']['counts'][2];

        self::assertCount(12, $areas['buckets']);
        self::assertSame(8, $areas['withheldBuckets']);
        self::assertSame(8, $areas['withheldCount']);
    }

    /**
     * The areas are 54 names, and on a call that passed no category they are 54
     * names nobody asked for. Three times over in one session
     * (`feedback/2026-08-19-134717`) — `D-ANS-090`.
     */
    #[Decision('D-ANS-090')]
    #[Test]
    public function theAreasComeBackOnlyWhereAWordOfTheCallersNeedsCorrecting(): void
    {
        $asked = [];
        $forge = self::over(self::tracker($asked));

        self::assertSame([], $forge->backlog('oldest', limit: 2)['categories']);
        self::assertSame([], $forge->backlog('oldest', category: 'rte', limit: 2)['categories'], 'a word that resolved to one area');
        // The two it does the work on: a word that names none, and a word that
        // names several. What to ask instead is what the list answers.
        self::assertContains('Frontend', $forge->backlog('oldest', category: 'quantumflux', limit: 2)['categories']);
        self::assertContains('Frontend', $forge->backlog('oldest', category: 'backend', limit: 2)['categories']);
    }

    /**
     * A row says where the code its own report names stands, which is the one
     * thing an untouched status cannot say — `D-ANS-122`.
     *
     * The index answer has the description and no journal, so this comes
     * from the subject and the report and says nothing about the comments.
     */
    #[Decision('D-ANS-122')]
    #[Test]
    public function aRowSaysWhereTheCodeItsReportNamesIsInTheInstalledPackages(): void
    {
        Instance::discoverFrom($this->coreCheckoutShipping());
        $page = [
            'issues' => [[
                'id' => 71566,
                'subject' => 'ObjectAccess->getPropertyInternal fails on bool properties',
                'description' => 'The is_callable() in \TYPO3\CMS\Core\Utility\GeneralUtility is the cause, and'
                    . ' \TYPO3\CMS\Core\Database\DatabaseConnection is used below it.',
            ]],
            'total_count' => 1,
        ];
        $forge = self::over(static fn(string $url): string => (string) json_encode(
            str_contains($url, '/issues.json') ? $page : self::PROJECT,
        ));

        $cites = $forge->backlog('stale', limit: 1)['results'][0]['cites'];

        // The read takes the subject with the description. Its bare name is the
        // only handle five of the 25 stale Bugs of `D-ANS-122` give at all.
        self::assertSame(
            ['TYPO3\CMS\Core\Utility\GeneralUtility', 'TYPO3\CMS\Core\Database\DatabaseConnection', 'ObjectAccess'],
            array_column($cites, 'name'),
        );
        self::assertSame(['shipped', 'notShipped', 'notShipped'], array_column($cites, 'state'));
    }

    /**
     * And a whole read of an issue takes its comments too, where a reproduction
     * regularly names the class the description never did.
     */
    #[Decision('D-ANS-122')]
    #[Test]
    public function anIssueIsReadForTheCodeItsCommentsNameAsWell(): void
    {
        Instance::discoverFrom($this->coreCheckoutShipping());
        $forge = self::over(fn(): string => (string) json_encode(['issue' => [
            'id' => 78607,
            'subject' => 'ValidationResults for-attribute',
            'description' => 'The rendered for-attribute is wrong.',
            'journals' => [[
                'user' => ['name' => 'Somebody'],
                'created_on' => '2016-06-01T10:00:00Z',
                'notes' => 'It comes out of \TYPO3\CMS\Core\Utility\GeneralUtility.',
            ]],
        ]]));

        $cites = $forge->issue(78607)['issue']['cites'];

        // The description names nothing and the subject's capitalised word is
        // not code, so what remains is what the comment named.
        self::assertSame(['TYPO3\CMS\Core\Utility\GeneralUtility'], array_column($cites, 'name'));
        self::assertSame('typo3/sysext/core/Classes/Utility/GeneralUtility.php', $cites[0]['in'][0]['path']);
    }

    /**
     * Without an installation every name is unplaced, and the answer's header
     * says so once. A suffix on each name repeats it and reads as "removed".
     */
    #[Decision('D-ANS-122')]
    #[Test]
    public function aRowNamesItsCodeBareWhereNoInstallationIsRead(): void
    {
        $unplaced = ['name' => 'TYPO3\CMS\Core\Utility\GeneralUtility', 'method' => 'makeInstance', 'state' => 'unplaced', 'in' => []];

        self::assertSame('Cites: TYPO3\CMS\Core\Utility\GeneralUtility::makeInstance', ForgeLookup::citedLine([$unplaced]));

        Instance::discoverFrom($this->coreCheckoutShipping());
        self::assertStringEndsWith(' — no installed package declares it', ForgeLookup::citedLine([$unplaced]));
    }

    /** A core checkout whose core package ships one of the two classes above. */
    private function coreCheckoutShipping(): string
    {
        $root = $this->coreCheckout();
        mkdir($root . '/typo3/sysext/core/Classes/Utility', 0o777, true);
        file_put_contents($root . '/typo3/sysext/core/Classes/Utility/GeneralUtility.php', "<?php\n");

        return $root;
    }
}
