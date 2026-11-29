<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261129070837 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE order_items CHANGE quantity quantity INT DEFAULT 0 NOT NULL, CHANGE price price INT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE orders CHANGE total total INT DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE products CHANGE stock stock INT NOT NULL COMMENT \'Количество на складе\', CHANGE unit unit VARCHAR(20) NOT NULL COMMENT \'Единица измерения\'');
        $this->addSql('CREATE INDEX idx_product_status ON products (status)');
        $this->addSql('CREATE INDEX idx_product_price ON products (price)');
        $this->addSql('ALTER TABLE products RENAME INDEX idx_b3ba5a5a12469de2 TO idx_product_category');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE orders CHANGE total total INT NOT NULL');
        $this->addSql('ALTER TABLE order_items CHANGE quantity quantity INT NOT NULL, CHANGE price price INT NOT NULL');
        $this->addSql('DROP INDEX idx_product_status ON products');
        $this->addSql('DROP INDEX idx_product_price ON products');
        $this->addSql('ALTER TABLE products CHANGE stock stock INT NOT NULL, CHANGE unit unit VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE products RENAME INDEX idx_product_category TO IDX_B3BA5A5A12469DE2');
    }
}
