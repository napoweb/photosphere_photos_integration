<?php

declare(strict_types=1);

namespace OCA\PhotospherePhotosIntegration\Controller;

use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\Attribute\PublicPage;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\AppFramework\Http\JSONResponse;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\AppFramework\Http\StreamResponse;
use OCP\AppFramework\Http\FileDisplayResponse;
use OCP\AppFramework\Http\DataDisplayResponse;
use OCP\Files\IAppData;
use OCP\BackgroundJob\IJobList;
use OCA\PhotospherePhotosIntegration\BackgroundJob\PreparePanoramaJob;
use OCA\PhotospherePhotosIntegration\BackgroundJob\CleanupPanoramaCacheJob;
use OCA\PhotospherePhotosIntegration\Service\PanoramaCache;
use OCP\IPreview;
use OCP\AppFramework\Http\Response;
use OCP\IConfig;
use OCP\ICacheFactory;
use OCP\IRequest;
use OCP\IURLGenerator;
use OCP\IUserSession;
use OCP\ISession;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\Security\Events\ValidatePasswordPolicyEvent;
use OCP\Security\PasswordContext;
use OCP\HintException;
use OCP\Security\Bruteforce\IThrottler;
use OCP\AppFramework\Http\RedirectResponse;
use OCP\Files\IRootFolder;
use OCP\Files\Folder;
use OCP\Files\File;
use OCP\SystemTag\ISystemTagObjectMapper;
use OCP\SystemTag\ISystemTagManager;
use OCP\Util;

/** User-owned tour drafts with isolated, revocable token access for shared tours. */
final class TourController extends Controller {
    private const APP_ID = 'photosphere_photos_integration';
    private const MAX_TOURS = 30;
    private const MAX_IMAGES = 50;
    private const MAX_EXTRA_SHARES = 12;
    private const SHARE_INDEX_PREFIX = 'tourpub_';
    private const PICKER_PANORAMA_ONLY = 'picker_panorama_only';
    private const STARTPAGE_INDEX_PREFIX = 'startpub_';

    public function __construct(
        IRequest $request,
        private IConfig $config,
        private ICacheFactory $cacheFactory,
        private ISystemTagObjectMapper $tagMapper,
        private ISystemTagManager $tagManager,
        private IAppData $appData,
        private IUserSession $userSession,
        private IRootFolder $rootFolder,
        private IURLGenerator $urlGenerator,
        private IPreview $previewManager,
        private ISession $session,
        private IThrottler $throttler,
        private IEventDispatcher $eventDispatcher,
        private PanoramaCache $panoramaCache,
        private IJobList $jobList,
        private \OCA\PhotospherePhotosIntegration\Service\VisitorStatistics $visitorStatistics,
        private \Psr\Log\LoggerInterface $visitorLogger,
        private \OCA\PhotospherePhotosIntegration\Service\FreshUserConfiguration $freshConfiguration,
        private \OCA\PhotospherePhotosIntegration\Service\OwnerSynchronization $ownerSynchronization,
    ) {
        parent::__construct(self::APP_ID, $request);
    }

    /** Queue new and existing tour images without blocking the HTTP request. */
    private function queuePanoramas(string $uid, array $images): void {
        if (!$this->panoramaCache->isEnabled()) { return; }
        // At most one lightweight cleanup job per owner and 24h. It checks
        // only the owner's saved tour images and never scans global previews.
        try {
            $lastCleanup = (int)$this->config->getUserValue($uid, self::APP_ID, 'panorama_cleanup_queued_at', '0');
            if ($lastCleanup <= time() - 86400) {
                $this->jobList->add(CleanupPanoramaCacheJob::class, ['uid' => $uid]);
                $this->config->setUserValue($uid, self::APP_ID, 'panorama_cleanup_queued_at', (string)time());
            }
        } catch (\Throwable $e) { /* Cleanup must never interrupt tours. */ }
        foreach ($images as $item) {
            $id = (int)($item['id'] ?? 0);
            if ($id <= 0) { continue; }
            try {
                // Throttle recurring public visits; background jobs are deduplicated
                // by Nextcloud as well, but avoid spamming the queue on hot links.
                $key = 'pano_queue_' . $id;
                $last = (int)$this->config->getAppValue(self::APP_ID, $key, '0');
                if ($last > time() - 3600) { continue; }
                $this->jobList->add(PreparePanoramaJob::class, ['uid' => $uid, 'fileId' => $id]);
                $this->config->setAppValue(self::APP_ID, $key, (string)time());
            } catch (\Throwable $e) { /* Preview caching must never prevent normal tours. */ }
        }
    }

    private function tourWatermarkAllowed(string $id): bool {
        if ($id === '' || $id === 'none') { return false; }
        $raw = json_decode($this->config->getAppValue(self::APP_ID, 'watermark_tour_allowed', '[]'), true);
        if (!is_array($raw) || !in_array($id, $raw, true)) { return false; }
        if ($id === 'default') {
            return $this->config->getAppValue(self::APP_ID, 'watermark_hide_default', 'no') !== 'yes';
        }
        if ($id !== 'legacy' && !preg_match('/^wm-[a-f0-9]{16}$/D', $id)) { return false; }
        if ($id !== 'legacy') {
            $library = json_decode($this->config->getAppValue(self::APP_ID, 'watermark_library', '{}'), true);
            if (!is_array($library) || !array_key_exists($id, $library)) { return false; }
        }
        try {
            $filename = $id === 'legacy' ? 'watermark.png' : $id . '.png';
            return $this->appData->getFolder('watermark')->fileExists($filename);
        } catch (\Throwable $e) { return false; }
    }

