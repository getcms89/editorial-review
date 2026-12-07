<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Infrastructure;

use Cms89\Cms\Editor\Contracts\DraftReviewProvider;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\EditorialReview\EditorialReviewPlugin;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[AsAlias(DraftReviewProvider::class)]
final readonly class EditorDraftReview implements DraftReviewProvider
{
    public function __construct(private PluginManager $plugins, private UrlGeneratorInterface $urls)
    {
    }

    public function reviewUrl(string $type, string $id): ?string
    {
        if (!$this->plugins->isEnabled(EditorialReviewPlugin::ID)) {
            return null;
        }

        return $this->urls->generate('admin_editorial_review', ['type' => $type, 'id' => $id]);
    }
}
