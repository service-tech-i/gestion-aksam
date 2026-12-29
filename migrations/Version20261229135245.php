<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261229135245 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE device DROP brand');
        $this->addSql('ALTER TABLE device DROP mac_address');
        $this->addSql('ALTER TABLE device DROP ip_address');
        $this->addSql('ALTER TABLE device DROP purchase_date');
        $this->addSql('ALTER TABLE device DROP warranty_expiration');
        $this->addSql('ALTER TABLE device DROP notes');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE device ADD brand VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE device ADD mac_address VARCHAR(17) DEFAULT NULL');
        $this->addSql('ALTER TABLE device ADD ip_address VARCHAR(45) DEFAULT NULL');
        $this->addSql('ALTER TABLE device ADD purchase_date DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE device ADD warranty_expiration DATE DEFAULT NULL');
        $this->addSql('ALTER TABLE device ADD notes TEXT DEFAULT NULL');
    }
}
