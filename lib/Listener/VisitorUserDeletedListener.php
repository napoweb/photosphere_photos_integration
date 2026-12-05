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
        private LoggerInterface $logger
    ) {
    }

    public function handle(Event $event): void {

        if (!$event instanceof UserDeletedEvent) {
            return;
        }

        $owner = $event->getUser()->getUID();

        if ($owner === '') {
            return;
        }

        try {

            $this->statistics->deleteOwnerStatistics(
                $owner
            );

        } catch (\Throwable $e) {

            // Do not expose user IDs or exception
            // details in application log messages.
            //
            // Account deletion must not be prevented
            // by an optional statistics subsystem.

            $this->logger->warning(
                'Photo Sphere deleted account statistics cleanup failed.',
                ['app' => self::APP_ID]
            );
        }
    }
}
