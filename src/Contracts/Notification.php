<?php

namespace Local\Notifications\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * A notification the host application defines and sends. Kept as a plain
 * contract so the package never needs to know about concrete notifications.
 */
interface Notification
{
    /**
     * Stable machine key for this notification type, e.g. "invoice.paid".
     * Used for preference lookups and as the stored type.
     */
    public function type(): string;

    /**
     * Channel names this notification wants to go out on, e.g.
     * ['database', 'mail']. Filtered against the owner's preferences.
     *
     * @return array<int, string>
     */
    public function channels(Model $notifiable): array;

    /**
     * Serializable payload persisted/sent for this notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(Model $notifiable): array;
}
