<?php

namespace Local\Notifications\Tests;

use Illuminate\Database\Eloquent\Model;
use Local\Notifications\Contracts\Notification;

class InvoicePaid implements Notification
{
    public function __construct(
        private int $invoiceId,
        private array $channels = ['database'],
    ) {}

    public function type(): string
    {
        return 'invoice.paid';
    }

    public function channels(Model $notifiable): array
    {
        return $this->channels;
    }

    public function toArray(Model $notifiable): array
    {
        return ['invoice_id' => $this->invoiceId];
    }
}
