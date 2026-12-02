<?php

declare(strict_types=1);

namespace Application\Notification\Services;

use Application\Setting\Services\SettingService;
use Domain\Notification\Entities\UserNotification;
use Domain\User\Entities\User;
use Illuminate\Support\Facades\Http;
use Throwable;

class NotificationService
{
    public function notifyUser(
        int $userId,
        string $type,
        string $title,
        ?string $body = null,
        ?string $actionUrl = null,
        bool $sendTelegram = false,
    ): UserNotification {
        $notification = UserNotification::create([
            'user_id'    => $userId,
            'type'       => $type,
            'title'      => $title,
            'body'       => $body,
            'action_url' => $actionUrl,
        ]);

        if ($sendTelegram) {
            $text = "🔔 *{$title}*\n" . ($body ? "{$body}\n" : '') . ($actionUrl ? "🔗 {$actionUrl}" : '');
            $this->sendTelegramMessage(trim($text));
        }

        return $notification;
    }

    public function notifyAdmins(
        string $type,
        string $title,
        ?string $body = null,
        ?string $actionUrl = null,
        bool $sendTelegram = true,
    ): void {
        $adminIds = User::query()
            ->where('role', 'admin')
            ->pluck('id');

        foreach ($adminIds as $adminId) {
            UserNotification::create([
                'user_id'    => (int) $adminId,
                'type'       => $type,
                'title'      => $title,
                'body'       => $body,
                'action_url' => $actionUrl,
            ]);
        }

        if ($sendTelegram) {
            $text = "🔔 *{$title}*\n" . ($body ? "{$body}\n" : '') . ($actionUrl ? "🔗 {$actionUrl}" : '');
            $this->sendTelegramMessage(trim($text));
        }
    }

    public function sendTelegramMessage(string $text): void
    {
        if (app()->environment('testing')) {
            return;
        }

        $token = trim((string) SettingService::get('telegram_bot_token', ''));
        $chatId = trim((string) SettingService::get('telegram_chat_id', ''));

        if ('' === $token || '' === $chatId) {
            return;
        }

        try {
            Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id'                  => $chatId,
                'text'                     => $text,
                'parse_mode'               => 'Markdown',
                'disable_web_page_preview' => true,
            ]);
        } catch (Throwable) {
            // Never disrupt main request if Telegram API is unreachable
        }
    }
}
