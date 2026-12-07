<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Domain;

use Cms89\Cms\Shared\Error\UserFacingError;

final class DraftChanged extends UserFacingError
{
    public function __construct()
    {
        parent::__construct('The saved draft changed. Reload it before requesting another review.');
    }
}
