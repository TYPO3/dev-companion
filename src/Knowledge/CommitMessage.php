<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Knowledge;

/**
 * Drafts a TYPO3 commit message and checks it against the rules of the workflow
 * it is for. Touches no checkout, and the one thing it reads is the release
 * lines a `Releases:` trailer stands against.
 *
 * The draft comes out ready to use, so everything the rules demand of a commit
 * message has to be true for what this class returns. An agent copies the block
 * verbatim, and a defect in it lands in the patch. That is why the body wraps
 * at 72 characters here instead of only gets a complaint.
 *
 * For the same reason the checks judge the draft rather than the input behind
 * it. Whatever the draft lacks, it says so as a placeholder. A trailer this
 * class fills in never also reports as absent.
 */
final class CommitMessage
{
    /** The longest line the core's commit hook accepts, and the column a project body wraps at. */
    public const BODY_WIDTH = 72;

    /**
     * The column a core body wraps at. One under the hook, because the core's
     * own `AGENTS.md` says no line may reach 72, and a session that reads both
     * measures to the stricter one and amends a draft the hook took. The
     * maintainer chose the column over that amend on 2026-09-19, `D-GUI-020`.
     */
    public const CORE_WRAP_WIDTH = 71;

    /**
     * What the draft writes where an answer belongs, and what it refuses to
     * read back as one.
     *
     * A message handed in for a check contains whatever the caller left in it. A
     * placeholder that survived that far is still the unanswered field it
     * started as. So it drops before the checks run and the field reports as
     * absent again. Otherwise the one moment a caller asks about the message
     * they will commit is the moment this class calls it clean. No value is one
     * anybody could have meant. No Forge issue has the number ISSUE_NUMBER,
     * and no branch has the name RELEASE_TARGET.
     */
    public const ISSUE_PLACEHOLDER = '#ISSUE_NUMBER';
    public const RELEASE_PLACEHOLDER = 'RELEASE_TARGET';

    /**
     * The core's own workflow: Forge issues, release targets, Gerrit.
     *
     * What a commit message looks like and what has to come with a commit
     * message are two different rules, and only the first one travels. The
     * subject keyword, the 52/72 limits and the wrap are in use in TYPO3
     * projects and extensions throughout, and so are `Resolves:` and
     * `Related:`. What the core alone uses is the Forge issue behind them, the
     * `Releases:` trailer and the changelog, `D-GUI-017`.
     */
    public const WORKFLOW_CORE = 'core';

    /** Any other repository: the same message rules, and only the trailers the caller passed. */
    public const WORKFLOW_PROJECT = 'project';

    /** Both, as a schema enumerates them and a completion offers them. */
    public const WORKFLOWS = [self::WORKFLOW_CORE, self::WORKFLOW_PROJECT];

    /** Keywords a contributor may use; [SECURITY] belongs to the Security Team. */
    private const KEYWORDS = ['BUGFIX', 'FEATURE', 'TASK', 'DOCS'];

    /**
     * [SECURITY] is a keyword the core uses — it is the Security Team that
     * writes those commits, which is why a contributor may not. Outside the
     * core nobody contains that reservation, and a repository that updates a
     * vulnerable dependency has the same word for it.
     */
    public const PROJECT_KEYWORDS = ['BUGFIX', 'FEATURE', 'TASK', 'DOCS', 'SECURITY'];

    /**
     * Trailers this class understands; anything else stays as it
     * is.
     */
    private const KNOWN_TRAILERS = ['resolves', 'related', 'releases'];

    /**
     * Trailers a core commit message may not contain.
     *
     * What an agent adds about itself, which the author field already says. The
     * sign-off is not among them: a contributor may set it, and nothing asks
     * for it, `D-KNW-167`. A list of names rather than a list of what may
     * stay, because the merged history contains `Reverts:` and the security
     * team's trailers too, `D-KNW-161`.
     */
    private const REFUSED_TRAILERS = ['co-authored-by', 'claude-session', 'assisted-by', 'generated-by'];

    /**
     * Prefixes that say the change is not offered for merge yet.
     *
     * They stand before the keyword where `[!!!]` stands and are not keywords.
     * A subject reads `[WIP][BUGFIX] …`. `[POC]` appears as `[PoC]` as often as
     * not, which is why the match ignores case. What they mark is a state
     * rather than a kind of change, so they come off before the merge and no
     * merged commit has one.
     */
    private const DRAFT_PREFIXES = ['WIP', 'POC'];

    /**
     * A body that counts what the change touched, which the core's own bodies
     * do not. `D-KNW-155` measured how few.
     *
     * Numerals only: a body that spells "sixty-eight files" is outside the
     * measurement and outside what this matches.
     */
    private const COUNTED_SCOPE = '/\b\d+\s+(files?|occurrences?|places?|spellings?|classes|methods|instances|usages|call sites)\b/i';

