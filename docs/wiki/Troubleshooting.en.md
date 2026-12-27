# Troubleshooting

> **Applies to**: 3.3.2 | **Updated**: 2026-12-24 | **Status**: Wiki troubleshooting page
> The Chinese display name is 「管理工具箱」; the English brand remains Admin Kit. Settings entry: **Settings > Admin Kit** (Chinese UI: 设置 > 管理工具箱).

## Plugin name is empty in the plugin list

Confirm `AdminKit/languages/admin-kit-zh_CN.mo` does not translate the English brand `Admin Kit` to an empty string. The Chinese display name is 「管理工具箱」; the English brand keeps its original text by convention.

## Settings page is blank or tabs do not switch

1. Confirm the plugin version is 3.3.2.
2. Clear the browser cache and any cache plugin cache.
3. Check the browser console for JS errors.
4. Confirm all nine tabs load (General, Menu, Cleanup, Performance, Access, Security, Login, Diagnostics, UI customization); the eight settings tabs contain 48 fields (Access 7 / Login 7 / Security 4), and Menu renders independently.
5. Temporarily deactivate other admin customization plugins to rule out conflicts.

## Menus cannot be restored after hiding

1. Visit `wp-admin/options-general.php?page=admin-kit` directly.
2. Open the "Menu" tab, re-check the items, and save.
3. If you still cannot get in, deactivate the plugin or delete the `admin_kit_menu_customizer_settings` database option.

## Login CAPTCHA is not showing

- Confirm "Login CAPTCHA" is enabled (`login.login_captcha`, off by default).
- Confirm PHP has the GD extension installed. When GD is missing, CAPTCHA is neither displayed nor enforced and requests are not rejected; the `captcha_gd_missing` diagnostic is informational only.
- Check whether the server blocks CAPTCHA image requests.

## Can't log in with 2FA

- Confirm the server clock is synchronized; TOTP is time-sensitive.
- Enter the current 6-digit code from your authenticator app or an unused recovery code.
- The 8 recovery codes generated when enabling 2FA are shown only once; if you lose your authenticator, log in with a recovery code first, or have an admin reset 2FA for that account from the user profile page. For a database fallback, clear `admin_kit_two_factor_enabled` / `admin_kit_two_factor_secret` / `admin_kit_two_factor_recovery_codes` together.

## Anonymous REST API returns 403

This is the expected behavior of "Restrict REST API" (`security.restrict_rest_api`). Logged-in users and requests with valid authentication are unaffected; disable the option if it breaks front-end features. If you need to disable REST entirely, still add restrictions at the server level.

## Diagnostics reports WP_DEBUG_DISPLAY is enabled

For production, set this in `wp-config.php`:

```php
define( 'WP_DEBUG_DISPLAY', false );
```

And write errors to the log only. Diagnostics has 6 checks: `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing`, `xmlrpc_open`; the report is cached for 12 hours.

## AJAX requests fail

Check that `admin-ajax.php` is reachable, the request field `action` is one of the 5 actions, the nonce field is `_wpnonce`, the nonce action is `admin_kit_ajax_nonce`, and the account has `manage_options`.

## Database statistics and backup

The dashboard only asynchronously reads read-only statistics for database size, transients, and orphaned postmeta/termmeta. The plugin provides no database backup, restore, or table optimization; use site operations tools for those tasks. No CSP header is sent at runtime either, so do not treat CSP as an implemented security header.
