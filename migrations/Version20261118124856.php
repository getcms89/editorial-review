<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261118124856 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Store versioned editorial feedback for pages and blog posts.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE plugin_editorial_reviews (content_type VARCHAR(4) NOT NULL, content_id VARCHAR(32) NOT NULL, version INTEGER NOT NULL, settings_version INTEGER NOT NULL, content_hash VARCHAR(64) NOT NULL, findings CLOB NOT NULL, PRIMARY KEY (content_type, content_id))');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE plugin_editorial_reviews');
    }
}
