<?php

declare(strict_types=1);

/** SPDX-License-Identifier: AGPL-3.0-or-later */
namespace OCA\PhotospherePhotosIntegration\BackgroundJob;

use OCP\AppFramework\Utility\ITimeFactory;
use OCP\BackgroundJob\IJobList;
use OCP\BackgroundJob\TimedJob;
use OCP\IUserManager;
use OCP\Lock\LockedException;
use Psr\Log\LoggerInterface;
use OCA\PhotospherePhotosIntegration\Service\OwnerSynchronization;
use OCA\PhotospherePhotosIntegration\Service\VisitorStatistics;

/** Retry cleanup only for an explicitly deleted account, never infer deletion from a user lookup. */
final class CleanupDeletedVisitorAccountJob extends TimedJob {
    public function __construct(
        ITimeFactory $time,
        private VisitorStatistics $statistics,
        private OwnerSynchronization $ownerSynchronization,
        private IUserManager $userManager,
        private IJobList $jobs,
        private LoggerInterface $logger
    ) {
        parent::__construct($time);
        $this->setInterval(300);
        // Use the default time-sensitive scheduling for account-data deletion.
    }

    protected function run($argument): void {
        $owner = is_array($argument) ? ($argument['owner'] ?? null) : null;
        if (!is_string($owner) || $owner === '' || strlen($owner) > 64 || str_contains($owner, "\0")) {
            // Invalid arguments never authorize a deletion.
            $this->jobs->remove(self::class, $argument);
            return;
        }
        try {
            $this->ownerSynchronization->withOwnerLock($owner, function () use ($owner, $argument): void {
                if ($this->userManager->get($owner) !== null) {
                    // A recreated account must not lose its new data due to an old cleanup task.
                    $this->jobs->remove(self::class, $argument);
                    $this->logger->warning('Photo Sphere deferred account cleanup skipped: account exists.', ['app' => 'photosphere_photos_integration']);
                    return;
                }
                $this->statistics->deleteOwnerStatistics($owner);
                $this->jobs->remove(self::class, $argument);
            });
        } catch (LockedException $e) {
            // Retry on a subsequent cron invocation.
        } catch (\Throwable $e) {
            try {
                $this->logger->warning('Photo Sphere deferred account cleanup will be retried.', ['app' => 'photosphere_photos_integration']);
            } catch (\Throwable $loggingError) { }
        }
    }
}
