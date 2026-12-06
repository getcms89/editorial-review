<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Application;

final readonly class ReviewResult
{
    /** @var list<Finding> */
    public array $findings;

    /** @param array<array-key, Finding> $findings */
    public function __construct(array $findings)
    {
        if (!array_is_list($findings) || count($findings) > 5) {
            throw new \UnexpectedValueException('Invalid editorial review.');
        }
        $this->findings = $findings;
    }

    /** @return list<array{quote: string, reason: string, suggestion: string}> */
    public function forText(string $text): array
    {
        $rows = [];
        foreach ($this->findings as $finding) {
            if (!str_contains($text, $finding->quote)) {
                throw new \UnexpectedValueException('The cited passage is missing from the saved draft.');
            }
            $rows[] = ['quote' => $finding->quote, 'reason' => $finding->reason, 'suggestion' => $finding->suggestion];
        }

        return $rows;
    }
}
