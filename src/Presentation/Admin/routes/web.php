<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Presentation\Admin\Controllers\AdminAdController;
use Presentation\Admin\Controllers\AdminAuthController;
use Presentation\Admin\Controllers\AdminDashboardController;
use Presentation\Admin\Controllers\AdminDealController;
use Presentation\Admin\Controllers\AdminProductInquiryController;
use Presentation\Admin\Controllers\AdminSettingController;
use Presentation\Admin\Controllers\AdminShowcaseProductController;
use Presentation\Admin\Controllers\AdminToolController;
use Presentation\Admin\Controllers\AdminUserController;
use Presentation\Admin\Middleware\AdminMiddleware;

// Admin Authentication Routes
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Panel Routes
    Route::middleware([AdminMiddleware::class])->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users Management
        Route::prefix('users')->name('users.')->group(function (): void {
            Route::get('/', [AdminUserController::class, 'index'])->name('index');
            Route::post('/', [AdminUserController::class, 'store'])->name('store');
            Route::put('/{id}', [AdminUserController::class, 'update'])->name('update');
            Route::delete('/{id}', [AdminUserController::class, 'destroy'])->name('destroy');
        });

        // Tools Management
        Route::prefix('tools')->name('tools.')->group(function (): void {
            Route::get('/', [AdminToolController::class, 'index'])->name('index');
            Route::post('/{id}/toggle', [AdminToolController::class, 'toggle'])->name('toggle');
            Route::put('/{id}', [AdminToolController::class, 'update'])->name('update');
        });

        // Advertisements Management
        Route::prefix('ads')->name('ads.')->group(function (): void {
            Route::get('/', [AdminAdController::class, 'index'])->name('index');
            Route::post('/', [AdminAdController::class, 'store'])->name('store');
            Route::put('/{id}', [AdminAdController::class, 'update'])->name('update');
            Route::post('/{id}/toggle', [AdminAdController::class, 'toggle'])->name('toggle');
            Route::delete('/{id}', [AdminAdController::class, 'destroy'])->name('destroy');
        });

        // Website & Tool Showcase Management
        Route::prefix('products')->name('products.')->group(function (): void {
            Route::get('/', [AdminShowcaseProductController::class, 'index'])->name('index');
            Route::get('/create', [AdminShowcaseProductController::class, 'create'])->name('create');
            Route::post('/', [AdminShowcaseProductController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AdminShowcaseProductController::class, 'edit'])->name('edit');
            Route::get('/{id}/export-demo', [AdminShowcaseProductController::class, 'exportDemo'])->name('export_demo');
            Route::put('/{id}', [AdminShowcaseProductController::class, 'update'])->name('update');
            Route::post('/{id}/toggle', [AdminShowcaseProductController::class, 'toggle'])->name('toggle');
            Route::delete('/{id}', [AdminShowcaseProductController::class, 'destroy'])->name('destroy');
        });

        // Customer Consultation Inquiries Management
        Route::prefix('inquiries')->name('inquiries.')->group(function (): void {
            Route::get('/', [AdminProductInquiryController::class, 'index'])->name('index');
            Route::put('/{id}', [AdminProductInquiryController::class, 'updateStatus'])->name('update');
            Route::delete('/{id}', [AdminProductInquiryController::class, 'destroy'])->name('destroy');
        });

        // AI Deals & Digital Subscriptions Management
        Route::prefix('deals')->name('deals.')->group(function (): void {
            Route::get('/', [AdminDealController::class, 'index'])->name('index');
            Route::get('/create', [AdminDealController::class, 'create'])->name('create');
            Route::post('/', [AdminDealController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AdminDealController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AdminDealController::class, 'update'])->name('update');
            Route::post('/{id}/toggle', [AdminDealController::class, 'toggle'])->name('toggle');
            Route::delete('/{id}', [AdminDealController::class, 'destroy'])->name('destroy');
        });

        // Dynamic System Settings
        Route::prefix('settings')->name('settings.')->group(function (): void {
            Route::get('/', [AdminSettingController::class, 'index'])->name('index');
            Route::post('/', [AdminSettingController::class, 'update'])->name('update');
            Route::post('/test-ai', [AdminSettingController::class, 'testAiConnection'])->name('test_ai');
        });

        // Articles & Content Management
        Route::prefix('articles')->name('articles.')->group(function (): void {
            Route::get('/', [\Presentation\Http\Controllers\Admin\AdminArticleController::class, 'index'])->name('index');
            Route::get('/create', [\Presentation\Http\Controllers\Admin\AdminArticleController::class, 'create'])->name('create');
            Route::post('/', [\Presentation\Http\Controllers\Admin\AdminArticleController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [\Presentation\Http\Controllers\Admin\AdminArticleController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\Presentation\Http\Controllers\Admin\AdminArticleController::class, 'update'])->name('update');
            Route::post('/{id}/toggle', [\Presentation\Http\Controllers\Admin\AdminArticleController::class, 'toggle'])->name('toggle');
            Route::delete('/{id}', [\Presentation\Http\Controllers\Admin\AdminArticleController::class, 'destroy'])->name('destroy');
        });

        // Hardware Specs Database Management
        Route::prefix('hardware')->name('hardware.')->group(function (): void {
            Route::get('/', [\Presentation\Http\Controllers\Admin\AdminHardwareController::class, 'index'])->name('index');
            Route::get('/create', [\Presentation\Http\Controllers\Admin\AdminHardwareController::class, 'create'])->name('create');
            Route::post('/', [\Presentation\Http\Controllers\Admin\AdminHardwareController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [\Presentation\Http\Controllers\Admin\AdminHardwareController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\Presentation\Http\Controllers\Admin\AdminHardwareController::class, 'update'])->name('update');
            Route::delete('/{id}', [\Presentation\Http\Controllers\Admin\AdminHardwareController::class, 'destroy'])->name('destroy');
        });

        // AI Auto-Writer & Crawler Studio
        Route::prefix('ai-studio')->name('ai_studio.')->group(function (): void {
            Route::get('/', [\Presentation\Http\Controllers\Admin\AdminAiCrawlerController::class, 'index'])->name('index');
            Route::post('/generate-specs', [\Presentation\Http\Controllers\Admin\AdminAiCrawlerController::class, 'generateFromSpecs'])->name('generate_specs');
            Route::post('/crawl-rewrite', [\Presentation\Http\Controllers\Admin\AdminAiCrawlerController::class, 'crawlAndRewrite'])->name('crawl_rewrite');
            Route::get('/jobs/{id}/status', [\Presentation\Http\Controllers\Admin\AdminAiCrawlerController::class, 'checkJobStatus'])->name('job_status');
            Route::post('/save-article', [\Presentation\Http\Controllers\Admin\AdminAiCrawlerController::class, 'saveArticle'])->name('save_article');
        });

        // Telemetry, API Access Logs & Shard Monitor
        Route::get('/telemetry', [\Domain\Telemetry\Http\Controllers\AdminTelemetryController::class, 'index'])->name('telemetry.index');
        Route::get('/telemetry/geo/{ip}', [\Domain\Telemetry\Http\Controllers\AdminTelemetryController::class, 'geoLookup'])->name('telemetry.geo');
    });
});
