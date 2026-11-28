<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261128211125 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE apiculteur ADD COLUMN prenom VARCHAR(50) DEFAULT \'\' NOT NULL');
        $this->addSql('ALTER TABLE apiculteur ADD COLUMN nom VARCHAR(50) DEFAULT \'\' NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__apiculteur AS SELECT id, email, roles, password FROM apiculteur');
        $this->addSql('DROP TABLE apiculteur');
        $this->addSql('CREATE TABLE apiculteur (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL)');
        $this->addSql('INSERT INTO apiculteur (id, email, roles, password) SELECT id, email, roles, password FROM __temp__apiculteur');
        $this->addSql('DROP TABLE __temp__apiculteur');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON apiculteur (email)');
    }
}
