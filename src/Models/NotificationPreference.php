<?php

namespace Local\Notifications\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property string $notifiable_type
 * @property int|string $notifiable_id
 * @property string $type
 * @property string $channel
 * @property bool $enabled
 */
class NotificationPreference extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
        ];
    }

    public function getTable(): string
    {
        return config('notifications.tables.preferences', 'notification_preferences');
    }

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }
}
