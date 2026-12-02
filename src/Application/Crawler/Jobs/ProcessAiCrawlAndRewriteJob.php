<?php

declare(strict_types=1);

namespace Application\Crawler\Jobs;

use Application\Ai\Services\GeminiContentGenerator;
use Application\Ai\Services\LlmJsonSanitizer;
use Application\Article\Services\ArticleCoverImageService;
use Application\Crawler\Services\WebArticleCrawler;
use Application\Setting\Services\SettingService;
use Domain\Ai\Entities\AiContentJob;
use Domain\Article\Entities\Article;
use Domain\Article\Entities\ContentCategory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessAiCrawlAndRewriteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $tries = 2; // Thử lại tối đa 2 lần nếu mất kết nối mạng
    protected int $timeout = 180; // Tối đa 3 phút cho toàn bộ pipeline cào và gọi Gemini

    public function __construct(
        public readonly string $sourceUrl,
        public readonly int $jobRecordId,
        public readonly bool $autoSave = false,
        public readonly ?int $authorId = null,
    ) {}

    public function handle(
        WebArticleCrawler $crawler,
        GeminiContentGenerator $aiService,
        ArticleCoverImageService $coverService,
    ): void {
        $startTime = hrtime(true);

        /** @var AiContentJob|null $job */
        $job = AiContentJob::query()->find($this->jobRecordId);
        if (! $job) {
            Log::warning("ProcessAiCrawlAndRewriteJob: Job record #{$this->jobRecordId} không tồn tại.");
            return;
        }

        $job->update(['status' => 'processing']);

        // 1. Cào dữ liệu từ URL
        $crawlResult = $crawler->crawlUrl($this->sourceUrl);
        if (! $crawlResult['success']) {
            $job->update([
                'status' => 'failed',
                'error_message' => 'Không thể cào dữ liệu từ URL: ' . ($crawlResult['error'] ?? 'Lỗi không xác định'),
            ]);
            return;
        }

        // 2. Gọi AI Gemini viết lại bài báo
        $generated = $aiService->rewriteScrapedArticle(
            $crawlResult['text_content'],
            $crawlResult['title'],
            $this->sourceUrl
        );

        $execMs = (int) round((hrtime(true) - $startTime) / 1e+6);

        // 3. Chuẩn hóa tiêu đề, slug & đảm bảo luôn có ảnh đại diện cho cả Job preview lẫn Article lưu DB
        DB::transaction(function () use ($job, $crawlResult, $generated, $execMs, $coverService): void {
            $title = trim((string) $generated['title']);
            if (empty($title) || str_starts_with($title, '```') || strtolower($title) === 'json') {
                $title = trim((string) $crawlResult['title']) ?: 'Bài Viết Phân Tích Công Nghệ';
            }

            $contentMd = (string) $generated['content_markdown'];
            if (str_starts_with($contentMd, '```json') || (str_starts_with($contentMd, '{') && str_contains($contentMd, '"content_markdown"'))) {
                $sanitized = LlmJsonSanitizer::parseArticleJson($contentMd, $title);
                $contentMd = $sanitized['content_markdown'];
                $title = ! empty($sanitized['title']) && ! str_starts_with($sanitized['title'], '```') ? $sanitized['title'] : $title;
            }

            $slug = Str::slug($title);
            if (empty($slug) || $slug === 'json' || str_starts_with($slug, 'json-')) {
                $slug = Str::slug(trim((string) $crawlResult['title']) ?: 'bai-viet-cong-nghe-' . date('Ymd'));
            }

            $defaultCategory = ContentCategory::query()->first();
            $categoryId = $defaultCategory ? $defaultCategory->id : 1;

            $featuredImageUrl = $coverService->ensureFeaturedImage(
                title: $title,
                slug: $slug,
                crawledUrl: $crawlResult['featured_image'],
                categoryTag: $defaultCategory ? (string) $defaultCategory->name : 'Tin Công Nghệ',
            );

            $job->update([
                'target_topic' => $crawlResult['title'],
                'raw_scraped_text' => $crawlResult['text_content'],
                'generated_markdown' => $contentMd,
                'generated_metadata' => [
                    'title' => $title,
                    'slug' => $slug,
                    'excerpt' => $generated['excerpt'],
                    'faqs' => $generated['faqs'],
                    'featured_image_url' => $featuredImageUrl,
                    'is_live_ai' => $generated['is_live_ai'],
                ],
                'status' => 'completed',
                'execution_time_ms' => $execMs,
            ]);

            if ($this->autoSave) {
                $autoPublish = (bool) SettingService::get('ai_auto_publish', true);
                $status = $autoPublish ? 'published' : 'draft';

                $count = Article::query()->where('slug', 'like', "{$slug}%")->count();
                if ($count > 0) {
                    $slug .= '-' . ($count + 1);
                }

                $schemaMarkup = null;
                if (! empty($generated['faqs'])) {
                    $schemaMarkup = [
                        '@context' => 'https://schema.org',
                        '@type' => 'FAQPage',
                        'mainEntity' => array_map(fn ($f): array => [
                            '@type' => 'Question',
                            'name' => $f['question'],
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $f['answer'],
                            ],
                        ], (array) $generated['faqs']),
                    ];
                }

                $article = Article::query()->create([
                    'author_id' => $this->authorId ?? 1,
                    'category_id' => $categoryId,
                    'type' => 'news',
                    'slug' => $slug,
                    'title' => $title,
                    'excerpt' => $generated['excerpt'],
                    'content_markdown' => $contentMd,
                    'content_html' => Str::markdown($contentMd),
                    'featured_image_url' => $featuredImageUrl,
                    'meta_title' => $generated['seo_title'],
                    'meta_description' => $generated['seo_description'],
                    'schema_markup' => $schemaMarkup,
                    'status' => $status,
                    'published_at' => ('published' === $status) ? now() : null,
                ]);

                $job->update(['post_id' => $article->id]);
            }
        });
    }

    public function failed(?\Throwable $exception): void
    {
        Log::error("ProcessAiCrawlAndRewriteJob thất bại cho Job #{$this->jobRecordId}: " . $exception?->getMessage());

        AiContentJob::query()
            ->where('id', $this->jobRecordId)
            ->update([
                'status' => 'failed',
                'error_message' => $exception?->getMessage() ?? 'Job thất bại sau số lần thử tối đa.',
            ]);
    }
}
