<?php

declare(strict_types=1);

namespace TYPO3\DevCompanion\Search;

/**
 * The most of a query a corpus still contains, as a query a caller can ask.
 *
 * What a caller needs when the intersection is empty and the per-term counts
 * cannot say it: which words have to go (`D-ANS-016`). It is one pass rather
 * than a subset lattice. A subset reaches an item exactly when that item
 * contains every word of it. So the largest subsets that reach anything are the
 * largest sets of words a single item contains. The matcher is the caller's,
 * because the answer is only true of the corpus behind it. A subset offered on
 * the wrong one names items the re-query does not return.
 */
final class Subsets
{
    /**
     * Every largest subset that reaches an item rather than the best of them.
     * On `form set yaml registration deprecated` there are two, and they reach
     * one entry each. The one a tie-break picks first is `Unify form setup YAML
     * loading` rather than the deprecation the caller looked for.
     *
     * @param array<int, string> $texts One searchable text per item of the corpus.
     * @param array<int, string> $terms
     * @param callable(string, string): bool $contains Whether a text contains a term.
     * @return array<int, array{terms: array<int, string>, matchCount: int}> Narrowest first.
     */
    public static function largestReaching(array $texts, array $terms, callable $contains): array
    {
        if (count($terms) < 2) {
            return [];
        }

        $reached = [];
        $largest = 0;
        foreach ($texts as $text) {
            $contained = array_values(array_filter(
                $terms,
                static fn(string $term): bool => $contains($text, $term),
            ));
            // A subset, so a query that hits is not answered with itself, and a
            // single word is what the per-term counts already say.
            if (count($contained) < 2 || count($contained) === count($terms)) {
                continue;
            }
            $largest = max($largest, count($contained));
            $key = implode(' ', $contained);
            $reached[$key] = ($reached[$key] ?? 0) + 1;
        }

        $subsets = [];
        foreach ($reached as $key => $matchCount) {
            $contained = explode(' ', (string) $key);
            if (count($contained) === $largest) {
                $subsets[] = ['terms' => $contained, 'matchCount' => $matchCount];
            }
        }
        usort($subsets, static fn(array $a, array $b): int => $a['matchCount'] <=> $b['matchCount']);

        return $subsets;
    }
}
