<?php

declare(strict_types=1);

/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\PhotospherePhotosIntegration\Service;

use InvalidArgumentException;
use LogicException;
use RuntimeException;
use Throwable;
use OCP\Lock\ILockingProvider;
use Psr\Log\LoggerInterface;

/**
 * Coordinates synchronous owner and resource operations.
 *
 * Lock order:
 *
 * 1. Owner lock.
 * 2. Resource lock, when required.
 *
 * Locks are released in reverse order.
 *
 * Reentrant calls for the same locally held lock are
 * supported without acquiring the provider lock twice.
 *
 * Acquiring an owner lock after a standalone resource
 * lock is deliberately forbidden.
 *
 * This service does not provide database transactions,
 * configuration caching or authorization.
 *
 * Callers must read current configuration and validate
 * permissions inside the appropriate protected operation.
 */
final class OwnerSynchronization {

    private const APP_ID =
        'photosphere_photos_integration';

    /**
     * Locks acquired by this service instance.
     *
     * Provider-wide lock existence must not be confused
     * with ownership by the current operation.
     */
    private ?string $activeOwner = null;

    private ?string $activeResourceOwner = null;

    private ?string $activeResourceKey = null;

    private int $ownerDepth = 0;

    private int $resourceDepth = 0;

    /**
     * A failed release makes further synchronization
     * through this instance unsafe.
     */
    private bool $poisoned = false;

    public function __construct(
        private ILockingProvider $lockingProvider,
        private LoggerInterface $logger,
        private DatabaseAdvisoryLocks $databaseFallback,
    ) {
    }

