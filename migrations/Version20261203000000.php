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

use Doctrine\DBAL\Schema\Index;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Renames the table created before 0.2.0, when the plugin was named atriametal/sylius-cookie-consent-plugin.
 *
 * Written in SQL: the schema API would drop the table and create it again, losing the records.
 */
final class Version20261203000000 extends AbstractMigration
{
    public const FORMER_TABLE = 'atriametal_cookie_consent_record';

    private const TABLE = 'atriadev_cookie_consent_record';

    /** @var array<string, string> the column of each index, by name */
    private const INDEXES = [
        'consent_id_idx' => 'consent_id',
        'created_at_idx' => 'created_at',
    ];

    public function getDescription(): string
    {
        return 'Renames the table of the cookie consent records created before 0.2.0';
    }

    public function up(Schema $schema): void
    {
        $this->skipIf(!$schema->hasTable(self::FORMER_TABLE), 'No table to rename');

        $this->addSql($this->platform->getRenameTableSQL(self::FORMER_TABLE, self::TABLE));
        foreach (self::INDEXES as $suffix => $column) {
            $this->addSql($this->platform->getDropIndexSQL(self::FORMER_TABLE . '_' . $suffix, self::TABLE));
            $this->addSql($this->platform->getCreateIndexSQL(new Index(self::TABLE . '_' . $suffix, [$column]), self::TABLE));
        }
    }

    public function down(Schema $schema): void
    {
        $this->addSql($this->platform->getRenameTableSQL(self::TABLE, self::FORMER_TABLE));
        foreach (self::INDEXES as $suffix => $column) {
            $this->addSql($this->platform->getDropIndexSQL(self::TABLE . '_' . $suffix, self::FORMER_TABLE));
            $this->addSql($this->platform->getCreateIndexSQL(new Index(self::FORMER_TABLE . '_' . $suffix, [$column]), self::FORMER_TABLE));
        }
    }
}
