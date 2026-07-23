<?php

namespace Local\Notifications;

use Illuminate\Contracts\Container\Container;
use Illuminate\Database\Eloquent\Model;
use Local\Notifications\Channels\LogChannel;
use Local\Notifications\Contracts\Channel;
use Local\Notifications\Contracts\Notification;
use Local\Notifications\Models\NotificationPreference;

class Notifier
{
    public function __construct(protected Container $container) {}

    /**
     * Send a notification to a notifiable over each of its requested channels
     * that the owner's preferences (or the config default) leave enabled.
     */
    public function send(Model $notifiable, Notification $notification): void
    {
        foreach ($notification->channels($notifiable) as $name) {
            if ($this->enabled($notifiable, $notification->type(), $name)) {
                $this->channel($name)->send($notifiable, $notification);
            }
        }
    }

    protected function enabled(Model $notifiable, string $type, string $channel): bool
    {
        $preference = NotificationPreference::query()
            ->where('notifiable_type', $notifiable->getMorphClass())
            ->where('notifiable_id', $notifiable->getKey())
            ->where('type', $type)
            ->where('channel', $channel)
            ->first();

        if ($preference !== null) {
            return (bool) $preference->enabled;
        }

        return (bool) config('notifications.default_enabled', true);
    }

    protected function channel(string $name): Channel
    {
        $map = (array) config('notifications.channels', []);
        $class = $map[$name] ?? config('notifications.fallback', LogChannel::class);

        return $this->container->make($class);
    }
}