    /**
     * A path into the source tree or a fully qualified class name in the
     * body, `D-GUI-037`. A URL is taken out before the match. A path that
     * names a runtime directory or a module id describes behaviour and passes.
     */
    private const NAMED_PATH = '~(?<![\w/:])(?:[\w.-]+/){2,}[\w.-]+\.(?:php|ts|js|html|xlf|s?css|rst|typoscript|tsconfig)\b'
        . '|\btypo3/sysext/\w+/\S+'
        . '|\\\\?[A-Z]\w*(?:\\\\[A-Z]\w*){2,}~';

    /**
     * @param array{
     *   keyword?: string,
     *   summary: string,
     *   issue?: ?string,
     *   issues?: array<int, string>,
     *   relatedIssues?: array<int, string>,
     *   releases?: array<int, string>,
     *   body?: ?string,
     *   draftPrefixes?: array<int, string>,
     *   isBreaking?: ?bool,
     *   isDeprecation?: ?bool,
     *   extraTrailers?: array<int, string>,
     *   workflow?: string
     * } $input
     * @return array{message: string, checks: array<int, array{level: string, code: string, message: string}>}
     */
    public static function create(array $input): array
    {
        $workflow = self::workflow($input['workflow'] ?? null);
        $keyword = trim((string) ($input['keyword'] ?? ''));
        $summary = self::normalizeSummary((string) $input['summary']);
        $isBreaking = self::classification($input['isBreaking'] ?? null);
        $isDeprecation = self::classification($input['isDeprecation'] ?? null);

        $issues = [];
        foreach (array_merge([$input['issue'] ?? null], $input['issues'] ?? []) as $issue) {
            $normalized = self::normalizeIssue(is_string($issue) ? $issue : null);
            if ($normalized !== null && $normalized !== self::ISSUE_PLACEHOLDER) {
                $issues[$normalized] = true;
            }
        }
        $issues = array_keys($issues);

        $relatedIssues = [];
        foreach ($input['relatedIssues'] ?? [] as $related) {
            $normalized = self::normalizeIssue($related);
            if ($normalized !== null) {
                $relatedIssues[$normalized] = true;
            }
        }
        $relatedIssues = array_keys($relatedIssues);

        $releases = array_values(array_filter(
            $input['releases'] ?? [],
            static fn(string $release): bool => $release !== self::RELEASE_PLACEHOLDER,
        ));

        // A draft prefix the caller wrote stays rather than gets a correction.
        // The answer is the message they are about to commit. A strip of the
        // one word that says "not yet" would hand back a subject that offers
        // the patch for merge. That it has to go before the merge is a check.
        $drafts = '';
        foreach ($input['draftPrefixes'] ?? [] as $marker) {
            $drafts .= '[' . $marker . ']';
        }
        $prefix = $drafts . ($isBreaking === true ? '[!!!]' : '') . '[' . ($keyword === '' ? 'KEYWORD' : $keyword) . ']';
        $subject = $prefix . ' ' . $summary;
        $wrapped = self::wrapBody(
            isset($input['body']) ? (string) $input['body'] : '',
            $workflow === self::WORKFLOW_CORE ? self::CORE_WRAP_WIDTH : self::BODY_WIDTH,
        );
        $body = $wrapped['body'];

        $parts = [$subject];
        if ($body !== '') {
            $parts[] = "\n" . $body;
        }

        $isCore = $workflow === self::WORKFLOW_CORE;
        $trailers = [];
        if ($isCore && $issues === []) {
            $trailers[] = 'Resolves: ' . self::ISSUE_PLACEHOLDER;
        }
        foreach ($issues as $issue) {
            $trailers[] = 'Resolves: ' . $issue;
        }
        foreach ($relatedIssues as $related) {
            $trailers[] = 'Related: ' . $related;
        }
        // A placeholder rather than a plausible default. Which branches a
        // change goes out on is a decision. A draft that quietly says "main" is
        // one the caller cannot tell from one they made. Outside the core there
        // is nothing to place it against, so it stays out unless the caller
        // named the releases themselves.
        if ($isCore) {
            $trailers[] = 'Releases: ' . ($releases === [] ? self::RELEASE_PLACEHOLDER : implode(', ', $releases));
        } elseif ($releases !== []) {
            $trailers[] = 'Releases: ' . implode(', ', $releases);
        }
        foreach ($input['extraTrailers'] ?? [] as $trailer) {
            $trailers[] = $trailer;
        }

        if ($trailers !== []) {
            $parts[] = '';
            $parts = array_merge($parts, $trailers);
        }

        return [
            'message' => implode("\n", $parts),
            'checks' => self::checks(
                $keyword,
                $subject,
                $summary,
                $body,
                $wrapped['joined'],
                $issues,
                $isBreaking,
                $isDeprecation,
                $releases,
                $workflow,
                $input['draftPrefixes'] ?? [],
            ),
        ];
    }

    /**
     * What the caller said about the change, or null where nobody said.
     *
     * `false` and "not supplied" are different answers to a classification the
     * tool cannot derive. So the second stays separate rather than folds into
     * the first, R-GUI-011.
     */
    private static function classification(mixed $value): ?bool
    {
        return $value === null ? null : (bool) $value;
    }

