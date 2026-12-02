<?php

declare(strict_types=1);

namespace Application\Article\Commands;

use Application\Article\Services\ArticleCoverImageService;
use Domain\Article\Entities\Article;
use Illuminate\Console\Command;

class GenerateArticleCoversCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'articles:generate-covers {--force : Tạo lại ảnh bìa cho toàn bộ bài viết chưa có ảnh hoặc ảnh local}';

    /**
     * @var string
     */
    protected $description = 'Sinh ảnh bìa 1200x630 PNG chuẩn OpenGraph cho các bài viết chưa có featured_image_url';

    public function handle(ArticleCoverImageService $coverService): int
    {
        $force = (bool) $this->option('force');
        $articles = Article::with('category')->get();
        $updated = 0;

        /** @var Article $article */
        foreach ($articles as $article) {
            $current = trim((string) ($article->featured_image_url ?? ''));
            $isMissingLocal = str_starts_with($current, '/images/articles/')
                && ! is_file(public_path(ltrim($current, '/')));

            if ($force || '' === $current || $isMissingLocal || ! $coverService->isUsableImageUrl($current)) {
                $cat = $article->category;
                $catName = $cat ? (string) $cat->getAttribute('name') : null;
                $coverUrl = $coverService->generateCoverPng(
                    title: (string) $article->title,
                    slug: (string) $article->slug,
                    categoryTag: $catName,
                    force: $force || $isMissingLocal,
                );

                $article->update(['featured_image_url' => $coverUrl]);
                $this->line("<info>Generated cover for #{$article->id}:</info> {$coverUrl}");
                $updated++;
            }
        }

        $this->info("Hoàn tất. Đã cập nhật ảnh bìa cho {$updated} bài viết.");

        return self::SUCCESS;
    }
}
