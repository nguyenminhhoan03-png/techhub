<?php

declare(strict_types=1);

namespace Tests\Unit;

use Application\Article\Services\ArticleCoverImageService;
use Application\Crawler\Services\WebArticleCrawler;
use Domain\Article\Entities\Article;
use Domain\Article\Entities\ContentCategory;
use Domain\User\Entities\User;
use Domain\User\Enums\UserStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ArticleCoverAndCrawlerTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_article_crawler_extracts_featured_image_from_various_meta_and_fallback_tags(): void
    {
        $crawler = new WebArticleCrawler();

        // 1. Reversed attribute order (content before property)
        $htmlReversed = '<html><head><meta content="https://cdn.example.com/hero.jpg" property="og:image"></head><body></body></html>';
        $this->assertSame('https://cdn.example.com/hero.jpg', $crawler->extractFeaturedImage($htmlReversed, 'https://example.com/post'));

        // 2. Twitter image with relative URL
        $htmlTwitter = '<html><head><meta name="twitter:image" content="/assets/cover-vpn.png"></head><body></body></html>';
        $this->assertSame('https://aws.amazon.com/assets/cover-vpn.png', $crawler->extractFeaturedImage($htmlTwitter, 'https://aws.amazon.com/vi/what-is/vpn/'));

        // 3. JSON-LD image object
        $htmlLd = '<html><head><script type="application/ld+json">{"@type":"Article","image":{"url":"https://img.example.com/ld.webp"}}</script></head><body></body></html>';
        $this->assertSame('https://img.example.com/ld.webp', $crawler->extractFeaturedImage($htmlLd, 'https://example.com/post'));

        // 4. Skips global-nav/logo junk and picks first real <article> image
        $htmlNavJunk = '<html><body><nav><img src="https://cdn.example.com/global-nav/banner.png"></nav><article><img src="https://cdn.example.com/logo.png"><img src="https://cdn.example.com/architecture-diagram.png"></article></body></html>';
        $this->assertSame('https://cdn.example.com/architecture-diagram.png', $crawler->extractFeaturedImage($htmlNavJunk, 'https://example.com/post'));
    }

    public function test_article_cover_image_service_generates_valid_1200x630_png_and_backfill_command_updates_null_articles(): void
    {
        $service = new ArticleCoverImageService();

        $user = User::create([
            'name' => 'Editor',
            'email' => 'editor-cover@techhub.vn',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => UserStatus::Active,
        ]);

        $cat = ContentCategory::create([
            'name' => 'Tin Công Nghệ',
            'slug' => 'tin-cong-nghe',
            'is_active' => true,
        ]);

        $article = Article::create([
            'author_id' => $user->id,
            'category_id' => $cat->id,
            'type' => 'news',
            'slug' => 'test-vpn-cover-generation',
            'title' => 'Bản chất kỹ thuật VPN là gì? Kiến trúc và Cơ chế hoạt động',
            'excerpt' => 'Phân tích kiến trúc VPN.',
            'content_markdown' => '# VPN',
            'content_html' => '<h1>VPN</h1>',
            'featured_image_url' => null,
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->artisan('articles:generate-covers')
            ->assertExitCode(0);

        $article->refresh();
        $this->assertSame('/images/articles/test-vpn-cover-generation.png', $article->featured_image_url);

        $fullPath = public_path('images/articles/test-vpn-cover-generation.png');
        $this->assertFileExists($fullPath);

        $dims = getimagesize($fullPath);
        $this->assertIsArray($dims);
        $this->assertSame(1200, $dims[0]);
        $this->assertSame(630, $dims[1]);

        // Also ensure usable remote URL is preserved as-is
        $kept = $service->ensureFeaturedImage('Test', 'test-slug', 'https://cdn.example.com/photo.jpg');
        $this->assertSame('https://cdn.example.com/photo.jpg', $kept);

        // Clean up test artifact
        @unlink($fullPath);
    }
}
