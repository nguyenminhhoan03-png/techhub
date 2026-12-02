<?php

declare(strict_types=1);

namespace Presentation\Http\Controllers\Web;

use Application\Notification\Services\NotificationService;
use Domain\Showcase\Entities\ProductInquiry;
use Domain\Showcase\Entities\ShowcaseProduct;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class ShowcaseController
{
    public function index(Request $request): View
    {
        $type = $request->query('type');
        $search = trim((string) $request->query('q', ''));

        $query = ShowcaseProduct::query()
            ->where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderByDesc('id');

        if (is_string($type) && '' !== $type && array_key_exists($type, ShowcaseProduct::TYPES)) {
            $query->where('product_type', $type);
        } else {
            $type = null;
        }

        if ('' !== $search) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(12)->withQueryString();

        return view('pages.products.index', [
            'products'   => $products,
            'types'      => ShowcaseProduct::TYPES,
            'activeType' => $type,
            'search'     => $search,
        ]);
    }

    public function show(string $slug): View
    {
        /** @var ShowcaseProduct $product */
        $product = ShowcaseProduct::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = ShowcaseProduct::query()
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('product_type', $product->product_type)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        if ($relatedProducts->isEmpty()) {
            $relatedProducts = ShowcaseProduct::query()
                ->where('is_active', true)
                ->where('id', '!=', $product->id)
                ->orderBy('sort_order')
                ->take(3)
                ->get();
        }

        return view('pages.products.show', [
            'product'         => $product,
            'relatedProducts' => $relatedProducts,
            'channels'        => ProductInquiry::CHANNELS,
        ]);
    }

    public function services(): View
    {
        $customServices = ShowcaseProduct::query()
            ->where('is_active', true)
            ->where('product_type', 'custom_service')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.services.index', [
            'customServices' => $customServices,
            'channels'       => ProductInquiry::CHANNELS,
        ]);
    }

    public function demo(string $slug): View
    {
        if (preg_match('/^[a-z0-9\-]+$/', $slug) !== 1 || ! is_file(public_path("demos/{$slug}/index.html"))) {
            abort(404);
        }

        $product = ShowcaseProduct::query()
            ->where('is_active', true)
            ->where(function ($q) use ($slug): void {
                $q->where('slug', $slug)
                    ->orWhere('demo_url', "/demo/{$slug}")
                    ->orWhere('demo_url', "/demos/{$slug}")
                    ->orWhere('demo_url', "/demos/{$slug}/");
            })
            ->first();

        $hasAdminDemo = is_file(public_path("demos/{$slug}/admin.html"));

        return view('pages.demos.preview', [
            'slug'         => $slug,
            'product'      => $product,
            'hasAdminDemo' => $hasAdminDemo,
        ]);
    }

    public function storeInquiry(Request $request): RedirectResponse
    {
        // Honeypot anti-spam check: silently succeed without saving
        if ('' !== trim((string) $request->input('website_url_hp', ''))) {
            return back()->with('inquiry_success', 'Đã tiếp nhận yêu cầu tư vấn của bạn. Chúng tôi sẽ phản hồi sớm nhất.');
        }

        $validated = $request->validate([
            'showcase_product_id' => ['nullable', 'integer', 'exists:showcase_products,id'],
            'product_name'        => ['nullable', 'string', 'max:255'],
            'selected_package'    => ['nullable', 'string', 'max:255'],
            'customer_name'       => ['required', 'string', 'max:120'],
            'contact_channel'     => ['required', 'string', Rule::in(array_keys(ProductInquiry::CHANNELS))],
            'contact_value'       => ['required', 'string', 'max:150'],
            'budget_range'        => ['nullable', 'string', 'max:100'],
            'message'             => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        if (! empty($validated['showcase_product_id']) && empty($validated['product_name'])) {
            $product = ShowcaseProduct::find((int) $validated['showcase_product_id']);
            if ($product) {
                $validated['product_name'] = $product->name;
            }
        }

        $validated['status'] = 'new';
        $validated['ip_address'] = $request->ip();

        $inquiry = ProductInquiry::create($validated);

        app(NotificationService::class)->notifyAdmins(
            type: 'inquiry',
            title: 'Yêu cầu tư vấn mới: ' . ($inquiry->product_name ?: 'Showcase'),
            body: "{$inquiry->customer_name} ({$inquiry->contact_channel}: {$inquiry->contact_value})",
            actionUrl: route('admin.inquiries.index'),
        );

        return back()->with('inquiry_success', 'Đã gửi yêu cầu tư vấn thành công! Mình sẽ liên hệ lại với bạn qua kênh đã chọn trong thời gian sớm nhất.');
    }
}
