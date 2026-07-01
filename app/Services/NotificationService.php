<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected ?string $telegramToken;
    protected ?string $telegramChatId;

    public function __construct()
    {
        $this->telegramToken = env('TELEGRAM_BOT_TOKEN');
        $this->telegramChatId = env('TELEGRAM_CHAT_ID');
    }

    /**
     * Send Check-in notification message.
     */
    public function sendCheckInNotification(User $user, string $time, string $status): void
    {
        $statusText = ($status === 'late') ? "🔴 Kech qolib keldi" : "🟢 Keldi (O'z vaqtida)";
        
        $message = "🔔 *DAVOMAT BILDIRISHNOMASI*\n\n"
                 . "👤 *F.I.SH.:* {$user->name}\n"
                 . "🔑 *Rol:* " . ucfirst($user->role) . "\n"
                 . "🕒 *Kirish vaqti:* {$time}\n"
                 . "📊 *Holat:* {$statusText}\n"
                 . "📅 *Sana:* " . date('Y-m-d');

        $this->sendNotification($user, $message);
    }

    /**
     * Send Check-out notification message.
     */
    public function sendCheckOutNotification(User $user, string $time): void
    {
        $message = "🔔 *DAVOMAT BILDIRISHNOMASI*\n\n"
                 . "👤 *F.I.SH.:* {$user->name}\n"
                 . "🔑 *Rol:* " . ucfirst($user->role) . "\n"
                 . "🕒 *Chiqish vaqti:* {$time}\n"
                 . "📊 *Holat:* 🔵 Chiqib ketdi\n"
                 . "📅 *Sana:* " . date('Y-m-d');

        $this->sendNotification($user, $message);
    }

    /**
     * Dispatch notification message across configured channels.
     */
    protected function sendNotification(User $user, string $message): void
    {
        // 1. Log simulation (Always run)
        Log::info("Notification sent for User {$user->id} ({$user->name}): \n{$message}");

        // 2. Send Telegram notification if configured
        if ($this->telegramToken && $this->telegramChatId) {
            try {
                Http::post("https://api.telegram.org/bot{$this->telegramToken}/sendMessage", [
                    'chat_id' => $this->telegramChatId,
                    'text' => $message,
                    'parse_mode' => 'Markdown'
                ]);
            } catch (\Exception $e) {
                Log::error("Failed to send Telegram notification: " . $e->getMessage());
            }
        }

        // 3. SMS simulation
        // (Insert third party SMS gateway integration here in production)
        Log::debug("SMS Notification simulated for user: {$user->email}");

        // 4. Email simulation
        // (Insert Mail facade call here in production)
        Log::debug("Email Notification simulated for user: {$user->email}");
    }
}
