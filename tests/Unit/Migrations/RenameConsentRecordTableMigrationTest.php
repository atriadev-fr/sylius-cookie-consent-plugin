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

namespace Tests\Atriadev\SyliusCookieConsentPlugin\Unit\Migrations;

use Atriadev\SyliusCookieConsentPlugin\Migrations\Version20261020000000;
use Atriadev\SyliusCookieConsentPlugin\Migrations\Version20261203000000;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Doctrine\Migrations\AbstractMigration;
use Doctrine\Migrations\Exception\SkipMigration;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Log\NullLogger;

#[CoversClass(Version20261020000000::class)]
#[CoversClass(Version20261203000000::class)]
final class RenameConsentRecordTableMigrationTest extends TestCase
{
    private Connection $connection;

    protected function setUp(): void
    {
        $this->connection = DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true]);
    }

    public function testAFreshInstallCreatesTheTableUnderItsNewName(): void
    {
        $this->migrate(Version20261020000000::class);
        $this->assertSkipped(Version20261203000000::class);

        self::assertSame(['atriadev_cookie_consent_record'], $this->tableNames());
    }

    public function testAnInstallFromBefore020KeepsItsRecordsUnderTheNewNames(): void
    {
        $this->createFormerTable();
        $this->connection->insert('atriametal_cookie_consent_record', [
            'consent_id' => 'abc', 'policy_version' => '2', 'categories' => '["necessary"]', 'created_at' => '2026-11-01 10:00:00',
        ]);

        $this->assertSkipped(Version20261020000000::class);
        $this->migrate(Version20261203000000::class);

        self::assertSame(['atriadev_cookie_consent_record'], $this->tableNames());
        self::assertSame('abc', $this->connection->fetchOne('SELECT consent_id FROM atriadev_cookie_consent_record'));
        $indexes = array_keys($this->connection->createSchemaManager()->listTableIndexes('atriadev_cookie_consent_record'));
        self::assertContains('atriadev_cookie_consent_record_consent_id_idx', $indexes);
        self::assertContains('atriadev_cookie_consent_record_created_at_idx', $indexes);
    }

    /** Creates the table as 0.1 did, with the former namespace */
    private function createFormerTable(): void
    {
        $this->migrate(Version20261020000000::class);
        foreach ([
            'ALTER TABLE atriadev_cookie_consent_record RENAME TO atriametal_cookie_consent_record',
            'DROP INDEX atriadev_cookie_consent_record_consent_id_idx',
            'DROP INDEX atriadev_cookie_consent_record_created_at_idx',
            'CREATE INDEX atriametal_cookie_consent_record_consent_id_idx ON atriametal_cookie_consent_record (consent_id)',
            'CREATE INDEX atriametal_cookie_consent_record_created_at_idx ON atriametal_cookie_consent_record (created_at)',
        ] as $sql) {
            $this->connection->executeStatement($sql);
        }
    }

    /** @param class-string<AbstractMigration> $class */
    private function migrate(string $class): void
    {
        $migration = new $class($this->connection, new NullLogger());
        $fromSchema = $this->connection->createSchemaManager()->introspectSchema();
        $toSchema = clone $fromSchema;
        $migration->up($toSchema);

        $platform = $this->connection->getDatabasePlatform();
        $schemaDiff = $this->connection->createSchemaManager()->createComparator()->compareSchemas($fromSchema, $toSchema);
        foreach ([...$platform->getAlterSchemaSQL($schemaDiff), ...array_map(static fn ($query) => $query->getStatement(), $migration->getSql())] as $sql) {
            $this->connection->executeStatement($sql);
        }
    }

    /** @param class-string<AbstractMigration> $class */
    private function assertSkipped(string $class): void
    {
        try {
            $this->migrate($class);
        } catch (SkipMigration) {
            $this->addToAssertionCount(1);

            return;
        }

        self::fail($class . ' should have been skipped');
    }

    /** @return array<string> */
    private function tableNames(): array
    {
        return $this->connection->createSchemaManager()->listTableNames();
    }
}
