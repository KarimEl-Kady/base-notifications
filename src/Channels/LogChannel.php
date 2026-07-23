<?php

namespace Local\Notifications\Channels;

use Illuminate\Database\Eloquent\Model;
use Psr\Log\LoggerInterface;
use Local\Notifications\Contracts\Channel;
use Local\Notifications\Contracts\Notification;

/**
 * Default fallback channel: records the notification to the log. Lets the
 * package stay self-contained — the host swaps in real mail/sms/push channels
 * by mapping them in config('notifications.channels').
 */
class LogChannel implements Channel
{
    public function __construct(protected LoggerInterface $logger) {}

    public function send(Model $notifiable, Notification $notification): void
    {
        $this->logger->info('Notification dispatched via log channel', [
            'type' => $notification->type(),
            'notifiable' => $notifiable->getMorphClass().':'.$notifiable->getKey(),
            'data' => $notification->toArray($notifiable),
        ]);
    }
}
