<?php

namespace Local\Notifications\Tests;

use Illuminate\Database\Eloquent\Model;
use Local\Notifications\Contracts\Channel;
use Local\Notifications\Contracts\Notification;

/**
 * Spy channel used to assert delivery without a real transport.
 */
class SpyChannel implements Channel
{
    /** @var array<int, array{notifiable: Model, notification: Notification}> */
    public array $sent = [];

    public function send(Model $notifiable, Notification $notification): void
    {
        $this->sent[] = ['notifiable' => $notifiable, 'notification' => $notification];
    }
}
