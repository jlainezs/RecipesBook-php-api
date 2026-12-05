<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261204063353 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create account_member table and replace api_user.roles (comma separated) with a single api_user.role';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE account_member (role VARCHAR(50) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, id UUID NOT NULL, account_id UUID NOT NULL, user_id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_account_member_account_user ON account_member (account_id, user_id)');
        $this->addSql('CREATE INDEX IDX_57D0340B9B6B5FBA ON account_member (account_id)');
        $this->addSql('CREATE INDEX IDX_57D0340BA76ED395 ON account_member (user_id)');
        $this->addSql('ALTER TABLE account_member ADD CONSTRAINT FK_57D0340B9B6B5FBA FOREIGN KEY (account_id) REFERENCES account (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE account_member ADD CONSTRAINT FK_57D0340BA76ED395 FOREIGN KEY (user_id) REFERENCES api_user (id) ON DELETE CASCADE');

        // Add the column with a default so existing rows don't violate NOT NULL
        $this->addSql("ALTER TABLE api_user ADD role VARCHAR(50) DEFAULT 'ROLE_USER' NOT NULL");
        // Keep the highest role from the old comma separated list (role_hierarchy order)
        $this->addSql("UPDATE api_user SET role = CASE
            WHEN ',' || replace(roles, ' ', '') || ',' LIKE '%,ROLE_SUPER_ADMIN,%' THEN 'ROLE_SUPER_ADMIN'
            WHEN ',' || replace(roles, ' ', '') || ',' LIKE '%,ROLE_OWNER,%' THEN 'ROLE_OWNER'
            WHEN ',' || replace(roles, ' ', '') || ',' LIKE '%,ROLE_MANAGER,%' THEN 'ROLE_MANAGER'
            WHEN ',' || replace(roles, ' ', '') || ',' LIKE '%,ROLE_ADMIN,%' THEN 'ROLE_ADMIN'
            ELSE 'ROLE_USER'
        END");
        $this->addSql('ALTER TABLE api_user ALTER role DROP DEFAULT');
        $this->addSql('ALTER TABLE api_user DROP roles');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE account_member DROP CONSTRAINT FK_57D0340B9B6B5FBA');
        $this->addSql('ALTER TABLE account_member DROP CONSTRAINT FK_57D0340BA76ED395');
        $this->addSql('DROP TABLE account_member');
        $this->addSql("ALTER TABLE api_user ADD roles VARCHAR(1024) DEFAULT '' NOT NULL");
        $this->addSql('UPDATE api_user SET roles = role');
        $this->addSql('ALTER TABLE api_user ALTER roles DROP DEFAULT');
        $this->addSql('ALTER TABLE api_user DROP role');
    }
}
