<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250903101728 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE classe (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, cycle VARCHAR(255) NOT NULL, category VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE classe_subject (id INT AUTO_INCREMENT NOT NULL, classe_id INT NOT NULL, subject_id INT NOT NULL, staff_id INT DEFAULT NULL, coeff INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_80575E1B8F5EA509 (classe_id), INDEX IDX_80575E1B23EDC87 (subject_id), INDEX IDX_80575E1BD4D57CD (staff_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE location (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, address VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE parent_student (id INT AUTO_INCREMENT NOT NULL, lastname VARCHAR(255) NOT NULL, firstname VARCHAR(255) NOT NULL, address VARCHAR(255) NOT NULL, phone_number VARCHAR(255) NOT NULL, email VARCHAR(255) DEFAULT NULL, profession VARCHAR(255) DEFAULT NULL, emergency_contact VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE school_year (id INT AUTO_INCREMENT NOT NULL, label VARCHAR(12) NOT NULL, ongoing INT NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_FAAAACDAEA750E8 (label), UNIQUE INDEX UNIQ_FAAAACDAF595832D (ongoing), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE sections (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, type VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE staff (id INT AUTO_INCREMENT NOT NULL, lastname VARCHAR(255) NOT NULL, firstname VARCHAR(255) NOT NULL, photo VARCHAR(255) DEFAULT NULL, birthday DATE DEFAULT NULL, birthplace VARCHAR(255) DEFAULT NULL, gender VARCHAR(255) NOT NULL, nationality VARCHAR(255) DEFAULT NULL, address VARCHAR(255) NOT NULL, phone_number_1 VARCHAR(255) NOT NULL, phone_number_2 VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, marital_status VARCHAR(255) NOT NULL, emc_name VARCHAR(255) DEFAULT NULL, emc_phone VARCHAR(255) DEFAULT NULL, bank_name VARCHAR(255) DEFAULT NULL, bank_account VARCHAR(255) DEFAULT NULL, bank_rib VARCHAR(255) DEFAULT NULL, hiring_date DATE DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE staff_and_roles (id INT AUTO_INCREMENT NOT NULL, staff_id INT NOT NULL, roles_id INT NOT NULL, salary NUMERIC(10, 2) NOT NULL, periodicity VARCHAR(255) DEFAULT NULL, INDEX IDX_AB01E881D4D57CD (staff_id), INDEX IDX_AB01E88138C751C4 (roles_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE staff_roles (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE staff_sections (id INT AUTO_INCREMENT NOT NULL, staff_id INT NOT NULL, section_id INT NOT NULL, amount NUMERIC(10, 2) DEFAULT NULL, INDEX IDX_9C8E336D4D57CD (staff_id), INDEX IDX_9C8E336D823E37A (section_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE student (id INT AUTO_INCREMENT NOT NULL, his_parent_id INT DEFAULT NULL, classe_id INT NOT NULL, matricule VARCHAR(25) DEFAULT NULL, lastname VARCHAR(255) NOT NULL, firstname VARCHAR(255) NOT NULL, birthday DATE DEFAULT NULL, birthplace VARCHAR(255) DEFAULT NULL, gender VARCHAR(255) NOT NULL, nationality VARCHAR(255) DEFAULT NULL, address VARCHAR(255) NOT NULL, phone_number VARCHAR(255) DEFAULT NULL, home_institution VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, is_orphan TINYINT(1) NOT NULL, sector VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_B723AF3355D32EC1 (his_parent_id), INDEX IDX_B723AF338F5EA509 (classe_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE subjects (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE classe_subject ADD CONSTRAINT FK_80575E1B8F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)');
        $this->addSql('ALTER TABLE classe_subject ADD CONSTRAINT FK_80575E1B23EDC87 FOREIGN KEY (subject_id) REFERENCES subjects (id)');
        $this->addSql('ALTER TABLE classe_subject ADD CONSTRAINT FK_80575E1BD4D57CD FOREIGN KEY (staff_id) REFERENCES staff (id)');
        $this->addSql('ALTER TABLE staff_and_roles ADD CONSTRAINT FK_AB01E881D4D57CD FOREIGN KEY (staff_id) REFERENCES staff (id)');
        $this->addSql('ALTER TABLE staff_and_roles ADD CONSTRAINT FK_AB01E88138C751C4 FOREIGN KEY (roles_id) REFERENCES staff_roles (id)');
        $this->addSql('ALTER TABLE staff_sections ADD CONSTRAINT FK_9C8E336D4D57CD FOREIGN KEY (staff_id) REFERENCES staff (id)');
        $this->addSql('ALTER TABLE staff_sections ADD CONSTRAINT FK_9C8E336D823E37A FOREIGN KEY (section_id) REFERENCES sections (id)');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF3355D32EC1 FOREIGN KEY (his_parent_id) REFERENCES parent_student (id)');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF338F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE classe_subject DROP FOREIGN KEY FK_80575E1B8F5EA509');
        $this->addSql('ALTER TABLE classe_subject DROP FOREIGN KEY FK_80575E1B23EDC87');
        $this->addSql('ALTER TABLE classe_subject DROP FOREIGN KEY FK_80575E1BD4D57CD');
        $this->addSql('ALTER TABLE staff_and_roles DROP FOREIGN KEY FK_AB01E881D4D57CD');
        $this->addSql('ALTER TABLE staff_and_roles DROP FOREIGN KEY FK_AB01E88138C751C4');
        $this->addSql('ALTER TABLE staff_sections DROP FOREIGN KEY FK_9C8E336D4D57CD');
        $this->addSql('ALTER TABLE staff_sections DROP FOREIGN KEY FK_9C8E336D823E37A');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF3355D32EC1');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF338F5EA509');
        $this->addSql('DROP TABLE classe');
        $this->addSql('DROP TABLE classe_subject');
        $this->addSql('DROP TABLE location');
        $this->addSql('DROP TABLE parent_student');
        $this->addSql('DROP TABLE school_year');
        $this->addSql('DROP TABLE sections');
        $this->addSql('DROP TABLE staff');
        $this->addSql('DROP TABLE staff_and_roles');
        $this->addSql('DROP TABLE staff_roles');
        $this->addSql('DROP TABLE staff_sections');
        $this->addSql('DROP TABLE student');
        $this->addSql('DROP TABLE subjects');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
