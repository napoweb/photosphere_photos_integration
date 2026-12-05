<?php

declare(strict_types=1);

namespace OCA\PhotospherePhotosIntegration\Service;

use InvalidArgumentException;
use RuntimeException;
use Throwable;
use OCP\IDBConnection;
use OCP\DB\Exception;
use OCP\DB\QueryBuilder\IQueryBuilder;

/**
 * PPI VISITOR STATISTICS SERVICE V1
 *
 * Aggregated resource view counts.
 * No individual visitor information is persisted.
 *
 * Authorization and public share validation must be
 * performed by the calling controller.
 */
final class VisitorStatistics {

    private const TOTALS = 'ppi_visit_totals';
    private const DAILY = 'ppi_visit_daily';

    public function __construct(
        private IDBConnection $db
    ) {
    }

    private function resourceKey(
        string $owner,
        string $type,
        string $id
    ): array {

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            $id === '' ||
            strlen($id) > 64 ||
            !in_array($type, ['tour', 'startpage'], true)
        ) {
            throw new InvalidArgumentException(
                'Invalid statistics resource.'
            );
        }

        return [
            'owner_uid' => $owner,
            'resource_type' => $type,
            'resource_id' => $id,
        ];
    }

    private function applyKey(
        IQueryBuilder $qb,
        array $key
    ): void {

        foreach ($key as $column => $value) {

            $parameter = $qb->createNamedParameter(
                $value,
                is_int($value)
                    ? IQueryBuilder::PARAM_INT
                    : IQueryBuilder::PARAM_STR
            );

            $qb->andWhere(
                $qb->expr()->eq($column, $parameter)
            );
        }
    }

    private function ensureRow(
        string $table,
        array $key
    ): void {

        $qb = $this->db->getQueryBuilder();

        $qb->select('views')
            ->from($table)
            ->setMaxResults(1);

        $this->applyKey($qb, $key);

        $result = $qb->executeQuery();

        try {
            $exists = $result->fetchOne() !== false;
        } finally {
            $result->closeCursor();
        }

        if ($exists) {
            return;
        }

        $qb = $this->db->getQueryBuilder();

        $qb->insert($table);

        foreach ($key as $column => $value) {

            $qb->setValue(
                $column,
                $qb->createNamedParameter(
                    $value,
                    is_int($value)
                        ? IQueryBuilder::PARAM_INT
                        : IQueryBuilder::PARAM_STR
                )
            );
        }

        $qb->setValue(
            'views',
            $qb->createNamedParameter(
                0,
                IQueryBuilder::PARAM_INT
            )
        );

        try {

            $qb->executeStatement();

        } catch (Exception $e) {

            // A concurrent request may have created
            // the same resource row first.
            if (
                $e->getReason() !==
                Exception::REASON_CONSTRAINT_VIOLATION
            ) {
                throw $e;
            }

            // Only accept the conflict if the expected
            // row can actually be found.
            $check = $this->db->getQueryBuilder();

            $check->select('views')
                ->from($table)
                ->setMaxResults(1);

            $this->applyKey($check, $key);

            $result = $check->executeQuery();

            try {
                if ($result->fetchOne() === false) {
                    throw $e;
                }
            } finally {
                $result->closeCursor();
            }
        }
    }

    private function increment(
        string $table,
        array $key
    ): void {

        $qb = $this->db->getQueryBuilder();

        $qb->update($table)
            ->set(
                'views',
                $qb->func()->add(
                    'views',
                    $qb->createNamedParameter(
                        1,
                        IQueryBuilder::PARAM_INT
                    )
                )
            );

        $this->applyKey($qb, $key);

        if ($qb->executeStatement() !== 1) {

            throw new RuntimeException(
                'Statistics counter update failed.'
            );
        }
    }

    public function recordView(
        string $owner,
        string $type,
        string $id
    ): void {

        $key = $this->resourceKey(
            $owner,
            $type,
            $id
        );

        $dailyKey = $key;

        $dailyKey['visit_day'] =
            (int) gmdate('Ymd');

        if ($this->db->inTransaction()) {

            throw new RuntimeException(
                'Unexpected active database transaction.'
            );
        }

        // Initialize rows outside the counting transaction.
        // This avoids continuing a failed PostgreSQL
        // transaction after a concurrent insert conflict.
        $this->ensureRow(self::TOTALS, $key);
        $this->ensureRow(self::DAILY, $dailyKey);

        $this->db->beginTransaction();

        try {

            $this->increment(self::TOTALS, $key);

            $this->increment(self::DAILY, $dailyKey);

            $this->db->commit();

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }


    // PPI VISITOR BULK TOTALS V1

    /**
     * Read aggregated counters for one owner and resource type.
     * Authorization remains the controller's responsibility.
     */
    public function getTotals(
        string $owner,
        string $type
    ): array {

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            !in_array($type, ['tour', 'startpage'], true)
        ) {
            throw new InvalidArgumentException(
                'Invalid statistics resource scope.'
            );
        }

        $qb = $this->db->getQueryBuilder();

        $qb->select('resource_id', 'views')
            ->from(self::TOTALS);

        $this->applyKey($qb, [
            'owner_uid' => $owner,
            'resource_type' => $type,
        ]);

        $result = $qb->executeQuery();
        $totals = [];

        try {
            while ($row = $result->fetchAssociative()) {
                $totals[(string)$row['resource_id']] =
                    max(0, (int)$row['views']);
            }
        } finally {
            $result->closeCursor();
        }

        return $totals;
    }

    // END PPI VISITOR BULK TOTALS V1

    public function getTotal(
        string $owner,
        string $type,
        string $id
    ): int {

        $key = $this->resourceKey(
            $owner,
            $type,
            $id
        );

        $qb = $this->db->getQueryBuilder();

        $qb->select('views')
            ->from(self::TOTALS)
            ->setMaxResults(1);

        $this->applyKey($qb, $key);

        $result = $qb->executeQuery();

        try {

            $value = $result->fetchOne();

            return $value === false
                ? 0
                : (int) $value;

        } finally {

            $result->closeCursor();
        }
    }

    public function getDaily(
        string $owner,
        string $type,
        string $id,
        int $days = 30,
        ?int $asOf = null
    ): array {

        if ($days < 1 || $days > 3650) {

            throw new InvalidArgumentException(
                'Invalid statistics period.'
            );
        }

        $key = $this->resourceKey(
            $owner,
            $type,
            $id
        );

        $asOf ??= time();
        $from = (int) gmdate(
            'Ymd',
            $asOf - (($days - 1) * 86400)
        );

        $to = (int) gmdate('Ymd', $asOf);

        $qb = $this->db->getQueryBuilder();

        $qb->select('visit_day', 'views')
            ->from(self::DAILY)
            ->orderBy('visit_day', 'ASC');

        $this->applyKey($qb, $key);

        $qb->andWhere(
            $qb->expr()->gte(
                'visit_day',
                $qb->createNamedParameter(
                    $from,
                    IQueryBuilder::PARAM_INT
                )
            )
        );

        $qb->andWhere(
            $qb->expr()->lte(
                'visit_day',
                $qb->createNamedParameter(
                    $to,
                    IQueryBuilder::PARAM_INT
                )
            )
        );

        $result = $qb->executeQuery();

        $rows = [];

        try {

            while ($row = $result->fetchAssociative()) {

                $rows[] = [
                    'day' => (int) $row['visit_day'],
                    'views' => (int) $row['views'],
                ];
            }

        } finally {

            $result->closeCursor();
        }

        return $rows;
    }



    // PPI VISITOR RETENTION SERVICE V1

    /**
     * Return a bounded, ordered batch of owners
     * with stored daily statistics.
     *
     * The cursor avoids loading all owners at once.
     */
    public function dailyStatisticsOwners(
        ?string $after = null,
        int $limit = 100
    ): array {

        $limit = max(1, min(500, $limit));

        $qb = $this->db->getQueryBuilder();

        $qb->select('owner_uid')
            ->from(self::DAILY)
            ->groupBy('owner_uid')
            ->orderBy('owner_uid', 'ASC')
            ->setMaxResults($limit);

        if ($after !== null) {

            $qb->where(
                $qb->expr()->gt(
                    'owner_uid',
                    $qb->createNamedParameter($after)
                )
            );
        }

        $result = $qb->executeQuery();

        $owners = [];

        try {

            while ($row = $result->fetchAssociative()) {

                $owner = $row['owner_uid'] ?? null;

                if (is_string($owner) && $owner !== '') {
                    $owners[] = $owner;
                }
            }

        } finally {

            $result->closeCursor();
        }

        return $owners;
    }

    /**
     * Keep the current UTC day and the preceding
     * retentionDays - 1 calendar days.
     *
     * Lifetime totals are deliberately untouched.
     */
    public function pruneDailyStatistics(
        string $owner,
        int $retentionDays
    ): int {

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            !in_array(
                $retentionDays,
                [30, 90, 180, 365],
                true
            )
        ) {

            throw new \InvalidArgumentException(
                'Invalid statistics retention arguments.'
            );
        }

        $today = new \DateTimeImmutable(
            'today',
            new \DateTimeZone('UTC')
        );

        $cutoff = (int)$today->modify(
            '-' . ($retentionDays - 1) . ' days'
        )->format('Ymd');

        $qb = $this->db->getQueryBuilder();

        $qb->delete(self::DAILY)
            ->where(
                $qb->expr()->eq(
                    'owner_uid',
                    $qb->createNamedParameter($owner)
                )
            )
            ->andWhere(
                $qb->expr()->lt(
                    'visit_day',
                    $qb->createNamedParameter(
                        $cutoff,
                        IQueryBuilder::PARAM_INT
                    )
                )
            );

        return $qb->executeStatement();
    }

    // END PPI VISITOR RETENTION SERVICE V1



    // PPI VISITOR ORPHAN SERVICE V1

    /**
     * Enumerate statistics resource keys in bounded
     * batches, using a stable composite cursor.
     *
     * No visitor data is exposed through this method.
     */
    public function statisticsResourceBatch(
        bool $daily,
        ?array $after = null,
        int $limit = 100
    ): array {

        $limit = max(1, min(500, $limit));

        $table = $daily
            ? self::DAILY
            : self::TOTALS;

        $qb = $this->db->getQueryBuilder();

        $qb->select(
            'owner_uid',
            'resource_type',
            'resource_id'
        )
            ->from($table)
            ->groupBy('owner_uid')
            ->addGroupBy('resource_type')
            ->addGroupBy('resource_id')
            ->orderBy('owner_uid', 'ASC')
            ->addOrderBy('resource_type', 'ASC')
            ->addOrderBy('resource_id', 'ASC')
            ->setMaxResults($limit);

        if ($after !== null) {

            $owner = $qb->createNamedParameter(
                $after['owner_uid']
            );

            $type = $qb->createNamedParameter(
                $after['resource_type']
            );

            $id = $qb->createNamedParameter(
                $after['resource_id']
            );

            $expr = $qb->expr();

            $qb->where(
                $expr->orX(
                    $expr->gt('owner_uid', $owner),
                    $expr->andX(
                        $expr->eq('owner_uid', $owner),
                        $expr->gt('resource_type', $type)
                    ),
                    $expr->andX(
                        $expr->eq('owner_uid', $owner),
                        $expr->eq('resource_type', $type),
                        $expr->gt('resource_id', $id)
                    )
                )
            );
        }

        $result = $qb->executeQuery();

        $rows = [];

        try {

            while ($row = $result->fetchAssociative()) {

                $rows[] = [
                    'owner_uid' =>
                        (string)$row['owner_uid'],

                    'resource_type' =>
                        (string)$row['resource_type'],

                    'resource_id' =>
                        (string)$row['resource_id'],
                ];
            }

        } finally {

            $result->closeCursor();
        }

        return $rows;
    }

    // END PPI VISITOR ORPHAN SERVICE V1



    // PPI VISITOR OWNER CLEANUP V1

    /**
     * Remove all aggregated statistics belonging
     * to one definitively deleted Nextcloud user.
     *
     * This method is intended for trusted internal
     * lifecycle events, never public HTTP requests.
     */
    public function deleteOwnerStatistics(
        string $owner
    ): void {

        if (
            $owner === '' ||
            strlen($owner) > 64
        ) {

            throw new InvalidArgumentException(
                'Invalid statistics owner.'
            );
        }

        if ($this->db->inTransaction()) {

            throw new RuntimeException(
                'Unexpected active database transaction.'
            );
        }

        $this->db->beginTransaction();

        try {

            // Keep the existing table lock order.

            foreach ([
                self::TOTALS,
                self::DAILY,
            ] as $table) {

                $qb = $this->db->getQueryBuilder();

                $qb->delete($table);

                // Every deletion is explicitly
                // restricted to the deleted owner.

                $this->applyKey($qb, [
                    'owner_uid' => $owner,
                ]);

                $qb->executeStatement();
            }

            $this->db->commit();

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // END PPI VISITOR OWNER CLEANUP V1

    public function deleteResource(
        string $owner,
        string $type,
        string $id
    ): void {

        $key = $this->resourceKey(
            $owner,
            $type,
            $id
        );

        if ($this->db->inTransaction()) {

            throw new RuntimeException(
                'Unexpected active database transaction.'
            );
        }

        $this->db->beginTransaction();

        try {

            // Same lock order as recordView().
            foreach ([
                self::TOTALS,
                self::DAILY,
            ] as $table) {

                $qb = $this->db->getQueryBuilder();

                $qb->delete($table);

                $this->applyKey($qb, $key);

                $qb->executeStatement();
            }

            $this->db->commit();

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
