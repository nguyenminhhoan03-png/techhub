<?php

declare(strict_types=1);

namespace Presentation\WebsiteBuilder\Controllers\Web;

use Application\WebsiteBuilder\Services\Compiler\StaticSiteCompilerService;
use Application\WebsiteBuilder\Services\Templates\IndustryTemplateProvider;
use Domain\WebsiteBuilder\Entities\Page;
use Domain\WebsiteBuilder\Entities\Website;
use Domain\WebsiteBuilder\Entities\WebsiteLead;
use Domain\WebsiteBuilder\Enums\WebsiteStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Presentation\Controller;

class WebsiteBuilderWebController extends Controller
{
    /**
     * Trang giới thiệu Website Builder công khai chuẩn SEO cho khách & công cụ tìm kiếm.
     */
    public function landing(): View
    {
        return view('pages.builder.landing', [
            'templates' => IndustryTemplateProvider::catalog(),
        ]);
    }

    /**
     * Dashboard quản lý danh sách website của người dùng hiện tại.
     */
    public function index(): View
    {
        $userId = (int) Auth::id();

        $websites = Website::with(['pages', 'publishedSites', 'settings', 'seo', 'domains'])
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->get();

        $websiteIds = $websites->pluck('id');
        $recentLeads = $websiteIds->isNotEmpty()
            ? WebsiteLead::with('website:id,name')
                ->whereIn('website_id', $websiteIds)
                ->orderByDesc('id')
                ->take(20)
                ->get()
            : collect();

        return view('pages.builder.index', [
            'websites'    => $websites,
            'templates'   => IndustryTemplateProvider::catalog(),
            'recentLeads' => $recentLeads,
        ]);
    }

    /**
     * Mở Visual Editor để chỉnh sửa trang trực quan (chỉ chủ sở hữu).
     */
    public function editor(int $pageId): View
    {
        $page = Page::with(['website.pages', 'website.settings', 'website.seo', 'website.domains'])->findOrFail($pageId);

        if ($page->website->user_id !== Auth::id()) {
            abort(403, 'Bạn không có quyền truy cập hoặc chỉnh sửa website này.');
        }

        return view('pages.builder.editor', [
            'page'      => $page,
            'templates' => IndustryTemplateProvider::catalog(),
        ]);
    }

    /**
     * Xem trước (Live Preview) trang web đã được xuất bản tĩnh hoặc bản nháp (luôn gắn noindex để tránh trùng lặp SEO).
     */
    public function preview(int $websiteId, StaticSiteCompilerService $compiler, Request $request, ?string $slug = null): Response
    {
        $website = Website::with(['pages', 'publishedSites', 'settings', 'seo', 'domains'])->findOrFail($websiteId);

        $statusValue = $website->status->value;

        if ('published' !== $statusValue && (! Auth::check() || $website->user_id !== Auth::id())) {
            abort(403, 'Website này chưa được xuất bản hoặc bạn không có quyền xem trước.');
        }

        $targetPage = null;
        if ($slug) {
            $cleanSlug = ltrim($slug, '/');
            $targetPage = $website->pages->first(fn ($p) => ltrim((string) $p->slug, '/') === $cleanSlug);
        } elseif ($request->has('page')) {
            $cleanSlug = ltrim((string) $request->query('page'), '/');
            $targetPage = $website->pages->first(fn ($p) => ltrim((string) $p->slug, '/') === $cleanSlug);
        }

        if (! $targetPage) {
            $targetPage = $website->pages->firstWhere('is_home', true) ?: $website->pages->first();
        }

        if (! $targetPage) {
            abort(404, 'Website chưa có trang nào.');
        }

        $compiled = $compiler->compilePage($website, $targetPage, $targetPage->draft_content, isPreview: true);
        $html = $compiled['html'];

        $html = (string) preg_replace_callback('/href="\/([a-zA-Z0-9_\-]+)"/', function ($m) use ($websiteId) {
            return 'href="/builder/preview/' . $websiteId . '/' . $m[1] . '"';
        }, $html);

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
