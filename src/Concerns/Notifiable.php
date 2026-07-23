<?php

namespace Local\Notifications\Concerns;

use Illuminate\Database\Eloquent\Relations\MorphMany;
use Local\Notifications\Contracts\Notification;
use Local\Notifications\Models\DatabaseNotification;
use Local\Notifications\Models\NotificationPreference;
use Local\Notifications\Notifier;

/**
 * Give any Eloquent model an inbox and channel preferences:
 *
 *   $user->notify(new InvoicePaid($invoice));
 *   $user->unreadNotifications()->count();
 *   $user->setNotificationPreference('invoice.paid', 'mail', false);
 */
trait Notifiable
{
    public function notify(Notification $notification): void
    {
        app(Notifier::class)->send($this, $notification);
    }

    public function notifications(): MorphMany
    {
        return $this->morphMany(DatabaseNotification::class, 'notifiable')->latest();
    }

    public function unreadNotifications(): MorphMany
    {
        return $this->notifications()->whereNull('read_at');
    }

    public function markNotificationsAsRead(): int
    {
        return $this->unreadNotifications()->update(['read_at' => now()]);
    }

    public function setNotificationPreference(string $type, string $channel, bool $enabled): NotificationPreference
    {
        return NotificationPreference::query()->updateOrCreate(
            [
                'notifiable_type' => $this->getMorphClass(),
                'notifiable_id' => $this->getKey(),
                'type' => $type,
                'channel' => $channel,
            ],
            ['enabled' => $enabled],
        );
    }
}
