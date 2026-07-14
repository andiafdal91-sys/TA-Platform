<?php

namespace App\Services;

use App\Models\Interview;

/**
 * Thin wrapper around Outlook / Google Calendar APIs.
 * MVP ships with a no-op/log implementation so the app runs without
 * calendar credentials configured; swap in real Graph/Google clients
 * via config('services.calendar.driver') for production.
 */
class CalendarService
{
    public function createEvent(Interview $interview): ?string
    {
        if (! config('services.calendar.enabled')) {
            return null;
        }

        // TODO: call Microsoft Graph or Google Calendar API here, invite
        // $interview->interviewer and $interview->candidate, return the
        // provider's event id so it can be updated/cancelled later.
        return 'stub-event-'.$interview->id;
    }

    public function cancelEvent(?string $eventId): void
    {
        if (! $eventId || ! config('services.calendar.enabled')) {
            return;
        }

        // TODO: call provider's delete/cancel endpoint.
    }
}