    /**
     * The workflow a message is for, the core's by default.
     *
     * An unknown value is the core's too rather than an exception. The argument
     * exists to take rules away. A typo must not be a way to end up with fewer
     * of them than the caller asked for.
     */
    public static function workflow(mixed $workflow): string
    {
        // Core stands as a statement rather than a fallback, `D-GUI-010`. Three
        // audiences reach this server and one of them has a Forge issue, so the
        // unstated call is the project one. The core routes name the argument
        // where a contributor already is.
        return strtolower(trim((string) $workflow)) === self::WORKFLOW_CORE
            ? self::WORKFLOW_CORE
            : self::WORKFLOW_PROJECT;
    }

    /**
     * Splits an existing commit message into the parts create() works on. So a
     * message written by hand, or amended on a patch set that exists, passes
     * the check as a whole. No second assembly from fields.
     *
     * Trailers this class does not know stay untouched, `Change-Id:`
     * above all, which the commit hook writes and an amend must keep.
     *
     * @return array{
     *     input: array{
     *         keyword: string,
     *         summary: string,
     *         issues: array<int, string>,
     *         relatedIssues: array<int, string>,
     *         releases: array<int, string>,
     *         body: string,
     *         draftPrefixes: array<int, string>,
     *         isBreaking: ?bool,
     *         extraTrailers: array<int, string>
     *     },
     *     checks: array<int, array{level: string, code: string, message: string}>
     * }
     */
    public static function parse(string $message, string $workflow = self::WORKFLOW_CORE): array
    {
        $workflow = self::workflow($workflow);
        $lines = preg_split('/\R/', trim($message)) ?: [];
        $checks = [];

        $subject = trim(array_shift($lines) ?? '');
        if ($subject === '') {
            throw new \InvalidArgumentException('The commit message is empty.');
        }

        $keyword = '';
        // A subject without [!!!] answers nothing. The caller may have
        // classified the change as not breaking, or never have classified it.
        $isBreaking = null;
        $draftPrefixes = [];
        $summary = $subject;
        // The markers in front of the keyword come off one at a time, in
        // whatever order the subject has them. [WIP][!!!][FEATURE] says what
        // [!!!][WIP][FEATURE] says. The peel first is also what lets a subject
        // that is nothing but a marker report as the absent keyword it is.
        // [WIP] Livesearch is one, and it is not an unknown keyword.
        $rest = $subject;
        $markers = '/^\[(' . implode('|', array_merge(['!!!'], self::DRAFT_PREFIXES)) . ')\]\s*/i';
        while (preg_match($markers, $rest, $marker) === 1) {
            if ($marker[1] === '!!!') {
                $isBreaking = true;
            } else {
                $draftPrefixes[] = strtoupper($marker[1]);
            }
            $rest = substr($rest, strlen($marker[0]));
        }
        $summary = $rest;

        if ($draftPrefixes !== []) {
            $checks[] = [
                'level' => 'warning',
                'code' => 'not-merge-ready',
                'message' => sprintf(
                    '%s says the change is still being worked on and is not offered for merge. It comes off '
                        . 'before the patch is merged, where [!!!] is the only prefix a subject may have.',
                    implode('', array_map(
                        static fn(string $marker): string => '[' . $marker . ']',
                        $draftPrefixes,
                    )),
                ),
            ];
        }

        if (preg_match('/^\[([A-Za-z]+)\]\s*(.*)$/', $rest, $matches) === 1) {
            $keyword = strtoupper($matches[1]);
            $summary = trim($matches[2]);

            $keywordCheck = self::keywordCheck($keyword, $workflow);
            if ($keywordCheck !== null) {
                $checks[] = $keywordCheck;
                $keyword = '';
            }
        } else {
            $checks[] = [
                'level' => 'error',
                'code' => 'missing-keyword',
                'message' => 'The summary line must start with a TYPO3 keyword, for example "[BUGFIX] Fix ...".',
            ];
        }

        if ($lines !== [] && trim($lines[0]) !== '') {
            $checks[] = [
                'level' => 'warning',
                'code' => 'body-blank-line',
                'message' => 'Separate the summary line and the body with a blank line.',
            ];
        }

        // Everything from the last trailer block to the end belongs to the
        // trailers. A line only counts as one when it has a known trailer
        // name or a hyphenated git-style one (Change-Id, Reviewed-by). So a
        // body sentence like "Note: ..." stays body text.
        $trailerLines = [];
        while ($lines !== []) {
            $last = trim((string) end($lines));
            if ($last === '') {
                array_pop($lines);
                continue;
            }
            if (!self::isTrailer($last)) {
                break;
            }
            array_unshift($trailerLines, $last);
            array_pop($lines);
        }

        $issues = [];
        $relatedIssues = [];
        $releases = [];
        $extraTrailers = [];
        $order = [];
        foreach ($trailerLines as $trailer) {
            [$name, $value] = array_map('trim', explode(':', $trailer, 2));
            $key = strtolower($name);
            if (!in_array($key, self::KNOWN_TRAILERS, true)) {
                if ($workflow === self::WORKFLOW_CORE && in_array($key, self::REFUSED_TRAILERS, true)) {
                    $checks[] = [
                        'level' => 'error',
                        'code' => 'refused-trailer',
                        'message' => sprintf(
                            'The %s: line is off the draft. A core commit has no trailer that names the agent or '
                                . 'the session it came from, whatever the checkout you are working in says. Merged '
                                . 'commits by people who do not follow the rule have one now and then, and that is no '
                                . 'precedent for a draft. typo3_rule_lookup with documentId '
                                . 'core/contribution/commit-messages has the rule.',
                            $name,
                        ),
                    ];
                    // Dropped rather than kept. The draft this
                    // returns goes into the commit as it stands. A refused
                    // trailer left in it would be the answer at odds with its
                    // own check.
                    continue;
                }
                $extraTrailers[] = $trailer;
                continue;
            }
            $order[] = $key;
            match ($key) {
                'resolves' => $issues[] = $value,
                'related' => $relatedIssues[] = $value,
                'releases' => $releases = array_values(array_filter(array_map(
                    'trim',
                    explode(',', $value)
                ), static fn(string $release): bool => $release !== '')),
            };
        }

        // The draft writes the three in one order, which is the order merged
        // core commits have them. A reviewer reads the checks rather than a
        // diff of the draft, so a move says so.
        $given = array_values(array_unique($order));
        $drafted = array_values(array_intersect(self::KNOWN_TRAILERS, $given));
        if ($given !== $drafted) {
            $named = static fn(array $keys): string => implode(' before ', array_map(
                static fn(string $key): string => ucfirst($key) . ':',
                $keys,
            ));
            $checks[] = [
                'level' => 'info',
                'code' => 'trailers-reordered',
                'message' => sprintf(
                    'The draft puts %s%s. The message had %s.',
                    $named($drafted),
                    $workflow === self::WORKFLOW_CORE ? ', the order merged core commits have them in' : '',
                    $named($given),
                ),
            ];
        }

        return [
            'input' => [
                'keyword' => $keyword,
                'summary' => $summary,
                'issues' => $issues,
                'relatedIssues' => $relatedIssues,
                'releases' => $releases,
                'body' => trim(implode("\n", $lines)),
                'draftPrefixes' => $draftPrefixes,
                'isBreaking' => $isBreaking,
                'extraTrailers' => $extraTrailers,
            ],
            'checks' => $checks,
        ];
    }

