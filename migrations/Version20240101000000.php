<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240101000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create Employee and Superior tables';
    }

    public function up(Schema $schema): void
    {
        // Créer la table superior
        $this->addSql('CREATE TABLE superior (
            id INT AUTO_INCREMENT NOT NULL,
            nom VARCHAR(255) NOT NULL,
            annee_naissance DATE NOT NULL,
            email VARCHAR(255) NOT NULL,
            profession VARCHAR(255) NOT NULL,
            password VARCHAR(255) NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        // Créer la table employee
        $this->addSql('CREATE TABLE employee (
            id INT AUTO_INCREMENT NOT NULL,
            nom VARCHAR(255) NOT NULL,
            annee_naissance DATE NOT NULL,
            email VARCHAR(255) NOT NULL,
            profession VARCHAR(255) NOT NULL,
            password VARCHAR(255) NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        // Créer la table de jointure employee_superior
        $this->addSql('CREATE TABLE employee_superior (
            employee_id INT NOT NULL,
            superior_id INT NOT NULL,
            PRIMARY KEY(employee_id, superior_id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE = InnoDB');

        // Ajouter les index uniques
        $this->addSql('CREATE UNIQUE INDEX UNIQ_5D8B7C7AE7927C74 ON superior (email)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_8D93D649E7927C74 ON employee (email)');

        // Ajouter les contraintes de clé étrangère
        $this->addSql('ALTER TABLE employee_superior ADD CONSTRAINT FK_EMPLOYEE_SUPERIOR_EMPLOYEE 
            FOREIGN KEY (employee_id) REFERENCES employee (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE employee_superior ADD CONSTRAINT FK_EMPLOYEE_SUPERIOR_SUPERIOR 
            FOREIGN KEY (superior_id) REFERENCES superior (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE employee_superior');
        $this->addSql('DROP TABLE employee');
        $this->addSql('DROP TABLE superior');
    }
}
