<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250824014531 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE staff (id INT AUTO_INCREMENT NOT NULL, lastname VARCHAR(255) NOT NULL, firstname VARCHAR(255) NOT NULL, photo VARCHAR(255) DEFAULT NULL, birthday DATE DEFAULT NULL, birthplace VARCHAR(255) DEFAULT NULL, gender VARCHAR(255) NOT NULL, nationality VARCHAR(255) DEFAULT NULL, address VARCHAR(255) NOT NULL, phone_number_1 VARCHAR(255) NOT NULL, phone_number_2 VARCHAR(255) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, marital_status VARCHAR(255) DEFAULT NULL, emc_name VARCHAR(255) DEFAULT NULL, emc_phone VARCHAR(255) DEFAULT NULL, bank_name VARCHAR(255) DEFAULT NULL, bank_account VARCHAR(255) DEFAULT NULL, bank_rib VARCHAR(255) DEFAULT NULL, hiring_date DATE DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE staff_and_roles (id INT AUTO_INCREMENT NOT NULL, staff_id INT NOT NULL, roles_id INT NOT NULL, salary NUMERIC(10, 2) NOT NULL, periodicity VARCHAR(255) DEFAULT NULL, INDEX IDX_AB01E881D4D57CD (staff_id), INDEX IDX_AB01E88138C751C4 (roles_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE staff_sections (id INT AUTO_INCREMENT NOT NULL, staff_id INT NOT NULL, section_id INT NOT NULL, amount NUMERIC(10, 2) DEFAULT NULL, INDEX IDX_9C8E336D4D57CD (staff_id), INDEX IDX_9C8E336D823E37A (section_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE staff_and_roles ADD CONSTRAINT FK_AB01E881D4D57CD FOREIGN KEY (staff_id) REFERENCES staff (id)');
        $this->addSql('ALTER TABLE staff_and_roles ADD CONSTRAINT FK_AB01E88138C751C4 FOREIGN KEY (roles_id) REFERENCES staff_roles (id)');
        $this->addSql('ALTER TABLE staff_sections ADD CONSTRAINT FK_9C8E336D4D57CD FOREIGN KEY (staff_id) REFERENCES staff (id)');
        $this->addSql('ALTER TABLE staff_sections ADD CONSTRAINT FK_9C8E336D823E37A FOREIGN KEY (section_id) REFERENCES sections (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE staff_and_roles DROP FOREIGN KEY FK_AB01E881D4D57CD');
        $this->addSql('ALTER TABLE staff_and_roles DROP FOREIGN KEY FK_AB01E88138C751C4');
        $this->addSql('ALTER TABLE staff_sections DROP FOREIGN KEY FK_9C8E336D4D57CD');
        $this->addSql('ALTER TABLE staff_sections DROP FOREIGN KEY FK_9C8E336D823E37A');
        $this->addSql('DROP TABLE staff');
        $this->addSql('DROP TABLE staff_and_roles');
        $this->addSql('DROP TABLE staff_sections');
    }
}
