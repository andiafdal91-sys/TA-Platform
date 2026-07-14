<?php

return [
    'calendar' => [
        'enabled' => env('CALENDAR_ENABLED', false),
        'driver' => env('CALENDAR_DRIVER', 'google'),
    ],

    'whatsapp' => [
        'enabled' => env('WHATSAPP_API_ENABLED', false),
        'token' => env('WHATSAPP_API_TOKEN'),
        'phone_id' => env('WHATSAPP_API_PHONE_ID'),
    ],

    'teams' => [
        'enabled' => env('TEAMS_WEBHOOK_ENABLED', false),
        'webhook_url' => env('TEAMS_WEBHOOK_URL'),
    ],
];
