<?php

declare(strict_types=1);

/**
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\PhotospherePhotosIntegration\Service;

use InvalidArgumentException;
use JsonException;
use OCP\Config\IUserConfig;
use UnexpectedValueException;

/**
 * Fresh, owner-scoped configuration reads.
 *
 * The regular user configuration service may retain
 * configuration values inside the current PHP process.
 *
 * This service deliberately uses the public bulk-read
 * API, restricted to exactly one owner, to retrieve
 * current configuration values without relying on
 * previously cached individual configuration values.
 *
 * No configuration values are cached by this service.
 *
 * Missing values and malformed values are intentionally
 * distinguished. Storage errors are never converted
 * into an empty resource list.
 *
 * This service does not provide synchronization.
 * Callers must acquire the appropriate locks before
 * performing coordinated read-modify-write operations.
 */
final class FreshUserConfiguration {

    private const APP_ID =
        'photosphere_photos_integration';

    private const TOUR_KEY =
        'tour_drafts';

    private const STARTPAGE_KEY =
        'tour_start_pages';

    private const GLOBAL_KEY =
        'global_ui_options';

    public function __construct(
        private IUserConfig $userConfig,
    ) {
    }

    /**
     * Validate the owner without modifying its UID.
     */
    private function validateOwner(
        string $owner
    ): void {

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            str_contains($owner, "\0")
        ) {

            throw new InvalidArgumentException(
                'Invalid configuration owner.'
            );
        }
    }

    /**
     * Only configuration keys belonging to this
     * service's explicit scope are accepted.
     */
    private function validateKey(
        string $key
    ): void {

        if (in_array(
            $key,
            [
                self::TOUR_KEY,
                self::STARTPAGE_KEY,
                self::GLOBAL_KEY,
                'ui_appearance',
                'startpage_design_presets',
            ],
            true
        )) {

            return;
        }

        if (preg_match(
            '/^ppi_vpub_[a-f0-9]{48}$/D',
            $key
        ) === 1) {

            return;
        }

        throw new InvalidArgumentException(
            'Unsupported configuration key.'
        );
    }

    /**
     * Validate the requested resource identifier.
     */
    private function validateResourceId(
        string $id
    ): void {

        if (preg_match(
            '/^[a-f0-9]{24}$/D',
            $id
        ) !== 1) {

            throw new InvalidArgumentException(
                'Invalid resource identifier.'
            );
        }
    }

    /**
     * Map supported resource types to configuration keys.
     */
    private function resourceKey(
        string $type
    ): string {

        return match ($type) {

            'tour' => self::TOUR_KEY,

            'startpage' => self::STARTPAGE_KEY,

            default => throw new InvalidArgumentException(
                'Unsupported resource type.'
            ),
        };
    }

    /** Clear only the selected owner's process-local configuration cache. */
    public function refreshWriteCache(string $owner): void {
        $this->validateOwner($owner);
        $this->userConfig->clearCache($owner);
    }

    /**
     * Read a fresh string configuration value.
     *
     * A missing value returns the supplied default.
     *
     * Existing empty strings and the string "0"
     * are preserved exactly.
     *
     * Unexpected result types and storage failures
     * are not silently replaced with default values.
     */
    public function getString(
        string $owner,
        string $key,
        ?string $default = null
    ): ?string {

        $this->validateOwner($owner);
        $this->validateKey($key);

        $values = $this->userConfig->getValuesByUsers(
            self::APP_ID,
            $key,
            null,
            [$owner]
        );

        foreach ($values as $uid => $value) {

            if ((string)$uid !== $owner) {

                throw new UnexpectedValueException(
                    'Unexpected configuration owner.'
                );
            }
        }

        if (!array_key_exists(
            $owner,
            $values
        )) {

            return $default;
        }

        $value = $values[$owner];

        if (!is_string($value)) {

            throw new UnexpectedValueException(
                'Unexpected configuration value type.'
            );
        }

        return $value;
    }

    /**
     * Read a strictly validated resource list.
     *
     * Returns null if the configuration does not exist.
     * Returns an empty array for an explicitly stored [].
     *
     * Malformed JSON, JSON objects instead of lists,
     * invalid resource records and duplicate IDs
     * are rejected.
     *
     * @throws JsonException
     * @throws UnexpectedValueException
     */
    public function getResourceRecords(
        string $owner,
        string $type
    ): ?array {

        $key = $this->resourceKey($type);

        $raw = $this->getString(
            $owner,
            $key
        );

        if ($raw === null) {

            return null;
        }

        // Decode without associative conversion first.
        //
        // This is necessary because both {} and []
        // otherwise become an empty PHP array.

        $structure = json_decode(
            $raw,
            false,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($structure)) {

            throw new UnexpectedValueException(
                'Resource configuration must be a JSON list.'
            );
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

            throw new UnexpectedValueException(
                'Invalid resource list.'
            );
        }

        $seen = [];

        foreach ($records as $index => $record) {

            if (
                !is_object($structure[$index]) ||
                !is_array($record)
            ) {

                throw new UnexpectedValueException(
                    'Invalid resource record.'
                );
            }

            $id = $record['id'] ?? null;

            if (
                !is_string($id) ||
                $id === '' ||
                strlen($id) > 64 ||
                str_contains($id, "\0")
            ) {

                throw new UnexpectedValueException(
                    'Invalid stored resource identifier.'
                );
            }

            if (isset($seen[$id])) {

                throw new UnexpectedValueException(
                    'Duplicate resource identifier.'
                );
            }

            $seen[$id] = true;
        }

        return $records;
    }

    /**
     * Find a resource in the owner's current configuration.
     *
     * Missing resources return null.
     * Invalid resource lists throw an exception.
     */
    public function findResource(
        string $owner,
        string $type,
        string $id
    ): ?array {

        $this->validateResourceId($id);

        $records = $this->getResourceRecords(
            $owner,
            $type
        );

        if ($records === null) {

            return null;
        }

        foreach ($records as $record) {

            if ($record['id'] === $id) {

                return $record;
            }
        }

        return null;
    }

    /**
     * Read the current global configuration.
     *
     * Missing configuration returns null.
     *
     * This method intentionally does not merge defaults
     * or apply the controller's option normalization.
     *
     * Callers remain responsible for validating the
     * meaning and type of individual option values.
     */
    public function getGlobalOptions(
        string $owner
    ): ?array {

        $raw = $this->getString(
            $owner,
            self::GLOBAL_KEY
        );

        if ($raw === null) {

            return null;
        }

        $structure = json_decode(
            $raw,
            false,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!$structure instanceof \stdClass) {

            throw new UnexpectedValueException(
                'Global configuration must be a JSON object.'
            );
        }

        $options = json_decode(
            $raw,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($options)) {

            throw new UnexpectedValueException(
                'Invalid global configuration.'
            );
        }

        return $options;
    }

    /**
     * Generate the existing per-resource visibility key.
     *
     * This format must remain compatible with visibility
     * preferences already written by TourController.
     */
    public function visibilityKey(
        string $type,
        string $id
    ): string {

        $this->resourceKey($type);
        $this->validateResourceId($id);

        return 'ppi_vpub_' . substr(
            hash(
                'sha256',
                $type . "\0" . $id
            ),
            0,
            48
        );
    }

    /**
     * Read the current individual visibility preference.
     *
     * A missing preference or any value other than the
     * exact string "1" means visibility is disabled.
     *
     * This is not a complete public authorization check.
     * Global settings, resource ownership, share state
     * and password authorization must also be checked.
     */
    public function isPublicVisibilityEnabled(
        string $owner,
        string $type,
        string $id
    ): bool {

        return $this->getString(
            $owner,
            $this->visibilityKey(
                $type,
                $id
            )
        ) === '1';
    }
}
