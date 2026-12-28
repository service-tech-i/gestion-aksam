<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261228104341 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the hosting plan column.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE hosting_expiration ADD plan VARCHAR(150) DEFAULT '' NOT NULL");
        $this->addSql('ALTER TABLE hosting_expiration ALTER COLUMN plan DROP DEFAULT');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hosting_expiration DROP plan');
    }
}
