<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;

/**
 * Sends in-app notifications and queues reminders across channels
 * (email / Teams / WhatsApp handled by ReminderService + queued jobs).
 */
class NotificationService
{
    public function send(User $user, string $title, string $message, string $type): AppNotification
    {
        return AppNotification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }
}