    private function validateOwner(
        string $owner
    ): void {

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            str_contains($owner, "\0")
        ) {

            throw new InvalidArgumentException(
                'Invalid synchronization owner.'
            );
        }
    }

    private function validateResource(
        string $type,
        string $id
    ): void {

        if (!in_array(
            $type,
            ['tour', 'startpage'],
            true
        )) {

            throw new InvalidArgumentException(
                'Unsupported synchronization resource type.'
            );
        }

        if (preg_match(
            '/^[a-f0-9]{24}$/D',
            $id
        ) !== 1) {

            throw new InvalidArgumentException(
                'Invalid synchronization resource identifier.'
            );
        }
    }

    /**
     * Generate a fixed-length owner lock key.
     *
     * The owner key uses a separate domain from
     * the existing visitor resource lock keys.
     */
    public function ownerKey(
        string $owner
    ): string {

        $this->validateOwner($owner);

        return hash(
            'sha256',
            "photosphere-owner-v1\0" . $owner
        );
    }

    /**
     * Keep compatibility with existing TourController
     * and CleanupVisitorStatisticsJob resource locks.
     */
    public function resourceKey(
        string $owner,
        string $type,
        string $id
    ): string {

        $this->validateOwner($owner);
        $this->validateResource($type, $id);

        return hash(
            'sha256',
            "photosphere-visitor-v2\0"
            . $owner . "\0"
            . $type . "\0"
            . $id
        );
    }

    /**
     * Fail closed when reliable locking cannot be
     * established.
     *
     * The known no-op provider uses the separately validated
     * MySQL/MariaDB advisory lock backend. Other failures
     * never trigger a backend switch.
     */
    private function usesDatabaseFallback(): bool {
        // Select the backend once from the actual configured provider.
        // Never switch backends because an acquisition is busy or fails.
        return get_class($this->lockingProvider) === 'OC\\Lock\\NoopLockingProvider';
    }

    private function assertUsable(): void {

        if ($this->poisoned) {

            throw new RuntimeException(
                'Synchronization state is unsafe.'
            );
        }

        if ($this->usesDatabaseFallback()) {
            try {
                $this->databaseFallback->assertAllHeld();
            } catch (Throwable $e) {
                $this->poisoned = true;
                throw $e;
            }
            return;
        }

        $providerClass = get_class(
            $this->lockingProvider
        );

        if (
            stripos($providerClass, 'noop') !== false ||
            stripos($providerClass, 'null') !== false
        ) {

            throw new RuntimeException(
                'Reliable synchronization is unavailable.'
            );
        }
    }

    /**
     * Check local ownership, not merely the existence
     * of a lock in the provider.
     */
    public function isOwnerLockHeld(
        string $owner
    ): bool {

        $this->validateOwner($owner);

        return !$this->poisoned &&
            $this->ownerDepth > 0 &&
            $this->activeOwner === $owner;
    }

    public function assertOwnerLockHeld(
        string $owner
    ): void {

        if (!$this->isOwnerLockHeld($owner)) {

            throw new LogicException(
                'Required owner lock is not held.'
            );
        }
        $this->assertUsable();
    }

    public function isResourceLockHeld(
        string $owner,
        string $type,
        string $id
    ): bool {

        $key = $this->resourceKey(
            $owner,
            $type,
            $id
        );

        return !$this->poisoned &&
            $this->resourceDepth > 0 &&
            $this->activeResourceOwner === $owner &&
            $this->activeResourceKey === $key;
    }

    /**
     * Acquire one exclusive provider lock.
     *
     * LockedException is intentionally propagated so
     * callers can implement their own conflict handling.
     */
    private function acquireExclusive(
        string $key
    ): void {

        $this->assertUsable();

        if ($this->usesDatabaseFallback()) {
            try {
                $this->databaseFallback->acquire($key);
            } catch (\OCP\Lock\LockedException $e) {
                throw $e;
            } catch (Throwable $e) {
                $this->poisoned = true;
                throw $e;
            }
            return;
        }

        $lockType =
            ILockingProvider::LOCK_EXCLUSIVE;

        $this->lockingProvider->acquireLock(
            $key,
            $lockType
        );

        try {

            if (!$this->lockingProvider->isLocked(
                $key,
                $lockType
            )) {

                throw new RuntimeException(
                    'Exclusive lock could not be verified.'
                );
            }

        } catch (Throwable $e) {

            // acquireLock succeeded, so a release
            // attempt is required even if verification fails.

            $this->releaseExclusive(
                $key,
                $e
            );

            throw $e;
        }
    }

    /**
     * Release a previously acquired provider lock.
     *
     * Preserve an original operation exception if
     * releasing the lock also fails.
     *
     * Never include owner IDs, resource IDs, lock keys
     * or raw exception messages in application logs.
     */
    private function releaseExclusive(
        string $key,
        ?Throwable $operationError = null
    ): void {

        try {

            if ($this->usesDatabaseFallback()) {
                $this->databaseFallback->release($key);
            } else {
                $this->lockingProvider->releaseLock(
                    $key,
                    ILockingProvider::LOCK_EXCLUSIVE
                );
            }

        } catch (Throwable $releaseError) {

            $this->poisoned = true;

            try {

                $this->logger->warning(
                    'Photo Sphere synchronization lock release failed.',
                    ['app' => self::APP_ID]
                );

            } catch (Throwable $loggingError) {

                // Logging must not hide the original error.
            }

            if ($operationError === null) {

                throw new RuntimeException(
                    'Synchronization lock release failed.',
                    0,
                    $releaseError
                );
            }
        }
    }

    /**
     * Execute an operation under the owner lock.
     *
     * Different owners must never be nested within
     * the same synchronization instance.
     *
     * The callback must complete synchronously.
     */
    public function withOwnerLock(
        string $owner,
        callable $operation
    ): mixed {

        $this->assertUsable();

        $key = $this->ownerKey($owner);

        if ($this->ownerDepth > 0) {

            if ($this->activeOwner !== $owner) {

                throw new LogicException(
                    'Nested locks for different owners are forbidden.'
                );
            }

            ++$this->ownerDepth;

            try {

                return $operation();

            } finally {

                --$this->ownerDepth;
            }
        }

        if ($this->resourceDepth > 0) {

            throw new LogicException(
                'Owner lock must precede resource lock.'
            );
        }

        $this->acquireExclusive($key);

        $this->activeOwner = $owner;
        $this->ownerDepth = 1;

        $operationError = null;

        try {

            return $operation();

        } catch (Throwable $e) {

            $operationError = $e;

            throw $e;

        } finally {

            $this->ownerDepth = 0;
            $this->activeOwner = null;

            $this->releaseExclusive(
                $key,
                $operationError
            );
        }
    }

    /**
     * Execute an operation under an exclusive
     * resource lock.
     *
     * A standalone resource lock is permitted for
     * compatibility with existing statistics operations.
     *
     * Once a standalone resource lock is acquired,
     * acquiring an owner lock is forbidden.
     *
     * Nested different resource locks are deliberately
     * forbidden to avoid undefined ordering.
     */
    public function withResourceLock(
        string $owner,
        string $type,
        string $id,
        callable $operation
    ): mixed {

        $this->assertUsable();

        $key = $this->resourceKey(
            $owner,
            $type,
            $id
        );

        if (
            $this->ownerDepth > 0 &&
            $this->activeOwner !== $owner
        ) {

            throw new LogicException(
                'Resource owner does not match held owner lock.'
            );
        }

        if ($this->resourceDepth > 0) {

            if (
                $this->activeResourceOwner !== $owner ||
                $this->activeResourceKey !== $key
            ) {

                throw new LogicException(
                    'Nested different resource locks are forbidden.'
                );
            }

            ++$this->resourceDepth;

            try {

                return $operation();

            } finally {

                --$this->resourceDepth;
            }
        }

        $this->acquireExclusive($key);

        $this->activeResourceOwner = $owner;
        $this->activeResourceKey = $key;
        $this->resourceDepth = 1;

        $operationError = null;

        try {

            return $operation();

        } catch (Throwable $e) {

            $operationError = $e;

            throw $e;

        } finally {

            $this->resourceDepth = 0;
            $this->activeResourceOwner = null;
            $this->activeResourceKey = null;

            $this->releaseExclusive(
                $key,
                $operationError
            );
        }
    }

    /**
     * Execute an operation while holding both locks.
     *
     * The fixed acquisition order is always owner
     * first, resource second.
     */
    public function withOwnerAndResourceLock(
        string $owner,
        string $type,
        string $id,
        callable $operation
    ): mixed {

        // Validate both keys before acquiring either lock.

        $this->resourceKey(
            $owner,
            $type,
            $id
        );

        return $this->withOwnerLock(
            $owner,
            fn() => $this->withResourceLock(
                $owner,
                $type,
                $id,
                $operation
            )
        );
    }
}
