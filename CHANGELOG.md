# Changelog

All notable changes to `local/notifications` are documented here. This project
adheres to [Semantic Versioning](https://semver.org/).

## [1.0.0] - 2026-07-23

### Added
- Initial release.
- `Notifier` that fans a notification out to its requested channels, filtered
  by per-owner preferences (config default when none is set).
- `Contracts\Notification` and `Contracts\Channel` — the host defines concrete
  notifications and transports.
- Built-in `DatabaseChannel` (persists to `app_notifications`) and a
  `LogChannel` fallback for unmapped channels.
- `Notifiable` trait: `notify()`, `notifications()`, `unreadNotifications()`,
  `markNotificationsAsRead()`, `setNotificationPreference()`.
- `DatabaseNotification` and `NotificationPreference` models with configurable
  table names.
- Migrations for `app_notifications` and `notification_preferences`.
- Auto-discovered `NotificationServiceProvider`.
- Orchestra Testbench test suite.
