<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Application;

/** Asks an AI provider for editorial findings about a draft. */
interface AiReviewer
{
    /** @return list<array{quote: string, reason: string, suggestion: string}> */
    public function review(string $provider, string $model, #[\SensitiveParameter] string $key, #[\SensitiveParameter] string $text): array;
}
