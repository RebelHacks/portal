<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261221000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'The newsletter choice on each account, for databases that never got the column.';
    }

    public function up(Schema $schema): void
    {
        // Some databases were given this column by hand, so only add it where it's missing.
        // Accounts that were never asked count as not subscribed.
        $this->addSql('ALTER TABLE user ADD COLUMN IF NOT EXISTS is_newsletter_subscriber TINYINT NOT NULL DEFAULT 0');
        $this->addSql('ALTER TABLE user ALTER COLUMN is_newsletter_subscriber DROP DEFAULT');
    }

    public function down(Schema $schema): void
    {
        // Nothing: dropping the column would also erase it where it existed before this migration.
    }
}
