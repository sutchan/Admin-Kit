# Configuration

> **Applies to**: 3.3.2 | **Updated**: 2026-12-24 | **Status**: Wiki configuration page
> The Chinese display name is 「管理工具箱」; the English brand remains Admin Kit. Settings entry: **Settings > Admin Kit** (Chinese UI: 设置 > 管理工具箱).

The settings page has nine tabs: General `general`, Menu `menu`, Cleanup `cleanup`, Performance `performance`, Access `access`, Security `security`, Login `login`, Diagnostics `diagnostics`, and UI customization `ui`. The `menu` tab is an independently rendered menu manager and is not a settings section; the other eight settings tabs contain 48 fields in total (Access 7 / Login 7 / Security 4).

## General

- Log level: debug, info, notice, warning, error, critical; default `notice`.
- Controls the minimum level written to the plugin log.

## Menu

- Drag top-level menus to reorder, or use the up/down buttons for fine adjustments.
- Unchecking hides top-level menus or submenus; hiding does not affect menu registration or capabilities.
- "Settings" and the plugin's own settings page are protected and cannot be hidden.
- Supports expanding/collapsing submenus, saving, and resetting; saving uses `admin_kit_save_menu_customizer` and stores configuration in `admin_kit_menu_customizer_settings`.

## Cleanup

- Clean admin bar nodes (`general.clean_admin_bar`).
- Remove default dashboard widgets and the welcome panel (`general.clean_dashboard`).
- Hide the WordPress logo (`general.remove_wp_logo`).
- Hide the front-end admin bar (`resources.remove_admin_toolbar`).

## Performance

- Disable WordPress emoji scripts (`resources.disable_emojis`, off by default).
- Disable oEmbed front-end scripts and discovery links (`resources.disable_embed`, off by default).
- Disable Heartbeat API polling (`resources.disable_heartbeat`, off by default).
- Enable the built-in cache and set its TTL: `performance.cache_enabled` (off by default), `performance.cache_expiration` (60–86400 seconds, default 3600).
- If your site already runs a page cache or object cache, keep the built-in cache off to avoid duplicate caching.

## Security

- Hide the WordPress version (`security.hide_wp_version`, off by default).
- Disable XML-RPC (`security.disable_xmlrpc`, off by default).
- Restrict anonymous REST API requests (`security.restrict_rest_api`, off by default); logged-in users are unaffected.
- Permission settings live under `permissions.*`: `restrict_admin_access` (restrict admin access), `restrict_specific_pages` (restrict specific pages), `restricted_pages` (one page slug per line, e.g. `tools.php`), `restrict_features` (restrict privileged features); all are off by default.
- Login CAPTCHA, failed-attempt lockout, and TOTP two-factor authentication live under `login.*`; the 2FA master switch is `security.two_factor_auth`.
- Graphical CAPTCHA depends on PHP GD; when GD is missing, `Login_Captcha::init()` registers no hooks, so CAPTCHA is neither displayed nor enforced and requests are not rejected.
- Login logo, background, header link, title, footer, and body class customization live under `login.login_*`.
- No CSP header is sent at runtime; do not treat CSP as an implemented security header.

## Diagnostics

- Six checks: `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing`, `xmlrpc_open`.
- Severity filter and admin notices (`diagnostics.severity_filter` / `show_warnings`).
- Automatic diagnostics results are cached for 12 hours; `captcha_gd_missing` only notes the missing GD extension and the skipped CAPTCHA validation.

## UI Customization

- Per-role scoped customization of admin appearance, metaboxes, admin bar nodes, and advanced sidebar menu interactions (the `ui` tab); destructive operations provide native confirm dialogs and server-side confirmation parameter validation.

## Database and AJAX Boundaries

- The dashboard only asynchronously reads read-only statistics for database size, transients, and orphaned postmeta/termmeta; no backup, restore, or table optimization is provided.
- 5 AJAX actions: `admin_kit_save_menu_customizer`, `admin_kit_reset_menu_customizer`, `admin_kit_export_menu_customizer`, `admin_kit_import_menu_customizer`, `admin_kit_dashboard_stats`.
- Request field `action`, nonce field `_wpnonce`, nonce action `admin_kit_ajax_nonce`, capability `manage_options`.
