<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261218153659 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, owner_id INTEGER NOT NULL, CONSTRAINT FK_64C19C17E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_64C19C17E3C61F9 ON category (owner_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__price_entry AS SELECT id, date, price, vehicle_id FROM price_entry');
        $this->addSql('DROP TABLE price_entry');
        $this->addSql('CREATE TABLE price_entry (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date DATE NOT NULL, price NUMERIC(12, 2) NOT NULL, vehicle_id INTEGER NOT NULL, CONSTRAINT FK_E89510545317D1 FOREIGN KEY (vehicle_id) REFERENCES vehicle (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO price_entry (id, date, price, vehicle_id) SELECT id, date, price, vehicle_id FROM __temp__price_entry');
        $this->addSql('DROP TABLE __temp__price_entry');
        $this->addSql('CREATE INDEX IDX_E89510545317D1 ON price_entry (vehicle_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__vehicle AS SELECT id, name, is_favorite, owner_id FROM vehicle');
        $this->addSql('DROP TABLE vehicle');
        $this->addSql('CREATE TABLE vehicle (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, is_favorite BOOLEAN NOT NULL, owner_id INTEGER NOT NULL, category_id INTEGER NOT NULL, CONSTRAINT FK_1B80E4867E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_1B80E48612469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO vehicle (id, name, is_favorite, owner_id) SELECT id, name, is_favorite, owner_id FROM __temp__vehicle');
        $this->addSql('DROP TABLE __temp__vehicle');
        $this->addSql('CREATE INDEX IDX_1B80E4867E3C61F9 ON vehicle (owner_id)');
        $this->addSql('CREATE INDEX IDX_1B80E48612469DE2 ON vehicle (category_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE category');
        $this->addSql('CREATE TEMPORARY TABLE __temp__price_entry AS SELECT id, date, price, vehicle_id FROM price_entry');
        $this->addSql('DROP TABLE price_entry');
        $this->addSql('CREATE TABLE price_entry (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date DATE NOT NULL, price NUMERIC(12, 2) NOT NULL, vehicle_id INTEGER NOT NULL, CONSTRAINT FK_E89510545317D1 FOREIGN KEY (vehicle_id) REFERENCES vehicle (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO price_entry (id, date, price, vehicle_id) SELECT id, date, price, vehicle_id FROM __temp__price_entry');
        $this->addSql('DROP TABLE __temp__price_entry');
        $this->addSql('CREATE INDEX IDX_E89510545317D1 ON price_entry (vehicle_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__vehicle AS SELECT id, name, is_favorite, owner_id FROM vehicle');
        $this->addSql('DROP TABLE vehicle');
        $this->addSql('CREATE TABLE vehicle (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(255) NOT NULL, is_favorite BOOLEAN NOT NULL, owner_id INTEGER NOT NULL, category VARCHAR(255) NOT NULL, CONSTRAINT FK_1B80E4867E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO vehicle (id, name, is_favorite, owner_id) SELECT id, name, is_favorite, owner_id FROM __temp__vehicle');
        $this->addSql('DROP TABLE __temp__vehicle');
        $this->addSql('CREATE INDEX IDX_1B80E4867E3C61F9 ON vehicle (owner_id)');
    }
}
