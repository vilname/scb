<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261203115613 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE order_items CHANGE quantity quantity NUMERIC(12, 1) DEFAULT \'0\' NOT NULL');
        $this->addSql('ALTER TABLE orders CHANGE total total NUMERIC(12, 1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE products CHANGE stock stock NUMERIC(12, 1) NOT NULL COMMENT \'Количество на складе\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE orders CHANGE total total INT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE order_items CHANGE quantity quantity INT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE products CHANGE stock stock INT NOT NULL COMMENT \'Количество на складе\'');
    }
}
