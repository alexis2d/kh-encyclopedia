<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261213163139 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE chronicle (id VARCHAR(64) NOT NULL, position INT NOT NULL, name VARCHAR(255) NOT NULL, title VARCHAR(255) NOT NULL, period VARCHAR(255) NOT NULL, summary TEXT NOT NULL, published BOOLEAN NOT NULL, PRIMARY KEY (id))');

        // Les époques existantes appartiennent toutes à l'ère χ : on la crée et on les y rattache
        // avant de rendre la colonne obligatoire.
        $this->addSql('ALTER TABLE era ADD chronicle_id VARCHAR(64) DEFAULT NULL');
        $this->addSql(<<<'SQL'
            INSERT INTO chronicle (id, position, name, title, period, summary, published)
            SELECT 'ere-x', 0, 'L''ère χ', 'Chronique de l''ère χ', 'Des siècles avant la saga principale',
                   'Les événements de Kingdom Hearts χ, Unchained χ, Union χ et Dark Road, dans l''ordre de l''histoire, avec le jeu où chacun se produit.',
                   true
            WHERE EXISTS (SELECT 1 FROM era)
            SQL);
        $this->addSql("UPDATE era SET chronicle_id = 'ere-x'");
        $this->addSql('ALTER TABLE era ALTER chronicle_id SET NOT NULL');
        $this->addSql('ALTER TABLE era ADD CONSTRAINT FK_96E19A63237D532E FOREIGN KEY (chronicle_id) REFERENCES chronicle (id) NOT DEFERRABLE');
        $this->addSql('CREATE INDEX IDX_96E19A63237D532E ON era (chronicle_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE chronicle');
        $this->addSql('ALTER TABLE era DROP CONSTRAINT FK_96E19A63237D532E');
        $this->addSql('DROP INDEX IDX_96E19A63237D532E');
        $this->addSql('ALTER TABLE era DROP chronicle_id');
    }
}
