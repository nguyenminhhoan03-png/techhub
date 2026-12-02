<?php

declare(strict_types=1);

namespace Presentation\Admin\Controllers;

use Application\Notification\Services\NotificationService;
use Domain\Showcase\Entities\ProductInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Presentation\Controller;

class AdminProductInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $query = ProductInquiry::query()->with('product')->orderByDesc('id');

        if (is_string($status) && '' !== $status && array_key_exists($status, ProductInquiry::STATUSES)) {
            $query->where('status', $status);
        }

        $inquiries = $query->paginate(20)->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'statuses'  => ProductInquiry::STATUSES,
            'channels'  => ProductInquiry::CHANNELS,
        ]);
    }

    public function updateStatus(int $id, Request $request): RedirectResponse
    {
        /** @var ProductInquiry $inquiry */
        $inquiry = ProductInquiry::findOrFail($id);

        $validated = $request->validate([
            'status'     => ['required', 'string', Rule::in(array_keys(ProductInquiry::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($validated);

        $statusLabel = ProductInquiry::STATUSES[$inquiry->status] ?? $inquiry->status;
        app(NotificationService::class)->notifyAdmins(
            type: 'inquiry_status',
            title: "Cập nhật yêu cầu #{$inquiry->id}: {$statusLabel}",
            body: "{$inquiry->customer_name} — " . ($inquiry->product_name ?: 'Showcase'),
            actionUrl: route('admin.inquiries.index'),
        );

        return back()->with('success', "Đã cập nhật trạng thái yêu cầu #{$inquiry->id}.");
    }

    public function destroy(int $id): RedirectResponse
    {
        /** @var ProductInquiry $inquiry */
        $inquiry = ProductInquiry::findOrFail($id);
        $inquiry->delete();

        return back()->with('success', "Đã xóa yêu cầu #{$id}.");
    }
}
