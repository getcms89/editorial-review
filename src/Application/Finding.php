<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Application;

final readonly class Finding
{
    public function __construct(public string $quote, public string $reason, public string $suggestion)
    {
        foreach ([$quote, $reason, $suggestion] as $text) {
            if ('' === trim($text) || mb_strlen($text) > 600 || preg_match('/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/u', $text)) {
                throw new \UnexpectedValueException('Invalid editorial finding.');
            }
        }
    }
}
