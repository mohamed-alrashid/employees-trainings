<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261227160759 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE emp_training (training_code VARCHAR(10) NOT NULL, emp_no INT NOT NULL, INDEX IDX_BBF65891788F77DB (training_code), INDEX IDX_BBF65891A2F57F47 (emp_no), PRIMARY KEY(training_code, emp_no)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE emp_training ADD CONSTRAINT FK_BBF65891788F77DB FOREIGN KEY (training_code) REFERENCES trainings (code) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE emp_training ADD CONSTRAINT FK_BBF65891A2F57F47 FOREIGN KEY (emp_no) REFERENCES members (emp_no) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE emp_training DROP FOREIGN KEY FK_BBF65891788F77DB');
        $this->addSql('ALTER TABLE emp_training DROP FOREIGN KEY FK_BBF65891A2F57F47');
        $this->addSql('DROP TABLE emp_training');
    }
}