    /**
     * What is wrong with the keyword, or null when nothing is.
     *
     * Written once because both entry points need the same verdict. A parsed
     * message has its keyword in the subject, an assembled one has it
     * as an argument. A keyword the core reserves has to meet a refusal on both
     * paths.
     *
     * @return array{level: string, code: string, message: string}|null
     */
    private static function keywordCheck(string $keyword, string $workflow): ?array
    {
        $allowed = $workflow === self::WORKFLOW_PROJECT ? self::PROJECT_KEYWORDS : self::KEYWORDS;
        if (in_array($keyword, $allowed, true)) {
            return null;
        }

        if ($keyword === 'SECURITY') {
            return [
                'level' => 'error',
                'code' => 'security-keyword',
                'message' => '[SECURITY] is reserved for the TYPO3 Security Team. Use [BUGFIX] or [TASK]. '
                    . 'In a repository of your own, pass workflow="project" — there the keyword is yours to use.',
            ];
        }

        return [
            'level' => 'error',
            'code' => 'unknown-keyword',
            'message' => sprintf(
                'Unknown keyword [%s]. Use %s.',
                $keyword,
                implode(', ', array_map(static fn(string $keyword): string => '[' . $keyword . ']', $allowed)),
            ),
        ];
    }

    /**
     * How long the subject is, what made it that long, what the limit leaves
     * the summary, and who writes the shorter one.
     *
     * The caller passes `summary` and the rule measures the subject the keyword
     * makes of it. So a message that names one and counts the other reads as a
     * claim about what the caller passed. A session cut the nine characters it
     * was over, twice, before the arithmetic became visible, the feedback of
     * 2026-08-05. The answer states the room so the first answer is enough.
     *
     * The draft keeps the summary it got, and the check says so and names the
     * call that measures a replacement, `D-GUI-021`.
     */
    private static function subjectLength(int $length, string $summary, int $limit, string $verdict): string
    {
        $prefix = $length - mb_strlen($summary);

        return sprintf(
            'The subject line is %d characters long: a %d-character summary plus %d for the keyword prefix. '
                . '%s in total, which leaves the summary %d — %d fewer than the one you passed. '
                . 'The draft contains your summary as you wrote it: a shorter one makes a different claim about '
                . 'the change, and that claim is yours. '
                . 'Call again with the shortened text as summary="..." and this call measures the subject it makes. '
                . 'Passed beside a message it replaces the subject alone, keeping the body and every trailer, '
                . 'Change-Id included.',
            $length,
            $length - $prefix,
            $prefix,
            $verdict,
            $limit - $prefix,
            $length - $limit,
        );
    }

