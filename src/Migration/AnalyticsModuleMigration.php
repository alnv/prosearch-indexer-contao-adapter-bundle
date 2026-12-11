<?php

declare(strict_types=1);

namespace Alnv\ProSearchIndexerContaoAdapterBundle\Migration;

use Alnv\ProSearchIndexerContaoAdapterBundle\Backend\AnalyticsPage;
use Contao\CoreBundle\Migration\AbstractMigration;
use Contao\CoreBundle\Migration\MigrationResult;
use Doctrine\DBAL\Connection;

class AnalyticsModuleMigration extends AbstractMigration
{
    public const array OLD_MODULES = ['searchdashboard', 'embeddings'];
    public const array REMOVED_MODULES = ['prosearchwallet'];

    private const array TABLES = ['tl_user', 'tl_user_group'];

    public function __construct(private readonly Connection $connection)
    {
    }

    public function getName(): string
    {
        return 'ProSearch: back end modules "searchdashboard"/"embeddings" → "searchanalytics", "prosearchwallet" removed';
    }

    public function shouldRun(): bool
    {
        foreach (self::TABLES as $table) {
            if ([] !== $this->findRows($table)) {
                return true;
            }
        }

        return false;
    }

    public function run(): MigrationResult
    {
        $count = $this->connection->transactional(function (Connection $connection): int {
            $count = 0;

            foreach (self::TABLES as $table) {
                foreach ($this->findRows($table) as $id => $modules) {
                    $connection->update($table, ['modules' => serialize(self::renameModules($modules))], ['id' => $id]);
                    ++$count;
                }
            }

            return $count;
        });

        return $this->createResult(true, \sprintf('Updated the back end module permissions of %d user(s)/group(s).', $count));
    }

    public static function renameModules(array $modules): array
    {
        $renamed = [];

        foreach ($modules as $module) {
            if (\is_string($module) && \in_array($module, self::REMOVED_MODULES, true)) {
                continue;
            }

            $module = \is_string($module) && \in_array($module, self::OLD_MODULES, true) ? AnalyticsPage::MODULE : $module;

            if (!\in_array($module, $renamed, true)) {
                $renamed[] = $module;
            }
        }

        return $renamed;
    }

    private function findRows(string $table): array
    {
        $schemaManager = $this->connection->createSchemaManager();

        if (!$schemaManager->tablesExist([$table]) || !isset(array_change_key_case($schemaManager->listTableColumns($table))['modules'])) {
            return [];
        }

        $rows = [];
        $result = $this->connection->executeQuery(
            "SELECT id, modules FROM $table WHERE modules LIKE ? OR modules LIKE ? OR modules LIKE ?",
            ['%"searchdashboard"%', '%"embeddings"%', '%"prosearchwallet"%'],
        );

        foreach ($result->iterateAssociative() as $row) {
            $modules = @unserialize((string)$row['modules'], ['allowed_classes' => false]);

            if (\is_array($modules) && array_intersect(array_filter($modules, 'is_string'), [...self::OLD_MODULES, ...self::REMOVED_MODULES])) {
                $rows[(int)$row['id']] = array_values($modules);
            }
        }

        return $rows;
    }
}
