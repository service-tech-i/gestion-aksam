<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261229134437 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE device DROP CONSTRAINT fk_92fb68e12469de2');
        $this->addSql('ALTER TABLE device ADD CONSTRAINT FK_92FB68E12469DE2 FOREIGN KEY (category_id) REFERENCES device_category (id) ON DELETE RESTRICT NOT DEFERRABLE');
        $this->addSql('ALTER TABLE employee DROP "position"');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE device DROP CONSTRAINT FK_92FB68E12469DE2');
        $this->addSql('ALTER TABLE device ADD CONSTRAINT fk_92fb68e12469de2 FOREIGN KEY (category_id) REFERENCES device_category (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE employee ADD "position" VARCHAR(100) NOT NULL');
    }
}
