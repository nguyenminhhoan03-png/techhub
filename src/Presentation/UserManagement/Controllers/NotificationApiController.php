<?php

declare(strict_types=1);

namespace Presentation\UserManagement\Controllers;

use Domain\Notification\Entities\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Presentation\Controller;

class NotificationApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        $items = UserNotification::query()
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->take(15)
            ->get()
            ->map(fn (UserNotification $n): array => [
                'id'         => $n->id,
                'type'       => $n->type,
                'title'      => $n->title,
                'body'       => $n->body,
                'action_url' => $n->action_url,
                'is_read'    => null !== $n->read_at,
                'created_at' => $n->created_at?->diffForHumans(),
            ]);

        $unreadCount = UserNotification::query()
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'data'    => [
                'unread_count'  => $unreadCount,
                'notifications' => $items,
            ],
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $userId = (int) $request->user()->id;

        UserNotification::query()
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu tất cả thông báo là đã đọc.',
        ]);
    }
}
