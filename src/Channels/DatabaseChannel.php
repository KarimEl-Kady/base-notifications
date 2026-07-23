<?php

namespace Local\Notifications\Channels;

use Illuminate\Database\Eloquent\Model;
use Local\Notifications\Contracts\Channel;
use Local\Notifications\Contracts\Notification;
use Local\Notifications\Models\DatabaseNotification;

class DatabaseChannel implements Channel
{
    public function send(Model $notifiable, Notification $notification): void
    {
        DatabaseNotification::query()->create([
            'notifiable_type' => $notifiable->getMorphClass(),
            'notifiable_id' => $notifiable->getKey(),
            'type' => $notification->type(),
            'data' => $notification->toArray($notifiable),
        ]);
    }
}
