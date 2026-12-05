<?php

declare(strict_types=1);

namespace OCA\PhotospherePhotosIntegration\Listener;

use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\User\Events\UserDeletedEvent;
use Psr\Log\LoggerInterface;
use OCA\PhotospherePhotosIntegration\Service\VisitorStatistics;

/**
 * Remove aggregated visitor statistics after a
 * successful Nextcloud account deletion.
 *
 * @implements IEventListener<UserDeletedEvent>
 */
final class VisitorUserDeletedListener implements IEventListener {

    private const APP_ID =
        'photosphere_photos_integration';

    public function __construct(
        private VisitorStatistics $statistics,
        private LoggerInterface $logger,
        private \OCA\PhotospherePhotosIntegration\Service\OwnerSynchronization $ownerSynchronization,
        private \OCP\BackgroundJob\IJobList $jobs
    ) {
    }

    public function handle(Event $event): void {
        if (!$event instanceof UserDeletedEvent) { return; }
        $owner = $event->getUser()->getUID();
        if ($owner === '' || strlen($owner) > 64 || str_contains($owner, "\0")) { return; }
        try {
            $this->ownerSynchronization->withOwnerLock($owner, function () use ($owner): void {
                $this->statistics->deleteOwnerStatistics($owner);
            });
        } catch (\Throwable $e) {
            try {
                // Only this trusted, successful deletion event may schedule an account cleanup.
                $this->jobs->add(
                    \OCA\PhotospherePhotosIntegration\BackgroundJob\CleanupDeletedVisitorAccountJob::class,
                    ['owner' => $owner]
                );
            } catch (\Throwable $queueError) {
                // Preserve previous best-effort deletion if durable scheduling itself fails.
                // This exceptional fallback is not synchronized and must be audited separately.
                try { $this->statistics->deleteOwnerStatistics($owner); } catch (\Throwable $cleanupError) { }
                try {
                    $this->logger->warning('Photo Sphere could not schedule deleted account statistics cleanup.', ['app' => self::APP_ID]);
                } catch (\Throwable $loggingError) { }
            }
        }
    }
}
