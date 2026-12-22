<?php

declare(strict_types=1);

namespace JonathanNaylor\AbstractCheck;

/** Flags common problems in a dissertation abstract. It never rewrites the text. */
final class AbstractChecker
{
    public function __construct(
        private readonly int $minWords = 150,
        private readonly int $maxWords = 300,
    ) {
        if ($minWords < 0 || $maxWords < $minWords) {
            throw new \InvalidArgumentException('Limits must satisfy 0 <= minWords <= maxWords.');
        }
    }

    public function wordCount(string $text): int
    {
        return preg_match_all("/[\p{L}\p{N}]+(?:[.,'’\-][\p{L}\p{N}]+)*/u", $text) ?: 0;
    }

    /** @return array<string, string> rule name => message */
    public function check(string $text): array
    {
        $text = trim($text);
        $words = $this->wordCount($text);
        $issues = [];

        if ($words < $this->minWords) {
            $issues['too_short'] = "Only {$words} words; the minimum is {$this->minWords}.";
        } elseif ($words > $this->maxWords) {
            $issues['too_long'] = "{$words} words; the limit is {$this->maxWords}.";
        }
        if (preg_match('/\b(will|shall|is going to|are going to)\b/iu', $text, $m)) {
            $issues['future_tense'] = "Found \"{$m[0]}\". The study is finished, so report it in the past tense.";
        }
        if (preg_match('/\((?:[^()]*\D)?(?:19|20)\d{2}[a-z]?(?:,[^()]*)?\)|\[\d+(?:\s*[,–-]\s*\d+)*\]/u', $text, $m)
            && !preg_match('/^\((?:19|20)\d{2}\s*[–-]/u', $m[0])) {
            $issues['citation'] = "Possible citation: {$m[0]}. Abstracts normally leave citations out.";
        }
        if (preg_match('/^\s*(?:[-*•]|\d+[.)])\s+/mu', $text)) {
            $issues['list'] = 'Use one continuous paragraph instead of a list.';
        }
        if (preg_match('/\R\s*\R/u', $text)) {
            $issues['paragraphs'] = 'More than one paragraph. Most UK universities expect a single one.';
        }
        $acronyms = $this->unexplainedAcronyms($text);
        if ($acronyms !== []) {
            $issues['acronyms'] = 'Explain on first use: ' . implode(', ', $acronyms) . '.';
        }

        return $issues;
    }

    /** @return list<string> acronyms never given in brackets, e.g. "National Health Service (NHS)" */
    public function unexplainedAcronyms(string $text): array
    {
        preg_match_all('/\b[A-Z]{2,6}s?\b/', $text, $m);
        $found = array_unique(array_map(static fn (string $a): string => rtrim($a, 's'), $m[0]));

        return array_values(array_filter(
            $found,
            static fn (string $a): bool => !preg_match('/\(' . $a . 's?\)/', $text) && !in_array($a, ['UK', 'US', 'USA', 'EU'], true)
        ));
    }
}
