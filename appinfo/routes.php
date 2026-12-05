<?php

declare(strict_types=1);

return [
    'routes' => [

        // PPI VISITOR RESET ROUTE V1
        [
            'name' => 'tour#resetVisitorStatistics',
            'url' => '/visitor-statistics/{type}/{id}/reset',
            'verb' => 'POST',
        ],


        [
            'name' => 'tour#visitorDetails',
            'url' => '/visitor-statistics/{type}/{id}',
            'verb' => 'GET',
        ],

        ['name' => 'tour#index', 'url' => '/tours', 'verb' => 'GET'],
        ['name' => 'tour#listStartPagePresets', 'url' => '/tours/startpages/presets', 'verb' => 'GET'],
        ['name' => 'tour#saveStartPagePreset', 'url' => '/tours/startpages/presets', 'verb' => 'POST'],
        ['name' => 'tour#deleteStartPagePreset', 'url' => '/tours/startpages/presets/{id}', 'verb' => 'DELETE'],
        ['name' => 'tour#listStartPages', 'url' => '/tours/startpages', 'verb' => 'GET'],
        ['name' => 'tour#createStartPage', 'url' => '/tours/startpages', 'verb' => 'POST'],
        ['name' => 'tour#saveStartPage', 'url' => '/tours/startpages/{id}', 'verb' => 'POST'],
        ['name' => 'tour#deleteStartPage', 'url' => '/tours/startpages/{id}', 'verb' => 'DELETE'],
        ['name' => 'tour#duplicateStartPage', 'url' => '/tours/startpages/{id}/duplicate', 'verb' => 'POST'],
        // PPI STARTPAGE MULTISHARE V1 2026-11-24
        ['name' => 'tour#shareStartPage', 'url' => '/tours/startpages/{id}/share', 'verb' => 'POST'],
        ['name' => 'tour#rotateStartPageToken', 'url' => '/tours/startpages/{id}/share/rotate', 'verb' => 'POST'],
        ['name' => 'tour#createStartPageShareLink', 'url' => '/tours/startpages/{id}/share/links', 'verb' => 'POST'],
        ['name' => 'tour#updateStartPageShareLink', 'url' => '/tours/startpages/{id}/share/links/{linkId}', 'verb' => 'POST'],
        ['name' => 'tour#publicStartPageUnlock', 'url' => '/startpage/{token}/unlock', 'verb' => 'POST'],
        ['name' => 'tour#publicStartPageBackground', 'url' => '/startpage/{token}/background', 'verb' => 'GET'],
        ['name' => 'tour#publicStartPage', 'url' => '/startpage/{token}', 'verb' => 'GET'],
        ['name' => 'tour#globalSettings', 'url' => '/tours/global-options', 'verb' => 'GET'],
        ['name' => 'tour#saveGlobalSettings', 'url' => '/tours/global-options', 'verb' => 'POST'],
        ['name' => 'tour#publicStartPageSocialCover', 'url' => '/startpage/{token}/social-preview', 'verb' => 'GET'],
        ['name' => 'tour#listTours', 'url' => '/tours/api', 'verb' => 'GET'],
        ['name' => 'tour#create', 'url' => '/tours/api', 'verb' => 'POST'],
        ['name' => 'tour#save', 'url' => '/tours/api/{id}', 'verb' => 'POST'],
        ['name' => 'tour#delete', 'url' => '/tours/api/{id}', 'verb' => 'DELETE'],
        ['name' => 'tour#sharePassword', 'url' => '/tours/api/{id}/share/password', 'verb' => 'POST'],
        ['name' => 'tour#createShareLink', 'url' => '/tours/api/{id}/share/links', 'verb' => 'POST'],
        ['name' => 'tour#updateShareLink', 'url' => '/tours/api/{id}/share/links/{linkId}', 'verb' => 'POST'],
        ['name' => 'tour#publicUnlock', 'url' => '/tour/{token}/unlock', 'verb' => 'POST'],
        ['name' => 'tour#share', 'url' => '/tours/api/{id}/share', 'verb' => 'POST'],
        ['name' => 'tour#publicView', 'url' => '/tour/{token}', 'verb' => 'GET'],
        ['name' => 'tour#socialCover', 'url' => '/tour/{token}/social-preview', 'verb' => 'GET'],
        ['name' => 'tour#publicManifest', 'url' => '/tour/{token}/manifest', 'verb' => 'GET'],
        // PPI VISITOR PUBLIC POLICY ROUTES V1
        ['name' => 'tour#visitorVisibility', 'url' => '/visitor-visibility/{type}/{id}', 'verb' => 'GET'],
        ['name' => 'tour#saveVisitorVisibility', 'url' => '/visitor-visibility/{type}/{id}', 'verb' => 'POST'],
        // END PPI VISITOR PUBLIC POLICY ROUTES V1

        // PPI VISITOR STATISTICS ROUTES V1
        ['name' => 'tour#publicTourVisit', 'url' => '/tour/{token}/visit', 'verb' => 'POST'],
        ['name' => 'tour#publicStartPageVisit', 'url' => '/startpage/{token}/visit', 'verb' => 'POST'],
        ['name' => 'tour#publicThumbnail', 'url' => '/tour/{token}/thumbnail/{fileId}', 'verb' => 'GET'],
        ['name' => 'tour#publicOptimizedImage', 'url' => '/tour/{token}/optimized/{fileId}/{profile}', 'verb' => 'GET'],
        ['name' => 'tour#publicImage', 'url' => '/tour/{token}/image/{fileId}', 'verb' => 'GET'],
        ['name' => 'tour#browse', 'url' => '/tours/files', 'verb' => 'GET'],
        ['name' => 'tour#listPickerTags', 'url' => '/tours/tags', 'verb' => 'GET'],
        ['name' => 'tour#savePickerPreferences', 'url' => '/tours/picker/preferences', 'verb' => 'POST'],
        ['name' => 'tour#imageBytes', 'url' => '/tours/image', 'verb' => 'GET'],
        ['name' => 'tourNavigation#status', 'url' => '/tour-navigation/status', 'verb' => 'GET'],
        ['name' => 'tourNavigation#save', 'url' => '/tour-navigation/options', 'verb' => 'POST'],
        ['name' => 'panoramaCache#status', 'url' => '/panorama-cache/status', 'verb' => 'GET'],
        ['name' => 'panoramaCache#statistics', 'url' => '/panorama-cache/statistics', 'verb' => 'GET'],
        ['name' => 'panoramaCache#save', 'url' => '/panorama-cache/options', 'verb' => 'POST'],
        ['name' => 'zoom#settings', 'url' => '/zoom/settings', 'verb' => 'GET'],
        ['name' => 'zoom#save', 'url' => '/zoom/options', 'verb' => 'POST'],
        ['name' => 'watermark#resolve', 'url' => '/watermark/resolve', 'verb' => 'GET'],
        ['name' => 'watermark#contextImage', 'url' => '/watermark/context-image', 'verb' => 'GET'],
        ['name' => 'watermark#folderOwners', 'url' => '/watermark/folder/owners', 'verb' => 'GET'],
        ['name' => 'watermark#browseFolders', 'url' => '/watermark/folder/browse', 'verb' => 'GET'],
        ['name' => 'watermark#assignFolder', 'url' => '/watermark/folder/assign', 'verb' => 'POST'],
        ['name' => 'watermark#unassignFolder', 'url' => '/watermark/folder/unassign', 'verb' => 'POST'],
        ['name' => 'watermark#get', 'url' => '/watermark', 'verb' => 'GET'],
        ['name' => 'watermark#settings', 'url' => '/watermark/settings', 'verb' => 'GET'],
        ['name' => 'watermark#preview', 'url' => '/watermark/preview', 'verb' => 'GET'],
        ['name' => 'watermark#tourLibrary', 'url' => '/watermark/tour-library', 'verb' => 'GET'],
        ['name' => 'watermark#tourThumbnail', 'url' => '/watermark/tour-thumbnail', 'verb' => 'GET'],
        ['name' => 'watermark#shareWithTours', 'url' => '/watermark/tour-share', 'verb' => 'POST'],
        ['name' => 'tour#publicWatermark', 'url' => '/tour/{token}/watermark', 'verb' => 'GET'],
        ['name' => 'watermark#listImages', 'url' => '/watermark/library', 'verb' => 'GET'],
        // PPI WATERMARK NEXTCLOUD IMPORT V1
        ['name' => 'watermark#browsePng', 'url' => '/watermark/browse-png', 'verb' => 'GET'],
        ['name' => 'watermark#importPng', 'url' => '/watermark/import-png', 'verb' => 'POST'],
        ['name' => 'watermark#upload', 'url' => '/watermark/upload', 'verb' => 'POST'],
        ['name' => 'watermark#restoreDefault', 'url' => '/watermark/restore-default', 'verb' => 'POST'],
        ['name' => 'watermark#reset', 'url' => '/watermark/reset', 'verb' => 'POST'],
        ['name' => 'watermark#select', 'url' => '/watermark/select', 'verb' => 'POST'],
        ['name' => 'watermark#delete', 'url' => '/watermark/delete', 'verb' => 'POST'],
        ['name' => 'watermark#saveOptions', 'url' => '/watermark/options', 'verb' => 'POST'],
    ],
];
