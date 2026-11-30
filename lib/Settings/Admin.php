<?php

declare(strict_types=1);

namespace OCA\PhotospherePhotosIntegration\Settings;

use OCP\AppFramework\Http\TemplateResponse;
use OCP\IURLGenerator;
use OCP\Settings\ISettings;
use OCP\Util;

final class Admin implements ISettings {
    public function __construct(private IURLGenerator $urlGenerator) {}

    public function getForm(): TemplateResponse {
        Util::addScript('photosphere_photos_integration', 'watermark-settings');
        Util::addScript('photosphere_photos_integration', 'panorama-cache-settings');
        Util::addScript('photosphere_photos_integration', 'tour-navigation-settings');
        $route = fn(string $method) => $this->urlGenerator->linkToRoute('photosphere_photos_integration.watermark.' . $method);
        return new TemplateResponse('photosphere_photos_integration', 'admin', [
            'imageUrl' => $route('get'),
            'assignFolderUrl' => $route('assignFolder'),
            'folderOwnersUrl' => $route('folderOwners'),
            'browseFoldersUrl' => $route('browseFolders'),
            'unassignFolderUrl' => $route('unassignFolder'),
            'previewBaseUrl' => $route('preview'),
            'listUrl' => $route('listImages'),
            'tourShareUrl' => $route('shareWithTours'),
            'uploadUrl' => $route('upload'),
            'browsePngUrl' => $route('browsePng'),
            'importPngUrl' => $route('importPng'),
            'resetUrl' => $route('reset'),
            'restoreDefaultUrl' => $route('restoreDefault'),
            'selectUrl' => $route('select'),
            'deleteUrl' => $route('delete'),
            'optionsUrl' => $route('saveOptions'),
            'tourNavigationStatusUrl' => $this->urlGenerator->linkToRoute('photosphere_photos_integration.tourNavigation.status'),
            'tourNavigationSaveUrl' => $this->urlGenerator->linkToRoute('photosphere_photos_integration.tourNavigation.save'),
            'panoramaCacheStatusUrl' => $this->urlGenerator->linkToRoute('photosphere_photos_integration.panoramaCache.status'),
            'panoramaCacheStatisticsUrl' => $this->urlGenerator->linkToRoute('photosphere_photos_integration.panoramaCache.statistics'),
            'panoramaCacheSaveUrl' => $this->urlGenerator->linkToRoute('photosphere_photos_integration.panoramaCache.save'),
            'zoomSettingsUrl' => $this->urlGenerator->linkToRoute('photosphere_photos_integration.zoom.settings'),
            'zoomSaveUrl' => $this->urlGenerator->linkToRoute('photosphere_photos_integration.zoom.save'),
        ], '');
    }

    public function getSection(): string { return 'photosphere_photos_integration'; }
    public function getPriority(): int { return 10; }
}