    /**
     * What is wrong with one branch in the `Releases:` trailer, or null when
     * nothing is.
     *
     * The check says the line takes a patch and no more than that. Whether the
     * defect is on it stays the author's read, `D-ANS-058`. A branch nobody
     * knows is a warning rather than an error, because the list ages in one
     * direction only. A maintained line further back than the ordinary reach is
     * legitimate where the developer decided it for a critical fix. So the check
     * says whom to ask rather than refuses it, `D-ANS-203`.
     *
     * @return array{level: string, code: string, message: string}|null
     */
    private static function releaseLineCheck(string $release, string $keyword): ?array
    {
        $state = ReleaseLines::state($release);
        if ($state === ReleaseLines::DEVELOPMENT) {
            return null;
        }
        if ($state === ReleaseLines::MAINTAINED) {
            $ordinary = ReleaseLines::ordinary();
            if (
                in_array($release, $ordinary, true)
                || !in_array($keyword, ['BUGFIX', 'TASK'], true)
            ) {
                return null;
            }

            return [
                'level' => 'warning',
                'code' => 'older-release-line',
                'message' => sprintf(
                    '%s is maintained, and a %s is released on %s. An older line takes only a fix that is '
                        . 'critical for security or for data consistency, and the developer decides that. Ask the '
                        . 'developer before you name the line, or leave it out.',
                    $release,
                    $keyword,
                    implode(', ', $ordinary),
                ),
            ];
        }

        if ($state === ReleaseLines::UNKNOWN) {
            return [
                'level' => 'warning',
                'code' => 'unknown-release-line',
                'message' => sprintf(
                    '"%s" is not a release line this server knows. The lines taking a patch today are %s, read from '
                        . '%s on %s — a branch opened since then is one this list is missing rather than one you may '
                        . 'not name.',
                    $release,
                    implode(', ', ReleaseLines::releasable()),
                    ReleaseLines::source(),
                    ReleaseLines::readAt(),
                ),
            ];
        }

        return [
            'level' => 'error',
            'code' => 'unmaintained-release-line',
            'message' => sprintf(
                '%s, so a patch pushed to Gerrit is not released there. The lines taking one today are %s.',
                ReleaseLines::describe($release),
                implode(', ', ReleaseLines::releasable()),
            ),
        ];
    }

    private static function isTrailer(string $line): bool
    {
        if (preg_match('/^([A-Za-z][A-Za-z-]*):\s*\S/', $line, $matches) !== 1) {
            return false;
        }

        return in_array(strtolower($matches[1]), self::KNOWN_TRAILERS, true)
            || str_contains($matches[1], '-');
    }

    public static function normalizeIssue(?string $issue): ?string
    {
        $trimmed = trim((string) $issue);
        if ($trimmed === '') {
            return null;
        }

        return str_starts_with($trimmed, '#') ? $trimmed : '#' . $trimmed;
    }

