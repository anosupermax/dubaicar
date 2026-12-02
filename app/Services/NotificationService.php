<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function send(User $user, string $title, string $body, string $type = 'info', ?string $link = null): void
    {
        $user->notify(new \App\Notifications\PortalNotification($title, $body, $type, $link));
        Log::info("Notification [{$type}] to {$user->email}: {$title}");
    }

    /** Interface-ready stubs for future providers (do NOT hard-code a vendor). */
    public function viaWhatsApp(string $phone, string $message): bool
    {
        Log::info("WhatsApp (provider-pending) to {$phone}: {$message}");
        return true;
    }

    public function viaSms(string $phone, string $message): bool
    {
        Log::info("SMS (provider-pending) to {$phone}: {$message}");
        return true;
    }
}
