<?php

declare(strict_types=1);

namespace OCA\PhotospherePhotosIntegration\BackgroundJob;

use OCP\AppFramework\Utility\ITimeFactory;
use OCP\BackgroundJob\TimedJob;
use OCP\IConfig;
use OCP\IUserManager;
use OCP\Lock\ILockingProvider;
use OCP\Lock\LockedException;
use Psr\Log\LoggerInterface;
use OCA\PhotospherePhotosIntegration\Service\VisitorStatistics;

/**
 * Apply each owner's configured statistics retention.
 *
 * Only anonymous daily aggregates are pruned.
 * Lifetime counters are never removed by this job.
 */
final class CleanupVisitorStatisticsJob extends TimedJob {

    private const APP_ID =
        'photosphere_photos_integration';

    private const BATCH_SIZE = 100;

    public function __construct(
        ITimeFactory $time,
        private VisitorStatistics $statistics,
        private IConfig $config,
        private LoggerInterface $logger,
        private IUserManager $userManager,
        private ILockingProvider $lockingProvider
    ) {

        parent::__construct($time);

        $this->setInterval(86400);
        $this->setTimeSensitivity(
            self::TIME_INSENSITIVE
        );
    }



    // PPI VISITOR ORPHAN CLEANUP V1

    /**
     * Return true only if absence has been confirmed.
     *
     * Malformed configuration must never be treated
     * as an empty resource list.
     */
    private function resourceIsMissing(
        string $owner,
        string $type,
        string $id
    ): bool {

        $user = $this->userManager->get($owner);

        if ($user === null) {

            // User backends can be temporarily unavailable.
            // Account deletion requires independent
            // verification and must not be inferred here.

            return false;
        }

        $configKey = match ($type) {

            'tour' => 'tour_drafts',

            'startpage' => 'tour_start_pages',

            default => null,
        };

        if ($configKey === null) {
            return false;
        }

        $raw = $this->config->getUserValue(
            $owner,
            self::APP_ID,
            $configKey,
            '__ppi_missing_configuration__'
        );

        if ($raw === '__ppi_missing_configuration__') {

            // Missing configuration is ambiguous.
            // Do not delete statistics on this basis.

            return false;
        }

        $records = json_decode(
            $raw,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (
            !is_array($records) ||
            !array_is_list($records)
        ) {
            return false;
        }

        foreach ($records as $record) {

            if (
                !is_array($record) ||
                !isset($record['id']) ||
                !is_string($record['id']) ||
                $record['id'] === ''
            ) {

                // Invalid resource records make the
                // entire list unsuitable for deletion.

                return false;
            }

            if ($record['id'] === $id) {
                return false;
            }
        }

        return true;
    }

    private function cleanupOrphanResource(
        array $resource
    ): void {

        $owner = $resource['owner_uid'];
        $type = $resource['resource_type'];
        $id = $resource['resource_id'];

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            !in_array(
                $type,
                ['tour', 'startpage'],
                true
            ) ||
            !preg_match('/^[a-f0-9]{24}$/D', $id)
        ) {
            return;
        }

        $provider = $this->lockingProvider;

        $providerClass = get_class($provider);

        if (
            stripos($providerClass, 'noop') !== false ||
            stripos($providerClass, 'null') !== false
        ) {
            return;
        }

        // Must match TourController exactly.

        $key = hash(
            'sha256',
            "photosphere-visitor-v2\0"
            . $owner . "\0" . $type . "\0" . $id
        );

        $lockType =
            ILockingProvider::LOCK_EXCLUSIVE;

        $acquired = false;

        try {

            // Avoid unnecessary locking for live
            // resources.

            if (!$this->resourceIsMissing(
                $owner,
                $type,
                $id
            )) {
                return;
            }

            $provider->acquireLock(
                $key,
                $lockType
            );

            $acquired = true;

            if (!$provider->isLocked(
                $key,
                $lockType
            )) {

                return;
            }

            // Always confirm absence again after
            // acquiring the exclusive resource lock.

            if (!$this->resourceIsMissing(
                $owner,
                $type,
                $id
            )) {
                return;
            }

            // Remove both statistics tables using
            // the existing transaction.

            $this->statistics->deleteResource(
                $owner,
                $type,
                $id
            );

            // Must match visitorVisibilityKey()
            // in TourController.

            $visibilityKey = 'ppi_vpub_' . substr(
                hash(
                    'sha256',
                    $type . "\0" . $id
                ),
                0,
                48
            );

            $this->config->deleteUserValue(
                $owner,
                self::APP_ID,
                $visibilityKey
            );

        } catch (LockedException $e) {

            // Resource currently busy.
            // Retry during a later scheduled run.

        } catch (\Throwable $e) {

            $this->logger->warning(
                'Photo Sphere orphan statistics cleanup failed.',
                ['app' => self::APP_ID]
            );

        } finally {

            if ($acquired) {

                try {

                    $provider->releaseLock(
                        $key,
                        $lockType
                    );

                } catch (\Throwable $e) {

                    $this->logger->warning(
                        'Photo Sphere orphan cleanup lock release failed.',
                        ['app' => self::APP_ID]
                    );
                }
            }
        }
    }

    /**
     * Scan both statistics tables independently.
     *
     * This also discovers resources whose lifetime
     * totals or daily rows are missing.
     */
    private function cleanupOrphanStatistics(): void {

        foreach ([false, true] as $daily) {

            $after = null;

            do {

                $rows =
                    $this->statistics->statisticsResourceBatch(
                        $daily,
                        $after,
                        self::BATCH_SIZE
                    );

                foreach ($rows as $row) {

                    $after = $row;

                    $this->cleanupOrphanResource(
                        $row
                    );
                }

            } while (
                count($rows) === self::BATCH_SIZE
            );
        }
    }

    // END PPI VISITOR ORPHAN CLEANUP V1

    protected function run($argument): void {

        try {

            $this->cleanupOrphanStatistics();

        } catch (\Throwable $e) {

            $this->logger->warning(
                'Photo Sphere orphan statistics scan failed.',
                ['app' => self::APP_ID]
            );
        }



        $after = null;

        try {

            do {

                $owners =
                    $this->statistics->dailyStatisticsOwners(
                        $after,
                        self::BATCH_SIZE
                    );

                foreach ($owners as $owner) {

                    $after = $owner;

                    try {

                        $raw = $this->config->getUserValue(
                            $owner,
                            self::APP_ID,
                            'global_ui_options',
                            '{}'
                        );

                        $options = json_decode(
                            $raw,
                            true,
                            512,
                            JSON_THROW_ON_ERROR
                        );

                        // Invalid settings must not
                        // cause unintended deletion.

                        if (!is_array($options)) {
                            continue;
                        }

                        $retention =
                            $options['visitorRetention']
                            ?? '365';

                        if ($retention === 'all') {
                            continue;
                        }

                        if (
                            !in_array(
                                $retention,
                                ['30', '90', '180', '365'],
                                true
                            )
                        ) {
                            continue;
                        }

                        $this->statistics
                            ->pruneDailyStatistics(
                                $owner,
                                (int)$retention
                            );

                    } catch (\Throwable $e) {

                        $this->logger->warning(
                            'Photo Sphere visitor retention failed for a resource owner.',
                            ['app' => self::APP_ID]
                        );
                    }
                }

            } while (
                count($owners) === self::BATCH_SIZE
            );

        } catch (\Throwable $e) {

            $this->logger->warning(
                'Photo Sphere visitor retention job failed.',
                ['app' => self::APP_ID]
            );
        }
    }
}
