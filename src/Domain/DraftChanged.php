<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Domain;

final class DraftChanged extends \DomainException
{
    public function __construct()
    {
        parent::__construct('The saved draft changed. Reload it before requesting another review.');
    }
}
