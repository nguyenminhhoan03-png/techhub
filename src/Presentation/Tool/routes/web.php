<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Presentation\Tool\Controllers\ToolWebController;

// IndexNow Key Verification Route (Fail-safe for all web servers)
Route::get('/{key}.txt', function (string $key) {
    if (preg_match('/^[a-f0-9]{32}$/i', $key)) {
        return response($key, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }
    abort(404);
})->where('key', '^[a-f0-9]{32}$');

Route::controller(ToolWebController::class)->group(function (): void {
    Route::get('/lang/{locale}', 'setLocale')->name('lang.switch');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/', 'home')->name('home');
    Route::get('/tools', 'index')->name('tools.index');
    Route::get('/tools/{slug}', 'show')->name('tools.show');
});

// Articles, Reviews & Hardware Comparisons
Route::controller(\Presentation\Http\Controllers\Web\ArticleController::class)->group(function (): void {
    Route::get('/articles', 'index')->name('articles.index');
    Route::get('/articles/{slug}', 'show')->name('articles.show');
    Route::get('/compare', function () {
        return redirect()->route('articles.index', ['type' => 'comparison']);
    })->name('compare.index');
    Route::get('/reviews', function () {
        return redirect()->route('articles.index', ['type' => 'review']);
    })->name('reviews.index');
});

// Web Games
Route::controller(\Presentation\Http\Controllers\Web\GameController::class)->group(function (): void {
    Route::get('/games', 'index')->name('games.index');
    Route::get('/games/load-more', 'loadMore')->name('games.load-more');
    Route::get('/games/{slug}', 'show')->name('games.show');
    Route::post('/games/{slug}/play', 'play')->name('games.play');
});

// AI Accounts & Digital Deals Store
Route::controller(\Presentation\Http\Controllers\Web\DealController::class)->group(function (): void {
    Route::get('/deals', 'index')->name('deals.index');
    Route::get('/deals/{slug}', 'show')->name('deals.show');
});

// Website, Source Code & Tool Showcase
Route::controller(\Presentation\Http\Controllers\Web\ShowcaseController::class)->group(function (): void {
    Route::get('/products', 'index')->name('products.index');
    Route::get('/services', 'services')->name('services.index');
    Route::get('/demo/{slug}', 'demo')->where('slug', '[a-z0-9\-]+')->name('demos.show');
    Route::post('/products/inquiries', 'storeInquiry')->middleware('throttle:10,1')->name('products.inquiries.store');
    Route::get('/products/{slug}', 'show')->name('products.show');
});

// Legal & Transparency Pages
Route::controller(\Presentation\Http\Controllers\Web\LegalPageController::class)->group(function (): void {
    Route::get('/about', 'about')->name('legal.about');
    Route::get('/terms', 'terms')->name('legal.terms');
    Route::get('/privacy', 'privacy')->name('legal.privacy');
    Route::get('/warranty', 'warranty')->name('legal.warranty');
});

