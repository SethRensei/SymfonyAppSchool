<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250910142428 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE note (id INT AUTO_INCREMENT NOT NULL, student_id INT NOT NULL, classe_subjects_id INT NOT NULL, report_card_id INT NOT NULL, homework DOUBLE PRECISION NOT NULL, departmental_duty DOUBLE PRECISION NOT NULL, composition DOUBLE PRECISION NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_CFBDFA14CB944F1A (student_id), INDEX IDX_CFBDFA1438B657DB (classe_subjects_id), INDEX IDX_CFBDFA142A55E720 (report_card_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE report_card (id INT AUTO_INCREMENT NOT NULL, student_id INT NOT NULL, school_year_id INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_65387528CB944F1A (student_id), INDEX IDX_65387528D2EECC3F (school_year_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE note ADD CONSTRAINT FK_CFBDFA14CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE note ADD CONSTRAINT FK_CFBDFA1438B657DB FOREIGN KEY (classe_subjects_id) REFERENCES classe_subject (id)');
        $this->addSql('ALTER TABLE note ADD CONSTRAINT FK_CFBDFA142A55E720 FOREIGN KEY (report_card_id) REFERENCES report_card (id)');
        $this->addSql('ALTER TABLE report_card ADD CONSTRAINT FK_65387528CB944F1A FOREIGN KEY (student_id) REFERENCES student (id)');
        $this->addSql('ALTER TABLE report_card ADD CONSTRAINT FK_65387528D2EECC3F FOREIGN KEY (school_year_id) REFERENCES school_year (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE note DROP FOREIGN KEY FK_CFBDFA14CB944F1A');
        $this->addSql('ALTER TABLE note DROP FOREIGN KEY FK_CFBDFA1438B657DB');
        $this->addSql('ALTER TABLE note DROP FOREIGN KEY FK_CFBDFA142A55E720');
        $this->addSql('ALTER TABLE report_card DROP FOREIGN KEY FK_65387528CB944F1A');
        $this->addSql('ALTER TABLE report_card DROP FOREIGN KEY FK_65387528D2EECC3F');
        $this->addSql('DROP TABLE note');
        $this->addSql('DROP TABLE report_card');
    }
}
