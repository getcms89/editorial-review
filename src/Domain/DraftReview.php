<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Domain;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'plugin_editorial_reviews')]
class DraftReview
{
    public function __construct(
        #[ORM\Id, ORM\Column(length: 4)]
        private readonly string $contentType,
        #[ORM\Id, ORM\Column(length: 32)]
        private readonly string $contentId,
        #[ORM\Column]
        public private(set) int $version,
        #[ORM\Column]
        public private(set) int $settingsVersion,
        #[ORM\Column(length: 64)]
        public private(set) string $contentHash,
        #[ORM\Column(type: 'json')]
        public private(set) array $findings,
    ) {
    }

    public function replace(int $version, int $settingsVersion, string $contentHash, array $findings): void
    {
        $this->version = $version;
        $this->settingsVersion = $settingsVersion;
        $this->contentHash = $contentHash;
        $this->findings = $findings;
    }

    public function reviewConfiguration(): ?string
    {
        return $this->findings['configuration'] ?? null;
    }

    public function report(): array
    {
        // Older reports stored the array of findings directly.
        return ['version' => $this->version, 'findings' => $this->findings['items'] ?? $this->findings];
    }
}
