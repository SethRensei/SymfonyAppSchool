<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250901111536 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE classe_subject (id INT AUTO_INCREMENT NOT NULL, classe_id INT NOT NULL, subject_id INT NOT NULL, staff_id INT DEFAULT NULL, coeff INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_80575E1B8F5EA509 (classe_id), INDEX IDX_80575E1B23EDC87 (subject_id), INDEX IDX_80575E1BD4D57CD (staff_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE classe_subject ADD CONSTRAINT FK_80575E1B8F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)');
        $this->addSql('ALTER TABLE classe_subject ADD CONSTRAINT FK_80575E1B23EDC87 FOREIGN KEY (subject_id) REFERENCES subjects (id)');
        $this->addSql('ALTER TABLE classe_subject ADD CONSTRAINT FK_80575E1BD4D57CD FOREIGN KEY (staff_id) REFERENCES staff (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE classe_subject DROP FOREIGN KEY FK_80575E1B8F5EA509');
        $this->addSql('ALTER TABLE classe_subject DROP FOREIGN KEY FK_80575E1B23EDC87');
        $this->addSql('ALTER TABLE classe_subject DROP FOREIGN KEY FK_80575E1BD4D57CD');
        $this->addSql('DROP TABLE classe_subject');
    }
}
