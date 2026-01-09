<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260109091326 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__ticket AS SELECT id, flight_number, departure, arrival, departure_date, price FROM ticket');
        $this->addSql('DROP TABLE ticket');
        $this->addSql('CREATE TABLE ticket (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, flight_number VARCHAR(10) NOT NULL, departure VARCHAR(100) NOT NULL, arrival VARCHAR(100) NOT NULL, departure_date DATETIME NOT NULL, price DOUBLE PRECISION NOT NULL, reserved_by_id INTEGER DEFAULT NULL, CONSTRAINT FK_97A0ADA3BCDB4AF4 FOREIGN KEY (reserved_by_id) REFERENCES user (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO ticket (id, flight_number, departure, arrival, departure_date, price) SELECT id, flight_number, departure, arrival, departure_date, price FROM __temp__ticket');
        $this->addSql('DROP TABLE __temp__ticket');
        $this->addSql('CREATE INDEX IDX_97A0ADA3BCDB4AF4 ON ticket (reserved_by_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__ticket AS SELECT id, flight_number, departure, arrival, departure_date, price FROM ticket');
        $this->addSql('DROP TABLE ticket');
        $this->addSql('CREATE TABLE ticket (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, flight_number VARCHAR(10) NOT NULL, departure VARCHAR(100) NOT NULL, arrival VARCHAR(100) NOT NULL, departure_date DATETIME NOT NULL, price DOUBLE PRECISION NOT NULL)');
        $this->addSql('INSERT INTO ticket (id, flight_number, departure, arrival, departure_date, price) SELECT id, flight_number, departure, arrival, departure_date, price FROM __temp__ticket');
        $this->addSql('DROP TABLE __temp__ticket');
    }
}
