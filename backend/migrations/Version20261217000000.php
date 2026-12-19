<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261217000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Each application keeps the Discord account that claimed its join link.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE application ADD discord_user_id VARCHAR(20) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE application DROP discord_user_id');
    }
}
