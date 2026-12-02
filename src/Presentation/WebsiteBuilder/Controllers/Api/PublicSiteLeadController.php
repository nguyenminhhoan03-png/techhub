<?php

declare(strict_types=1);

namespace Presentation\WebsiteBuilder\Controllers\Api;

use Application\Notification\Services\NotificationService;
use Domain\WebsiteBuilder\Entities\Website;
use Domain\WebsiteBuilder\Entities\WebsiteLead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Presentation\Controller;

class PublicSiteLeadController extends Controller
{
    public function store(int $websiteId, Request $request, NotificationService $notifications): JsonResponse|RedirectResponse
    {
        /** @var Website $website */
        $website = Website::findOrFail($websiteId);

        // Honeypot spam guard
        if ('' !== trim((string) $request->input('hp_field', ''))) {
            return $this->replySuccess($request);
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'phone'         => ['nullable', 'string', 'max:50'],
            'email'         => ['nullable', 'email', 'max:150'],
            'page_slug'     => ['nullable', 'string', 'max:150'],
            'message'       => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $lead = WebsiteLead::create([
            'website_id'    => $website->id,
            'page_slug'     => $validated['page_slug'] ?? null,
            'customer_name' => $validated['customer_name'],
            'phone'         => $validated['phone'] ?? null,
            'email'         => $validated['email'] ?? null,
            'message'       => $validated['message'],
            'status'        => 'new',
            'ip_address'    => $request->ip(),
        ]);

        $contactInfo = trim(($lead->phone ?: '') . ($lead->email ? ' / ' . $lead->email : ''), ' /');
        $notifications->notifyUser(
            userId: (int) $website->user_id,
            type: 'site_lead',
            title: "Khách mới từ {$website->name}",
            body: "{$lead->customer_name}" . ($contactInfo ? " ({$contactInfo})" : ''),
            actionUrl: route('builder.index'),
            sendTelegram: true,
        );

        return $this->replySuccess($request);
    }

    private function replySuccess(Request $request): JsonResponse|RedirectResponse
    {
        $msg = 'Đã gửi thông tin liên hệ thành công! Chúng tôi sẽ phản hồi bạn sớm nhất.';

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => $msg,
            ], 201);
        }

        return back()->with('success', $msg);
    }
}