    /** Token-scoped route; no admin preview URL or private app-data path is disclosed. */
    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicWatermark(string $token): DataDisplayResponse {
        $found = $this->authorizedTour($token);
        if ($found === null) { return new DataDisplayResponse('', 404); }
        $display = $found['tour']['display'] ?? [];
        $id = is_array($display) ? (string)($display['watermarkId'] ?? 'none') : 'none';
        if (empty($display['watermarkEnabled']) || !$this->tourWatermarkAllowed($id)) {
            return new DataDisplayResponse('', 404);
        }
        try {
            $image = $id === 'default'
                ? file_get_contents(__DIR__ . '/../../img/watermark-napohd.png')
                : $this->appData->getFolder('watermark')->getFile($id === 'legacy' ? 'watermark.png' : $id . '.png')->getContent();
            if (!is_string($image) || $image === '') { return new DataDisplayResponse('', 404); }
            return new DataDisplayResponse($image, 200, [
                'Content-Type' => 'image/png', 'Cache-Control' => 'no-store, max-age=0',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        } catch (\Throwable $e) { return new DataDisplayResponse('', 404); }
    }

    private function userId(): ?string {
        return $this->userSession->getUser()?->getUID();
    }

    private function records(string $uid): array {
        // PPI FRESH RESOURCE CONFIGURATION V1
        // Missing configuration is normal for new owners.
        // Malformed configuration must never become an empty list.
        return $this->freshConfiguration->getResourceRecords(
            $uid,
            'tour'
        ) ?? [];
    }

    // PPI TOUR WRITE SYNCHRONIZATION V1

    /**
     * Execute a tour write under the owner lock
     * and, when applicable, the existing resource lock.
     *
     * The current resource list must be read inside
     * the protected callback.
     */
    private function withTourWriteLock(
        string $owner,
        ?string $id,
        callable $operation
    ): JSONResponse {

        $headers = [
            'Cache-Control' => 'private, no-store',
        ];

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            str_contains($owner, "\0")
        ) {

            return new JSONResponse([
                'success' => false,
                'error' => 'Anmeldung erforderlich',
            ], 401, $headers);
        }

        if (
            $id !== null &&
            !preg_match('/^[a-f0-9]{24}$/D', $id)
        ) {

            return new JSONResponse([
                'success' => false,
                'error' => 'Tour nicht gefunden',
            ], 404, $headers);
        }

        try {

            if ($id === null) {

                return $this->ownerSynchronization
                    ->withOwnerLock(
                        $owner,
                        $operation
                    );
            }

            return $this->ownerSynchronization
                ->withOwnerAndResourceLock(
                    $owner,
                    'tour',
                    $id,
                    $operation
                );

        } catch (\OCP\Lock\LockedException $e) {

            $response = new JSONResponse([
                'success' => false,
                'busy' => true,
                'error' => 'Die Touren werden gerade bearbeitet. Bitte erneut versuchen.',
            ], 409, $headers);

            $response->addHeader(
                'Retry-After',
                '1'
            );

            return $response;

        } catch (\Throwable $e) {

            try {

                $this->visitorLogger->warning(
                    'Photo Sphere synchronized tour write failed.',
                    ['app' => self::APP_ID]
                );

            } catch (\Throwable $loggingError) {

                // Do not expose internal failures.
            }

            return new JSONResponse([
                'success' => false,
                'error' => 'Die Tour konnte nicht sicher gespeichert werden.',
            ], 503, $headers);
        }
    }

    // END PPI TOUR WRITE SYNCHRONIZATION V1

    private function persist(string $uid, array $tours): void {

        // PPI PROTECTED TOUR PERSISTENCE V1

        $this->ownerSynchronization
            ->assertOwnerLockHeld($uid);

        if ($this->userId() !== $uid) {

            throw new \LogicException(
                'Tour persistence owner mismatch.'
            );
        }

        $encoded = json_encode(
            array_values($tours),
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_THROW_ON_ERROR
        );

        $this->persistAccountValue($uid, 'tour_drafts', $encoded);

        // Verify the stored value independently of
        // the process-local configuration cache.

        $stored = $this->freshConfiguration->getString(
            $uid,
            'tour_drafts'
        );

        if ($stored !== $encoded) {

            throw new \RuntimeException(
                'Tour configuration persistence could not be verified.'
            );
        }
    }

    /** Never include a password hash in a response, even for the tour owner. */
    /* PPI TOUR CONTENT REVISION V4.15DF2 */


    /* PPI PLAYBACK VALIDATION V5C2 */

    private static function playbackInput(mixed $raw): ?array {

        if (!is_string($raw) || strlen($raw)>4096) {
            return null;
        }

        $v=json_decode($raw,true,4);

        if (!is_array($v) || count($v)!==12+(int)array_key_exists("route",$v)+(int)array_key_exists("exits",$v)+(int)array_key_exists("transit",$v)+(int)array_key_exists("hiddenTargets",$v)) {
            return null;
        }

        foreach (
            ['enabled','start','repeat','pause','count','read']
            as $k
        ) {
            if (!is_bool($v[$k] ?? null)) {
                return null;
            }
        }

        $ranges=[
            'angle'=>[90,720,45],
            'time'=>[10,180,5],
            'delay'=>[0,60,5],
            'seconds'=>[1,15,1]
        ];

        foreach ($ranges as $k=>[$a,$b,$step]) {

            $n=$v[$k] ?? null;

            if (
                !is_int($n) ||
                $n<$a ||
                $n>$b ||
                ($n-$a)%$step!==0
            ) {
                return null;
            }
        }

        if (!in_array(
            $v['mode'] ?? null,
            ['both','time','angle','highlights'],
            true
        )) {
            return null;
        }

        if (!in_array(
            $v['order'] ?? null,
            ['overview','route','links'],
            true
        )) {
            return null;
        }

        if (array_key_exists('hiddenTargets',$v) && !is_bool($v['hiddenTargets'])) {
            return null;
        }
        if (array_key_exists('transit',$v)) {
            $pass=json_decode($raw,false,4)->transit ?? null;
            if (!is_array($pass) || count($pass)!==2 || !is_int($pass[0]) ||
                $pass[0]<3 || $pass[0]>30 || !is_bool($pass[1])) return null;
        }
        if (array_key_exists('exits',$v)) {
            $pairs=json_decode($raw,false,4)->exits ?? null;
            if (!is_array($pairs) || count($pairs)>self::MAX_IMAGES) return null;
            $sources=[];
            foreach ($pairs as $pair) {
                if (!is_array($pair) || count($pair)!==2) return null;
                [$a,$b]=$pair;
                if (!is_int($a) || !is_int($b) || $a<1 || $b<1 || $a===$b ||
                    max($a,$b)>9007199254740991 || isset($sources[$a])) return null;
                $sources[$a]=true;
            }
        }
        if (array_key_exists('route',$v)) {
            $ids=$v['route'];
            if (!is_array($ids) || !array_is_list($ids) ||
                count($ids)<2 || count($ids)>self::MAX_IMAGES ||
                !is_array(json_decode($raw,false,4)->route ?? null)) {
                return null;
            }
            $seen=[];
            foreach ($ids as $id) {
                if (!is_int($id) || $id<1 || $id>9007199254740991 || isset($seen[$id])) {
                    return null;
                }
                $seen[$id]=true;
            }
        }

        return $v;
    }

    private static function validExits(array $pairs,array $links): array {
        $allowed=[];
        foreach ($links as $l) $allowed[(int)$l['from']][(int)$l['to']]=true;
        return array_values(array_filter($pairs,static fn($p)=>isset($allowed[$p[0]][$p[1]])));
    }

    private static function routeForImages(array $v, array $images): array {
        return array_values(array_intersect($v['route'] ?? [],array_column($images,'id')));
    }

    /* END PPI PLAYBACK VALIDATION V5C2 */

    private function tourContentRevision(array $tour): string {
        return hash(
            'sha256',
            json_encode([
                'id' => $tour['id'] ?? '',
                'name' => $tour['name'] ?? '',
                'images' => $tour['images'] ?? [],
                'links' => $tour['links'] ?? [],
                'display' => $tour['display'] ?? null,
                ...(isset($tour['playback'])
                    ? ['playback'=>$tour['playback']]
                    : []),
                'nonce' => $tour['contentRevisionNonce'] ?? '',
            ], JSON_THROW_ON_ERROR |
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES)
        );
    }

    private function tourRevisionMatches(
        array $tour,
        mixed $expected
    ): bool {
        return is_string($expected)
            && preg_match('/^[a-f0-9]{64}$/D', $expected) === 1
            && hash_equals(
                $this->tourContentRevision($tour),
                $expected
            );
    }

    /* END PPI TOUR CONTENT REVISION V4.15DF2 */

    private function publicRecord(array $tour): array {
        $tour['contentRevision'] = $this->tourContentRevision($tour);
        unset($tour['contentRevisionNonce']);

        $tour['sharePasswordProtected'] = !empty($tour['sharePasswordHash']);
        $tour['shareExpiryTimezone'] = $this->shareExpiryZone($this->userId() ?? '')->getName();
        unset($tour['sharePasswordHash']);
        if (isset($tour['shareLinks']) && is_array($tour['shareLinks'])) {
            $tour['shareLinks'] = array_map(static function (array $link): array {
                $link['passwordProtected'] = !empty($link['passwordHash']);
                unset($link['passwordHash']);
                return $link;
            }, array_values(array_filter($tour['shareLinks'], 'is_array')));
        }
        return $tour;
    }

    private function unlocked(string $token, array $tour): bool {
        if (empty($tour['sharePasswordHash'])) { return true; }
        $key = 'ppi_tour_unlock_' . hash('sha256', $token);
        $expected = hash('sha256', $token . '|' . $tour['sharePasswordHash']);
        $actual = $this->session->get($key);
        return is_string($actual) && hash_equals($expected, $actual);
    }

    /** A start-page grant is a session capability, never a query parameter or permanent tour unlock.
     * Every use rechecks start-page validity, its password session, the selected tour and
     * the exact live tour-share token (including revocation/expiry via publicTour()).
     */
    private function startPageTourGranted(string $token, array $found): bool {
        if (empty($found['tour']['sharePasswordHash'])) { return false; }
        $grant = $this->session->get('ppi_startpage_tour_grant_' . hash('sha256', $token));
        if (!is_string($grant) || !preg_match('/^[a-f0-9]{48}$/D', $grant)) { return false; }
        $start = $this->findPublicStartPage($grant);
        if ($start === null || $start['owner'] !== $found['owner'] ||
            empty($start['page']['sharePasswordHash']) ||
            !$this->startPageUnlocked($grant, $start['page'])) { return false; }
        $page = $start['page'];
        $mode = $page['tourPasswordMode'] ?? 'keep';
        $tourId = (string)$found['tour']['id'];
        if (!in_array($tourId, $page['tourIds'] ?? [], true) ||
            !($mode === 'all' || ($mode === 'selected' &&
                in_array($tourId, $page['tourPasswordSelected'] ?? [], true)))) { return false; }
        // Do not extend a start-page grant to a different independent share link.
        $ownerTours = $this->records($start['owner']);
        foreach ($ownerTours as $tour) {
            if (($tour['id'] ?? null) !== $tourId) { continue; }
            return $this->startPagePreferredTourToken($start['owner'], $tour, $page) === $token;
        }
        return false;
    }

    /** A start page pins exactly one link per tour; unavailable means unavailable.
     * Legacy pages without a binding use MAIN only, never a secondary fallback.
     * Shared by tile generation and every subsequent start-page session grant.
     */
    private function startPagePreferredTourToken(string $owner, array $tour, array $page): ?string {
        $tourId = (string)($tour['id'] ?? '');
        $binding = $page['tourShareBindings'][$tourId] ?? 'main';
        $candidate = null;
        if ($binding === 'main') {
            $candidate = $tour['publicToken'] ?? null;
        } elseif (is_string($binding) && preg_match('/^share:[a-f0-9]{16}$/D', $binding)) {
            $id = substr($binding, 6);
            foreach ($tour['shareLinks'] ?? [] as $link) {
                if (is_array($link) && ($link['id'] ?? '') === $id) {
                    $candidate = $link['token'] ?? null;
                    break;
                }
            }
        }
        if (!is_string($candidate) || $candidate === '') { return null; }
        $resolved = $this->publicTour($candidate);
        if ($resolved === null || ($resolved['owner'] ?? null) !== $owner ||
            ($resolved['tour']['id'] ?? null) !== $tourId) { return null; }
        return $candidate;
    }

    private function authorizedTour(string $token): ?array {
        $found = $this->publicTour($token);
        if ($found === null || (!$this->unlocked($token, $found['tour']) &&
            !$this->startPageTourGranted($token, $found))) { return null; }
        return $found;
    }

    private function error(string $message, int $status = 400): JSONResponse {
        return new JSONResponse(['success' => false, 'message' => $message], $status);
    }


    /** Private per-user start pages. Public endpoints and access grants are deliberately absent in phase 1. */
    private function startPageRecords(string $uid): array {
        // PPI FRESH RESOURCE CONFIGURATION V1
        return $this->freshConfiguration->getResourceRecords(
            $uid,
            'startpage'
        ) ?? [];
    }

    /** Owner endpoints never include password hashes. */
    private function startPagePublicRecord(array $page): array {
        $page['passwordProtected'] = !empty($page['sharePasswordHash']);
        $page['shareExpiryTimezone'] = $this->shareExpiryZone($this->userId() ?? '')->getName();
        unset($page['sharePasswordHash']);
        // PPI STARTPAGE MULTISHARE V1 2026-11-24: never leak hashes.
        if (isset($page['shareLinks']) && is_array($page['shareLinks'])) {
            $page['shareLinks'] = array_values(array_map(static function (array $link): array {
                $link['passwordProtected'] = !empty($link['passwordHash']);
                unset($link['passwordHash']);
                return $link;
            }, array_filter($page['shareLinks'], 'is_array')));
        }
        return $page;
    }

    private function startPageIndexKey(string $token): string {
        // oc_appconfig.configkey supports at most 64 chars on supported Nextcloud databases.
        // Prefix (9) + truncated SHA-256 (40) matches the established tour share index.
        return self::STARTPAGE_INDEX_PREFIX . substr(hash('sha256', $token), 0, 40);
    }

    /** PPI STARTPAGE MULTISHARE V1 2026-11-24.
     * Resolve only indexed and currently active tokens. Independent shares get their
     * own hash and expiry; neither a revoked share nor another share's session grants access.
     */
    private function findPublicStartPage(string $token): ?array {
        if (!preg_match('/^[a-f0-9]{48}$/D', $token)) { return null; }
        $index = json_decode($this->config->getAppValue(self::APP_ID, $this->startPageIndexKey($token), ''), true);
        if (!is_array($index) || !isset($index['uid'], $index['id']) ||
            !is_string($index['uid']) || !is_string($index['id'])) { return null; }
        foreach ($this->startPageRecords($index['uid']) as $page) {
            if (!hash_equals((string)$page['id'], $index['id'])) { continue; }
            if (isset($page['publicToken']) && is_string($page['publicToken']) &&
                hash_equals($page['publicToken'], $token)) {
                if (!empty($page['shareExpiresOn']) && $this->shareExpiryReached($page['shareExpiresOn'], $index['uid'])) { return null; }
                return ['owner' => $index['uid'], 'page' => $page];
            }
            foreach ($page['shareLinks'] ?? [] as $link) {
                if (!is_array($link) || !isset($link['token']) || !is_string($link['token']) ||
                    !hash_equals($link['token'], $token)) { continue; }
                if (!empty($link['disabled']) || (!empty($link['expiresOn']) && $this->shareExpiryReached($link['expiresOn'], $index['uid']))) { return null; }
                // PPI STARTPAGE PER-LINK POLICY V26.3: no inheritance from main share.
                if (empty($link['passwordHash'])) { unset($page['sharePasswordHash']); }
                else { $page['sharePasswordHash'] = $link['passwordHash']; }
                $page['shareExpiresOn'] = $link['expiresOn'] ?? '';
                $page['tourPasswordMode'] = in_array($link['tourPasswordMode'] ?? 'keep', ['keep','all','selected'], true)
                    ? $link['tourPasswordMode'] ?? 'keep' : 'keep';
                $page['tourPasswordSelected'] = is_array($link['tourPasswordSelected'] ?? null)
                    ? $link['tourPasswordSelected'] : [];
                $page['showPasswordProtectedTours'] = ($link['showPasswordProtectedTours'] ?? true) !== false;
                // A passwordless start page MUST NEVER unlock protected tour links.
                if (empty($page['sharePasswordHash'])) {
                    $page['tourPasswordMode'] = 'keep';
                    $page['tourPasswordSelected'] = [];
                }
                return ['owner' => $index['uid'], 'page' => $page];
            }
            return null;
        }
        return null;
    }

    /* PPI STARTPAGE RETURN NAVIGATION V4.19 */

    private function startPageReturnToken(
        string $tourToken,
        array $found
    ): ?string {
        $origin = $this->request->getParam('ppi_from_startpage', '');

        if (!is_string($origin) ||
            !preg_match('/^[a-f0-9]{48}$/D', $origin)) {
            return null;
        }

        $start = $this->findPublicStartPage($origin);

        if ($start === null ||
            $start['owner'] !== $found['owner'] ||
            !$this->startPageUnlocked($origin, $start['page'])) {
            return null;
        }

        $tourId = (string)$found['tour']['id'];

        if (!in_array(
            $tourId,
            $start['page']['tourIds'] ?? [],
            true
        )) {
            return null;
        }

        foreach ($this->records($start['owner']) as $tour) {
            if (($tour['id'] ?? null) !== $tourId) {
                continue;
            }

            return $this->startPagePreferredTourToken(
                $start['owner'],
                $tour,
                $start['page']
            ) === $tourToken ? $origin : null;
        }

        return null;
    }

    private function withViewerTests(string $url): string {
        if ($url === '' || $this->request->getParam('ppi_preload_debug') !== '1') {
            return $url;
        }
        $url .= (str_contains($url, '?') ? '&' : '?') . 'ppi_preload_debug=1';
        return $url;
    }

    private function withStartPageOrigin(
        string $url,
        ?string $origin
    ): string {
        $url = $this->withViewerTests($url);
        if ($origin === null ||
            !preg_match('/^[a-f0-9]{48}$/D', $origin)) {
            return $url;
        }

        return $url .
            (str_contains($url, '?') ? '&' : '?') .
            'ppi_from_startpage=' .
            rawurlencode($origin);
    }

    private function startPageReturnUrl(
        string $tourToken,
        ?string $origin
    ): string {
        if ($origin === null) {
            return '';
        }

        $pageUrl = $this->urlGenerator->linkToRoute(
            self::APP_ID . '.tour.publicStartPage',
            ['token' => $origin]
        );

        $tourUrl = $this->urlGenerator->linkToRoute(
            self::APP_ID . '.tour.publicView',
            ['token' => $tourToken]
        );

        return $this->withViewerTests($pageUrl) .
            '#ppi-tour-card-' .
            hash('sha256', $tourUrl);
    }

    /* END PPI STARTPAGE RETURN NAVIGATION V4.19 */

    private function startPageUnlocked(string $token, array $page): bool {
        if (empty($page['sharePasswordHash'])) { return true; }
        $actual = $this->session->get('ppi_startpage_unlock_' . hash('sha256', $token));
        $expected = hash('sha256', $token . '|' . $page['sharePasswordHash']);
        return is_string($actual) && hash_equals($actual, $expected);
    }

    // PPI ACCOUNT WRITE SYNCHRONIZATION V1
    private function withAccountWriteLock(
        string $owner,
        ?string $type,
        ?string $id,
        callable $operation
    ): JSONResponse {

        $headers = [
            'Cache-Control' => 'private, no-store',
        ];

        if (
            $owner === '' ||
            strlen($owner) > 64 ||
            str_contains($owner, "\0")
        ) {

            return new JSONResponse([
                'success' => false,
                'error' => 'Anmeldung erforderlich',
            ], 401, $headers);
        }

        if (
            ($type === null) !== ($id === null) ||
            ($type !== null && !in_array($type, ['tour', 'startpage'], true)) ||
            ($id !== null && !preg_match('/^[a-f0-9]{24}$/D', $id))
        ) {

            return new JSONResponse([
                'success' => false,
                'error' => 'Ressource nicht gefunden',
            ], 404, $headers);
        }

        try {

            if ($id === null) {

                return $this->ownerSynchronization
                    ->withOwnerLock(
                        $owner,
                        $operation
                    );
            }

            return $this->ownerSynchronization
                ->withOwnerAndResourceLock(
                    $owner,
                    $type,
                    $id,
                    $operation
                );

        } catch (\OCP\Lock\LockedException $e) {

            $response = new JSONResponse([
                'success' => false,
                'busy' => true,
                'error' => 'Die Einstellungen werden gerade bearbeitet. Bitte erneut versuchen.',
            ], 409, $headers);

            $response->addHeader(
                'Retry-After',
                '1'
            );

            return $response;

        } catch (\Throwable $e) {

            try {

                $this->visitorLogger->warning(
                    'Photo Sphere synchronized account write failed.',
                    ['app' => self::APP_ID]
                );

            } catch (\Throwable $loggingError) {

                // Do not expose internal failures.
            }

            return new JSONResponse([
                'success' => false,
                'error' => 'Die Änderung konnte nicht sicher gespeichert werden.',
            ], 503, $headers);
        }
    }

    private function persistAccountValue(string $uid, string $key, string $value): void {
        $this->ownerSynchronization->assertOwnerLockHeld($uid);
        if ($this->userId() !== $uid) {
            throw new \LogicException('Account persistence owner mismatch.');
        }
        // Validate the key and read its actual current value before writing.
        $current = $this->freshConfiguration->getString($uid, $key);
        if ($current !== $value) {
            $this->freshConfiguration->refreshWriteCache($uid);
            $this->config->setUserValue($uid, self::APP_ID, $key, $value);
        }
        if ($this->freshConfiguration->getString($uid, $key) !== $value) {
            throw new \RuntimeException('Account configuration persistence could not be verified.');
        }
    }

    private function removeAccountValue(string $uid, string $key): void {
        $this->ownerSynchronization->assertOwnerLockHeld($uid);
        if ($this->userId() !== $uid) {
            throw new \LogicException('Account persistence owner mismatch.');
        }
        if ($this->freshConfiguration->getString($uid, $key) !== null) {
            $this->freshConfiguration->refreshWriteCache($uid);
            $this->config->deleteUserValue($uid, self::APP_ID, $key);
        }
        if ($this->freshConfiguration->getString($uid, $key) !== null) {
            throw new \RuntimeException('Account configuration deletion could not be verified.');
        }
    }

    private function persistStartPages(string $uid, array $pages): void {
        $this->persistAccountValue($uid, 'tour_start_pages',
            json_encode(array_values($pages), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    }



    // PPI VISITOR DETAILS V1

    #[NoAdminRequired]
    public function visitorDetails(
        string $type,
        string $id
    ): JSONResponse {

        $headers = [
            'Cache-Control' => 'private, no-store',
        ];

        $uid = $this->userId();

        if ($uid === null) {
            return new JSONResponse([
                'success' => false,
            ], 401, $headers);
        }

        if (
            !in_array($type, ['tour', 'startpage'], true) ||
            !preg_match('/^[a-f0-9]{24}$/D', $id)
        ) {
            return new JSONResponse([
                'success' => false,
            ], 404, $headers);
        }

        return $this->withVisitorResourceLock($uid, $type, $id, function () use ($uid, $type, $id, $headers): JSONResponse {
            try {

                $options = $this->globalOptions($uid);

                $enabled = $type === 'tour'
                    ? $options['visitorTours']
                    : $options['visitorStartPages'];

                if (!$enabled) {
                    return new JSONResponse([
                        'success' => false,
                    ], 404, $headers);
                }

                $records = $type === 'tour'
                    ? $this->records($uid)
                    : $this->startPageRecords($uid);

                $found = false;

                foreach ($records as $record) {
                    if (($record['id'] ?? null) === $id) {
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    return new JSONResponse([
                        'success' => false,
                    ], 404, $headers);
                }

                $days = (string)$this->request->getParam(
                    'days', '7'
                );

                if (!in_array(
                    $days,
                    ['1', '7', '30', '365'],
                    true
                )) {
                    return new JSONResponse([
                        'success' => false,
                    ], 400, $headers);
                }

                $asOf = time();
                $total = $this->visitorStatistics->getTotal(
                    $uid, $type, $id
                );

                $daily = $this->visitorStatistics->getDaily(
                    $uid, $type, $id, (int)$days, $asOf
                );

                $today = 0;
                $todayKey = (int)gmdate('Ymd', $asOf);

                foreach ($daily as $row) {
                    if ($row['day'] === $todayKey) {
                        $today = $row['views'];
                        break;
                    }
                }

                return new JSONResponse([
                    'success' => true,
                    'total' => $total,
                    'today' => $today,
                    'todayKey' => $todayKey,
                    'days' => (int)$days,
                    'daily' => $daily,
                    // The policy cutoff is not proof of actual historical coverage.
                    'retentionPolicyFromKey' => in_array($options['visitorRetention'], ['30', '90', '180', '365'], true)
                        ? (int)gmdate('Ymd', $asOf - (((int)$options['visitorRetention'] - 1) * 86400)) : null,
                    'dailyViews' => array_sum(array_column($daily, 'views')),
                    'dailyRowsAccountForLifetime' => array_sum(array_column($daily, 'views')) === $total,
                    'historicalCoverageTracked' => false,
                ], 200, $headers);

            } catch (\Throwable $e) {

                $this->visitorLogger->warning(
                    'Photo Sphere visitor details read failed.',
                    ['app' => self::APP_ID]
                );

                return new JSONResponse([
                    'success' => false,
                ], 503, $headers);
            }
        });
    }

    // END PPI VISITOR DETAILS V1

    // PPI VISITOR OWNER COUNTERS V1

    /**
     * Attach read-only statistics to authenticated owner lists.
     * Never persist counters inside tour or start-page records.
     */
    private function attachVisitorTotals(
        string $uid,
        string $type,
        array $records
    ): array {

        foreach ($records as &$record) {
            unset($record['visitorTotal']);
        }
        unset($record);

        try {

            if ($this->userId() !== $uid) {
                return $records;
            }

            $options = $this->globalOptions($uid);

            $enabled = match ($type) {
                'tour' => $options['visitorTours'],
                'startpage' => $options['visitorStartPages'],
                default => false,
            };

            if (!$enabled || $records === []) {
                return $records;
            }

            $totals = $this->visitorStatistics->getTotals(
                $uid,
                $type
            );

            foreach ($records as &$record) {
                $id = $record['id'] ?? null;

                if (is_string($id) && $id !== '') {
                    $record['visitorTotal'] =
                        $totals[$id] ?? 0;
                }
            }

            unset($record);

        } catch (\Throwable $e) {

            unset($record);

            foreach ($records as &$record) {
                unset($record['visitorTotal']);
            }
            unset($record);

            $this->visitorLogger->warning(
                'Photo Sphere visitor statistics read failed.',
                ['app' => self::APP_ID]
            );
        }

        return $records;
    }

    // END PPI VISITOR OWNER COUNTERS V1

    #[NoAdminRequired]
    public function listStartPages(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }
        $pages = array_map(
            fn($p) => $this->startPagePublicRecord($p),
            $this->startPageRecords($uid)
        );

        return new JSONResponse([
            'success' => true,
            'pages' => $this->attachVisitorTotals(
                $uid, 'startpage', $pages
            ),
        ], 200, [
            'Cache-Control' => 'private, no-store',
        ]);
    }

    /** Personal, design-only presets. No sharing credentials or tour references. */
    private const PRESET_FIELDS = ['layout', 'designEffect', 'tileColumns', 'headingColor',
        'descriptionColor', 'backgroundColor', 'headerBackgroundColor', 'backgroundFileId'];

    private function startPagePresets(string $uid): array {
        $encoded = $this->freshConfiguration->getString($uid, 'startpage_design_presets', '[]');
        $shape = json_decode($encoded, false, 512, JSON_THROW_ON_ERROR);
        if (!is_array($shape)) {
            throw new \UnexpectedValueException('Invalid preset list.');
        }
        $raw = json_decode($encoded, true, 512, JSON_THROW_ON_ERROR);
        return is_array($raw) ? array_values(array_filter($raw, static fn($p) =>
            is_array($p) && is_string($p['id'] ?? null) && is_string($p['name'] ?? null)
            && is_array($p['design'] ?? null))) : [];
    }

    private function validPresetDesign(mixed $raw, string $uid): ?array {
        if (!is_array($raw)) { return null; }
        $design = [];
        foreach (self::PRESET_FIELDS as $field) {
            if (!array_key_exists($field, $raw)) { return null; }
            $design[$field] = $raw[$field];
        }
        if (!in_array($design['layout'], ['hero','split','gallery'], true)
            || !in_array($design['designEffect'], ['subtle','glass','glossy'], true)
            || !in_array($design['tileColumns'], ['auto','2','3','4','5'], true)) { return null; }
        foreach (['headingColor','descriptionColor','backgroundColor','headerBackgroundColor'] as $color) {
            if (!is_string($design[$color]) || !preg_match('/^#[0-9a-fA-F]{6}$/D', $design[$color])) { return null; }
        }
        $id = filter_var($design['backgroundFileId'], FILTER_VALIDATE_INT);
        if ($id === false || $id < 0 || ($id > 0 && $this->image($uid, $id) === null)) { return null; }
        $design['backgroundFileId'] = $id;
        return $design;
    }

    #[NoAdminRequired]
    public function listStartPagePresets(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }
        return new JSONResponse(['success' => true, 'presets' => $this->startPagePresets($uid)]);
    }

    #[NoAdminRequired]
    public function saveStartPagePreset(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, null, null, function () use ($uid): JSONResponse {
            $name = trim((string)$this->request->getParam('name', ''));
            $id = (string)$this->request->getParam('id', '');
            $raw = (string)$this->request->getParam('design', '');
            if ($name === '' || mb_strlen($name) > 80 || strlen($raw) > 4096) {
                return $this->error('Ungültiger Preset-Name oder zu große Vorlage');
            }
            $design = $this->validPresetDesign(json_decode($raw, true), $uid);
            if ($design === null) { return $this->error('Ungültiges Design oder Hintergrundbild nicht verfügbar', 400); }
            $presets = $this->startPagePresets($uid);
            if ($id !== '') {
                foreach ($presets as &$preset) {
                    if ($preset['id'] !== $id) { continue; }
                    $preset['name'] = $name;
                    $preset['design'] = $design;
                    $preset['modified'] = gmdate('c');
                    $this->persistAccountValue($uid, 'startpage_design_presets', json_encode($presets, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
                    return new JSONResponse(['success' => true, 'preset' => $preset]);
                }
                return $this->error('Preset nicht gefunden', 404);
            }
            if (count($presets) >= 30) { return $this->error('Maximal 30 eigene Presets'); }
            $preset = ['id' => bin2hex(random_bytes(12)), 'name' => $name, 'design' => $design, 'modified' => gmdate('c')];
            $presets[] = $preset;
            $this->persistAccountValue($uid, 'startpage_design_presets', json_encode($presets, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
            return new JSONResponse(['success' => true, 'preset' => $preset]);
        });
    }

    #[NoAdminRequired]
    public function deleteStartPagePreset(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, null, null, function () use ($uid, $id): JSONResponse {
            $presets = $this->startPagePresets($uid);
            $remaining = array_values(array_filter($presets, static fn($preset) => $preset['id'] !== $id));
            if (count($presets) === count($remaining)) { return $this->error('Preset nicht gefunden', 404); }
            $this->persistAccountValue($uid, 'startpage_design_presets', json_encode($remaining, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
            return new JSONResponse(['success' => true]);
        });
    }

    #[NoAdminRequired]
    public function createStartPage(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, null, null, function () use ($uid): JSONResponse {
            $name = trim((string)$this->request->getParam('name', ''));
            if ($name === '' || mb_strlen($name) > 100) { return $this->error('Name: 1 bis 100 Zeichen'); }
            $pages = $this->startPageRecords($uid);
            if (count($pages) >= 30) { return $this->error('Maximal 30 Startseiten pro Benutzer'); }
            $page = ['id' => bin2hex(random_bytes(12)), 'name' => $name,
                'headline' => $name, 'description' => '', 'layout' => 'hero',
                'headingColor' => '#ffffff', 'descriptionColor' => '#ffffff', 'backgroundColor' => '#000000',
                'headerBackgroundColor' => '#000000',
                'designEffect' => 'subtle',
                'backgroundFileId' => 0, 'tileColumns' => 'auto', 'mobileColumns' => '2',
                'tourIds' => [], 'created' => gmdate('c'), 'modified' => gmdate('c')];
            $pages[] = $page;
            $this->persistStartPages($uid, $pages);
            return new JSONResponse(['success' => true, 'page' => $this->startPagePublicRecord($page)]);
        });
    }

    #[NoAdminRequired]
    public function saveStartPage(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, 'startpage', $id, function () use ($uid, $id): JSONResponse {
            $name = trim((string)$this->request->getParam('name', ''));
            $headline = trim((string)$this->request->getParam('headline', ''));
            $description = trim((string)$this->request->getParam('description', ''));
            $layout = (string)$this->request->getParam('layout', 'hero');
            $headingColor = (string)$this->request->getParam('headingColor', '#ffffff');
            $descriptionColor = (string)$this->request->getParam('descriptionColor', '#ffffff');
            $designEffect = (string)$this->request->getParam('designEffect', 'subtle');
            $backgroundColor = (string)$this->request->getParam('backgroundColor', '#000000');
            $headerBackgroundColor = (string)$this->request->getParam('headerBackgroundColor', $backgroundColor);
            $backgroundFileIdRaw = $this->request->getParam('backgroundFileId', '0');
            $backgroundFileId = filter_var($backgroundFileIdRaw, FILTER_VALIDATE_INT);
            $tileColumns = (string)$this->request->getParam('tileColumns', 'auto');
            $mobileColumns = (string)$this->request->getParam('mobileColumns', '1');
            if ($name === '' || mb_strlen($name) > 100 || mb_strlen($headline) > 120 ||
                mb_strlen($description) > 1000 || !in_array($layout, ['hero', 'split', 'gallery'], true) ||
                !preg_match('/^#[0-9a-fA-F]{6}$/D', $headingColor) ||
                !preg_match('/^#[0-9a-fA-F]{6}$/D', $descriptionColor) ||
                !in_array($designEffect, ['subtle', 'glass', 'glossy'], true) ||
                !preg_match('/^#[0-9a-fA-F]{6}$/D', $backgroundColor) ||
                !preg_match('/^#[0-9a-fA-F]{6}$/D', $headerBackgroundColor) ||
                $backgroundFileId === false || $backgroundFileId < 0 ||
                !in_array($tileColumns, ['auto', '2', '3', '4', '5'], true) ||
                !in_array($mobileColumns, ['auto', '1', '2', '3'], true)) {
                return $this->error('Ungültige Startseiten-Einstellungen');
            }
            $requested = json_decode((string)$this->request->getParam('tourIds', '[]'), true);
            $requestedBindings = json_decode((string)$this->request->getParam('tourShareBindings', '{}'), true);
            if (!is_array($requestedBindings) || array_is_list($requestedBindings) && $requestedBindings !== []) {
                return $this->error('Ungültige Freigabelink-Zuordnung');
            }
            if (!is_array($requested) || count($requested) > 30 || !array_is_list($requested)) {
                return $this->error('Ungültige Tour-Auswahl');
            }
            $ownedIds = array_column($this->records($uid), 'id');
            $tourIds = [];
            foreach ($requested as $tourId) {
                if (!is_string($tourId) || !in_array($tourId, $ownedIds, true)) {
                    return $this->error('Mindestens eine Tour ist nicht verfügbar', 403);
                }
                if (!in_array($tourId, $tourIds, true)) { $tourIds[] = $tourId; }
            }
            $bindings = [];
            foreach ($tourIds as $tourId) {
                $binding = $requestedBindings[$tourId] ?? 'main';
                if (!is_string($binding) || ($binding !== 'main' &&
                    !preg_match('/^share:[a-f0-9]{16}$/D', $binding))) {
                    return $this->error('Ungültiger Tour-Freigabelink');
                }
                // Keep an explicitly selected but later revoked link pinned and unavailable.
                $bindings[$tourId] = $binding;
            }
            if ($backgroundFileId > 0 && $this->image($uid, $backgroundFileId) === null) {
                return $this->error('Hintergrundbild nicht verfügbar oder keine Leseberechtigung', 403);
            }
            $pages = $this->startPageRecords($uid);
            foreach ($pages as &$page) {
                if ($page['id'] !== $id) { continue; }
                $page['name'] = $name;
                $page['headline'] = $headline;
                $page['description'] = $description;
                $page['layout'] = $layout;
                $page['headingColor'] = $headingColor;
                $page['descriptionColor'] = $descriptionColor;
                $page['designEffect'] = $designEffect;
                $page['backgroundColor'] = $backgroundColor;
                $page['headerBackgroundColor'] = $headerBackgroundColor;
                $page['backgroundFileId'] = $backgroundFileId;
                $page['tileColumns'] = $tileColumns;
                $page['mobileColumns'] = $mobileColumns;
                $page['tourIds'] = $tourIds;
                $page['tourShareBindings'] = $bindings;
                $page['modified'] = gmdate('c');
                $this->persistStartPages($uid, $pages);
                return new JSONResponse(['success' => true, 'page' => $this->startPagePublicRecord($page)]);
            }
            unset($page);
            return $this->error('Startseite nicht gefunden', 404);
        });
    }

    #[NoAdminRequired]
    public function duplicateStartPage(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, 'startpage', $id, function () use ($uid, $id): JSONResponse {
            $pages = $this->startPageRecords($uid);
            if (count($pages) >= 30) { return $this->error('Maximal 30 Startseiten pro Benutzer'); }
            foreach ($pages as $page) {
                if ($page['id'] !== $id) { continue; }
                $copy = $page;
                $copy['id'] = bin2hex(random_bytes(12));
                $copy['name'] = mb_substr($page['name'], 0, 92) . ' (Kopie)';
                $copy['created'] = gmdate('c');
                $copy['modified'] = gmdate('c');
                // Deliberately exclude any future access tokens, passwords and public state.
                unset($copy['publicToken'], $copy['sharePasswordHash'], $copy['passwordProtected'], $copy['shareLinks'], $copy['shareExpiresOn']);
                $copy['tourPasswordMode'] = 'keep';
                $copy['tourPasswordSelected'] = [];
                $pages[] = $copy;
                $this->persistStartPages($uid, $pages);
                return new JSONResponse(['success' => true, 'page' => $this->startPagePublicRecord($copy)]);
            }
            return $this->error('Startseite nicht gefunden', 404);
        });
    }

    #[NoAdminRequired]
    public function deleteStartPage(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock(
            $uid,
            'startpage',
            $id,
            function () use ($uid, $id): JSONResponse {
            $pages = $this->startPageRecords($uid);
            $remaining = array_values(array_filter($pages, static fn($page) => $page['id'] !== $id));
            if (count($remaining) === count($pages)) { return $this->error('Startseite nicht gefunden', 404); }
            foreach ($pages as $oldPage) {
                if ($oldPage['id'] === $id) {
                    if (!empty($oldPage['publicToken'])) {
                        $this->config->deleteAppValue(self::APP_ID, $this->startPageIndexKey($oldPage['publicToken']));
                    }
                    foreach ($oldPage['shareLinks'] ?? [] as $link) {
                        if (is_array($link) && !empty($link['token'])) {
                            $this->config->deleteAppValue(self::APP_ID, $this->startPageIndexKey($link['token']));
                        }
                    }
                }
            }
            $this->persistStartPages($uid, $remaining);
            // PPI VISITOR RESOURCE CLEANUP HOOK V1
            $this->cleanupDeletedVisitorResource($uid, 'startpage', $id);

            return new JSONResponse(['success' => true]);
            }
        );
    }


    /**
     * Owner-controlled public start-page share.
     * Every included tour continues to require its own existing valid public link.
     */
    #[NoAdminRequired]
    public function shareStartPage(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, 'startpage', $id, function () use ($uid, $id): JSONResponse {
            $enabled = (string)$this->request->getParam('enabled', '0') === '1';
            $expiry = $this->request->getParam('expiresOn', '');
            if (!is_string($expiry) || ($expiry !== '' &&
                (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $expiry) ||
                 !($date = \DateTimeImmutable::createFromFormat('!Y-m-d', $expiry, new \DateTimeZone('UTC'))) ||
                 $date->format('Y-m-d') !== $expiry || $this->shareExpiryReached($expiry, $uid)))) {
                return $this->error('Ungültiges Ablaufdatum');
            }
            $password = $this->request->getParam('password', '');
            $passwordAction = (string)$this->request->getParam('passwordAction', '');
            if (!is_string($password) || strlen($password) > 512 || !in_array($passwordAction, ['', 'remove'], true)) {
                return $this->error('Ungültige Passwort-Aktion');
            }
            if ($enabled && $password !== '' && ($error = $this->validateSharePassword($password)) !== null) {
                return $error;
            }
            $modeRaw = $this->request->getParam('tourPasswordMode', null);
            if ($modeRaw !== null && (!is_string($modeRaw) ||
                !in_array($modeRaw, ['keep', 'all', 'selected'], true))) {
                return $this->error('Ungültige Tour-Passwortregel');
            }
            $selectedRaw = $this->request->getParam('tourPasswordSelected', null);
            $selected = null;
            if ($selectedRaw !== null) {
                $selected = is_string($selectedRaw) ? json_decode($selectedRaw, true) : $selectedRaw;
                if (!is_array($selected) || !array_is_list($selected) || count($selected) > 30 ||
                    count($selected) !== count(array_unique(array_filter($selected, 'is_string'))) ||
                    count(array_filter($selected, 'is_string')) !== count($selected)) {
                    return $this->error('Ungültige Tour-Auswahl für die Passwortregel');
                }
            }
            // PPI PROTECTED TOUR TILE VISIBILITY 2026-11-24
            $showProtectedRaw = $this->request->getParam('showPasswordProtectedTours', null);
            if ($showProtectedRaw !== null && !in_array($showProtectedRaw, ['0', '1', 0, 1, false, true], true)) {
                return $this->error('Ungültige Sichtbarkeitseinstellung');
            }
            $pages = $this->startPageRecords($uid);
            foreach ($pages as &$page) {
                if ($page['id'] !== $id) { continue; }
                $effectiveMode = $modeRaw ?? ($page['tourPasswordMode'] ?? 'keep');
                $effectiveSelected = $selected ?? ($page['tourPasswordSelected'] ?? []);
                if (!is_array($effectiveSelected) || !is_array($page['tourIds'] ?? null)) {
                    return $this->error('Ungültige Tour-Konfiguration');
                }
                foreach ($effectiveSelected as $tourId) {
                    if (!in_array($tourId, $page['tourIds'], true)) {
                        return $this->error('Nur eingebundene Touren dürfen ausgewählt werden');
                    }
                }
                $willHavePassword = $enabled && $passwordAction !== 'remove' &&
                    ($password !== '' || !empty($page['sharePasswordHash']));
                if ($enabled && $effectiveMode !== 'keep' && !$willHavePassword) {
                    return $this->error('Zum Freischalten von Touren muss die Startseite passwortgeschützt sein');
                }
                $oldToken = $page['publicToken'] ?? null;
                if (!$enabled) {
                    unset($page['publicToken']);
                    if (is_string($oldToken)) {
                        $this->config->deleteAppValue(self::APP_ID, $this->startPageIndexKey($oldToken));
                    }
                } else {
                    if (empty($page['publicToken'])) {
                        $page['publicToken'] = bin2hex(random_bytes(24));
                    }
                    if ($passwordAction === 'remove') { unset($page['sharePasswordHash']); }
                    elseif ($password !== '') { $page['sharePasswordHash'] = password_hash($password, PASSWORD_DEFAULT); }
                    if ($expiry === '') { unset($page['shareExpiresOn']); }
                    else { $page['shareExpiresOn'] = $expiry; }
                    $this->config->setAppValue(self::APP_ID, $this->startPageIndexKey($page['publicToken']),
                        json_encode(['uid' => $uid, 'id' => $id]));
                }
                if ($showProtectedRaw !== null) {
                    $page['showPasswordProtectedTours'] = (string)$showProtectedRaw === '1';
                }
                if ($enabled) {
                    $page['tourPasswordMode'] = $effectiveMode;
                    $page['tourPasswordSelected'] = $effectiveMode === 'selected' ? $effectiveSelected : [];
                } elseif (empty($page['shareLinks'])) {
                    $page['tourPasswordMode'] = 'keep';
                    $page['tourPasswordSelected'] = [];
                } // Keep policies when secondary links remain active.
                $page['modified'] = gmdate('c');
                $this->persistStartPages($uid, $pages);
                return new JSONResponse(['success' => true, 'page' => $this->startPagePublicRecord($page)]);
            }
            unset($page);
            return $this->error('Startseite nicht gefunden', 404);
        });
    }

    /** PPI STARTPAGE MULTISHARE V1 2026-11-24 – rotate main link only. */
    #[NoAdminRequired]
    public function rotateStartPageToken(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, 'startpage', $id, function () use ($uid, $id): JSONResponse {
            $pages = $this->startPageRecords($uid);
            foreach ($pages as &$page) {
                if ($page['id'] !== $id) { continue; }
                if (empty($page['publicToken'])) { return $this->error('Hauptlink ist nicht aktiv', 409); }
                $old = $page['publicToken'];
                $new = bin2hex(random_bytes(24));
                $page['publicToken'] = $new;
                $page['modified'] = gmdate('c');
                // Store new index and record before revoking old index; no recycled tokens.
                $this->config->setAppValue(self::APP_ID, $this->startPageIndexKey($new), json_encode(['uid'=>$uid,'id'=>$id]));
                $this->persistStartPages($uid, $pages);
                $this->config->deleteAppValue(self::APP_ID, $this->startPageIndexKey($old));
                return new JSONResponse(['success'=>true,'page'=>$this->startPagePublicRecord($page)]);
            }
            return $this->error('Startseite nicht gefunden', 404);
        });
    }

