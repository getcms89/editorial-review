<?php

declare(strict_types=1);

namespace Cms89\EditorialReview\Migrations;

use Doctrine\DBAL\Platforms\AbstractMySQLPlatform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Platforms\SQLitePlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Creates the editorial review schema in one step on PostgreSQL and MySQL.
 *
 * SQLite installs reach the same schema through the earlier migrations, which only run
 * on SQLite. Later migrations of this plugin must run on every supported database.
 */
final class Version20261206120000 extends AbstractMigration
{
    private const POSTGRESQL = [
        'CREATE TABLE plugin_editorial_reviews (content_type VARCHAR(4) NOT NULL, content_id VARCHAR(32) NOT NULL, version INT NOT NULL, settings_version INT NOT NULL, content_hash VARCHAR(64) NOT NULL, findings JSON NOT NULL, PRIMARY KEY (content_type, content_id))',
    ];

    private const MYSQL = [
        'CREATE TABLE plugin_editorial_reviews (content_type VARCHAR(4) NOT NULL, content_id VARCHAR(32) NOT NULL, version INT NOT NULL, settings_version INT NOT NULL, content_hash VARCHAR(64) NOT NULL, findings JSON NOT NULL, PRIMARY KEY (content_type, content_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`',
    ];

    /** Dropped in this order, so no table goes before one that references it. */
    private const TABLES = [
        'plugin_editorial_reviews',
    ];

    public function getDescription(): string
    {
        return 'Create the editorial review schema on PostgreSQL and MySQL';
    }

    public function up(Schema $schema): void
    {
        if ($this->platform instanceof SQLitePlatform) {
            return; // SQLite builds this schema through the earlier migrations.
        }
        $this->abortIf(!$this->platform instanceof PostgreSQLPlatform && !$this->platform instanceof AbstractMySQLPlatform, 'CMS89 supports SQLite, PostgreSQL and MySQL.');

        foreach ($this->platform instanceof PostgreSQLPlatform ? self::POSTGRESQL : self::MYSQL as $sql) {
            $this->addSql($sql);
        }
    }

    public function down(Schema $schema): void
    {
        if ($this->platform instanceof SQLitePlatform) {
            return; // SQLite removes this schema through the earlier migrations.
        }

        foreach (self::TABLES as $table) {
            $this->addSql('DROP TABLE '.$table);
        }
    }

    public function isTransactional(): bool
    {
        // MySQL commits after every DDL statement, so a surrounding transaction cannot roll it back.
        return !$this->platform instanceof AbstractMySQLPlatform;
    }
}
