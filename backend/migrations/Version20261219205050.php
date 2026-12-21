<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261219205050 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Judging: rounds, panels, criteria, assignments and scores, plus a location and table number for each team.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE criterion (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(64) NOT NULL, description VARCHAR(255) DEFAULT NULL, max_score INT NOT NULL, sort_order INT NOT NULL, hackathon_id INT NOT NULL, track_id INT DEFAULT NULL, INDEX IDX_7C822271996D90CF (hackathon_id), INDEX IDX_7C8222715ED23C43 (track_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE judging_round (id INT AUTO_INCREMENT NOT NULL, number INT NOT NULL, name VARCHAR(64) NOT NULL, team_group VARCHAR(1) NOT NULL, hackathon_id INT NOT NULL, INDEX IDX_D1A3A6BB996D90CF (hackathon_id), UNIQUE INDEX uniq_judging_round_hackathon_number (hackathon_id, number), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE panel (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(64) NOT NULL, round_id INT NOT NULL, INDEX IDX_A2ADD30FA6005CA0 (round_id), UNIQUE INDEX uniq_panel_round_name (round_id, name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE panel_assignment (id INT AUTO_INCREMENT NOT NULL, position INT NOT NULL, panel_id INT NOT NULL, team_id INT NOT NULL, INDEX IDX_89D3F1046F6FCB26 (panel_id), INDEX IDX_89D3F104296CD8AE (team_id), UNIQUE INDEX uniq_panel_assignment_panel_team (panel_id, team_id), UNIQUE INDEX uniq_panel_assignment_panel_position (panel_id, position), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE panel_judge (id INT AUTO_INCREMENT NOT NULL, panel_id INT NOT NULL, judge_id INT NOT NULL, INDEX IDX_C13DD0026F6FCB26 (panel_id), INDEX IDX_C13DD002B7D66194 (judge_id), UNIQUE INDEX uniq_panel_judge_panel_judge (panel_id, judge_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('CREATE TABLE score (id INT AUTO_INCREMENT NOT NULL, value INT NOT NULL, updated_at DATETIME NOT NULL, assignment_id INT NOT NULL, judge_id INT NOT NULL, criterion_id INT NOT NULL, INDEX IDX_32993751D19302F8 (assignment_id), INDEX IDX_32993751B7D66194 (judge_id), INDEX IDX_3299375197766307 (criterion_id), UNIQUE INDEX uniq_score_assignment_judge_criterion (assignment_id, judge_id, criterion_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE criterion ADD CONSTRAINT FK_7C822271996D90CF FOREIGN KEY (hackathon_id) REFERENCES hackathon (id)');
        $this->addSql('ALTER TABLE criterion ADD CONSTRAINT FK_7C8222715ED23C43 FOREIGN KEY (track_id) REFERENCES track (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE judging_round ADD CONSTRAINT FK_D1A3A6BB996D90CF FOREIGN KEY (hackathon_id) REFERENCES hackathon (id)');
        $this->addSql('ALTER TABLE panel ADD CONSTRAINT FK_A2ADD30FA6005CA0 FOREIGN KEY (round_id) REFERENCES judging_round (id)');
        $this->addSql('ALTER TABLE panel_assignment ADD CONSTRAINT FK_89D3F1046F6FCB26 FOREIGN KEY (panel_id) REFERENCES panel (id)');
        $this->addSql('ALTER TABLE panel_assignment ADD CONSTRAINT FK_89D3F104296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE panel_judge ADD CONSTRAINT FK_C13DD0026F6FCB26 FOREIGN KEY (panel_id) REFERENCES panel (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE panel_judge ADD CONSTRAINT FK_C13DD002B7D66194 FOREIGN KEY (judge_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_32993751D19302F8 FOREIGN KEY (assignment_id) REFERENCES panel_assignment (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_32993751B7D66194 FOREIGN KEY (judge_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE score ADD CONSTRAINT FK_3299375197766307 FOREIGN KEY (criterion_id) REFERENCES criterion (id)');
        $this->addSql('ALTER TABLE team ADD location VARCHAR(64) DEFAULT NULL, ADD table_number VARCHAR(16) DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX uniq_team_hackathon_table_number ON team (hackathon_id, table_number)');
    }

    public function down(Schema $schema): void
    {
        // each table before the ones it points at
        $this->addSql('DROP TABLE score');
        $this->addSql('DROP TABLE panel_assignment');
        $this->addSql('DROP TABLE panel_judge');
        $this->addSql('DROP TABLE panel');
        $this->addSql('DROP TABLE judging_round');
        $this->addSql('DROP TABLE criterion');
        $this->addSql('DROP INDEX uniq_team_hackathon_table_number ON team');
        $this->addSql('ALTER TABLE team DROP COLUMN IF EXISTS location, DROP table_number');
    }
}
