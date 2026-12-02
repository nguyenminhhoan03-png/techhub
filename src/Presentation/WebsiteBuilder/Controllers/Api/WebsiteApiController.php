<?php

declare(strict_types=1);

namespace Presentation\WebsiteBuilder\Controllers\Api;

use Application\WebsiteBuilder\Actions\CreateWebsiteAction;
use Application\WebsiteBuilder\Services\Compiler\StaticSiteCompilerService;
use Domain\WebsiteBuilder\Entities\Website;
use Domain\WebsiteBuilder\Entities\WebsiteLead;
use Domain\WebsiteBuilder\Entities\WebsiteSeo;
use Domain\WebsiteBuilder\Entities\WebsiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Presentation\Controller;
use Presentation\WebsiteBuilder\Requests\CreateWebsiteRequest;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class WebsiteApiController extends Controller
{
    /**
     * Lấy danh sách website của người dùng đang đăng nhập.
     */
    public function index(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $websites = Website::with(['settings', 'seo'])
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data'    => $websites->items(),
            'meta'    => [
                'current_page' => $websites->currentPage(),
                'total'        => $websites->total(),
                'per_page'     => $websites->perPage(),
            ],
        ]);
    }

    /**
     * Tạo website mới với trang chủ và mẫu ngành nghề (nếu chọn).
     */
    public function store(CreateWebsiteRequest $request, CreateWebsiteAction $action): JsonResponse
    {
        $userId = (int) $request->user()->id;
        $name = (string) $request->validated('name');
        $subdomain = $request->validated('subdomain');
        $customDomain = $request->validated('custom_domain');
        $template = $request->validated('template');

        $website = $action->execute(
            userId: $userId,
            name: $name,
            subdomain: $subdomain ? (string) $subdomain : null,
            templateKey: ($template && 'default' !== $template) ? (string) $template : null,
            customDomain: $customDomain ? (string) $customDomain : null,
        );

        return response()->json([
            'success' => true,
            'message' => 'Tạo website thành công!',
            'data'    => $website,
        ], 201);
    }

    /**
     * Chi tiết website kèm các trang con, settings và SEO (chỉ chủ sở hữu).
     */
    public function show(int $id, Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $website = Website::with(['pages', 'settings', 'seo', 'domains'])
            ->where('user_id', $userId)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data'    => $website,
        ]);
    }

    /**
     * Cập nhật cài đặt chung, Theme CSS, Tracking Scripts và SEO mặc định của Website.
     */
    public function updateSettings(int $id, Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        /** @var Website $website */
        $website = Website::where('user_id', $userId)->findOrFail($id);

        $validated = $request->validate([
            'name'             => ['sometimes', 'required', 'string', 'min:2', 'max:150'],
            'favicon_url'      => ['nullable', 'string', 'max:500'],
            'custom_css'       => ['nullable', 'string', 'max:50000'],
            'custom_js_head'   => ['nullable', 'string', 'max:20000'],
            'custom_js_body'   => ['nullable', 'string', 'max:20000'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords'    => ['nullable', 'string', 'max:500'],
            'og_image_url'     => ['nullable', 'string', 'max:600'],
        ]);

        if (isset($validated['name'])) {
            $website->update(['name' => $validated['name']]);
        }

        WebsiteSetting::updateOrCreate(
            ['website_id' => $website->id],
            array_filter([
                'favicon_url'    => $validated['favicon_url'] ?? null,
                'custom_css'     => $validated['custom_css'] ?? null,
                'custom_js_head' => $validated['custom_js_head'] ?? null,
                'custom_js_body' => $validated['custom_js_body'] ?? null,
            ], static fn (mixed $v): bool => null !== $v),
        );

        WebsiteSeo::updateOrCreate(
            ['website_id' => $website->id],
            array_filter([
                'meta_title'       => $validated['meta_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'meta_keywords'    => $validated['meta_keywords'] ?? null,
                'og_image_url'     => $validated['og_image_url'] ?? null,
            ], static fn (mixed $v): bool => null !== $v),
        );

        return response()->json([
            'success' => true,
            'message' => 'Đã lưu cài đặt website & SEO!',
            'data'    => $website->fresh(['settings', 'seo']),
        ]);
    }

    /**
     * Xóa website thuộc sở hữu người dùng.
     */
    public function destroy(int $id, Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        /** @var Website $website */
        $website = Website::where('user_id', $userId)->findOrFail($id);
        $website->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa website thành công.',
        ]);
    }

    /**
     * Đóng gói toàn bộ website tĩnh (HTML, sitemap.xml, robots.txt) thành file ZIP tải về.
     */
    public function exportZip(int $id, Request $request, StaticSiteCompilerService $compiler): BinaryFileResponse
    {
        $userId = (int) $request->user()->id;

        /** @var Website $website */
        $website = Website::with(['pages', 'settings', 'seo', 'domains'])
            ->where('user_id', $userId)
            ->findOrFail($id);

        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'techhub_export_' . $website->id . '_' . uniqid() . '.zip';

        $zip = new ZipArchive();
        if (true !== $zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE)) {
            abort(500, 'Không thể khởi tạo file nén ZIP.');
        }

        foreach ($website->pages as $page) {
            $compiled = $compiler->compilePage($website, $page, $page->draft_content);
            $fileName = $page->is_home ? 'index.html' : "{$page->slug}.html";
            $zip->addFromString($fileName, $compiled['html']);
        }

        $zip->addFromString('sitemap.xml', $compiler->generateSitemapXml($website));
        $zip->addFromString('robots.txt', $compiler->generateRobotsTxt($website));
        $zip->close();

        return response()->download($tmpPath, "{$website->subdomain}.zip", [
            'Content-Type' => 'application/zip',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Lấy danh sách khách hàng liên hệ từ biểu mẫu trên website.
     */
    public function leads(int $id, Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        /** @var Website $website */
        $website = Website::where('user_id', $userId)->findOrFail($id);

        $leads = WebsiteLead::query()
            ->where('website_id', $website->id)
            ->orderByDesc('id')
            ->take(50)
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $leads,
        ]);
    }
}
