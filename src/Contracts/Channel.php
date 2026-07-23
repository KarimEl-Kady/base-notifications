<?php

namespace Local\Notifications\Contracts;

use Illuminate\Database\Eloquent\Model;

interface Channel
{
    /**
     * Deliver a notification to the notifiable over this channel.
     */
    public function send(Model $notifiable, Notification $notification): void;
}
