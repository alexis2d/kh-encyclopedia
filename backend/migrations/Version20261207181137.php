<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207181137 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE era (id VARCHAR(64) NOT NULL, position INT NOT NULL, name VARCHAR(255) NOT NULL, summary TEXT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE event (id VARCHAR(128) NOT NULL, sort_order INT NOT NULL, title VARCHAR(255) NOT NULL, summary TEXT NOT NULL, characters JSON NOT NULL, note TEXT DEFAULT NULL, era_id VARCHAR(64) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_3BAE0AA7707300A145AFA4EA ON event (era_id, sort_order)');
        $this->addSql('CREATE INDEX IDX_3BAE0AA7707300A1 ON event (era_id)');
        $this->addSql('CREATE TABLE event_game (position INT NOT NULL, event_id VARCHAR(128) NOT NULL, game_id VARCHAR(32) NOT NULL, PRIMARY KEY (event_id, game_id))');
        $this->addSql('CREATE INDEX IDX_3CE07D2771F7E88B ON event_game (event_id)');
        $this->addSql('CREATE INDEX IDX_3CE07D27E48FD905 ON event_game (game_id)');
        $this->addSql('CREATE TABLE event_source (position INT NOT NULL, event_id VARCHAR(128) NOT NULL, source_id VARCHAR(64) NOT NULL, PRIMARY KEY (event_id, source_id))');
        $this->addSql('CREATE INDEX IDX_6D13082171F7E88B ON event_source (event_id)');
        $this->addSql('CREATE INDEX IDX_6D130821953C1C61 ON event_source (source_id)');
        $this->addSql('CREATE TABLE game (id VARCHAR(32) NOT NULL, position INT NOT NULL, name VARCHAR(255) NOT NULL, short VARCHAR(64) NOT NULL, platform VARCHAR(255) NOT NULL, years VARCHAR(64) NOT NULL, color VARCHAR(7) NOT NULL, summary TEXT NOT NULL, sources JSON NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE source (id VARCHAR(64) NOT NULL, position INT NOT NULL, label VARCHAR(255) NOT NULL, url VARCHAR(2048) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE event ADD CONSTRAINT FK_3BAE0AA7707300A1 FOREIGN KEY (era_id) REFERENCES era (id) NOT DEFERRABLE');
        $this->addSql('ALTER TABLE event_game ADD CONSTRAINT FK_3CE07D2771F7E88B FOREIGN KEY (event_id) REFERENCES event (id) ON DELETE CASCADE NOT DEFERRABLE');
        $this->addSql('ALTER TABLE event_game ADD CONSTRAINT FK_3CE07D27E48FD905 FOREIGN KEY (game_id) REFERENCES game (id) ON DELETE CASCADE NOT DEFERRABLE');
        $this->addSql('ALTER TABLE event_source ADD CONSTRAINT FK_6D13082171F7E88B FOREIGN KEY (event_id) REFERENCES event (id) ON DELETE CASCADE NOT DEFERRABLE');
        $this->addSql('ALTER TABLE event_source ADD CONSTRAINT FK_6D130821953C1C61 FOREIGN KEY (source_id) REFERENCES source (id) ON DELETE CASCADE NOT DEFERRABLE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE event DROP CONSTRAINT FK_3BAE0AA7707300A1');
        $this->addSql('ALTER TABLE event_game DROP CONSTRAINT FK_3CE07D2771F7E88B');
        $this->addSql('ALTER TABLE event_game DROP CONSTRAINT FK_3CE07D27E48FD905');
        $this->addSql('ALTER TABLE event_source DROP CONSTRAINT FK_6D13082171F7E88B');
        $this->addSql('ALTER TABLE event_source DROP CONSTRAINT FK_6D130821953C1C61');
        $this->addSql('DROP TABLE era');
        $this->addSql('DROP TABLE event');
        $this->addSql('DROP TABLE event_game');
        $this->addSql('DROP TABLE event_source');
        $this->addSql('DROP TABLE game');
        $this->addSql('DROP TABLE source');
    }
}