    /**
     * @param array<int, array{first: int, last: int}> $joined
     * @param array<int, string> $issues
     * @param array<int, string> $releases
     * @param array<int, string> $draftPrefixes
     * @return array<int, array{level: string, code: string, message: string}>
     */
    private static function checks(
        string $keyword,
        string $subject,
        string $summary,
        string $body,
        array $joined,
        array $issues,
        ?bool $isBreaking,
        ?bool $isDeprecation,
        array $releases,
        string $workflow,
        array $draftPrefixes = []
    ): array {
        $checks = [];
        $isCore = $workflow === self::WORKFLOW_CORE;
        $isDraft = $draftPrefixes !== [];

        if ($keyword !== '') {
            $keywordCheck = self::keywordCheck($keyword, $workflow);
            if ($keywordCheck !== null) {
                $checks[] = $keywordCheck;
            }
        }

        if ($isCore && $issues === [] && !$isDraft) {
            $checks[] = ['level' => 'error', 'code' => 'missing-issue', 'message' => 'A Forge issue is required. Add a Resolves: #12345 line.'];
        }

        // A change the subject marks as work in progress is not up for merge,
        // and the Forge issue is what a merge requires. A demand for it on a
        // draft is a demand for a trailer on a message that does not ask for
        // one. A session dropped it, kept "#xxxxxx" on its author's own
        // instruction, and reported the error as false against the change in
        // front of it.
        if ($isCore && $issues === [] && $isDraft) {
            $checks[] = [
                'level' => 'info',
                'code' => 'issue-owed-before-merge',
                'message' => 'No Forge issue, which is what the draft prefix allows: the change is not offered '
                    . 'for merge yet. Resolves: is required before it is, and the commit-msg hook refuses a '
                    . 'message without one, so a placeholder is committed past the hook rather than through it.',
            ];
        }

        // Both workflows, because the rule is the message's shape, `D-GUI-029`.
        if ($body === '') {
            $checks[] = [
                'level' => 'warning',
                'code' => 'body-missing',
                'message' => 'The message has no body. Add one or two sentences: the decision behind the change, '
                    . 'and what matters that the diff does not show. Leave out what the diff shows.',
            ];
        }

        $sentences = self::proseSentences($body);
        if ($sentences > 2) {
            $checks[] = [
                'level' => 'warning',
                'code' => 'body-too-long',
                'message' => sprintf(
                    'The body has %d sentences. Keep one or two: the decision behind the change, and what matters '
                        . 'that the diff does not show. Leave out what the diff shows.',
                    $sentences,
                ),
            ];
        }

        // What a reviewer takes out by hand. Measured over the 3396 commits on
        // main since 2025-01-01: twelve bodies name a count of what the change
        // touched, `D-KNW-155`. Core only, which is where the measurement ran.
        if ($isCore && $body !== '' && preg_match(self::COUNTED_SCOPE, $body, $counted) === 1) {
            $checks[] = [
                'level' => 'info',
                'code' => 'body-counts-what-it-touched',
                'message' => sprintf(
                    'The body says "%s". A core commit body does not count what the change touched — the number '
                        . 'is in the diff, and it is what a reviewer asks to have taken out. Say what changed and '
                        . 'why instead.',
                    trim($counted[0]),
                ),
            ];
        }

        $withoutUrls = preg_replace('~\b\w+://\S+~', '', $body) ?? $body;
        if ($isCore && preg_match(self::NAMED_PATH, $withoutUrls, $named) === 1) {
            $checks[] = [
                'level' => 'warning',
                'code' => 'body-names-a-path',
                'message' => sprintf(
                    'The body names "%s". A core commit body names no file path and no fully qualified class '
                        . 'name: the diff shows both. Say what the change does in the words a reader knows.',
                    $named[0],
                ),
            ];
        }

        if ($isCore && $releases === []) {
            $checks[] = [
                'level' => 'warning',
                'code' => 'missing-releases',
                'message' => sprintf(
                    'The draft contains "Releases: %s". Replace it with the branches this change is released on. '
                        . 'The lines that can take a patch at all are %s, which is not the list this change belongs '
                        . 'on: a bug fix and a task go to %s, and an older line is named only where the '
                        . 'developer says so, for a fix that is critical for security or for data consistency. Which '
                        . 'lines have the defect is the other half and is your reading, verified on each branch you name.',
                    self::RELEASE_PLACEHOLDER,
                    implode(', ', ReleaseLines::releasable()),
                    implode(', ', ReleaseLines::ordinary()),
                ),
            ];
        }

        foreach ($isCore ? $releases : [] as $release) {
            $releaseCheck = self::releaseLineCheck($release, $keyword);
            if ($releaseCheck !== null) {
                $checks[] = $releaseCheck;
            }
        }

        $length = mb_strlen($subject);
        if ($length > 72) {
            $checks[] = [
                'level' => 'error',
                'code' => 'summary-too-long',
                'message' => self::subjectLength($length, $summary, 72, 'Keep it under 72 characters'),
            ];
        } elseif ($length > 52) {
            $checks[] = [
                'level' => 'warning',
                'code' => 'summary-length-preferred',
                'message' => self::subjectLength($length, $summary, 52, 'Under 52 characters is preferred'),
            ];
        }

        if (!preg_match('/^[A-Z]/', $summary)) {
            $checks[] = ['level' => 'warning', 'code' => 'summary-capitalization', 'message' => 'Start the summary text with a capital letter after the keyword.'];
        }

        if ($isCore && str_contains($summary, 'EXT:')) {
            $checks[] = ['level' => 'warning', 'code' => 'summary-extension-prefix', 'message' => 'Avoid EXT:... in the summary when the changed files already show the system extension context.'];
        }

        // Which half of the wrap conflict this draft took, both ways round.
        // What joined here, what stayed over the width below, R-GUI-007.
        foreach ($joined as $run) {
            $checks[] = [
                'level' => 'info',
                'code' => 'body-lines-reflowed',
                'message' => sprintf(
                    'Lines %d to %d of the body you passed were joined into one paragraph and rewrapped at '
                    . '%d characters. Indent them to keep the line breaks you wrote.',
                    $run['first'],
                    $run['last'],
                    $isCore ? self::CORE_WRAP_WIDTH : self::BODY_WIDTH,
                ),
            ];
        }

        // The level follows the tools that enforce it. The core's
        // `Build/git-hooks/commit-msg` refuses the commit, and outside it no
        // hook runs, D-GUI-003.
        $overlong = self::overlongBodyLines($body);
        foreach ($overlong as $line) {
            $checks[] = [
                'level' => $isCore ? 'error' : 'warning',
                'code' => 'body-line-too-long',
                'message' => sprintf(
                    'Body line %d is %d characters long and could not be wrapped at %d characters '
                    . '(a URL, a code line, or another unbreakable token). %s',
                    $line['number'],
                    $line['length'],
                    self::BODY_WIDTH,
                    $isCore
                        ? 'Shorten or break it yourself: ' . self::lineLengthBoundary()
                            . ', indented, fenced and URL alike.'
                        : 'Shorten it if it is prose.',
                ),
            ];
        }

        if (self::bodyIsWrittenAsAList($body)) {
            $checks[] = [
                'level' => 'warning',
                'code' => 'body-written-as-a-list',
                'message' => 'The body is written as a list. Write it as short, precise prose; a list '
                    . 'belongs there to name what the change touched, not to make the argument.',
            ];
        }

        if ($isDeprecation === true && $isBreaking === true) {
            $checks[] = ['level' => 'error', 'code' => 'deprecation-breaking-prefix', 'message' => 'Deprecations must not use the [!!!] breaking prefix.'];
        }

        if ($isDeprecation === true && !in_array($keyword, ['TASK', 'FEATURE'], true)) {
            $checks[] = ['level' => 'error', 'code' => 'deprecation-keyword', 'message' => 'Deprecations may only use [TASK] or [FEATURE].'];
        }

        // The changelog and the release targets are the core's process, not the
        // message's shape. Both name a file and a role that exist in the core
        // repository alone.
        if ($isCore && ($isBreaking === true || $isDeprecation === true)) {
            $checks[] = [
                'level' => 'warning',
                'code' => 'changelog-required',
                'message' => 'Breaking changes and deprecations require a changelog RST file below typo3/sysext/core/Documentation/Changelog/. Validate it with ./Build/Scripts/runTests.sh -s checkRst.',
            ];
        }

        if ($isCore && $isBreaking === true) {
            foreach ($releases as $release) {
                if ($release !== 'main') {
                    $checks[] = ['level' => 'warning', 'code' => 'breaking-release-target', 'message' => 'Breaking changes should usually target main. Confirm older release targets with the release managers.'];
                    break;
                }
            }
        }

        if ($checks === []) {
            $checks[] = ['level' => 'info', 'code' => 'no-issues-found', 'message' => 'No commit message readiness issues found by the local checks.'];
        }

        // The boundary rather than the width, and beside the clearance rather
        // than inside it. Where `body-line-too-long` fired it states the same
        // sentence, so the answer states the boundary once — `D-GUI-020`.
        if ($isCore && $overlong === []) {
            $checks[] = [
                'level' => 'info',
                'code' => 'line-length-boundary',
                'message' => self::lineLengthBoundary()
                    . '. It measures every line, not the body alone: the subject and the trailers are read the '
                    . 'same way. Where the checkout you are working in states the rule more strictly, that is the '
                    . 'boundary the commit runs through.',
            ];
        }

        // Beside whatever else the checks found rather than inside the
        // clearance. The message this came in on returned five reflow infos and
        // no clearance at all, R-GUI-011. A caller who named a deprecation has
        // read the diff, so the answer needs to say nothing there.
        if ($isCore && $isBreaking === null && $isDeprecation !== true) {
            $checks[] = [
                'level' => 'info',
                'code' => 'breaking-not-assessed',
                'message' => 'The subject has no [!!!] and the call passed no isBreaking, so the '
                    . 'classification was assumed rather than checked. It is a property of the diff, which this '
                    . 'tool never sees. Enumerate the public and protected members the diff removes, and the '
                    . 'ones whose signature it narrows or widens: a parameter added to a method widens that '
                    . 'signature whether or not the parameter is optional. A widened visibility is not one of '
                    . 'them. A protected member needs no entry, unless its class is abstract or a comment in '
                    . 'the file says that extensions may extend the class. '
                    . 'A changed constructor of a service that only the container builds needs none either. '
                    . 'Read the class and member docblocks while you are at it: a public member marked '
                    . '@internal needs an Important entry rather than a Breaking one, and it still needs an entry '
                    . '— only its type changes, which is what lets such a change reach a maintained release '
                    . 'line. isDeprecation is assumed the same way. Confirm all of it against the diff and call '
                    . 'again with what you found; typo3_rule_lookup(query "breaking change") has what each move '
                    . 'needs.',
            ];
        }

        return $checks;
    }

