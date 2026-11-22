<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261122195326 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE intervention (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date DATETIME NOT NULL, texte CLOB NOT NULL, ruche_id INTEGER NOT NULL, CONSTRAINT FK_D11814AB87DDEC63 FOREIGN KEY (ruche_id) REFERENCES ruche (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_D11814AB87DDEC63 ON intervention (ruche_id)');
        $this->addSql('CREATE TABLE recolte (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date DATE NOT NULL, poids INTEGER NOT NULL, ruche_id INTEGER NOT NULL, CONSTRAINT FK_3433713C87DDEC63 FOREIGN KEY (ruche_id) REFERENCES ruche (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_3433713C87DDEC63 ON recolte (ruche_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE intervention');
        $this->addSql('DROP TABLE recolte');
    }
}
