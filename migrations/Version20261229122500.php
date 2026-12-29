<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261229122500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Associate website checks with their monitoring schedule.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE website_check ADD schedule_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_6BE41CDFA40BC2D5 ON website_check (schedule_id)');
        $this->addSql('ALTER TABLE website_check ADD CONSTRAINT FK_6BE41CDFA40BC2D5 FOREIGN KEY (schedule_id) REFERENCES website_schedule (id) ON DELETE SET NULL NOT DEFERRABLE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE website_check DROP CONSTRAINT FK_6BE41CDFA40BC2D5');
        $this->addSql('DROP INDEX IDX_6BE41CDFA40BC2D5');
        $this->addSql('ALTER TABLE website_check DROP schedule_id');
    }
}
