<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251007083946 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE player ADD level_id INT DEFAULT NULL, ADD category_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE player ADD CONSTRAINT FK_98197A655FB14BA7 FOREIGN KEY (level_id) REFERENCES level (id)');
        $this->addSql('ALTER TABLE player ADD CONSTRAINT FK_98197A6512469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('CREATE INDEX IDX_98197A655FB14BA7 ON player (level_id)');
        $this->addSql('CREATE INDEX IDX_98197A6512469DE2 ON player (category_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE player DROP FOREIGN KEY FK_98197A655FB14BA7');
        $this->addSql('ALTER TABLE player DROP FOREIGN KEY FK_98197A6512469DE2');
        $this->addSql('DROP INDEX IDX_98197A655FB14BA7 ON player');
        $this->addSql('DROP INDEX IDX_98197A6512469DE2 ON player');
        $this->addSql('ALTER TABLE player DROP level_id, DROP category_id');
    }
}
