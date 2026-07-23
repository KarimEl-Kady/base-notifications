<?php

namespace Local\Notifications\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property string $notifiable_type
 * @property int|string $notifiable_id
 * @property string $type
 * @property array<string, mixed> $data
 * @property \Illuminate\Support\Carbon|null $read_at
 */
class DatabaseNotification extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    public function getTable(): string
    {
        return config('notifications.tables.notifications', 'app_notifications');
    }

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill(['read_at' => $this->freshTimestamp()])->save();
        }
    }
}