    private static function normalizeSummary(string $summary): string
    {
        return preg_replace('/\s+/', ' ', trim($summary)) ?? trim($summary);
    }

    /**
     * How many sentences the prose of a body has, `D-GUI-029`.
     *
     * A fenced or an indented block is a command or an output, and a list item
     * is a note, so neither counts. "e.g." and "i.e." end no sentence.
     */
    private static function proseSentences(string $body): int
    {
        $prose = [];
        $inFence = false;
        foreach (preg_split('/\R/', $body) ?: [] as $line) {
            if (str_starts_with(ltrim($line), '```')) {
                $inFence = !$inFence;
                continue;
            }
            if ($inFence || preg_match('/^(\s|[-*+]\s|\d+[.)]\s)/', $line) === 1) {
                continue;
            }
            $prose[] = $line;
        }
        $text = str_ireplace(['e.g.', 'i.e.'], '', implode(' ', $prose));

        return preg_match_all('/[.!?](?=\s|$)/', $text) ?: 0;
    }

    /**
     * Wraps the body at the width the workflow asks for, and says which runs
     * of the caller's lines it joined for it.
     *
     * Only prose reflows. Fenced code, indented blocks and list items keep
     * their structure. A word longer than the width goes on a line of its own
     * and the checks report it instead. Its indentation alone marks a block,
     * and which lines a `...:` lead-in gathers stays a question on purpose,
     * `D-GUI-003`.
     *
     * @return array{body: string, joined: array<int, array{first: int, last: int}>}
     */
    private static function wrapBody(string $body, int $width): array
    {
        $lines = preg_split('/\R/', trim($body)) ?: [];

        $output = [];
        $joined = [];
        $paragraph = [];
        $inFence = false;

        foreach ($lines as $index => $line) {
            $line = rtrim($line);

            if (str_starts_with(ltrim($line), '```')) {
                self::flushParagraph($output, $paragraph, $joined, $width);
                $inFence = !$inFence;
                $output[] = $line;
                continue;
            }

            if ($inFence || preg_match('/^\s/', $line) === 1) {
                self::flushParagraph($output, $paragraph, $joined, $width);
                $output[] = $line;
                continue;
            }

            if (trim($line) === '') {
                self::flushParagraph($output, $paragraph, $joined, $width);
                $output[] = '';
                continue;
            }

            if (preg_match('/^([-*+]\s+|\d+[.)]\s+)(.*)$/', $line, $matches) === 1) {
                self::flushParagraph($output, $paragraph, $joined, $width);
                $output[] = self::wrapParagraph(
                    $matches[2],
                    $matches[1],
                    str_repeat(' ', mb_strlen($matches[1])),
                    $width,
                );
                continue;
            }

            $paragraph[] = ['number' => $index + 1, 'text' => $line];
        }

        self::flushParagraph($output, $paragraph, $joined, $width);

        return ['body' => rtrim(implode("\n", $output)), 'joined' => $joined];
    }

