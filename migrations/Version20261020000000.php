<?php

/*
 * This file is part of the atriadev/sylius-cookie-consent-plugin package.
 *
 * (c) Atriadev <contact@kemp.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Atriadev\SyliusCookieConsentPlugin\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

/**
 * Built with the schema API, so that it runs on every database supported by Sylius.
 */
final class Version20261020000000 extends AbstractMigration
{
    private const TABLE = 'atriadev_cookie_consent_record';

    public function getDescription(): string
    {
        return 'Creates the table of the cookie consent records';
    }

    public function up(Schema $schema): void
    {
        // Installed before 0.2.0, the table exists under its former name: Version20261203000000 renames it
        $this->skipIf(
            $schema->hasTable(self::TABLE) || $schema->hasTable(Version20261203000000::FORMER_TABLE),
            'The table of the cookie consent records already exists',
        );

        $table = $schema->createTable(self::TABLE);
        $table->addColumn('id', Types::INTEGER, ['autoincrement' => true]);
        $table->addColumn('consent_id', Types::STRING, ['length' => 36]);
        $table->addColumn('policy_version', Types::STRING, ['length' => 64]);
        $table->addColumn('categories', Types::JSON);
        $table->addColumn('created_at', Types::DATETIME_IMMUTABLE);
        $table->addColumn('channel_code', Types::STRING, ['length' => 255, 'notnull' => false]);
        $table->setPrimaryKey(['id']);
        $table->addIndex(['consent_id'], 'atriadev_cookie_consent_record_consent_id_idx');
        $table->addIndex(['created_at'], 'atriadev_cookie_consent_record_created_at_idx');
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable(self::TABLE);
    }
}
