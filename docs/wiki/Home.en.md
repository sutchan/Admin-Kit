# Admin Kit Wiki

> **Applies to**: 3.3.2 | **Updated**: 2026-12-24 | **Status**: Wiki home
> The Chinese display name is 「管理工具箱」; the English brand remains Admin Kit. Settings entry: **Settings > Admin Kit** (Chinese UI: 设置 > 管理工具箱).

Admin Kit is an open-source WordPress admin cleanup, menu management, and security hardening plugin. Current version **3.3.2**; requires WordPress 5.0+ and PHP 7.4+; licensed under GPL-2.0-or-later.

## Quick Navigation

- [Installation](Installation.en)
- [Configuration](Configuration.en)
- [FAQ](FAQ.en)
- [Troubleshooting](Troubleshooting.en)
- [GitHub Repository](https://github.com/sutchan/Admin-Kit)
- [Releases](https://github.com/sutchan/Admin-Kit/releases)

## Positioning

Admin Kit addresses cluttered WordPress admin menus, excessive default widgets, unprotected login entry points, and opaque site health status. The plugin never modifies WordPress core files; every feature is controlled by a setting you explicitly enable.

## Core Capabilities

- Drag-and-drop admin menu ordering, move up/down, and show/hide for top-level and submenu items (the Menu tab renders independently); per-role customization of admin appearance, metaboxes, admin bar, and sidebar menu (the `ui` tab).
- Admin bar, dashboard widgets, WordPress logo, and front-end admin bar cleanup.
- Emoji, oEmbed, and Heartbeat performance options plus a built-in cache layer (TTL 60–86400 seconds, default 3600).
- Hide WordPress version, disable XML-RPC, and restrict anonymous REST API requests; permission settings live under `permissions.*`, including admin access restriction and restricted pages.
- Login CAPTCHA, failed-attempt lockout, TOTP two-factor authentication, and login page appearance customization.
- Six diagnostics checks: `php_version`, `wp_version`, `debug_display`, `rest_api_open`, `captcha_gd_missing`, `xmlrpc_open`; report cached for 12 hours.
- Dashboard asynchronously reads **read-only** statistics for database size, transients, and orphaned postmeta/termmeta.
- 5 AJAX actions: `admin_kit_save_menu_customizer`, `admin_kit_reset_menu_customizer`, `admin_kit_export_menu_customizer`, `admin_kit_import_menu_customizer`, `admin_kit_dashboard_stats`.

## Important Boundaries

- No database backup, restore, or table optimization; use site operations or database management tools for those tasks.
- No Content-Security-Policy (CSP) header is sent at runtime; do not treat CSP as an implemented security header.
- When PHP GD is missing, CAPTCHA is neither displayed nor enforced, and login requests are never rejected; the `captcha_gd_missing` diagnostic is informational only.
- Multisite networks are not part of the official test matrix; settings are stored per site with no assumption of network-wide configuration.
- Uninstalling the plugin deletes plugin options, temporary data, user meta, cache directories, and log directory contents; the plugin creates no backup files.

## Content Sources and Guidelines

Wiki page sources live in `docs/wiki/` (`Home.md`, `Installation.md`, `Configuration.md`, `FAQ.md`, `Troubleshooting.md`, `README.md`, plus their `*.en.md` English mirrors). The single authoritative development guideline is [`../../.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md); version history lives in `CHANGELOG.md`.
