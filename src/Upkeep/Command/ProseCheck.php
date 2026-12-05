<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Upkeep\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Output\OutputInterface;
use TYPO3\DevCompanion\Upkeep\Prose;
use TYPO3\DevCompanion\Upkeep\Voice;
use TYPO3\DevCompanion\Upkeep\Wrap;

/**
 * What the prose rules in AGENTS.md cost when nothing reads them.
 *
 * A test or a check enforces every other rule that file states, and a reader who
 * rereads the paragraph keeps "one point per sentence". This command counts. It
 * fails on two things: the bold sentence a requirement or a decision opens
 * with, and a sentence in a checked directory over its measure (`D-DOC-070`). It
 * reports the rest, over the three corpora `D-DOC-035` names.
 */
#[AsCommand(
    name: 'prose:check',
    description: 'the sentences over the STE measure, the passive and -ing forms, what the comments cost, and the leads that may not be',
)]
final class ProseCheck
{
    /** How many files the report names before it stops. */
    private const NAMED = 10;

    /**
     * The measures over the whole corpus, worst file first.
     *
     * The command reports a long sentence in the body and does nothing else. It
     * can be the right sentence, and a rewrite that satisfies a counter
     * produces two short ones that say what one said. The number serves the
     * file that has twenty of them, which nobody has read since its commit.
     * And, since `D-DOC-070`, the sweep that brings a directory to STE and
     * needs a worklist.
     */
    public function __invoke(OutputInterface $output): int
    {
        // What this checkout adds comes first, sentence by sentence, because
        // the writer of a new text reads this before the corpus — `D-DOC-073`.
        $new = Prose::newlyFlagged();
        Voice::heading($output, sprintf(
            '%d new sentences have a form the prose rules in AGENTS.md replace',
            count($new),
        ));
        foreach ($new as $sentence) {
            Voice::row($output, sprintf('%s  %s  %s', Voice::key(implode(', ', $sentence['flags']), 18), $sentence['file'], $sentence['text']));
        }
        if ($new !== []) {
            Voice::note($output, 'Rewrite each one before the commit, or keep it where the form is right: "is read" can be an adjective.');
        }

        $measured = array_map(Prose::measure(...), Prose::documents());
        usort($measured, static fn(array $a, array $b): int => count($b['over']) <=> count($a['over']));

        $sentences = array_sum(array_column($measured, 'sentences'));
        $over = array_sum(array_map(static fn(array $file): int => count($file['over']), $measured));

        Voice::heading($output, sprintf(
            '%d of %d sentences run past the STE measure (%d words, %d in a procedure), in %d files',
            $over,
            $sentences,
            Prose::MEASURE,
            Prose::PROCEDURE,
            count(array_filter($measured, static fn(array $file): bool => $file['over'] !== [])),
        ));

        foreach (array_slice(array_filter($measured, static fn(array $file): bool => $file['over'] !== []), 0, self::NAMED) as $file) {
            Voice::row($output, sprintf('%s  %s %s', Voice::key((string) count($file['over']), 3), $file['file'], Voice::dim(sprintf('(longest %d, measure %d)', $file['over'][0]['words'], $file['measure']))));
        }

        // STE's voice and verb rules, as upper bounds: "is read" can be an
        // adjective, and a regex cannot tell. Per file, so a sweep has its
        // worklist — `D-DOC-070`.
        foreach (['passive' => 'contain a passive form', 'ing' => 'contain an -ing form of a verb'] as $key => $what) {
            usort($measured, static fn(array $a, array $b): int => $b[$key] <=> $a[$key]);
            Voice::heading($output, sprintf(
                'At most %d of %d sentences %s',
                array_sum(array_column($measured, $key)),
                $sentences,
                $what,
            ));
            foreach (array_slice(array_filter($measured, static fn(array $file): bool => $file[$key] > 0), 0, self::NAMED) as $file) {
                Voice::row($output, sprintf('%s  %s', Voice::key((string) $file[$key], 3), $file['file']));
            }
        }

        // The other half, and the one nothing counted: what a client gets at
        // connect. It stands beside the corpus rather than folded into it,
        // because the number a reader wants here is the weight — a caller spends
        // tokens on all of it before it has asked anything — and not which of 578
        // markdown files is worst.
        $payload = Prose::payloadOverTheMeasure();
        Voice::heading($output, sprintf(
            'A client is handed %d characters of prose at connect, and %d of those sentences run past %d words',
            Prose::payloadWeight(),
            count($payload),
            Prose::MEASURE,
        ));
        foreach (array_slice($payload, 0, self::NAMED) as $entry) {
            Voice::row($output, sprintf('%s  %s', Voice::key((string) $entry['words'], 3), $entry['where']));
        }

        // The third corpus, and the one the sentence measure cannot see: a
        // comment that names its decision and retells it anyway is within the
        // measure on every sentence and is the duplicate the rule forbids.
        $weight = Prose::commentWeight();
        $retold = Prose::retellings();
        Voice::heading($output, sprintf(
            '%d of %d lines of PHP are comment, and %d comments name an entry and write past %d lines of prose',
            $weight['comment'],
            $weight['lines'],
            count($retold),
            Prose::RETOLD,
        ));
        foreach (array_slice($retold, 0, self::NAMED) as $comment) {
            Voice::row($output, sprintf(
                '%s  %s:%d %s',
                Voice::key((string) $comment['prose'], 3),
                $comment['file'],
                $comment['line'],
                Voice::dim('(' . implode(', ', $comment['names']) . ')'),
            ));
        }

        // The fourth corpus, and the one a formatter controls half of. Padding is
        // mechanical and `bin/cli prose:format` does it; the report is the
        // width that leaves, because a cell nobody can shorten is a list rather
        // than a table and only a reader can say which — `D-DOC-001`.
        $tables = Prose::tables();
        $wide = array_values(array_filter(
            $tables,
            static fn(array $table): bool => $table['cell'] > Wrap::COLUMN,
        ));
        Voice::heading($output, sprintf(
            '%d of %d tables contain a cell no line of %d columns fits',
            count($wide),
            count($tables),
            Wrap::COLUMN,
        ));
        foreach (array_slice($wide, 0, self::NAMED) as $table) {
            Voice::row($output, sprintf(
                '%s  %s:%d %s',
                Voice::key((string) $table['cell'], 3),
                $table['file'],
                $table['line'],
                Voice::dim(sprintf('(%d rows, %d wide)', $table['rows'], $table['width'])),
            ));
        }

        // The other half of the same rule, and the half nothing measured: a
        // title is the name a reader knows an entry by, not its statement said
        // again — `D-DOC-046`.
        $titles = Prose::titles();
        $joined = array_values(array_filter($titles, static fn(array $title): bool => $title['joined']));
        Voice::heading($output, sprintf(
            '%d titles state more than one thing, %d of them joining two claims outright',
            count($titles),
            count($joined),
        ));
        foreach (array_slice([...$joined, ...array_filter($titles, static fn(array $title): bool => !$title['joined'])], 0, self::NAMED) as $title) {
            Voice::row($output, sprintf('%s  %s %s', Voice::key((string) $title['words'], 3), Voice::key($title['id'], 11), $title['title']));
        }

        $names = Prose::names();
        $joined = array_values(array_filter($names, static fn(array $name): bool => $name['joined'] !== ''));
        Voice::heading($output, sprintf(
            '%d test names run past %d words, %d of them joining two claims outright',
            count($names),
            Prose::NAME_WORDS,
            count($joined),
        ));
        foreach (array_slice($names, 0, self::NAMED) as $name) {
            Voice::row($output, sprintf('%s  %s %s', Voice::key((string) $name['words'], 3), Voice::key($name['file'], 30), $name['name']));
        }

        $leads = Prose::leadsOverTheMeasure();
        $output->writeln('');
        $verdict = Voice::verdict(
            $output,
            count($leads),
            'Every requirement and decision opens within the measure.',
            sprintf('%d open with a sentence a reader cannot stop after:', count($leads)),
        );
        foreach ($leads as $lead) {
            Voice::row($output, sprintf('%s %3d words  %s…', Voice::key($lead['id'], 10), $lead['words'], substr($lead['text'], 0, 60)));
        }

        $checked = Prose::checkedOverTheMeasure();
        $checkedVerdict = Voice::verdict(
            $output,
            count($checked),
            sprintf('Every sentence in %s is within its measure.', implode(', ', Prose::CHECKED)),
            sprintf('%d sentences in %s run past their measure:', count($checked), implode(', ', Prose::CHECKED)),
        );
        foreach ($checked as $sentence) {
            Voice::row($output, sprintf('%3d words  %s  %s', $sentence['words'], $sentence['file'], $sentence['text']));
        }

        return max($verdict, $checkedVerdict);
    }
}
