# FAQ

> **Applies to**: 3.3.2 | **Updated**: 2026-12-24 | **Status**: Wiki FAQ page
> The Chinese display name is 「管理工具箱」; the English brand remains Admin Kit. Settings entry: **Settings > Admin Kit** (Chinese UI: 设置 > 管理工具箱).

## Does it affect the front end?

It depends on which options you enable. Admin cleanup and menu management affect the admin only; emoji, oEmbed, Heartbeat, the front-end toolbar, version hiding, and REST restrictions may affect the front end or APIs.

## Does it conflict with caching plugins?

Usually there is no direct conflict, but the built-in cache may duplicate page caches or object caches. We recommend turning off the built-in cache on the "Performance" tab.

## How do I restore hidden menus?

Go to Settings > Admin Kit > Menu, re-check the items, and save. The Settings page and the plugin entry are protected. If you cannot access the admin, temporarily deactivate the plugin or delete the `admin_kit_menu_customizer_settings` option in the database.

## Is multisite supported?

Multisite networks are not part of the official test matrix. Single sites work; before enabling on a network, validate menu, permissions, and login features in a staging environment. Settings are stored per site in each site's `admin_kit_settings`, with no assumption of network-wide configuration.

## Does uninstalling delete data?

Yes. `uninstall.php` deletes plugin options, temporary data, user meta, WP-Cron events, the file cache directory, and log directory contents. The plugin creates no database backup files; export your configuration before uninstalling if you need to keep it.

## Is telemetry collected?

No. The plugin sends no site data to external services; logs and diagnostics results stay local.

## Why can't I find the plugin entry?

The entry is registered under the "Settings" menu; it displays as 「管理工具箱」 in Chinese and Admin Kit in English, and requires the `manage_options` capability. If another menu plugin hides it, deactivate the conflicting plugin and try again.

## Does it support database backup?

No. The plugin only shows read-only statistics for database size, transients, and orphaned postmeta/termmeta; use site operations or database management tools for backup, restore, and table optimization.

## Why is the CAPTCHA image not showing?

First confirm `login.login_captcha` is enabled (off by default). If it still does not show, check PHP GD: when GD is missing, `Login_Captcha::init()` does not register `login_form` / `authenticate`, so CAPTCHA is neither displayed nor enforced and requests are not rejected; the `captcha_gd_missing` diagnostic is informational only.

## Can't log in with 2FA?

Confirm the server clock is synchronized and enter the 6-digit code from your authenticator app or an unused recovery code. Enabling 2FA generates 8 one-time recovery codes (shown only once); save them immediately. If you lose your authenticator, log in with a recovery code or regenerate from your profile page using a current code or recovery code. Admins can also reset 2FA for that account from the user profile page.

## Does the plugin send a CSP header?

No. No Content-Security-Policy output exists at runtime; do not treat CSP as a security header implemented by this plugin.

## How are AJAX requests authenticated?

There are 5 actions (`admin_kit_save_menu_customizer`, `admin_kit_reset_menu_customizer`, `admin_kit_export_menu_customizer`, `admin_kit_import_menu_customizer`, `admin_kit_dashboard_stats`). The request field `action` selects the action, the nonce field is `_wpnonce`, the nonce action is `admin_kit_ajax_nonce`, and the required capability is `manage_options`.
