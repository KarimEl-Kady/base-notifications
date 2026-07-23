<?php

namespace Local\Notifications\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Local\Notifications\Notifier;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name')->nullable();
        });
    }

    private function user(string $name = 'Alice'): NotifiableUser
    {
        return NotifiableUser::create(['name' => $name]);
    }

    public function test_notify_persists_a_database_notification(): void
    {
        $user = $this->user();

        $user->notify(new InvoicePaid(42));

        $this->assertSame(1, $user->notifications()->count());
        $this->assertSame(['invoice_id' => 42], $user->notifications()->first()->data);
        $this->assertSame('invoice.paid', $user->notifications()->first()->type);
    }

    public function test_disabled_preference_suppresses_a_channel(): void
    {
        $user = $this->user();
        $user->setNotificationPreference('invoice.paid', 'database', false);

        $user->notify(new InvoicePaid(1));

        $this->assertSame(0, $user->notifications()->count());
    }

    public function test_channel_is_enabled_by_default_without_a_preference(): void
    {
        $user = $this->user();

        $user->notify(new InvoicePaid(7));

        $this->assertSame(1, $user->notifications()->count());
    }

    public function test_custom_mapped_channel_receives_the_notification(): void
    {
        $spy = new SpyChannel;
        $this->app->instance(SpyChannel::class, $spy);
        config(['notifications.channels.push' => SpyChannel::class]);

        $user = $this->user();
        $user->notify(new InvoicePaid(9, channels: ['database', 'push']));

        $this->assertCount(1, $spy->sent);
        $this->assertSame($user->id, $spy->sent[0]['notifiable']->id);
        $this->assertSame(1, $user->notifications()->count()); // database still fired
    }

    public function test_unmapped_channel_falls_back_without_error(): void
    {
        $user = $this->user();

        // 'sms' has no mapping -> resolves the LogChannel fallback, no exception
        $user->notify(new InvoicePaid(3, channels: ['sms']));

        $this->assertSame(0, $user->notifications()->count());
    }

    public function test_mark_notifications_as_read(): void
    {
        $user = $this->user();
        $user->notify(new InvoicePaid(1));
        $user->notify(new InvoicePaid(2));

        $this->assertSame(2, $user->unreadNotifications()->count());

        $marked = $user->markNotificationsAsRead();

        $this->assertSame(2, $marked);
        $this->assertSame(0, $user->unreadNotifications()->count());
    }

    public function test_notifier_is_a_shared_singleton(): void
    {
        $this->assertSame(app(Notifier::class), app(Notifier::class));
    }
}
