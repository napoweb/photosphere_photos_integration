<?php

declare(strict_types=1);

namespace OCA\PhotospherePhotosIntegration\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

/**
 * Aggregated, account-scoped public resource view counts.
 *
 * No visitor identities, IP addresses, browser identifiers
 * or public share tokens are persisted.
 */
final class Version0004070Date20261205170000 extends SimpleMigrationStep {

    public function changeSchema(
        IOutput $output,
        Closure $schemaClosure,
        array $options
    ): ?ISchemaWrapper {

        /** @var ISchemaWrapper $schema */
        $schema = $schemaClosure();
        $changed = false;

        if (!$schema->hasTable('ppi_visit_totals')) {
            $table = $schema->createTable('ppi_visit_totals');

            $table->addColumn('owner_uid', 'string', [
                'length' => 64,
                'notnull' => true,
            ]);

            $table->addColumn('resource_type', 'string', [
                'length' => 12,
                'notnull' => true,
            ]);

            $table->addColumn('resource_id', 'string', [
                'length' => 64,
                'notnull' => true,
            ]);

            $table->addColumn('views', 'bigint', [
                'notnull' => true,
                'default' => 0,
            ]);

            $table->setPrimaryKey([
                'owner_uid',
                'resource_type',
                'resource_id',
            ]);

            $changed = true;
        }

        if (!$schema->hasTable('ppi_visit_daily')) {
            $table = $schema->createTable('ppi_visit_daily');

            $table->addColumn('owner_uid', 'string', [
                'length' => 64,
                'notnull' => true,
            ]);

            $table->addColumn('resource_type', 'string', [
                'length' => 12,
                'notnull' => true,
            ]);

            $table->addColumn('resource_id', 'string', [
                'length' => 64,
                'notnull' => true,
            ]);

            $table->addColumn('visit_day', 'integer', [
                'notnull' => true,
            ]);

            $table->addColumn('views', 'bigint', [
                'notnull' => true,
                'default' => 0,
            ]);

            $table->setPrimaryKey([
                'owner_uid',
                'resource_type',
                'resource_id',
                'visit_day',
            ]);

            $table->addIndex(
                ['owner_uid', 'visit_day'],
                'ppi_visit_owner_day'
            );

            $table->addIndex(
                ['visit_day'],
                'ppi_visit_day_idx'
            );

            $changed = true;
        }

        return $changed ? $schema : null;
    }
}
