<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261229110134 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE website_schedule DROP CONSTRAINT fk_8b2f5876a40bc2d5');
        $this->addSql('DROP INDEX idx_8b2f5876a40bc2d5');
        $this->addSql('ALTER TABLE website_schedule DROP schedule_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE website_schedule ADD schedule_id INT NOT NULL');
        $this->addSql('ALTER TABLE website_schedule ADD CONSTRAINT fk_8b2f5876a40bc2d5 FOREIGN KEY (schedule_id) REFERENCES website_schedule (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_8b2f5876a40bc2d5 ON website_schedule (schedule_id)');
    }
}
