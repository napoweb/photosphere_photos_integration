<?php

declare(strict_types=1);

/** SPDX-License-Identifier: AGPL-3.0-or-later */
namespace OCA\PhotospherePhotosIntegration\Service;

use OCP\IDBConnection;
use OCP\IConfig;
use OCP\Lock\LockedException;
use RuntimeException;
use Throwable;

/**
 * Connection-scoped, nonblocking MySQL/MariaDB advisory locks.
 * Only used when Nextcloud explicitly supplies its no-op provider.
 * Requires a stable primary database session for the entire operation.
 */
final class DatabaseAdvisoryLocks {
    /** @var array<string, array{name: string, connection: string}> */
    private array $held = [];

    public function __construct(
        private IDBConnection $db,
        private IConfig $config,
    ) {}

    private function scalar(string $sql, array $parameters = []): mixed {
        $result = $this->db->executeQuery($sql, $parameters);
        try {
            $row = $result->fetchAssociative();
            if ($row === false || !array_key_exists('v', $row)) {
                throw new RuntimeException('Missing advisory lock result.');
            }
            return $row['v'];
        } finally {
            $result->closeCursor();
        }
    }

    public function assertSupported(): void {
        if ($this->config->getSystemValue('dbtype', '') !== 'mysql') {
            throw new RuntimeException('Advisory lock backend not validated.');
        }
    }

    private function connectionId(): string {
        $id = (string)$this->scalar('SELECT CONNECTION_ID() AS v');
        if (!ctype_digit($id) || $id === '0') {
            throw new RuntimeException('Invalid database session.');
        }
        return $id;
    }

    private function name(string $key): string {
        if (!preg_match('/^[a-f0-9]{64}$/D', $key)) {
            throw new RuntimeException('Invalid advisory lock key.');
        }
        $database = $this->scalar('SELECT DATABASE() AS v');
        if (!is_string($database) || $database === '') {
            throw new RuntimeException('Database identity unavailable.');
        }
        $prefix = (string)$this->config->getSystemValue('dbtableprefix', 'oc_');
        return hash('sha256', "photosphere-db-lock-v1\0" . $database . "\0" . $prefix . "\0" . $key);
    }

    private function verify(string $name, string $connection): void {
        if ($this->connectionId() !== $connection ||
            (string)$this->scalar('SELECT IS_USED_LOCK(?) AS v', [$name]) !== $connection) {
            throw new RuntimeException('Advisory lock ownership lost.');
        }
    }

    public function assertAllHeld(): void {
        $this->assertSupported();
        foreach ($this->held as $entry) {
            $this->verify($entry['name'], $entry['connection']);
        }
    }

    public function acquire(string $key): void {
        $this->assertAllHeld();
        if (isset($this->held[$key]) || $this->db->inTransaction()) {
            throw new RuntimeException('Unexpected advisory lock state.');
        }
        $name = $this->name($key);
        $connection = $this->connectionId();
        // MySQL named locks are reentrant per DB session, not per PHP object.
        // Never silently acquire a lock already owned by this connection.
        if ((string)$this->scalar('SELECT IS_USED_LOCK(?) AS v', [$name]) === $connection) {
            throw new RuntimeException('Advisory lock already held by this session.');
        }
        $result = $this->scalar('SELECT GET_LOCK(?, 0) AS v', [$name]);
        if ((string)$result === '0') {
            throw new LockedException($key);
        }
        if ((string)$result !== '1') {
            throw new RuntimeException('Advisory lock acquisition failed.');
        }
        $this->held[$key] = ['name' => $name, 'connection' => $connection];
        try {
            $this->assertAllHeld();
        } catch (Throwable $e) {
            // Release only if still owned by the original connection.
            try { $this->release($key); } catch (Throwable $ignored) {}
            throw $e;
        }
    }

    public function release(string $key): void {
        if (!isset($this->held[$key])) {
            throw new RuntimeException('Advisory lock not held.');
        }
        $entry = $this->held[$key];
        $this->verify($entry['name'], $entry['connection']);
        if ((string)$this->scalar('SELECT RELEASE_LOCK(?) AS v', [$entry['name']]) !== '1') {
            throw new RuntimeException('Advisory lock release failed.');
        }
        unset($this->held[$key]);
    }
}
