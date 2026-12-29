<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261229120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove the accidental self-referencing relation from website schedules.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE website_schedule DROP CONSTRAINT IF EXISTS FK_8B2F5876A40BC2D5');
        $this->addSql('DROP INDEX IF EXISTS IDX_8B2F5876A40BC2D5');
        $this->addSql('ALTER TABLE website_schedule DROP COLUMN IF EXISTS schedule_id');
    }

    public function down(Schema $schema): void
    {
        $this->throwIrreversibleMigrationException('Removed schedule_id values cannot be restored.');
    }
}