    /** Secondary start-page shares are independent of main-link activation. */
    #[NoAdminRequired]
    public function createStartPageShareLink(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, 'startpage', $id, function () use ($uid, $id): JSONResponse {
            $name = trim((string)$this->request->getParam('name', ''));
            $expiry = $this->validateShareExpiry($this->request->getParam('expiresOn', ''));
            $password = $this->request->getParam('password', '');
            if ($name === '' || mb_strlen($name) > 60 || $expiry === null || !is_string($password)) {
                return $this->error('Ungültige Bezeichnung, Ablaufdatum oder Passwort');
            }
            if ($password !== '' && ($error = $this->validateSharePassword($password)) !== null) { return $error; }
            $pages = $this->startPageRecords($uid);
            foreach ($pages as &$page) {
                if ($page['id'] !== $id) { continue; }
                $links = $page['shareLinks'] ?? [];
                if (!is_array($links) || count($links) >= 12) { return $this->error('Maximal 12 zusätzliche Links pro Startseite'); }
                $token = bin2hex(random_bytes(24));
                $link = ['id'=>bin2hex(random_bytes(8)), 'token'=>$token, 'name'=>$name,
                    'expiresOn'=>$expiry, 'created'=>gmdate('c'),
                    'tourPasswordMode'=>'keep', 'tourPasswordSelected'=>[],
                    'showPasswordProtectedTours'=>true];
                if ($password !== '') { $link['passwordHash'] = password_hash($password, PASSWORD_DEFAULT); }
                $links[] = $link;
                $page['shareLinks'] = $links;
                $page['modified'] = gmdate('c');
                $this->config->setAppValue(self::APP_ID, $this->startPageIndexKey($token), json_encode(['uid'=>$uid,'id'=>$id]));
                $this->persistStartPages($uid, $pages);
                return new JSONResponse(['success'=>true,'page'=>$this->startPagePublicRecord($page)]);
            }
            return $this->error('Startseite nicht gefunden', 404);
        });
    }

    #[NoAdminRequired]
    public function updateStartPageShareLink(string $id, string $linkId): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, 'startpage', $id, function () use ($uid, $id, $linkId): JSONResponse {
            $action = (string)$this->request->getParam('action', '');
            if (!in_array($action, ['settings','password','removePassword','disable','enable','revoke','rotate','tourPolicy'], true)) {
                return $this->error('Ungültige Aktion');
            }
            $name = null; $expiry = null; $password = null;
            if ($action === 'settings') {
                $name = trim((string)$this->request->getParam('name',''));
                $expiry = $this->validateShareExpiry($this->request->getParam('expiresOn',''));
                if ($name === '' || mb_strlen($name) > 60 || $expiry === null) { return $this->error('Ungültige Link-Einstellungen'); }
            }
            if ($action === 'password') {
                $password = $this->request->getParam('password','');
                if (!is_string($password)) { return $this->error('Ungültiges Passwort'); }
                if (($error = $this->validateSharePassword($password)) !== null) { return $error; }
            }
            $mode = null; $selected = []; $showProtected = true;
            if ($action === 'tourPolicy') {
                $mode = (string)$this->request->getParam('tourPasswordMode', 'keep');
                $selectedRaw = json_decode((string)$this->request->getParam('tourPasswordSelected', '[]'), true);
                $visibility = (string)$this->request->getParam('showPasswordProtectedTours', '1');
                if (!in_array($mode, ['keep','all','selected'], true) || !is_array($selectedRaw) ||
                    !array_is_list($selectedRaw) || count($selectedRaw) > 30 ||
                    !in_array($visibility, ['0','1'], true)) {
                    return $this->error('Ungültige Passwortregel für diesen Startseitenlink');
                }
                $selected = $selectedRaw;
                $showProtected = $visibility === '1';
            }
            $pages = $this->startPageRecords($uid);
            foreach ($pages as &$page) {
                if ($page['id'] !== $id) { continue; }
                foreach ($page['shareLinks'] ?? [] as $i => $link) {
                    if (!is_array($link) || ($link['id'] ?? '') !== $linkId) { continue; }
                    if ($action === 'enable' && !empty($link['expiresOn']) && $this->shareExpiryReached($link['expiresOn'], $uid)) {
                        return $this->error('Vor dem Aktivieren das Ablaufdatum anpassen');
                    }
                    if ($action === 'tourPolicy') {
                        if ($mode !== 'keep' && empty($link['passwordHash'])) {
                            return $this->error('Zum Freischalten von Touren benötigt dieser Startseitenlink ein eigenes Passwort');
                        }
                        $allowed = $page['tourIds'] ?? [];
                        $selected = array_values(array_unique($selected));
                        foreach ($selected as $tourId) {
                            if (!is_string($tourId) || !in_array($tourId, $allowed, true)) {
                                return $this->error('Nur eingebundene Touren können freigeschaltet werden');
                            }
                        }
                        if ($mode !== 'selected') { $selected = []; }
                    }
                    $oldToken = (string)$link['token'];
                    if ($action === 'revoke') {
                        array_splice($page['shareLinks'], $i, 1);
                    } else {
                        if ($action === 'settings') { $link['name']=$name; $link['expiresOn']=$expiry; }
                        if ($action === 'password') { $link['passwordHash']=password_hash($password, PASSWORD_DEFAULT); }
                        if ($action === 'removePassword') {
                            unset($link['passwordHash']);
                            // Fail closed: never retain a bypass policy on a passwordless link.
                            $link['tourPasswordMode']='keep';
                            $link['tourPasswordSelected']=[];
                        }
                        if ($action === 'tourPolicy') {
                            $link['tourPasswordMode']=$mode;
                            $link['tourPasswordSelected']=$selected;
                            $link['showPasswordProtectedTours']=$showProtected;
                        }
                        if ($action === 'disable') { $link['disabled']=true; }
                        if ($action === 'enable') { unset($link['disabled']); }
                        if ($action === 'rotate') {
                            $link['token']=bin2hex(random_bytes(24));
                            $this->config->setAppValue(self::APP_ID, $this->startPageIndexKey($link['token']), json_encode(['uid'=>$uid,'id'=>$id]));
                        }
                        $page['shareLinks'][$i] = $link;
                    }
                    $page['modified'] = gmdate('c');
                    $this->persistStartPages($uid, $pages);
                    if ($action === 'revoke' || $action === 'rotate') {
                        $this->config->deleteAppValue(self::APP_ID, $this->startPageIndexKey($oldToken));
                    }
                    return new JSONResponse(['success'=>true,'page'=>$this->startPagePublicRecord($page)]);
                }
                return $this->error('Freigabelink nicht gefunden', 404);
            }
            return $this->error('Startseite nicht gefunden', 404);
        });
    }

    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicStartPageUnlock(string $token): Response {
        $path = $this->withViewerTests($this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicStartPage', ['token' => $token]));
        $found = $this->findPublicStartPage($token);
        if ($found === null || empty($found['page']['sharePasswordHash'])) {
            return new RedirectResponse($path, 303);
        }
        $ip = $this->request->getRemoteAddress();
        $action = 'photosphere_startpage_password';
        $this->throttler->sleepDelayOrThrowOnMax($ip, $action);
        $password = $this->request->getParam('password', '');
        $key = 'ppi_startpage_unlock_' . hash('sha256', $token);
        if (is_string($password) && strlen($password) <= 512 &&
            password_verify($password, $found['page']['sharePasswordHash'])) {
            $this->session->set($key, hash('sha256', $token . '|' . $found['page']['sharePasswordHash']));
            $this->session->remove('ppi_startpage_error_' . hash('sha256', $token));
        } else {
            $this->throttler->registerAttempt($action, $ip);
            $this->session->set('ppi_startpage_error_' . hash('sha256', $token), true);
        }
        return new RedirectResponse($path, 303);
    }

    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicStartPageBackground(string $token): Response {
        $found = $this->findPublicStartPage($token);
        if ($found === null || !$this->startPageUnlocked($token, $found['page'])) {
            return $this->error('Bild nicht verfügbar', 404);
        }
        $id = (int)($found['page']['backgroundFileId'] ?? 0);
        if ($id <= 0) { return $this->error('Bild nicht verfügbar', 404); }
        try {
            $home = $this->rootFolder->getUserFolder($found['owner']);
            foreach ($home->getById($id) as $file) {
                if (!$file instanceof File || !$file->isReadable() || $file->getMimetype() !== 'image/jpeg') { continue; }
                if (!is_string($home->getRelativePath($file->getPath()))) { continue; }
                $preview = $this->previewManager->getPreview($file, 1600, 900, true);
                $response = new FileDisplayResponse($preview, 200, ['Content-Type' => $preview->getMimeType()]);
                $response->addHeader('Cache-Control', 'private, no-store');
                $response->addHeader('X-Content-Type-Options', 'nosniff');
                return $response;
            }
        } catch (\Throwable $e) { /* No original-image fallback and no internal paths exposed. */ }
        return $this->error('Bild nicht verfügbar', 404);
    }

    /** Resolve the start page's configured background for a social cover derivative. */
    private function socialStartPageImageFile(array $found): ?File {
        $id = (int)($found['page']['backgroundFileId'] ?? 0);
        if ($id <= 0) { return null; }
        try {
            $home = $this->rootFolder->getUserFolder($found['owner']);
            foreach ($home->getById($id) as $node) {
                if ($node instanceof File && $node->isReadable() && $node->getMimetype() === 'image/jpeg' &&
                    is_string($home->getRelativePath($node->getPath()))) { return $node; }
            }
        } catch (\Throwable $e) { /* Do not expose paths. */ }
        return null;
    }

    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicStartPageSocialCover(string $token): Response {
        $found = $this->findPublicStartPage($token);
        if ($found === null || !$this->showsSocialCover(
            $this->globalOptions($found['owner'])['socialPreview'],
            !empty($found['page']['sharePasswordHash']),
        )) {
            return $this->error('Vorschau nicht verfügbar', 404);
        }
        $file = $this->socialStartPageImageFile($found);
        if ($file === null) { return $this->error('Vorschau nicht verfügbar', 404); }
        try {
            $preview = $this->previewManager->getPreview($file, 1200, 630, true);
            $response = new FileDisplayResponse($preview, 200, ['Content-Type'=>$preview->getMimeType()]);
            $response->addHeader('Cache-Control', 'public, max-age=300');
            $response->addHeader('X-Content-Type-Options', 'nosniff');
            return $response;
        } catch (\Throwable $e) { return $this->error('Vorschau nicht verfügbar', 404); }
    }

    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicStartPage(string $token): Response {
        $found = $this->findPublicStartPage($token);
        if ($found === null) {
            $response = new TemplateResponse(self::APP_ID, 'startpage-public', ['invalid' => true], 'guest');
            $response->setStatus(404);
            $response->addHeader('Cache-Control', 'no-store');
            return $response;
        }
        $page = $found['page'];
        $mode = $this->globalOptions($found['owner'])['socialPreview'];
        if ($mode !== 'off') {
            $protected = !empty($page['sharePasswordHash']);
            $hideMetadata = $protected && $mode !== 'cover_protected';
            $imageUrl = $this->urlGenerator->getAbsoluteURL(
                $this->urlGenerator->imagePath(self::APP_ID, 'social-tour-neutral.png')
            );
            $title = $hideMetadata ? 'Passwortgeschützte 360°-Startseite' : mb_substr(trim((string)(($page['headline'] ?? '') ?: ($page['name'] ?? '360°-Startseite'))), 0, 100);
            $desc = $hideMetadata ? 'Diese 360°-Startseite ist mit einem Passwort geschützt.' : mb_substr(trim(preg_replace('/\s+/u', ' ', (string)($page['description'] ?? '')) ?? ''), 0, 250);
            if ($desc === '') { $desc = 'Entdecke diese interaktive 360°-Startseite.'; }
            if ($this->showsSocialCover($mode, $protected) && $this->socialStartPageImageFile($found) !== null) {
                $imageUrl = $this->urlGenerator->getAbsoluteURL(
                    $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicStartPageSocialCover', ['token'=>$token])
                );
            }
            $this->socialTags($title, $desc, $imageUrl, $this->urlGenerator->getAbsoluteURL(
                $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicStartPage', ['token'=>$token])
            ));
        }
        if (!$this->startPageUnlocked($token, $found['page'])) {
            $errorKey = 'ppi_startpage_error_' . hash('sha256', $token);
            $badPassword = (bool)$this->session->get($errorKey);
            $this->session->remove($errorKey);
            $response = new TemplateResponse(self::APP_ID, 'startpage-public', [
                'passwordRequired' => true,
                'passwordError' => $badPassword,
                'unlockUrl' => $this->withViewerTests($this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicStartPageUnlock', ['token' => $token])),
            ], 'guest');
            $response->addHeader('Cache-Control', 'no-store');
            return $response;
        }
        $page = $found['page'];
        $availableTours = [];
        foreach ($this->records($found['owner']) as $tour) {
            if (!in_array($tour['id'], $page['tourIds'] ?? [], true)) { continue; }
            $tourToken = $this->startPagePreferredTourToken($found['owner'], $tour, $page);
            // No fallback: a revoked, disabled, expired or deleted pinned link hides this tour.
            if ($tourToken !== null) {
                $resolved = $this->publicTour($tourToken);
                if ($resolved === null || $resolved['owner'] !== $found['owner'] ||
                    $resolved['tour']['id'] !== $tour['id']) { continue; }
                $tourData = $resolved['tour'];
                $imageId = (int)($tourData['display']['startImageId'] ?? 0);
                $ids = array_values(array_filter(array_map(static fn($v) => (int)($v['id'] ?? 0), $tourData['images'] ?? [])));
                if (!in_array($imageId, $ids, true)) { $imageId = (int)($ids[0] ?? 0); }
                $locked = !empty($tourData['sharePasswordHash']);
                $mode = $page['tourPasswordMode'] ?? 'keep';
                if ($locked && !empty($page['sharePasswordHash']) &&
                    ($mode === 'all' || ($mode === 'selected' &&
                        in_array($tour['id'], $page['tourPasswordSelected'] ?? [], true)))) {
                    // This grant is bound to this browser session and exact tour token.
                    // Authorization on every subsequent tour/image request revalidates it.
                    $this->session->set('ppi_startpage_tour_grant_' . hash('sha256', $tourToken), $token);
                }
                $pageGranted = $locked && $this->startPageTourGranted($tourToken, $resolved);
                // PPI PROTECTED TOUR TILE VISIBILITY 2026-11-24
                // Filter only tile visibility; individual tour authorization is unchanged.
                if ($locked && !$pageGranted && ($page['showPasswordProtectedTours'] ?? true) === false) {
                    continue;
                }
                $availableTours[$tour['id']] = [
                    'name' => mb_substr((string)$tour['name'], 0, 100),
                    'description' => mb_substr(trim(preg_replace('/\s+/u', ' ', (string)($tourData['display']['introText'] ?? '')) ?? ''), 0, 135),
                    'url' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicView', ['token' => $tourToken]),
                    'navigationUrl' => $this->withStartPageOrigin(
                        $this->urlGenerator->linkToRoute(
                            self::APP_ID . '.tour.publicView',
                            ['token' => $tourToken]
                        ),
                        $token
                    ),
                    'image' => (!$locked || $pageGranted) && $imageId > 0 && $this->image($found['owner'], $imageId) !== null
                        ? $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicThumbnail',
                            ['token' => $tourToken, 'fileId' => $imageId]) : '',
                    'locked' => $locked && !$pageGranted,
                ];
            }
        }
        $ordered = [];
        foreach ($page['tourIds'] ?? [] as $tourId) {
            if (isset($availableTours[$tourId])) { $ordered[] = $availableTours[$tourId]; }
        }
        Util::addScript(self::APP_ID, 'visitor-statistics');

        $response = new TemplateResponse(self::APP_ID, 'startpage-public', [
            // PPI PUBLIC STARTPAGE TOTALS RESPONSE V1
            'visitorTotals' => $this->publicStartPageVisitorTotals($token, $found),

            'page' => $page, 'tours' => $ordered,
            'viewerDebug' => $this->request->getParam('ppi_preload_debug') === '1',
            'visitorUrl' => $this->visitorViewUrl(
                $found['owner'], 'startpage', $token
            ),
            'backgroundUrl' => (int)($page['backgroundFileId'] ?? 0) > 0
                ? $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicStartPageBackground', ['token' => $token]) : '',
        ], 'guest');
        $response->addHeader('Cache-Control', 'no-store');
        return $response;
    }

    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function index(): TemplateResponse {
        Util::addScript(self::APP_ID, 'tour-sphere');
        Util::addScript(self::APP_ID, 'tour-editor');
        Util::addScript(self::APP_ID, 'global-settings');
        return new TemplateResponse(self::APP_ID, 'tours', [
            'globalSettingsUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.globalSettings'),
            'startPagesUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.listStartPages'),
            'apiUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.listTours'),
            'pickerPreferencesUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.savePickerPreferences'),
            'pickerPanoramaOnly' => ($this->userId() !== null && $this->config->getUserValue($this->userId(), self::APP_ID, self::PICKER_PANORAMA_ONLY, '0') === '1'),
            'filesUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.browse'),
            'pickerTagsUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.listPickerTags'),
            'imageUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.imageBytes'),
            'watermarkLibraryUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.watermark.tourLibrary'),
            'watermarkThumbnailUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.watermark.tourThumbnail'),
        ]);
    }

    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function listTours(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }
        $tours = $this->records($uid);
        foreach ($tours as $tour) { $this->queuePanoramas($uid, $tour['images'] ?? []); }
        $records = array_map(
            fn($tour) => $this->publicRecord($tour),
            $tours
        );

        return new JSONResponse([
            'success' => true,
            'tours' => $this->attachVisitorTotals(
                $uid, 'tour', $records
            ),
        ], 200, [
            'Cache-Control' => 'private, no-store',
        ]);
    }

    #[NoAdminRequired]
    public function create(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withTourWriteLock(
            $uid,
            null,
            function () use ($uid): JSONResponse {
                $name = trim((string)$this->request->getParam('name', ''));
                if ($name === '' || mb_strlen($name) > 100) { return $this->error('Tourname: 1 bis 100 Zeichen'); }
                $tours = $this->records($uid);
                if (count($tours) >= self::MAX_TOURS) { return $this->error('Maximal 30 Touren pro Benutzer'); }
                $tour = ['id' => bin2hex(random_bytes(12)), 'name' => $name, 'images' => [], 'links' => [],
                    'created' => gmdate('c'), 'modified' => gmdate('c')];
                // New tours inherit the global display default.
                // Existing private tours remain private.

                $visibilityKey = $this->visitorVisibilityKey(
                    'tour', $tour['id']
                );

                $this->persistAccountValue(
                    $uid,
                    $visibilityKey,
                    'inherit'
                );

                // PPI DEFAULT HIGHLIGHT DESIGN V40

                $tour['display'] = array_merge(
                    $tour['display'] ?? [],
                    [
                        'highlightStyle' => 'anchored',
                        'svgPinColor' => '#FFFFFF',
                    ]
                );

                // END PPI DEFAULT HIGHLIGHT DESIGN V40

                $tours[] = $tour;
                $this->persist($uid, $tours);
                return new JSONResponse(['success' => true, 'tour' => $this->publicRecord($tour)]);
            }
        );
    }

    /** Resolve a selected file inside the *current user's* accessible file tree. */
    private function image(string $uid, int $fileId): ?array {
        if ($fileId <= 0) { return null; }
        try {
            $home = $this->rootFolder->getUserFolder($uid);
            $matches = $home->getById($fileId);
            foreach ($matches as $node) {
                if (!$node instanceof File || $node->getMimetype() !== 'image/jpeg' || !$node->isReadable()) { continue; }
                $relative = $home->getRelativePath($node->getPath());
                if (!is_string($relative)) { continue; }
                return ['id' => $fileId, 'name' => $node->getName(), 'path' => $relative];
            }
        } catch (\Throwable $e) { /* Never leak filesystem paths or permission information. */ }
        return null;
    }

    // Keep an MP3 selection bound to one revision of an owner's file.
    private function musicKey(string $uid, Folder $home, File $file): ?string {
        if (!$file->isReadable() || !$file->isShareable() ||
            $file->getOwner()?->getUID() !== $uid ||
            !is_string($home->getRelativePath($file->getPath())) ||
            strtolower($file->getExtension()) !== 'mp3' ||
            !in_array($file->getMimeType(), ['audio/mpeg','audio/mp3'], true) ||
            $file->getSize() <= 0 || $file->getSize() > 25 * 1024 * 1024 ||
            !$file->getEtag()) {
            return null;
        }
        return 'nc:' . $file->getId() . ':' . hash('sha256', $uid . ':' . $file->getEtag());
    }

    private function musicFile(string $uid, string $key): ?File {
        if (!preg_match('/^nc:([1-9][0-9]{0,18}):[a-f0-9]{64}$/D', $key, $matches)) return null;
        try {
            $home = $this->rootFolder->getUserFolder($uid);
            foreach ($home->getById((int)$matches[1]) as $file) {
                if ($file instanceof File && $this->musicKey($uid, $home, $file) === $key) return $file;
            }
        } catch (\Throwable) {}
        return null;
    }

    private function musicFolder(string $uid, Folder $home, Folder $folder): JSONResponse {
        $entries = [];
        foreach ($folder->getDirectoryListing() as $node) {
            if (!$node->isReadable()) continue;
            if ($node instanceof Folder) {
                $entries[] = ['name'=>$node->getName(), 'id'=>(string)$node->getId()];
            } elseif ($node instanceof File && strtolower($node->getExtension()) === 'mp3') {
                $key = $this->musicKey($uid, $home, $node);
                if ($key !== null) $entries[] = ['name'=>$node->getName(), 'key'=>$key];
            }
        }
        usort($entries, static fn($a,$b) => (isset($a['key']) <=> isset($b['key'])) ?: strnatcasecmp($a['name'], $b['name']));
        return new JSONResponse(['success'=>true,'folder'=>$folder === $home ? 'Meine Dateien' : $folder->getName(),'entries'=>$entries],
            200, ['Cache-Control'=>'private, no-store']);
    }

    private function musicResponse(string $uid, string $key): Response {
        try {
            $file = $this->musicFile($uid, $key);
            if ($file === null) return $this->error('MP3 nicht verfügbar',404);
            $size = $file->getSize();
            $range = trim((string)$this->request->getHeader('Range'));
            $start = 0;
            $end = $size - 1;
            if ($range !== '') {
                if (!preg_match('/^bytes=([0-9]{0,18})-([0-9]{0,18})$/D', $range, $m) || ($m[1] === '' && $m[2] === '')) {
                    return new JSONResponse([],416,['Content-Range'=>'bytes */'.$size]);
                }
                if ($m[1] === '') $start = max(0, $size - (int)$m[2]);
                else {
                    $start = (int)$m[1];
                    if ($m[2] !== '') $end = min($end,(int)$m[2]);
                }
                if ($start > $end) return new JSONResponse([],416,['Content-Range'=>'bytes */'.$size]);
            }
            $stream = $file->fopen('r');
            if (!is_resource($stream)) return $this->error('MP3 nicht verfügbar',404);
            if ($start && fseek($stream,$start) !== 0) {
                fclose($stream);
                return $this->error('Position nicht verfügbar',416);
            }
            $length = $end - $start + 1;
            if ($end < $size-1) {
                $part = fopen('php://temp/maxmemory:1048576','w+b');
                $written = stream_copy_to_stream($stream,$part,$length);
                fclose($stream);
                if ($written !== $length) { fclose($part); return $this->error('MP3 nicht verfügbar',404); }
                rewind($part);
                $stream = $part;
            }
            $response = new StreamResponse($stream);
            if ($range !== '') {
                $response->setStatus(206);
                $response->addHeader('Content-Range',"bytes $start-$end/$size");
            }
            $response->addHeader('Content-Length',(string)$length);
            $response->addHeader('Accept-Ranges','bytes');
            $response->addHeader('Content-Type','audio/mpeg');
            $response->addHeader('X-Content-Type-Options','nosniff');
            $response->addHeader('Cache-Control','private, no-store');
            return $response;
        } catch (\Throwable) {return $this->error('MP3 nicht verfügbar',404);}
    }

    /** The editor fetches JPEG bytes only for files currently readable by the signed-in user.
     * No public endpoint or filesystem path is exposed. */
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function imageBytes(): Response {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }
        $music = $this->request->getParam('psMusic', null);
        if (is_string($music)) return $this->musicResponse($uid, $music);
        $raw = $this->request->getParam('fileId', '');
        $id = filter_var($raw, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) { return $this->error('Ungültige Datei-ID'); }
        try {
            $home = $this->rootFolder->getUserFolder($uid);
            foreach ($home->getById($id) as $node) {
                if (!$node instanceof File || !$node->isReadable() || $node->getMimetype() !== 'image/jpeg') { continue; }
                if (!is_string($home->getRelativePath($node->getPath()))) { continue; }
                $stream = $node->fopen('r');
                if (!is_resource($stream)) { break; }
                $response = new StreamResponse($stream);
                $response->addHeader('Content-Type', 'image/jpeg');
                $response->addHeader('Cache-Control', 'private, no-store');
                $response->addHeader('X-Content-Type-Options', 'nosniff');
                return $response;
            }
        } catch (\Throwable $e) { /* Conceal internal paths and permissions. */ }
        return $this->error('Panorama nicht verfügbar oder keine Leseberechtigung', 404);
    }


    /** Persist the panorama-only checkbox for the signed-in user across devices. */
    #[NoAdminRequired]
    public function savePickerPreferences(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }
        $raw = (string)$this->request->getParam('panoramaOnly', '');
        if ($raw !== '0' && $raw !== '1') { return $this->error('Ungültige Filtereinstellung'); }
        $this->config->setUserValue($uid, self::APP_ID, self::PICKER_PANORAMA_ONLY, $raw);
        return new JSONResponse(['success' => true, 'panoramaOnly' => $raw === '1']);
    }

    /** Read only the bounded beginning of a JPEG. Do not decode large panorama image data.
     * Strict GPano metadata detection: image ratio alone must never qualify. */
    private function hasPanoramaXmp(File $file): bool {
        $stream = null;
        try {
            $stream = $file->fopen('r');
            if (!is_resource($stream)) { return false; }
            // XMP normally lives in JPEG APP1 near the file header.
            $head = '';
            $remaining = 768 * 1024;
            while ($remaining > 0 && !feof($stream)) {
                $chunk = fread($stream, min(32768, $remaining));
                if ($chunk === false || $chunk === '') { break; }
                $head .= $chunk;
                $remaining -= strlen($chunk);
            }
            // Require the Adobe XMP header as well as a recognized GPano field.
            if (strpos($head, 'http://ns.adobe.com/xap/1.0/') === false) { return false; }
            return (bool)preg_match(
                '~(?:\bGPano:ProjectionType\s*=\s*["\x27]equirectangular["\x27]|<GPano:ProjectionType>\s*equirectangular\s*</GPano:ProjectionType>)~i',
                $head
            );
        } catch (\Throwable $e) {
            return false;
        } finally {
            if (is_resource($stream)) { fclose($stream); }
        }
    }

    private function isPanoramaFile(File $file): bool {
        try {
            $cache = $this->cacheFactory->createDistributed(self::APP_ID . '_pano_xmp');
            $key = hash('sha256', (string)$file->getId() . ':' . (string)$file->getMtime()
                . ':' . (string)$file->getSize() . ':' . (string)$file->getEtag());
            $cached = $cache->get($key);
            if ($cached === 'yes') { return true; }
            if ($cached === 'no') { return false; }
            $recognized = $this->hasPanoramaXmp($file);
            $cache->set($key, $recognized ? 'yes' : 'no', 30 * 86400);
            return $recognized;
        } catch (\Throwable $e) {
            // A cache failure must not expose ordinary JPEGs as verified panoramas.
            return $this->hasPanoramaXmp($file);
        }
    }


    /**
     * Match Nextcloud system tags for visible, readable JPEG files in this folder.
     * Batch file/tag relations; resolve each unique tag once with current-user
     * visibility enforcement. Only the matching file IDs leave this method.
     */
    private function matchingTaggedFileIds(array $listing, string $query, int $limit, bool $skipFilenameMatches): array {
        if ($query === '' || $limit <= 0) { return []; }
        $ids = [];
        foreach ($listing as $node) {
            if (count($ids) >= $limit) { break; }
            if (!$node instanceof File || !$node->isReadable()
                || $node->getMimetype() !== 'image/jpeg'
                || ($skipFilenameMatches && mb_stripos($node->getName(), $query) !== false)) { continue; }
            $ids[] = (string)$node->getId();
        }
        if (!$ids) { return []; }

        $mappings = [];
        try {
            foreach (array_chunk($ids, 200) as $chunk) {
                foreach ($this->tagMapper->getTagIdsForObjects($chunk, 'files') as $fileId => $tagIds) {
                    $mappings[(string)$fileId] = $tagIds;
                }
            }
        } catch (\Throwable $e) {
            // Tag subsystem problems must not break the original filename search.
            return [];
        }

        $user = $this->userSession->getUser();
        if ($user === null) { return []; }
        $tagsMatchingQuery = [];
        $matches = [];
        foreach ($mappings as $fileId => $tagIds) {
            foreach ($tagIds as $tagId) {
                $tagId = (string)$tagId;
                if (!array_key_exists($tagId, $tagsMatchingQuery)) {
                    $tagsMatchingQuery[$tagId] = false;
                    try {
                        $tags = $this->tagManager->getTagsByIds([$tagId], $user);
                        foreach ($tags as $tag) {
                            if (mb_stripos($tag->getName(), $query) !== false) {
                                $tagsMatchingQuery[$tagId] = true;
                                break;
                            }
                        }
                    } catch (\Throwable $e) {
                        // Missing or invisible tags are never returned as matches.
                    }
                }
                if ($tagsMatchingQuery[$tagId]) {
                    $matches[$fileId] = true;
                    break;
                }
            }
        }
        return $matches;
    }

    /** Available collaborative Nextcloud system tags, filtered for the signed-in user. */
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function listPickerTags(): JSONResponse {
        $user = $this->userSession->getUser();
        if ($user === null) { return $this->error('Anmeldung erforderlich', 401); }
        try {
            $visible = [];
            foreach ($this->tagManager->getAllTags(true) as $tag) {
                if (!$this->tagManager->canUserSeeTag($tag, $user)) { continue; }
                $visible[] = ['id' => (string)$tag->getId(), 'name' => $tag->getName()];
            }
            usort($visible, static fn(array $a, array $b): int => strnatcasecmp($a['name'], $b['name']));
            return new JSONResponse(['success' => true, 'tags' => $visible]);
        } catch (\Throwable $e) {
            return $this->error('Nextcloud-Tags konnten nicht geladen werden.', 500);
        }
    }

    /** Exact tag-ID matching, limited to readable JPEGs in the current user's folder. */
    private function matchingSelectedTagFileIds(array $listing, string $selectedTagId, int $limit): array {
        if ($limit <= 0) { return []; }
        $ids = [];
        foreach ($listing as $node) {
            if (count($ids) >= $limit) { break; }
            if ($node instanceof File && $node->isReadable() && $node->getMimetype() === 'image/jpeg') {
                $ids[] = (string)$node->getId();
            }
        }
        $matches = [];
        try {
            foreach (array_chunk($ids, 200) as $chunk) {
                foreach ($this->tagMapper->getTagIdsForObjects($chunk, 'files') as $fileId => $tagIds) {
                    if (in_array($selectedTagId, array_map('strval', $tagIds), true)) {
                        $matches[(string)$fileId] = true;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Fail closed: do not expose files when tag relations could not be checked.
            return [];
        }
        return $matches;
    }

    /** List a folder by Nextcloud file ID, using the current user's own mount tree. */
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function browse(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }
        $rawId = $this->request->getParam('folderId', '0');
        $folderId = filter_var($rawId, FILTER_VALIDATE_INT);
        if ($folderId === false || $folderId < 0) { return $this->error('Ungültige Ordner-ID'); }
        try {
            $home = $this->rootFolder->getUserFolder($uid);
            $folder = $home;
            if ($folderId !== 0) {
                $folder = null;
                foreach ($home->getById($folderId) as $candidate) {
                    if ($candidate instanceof Folder && $candidate->isReadable()) {
                        $relative = $home->getRelativePath($candidate->getPath());
                        if (is_string($relative)) { $folder = $candidate; break; }
                    }
                }
                if ($folder === null) { return $this->error('Ordner nicht verfügbar oder nicht freigegeben', 404); }
            }

            if ($this->request->getParam('psMusic') === '1') {
                return $this->musicFolder($uid, $home, $folder);
            }
            $query = trim((string)$this->request->getParam('q', ''));
            $searchMode = (string)$this->request->getParam('searchMode', 'name');
            if (!in_array($searchMode, ['name', 'tags'], true)) { $searchMode = 'name'; }
            if (mb_strlen($query) > 120) { return $this->error('Suchbegriff ist zu lang'); }
            // Exact tag selection is independent from the optional text search.
            $selectedTagId = $searchMode === 'tags' ? trim((string)$this->request->getParam('tagId', '')) : '';
            if ($selectedTagId !== '' && (!ctype_digit($selectedTagId) || strlen($selectedTagId) > 18 || (int)$selectedTagId <= 0)) {
                return $this->error('Ungültiges Schlagwort');
            }
            if ($selectedTagId !== '') {
                // Never allow a guessed tag id to bypass user/group visibility.
                $user = $this->userSession->getUser();
                try {
                    $tags = $user !== null ? $this->tagManager->getTagsByIds([$selectedTagId], $user) : [];
                    $tag = reset($tags);
                    if ($tag === false || !$this->tagManager->canUserSeeTag($tag, $user)) {
                        return $this->error('Schlagwort nicht verfügbar', 404);
                    }
                } catch (\Throwable $e) { return $this->error('Schlagwort nicht verfügbar', 404); }
            }
            $recursive = (string)$this->request->getParam('recursive', '0') === '1';
            $sort = (string)$this->request->getParam('sort', 'name_asc');
            if (!in_array($sort, ['name_asc', 'name_desc', 'newest', 'oldest', 'size_desc'], true)) {
                $sort = 'name_asc';
            }
            $date = (string)$this->request->getParam('date', 'any');
            $size = (string)$this->request->getParam('size', 'any');
            $panoramaOnly = (string)$this->request->getParam('panoramaOnly', '0') === '1';
            if (!in_array($date, ['any', '30d', 'year'], true)) { $date = 'any'; }
            if (!in_array($size, ['any', 'lt20', 'gt20', 'gt30', 'gt40', 'gt50'], true)) { $size = 'any'; }
            $threshold = $date === '30d' ? time() - 30 * 86400
                : ($date === 'year' ? strtotime(gmdate('Y') . '-01-01 00:00:00 UTC') : 0);
            $mb20 = 20 * 1024 * 1024;
            $mb30 = 30 * 1024 * 1024;
            $mb40 = 40 * 1024 * 1024;
            $mb50 = 50 * 1024 * 1024;
            $folders = [];
            $images = [];
            $pending = [$folder];
            $visited = [];
            $scanned = 0;
            $truncated = false;
            $nonPanoramasExcluded = 0;
            $totalPanoramas = 0;
            $filteredPanoramas = 0;
            // Count recognized panoramas before applying search/date/size conditions.
            // Bound recursive traversal to keep large/external mounts responsive.
            // Only list readable nodes from the signed-in user's accessible tree.
            while ($pending !== [] && $scanned < 3000) {
                $current = array_shift($pending);
                $currentId = $current->getId();
                if (isset($visited[$currentId])) { continue; }
                $visited[$currentId] = true;
                try { $listing = $current->getDirectoryListing(); }
                catch (\Throwable $e) { continue; }
                $tagMatches = $searchMode === 'name' ? []
                    : $this->matchingTaggedFileIds($listing, $query, max(0, 3000 - $scanned), false);
                $selectedTagMatches = $selectedTagId !== ''
                    ? $this->matchingSelectedTagFileIds($listing, $selectedTagId, max(0, 3000 - $scanned)) : [];
                foreach ($listing as $node) {
                    if (++$scanned > 3000) { $truncated = true; break 2; }
                    if (!$node->isReadable()) { continue; }
                    $isFolder = $node instanceof Folder;
                    $isImage = $node instanceof File && $node->getMimetype() === 'image/jpeg';
                    if (!$isFolder && !$isImage) { continue; }
                    $relative = $home->getRelativePath($node->getPath());
                    if (!is_string($relative)) { continue; }
                    if ($isFolder) {
                        if ($currentId === $folder->getId()) {
                            $folders[] = ['id' => $node->getId(), 'name' => $node->getName(),
                                'path' => '/' . ltrim($relative, '/'), 'type' => 'folder'];
                        }
                        if ($recursive) { $pending[] = $node; }
                        continue;
                    }
                    $isPanorama = $this->isPanoramaFile($node);
                    if ($isPanorama) { ++$totalPanoramas; }
                    if ($selectedTagId !== '' && !isset($selectedTagMatches[(string)$node->getId()])) { continue; }
                    if ($query !== '') {
                        $nameMatch = $searchMode === 'name' && mb_stripos($node->getName(), $query) !== false;
                        $tagMatch = $searchMode === 'tags' && isset($tagMatches[(string)$node->getId()]);
                        if (!$nameMatch && !$tagMatch) { continue; }
                    }
                    $mtime = (int)$node->getMtime();
                    $bytes = (int)$node->getSize();
                    if ($threshold > 0 && $mtime < $threshold) { continue; }
                    if ($size === 'lt20' && $bytes >= $mb20) { continue; }
                    if ($size === 'gt20' && $bytes <= $mb20) { continue; }
                    if ($size === 'gt30' && $bytes <= $mb30) { continue; }
                    if ($size === 'gt40' && $bytes <= $mb40) { continue; }
                    if ($size === 'gt50' && $bytes <= $mb50) { continue; }
                    if ($isPanorama) { ++$filteredPanoramas; }
                    if ($panoramaOnly && !$isPanorama) {
                        ++$nonPanoramasExcluded;
                        continue;
                    }
                    $images[] = ['id' => $node->getId(), 'name' => $node->getName(),
                        'path' => '/' . ltrim($relative, '/'), 'type' => 'image',
                        'isPanorama' => $isPanorama,
                        'mtime' => $mtime, 'size' => $bytes];
                }
                if (!$recursive) { break; }
            }
            if ($pending !== []) { $truncated = true; }
            usort($folders, fn($a, $b) => strnatcasecmp($a['name'], $b['name']));
            usort($images, static function ($a, $b) use ($sort): int {
                $name = strnatcasecmp($a['name'], $b['name']);
                return match ($sort) {
                    'name_desc' => -$name,
                    'newest' => ($b['mtime'] <=> $a['mtime']) ?: $name,
                    'oldest' => ($a['mtime'] <=> $b['mtime']) ?: $name,
                    'size_desc' => ($b['size'] <=> $a['size']) ?: $name,
                    default => $name,
                };
            });
            if (count($images) > 400) { $truncated = true; }
            $items = array_merge($folders, array_slice($images, 0, 400));
            $relativeFolder = $home->getRelativePath($folder->getPath());
            $path = '/' . ltrim((string)$relativeFolder, '/');
            $parentId = 0;
            if ($folderId !== 0) {
                $parentPath = trim(dirname('/' . ltrim((string)$relativeFolder, '/')), '/');
                if ($parentPath !== '' && $parentPath !== '.') {
                    $parent = $home->get($parentPath);
                    if ($parent instanceof Folder) { $parentId = $parent->getId(); }
                }
            }
            return new JSONResponse(['success' => true, 'path' => $path, 'folderId' => $folder->getId(),
                'parentId' => $parentId, 'isRoot' => $folder->getId() === $home->getId(), 'items' => $items, 'truncated' => $truncated,
                'panoramaOnly' => $panoramaOnly, 'nonPanoramasExcluded' => $nonPanoramasExcluded,
                'totalPanoramas' => $totalPanoramas, 'filteredPanoramas' => $filteredPanoramas,
                'searchMode' => $searchMode, 'tagId' => $selectedTagId]);
        } catch (\Throwable $e) {
            // Fail closed: never expose server paths or exception details to the browser.
            return $this->error('Ordner konnten nicht geladen werden. Bitte Nextcloud-Protokoll prüfen.', 500);
        }
    }

    /** Opaque token lookup; never accept an owner or file path from the public caller. */
    private function shareIndexKey(string $token): string {
        return self::SHARE_INDEX_PREFIX . substr(hash('sha256', $token), 0, 40);
    }

    private function publicTour(string $token): ?array {
        if (!preg_match('/^(?:[a-f0-9]{48}|[a-z0-9][a-z0-9-]{4,62}[a-z0-9])$/D', $token)) { return null; }
        $entry = json_decode($this->config->getAppValue(self::APP_ID, $this->shareIndexKey($token), ''), true);
        if (!is_array($entry) || !isset($entry['uid'], $entry['id'])
            || !is_string($entry['uid']) || !is_string($entry['id'])) { return null; }
        foreach ($this->records($entry['uid']) as $tour) {
            if (!hash_equals((string)$entry['id'], (string)$tour['id'])) { continue; }
            // Existing single links are preserved for backward compatibility.
            if (isset($tour['publicToken']) && is_string($tour['publicToken'])
                && hash_equals($tour['publicToken'], $token)) {
                $expiry = $tour['shareExpiresOn'] ?? null;
                if (is_string($expiry) && $expiry !== '' && $this->shareExpiryReached($expiry, $entry['uid'])) { return null; }
                return ['owner' => $entry['uid'], 'tour' => $tour];
            }
            // Per-link credentials must never inherit the legacy link's password or expiry.
            foreach ($tour['shareLinks'] ?? [] as $link) {
                if (!is_array($link) || !isset($link['token']) || !is_string($link['token'])
                    || !hash_equals($link['token'], $token) || !empty($link['disabled'])) { continue; }
                $expiry = $link['expiresOn'] ?? null;
                if (is_string($expiry) && $expiry !== '' && $this->shareExpiryReached($expiry, $entry['uid'])) { return null; }
                $selected = $tour;
                $selected['publicToken'] = $link['token'];
                $selected['sharePasswordHash'] = $link['passwordHash'] ?? null;
                $selected['shareExpiresOn'] = $link['expiresOn'] ?? null;
                return ['owner' => $entry['uid'], 'tour' => $selected];
            }
        }
        return null;
    }

    #[NoAdminRequired]
    public function share(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withTourWriteLock(
            $uid,
            $id,
            function () use ($uid, $id): JSONResponse {
                $enabled = (string)$this->request->getParam('enabled', '') === '1';
                // An absent expiry parameter leaves existing settings untouched.
                $expiryRequest = $this->request->getParam('expiresOn', null);
                $expiry = null;
                if ($expiryRequest !== null) {
                    if (!is_string($expiryRequest) || ($expiryRequest !== '' &&
                        (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $expiryRequest) ||
                        !($date = \DateTimeImmutable::createFromFormat('!Y-m-d', $expiryRequest, new \DateTimeZone('UTC'))) ||
                        $date->format('Y-m-d') !== $expiryRequest || $this->shareExpiryReached($expiryRequest, $uid)))) {
                        return $this->error('Ungültiges Ablaufdatum (heute oder später erforderlich)');
                    }
                    $expiry = $expiryRequest;
                }
                $rotate = (string)$this->request->getParam('rotate', '0') === '1';
                // A requested custom token is explicit: never silently overwrite someone else's share.
                // Existing 48-hex tokens remain valid and unmodified until the owner changes them.
                $customRequest = $this->request->getParam('customToken', null);
                $customToken = null;
                if ($customRequest !== null) {
                    if (!$enabled || $rotate || !is_string($customRequest)) {
                        return $this->error('Token-Aktion ungültig');
                    }
                    $customToken = strtolower(trim($customRequest));
                    if (!preg_match('/^[a-z0-9][a-z0-9-]{4,62}[a-z0-9]$/D', $customToken)) {
                        return $this->error('Wunsch-Token: 6 bis 64 Zeichen, nur a-z, 0-9 und Bindestriche; Anfang und Ende ohne Bindestrich');
                    }
                    $existingIndex = $this->config->getAppValue(self::APP_ID, $this->shareIndexKey($customToken), '');
                    if ($existingIndex !== '') {
                        $existing = json_decode($existingIndex, true);
                        if (!is_array($existing) || ($existing['uid'] ?? null) !== $uid || ($existing['id'] ?? null) !== $id) {
                            return $this->error('Dieser Wunsch-Token ist bereits vergeben. Bitte einen anderen wählen.', 409);
                        }
                    }
                }
                $tours = $this->records($uid);
                foreach ($tours as &$tour) {
                    if ($tour['id'] !== $id) { continue; }
                    if ($enabled) {
                        if (empty($tour['images']) || !is_array($tour['images'])) {
                            return $this->error('Bitte zunächst mindestens ein Panorama zur Tour hinzufügen und speichern');
                        }
                        foreach ($tour['images'] as $item) {
                            if (!isset($item['id']) || !$this->image($uid, (int)$item['id'])) {
                                return $this->error('Mindestens ein Panorama ist nicht mehr zugänglich', 403);
                            }
                        }
                        // Set new mapping only for the token belonging to this user's tour.
                        $priorToken = isset($tour['publicToken']) && is_string($tour['publicToken']) ? $tour['publicToken'] : null;
                        if ($customToken !== null) {
                            $tour['publicToken'] = $customToken;
                        } elseif ($rotate || !$priorToken) {
                            $tour['publicToken'] = bin2hex(random_bytes(24));
                        }
                        if ($expiryRequest !== null) {
                            if ($expiry === null) { unset($tour['shareExpiresOn']); }
                            else { $tour['shareExpiresOn'] = $expiry; }
                        }
                        $token = $tour['publicToken'];
                        $this->config->setAppValue(self::APP_ID, $this->shareIndexKey($token),
                            json_encode(['uid' => $uid, 'id' => $id]));
                        if ($priorToken !== null && $priorToken !== $token) {
                            $this->config->deleteAppValue(self::APP_ID, $this->shareIndexKey($priorToken));
                        }
                    } else {
                        if (!empty($tour['publicToken'])) {
                            $this->config->deleteAppValue(self::APP_ID, $this->shareIndexKey($tour['publicToken']));
                        }
                        unset($tour['publicToken']);
                    }
                    $tour['modified'] = gmdate('c');
                    $this->persist($uid, $tours);
                    // Use Nextcloud's registered app route, compatible with all standard deployments.
                    // Root-level /t/{token} routes are restricted to core-whitelisted apps in NC 35.
                    $url = isset($tour['publicToken'])
                        ? $this->urlGenerator->linkToRouteAbsolute('photosphere_photos_integration.tour.publicview', ['token' => $tour['publicToken']])
                        : null;
                    return new JSONResponse(['success' => true, 'tour' => $this->publicRecord($tour), 'url' => $url]);
                }
                return $this->error('Tour nicht gefunden', 404);
            }
        );
    }

    /** Enforce the same sharing password policy for every independent link. */
    private function validateSharePassword(string $password): ?JSONResponse {
        if ($password === '' || mb_strlen($password) > 128) {
            return $this->error('Passwort muss 1 bis 128 Zeichen enthalten');
        }
        try {
            $this->eventDispatcher->dispatchTyped(new ValidatePasswordPolicyEvent($password, PasswordContext::SHARING));
        } catch (HintException $e) {
            return $this->error($e->getHint() ?: 'Passwort entspricht nicht den Nextcloud-Freigaberichtlinien');
        } catch (\Throwable $e) {
            return $this->error('Passwortrichtlinie konnte nicht geprüft werden', 500);
        }
        return null;
    }

    /** Expiry means 00:00 at the start of the chosen date in the owner's timezone.
     * Core user preference and Nextcloud default_timezone are used; never visitor timezone.
     */
    private function shareExpiryZone(string $owner): \DateTimeZone {
        $personal = $owner !== '' ? $this->config->getUserValue($owner, 'core', 'timezone', '') : '';
        $default = $this->config->getSystemValueString('default_timezone', 'UTC');
        foreach ([$personal, $default, 'UTC'] as $zoneName) {
            if (!is_string($zoneName) || $zoneName === '') { continue; }
            try { return new \DateTimeZone($zoneName); }
            catch (\Throwable $e) { /* Nextcloud fallback */ }
        }
        return new \DateTimeZone('UTC');
    }

    private function shareExpiryReached(string $expiry, string $owner): bool {
        if ($expiry === '') { return false; }
        $zone = $this->shareExpiryZone($owner);
        $midnight = \DateTimeImmutable::createFromFormat('!Y-m-d', $expiry, $zone);
        // Invalid stored expiry must never grant public access.
        if ($midnight === false || $midnight->format('Y-m-d') !== $expiry) { return true; }
        return new \DateTimeImmutable('now', $zone) >= $midnight;
    }

    private function validateShareExpiry(mixed $raw): ?string {
        if (!is_string($raw) || $raw === '') { return $raw === '' ? '' : null; }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $raw, new \DateTimeZone('UTC'));
        return ($date && $date->format('Y-m-d') === $raw && !$this->shareExpiryReached($raw, $this->userId() ?? '')) ? $raw : null;
    }

    /** Additional links are stored inside the user's tour; only this owner can manage them. */
    #[NoAdminRequired]
    public function createShareLink(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withTourWriteLock(
            $uid,
            $id,
            function () use ($uid, $id): JSONResponse {
                $name = trim((string)$this->request->getParam('name', ''));
                if ($name === '' || mb_strlen($name) > 60) { return $this->error('Bezeichnung: 1 bis 60 Zeichen'); }
                $expiry = $this->validateShareExpiry($this->request->getParam('expiresOn', ''));
                if ($expiry === null) { return $this->error('Ungültiges Ablaufdatum'); }
                $password = $this->request->getParam('password', '');
                if (!is_string($password)) { return $this->error('Ungültiges Passwort'); }
                if ($password !== '' && ($error = $this->validateSharePassword($password)) !== null) { return $error; }
                $tours = $this->records($uid);
                foreach ($tours as &$tour) {
                    if ($tour['id'] !== $id) { continue; }
                    if (empty($tour['images']) || !is_array($tour['images'])) { return $this->error('Bitte zuerst Panoramen hinzufügen'); }
                    foreach ($tour['images'] as $item) {
                        if (empty($item['id']) || $this->image($uid, (int)$item['id']) === null) {
                            return $this->error('Mindestens ein Panorama ist nicht mehr zugänglich', 403);
                        }
                    }
                    $links = $tour['shareLinks'] ?? [];
                    if (!is_array($links) || count($links) >= self::MAX_EXTRA_SHARES) {
                        return $this->error('Maximal 12 zusätzliche Links pro Tour');
                    }
                    $token = bin2hex(random_bytes(24));
                    $link = ['id' => bin2hex(random_bytes(8)), 'token' => $token, 'name' => $name,
                        'created' => gmdate('c'), 'expiresOn' => $expiry];
                    if ($password !== '') { $link['passwordHash'] = password_hash($password, PASSWORD_DEFAULT); }
                    $links[] = $link;
                    $tour['shareLinks'] = $links;
                    $tour['modified'] = gmdate('c');
                    $this->persist($uid, $tours);
                    $this->config->setAppValue(self::APP_ID, $this->shareIndexKey($token), json_encode(['uid' => $uid, 'id' => $id]));
                    return new JSONResponse(['success' => true, 'tour' => $this->publicRecord($tour)]);
                }
                return $this->error('Tour nicht gefunden', 404);
            }
        );
    }

    /** Update one link without changing any of the tour's other public links. */
    #[NoAdminRequired]
    public function updateShareLink(string $id, string $linkId): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withTourWriteLock(
            $uid,
            $id,
            function () use ($uid, $id, $linkId): JSONResponse {
                $action = (string)$this->request->getParam('action', '');
                if (!in_array($action, ['settings', 'password', 'removePassword', 'disable', 'enable', 'revoke', 'rotate'], true)) {
                    return $this->error('Ungültige Aktion');
                }
                $expiry = null;
                $name = null;
                $password = null;
                if ($action === 'settings') {
                    $name = trim((string)$this->request->getParam('name', ''));
                    $expiry = $this->validateShareExpiry($this->request->getParam('expiresOn', ''));
                    if ($name === '' || mb_strlen($name) > 60 || $expiry === null) {
                        return $this->error('Ungültige Bezeichnung oder Ablaufdatum');
                    }
                }
                if ($action === 'password') {
                    $password = $this->request->getParam('password', '');
                    if (!is_string($password)) { return $this->error('Ungültiges Passwort'); }
                    if (($error = $this->validateSharePassword($password)) !== null) { return $error; }
                }
                $tours = $this->records($uid);
                foreach ($tours as &$tour) {
                    if ($tour['id'] !== $id) { continue; }
                    if (!isset($tour['shareLinks']) || !is_array($tour['shareLinks'])) { return $this->error('Freigabelink nicht gefunden', 404); }
                    foreach ($tour['shareLinks'] as $i => &$link) {
                        if (!is_array($link) || ($link['id'] ?? '') !== $linkId) { continue; }
                        if ($action === 'revoke') {
                            $token = (string)$link['token'];
                            unset($tour['shareLinks'][$i]);
                            $tour['shareLinks'] = array_values($tour['shareLinks']);
                            $this->persist($uid, $tours);
                            $this->config->deleteAppValue(self::APP_ID, $this->shareIndexKey($token));
                        } else {
                            if ($action === 'settings') { $link['name'] = $name; $link['expiresOn'] = $expiry; }
                            if ($action === 'password') { $link['passwordHash'] = password_hash($password, PASSWORD_DEFAULT); }
                            if ($action === 'removePassword') { unset($link['passwordHash']); }
                            if ($action === 'disable') { $link['disabled'] = true; }
                            if ($action === 'enable') {
                                if (!empty($link['expiresOn']) && $this->shareExpiryReached($link['expiresOn'], $uid)) {
                                    return $this->error('Vor dem Aktivieren bitte das Ablaufdatum aktualisieren');
                                }
                                foreach ($tour['images'] ?? [] as $item) {
                                    if (empty($item['id']) || $this->image($uid, (int)$item['id']) === null) {
                                        return $this->error('Mindestens ein Panorama ist nicht mehr zugänglich', 403);
                                    }
                                }
                                unset($link['disabled']);
                            }
                            if ($action === 'rotate') {
                                $oldToken = (string)($link['token'] ?? '');
                                if (!preg_match('/^[a-f0-9]{48}$/D', $oldToken)) {
                                    return $this->error('Ungültiges bisheriges Freigabe-Token', 409);
                                }

                                // Eigenständiges, kryptografisch sicheres Token.
                                // Niemals einen bestehenden Freigabeindex überschreiben.
                                do {
                                    $newToken = bin2hex(random_bytes(24));
                                } while ($this->config->getAppValue(
                                    self::APP_ID,
                                    $this->shareIndexKey($newToken),
                                    ''
                                ) !== '');

                                // Zuerst neuen Index vorbereiten.
                                $this->config->setAppValue(
                                    self::APP_ID,
                                    $this->shareIndexKey($newToken),
                                    json_encode(['uid' => $uid, 'id' => $id])
                                );

                                // Nur den Token dieses Zusatzlinks ersetzen.
                                // Passwort, Name, Ablaufdatum und Status bleiben erhalten.
                                $link['token'] = $newToken;
                            }

                            $tour['modified'] = gmdate('c');
                            $this->persist($uid, $tours);

                            if ($action === 'rotate') {
                                // Alter Link und alte Besuchersitzungen werden ungültig.
                                $this->config->deleteAppValue(
                                    self::APP_ID,
                                    $this->shareIndexKey($oldToken)
                                );
                            }
                        }
                        return new JSONResponse(['success' => true, 'tour' => $this->publicRecord($tour)]);
                    }
                    unset($link);
                    return $this->error('Freigabelink nicht gefunden', 404);
                }
                return $this->error('Tour nicht gefunden', 404);
            }
        );
    }

    /** Owner-only password changes. Changing the password revokes prior visitor sessions. */
    #[NoAdminRequired]
    public function sharePassword(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withTourWriteLock(
            $uid,
            $id,
            function () use ($uid, $id): JSONResponse {
                $action = (string)$this->request->getParam('action', '');
                if (!in_array($action, ['set', 'remove'], true)) { return $this->error('Ungültige Passwort-Aktion'); }
                $password = $this->request->getParam('password', '');
                if ($action === 'set') {
                    if (!is_string($password) || $password === '' || mb_strlen($password) > 128) {
                        return $this->error('Passwort darf nicht leer sein und höchstens 128 Zeichen enthalten');
                    }
                    try {
                        // Same policy context as the regular Nextcloud public-link shares.
                        $this->eventDispatcher->dispatchTyped(new ValidatePasswordPolicyEvent($password, PasswordContext::SHARING));
                    } catch (HintException $e) {
                        return $this->error($e->getHint() ?: 'Passwort entspricht nicht den Nextcloud-Freigaberichtlinien');
                    } catch (\Throwable $e) {
                        // Never skip policy checks silently when validation fails unexpectedly.
                        return $this->error('Passwortrichtlinie konnte nicht geprüft werden', 500);
                    }
                }
                $tours = $this->records($uid);
                foreach ($tours as &$tour) {
                    if ($tour['id'] !== $id) { continue; }
                    if (empty($tour['publicToken'])) { return $this->error('Zuerst einen Freigabelink erstellen'); }
                    if ($action === 'set') {
                        $tour['sharePasswordHash'] = password_hash($password, PASSWORD_DEFAULT);
                    } else {
                        // Only remove the password protecting the legacy tour link.
                        // Independent share links keep their own password hashes intact.
                        // Hashes are removed solely from serialized API responses in publicRecord().
                        unset($tour['sharePasswordHash']);
                    }
                    $tour['modified'] = gmdate('c');
                    $this->persist($uid, $tours);
                    return new JSONResponse(['success' => true, 'tour' => $this->publicRecord($tour)]);
                }
                return $this->error('Tour nicht gefunden', 404);
            }
        );
    }

    // PPI VISITOR STATISTICS OPTIONS V1
    private function visitorStatisticsOptions(array $raw): array {
        $retention = $raw['visitorRetention'] ?? '365';

        return [
            'visitorTours' => ($raw['visitorTours'] ?? false) === true,
            'visitorStartPages' => ($raw['visitorStartPages'] ?? false) === true,
            'visitorPublic' => ($raw['visitorPublic'] ?? false) === true,
            'visitorOwn' => ($raw['visitorOwn'] ?? false) === true,
            'visitorRetention' => in_array(
                $retention,
                ['30', '90', '180', '365', 'all'],
                true
            ) ? $retention : '365',
        ];
    }

    /** Shared settings for all tours and start pages of one owner, never system-wide. */
    private function globalOptions(string $uid): array {
        // PPI FRESH GLOBAL CONFIGURATION V1
        $raw = $this->freshConfiguration->getGlobalOptions(
            $uid
        ) ?? [];
        $appearance = $this->freshConfiguration->getString(
            $uid, 'ui_appearance', 'auto'
        );

        return [
            'appearance' => in_array($appearance, ['auto','light','dark'], true) ? $appearance : 'auto',
            'socialPreview' => in_array($raw['socialPreview'] ?? null, ['cover','neutral','off','cover_protected'], true) ? $raw['socialPreview'] : 'cover',
            'tileLayout' => in_array($raw['tileLayout'] ?? null, ['adaptive','compact'], true) ? $raw['tileLayout'] : 'adaptive',
            'tileSort' => in_array($raw['tileSort'] ?? null, ['original','name_asc','name_desc','newest','oldest'], true) ? $raw['tileSort'] : 'original',
            ...$this->visitorStatisticsOptions($raw),
        ];
    }

    #[NoAdminRequired]
    public function globalSettings(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }
        return new JSONResponse(['success' => true, 'settings' => $this->globalOptions($uid)]);
    }

    #[NoAdminRequired]
    public function saveGlobalSettings(): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withAccountWriteLock($uid, null, null, function () use ($uid): JSONResponse {
            // PPI APPEARANCE SETTINGS V1
            if ($this->request->getParam('appearanceOnly', null) === '1') {
                $appearance = $this->request->getParam('appearance', null);

                if (!is_string($appearance) ||
                    !in_array($appearance, ['auto','light','dark'], true)) {
                    return $this->error('Ungültiges Erscheinungsbild');
                }

                $this->persistAccountValue(
                    $uid, 'ui_appearance', $appearance
                );

                return new JSONResponse([
                    'success' => true,
                    'settings' => $this->globalOptions($uid)
                ]);
            }

            $social = $this->request->getParam('socialPreview', null);
            $layout = $this->request->getParam('tileLayout', null);
            $sort = $this->request->getParam('tileSort', null);
            if (!is_string($social) || !in_array($social, ['cover','neutral','off','cover_protected'], true) ||
                !is_string($layout) || !in_array($layout, ['adaptive','compact'], true) ||
                !is_string($sort) || !in_array($sort, ['original','name_asc','name_desc','newest','oldest'], true)) {
                return $this->error('Ungültige globale Einstellungen');
            }
            // PPI VISITOR STATISTICS SAVE V1
            $options = $this->globalOptions($uid);
            unset($options['appearance']);

            $options['socialPreview'] = $social;
            $options['tileLayout'] = $layout;
            $options['tileSort'] = $sort;

            foreach ([
                'visitorTours',
                'visitorStartPages',
                'visitorPublic',
                'visitorOwn',
            ] as $key) {
                $value = $this->request->getParam($key, null);

                // Older clients may omit the new options.
                if ($value === null) {
                    continue;
                }

                if (!is_string($value) ||
                    !in_array($value, ['0', '1'], true)) {
                    return $this->error('Ungültige Besucherstatistik-Einstellung');
                }

                $options[$key] = $value === '1';
            }

            $retention = $this->request->getParam('visitorRetention', null);

            if ($retention !== null) {
                if (!is_string($retention) ||
                    !in_array($retention, ['30', '90', '180', '365', 'all'], true)) {
                    return $this->error('Ungültige Aufbewahrungsdauer');
                }

                $options['visitorRetention'] = $retention;
            }

            if (!$options['visitorTours'] && !$options['visitorStartPages']) {
                $options['visitorPublic'] = false;
                $options['visitorOwn'] = false;
            }
            $this->persistAccountValue($uid, 'global_ui_options', json_encode($options, JSON_THROW_ON_ERROR));
            return new JSONResponse(['success'=>true, 'settings'=>$this->globalOptions($uid)]);
        });
    }

    /** Public visitor unlock: server-side session; no authorization in URLs or local storage. */
    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicUnlock(string $token): Response {
        $path = $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicView', ['token' => $token]);
        $found = $this->publicTour($token);
        if ($found !== null) {
            $path = $this->withStartPageOrigin(
                $path,
                $this->startPageReturnToken($token, $found)
            );
        }
        if ($found === null || empty($found['tour']['sharePasswordHash'])) {
            return new RedirectResponse($path, 303);
        }
        $ip = $this->request->getRemoteAddress();
        $action = 'photosphere_tour_password';
        $this->throttler->sleepDelayOrThrowOnMax($ip, $action);
        $password = $this->request->getParam('password', '');
        if (is_string($password) && strlen($password) <= 512 && password_verify($password, $found['tour']['sharePasswordHash'])) {
            $key = 'ppi_tour_unlock_' . hash('sha256', $token);
            $this->session->set($key, hash('sha256', $token . '|' . $found['tour']['sharePasswordHash']));
            $this->session->remove('ppi_tour_error_' . hash('sha256', $token));
        } else {
            $this->throttler->registerAttempt($action, $ip);
            $this->session->set('ppi_tour_error_' . hash('sha256', $token), true);
        }
        return new RedirectResponse($path, 303);
    }

    /** Add escaped Open Graph/Twitter metadata to Nextcloud's page head. */
    private function socialTags(string $title, string $description, string $imageUrl, string $pageUrl): void {
        foreach ([
            ['property' => 'og:type', 'content' => 'website'],
            ['property' => 'og:title', 'content' => $title],
            ['property' => 'og:description', 'content' => $description],
            ['property' => 'og:url', 'content' => $pageUrl],
            ['property' => 'og:image', 'content' => $imageUrl],
            ['property' => 'og:image:width', 'content' => '1200'],
            ['property' => 'og:image:height', 'content' => '630'],
            ['name' => 'twitter:card', 'content' => 'summary_large_image'],
            ['name' => 'twitter:title', 'content' => $title],
            ['name' => 'twitter:description', 'content' => $description],
            ['name' => 'twitter:image', 'content' => $imageUrl],
        ] as $attributes) {
            Util::addHeader('meta', $attributes);
        }
    }

    /** Resolve only an image explicitly belonging to this public tour and still readable by its owner. */
    private function socialCoverFile(array $found): ?File {
        $tour = $found['tour'];
        $images = $tour['images'] ?? [];
        if (!is_array($images) || !$images) { return null; }
        $startId = (int)($tour['display']['startImageId'] ?? 0);
        $ids = [];
        foreach ($images as $item) {
            if (is_array($item) && isset($item['id']) && (int)$item['id'] > 0) { $ids[] = (int)$item['id']; }
        }
        if (!$ids) { return null; }
        if (!in_array($startId, $ids, true)) { $startId = $ids[0]; }
        if ($this->image($found['owner'], $startId) === null) { return null; }
        try {
            $home = $this->rootFolder->getUserFolder($found['owner']);
            foreach ($home->getById($startId) as $node) {
                if ($node instanceof File && $node->isReadable()
                    && $node->getMimetype() === 'image/jpeg'
                    && is_string($home->getRelativePath($node->getPath()))) { return $node; }
            }
        } catch (\Throwable $e) { /* Do not disclose internal paths. */ }
        return null;
    }

    private function showsSocialCover(string $mode, bool $protected): bool {
        return $mode === 'cover_protected' || ($mode === 'cover' && !$protected);
    }

    /** A public OG cover is a deliberately shared derivative, never the original panorama. */
    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function socialCover(string $token): Response {
        $found = $this->publicTour($token);
        if ($found === null) { return $this->error('Vorschau nicht verfügbar', 404); }
        $mode = $this->globalOptions($found['owner'])['socialPreview'];
        if (!$this->showsSocialCover($mode, !empty($found['tour']['sharePasswordHash']))) {
            return $this->error('Vorschau nicht verfügbar', 404);
        }
        $file = $this->socialCoverFile($found);
        if ($file === null) { return $this->error('Vorschau nicht verfügbar', 404); }
        try {
            $preview = $this->previewManager->getPreview($file, 1200, 630, true);
            $response = new FileDisplayResponse($preview, 200, ['Content-Type' => $preview->getMimeType()]);
            $response->addHeader('Cache-Control', 'public, max-age=300');
            $response->addHeader('X-Content-Type-Options', 'nosniff');
            return $response;
        } catch (\Throwable $e) { return $this->error('Vorschau nicht verfügbar', 404); }
    }

    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicView(string $token): Response {
        if ($this->publicTour($token) === null) {
            // Render a standalone error in the server template; the public viewer JS is
            // intentionally not registered for revoked, expired or unknown tokens.
            $response = new TemplateResponse(self::APP_ID, 'tour-public', ['invalid' => true, 'token' => ''], 'guest');
            $response->setStatus(404);
            return $response;
        }
        $found = $this->publicTour($token);
        $tour = $found['tour'];

        $origin = $this->startPageReturnToken(
            $token,
            $found
        );

        $returnUrl = $this->startPageReturnUrl(
            $token,
            $origin
        );
        $mode = $this->globalOptions($found['owner'])['socialPreview'];
        if ($mode !== 'off') {
            $protected = !empty($tour['sharePasswordHash']);
            $fallbackImage = $this->urlGenerator->getAbsoluteURL(
                $this->urlGenerator->imagePath(self::APP_ID, 'social-tour-neutral.png')
            );
            $previewImage = $fallbackImage;
            $title = '360°-Tour';
            $description = 'Interaktive 360°-Tour';
            if (!$protected || $mode === 'cover_protected') {
                $title = mb_substr(trim((string)($tour['name'] ?? '360°-Tour')), 0, 100);
                $description = trim((string)($tour['display']['introText'] ?? ''));
                // Social previews are plain text, not raw Markdown or icon shortcodes.
                $description = preg_replace('/\[([^\]]+)\]\(https?:\/\/[^\s)]+\)/i', '$1', $description) ?? $description;
                $description = str_replace([':quad:', ':drone:', ':360:'], ['Quad/ATV', 'Drohne', '360°'], $description);
                $description = preg_replace('/(?:^|\n)\s*(?:[-*]|\d+[.)])\s+/m', ' ', $description) ?? $description;
                $description = mb_substr(trim(preg_replace('/\s+/u', ' ', $description) ?? $description), 0, 250);
                if ($description === '') { $description = 'Entdecke diese interaktive 360°-Tour.'; }
                if ($this->showsSocialCover($mode, $protected) && $this->socialCoverFile($found) !== null) {
                    $previewImage = $this->urlGenerator->getAbsoluteURL(
                        $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.socialCover', ['token' => $token])
                    );
                }
            } else {
                $title = 'Passwortgeschützte 360°-Tour';
                $description = 'Diese 360°-Tour ist mit einem Passwort geschützt.';
            }
            $this->socialTags($title, $description, $previewImage, $this->urlGenerator->getAbsoluteURL(
                $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicView', ['token' => $token])
            ));
        }
        if (!empty($found['tour']['sharePasswordHash']) && !$this->unlocked($token, $found['tour']) &&
            !$this->startPageTourGranted($token, $found)) {
            $errorKey = 'ppi_tour_error_' . hash('sha256', $token);
            $passwordError = (bool)$this->session->get($errorKey);
            $this->session->remove($errorKey);
            $response = new TemplateResponse(self::APP_ID, 'tour-public', [
                'invalid' => false, 'passwordRequired' => true, 'passwordError' => $passwordError,
                'unlockUrl' => $this->withStartPageOrigin(
                    $this->urlGenerator->linkToRoute(
                        self::APP_ID . '.tour.publicUnlock',
                        ['token' => $token]
                    ),
                    $origin
                ),
                'startPageReturnUrl' => $returnUrl,
            ], 'guest');
            $response->addHeader('Cache-Control', 'no-store');
        $response->addHeader('Referrer-Policy', 'no-referrer');
            return $response;
        }
        $this->queuePanoramas($found['owner'], $tour['images'] ?? []);
        Util::addScript(self::APP_ID, 'tour-sphere');
        Util::addScript(self::APP_ID, 'visitor-statistics');
        Util::addScript(self::APP_ID, 'tour-public');
        // V6.18: apply the tour background before the guest layout is painted.
        Util::addHeader('style', ['id' => 'ppi-tour-first-paint'],
            'html,body#body-login{background:#08121b!important}' .
            '#body-login .header-guest,#body-login footer.guest-box{display:none!important}' .
            '#ppi-public-tour [hidden]{display:none!important}'
        );
        $response = new TemplateResponse(self::APP_ID, 'tour-public', ['invalid' => false, 'token' => $token,
            'startPageReturnUrl' => $returnUrl,
            'manifestUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicManifest', ['token' => $token]),
            'visitorUrl' => $this->visitorViewUrl(
                $found['owner'], 'tour', $token
            ),
            'thumbUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicThumbnail', ['token' => $token, 'fileId' => 0]),
            'imageUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicImage', ['token' => $token, 'fileId' => 0]),
            'tourAdaptive' => $this->config->getAppValue(self::APP_ID, 'tour_adaptive', 'yes') === 'yes',
            'optimizedImageUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicOptimizedImage', ['token' => $token, 'fileId' => 0, 'profile' => 'desktop']),
            'watermarkUrl' => $this->urlGenerator->linkToRoute(self::APP_ID . '.tour.publicWatermark', ['token' => $token]),
            'watermarkOptions' => json_encode(json_decode($this->config->getAppValue(self::APP_ID, 'watermark_options', '{}'), true) ?: [])], 'guest');
        $response->addHeader('Cache-Control', 'no-store');
        $response->addHeader('Referrer-Policy', 'no-referrer');
        return $response;
    }

    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicManifest(string $token): JSONResponse {
        $found = $this->authorizedTour($token);
        if ($found === null) { return $this->error('Tour nicht verfügbar', 404); }
        $tour = $found['tour'];
        // Each image is checked against the owner's currently readable file tree.
        $images = [];
        foreach ($tour['images'] ?? [] as $item) {
            if (!isset($item['id'])) { continue; }
            $valid = $this->image($found['owner'], (int)$item['id']);
            if ($valid !== null) {
                $entry = [
                    'id' => $valid['id'],
                    'name' => $valid['name'],
                ];

                $startView = $this->normalizePanoramaStartView(
                    $item['startView'] ?? null
                );

                if ($startView !== null) {
                    $entry['startView'] = $startView;
                }

                // PPI HIGHLIGHT AUTOROTATION V1
                $highlights = $this->normalizePanoramaHighlights(
                    $item['highlights'] ?? []
                );

                if (!empty($highlights)) {
                    // PPI PUBLIC HIGHLIGHT INFO V1
                    // Validated metadata, authorized panorama only.
                    $entry['highlights'] = $highlights;
                }

                $style = $this->normalizePanoramaHighlightStyle(
                    $item['highlightStyle'] ?? null
                );

                if ($style !== null) {
                    $entry['highlightStyle'] = $style;
                }

                $images[] = $entry;
            }
        }
        $ids = array_fill_keys(array_map(fn($x) => (string)$x['id'], $images), true);
        $links = [];
        foreach ($tour['links'] ?? [] as $link) {
            $from = (string)($link['from'] ?? '');
            $to = (string)($link['to'] ?? '');
            if (isset($ids[$from], $ids[$to])) {
                $links[] = ['from' => (int)$from, 'to' => (int)$to,
                    'yaw' => (float)($link['yaw'] ?? 0), 'pitch' => (float)($link['pitch'] ?? -0.10)];
            }
        }
        if (!empty($tour['display']['watermarkEnabled']) && !$this->tourWatermarkAllowed((string)($tour['display']['watermarkId'] ?? 'none'))) {
            $tour['display']['watermarkEnabled'] = false;
        }
        $audio = $tour['display']['tourAudio'] ?? null;
        if (is_array($audio)) {
            if (empty($audio['enabled'])) {
                unset($tour['display']['tourAudio']);
            } else {
                $titles = [];
                $publicTracks = [];
                foreach ($audio['tracks'] as $key) {
                    if (str_starts_with($key,'nc:')) {
                        $handle = 'own-'.hash('sha256',$token.$key);
                        if (!$this->musicFile($found['owner'],$key)) continue;
                        $titles[$handle] = $audio['titles'][$key] ?? 'Eigene Musik';
                        $publicTracks[] = $handle;
                    } else $publicTracks[] = $key;
                }
                $audio['tracks'] = $publicTracks;
                $audio['titles'] = $titles;
                $tour['display']['tourAudio'] = $audio;
            }
        }
        // PPI VISITOR PUBLIC MANIFEST V1

        $manifestTour = [
            'name' => (string)$tour['name'],
            'images' => $images,
            'links' => $links,
            'display' => $tour['display'] ?? [],
        ];


        // PPI TIMED TOUR V5D

        if (
            count($images)>1 &&
            isset($tour['playback'])
        ) {

            $v=self::playbackInput(
                json_encode($tour['playback'])
            );

            if ($v) {
                if ($v['order']==='links' && isset($v['exits'])) {
                    $v['exits']=self::validExits($v['exits'],$links);
                } else {
                    unset($v['exits'],$v['transit']);
                }
                if ($v['order']==='route') {
                    $v['route']=self::routeForImages($v,$images);
                } else {
                    unset($v['route']);
                }
            }

            if (
                $v &&
                $v['enabled'] &&
                ($v['order']==='overview' ||
                 ($v['order']==='links' && isset($v['exits'])) ||
                 ($v['order']==='route' && count($v['route'])>=2))
            ) {

                $manifestTour['playback']=
                    array_intersect_key(
                        $v,
                        array_flip([
                            'enabled',
                            'start',
                            'mode',
                            'angle',
                            'order',
                            'route',
                            'exits',
                            'transit',
                            'hiddenTargets',
                            'time',
                            'repeat',
                            'pause',
                            'delay',
                            'read',
                            'count',
                            'seconds'
                        ])
                    );
            }
        }

        // END PPI TIMED TOUR V5D

        $visitorTotal = $this->visiblePublicVisitorTotal(
            $found['owner'],
            'tour',
            $tour
        );

        if ($visitorTotal !== null) {

            $manifestTour['visitorTotal'] =
                $visitorTotal;
        }

        $response = new JSONResponse([
            'success' => true,
            'tour' => $manifestTour,
        ]);

        // END PPI VISITOR PUBLIC MANIFEST V1
        $response->addHeader('Cache-Control', 'no-store');
        return $response;
    }

    /** Public, token-scoped preview (small navigation card or bounded landing cover). */
    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicThumbnail(string $token, string $fileId): Response {
        $found = $this->authorizedTour($token);
        if ($found === null || !ctype_digit($fileId) || (int)$fileId <= 0) {
            return $this->error('Vorschau nicht verfügbar', 404);
        }
        $id = (int)$fileId;
        $allowed = false;
        foreach ($found['tour']['images'] ?? [] as $item) {
            if ((int)($item['id'] ?? 0) === $id) { $allowed = true; break; }
        }
        if (!$allowed || $this->image($found['owner'], $id) === null) {
            return $this->error('Vorschau nicht verfügbar', 404);
        }
        try {
            $home = $this->rootFolder->getUserFolder($found['owner']);
            foreach ($home->getById($id) as $node) {
                if (!$node instanceof File || !$node->isReadable() || $node->getMimetype() !== 'image/jpeg') { continue; }
                if (!is_string($home->getRelativePath($node->getPath()))) { continue; }
                // The landing page needs a sharp but bounded image; navigation cards stay small.
                $isCover = (string)$this->request->getParam('cover', '') === '1';
                $planet = $isCover && (string)$this->request->getParam('planet', '') === '1';
                $preview = $planet
                    ? $this->previewManager->getPreview($node, 1600, 800, false)
                    : $this->previewManager->getPreview($node, $isCover ? 1600 : 320, $isCover ? 900 : 180, true);
                $response = new FileDisplayResponse($preview, 200, ['Content-Type' => $preview->getMimeType()]);
                $response->addHeader('Cache-Control', 'no-store');
                $response->addHeader('X-Content-Type-Options', 'nosniff');
                return $response;
            }
        } catch (\Throwable $e) { /* No fallback to original full-resolution image. */ }
        return $this->error('Vorschau nicht verfügbar', 404);
    }

    /**
     * Token-scoped 2:1 panorama derivative. Nextcloud's preview provider creates
     * and caches the output; originals stay untouched. Never expose a raw preview
     * cache URL or bypass tour/password authorisation. A preview provider may
     * impose its own maximum dimensions. If unavailable, fall back to the
     * authorised original stream rather than breaking the viewer.
     */
    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicOptimizedImage(string $token, string $fileId, string $profile): Response {
        if (!in_array($profile, ['mobile', 'desktop'], true)) {
            return $this->error('Bild nicht verfügbar', 404);
        }
        $found = $this->authorizedTour($token);
        if ($found === null || !ctype_digit($fileId) || (int)$fileId <= 0) {
            return $this->error('Bild nicht verfügbar', 404);
        }
        $id = (int)$fileId;
        $allowed = false;
        foreach ($found['tour']['images'] ?? [] as $entry) {
            if ((int)($entry['id'] ?? 0) === $id) { $allowed = true; break; }
        }
        if (!$allowed || $this->image($found['owner'], $id) === null) {
            return $this->error('Bild nicht verfügbar', 404);
        }
        try {
            $home = $this->rootFolder->getUserFolder($found['owner']);
            foreach ($home->getById($id) as $node) {
                if (!$node instanceof File || !$node->isReadable() || $node->getMimetype() !== 'image/jpeg') { continue; }
                if (!is_string($home->getRelativePath($node->getPath()))) { continue; }
                // Isolated appdata derivative, produced by Nextcloud background jobs.
                // Authorization above is mandatory even for cached bytes.
                $derivative = $this->panoramaCache->cached($node, $profile);
                if ($derivative !== null) {
                    $response = new FileDisplayResponse($derivative, 200, ['Content-Type' => 'image/jpeg']);
                    $response->addHeader('Cache-Control', 'private, no-store');
                    $response->addHeader('X-Content-Type-Options', 'nosniff');
                    return $response;
                }
                // Cache not yet ready or host lacks Imagick: continue using the
                // original Nextcloud preview path, never breaking a public tour.
                $width = $profile === 'mobile' ? 4096 : 8192;
                $height = intdiv($width, 2);
                // false: do not crop away panorama edges (critical for 360° wrapping).
                $preview = $this->previewManager->getPreview($node, $width, $height, false);
                if ($preview->getSize() <= 0 || !str_starts_with($preview->getMimeType(), 'image/')) { break; }
                $response = new FileDisplayResponse($preview, 200, ['Content-Type' => $preview->getMimeType()]);
                $response->addHeader('Cache-Control', 'private, no-store');
                $response->addHeader('X-Content-Type-Options', 'nosniff');
                return $response;
            }
        } catch (\Throwable $e) {
            // Preview generation may be disabled or fail on very large JPEGs.
            // Existing, separately authorised full-image route remains available.
        }
        return $this->publicImage($token, $fileId);
    }

    #[PublicPage]
    #[NoAdminRequired]
    #[NoCSRFRequired]
    public function publicImage(string $token, string $fileId): Response {
        $found = $this->authorizedTour($token);
        if ($fileId === '0' && $this->request->getParam('psMusic') !== null) {
            $audio = $found['tour']['display']['tourAudio'] ?? null;
            $handle = $this->request->getParam('psMusic');
            if ($found !== null && ($audio['enabled'] ?? false) === true && is_string($handle)) {
                foreach ($audio['tracks'] ?? [] as $key) {
                    if (str_starts_with($key,'nc:') && $handle === 'own-'.hash('sha256',$token.$key)) {
                        return $this->musicResponse($found['owner'], $key);
                    }
                }
            }
            return $this->error('MP3 nicht verfügbar',404);
        }
        if ($found === null || !ctype_digit($fileId) || (int)$fileId <= 0) {
            return $this->error('Bild nicht verfügbar', 404);
        }
        $id = (int)$fileId;
        $allowed = false;
        foreach ($found['tour']['images'] ?? [] as $entry) {
            if ((int)($entry['id'] ?? 0) === $id) { $allowed = true; break; }
        }
        if (!$allowed || $this->image($found['owner'], $id) === null) {
            return $this->error('Bild nicht verfügbar', 404);
        }
        try {
            $home = $this->rootFolder->getUserFolder($found['owner']);
            foreach ($home->getById($id) as $node) {
                if (!$node instanceof File || !$node->isReadable() || $node->getMimetype() !== 'image/jpeg') { continue; }
                if (!is_string($home->getRelativePath($node->getPath()))) { continue; }
                $stream = $node->fopen('r');
                if (!is_resource($stream)) { break; }
                $response = new StreamResponse($stream);
                $response->addHeader('Content-Type', 'image/jpeg');
                $response->addHeader('Cache-Control', 'no-store');
                $response->addHeader('X-Content-Type-Options', 'nosniff');
                return $response;
            }
        } catch (\Throwable $e) { /* Do not expose owner file paths. */ }
        return $this->error('Bild nicht verfügbar', 404);
    }

    /**
     * PPI PANORAMA START VIEW V1
     * Camera orientation in radians, horizontal FOV in degrees.
     */
    private function normalizePanoramaStartView($value): ?array {
        if (!is_array($value)) {
            return null;
        }

        $result = [];

        foreach (['yaw', 'pitch', 'fov'] as $key) {
            $number = $value[$key] ?? null;

            if (!is_int($number) && !is_float($number)) {
                return null;
            }

            $number = (float)$number;

            if (!is_finite($number)) {
                return null;
            }

            $result[$key] = $number;
        }

        if (abs($result['yaw']) > M_PI ||
            abs($result['pitch']) > 1.54 ||
            $result['fov'] <= 0 ||
            $result['fov'] >= 180) {
            return null;
        }

        return $result;
    }

    /** PPI PANORAMA HIGHLIGHTS V1 */

    /** PPI PANORAMA HIGHLIGHT DESIGN V1 */
    private function normalizePanoramaHighlightStyle($value): ?string {
        return is_string($value) && in_array(
            $value,
            ['glass', 'minimal', 'card', 'anchored', 'town-sign'],
            true
        ) ? $value : null;
    }

    private function normalizePanoramaHighlights($value): ?array {
        if (!is_array($value) ||
            !array_is_list($value) ||
            count($value) > 20) {
            return null;
        }

        $result = [];

        foreach ($value as $item) {
            $view = $this->normalizePanoramaStartView($item);

            if ($view === null) {
                return null;
            }

            // PPI HIGHLIGHT CAMERA ENABLED V1
            // Missing property means enabled for older tours.
            if (array_key_exists('cameraEnabled', $item)) {
                if (!is_bool($item['cameraEnabled'])) {
                    return null;
                }
                $view['cameraEnabled'] = $item['cameraEnabled'];
            }

            // PPI HIGHLIGHT VISIBILITY V3.2
            // Missing property means visible in older tours.
            if (array_key_exists('visible', $item)) {
                if (!is_bool($item['visible'])) {
                    return null;
                }
                $view['visible'] = $item['visible'];
            }


            // PPI INDIVIDUAL HIGHLIGHT DESIGN V1
            if (array_key_exists('highlightStyle', $item)) {
                $rawStyle = $item['highlightStyle'];

                if ($rawStyle !== null) {
                    $style = $this->normalizePanoramaHighlightStyle(
                        $rawStyle
                    );

                    if ($style === null) {
                        return null;
                    }

                    $view['highlightStyle'] = $style;
                }
            }

            // PPI HIGHLIGHT NAMES V1: optional plain text.
            if (array_key_exists('name', $item)) {

                $name = $item['name'];

                if (!is_string($name) ||
                    !mb_check_encoding($name, 'UTF-8') ||
                    preg_match('/[\p{Cc}\p{Zl}\p{Zp}]/u', $name) !== 0) {

                    return null;
                }

                $name = trim($name);

                if (mb_strlen($name, 'UTF-8') > 80) {
                    return null;
                }

                if ($name !== '') {
                    $view['name'] = $name;
                }
            }

            // PPI HIGHLIGHT DESCRIPTIONS V1
            if (array_key_exists('description', $item)) {

                $description = $item['description'];

                if (!is_string($description) ||
                    !mb_check_encoding($description, 'UTF-8')) {
                    return null;
                }

                $description = str_replace(
                    ["\r\n", "\r"], "\n", $description
                );

                if (mb_strlen($description, 'UTF-8') > 500 ||
                    preg_match(
                        '/\p{Cc}/u',
                        str_replace(
                            ["\n", "\t"], '', $description
                        )
                    ) !== 0) {

                    return null;
                }

                $description = trim(
                    $description, " \t\n"
                );

                if ($description !== '') {
                    $view['description'] = $description;
                }
            }

            $result[] = $view;
        }

        return $result;
    }

    #[NoAdminRequired]
    public function save(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withTourWriteLock(
            $uid,
            $id,
            function () use ($uid, $id): JSONResponse {
                $tours = $this->records($uid);
                foreach ($tours as &$tour) {
                    if ($tour['id'] !== $id) { continue; }

                    /* PPI TOUR REVISION CHECK V4.15DF2 */

                    $expected = $this->request->getParam(
                        'expectedRevision',
                        null
                    );

                    if (!$this->tourRevisionMatches($tour, $expected)) {
                        return new JSONResponse([
                            'success' => false,
                            'conflict' => true,
                            'message' =>
                                'Diese Tour wurde zwischenzeitlich geändert. '
                                . 'Lokale Änderungen wurden nicht gespeichert. '
                                . 'Bitte Eingaben sichern und die Tour neu laden.',
                        ], 409, [
                            'Cache-Control' => 'private, no-store',
                        ]);
                    }

                    /* END PPI TOUR REVISION CHECK V4.15DF2 */

                    /* PPI PLAYBACK SAVE V5C2 */

                    if (
                        $this->request->getParam('playbackOnly')
                        !== null
                    ) {

                        $v=self::playbackInput(
                            $this->request->getParam('playback')
                        );

                        if (
                            $v===null ||
                            $this->request->getParam('playbackOnly')
                            !=='1'
                        ) {
                            return $this->error(
                                'Ungültige Wiedergabeeinstellungen'
                            );
                        }

                        if (($v['order']==='route' && !isset($v['route'])) ||
                            (isset($v['route']) && self::routeForImages($v,$tour['images'])!==$v['route'])) {
                            return $this->error('Bitte mindestens zwei gültige Panoramen dieser Tour auswählen.');
                        }
                        if (isset($v['exits']) && self::validExits($v['exits'],$tour['links'] ?? [])!==$v['exits']) {
                            return $this->error('Ausgang gehört nicht mehr zur Tour.');
                        }
                        $tour['playback']=$v;

                        $tour['modified']=gmdate('c');

                        $tour['contentRevisionNonce']=
                            bin2hex(random_bytes(16));

                        $this->persist($uid,$tours);

                        return new JSONResponse([
                            'success'=>true,
                            'tour'=>$this->publicRecord($tour)
                        ]);
                    }

                    /* END PPI PLAYBACK SAVE V5C2 */


                    $name = trim((string)$this->request->getParam('name', $tour['name']));
                    if ($name === '' || mb_strlen($name) > 100) { return $this->error('Ungültiger Tourname'); }
                    $rawImages = $this->request->getParam('images', '[]');
                    $rawLinks = $this->request->getParam('links', '[]');
                    $images = is_string($rawImages) ? json_decode($rawImages, true) : $rawImages;
                    $links = is_string($rawLinks) ? json_decode($rawLinks, true) : $rawLinks;
                    if (!is_array($images) || !array_is_list($images) || count($images) > self::MAX_IMAGES
                        || !is_array($links) || !array_is_list($links) || count($links) > 300) {
                        return $this->error('Ungültige Tourdaten oder Mengenlimit überschritten');
                    }
                    $previousStartViews = [];
                    $previousHighlights = [];
                    $previousHighlightStyles = [];

                    foreach ($tour['images'] ?? [] as $previousImage) {
                        if (!is_array($previousImage) ||
                            !isset($previousImage['id'])) {
                            continue;
                        }

                        $oldStyle = $this->normalizePanoramaHighlightStyle(
                            $previousImage['highlightStyle'] ?? null
                        );

                        if ($oldStyle !== null) {
                            $previousHighlightStyles[
                                (string)$previousImage['id']
                            ] = $oldStyle;
                        }

                        $previousView = $this->normalizePanoramaStartView(
                            $previousImage['startView'] ?? null
                        );

                        $oldHighlights = $this->normalizePanoramaHighlights(
                            $previousImage['highlights'] ?? []
                        );

                        if ($oldHighlights !== null) {
                            $previousHighlights[(string)$previousImage['id']]
                                = $oldHighlights;
                        }

                        if ($previousView !== null) {
                            $previousStartViews[(string)$previousImage['id']]
                                = $previousView;
                        }
                    }

                    $verified = [];
                    foreach ($images as $image) {
                        if (!is_array($image) || !isset($image['id']) || !filter_var($image['id'], FILTER_VALIDATE_INT)) {
                            return $this->error('Ungültige Bildauswahl');
                        }
                        $node = $this->image($uid, (int)$image['id']);
                        if ($node === null) { return $this->error('Mindestens ein Bild ist nicht mehr zugänglich', 403); }
                        $key = (string)$node['id'];
                        if (array_key_exists('startView', $image)) {
                            // Explicit null resets the custom start view.
                            if ($image['startView'] !== null) {
                                $startView = $this->normalizePanoramaStartView(
                                    $image['startView']
                                );

                                if ($startView === null) {
                                    return $this->error(
                                        'Ungültige Panorama-Startansicht'
                                    );
                                }

                                $node['startView'] = $startView;
                            }
                        } elseif (isset($previousStartViews[$key])) {
                            $node['startView'] = $previousStartViews[$key];
                        }

                        if (array_key_exists('highlights', $image)) {
                            $highlights = $this->normalizePanoramaHighlights(
                                $image['highlights']
                            );

                            if ($highlights === null) {
                                return $this->error(
                                    'Ungültige Panorama-Highlights'
                                );
                            }

                            $node['highlights'] = $highlights;

                        } elseif (!empty($previousHighlights[$key])) {
                            $node['highlights'] = $previousHighlights[$key];
                        }

                        // PPI PANORAMA HIGHLIGHT DESIGN V1
                        if (array_key_exists('highlightStyle', $image)) {
                            $rawStyle = $image['highlightStyle'];

                            if ($rawStyle !== null) {
                                $style = $this->normalizePanoramaHighlightStyle(
                                    $rawStyle
                                );

                                if ($style === null) {
                                    return $this->error(
                                        'Ungültiges Panorama-Highlight-Design'
                                    );
                                }

                                $node['highlightStyle'] = $style;
                            }
                        } elseif (isset($previousHighlightStyles[$key])) {
                            $node['highlightStyle'] =
                                $previousHighlightStyles[$key];
                        }

                        $verified[$key] = $node;
                    }
                    $verifiedLinks = [];
                    foreach ($links as $link) {
                        if (!is_array($link) || !isset($link['from'], $link['to'])) { return $this->error('Ungültige Verknüpfung'); }
                        $from = (string)$link['from']; $to = (string)$link['to'];
                        if ($from === $to || !isset($verified[$from], $verified[$to])) { return $this->error('Verknüpfung verweist auf ungültiges Bild'); }
                        $pair = $from . ':' . $to;
                        $yaw = filter_var($link['yaw'] ?? 0, FILTER_VALIDATE_FLOAT);
                        $pitch = filter_var($link['pitch'] ?? -0.10, FILTER_VALIDATE_FLOAT);
                        if ($yaw === false || $pitch === false || !is_finite((float)$yaw) || !is_finite((float)$pitch)
                            || abs((float)$yaw) > 100000 || (float)$pitch < -1.55 || (float)$pitch > 1.55) {
                            return $this->error('Ungültige Position eines Navigationspunkts');
                        }
                        $verifiedLinks[$pair] = ['from' => (int)$from, 'to' => (int)$to,
                            'yaw' => (float)$yaw, 'pitch' => (float)$pitch];
                    }
                    $rawDisplay = $this->request->getParam('display', null);
                    if ($rawDisplay !== null) {
                        $input = is_string($rawDisplay) ? json_decode($rawDisplay, true) : $rawDisplay;
                        if (!is_array($input)) { return $this->error('Ungültige Darstellungsoptionen'); }
                        $startId = filter_var($input['startImageId'] ?? 0, FILTER_VALIDATE_INT);
                        $startYaw = filter_var($input['startYaw'] ?? 0, FILTER_VALIDATE_INT);
                        $description = trim((string)($input['introText'] ?? ''));
                        if (mb_strlen($description) > 1200) { return $this->error('Beschreibung: maximal 1.200 Zeichen'); }
                        $size = (string)($input['hotspotSize'] ?? 'medium');

                        // PPI HIGHLIGHT SIZE CONTROL V14

                        $highlightSize = $input['highlightSize']
                            ?? ($tour['display']['highlightSize'] ?? 'medium');

                        if (!is_string($highlightSize) ||
                            !in_array($highlightSize, ['xsmall','small','medium','large','xlarge'], true)) {
                            return $this->error('Ungültige Highlight-Größe');
                        }

                        $zones = $input['highlightZones'] ?? $tour['display']['highlightZones'] ?? [130,125,110,90,75,65,60,60];
                        if (!is_array($zones) || !array_is_list($zones) || count($zones) !== 8) {
                            return $this->error('Acht Highlight-Größen erforderlich');
                        }
                        foreach ($zones as $level) {
                            if (!is_int($level) || $level < 30 || $level > 200 || $level % 5 !== 0) {
                                return $this->error('Ungültige Highlight-Größe für Höhenbereich');
                            }
                        }
                        // END PPI HIGHLIGHT SIZE CONTROL V14

                        // PPI PANORAMA TRANSITION SETTINGS V4C

                        $transitionModes = [
                            'standard', 'fade', 'motion', 'iris'
                        ];

                        $audio = $input['tourAudio'] ?? $tour['display']['tourAudio'] ?? null;
                        if ($audio !== null) {
                            $catalog = ['Golden-Horizon', 'Mediterranean-Dream', 'Forest-Whisper', 'Above-the-Clouds', 'Modern-Living', 'Floating-Silence', 'Geisterstunde'];
                            $tracks = is_array($audio) ? ($audio['tracks'] ?? null) : null;
                            if (!is_array($tracks) || !array_is_list($tracks) || count($tracks) > 20 ||
                                !is_bool($audio['enabled'] ?? null) || ($audio['enabled'] && !$tracks) ||
                                !in_array($audio['start'] ?? null, ['cover','start','intro','manual'], true) ||
                                !in_array($audio['mode'] ?? null, ['loop','once','shuffle'], true) ||
                                !is_int($audio['volume'] ?? null) || $audio['volume'] < 0 || $audio['volume'] > 100 ||
                                !is_bool($audio['fade'] ?? null)) {
                                return $this->error('Ungültige Audio-Einstellungen');
                            }
                            $titles = [];
                            foreach ($tracks as $track) {
                                if (in_array($track, $catalog, true)) continue;
                                if (!is_string($track) || !str_starts_with($track,'nc:')) return $this->error('Unbekannter Musiktitel');
                                $known = $tour['display']['tourAudio']['titles'][$track] ?? null;
                                if (is_string($known)) {
                                    $titles[$track] = $known;
                                } else {
                                    $musicFile = $this->musicFile($uid,$track);
                                    if (!$musicFile) return $this->error('MP3 nicht verfügbar oder nicht teilbar');
                                    $titles[$track] = $musicFile->getName();
                                }
                            }
                            if (count(array_unique($tracks)) !== count($tracks)) {
                                return $this->error('Doppelter Musiktitel');
                            }
                            $audio = array_intersect_key($audio, array_flip(['enabled','tracks','mode','start','volume','fade']));
                            if ($titles) $audio['titles'] = $titles;
                        }

                        $intro = [];
                        foreach (['littlePlanet' => false, 'planetSeconds' => 6, 'planetTurn' => 90] as $key => $default) {
                            $intro[$key] = array_key_exists($key, $input)
                                ? $input[$key] : ($tour['display'][$key] ?? $default);
                        }
                        if (!is_bool($intro['littlePlanet']) ||
                            !is_int($intro['planetSeconds']) || $intro['planetSeconds'] < 3 || $intro['planetSeconds'] > 15 ||
                            !is_int($intro['planetTurn']) || $intro['planetTurn'] < 0 || $intro['planetTurn'] > 360) {
                            return $this->error('Ungültige Einstellungen für Little Planet');
                        }

                        $storedTransition = $tour['display']['panoramaTransition']
                            ?? 'standard';

                        if (!is_string($storedTransition) ||
                            !in_array($storedTransition, $transitionModes, true)) {
                            $storedTransition = 'standard';
                        }

                        $panoramaTransition = array_key_exists(
                            'panoramaTransition', $input
                        ) ? $input['panoramaTransition'] : $storedTransition;

                        if (!is_string($panoramaTransition) ||
                            !in_array($panoramaTransition, $transitionModes, true)) {
                            return $this->error('Ungültiger Panorama-Übergang');
                        }

                        $storedDuration = $tour['display']['panoramaTransitionDuration']
                            ?? 800;

                        if (!is_int($storedDuration) ||
                            $storedDuration < 200 ||
                            $storedDuration > 2500 ||
                            $storedDuration % 100 !== 0) {
                            $storedDuration = 800;
                        }

                        $panoramaTransitionDuration = array_key_exists(
                            'panoramaTransitionDuration', $input
                        ) ? $input['panoramaTransitionDuration'] : $storedDuration;

                        if (!is_int($panoramaTransitionDuration) ||
                            $panoramaTransitionDuration < 200 ||
                            $panoramaTransitionDuration > 2500 ||
                            $panoramaTransitionDuration % 100 !== 0) {
                            return $this->error('Ungültige Übergangsdauer');
                        }

                        // END PPI PANORAMA TRANSITION SETTINGS V4C

                        // PPI INDIVIDUAL TRANSITION DURATIONS V4E1

                        $durationModes = ['fade', 'motion', 'iris'];

                        $validDuration = static function ($value): bool {
                            return is_int($value) &&
                                $value >= 200 &&
                                $value <= 2500 &&
                                $value % 100 === 0;
                        };

                        // Lazily migrate existing tours without a database migration.
                        $panoramaTransitionDurations = [
                            'fade' => $storedDuration,
                            'motion' => $storedDuration,
                            'iris' => $storedDuration,
                        ];

                        $storedDurations =
                            $tour['display']['panoramaTransitionDurations']
                            ?? [];

                        if (is_array($storedDurations)) {
                            foreach ($durationModes as $durationMode) {
                                $value = $storedDurations[$durationMode] ?? null;

                                if ($validDuration($value)) {
                                    $panoramaTransitionDurations[$durationMode] =
                                        $value;
                                }
                            }
                        }

                        if (array_key_exists(
                            'panoramaTransitionDurations', $input
                        )) {
                            $incomingDurations =
                                $input['panoramaTransitionDurations'];

                            if (!is_array($incomingDurations)) {
                                return $this->error('Ungültige Übergangsdauern');
                            }

                            foreach ($incomingDurations as $key => $value) {
                                if (!in_array($key, $durationModes, true) ||
                                    !$validDuration($value)) {
                                    return $this->error('Ungültige Übergangsdauer');
                                }

                                $panoramaTransitionDurations[$key] = $value;
                            }

                        } elseif (
                            array_key_exists(
                                'panoramaTransitionDuration', $input
                            ) &&
                            in_array($panoramaTransition, $durationModes, true)
                        ) {
                            // Compatibility with clients using the old field.
                            $panoramaTransitionDurations[$panoramaTransition] =
                                $panoramaTransitionDuration;
                        }

                        // Keep the legacy field synchronized with the active mode.
                        if (in_array(
                            $panoramaTransition, $durationModes, true
                        )) {
                            $panoramaTransitionDuration =
                                $panoramaTransitionDurations[$panoramaTransition];
                        } else {
                            $panoramaTransitionDuration = $storedDuration;
                        }

                        // END PPI INDIVIDUAL TRANSITION DURATIONS V4E1
                        // Preserve older tours: replace the retired chat pin when display is saved.
                        $style = (string)($input['hotspotStyle'] ?? 'classic');
                        if ($style === 'chat-pin') { $style = 'map-pin'; }
                        $svgPinColor = (string)($input['svgPinColor'] ?? ($tour['display']['svgPinColor'] ?? '#1687bc'));
                        $watermarkEnabled = filter_var($input['watermarkEnabled'] ?? false, FILTER_VALIDATE_BOOLEAN);
                        $watermarkId = (string)($input['watermarkId'] ?? 'none');
                        if ($watermarkEnabled && !$this->tourWatermarkAllowed($watermarkId)) {
                            return $this->error('Wasserzeichen nicht für Touren freigegeben', 403);
                        }
                        if ($startId === false || ($startId !== 0 && !isset($verified[(string)$startId])) ||
                            $startYaw === false || $startYaw < -180 || $startYaw > 180 ||
                            !in_array($size, ['xsmall','small','medium','large','xlarge'], true) ||
                            !in_array($style, ['classic','blue','map-pin','label-pin','outline-pin','gps-pin','you-pin'], true) ||
                            !preg_match('/^#[0-9a-fA-F]{6}$/D', $svgPinColor)) {
                            return $this->error('Ungültige Startansicht oder Hotspot-Größe');
                        }
                        $tour['display'] = [
                            'startImageId' => $startId, 'startYaw' => $startYaw,
                            'introText' => $description,
                            'hotspotSize' => $size,
                            'highlightSize' => $highlightSize,
                            'highlightZones' => $zones,
                            'tourAudio' => $audio,
                            'littlePlanet' => $intro['littlePlanet'],
                            'planetSeconds' => $intro['planetSeconds'],
                            'planetTurn' => $intro['planetTurn'],
                            'panoramaTransition' => $panoramaTransition,
                            'panoramaTransitionDuration' => $panoramaTransitionDuration,
                            'panoramaTransitionDurations' => $panoramaTransitionDurations,
                            'hotspotStyle' => $style,
                            'svgPinColor' => strtolower($svgPinColor),
                            // Legacy per-tour socialPreviewMode is superseded by global owner settings.
                            'showTitle' => filter_var($input['showTitle'] ?? true, FILTER_VALIDATE_BOOLEAN),
                            'showNavigation' => filter_var($input['showNavigation'] ?? true, FILTER_VALIDATE_BOOLEAN),
                            // PPI HIGHLIGHT DESIGN V1
                            'highlightStyle' => in_array(
                                $input['highlightStyle'] ?? ($tour['display']['highlightStyle'] ?? 'glass'),
                                ['glass', 'minimal', 'card', 'anchored', 'town-sign'], true
                            ) ? ($input['highlightStyle'] ?? ($tour['display']['highlightStyle'] ?? 'glass')) : 'glass',

                            // PPI LANDING PREVIEW NAMES V1
                            'showLandingPinNames' => filter_var(
                                $input['showLandingPinNames'] ??
                                ($tour['display']['showLandingPinNames'] ?? true),
                                FILTER_VALIDATE_BOOLEAN
                            ),

                            // PPI LANDING PREVIEW SETTING V1
                            'showLandingPreview' => filter_var(
                                $input['showLandingPreview'] ??
                                ($tour['display']['showLandingPreview'] ?? false),
                                FILTER_VALIDATE_BOOLEAN
                            ),

                            // PPI HIGHLIGHT VISIBILITY V1
                            // PPI LANDING HIGHLIGHT VISIBILITY V28
                            'showLandingHighlights' => filter_var(
                                $input['showLandingHighlights'] ??
                                ($tour['display']['showLandingHighlights'] ?? true),
                                FILTER_VALIDATE_BOOLEAN
                            ),
                            'showHighlights' => filter_var(
                                $input['showHighlights'] ??
                                ($tour['display']['showHighlights'] ?? true),
                                FILTER_VALIDATE_BOOLEAN
                            ),
                            'showFullscreen' => true,
                            'watermarkEnabled' => $watermarkEnabled,
                            'watermarkId' => $watermarkEnabled ? $watermarkId : 'none',
                        ];
                    }
                    $tour['name'] = $name;
                    $tour['images'] = array_values($verified);
                    if (is_array($tour['playback']['route'] ?? null)) {
                        $route=self::routeForImages($tour['playback'],$tour['images']);
                        if (count($route)>=2) {
                            $tour['playback']['route']=$route;
                        } else {
                            unset($tour['playback']['route']);
                            if ($tour['playback']['order']==='route') {
                                $tour['playback']['enabled']=false;
                                $tour['playback']['order']='overview';
                            }
                        }
                    }
                    $tour['links'] = array_values($verifiedLinks);
                    if (isset($tour['playback']['exits'])) {
                        $tour['playback']['exits']=self::validExits($tour['playback']['exits'],$tour['links']);
                    }
                    $tour['modified'] = gmdate('c');
                    $tour['contentRevisionNonce'] = bin2hex(random_bytes(16));
                    $this->persist($uid, $tours);
                    $this->queuePanoramas($uid, $tour['images']);
                    return new JSONResponse(['success' => true, 'tour' => $this->publicRecord($tour)]);
                }
                return $this->error('Tour nicht gefunden', 404);
            }
        );
    }

    #[NoAdminRequired]
    public function delete(string $id): JSONResponse {
        $uid = $this->userId();
        if ($uid === null) { return $this->error('Anmeldung erforderlich', 401); }

        return $this->withTourWriteLock(
            $uid,
            $id,
            function () use ($uid, $id): JSONResponse {
            $tours = $this->records($uid);
            foreach ($tours as $tour) {
                if ($tour['id'] === $id) {
                    if (!empty($tour['publicToken'])) {
                        $this->config->deleteAppValue(self::APP_ID, $this->shareIndexKey($tour['publicToken']));
                    }
                    foreach ($tour['shareLinks'] ?? [] as $link) {
                        if (is_array($link) && !empty($link['token'])) {
                            $this->config->deleteAppValue(self::APP_ID, $this->shareIndexKey((string)$link['token']));
                        }
                    }
                }
            }
            $filtered = array_values(array_filter($tours, fn($t) => $t['id'] !== $id));
            if (count($filtered) === count($tours)) { return $this->error('Tour nicht gefunden', 404); }
            $this->persist($uid, $filtered);
            // PPI VISITOR RESOURCE CLEANUP HOOK V1
            $this->cleanupDeletedVisitorResource($uid, 'tour', $id);

            return new JSONResponse(['success' => true]);
            }
        );
    }


    // PPI VISITOR PUBLIC POLICY V1

    /**
     * Visibility is separate from view counting.
     *
     * Store only the owner's explicit opt-in.
     * Missing or invalid values always mean private.
     */
    private function visitorVisibilityKey(
        string $type,
        string $id
    ): string {

        return $this->freshConfiguration->visibilityKey(
            $type,
            $id
        );
    }


    // PPI TOUR VISITOR OVERRIDE V27

    private function tourVisitorVisibilityMode(
        string $owner,
        string $id
    ): string {

        $value = $this->freshConfiguration->getString(
            $owner,
            $this->visitorVisibilityKey('tour', $id)
        );

        return match ($value) {
            '1' => 'on',
            'inherit' => 'inherit',
            default => 'off',
        };
    }

    private function effectiveVisitorVisibility(
        string $owner,
        string $type,
        string $id,
        array $options
    ): bool {

        if ($type === 'tour') {

            if ($options['visitorTours'] !== true) {
                return false;
            }

            return match (
                $this->tourVisitorVisibilityMode($owner, $id)
            ) {
                'on' => true,
                'inherit' => $options['visitorPublic'] === true,
                default => false,
            };
        }

        if ($type !== 'startpage') {
            return false;
        }

        return $options['visitorStartPages'] === true &&
            $options['visitorPublic'] === true &&
            $this->visitorVisibilityEnabled(
                $owner, $type, $id
            );
    }

    // END PPI TOUR VISITOR OVERRIDE V27

    private function visitorVisibilityEnabled(
        string $owner,
        string $type,
        string $id
    ): bool {

        return $this->freshConfiguration->isPublicVisibilityEnabled(
            $owner,
            $type,
            $id
        );
    }

    /**
     * The owner is derived from the authenticated session
     * or an already validated public share.
     */
    private function visitorOwnedResource(
        string $owner,
        string $type,
        string $id
    ): ?array {

        if (
            !in_array($type, ['tour', 'startpage'], true) ||
            !preg_match('/^[a-f0-9]{24}$/D', $id)
        ) {
            return null;
        }

        return $this->freshConfiguration->findResource(
            $owner,
            $type,
            $id
        );
    }

    /**
     * Call ONLY after the existing share authorization.
     *
     * Never pass a public caller's supplied owner or ID.
     * Never disclose detailed daily statistics here.
     */
    private function visiblePublicVisitorTotal(
        string $owner,
        string $type,
        array $resource
    ): ?int {

        try {

            $id = $resource['id'] ?? null;

            if (
                !is_string($id) ||
                !preg_match('/^[a-f0-9]{24}$/D', $id)
            ) {
                return null;
            }

            // PPI FRESH PUBLIC RESOURCE CHECK V1
            if ($this->visitorOwnedResource(
                $owner,
                $type,
                $id
            ) === null) {
                return null;
            }

            $options = $this->globalOptions($owner);

            $enabled = match ($type) {
                'tour' => $options['visitorTours'],
                'startpage' => $options['visitorStartPages'],
                default => false,
            };

            if (
                $enabled !== true ||
                !$this->effectiveVisitorVisibility(
                    $owner,
                    $type,
                    $id,
                    $options
                )
            ) {
                return null;
            }

            $total = $this->visitorStatistics->getTotal(
                $owner,
                $type,
                $id
            );

            return $total >= 0 ? $total : null;

        } catch (\Throwable $e) {

            // Statistics must never prevent a tour from loading.
            // Do not disclose tokens, owner IDs or exceptions.

            return null;
        }
    }

    private function visitorVisibilityResponse(
        array $data,
        int $status = 200
    ): JSONResponse {

        return new JSONResponse($data, $status, [
            'Cache-Control' => 'private, no-store',
        ]);
    }

    #[NoAdminRequired]
    public function visitorVisibility(
        string $type,
        string $id
    ): JSONResponse {

        $uid = $this->userId();

        if ($uid === null) {

            return $this->visitorVisibilityResponse([
                'success' => false,
            ], 401);
        }

        try {

            if (
                $this->visitorOwnedResource(
                    $uid, $type, $id
                ) === null
            ) {

                return $this->visitorVisibilityResponse([
                    'success' => false,
                ], 404);
            }

            $options = $this->globalOptions($uid);

            $enabled = $type === 'tour'
                ? $options['visitorTours']
                : $options['visitorStartPages'];

            $mode = $type === 'tour'
                ? $this->tourVisitorVisibilityMode($uid, $id)
                : null;

            $individual = $type === 'tour'
                ? (
                    $mode === 'on' ||
                    (
                        $mode === 'inherit' &&
                        $options['visitorPublic']
                    )
                )
                : $this->visitorVisibilityEnabled(
                    $uid, $type, $id
                );

            return $this->visitorVisibilityResponse([
                'success' => true,
                'enabled' => $individual,
                'globalEnabled' =>
                    $options['visitorPublic'],
                'countingEnabled' => $enabled,
                'mode' => $mode,
                'effective' =>
                    $this->effectiveVisitorVisibility(
                        $uid, $type, $id, $options
                    ),
            ]);

        } catch (\Throwable $e) {

            return $this->visitorVisibilityResponse([
                'success' => false,
            ], 503);
        }
    }

    #[NoAdminRequired]
    public function saveVisitorVisibility(
        string $type,
        string $id
    ): JSONResponse {

        $uid = $this->userId();

        if ($uid === null) {

            return $this->visitorVisibilityResponse([
                'success' => false,
            ], 401);
        }

        if (!in_array($type, ['tour', 'startpage'], true) || !preg_match('/^[a-f0-9]{24}$/D', $id)) {
            return $this->visitorVisibilityResponse(['success' => false], 404);
        }
        return $this->withAccountWriteLock($uid, $type, $id, function () use ($uid, $type, $id): JSONResponse {
            try {

                if (
                    $this->visitorOwnedResource(
                        $uid, $type, $id
                    ) === null
                ) {

                    return $this->visitorVisibilityResponse([
                        'success' => false,
                    ], 404);
                }

                $enabled = $this->request->getParam(
                    'enabled',
                    null
                );

                $allowed = $type === 'tour'
                    ? ['0', '1', 'inherit']
                    : ['0', '1'];

                if (
                    !is_string($enabled) ||
                    !in_array($enabled, $allowed, true)
                ) {

                    return $this->visitorVisibilityResponse([
                        'success' => false,
                    ], 400);
                }

                $options = $this->globalOptions($uid);

                $countingEnabled = $type === 'tour'
                    ? $options['visitorTours']
                    : $options['visitorStartPages'];

                // Do not silently enable a future publication.

                if (
                    $enabled === '1' &&
                    (
                        !$countingEnabled ||
                        (
                            $type !== 'tour' &&
                            !$options['visitorPublic']
                        )
                    )
                ) {

                    return $this->visitorVisibilityResponse([
                        'success' => false,
                    ], 409);
                }

                $key = $this->visitorVisibilityKey(
                    $type,
                    $id
                );

                if (
                    $enabled === '1' ||
                    (
                        $type === 'tour' &&
                        $enabled === 'inherit'
                    )
                ) {

                    $this->persistAccountValue(
                        $uid,
                        $key,
                        $enabled
                    );

                } else {

                    $this->removeAccountValue(
                        $uid,
                        $key
                    );
                }

                return $this->visitorVisibility(
                    $type,
                    $id
                );

            } catch (\Throwable $e) {

                return $this->visitorVisibilityResponse([
                    'success' => false,
                ], 503);
            }
        });
    }

    // END PPI VISITOR PUBLIC POLICY V1

    // PPI VISITOR RESOURCE CLEANUP V1

    /**
     * Remove statistics and the individual visibility
     * preference after successful resource deletion.
     *
     * Only the authenticated owner's deleted resource
     * is eligible. Linked resources remain untouched.
     */
    private function cleanupDeletedVisitorResource(string $owner, string $type, string $id): void {
        if ($this->userId() !== $owner || !in_array($type, ['tour', 'startpage'], true) || !preg_match('/^[a-f0-9]{24}$/D', $id)) {
            return;
        }
        try {
            $this->ownerSynchronization->assertOwnerLockHeld($owner);
            if (!$this->ownerSynchronization->isResourceLockHeld($owner, $type, $id)) {
                throw new \LogicException('Missing visitor resource lock.');
            }
            $records = $this->freshConfiguration->getResourceRecords($owner, $type);
            if ($records === null) { return; }
            foreach ($records as $record) {
                if (($record['id'] ?? null) === $id) { return; }
            }
            $this->removeAccountValue($owner, $this->visitorVisibilityKey($type, $id));
            $this->visitorStatistics->deleteResource($owner, $type, $id);
        } catch (\Throwable $e) {
            // Leave discoverable statistics for the scheduled orphan cleanup if cleanup fails.
            try {
                $this->visitorLogger->warning('Photo Sphere deleted resource cleanup failed.', ['app' => self::APP_ID]);
            } catch (\Throwable $loggingError) { }
        }
    }

    // END PPI VISITOR RESOURCE CLEANUP V1

    // PPI VISITOR RESET API V1

    /**
     * Reset statistics for one owned resource.
     *
     * Sharing preferences and resource contents
     * are deliberately preserved.
     */
    #[NoAdminRequired]
    public function resetVisitorStatistics(
        string $type,
        string $id
    ): JSONResponse {

        $headers = [
            'Cache-Control' => 'private, no-store',
        ];

        $uid = $this->userId();

        if ($uid === null) {

            return new JSONResponse([
                'success' => false,
            ], 401, $headers);
        }

        if (
            !in_array(
                $type,
                ['tour', 'startpage'],
                true
            ) ||
            !preg_match('/^[a-f0-9]{24}$/D', $id)
        ) {

            return new JSONResponse([
                'success' => false,
            ], 404, $headers);
        }

        $confirmation = $this->request->getParam(
            'confirmation',
            ''
        );

        if ($confirmation !== 'reset') {

            return new JSONResponse([
                'success' => false,
            ], 400, $headers);
        }

        return $this->withVisitorResourceLock(
            $uid,
            $type,
            $id,
            function () use ($uid, $type, $id, $headers): JSONResponse {
                try {

                    $resource = $this->visitorOwnedResource(
                        $uid,
                        $type,
                        $id
                    );

                    if ($resource === null) {

                        return new JSONResponse([
                            'success' => false,
                        ], 404, $headers);
                    }

                    // Existing transactional deletion.
                    // Only the statistics for this specific
                    // owner, type and resource ID are removed.

                    $this->visitorStatistics->deleteResource(
                        $uid,
                        $type,
                        $id
                    );

                    return new JSONResponse([
                        'success' => true,
                        'reset' => true,
                    ], 200, $headers);

                } catch (\Throwable $e) {

                    $this->visitorLogger->warning(
                        'Photo Sphere visitor statistics reset failed.',
                        ['app' => self::APP_ID]
                    );

                    return new JSONResponse([
                        'success' => false,
                    ], 503, $headers);
                }
            }
        );
    }

    // END PPI VISITOR RESET API V1

    // PPI VISITOR RESOURCE LOCK V1

    /**
     * Serialize visitor writes, resets and resource
     * deletion for the same owner, type and ID.
     */
    private function withVisitorResourceLock(
        string $owner,
        string $type,
        string $id,
        callable $operation
    ): JSONResponse {
        $headers = ['Cache-Control' => 'private, no-store'];
        if ($owner === '' || strlen($owner) > 64 || str_contains($owner, "\0") ||
            !in_array($type, ['tour', 'startpage'], true) || !preg_match('/^[a-f0-9]{24}$/D', $id)) {
            return new JSONResponse(['success' => false], 404, $headers);
        }
        try {
            // Every statistics mutation uses the same owner-before-resource order.
            return $this->ownerSynchronization->withOwnerAndResourceLock(
                $owner, $type, $id, $operation
            );
        } catch (\OCP\Lock\LockedException $e) {
            $response = new JSONResponse(['success' => false, 'busy' => true], 409, $headers);
            $response->addHeader('Retry-After', '1');
            return $response;
        } catch (\Throwable $e) {
            try {
                $this->visitorLogger->warning('Photo Sphere visitor operation failed.', ['app' => self::APP_ID]);
            } catch (\Throwable $loggingError) { /* Never expose internal errors. */ }
            return new JSONResponse(['success' => false], 503, $headers);
        }
    }

    // END PPI VISITOR RESOURCE LOCK V1







    // PPI PUBLIC STARTPAGE VISITOR TOTALS V1

    /**
     * Resolve totals only for an authorized start page.
     * Each tour additionally requires its own live,
     * authorized and explicitly selected share.
     */
    private function publicStartPageVisitorTotals(
        string $token,
        array $found
    ): array {

        $result = [
            'page' => null,
            'tours' => [],
        ];

        try {

            $owner = $found['owner'];
            $page = $found['page'];

            if (!$this->startPageUnlocked($token, $page)) {
                return $result;
            }

            $result['page'] =
                $this->visiblePublicVisitorTotal(
                    $owner,
                    'startpage',
                    $page
                );

            $options = $this->globalOptions($owner);

            if (
                !$options['visitorTours']
            ) {
                return $result;
            }

            $selected = $page['tourIds'] ?? [];

            if (!is_array($selected)) {
                return $result;
            }

            foreach ($this->records($owner) as $tour) {

                $id = $tour['id'] ?? null;

                if (
                    !is_string($id) ||
                    !in_array($id, $selected, true)
                ) {
                    continue;
                }

                // Resolve the exact pinned share.
                // Never fall back to another share link.

                $share = $this->startPagePreferredTourToken(
                    $owner,
                    $tour,
                    $page
                );

                if ($share === null) {
                    continue;
                }

                $authorized = $this->authorizedTour($share);

                if (
                    $authorized === null ||
                    $authorized['owner'] !== $owner ||
                    ($authorized['tour']['id'] ?? null) !== $id
                ) {
                    continue;
                }

                $total = $this->visiblePublicVisitorTotal(
                    $owner,
                    'tour',
                    $authorized['tour']
                );

                if ($total === null) {
                    continue;
                }

                $url = $this->urlGenerator->linkToRoute(
                    self::APP_ID . '.tour.publicView',
                    ['token' => $share]
                );

                $result['tours'][$url] = $total;

                $absoluteUrl =
                    $this->urlGenerator->getAbsoluteURL($url);

                $result['tours'][$absoluteUrl] = $total;
            }

        } catch (\Throwable $e) {

            // Statistics are optional. Fail closed.
            return ['page' => null, 'tours' => []];
        }

        return $result;
    }

    // END PPI PUBLIC STARTPAGE VISITOR TOTALS V1



    // PPI VISITOR STATISTICS PUBLIC API V1

    /**
     * Public view counting never grants access to a resource.
     * The owner and resource identifier are resolved server-side.
     */

    // PPI VISITOR VIEWER CONFIG V1

    private function visitorViewUrl(
        string $owner,
        string $type,
        string $token
    ): string {

        try {

            $options = $this->globalOptions($owner);

            $enabled = match ($type) {
                'tour' => $options['visitorTours'],
                'startpage' => $options['visitorStartPages'],
                default => false,
            };

            if (!$enabled ||
                (!$options['visitorOwn'] &&
                 $this->userId() === $owner)) {
                return '';
            }

            $route = match ($type) {
                'tour' => '.tour.publicTourVisit',
                'startpage' => '.tour.publicStartPageVisit',
                default => '',
            };

            if ($route === '') {
                return '';
            }

            return $this->urlGenerator->linkToRoute(
                self::APP_ID . $route,
                ['token' => $token]
            );

        } catch (\Throwable $e) {

            return '';
        }
    }

    // END PPI VISITOR VIEWER CONFIG V1

    private function visitorResponse(
        bool $counted,
        int $status = 200
    ): JSONResponse {

        $response = new JSONResponse([
            'success' => $status === 200,
            'counted' => $counted,
        ], $status);

        $response->addHeader('Cache-Control', 'no-store');

        return $response;
    }


    // PPI VISITOR STATISTICS SESSION V1

    private const VISITOR_SESSION_KEY =
        'ppi_visitor_statistics_recent_v1';

    private const VISITOR_COOLDOWN = 1800;

    private const VISITOR_SESSION_LIMIT = 128;

    /**
     * Resource-specific session key.
     * Different public links of the same resource
     * intentionally share the same cooldown.
     */
    private function visitorSessionKey(
        string $owner,
        string $type,
        string $id
    ): string {

        return hash(
            'sha256',
            $owner . "\0" . $type . "\0" . $id
        );
    }

    /**
     * Keep only active cooldown entries.
     * No visitor identifier or IP address is stored.
     */
    private function visitorSessionEntries(
        int $now
    ): array {

        $raw = $this->session->get(
            self::VISITOR_SESSION_KEY
        );

        if (!is_array($raw)) {
            return [];
        }

        $entries = [];

        foreach ($raw as $key => $expires) {

            if (
                !is_string($key) ||
                !preg_match('/^[a-f0-9]{64}$/D', $key) ||
                !is_int($expires) ||
                $expires <= $now ||
                $expires > $now + self::VISITOR_COOLDOWN
            ) {
                continue;
            }

            $entries[$key] = $expires;

            if (count($entries) >= self::VISITOR_SESSION_LIMIT) {
                break;
            }
        }

        return $entries;
    }

    // END PPI VISITOR STATISTICS SESSION V1

    // PPI VISITOR LOCKED AUTHORIZATION V2
    private function authorizedVisitorResource(string $owner, string $type, string $id, string $token): ?array {
        if ($type === 'tour') {
            $found = $this->authorizedTour($token);
            if ($found === null || $found['owner'] !== $owner || ($found['tour']['id'] ?? null) !== $id) {
                return null;
            }
            foreach ($found['tour']['images'] ?? [] as $item) {
                if (isset($item['id']) && $this->image($owner, (int)$item['id']) !== null) {
                    return $found['tour'];
                }
            }
            return null;
        }
        if ($type === 'startpage') {
            $found = $this->findPublicStartPage($token);
            if ($found !== null && $found['owner'] === $owner && ($found['page']['id'] ?? null) === $id &&
                $this->startPageUnlocked($token, $found['page'])) {
                return $found['page'];
            }
        }
        return null;
    }

    private function authorizedVisitorResponse(bool $counted, string $owner, string $type, array $resource): JSONResponse {
        $response = $this->visitorResponse($counted);
        // Refresh the public start-page badge while its authorization and owner lock are still valid.
        if ($type === 'startpage') {
            $total = $this->visiblePublicVisitorTotal($owner, $type, $resource);
            if ($total !== null) {
                $data = $response->getData();
                if (is_array($data)) {
                    $data['visitorTotal'] = $total;
                    $response->setData($data);
                }
            }
        }
        return $response;
    }

    private function recordPublicVisit(
        string $owner,
        string $type,
        array $resource,
        string $token
    ): JSONResponse {

        $lockId = $resource['id'] ?? null;

        if (
            !is_string($lockId) ||
            !preg_match('/^[a-f0-9]{24}$/D', $lockId)
        ) {

            return $this->visitorResponse(false, 404);
        }

        return $this->withVisitorResourceLock(
            $owner,
            $type,
            $lockId,
            function () use (
                $owner,
                $type,
                $resource,
                $lockId,
                $token
            ): JSONResponse {

                // A previously authorized public
                // request may have waited while
                // its resource was being deleted.

                if ($this->visitorOwnedResource(
                    $owner,
                    $type,
                    $lockId
                ) === null) {

                    return $this->visitorResponse(
                        false,
                        404
                    );
                }

                try {
                    $current = $this->authorizedVisitorResource($owner, $type, $lockId, $token);
                    if ($current === null) {
                        return $this->visitorResponse(false, 404);
                    }
                    $resource = $current;

                    $options = $this->globalOptions($owner);

                    $enabled = match ($type) {
                        'tour' => $options['visitorTours'],
                        'startpage' => $options['visitorStartPages'],
                        default => false,
                    };

                    if (!$enabled) {
                        return $this->authorizedVisitorResponse(false, $owner, $type, $resource);
                    }

                    if (
                        !$options['visitorOwn'] &&
                        $this->userId() === $owner
                    ) {
                        return $this->authorizedVisitorResponse(false, $owner, $type, $resource);
                    }

                    $id = $resource['id'] ?? null;

                    if (!is_string($id) || $id === '') {
                        return $this->visitorResponse(false, 404);
                    }

                    $now = time();

                    $key = $this->visitorSessionKey(
                        $owner,
                        $type,
                        $id
                    );

                    $entries = $this->visitorSessionEntries($now);

                    if (isset($entries[$key])) {
                        return $this->authorizedVisitorResponse(false, $owner, $type, $resource);
                    }

                    // Bound session memory without evicting
                    // active cooldowns.
                    if (count($entries) >= self::VISITOR_SESSION_LIMIT) {
                        return $this->authorizedVisitorResponse(false, $owner, $type, $resource);
                    }

                    // Reserve the cooldown before recording.
                    // If session storage fails, do not count.
                    $entries[$key] = $now + self::VISITOR_COOLDOWN;

                    $this->session->set(
                        self::VISITOR_SESSION_KEY,
                        $entries
                    );

                    try {

                        $this->visitorStatistics->recordView(
                            $owner,
                            $type,
                            $id
                        );

                    } catch (\Throwable $writeError) {

                        // Allow a later retry after a failed write.
                        unset($entries[$key]);

                        $this->session->set(
                            self::VISITOR_SESSION_KEY,
                            $entries
                        );

                        throw $writeError;
                    }

                    return $this->authorizedVisitorResponse(true, $owner, $type, $resource);

                } catch (\Throwable $e) {

                    // Do not log share tokens, owner identifiers,
                    // visitor IP addresses or raw exception messages.
                    $this->visitorLogger->warning(
                        'Photo Sphere visitor statistics write failed.',
                        ['app' => self::APP_ID]
                    );

                    return $this->visitorResponse(false, 503);
                }
            }
        );
    }

    #[PublicPage]
    #[NoAdminRequired]
    public function publicTourVisit(string $token): JSONResponse {

        $found = $this->authorizedTour($token);

        if ($found === null) {
            return $this->visitorResponse(false, 404);
        }

        return $this->recordPublicVisit(
            $found['owner'],
            'tour',
            $found['tour'],
            $token
        );
    }

    #[PublicPage]
    #[NoAdminRequired]
    public function publicStartPageVisit(
        string $token
    ): JSONResponse {

        $found = $this->findPublicStartPage($token);

        if (
            $found === null ||
            !$this->startPageUnlocked(
                $token,
                $found['page']
            )
        ) {
            return $this->visitorResponse(false, 404);
        }

        return $this->recordPublicVisit($found['owner'], 'startpage', $found['page'], $token);
    }

    // END PPI VISITOR STATISTICS PUBLIC API V1
}
