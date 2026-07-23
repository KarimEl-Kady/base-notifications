# Notifications

Database / in-app **notifications** with **per-owner channel preferences**. A
reusable local path package shared across platforms built from the `proj-base`
foundation, developed in its own repository and pulled into a host project's
`app/Vendor/Notifications` via `git subtree`.

## Install into a proj-base project

```bash
php artisan vendor:install git@github.com:KarimEl-Kady/base-notifications.git --as=Notifications
composer update local/notifications --no-interaction
php artisan migrate
```

The provider is auto-discovered. Publish the config to add channels or rename
tables:

```bash
php artisan vendor:publish --tag=notifications-config
```

## Concepts

- **Notification** (`Contracts\Notification`) — a class *you* write describing a
  `type()`, the `channels()` it wants, and its `toArray()` payload.
- **Channel** (`Contracts\Channel`) — a transport. `database` ships built in; a
  `log` fallback handles any channel you haven't mapped. Add `mail`, `sms`,
  `push`, … by mapping a class in `config('notifications.channels')`.
- **Preferences** — per owner + type + channel toggles. Absent a row, the
  `default_enabled` config value decides.

## Usage

Make a model notifiable:

```php
use Local\Notifications\Concerns\Notifiable;

class User extends Model
{
    use Notifiable;
}
```

Define a notification:

```php
use Illuminate\Database\Eloquent\Model;
use Local\Notifications\Contracts\Notification;

class InvoicePaid implements Notification
{
    public function __construct(private int $invoiceId) {}

    public function type(): string { return 'invoice.paid'; }

    public function channels(Model $notifiable): array { return ['database', 'mail']; }

    public function toArray(Model $notifiable): array { return ['invoice_id' => $this->invoiceId]; }
}
```

Send and read:

```php
$user->notify(new InvoicePaid($invoice->id));

$user->unreadNotifications()->count();
$user->notifications()->latest()->get();
$user->markNotificationsAsRead();

// let the user opt out of a channel for a type
$user->setNotificationPreference('invoice.paid', 'mail', false);
```

Register a real transport in `config/notifications.php`:

```php
'channels' => [
    'database' => \Local\Notifications\Channels\DatabaseChannel::class,
    'mail' => \App\Notifications\Channels\MailChannel::class, // implements Contracts\Channel
],
```

The package never imports host (`App\`) classes — notifications and transports
are yours, wired in by config and contracts.

## Config (`config/notifications.php`)

| Key | Default | Purpose |
| --- | --- | --- |
| `tables.notifications` | `app_notifications` | Inbox table (avoids clashing with Laravel's own `notifications`) |
| `tables.preferences` | `notification_preferences` | Preferences table |
| `channels` | `['database' => …]` | Name → `Contracts\Channel` class map |
| `fallback` | `LogChannel::class` | Used when a requested channel isn't mapped |
| `default_enabled` | `true` | Whether a channel fires when no preference row exists |

## Development

```bash
composer install
composer test
```
