<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Domain;

class DraftReview
{
    public function __construct(
        private readonly string $contentType,
        private readonly string $contentId,
        public private(set) int $version,
        public private(set) int $settingsVersion,
        public private(set) string $contentHash,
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
