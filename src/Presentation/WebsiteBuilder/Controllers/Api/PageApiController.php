<?php

declare(strict_types=1);

namespace Presentation\WebsiteBuilder\Controllers\Api;

use Application\WebsiteBuilder\Actions\AutosavePageAction;
use Application\WebsiteBuilder\Exceptions\OptimisticLockConflictException;
use Domain\WebsiteBuilder\Entities\Page;
use Domain\WebsiteBuilder\Entities\PageVersion;
use Domain\WebsiteBuilder\Entities\Website;
use Domain\WebsiteBuilder\Enums\PageStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Presentation\Controller;
use Presentation\WebsiteBuilder\Requests\AutosavePageRequest;

class PageApiController extends Controller
{
    /**
     * Tải dữ liệu trang để khởi tạo Canvas trong Visual Editor (chỉ chủ sở hữu).
     */
    public function show(int $id, Request $request): JsonResponse
    {
        $page = Page::with(['website.settings', 'website.seo'])->findOrFail($id);

        if ($page->website->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'id'               => $page->id,
                'ulid'             => $page->ulid,
                'title'            => $page->title,
                'slug'             => $page->slug,
                'is_home'          => $page->is_home,
                'meta_title'       => $page->meta_title,
                'meta_description' => $page->meta_description,
                'og_image_url'     => $page->og_image_url,
                'noindex'          => $page->noindex,
                'draft_content'    => $page->draft_content,
                'version_number'   => $page->version_number,
                'status'           => $page->status->value,
                'website'          => $page->website,
                'updated_at'       => $page->updated_at->toIso8601String(),
            ],
        ]);
    }

    /**
     * Autosave nội dung canvas kèm kiểm tra xung đột Optimistic Lock (chỉ chủ sở hữu).
     */
    public function autosave(int $id, AutosavePageRequest $request, AutosavePageAction $action): JsonResponse
    {
        $page = Page::with('website:id,user_id')->findOrFail($id);

        if ($page->website->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền chỉnh sửa trang này.');
        }

        $newContent = (array) $request->validated('content_json');
        $baseVersion = (int) $request->validated('base_version');

        try {
            $updatedPage = $action->execute($page, $newContent, $baseVersion);

            return response()->json([
                'success' => true,
                'message' => 'Lưu bản thảo tự động thành công!',
                'data'    => [
                    'page_id'            => $updatedPage->id,
                    'new_version_number' => $updatedPage->version_number,
                    'updated_at'         => $updatedPage->updated_at->toIso8601String(),
                ],
            ]);
        } catch (OptimisticLockConflictException $e) {
            return response()->json([
                'success' => false,
                'error'   => 'VERSION_CONFLICT',
                'message' => $e->getMessage(),
                'data'    => [
                    'server_version_number' => $e->currentVersionNumber,
                    'latest_content'        => $e->latestContent,
                ],
            ], 409);
        }
    }

    /**
     * Tạo trang mới cho website từ Visual Editor (chỉ chủ sở hữu website).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'website_id' => 'required|exists:websites,id',
            'title'      => 'required|string|max:100',
            'slug'       => 'required|string|max:100',
        ]);

        $website = Website::where('user_id', (int) $request->user()->id)->findOrFail((int) $validated['website_id']);

        $slug = $this->ensureUniqueSlug($website->id, Str::slug((string) $validated['slug']) ?: 'page');

        $page = Page::create([
            'ulid'           => (string) Str::ulid(),
            'website_id'     => $website->id,
            'title'          => $validated['title'],
            'slug'           => $slug,
            'is_home'        => false,
            'meta_title'     => $validated['title'] . ' - ' . $website->name,
            'draft_content'  => [
                'gjs_html' => '<section style="padding: 100px 20px; text-align: center;"><h1 style="font-size: 38px; font-weight: 800; color: #0f172a; margin-bottom: 16px;">' . e($validated['title']) . '</h1><p style="color: #64748b; font-size: 18px;">Bắt đầu thiết kế trang của bạn bằng cách kéo thả các khối bên trái vào đây.</p></section>',
                'gjs_css'  => '',
            ],
            'version_number' => 1,
            'status'         => PageStatus::DRAFT,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tạo trang mới thành công!',
            'data'    => $page,
        ], 201);
    }

    /**
     * Cập nhật tiêu đề, slug, trang chủ và thông tin SEO riêng từng trang.
     */
    public function update(int $id, Request $request): JsonResponse
    {
        /** @var Page $page */
        $page = Page::with('website:id,user_id')->findOrFail($id);

        if ($page->website->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền chỉnh sửa trang này.');
        }

        $validated = $request->validate([
            'title'            => ['sometimes', 'required', 'string', 'max:200'],
            'slug'             => ['sometimes', 'required', 'string', 'max:150'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'og_image_url'     => ['nullable', 'string', 'max:600'],
            'noindex'          => ['sometimes', 'boolean'],
            'is_home'          => ['sometimes', 'boolean'],
        ]);

        DB::transaction(function () use ($page, $validated): void {
            if (isset($validated['slug'])) {
                $cleanSlug = Str::slug((string) $validated['slug']) ?: 'page';
                $validated['slug'] = $this->ensureUniqueSlug($page->website_id, $cleanSlug, $page->id);
            }

            if (! empty($validated['is_home'])) {
                Page::query()
                    ->where('website_id', $page->website_id)
                    ->where('id', '!=', $page->id)
                    ->update(['is_home' => false]);
            }

            $page->update($validated);
        });

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật thông tin & SEO trang!',
            'data'    => $page->fresh(),
        ]);
    }

    /**
     * Nhân bản trang hiện tại (Duplicate Page).
     */
    public function duplicate(int $id, Request $request): JsonResponse
    {
        /** @var Page $page */
        $page = Page::with('website:id,user_id')->findOrFail($id);

        if ($page->website->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền nhân bản trang này.');
        }

        $newSlug = $this->ensureUniqueSlug($page->website_id, $page->slug . '-copy');

        $copy = Page::create([
            'ulid'             => (string) Str::ulid(),
            'website_id'       => $page->website_id,
            'title'            => $page->title . ' (Bản sao)',
            'slug'             => $newSlug,
            'is_home'          => false,
            'meta_title'       => $page->meta_title,
            'meta_description' => $page->meta_description,
            'og_image_url'     => $page->og_image_url,
            'noindex'          => $page->noindex,
            'draft_content'    => $page->draft_content,
            'version_number'   => 1,
            'status'           => PageStatus::DRAFT,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã nhân bản trang thành công!',
            'data'    => $copy,
        ], 201);
    }

    /**
     * Xóa trang (không cho xóa nếu là trang duy nhất còn lại).
     */
    public function destroy(int $id, Request $request): JsonResponse
    {
        /** @var Page $page */
        $page = Page::with('website:id,user_id')->findOrFail($id);

        if ($page->website->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền xóa trang này.');
        }

        $totalPages = Page::query()->where('website_id', $page->website_id)->count();
        if ($totalPages <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể xóa trang duy nhất của website.',
            ], 422);
        }

        $wasHome = $page->is_home;
        $websiteId = $page->website_id;
        $page->delete();

        if ($wasHome) {
            $fallback = Page::query()->where('website_id', $websiteId)->orderBy('id')->first();
            if ($fallback) {
                $fallback->update(['is_home' => true]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa trang.',
        ]);
    }

    /**
     * Danh sách lịch sử phiên bản đã xuất bản của trang (Rollback).
     */
    public function versions(int $id, Request $request): JsonResponse
    {
        /** @var Page $page */
        $page = Page::with('website:id,user_id')->findOrFail($id);

        if ($page->website->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền xem lịch sử trang này.');
        }

        $versions = PageVersion::query()
            ->where('page_id', $page->id)
            ->orderByDesc('id')
            ->take(20)
            ->get(['id', 'version_number', 'commit_message', 'created_at']);

        return response()->json([
            'success' => true,
            'data'    => $versions,
        ]);
    }

    /**
     * Khôi phục trang về một phiên bản đã lưu trước đó.
     */
    public function restoreVersion(int $id, int $versionId, Request $request): JsonResponse
    {
        /** @var Page $page */
        $page = Page::with('website:id,user_id')->findOrFail($id);

        if ($page->website->user_id !== (int) $request->user()->id) {
            abort(403, 'Bạn không có quyền khôi phục trang này.');
        }

        /** @var PageVersion $version */
        $version = PageVersion::query()
            ->where('page_id', $page->id)
            ->findOrFail($versionId);

        $page->update([
            'draft_content'  => $version->content_json,
            'version_number' => $page->version_number + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Đã khôi phục phiên bản v{$version->version_number}!",
            'data'    => [
                'new_version_number' => $page->version_number,
                'draft_content'      => $page->draft_content,
            ],
        ]);
    }

    private function ensureUniqueSlug(int $websiteId, string $baseSlug, ?int $ignorePageId = null): string
    {
        $slug = $baseSlug;
        $counter = 1;

        while (
            Page::query()
                ->where('website_id', $websiteId)
                ->where('slug', $slug)
                ->when(null !== $ignorePageId, fn ($q) => $q->where('id', '!=', $ignorePageId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-" . $counter++;
        }

        return $slug;
    }
}