    /**
     * Wraps the collected prose lines as one paragraph, appends them, and notes
     * the run where more than one line went into it.
     *
     * @param array<int, string> $output
     * @param array<int, array{number: int, text: string}> $paragraph
     * @param array<int, array{first: int, last: int}> $joined
     */
    private static function flushParagraph(array &$output, array &$paragraph, array &$joined, int $width): void
    {
        if ($paragraph === []) {
            return;
        }

        $wrapped = self::wrapParagraph(implode(' ', array_column($paragraph, 'text')), '', '', $width);
        // A paragraph the wrap put back line for line was joined in name only,
        // and a report of it sends the caller to diff the draft for nothing.
        if (count($paragraph) > 1 && $wrapped !== implode("\n", array_column($paragraph, 'text'))) {
            $joined[] = [
                'first' => $paragraph[0]['number'],
                'last' => $paragraph[array_key_last($paragraph)]['number'],
            ];
        }

        $output[] = $wrapped;
        $paragraph = [];
    }

    /** Greedy word wrap that never splits a word. */
    private static function wrapParagraph(string $text, string $firstPrefix, string $continuationPrefix, int $width): string
    {
        $lines = [];
        $current = null;

        foreach (preg_split('/\s+/', trim($text)) ?: [] as $word) {
            if ($word === '') {
                continue;
            }
            if ($current === null) {
                $current = $firstPrefix . $word;
                continue;
            }
            if (mb_strlen($current) + 1 + mb_strlen($word) <= $width) {
                $current .= ' ' . $word;
                continue;
            }
            $lines[] = $current;
            $current = $continuationPrefix . $word;
        }

        if ($current !== null) {
            $lines[] = $current;
        }

        return implode("\n", $lines);
    }

    /**
     * Where the hook's length gate runs, in the words both checks state it in.
     *
     * The width alone settles nothing for a caller whose own checkout writes
     * the rule one character stricter. That is the read three sessions worked
     * from, `D-GUI-020`.
     */
    private static function lineLengthBoundary(): string
    {
        return sprintf(
            'Build/git-hooks/commit-msg accepts a line of %d characters and refuses one of %d',
            self::BODY_WIDTH,
            self::BODY_WIDTH + 1,
        );
    }

    /**
     * Whether the body makes its argument as a list rather than as prose.
     *
     * An item of four words or more is a sentence somebody wrote as a bullet. A
     * shorter one names a class, a path or a rule the change touched, which is
     * what a list in a body is for. One such sentence is enough, `D-GUI-026`.
     */
    private static function bodyIsWrittenAsAList(string $body): bool
    {
        foreach (preg_split('/\R/', $body) ?: [] as $line) {
            $item = preg_replace('/^\s*([-*+]\s|\d+[.)]\s)/', '', $line, 1, $replaced);
            if ($replaced === 1 && count(preg_split('/\s+/', trim((string) $item)) ?: []) >= 4) {
                return true;
            }
        }

        return false;
    }

    /**
     * Lines the wrap could not bring below the width, with their position in
     * the body.
     *
     * @return array<int, array{number: int, length: int}>
     */
    private static function overlongBodyLines(string $body): array
    {
        $overlong = [];
        foreach (preg_split('/\R/', $body) ?: [] as $index => $line) {
            $length = mb_strlen($line);
            if ($length > self::BODY_WIDTH) {
                $overlong[] = ['number' => $index + 1, 'length' => $length];
            }
        }

        return $overlong;
    }
}
