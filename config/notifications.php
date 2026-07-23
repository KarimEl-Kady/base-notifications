<?php

use Local\Notifications\Channels\DatabaseChannel;
use Local\Notifications\Channels\LogChannel;

return [

    /*
    |--------------------------------------------------------------------------
    | Tables
    |--------------------------------------------------------------------------
    |
    | Tables this package owns. `notifications` defaults to `app_notifications`
    | to avoid colliding with Laravel's own database-channel table.
    |
    */

    'tables' => [
        'notifications' => 'app_notifications',
        'preferences' => 'notification_preferences',
    ],

    /*
    |--------------------------------------------------------------------------
    | Channels
    |--------------------------------------------------------------------------
    |
    | Map of channel name => class implementing Contracts\Channel. The host
    | project adds its own (mail, sms, push, slack, ...) by binding a class
    | here. A requested channel with no mapping falls back to `fallback`.
    |
    */

    'channels' => [
        'database' => DatabaseChannel::class,
    ],

    'fallback' => LogChannel::class,

    /*
    |--------------------------------------------------------------------------
    | Preference Default
    |--------------------------------------------------------------------------
    |
    | Whether a channel is considered enabled for a notification type when the
    | owner has no explicit preference row. Opt-out by default.
    |
    */

    'default_enabled' => true,

];
