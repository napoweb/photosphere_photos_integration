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
use OCA\PhotospherePhotosIntegration\Service\FreshUserConfiguration;

/**
 * Apply each owner's configured statistics retention.
 *
 * Retention pruning only removes daily aggregates.
 * Lifetime counters are preserved during retention pruning.
 * Confirmed orphan resources may have both totals and
 * daily aggregates removed.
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
        private ILockingProvider $lockingProvider,
        private FreshUserConfiguration $freshConfiguration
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

        // PPI FRESH ORPHAN CONFIGURATION V1

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            str_contains($owner, "\0") ||
            !in_array(
                $type,
                ['tour', 'startpage'],
                true
            ) ||
            !preg_match('/^[a-f0-9]{24}$/D', $id)
        ) {

            return false;
        }

        $user = $this->userManager->get($owner);

        if ($user === null) {

            // User backends may be unavailable.
            // Never infer account deletion here.

            return false;
        }

        $records =
            $this->freshConfiguration->getResourceRecords(
                $owner,
                $type
            );

        if ($records === null) {

            // Missing configuration is ambiguous.
            // Only a valid, explicit list can confirm
            // that a resource is absent.

            return false;
        }

        foreach ($records as $record) {

            if ($record['id'] === $id) {

                return false;
            }
        }

        // All records were validated by the shared
        // service before absence can be confirmed.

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

            $visibilityKey =
                $this->freshConfiguration->visibilityKey(
                    $type,
                    $id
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

    /**
     * Return the currently configured retention policy.
     *
     * Null means no automatic daily-row deletion.
     * Missing configuration uses the existing default.
     * Invalid stored data must not authorize deletion.
     */
    private function currentRetentionDays(
        string $owner
    ): ?int {

        // PPI FRESH RETENTION CONFIGURATION V1

        $options =
            $this->freshConfiguration->getGlobalOptions(
                $owner
            );

        if (
            $options === null ||
            !array_key_exists(
                'visitorRetention',
                $options
            )
        ) {

            return 365;
        }

        $retention = $options['visitorRetention'];

        if (
            !in_array(
                $retention,
                ['30', '90', '180', '365'],
                true
            )
        ) {

            // Includes "all", explicit null and
            // every unsupported value.

            return null;
        }

        return (int)$retention;
    }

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

                        $retention =
                            $this->currentRetentionDays(
                                $owner
                            );

                        if ($retention === null) {

                            continue;
                        }

                        $this->statistics
                            ->pruneDailyStatistics(
                                $owner,
                                $retention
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
