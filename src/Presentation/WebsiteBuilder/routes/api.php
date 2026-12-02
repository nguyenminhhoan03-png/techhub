<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Presentation\UserManagement\Controllers\NotificationApiController;
use Presentation\WebsiteBuilder\Controllers\Api\AssetApiController;
use Presentation\WebsiteBuilder\Controllers\Api\PageApiController;
use Presentation\WebsiteBuilder\Controllers\Api\PublicSiteLeadController;
use Presentation\WebsiteBuilder\Controllers\Api\PublishApiController;
use Presentation\WebsiteBuilder\Controllers\Api\WebsiteApiController;

// Public Contact Form Lead Capture from published/previewed builder sites
Route::post('sites/{websiteId}/leads', [PublicSiteLeadController::class, 'store'])
    ->middleware(['web', 'throttle:15,1'])
    ->name('sites.leads.store');

// Authenticated Notifications API
Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('notifications', [NotificationApiController::class, 'index']);
    Route::post('notifications/read-all', [NotificationApiController::class, 'markAllRead']);
});

Route::prefix('builder')->middleware(['web', 'auth'])->group(function (): void {
    // 1. Quản lý Website
    Route::get('websites', [WebsiteApiController::class, 'index']);
    Route::post('websites', [WebsiteApiController::class, 'store']);
    Route::get('websites/{id}', [WebsiteApiController::class, 'show']);
    Route::put('websites/{id}/settings', [WebsiteApiController::class, 'updateSettings']);
    Route::delete('websites/{id}', [WebsiteApiController::class, 'destroy']);
    Route::post('websites/{id}/publish', [PublishApiController::class, 'publish']);
    Route::get('websites/{id}/export', [WebsiteApiController::class, 'exportZip']);
    Route::get('websites/{id}/leads', [WebsiteApiController::class, 'leads']);

    // 2. Quản lý Trang, SEO, Rollback & Visual Editor Autosave
    Route::get('pages/{id}', [PageApiController::class, 'show']);
    Route::post('pages', [PageApiController::class, 'store']);
    Route::put('pages/{id}', [PageApiController::class, 'update']);
    Route::post('pages/{id}/duplicate', [PageApiController::class, 'duplicate']);
    Route::delete('pages/{id}', [PageApiController::class, 'destroy']);
    Route::post('pages/{id}/autosave', [PageApiController::class, 'autosave']);
    Route::get('pages/{id}/versions', [PageApiController::class, 'versions']);
    Route::post('pages/{id}/versions/{versionId}/restore', [PageApiController::class, 'restoreVersion']);

    // 3. Quản lý Media Assets
    Route::get('assets', [AssetApiController::class, 'index']);
    Route::post('assets/upload', [AssetApiController::class, 'upload']);
});
