<?php

declare(strict_types=1);

namespace OCA\PhotospherePhotosIntegration\BackgroundJob;

use OCP\AppFramework\Utility\ITimeFactory;
use OCP\BackgroundJob\TimedJob;
use OCP\IConfig;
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
        private LoggerInterface $logger
    ) {

        parent::__construct($time);

        $this->setInterval(86400);
        $this->setTimeSensitivity(
            self::TIME_INSENSITIVE
        );
    }

    protected function run($argument): void {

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
