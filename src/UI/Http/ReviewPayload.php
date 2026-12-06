<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\UI\Http;

use Symfony\Component\Validator\Constraints as Assert;

final readonly class ReviewPayload
{
    public function __construct(#[Assert\Positive] public int $version)
    {
    }
}
