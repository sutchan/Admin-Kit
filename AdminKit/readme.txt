=== Admin Kit ===
Contributors: xepin
Tags: admin, cleanup, performance, security, menu
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.3.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A comprehensive WordPress admin cleanup and optimization plugin.

== Description ==

Admin Kit helps you keep your WordPress dashboard fast, clean and secure:

* Clean up redundant admin menu items, admin bar nodes and dashboard widgets.
* Reduce front-end script overhead (emoji, oEmbed, Heartbeat) with individual toggles.
* Harden the backend: login CAPTCHA, failed-attempt lockout, TOTP two-factor, XML-RPC and REST API restrictions.
* Reorder or hide admin menus, and restrict admin pages and privileged capabilities by role.
* Customize the admin UI by role: hide update notices, screen options and help tabs, set footer/CSS, trim feed/WLW/RSD links, hide Appearance menu actions and the permalink button, and load login-page CSS.
* Read-only dashboard statistics for database size, transients and orphaned metadata.
* Diagnostics panel with six site-health checks and severity filtering.
* Developer-friendly extension API.

= Contribute =

Development and issue tracking take place on GitHub:
https://github.com/sutchan/Admin-Kit

== Installation ==

1. Upload the `admin-kit` folder to the `/wp-content/plugins/` directory.
2. Activate "Admin Kit" through the "Plugins" menu in WordPress.
3. Open Settings > Admin Kit (Chinese UI: 设置 > 管理工具箱), review the defaults, and enable the options you need.

== Screenshots ==

1. Security settings tab — hide the WP version, disable XML-RPC, restrict anonymous REST requests, and opt in to TOTP two-factor authentication.
2. Menu tab — reorder and hide admin menus; the Settings entry and this plugin page stay protected.

== Frequently Asked Questions ==

= Does the plugin work on multisite? =

Yes. Settings are stored per site, and uninstalling removes plugin data for every
site in the network. Automated integration tests currently focus on single-site
installations; network activation is supported but should be verified against your
own staging environment.

= Will cleanup delete content I need? =

The plugin does not provide database backup, restore or table optimization, and
it never deletes posts, comments or media. Dashboard statistics are read-only
(database size, transients, orphaned postmeta/termmeta). Use your own backup and
database tooling for any cleanup outside the plugin.

= Are the cleanup features enabled by default? =

No. Behavior-changing features are opt-in on new installations. The plugin only
registers the dashboard overview widget and exposes the Diagnostics panel by
default; admin cleanup, front-end script removal, caching, access restrictions,
security hardening and login protection must be enabled explicitly.

== Privacy ==

Admin Kit does not send any data to external servers and does not include
tracking, analytics or third-party scripts. Everything it records stays on your
own site:

* Login attempt counters (IP address and username), CAPTCHA state and two-factor
  throttling counters are stored in WordPress transients with a fixed expiry.
* Two-factor secrets, recovery-code hashes and per-user preferences are stored in
  user meta.
* Optional error logs are written to `wp-content/uploads/admin-kit-logs` with a
  site-specific filename suffix and are never transmitted anywhere.

All options, transients, user meta, scheduled events and log/cache directories are
removed when the plugin is uninstalled.

== Changelog ==

= 3.3.2 =
* Docs: readme.txt changelog brought up to date with 3.2.5, 3.3.0 and 3.3.1; the Chinese installation entry now matches the Chinese display name (管理工具箱).

= 3.3.1 =
* i18n(zh_CN): the Chinese display name is now 管理工具箱 (zh_CN.po and MO for msgid "Admin Kit"); compound strings, the English brand, plugin header Plugin Name and slug admin-kit are unchanged.
* Docs: 18 Chinese documents aligned to the new display name while preserving English branding, historical rename records and technical identifiers.

= 3.3.0 =
* Feature: destructive actions now show an explicit warning and require secondary confirmation via native window.confirm, stating the consequences and irreversibility; cancelling aborts the action. Covers menu reset, hide all menus, custom menu item deletion, toolbar node deletion and administrator reset of another user's 2FA.
* Security: standalone irreversible actions (menu reset / settings import / 2FA reset) also require an explicit server-side confirmation parameter (admin_kit_confirm=1 or admin_kit_two_factor_confirm=1); requests without confirmation are rejected without changing data.
* Tested: PHPUnit 192 tests / 1529 assertions; i18n catalogs synchronized at 319 entries.

= 3.2.5 =
* Fix: database cache batch DELETE now invalidates the alloptions object cache, so get_option() in the same request no longer returns deleted cache entries.
* Fix: admin toolbar href inputs use type="text" instead of type="url", so # placeholder values do not trigger browser validation that blocks the entire settings form; URLs remain sanitized server-side with esc_url_raw().
* Tested: PHPUnit 187 tests / 1515 assertions.

= 3.2.4 =
* Performance: database cache clearing now deletes in batches with one DELETE ... WHERE option_name IN (...) per 500 entries instead of one delete_option() per entry, cutting database round-trips from O(entries) to O(entries/500).
* Performance: expired-cache cleanup now pages by option_id cursor, so it scans the whole cache prefix instead of re-reading the same first 500 rows; the per-run ceiling is now Cache::CACHE_CLEANUP_BATCH_LIMIT (1000 batches, 500k entries).
* Performance: batched deletes invalidate the options object cache per option name, so a persistent object cache cannot serve removed entries.
* Benchmark: clearing 10,000 expired entries dropped from 17,049 ms to 934 ms on the SQLite stress fixture; clearing the whole database cache of 10,000 entries takes 798 ms.
* Tested: PHPUnit 185 tests / 1509 assertions.

= 3.2.3 =
* Fix: the Metabox discovery panel and the diagnostics health notice now check admin_kit_get_settings_capability() instead of hard-coding manage_options, matching the settings page, its save path and the AJAX endpoints. With the switch off they remain administrator-only.
* Tested: PHPUnit 181 tests / 901 assertions.

= 3.2.2 =
* Fix: a delegated account could open the settings page but its save request was rejected by WordPress core ("You need a higher level of permission"). The plugin now filters option_page_capability_admin-kit so saving follows admin_kit_get_settings_capability(), matching the page guard and the menu/Metabox/toolbar AJAX checks.
* Refactor: the three settings-capability helpers moved to includes/admin-kit-core-capability-functions.php; no non-vendor PHP file exceeds 200 lines again.
* Docs: English and Chinese docs realigned to 9 tabs (including Admin UI), 8 settings sections and 50 settings fields.
* Tested: PHPUnit 179 tests / 897 assertions.
= 3.2.1 =
* Feature: optional settings-page capability switch (off by default) so site owners can delegate the settings page and the menu/Metabox/toolbar AJAX endpoints to a whitelisted capability such as edit_pages; with the switch off everything stays restricted to manage_options and unknown values fall back to manage_options.
* Fix: the 3.2.0 package was built before this feature landed; 3.2.1 re-releases the same feature set with the capability switch included.
* Tested: PHPUnit 177 tests / 893 assertions, PHPCS 0 errors / 0 warnings, Plugin Check 0 errors, coverage 71.80%.

= 3.2.0 =
* Feature: new "Admin UI" settings tab with role scoping, 15 appearance toggles, admin footer/title/CSS controls, head cleanup and login CSS.
* Feature: Metabox Manager to hide, rename or collapse dashboard widgets and post editor boxes.
* Feature: Admin Toolbar customizer with ordering, hiding, renaming, links, parent/child nodes, custom nodes and admin/front-end context.
* Feature: advanced menu manager with cross-parent submenu drag, custom links, separators, custom submenu items and bulk hide.
* Fix: menu group logic moved to its own trait; no runtime PHP file exceeds 200 lines.
* Tested: PHPUnit 172 tests / 868 assertions, PHPCS 0 errors / 0 warnings, coverage 71.80%.

= 3.1.1 =
* Fix: file-cache reads fall back to the default value instead of passing `false` to `json_decode()`; cache directory and salt lookups are memoized per request and recover if the directory is removed.
* Fix: login attempt logging and cleanup tolerate non-scalar usernames; menu import accepts only known keys; settings rendering coerces array/object values to strings; radio fields now expose semantic IDs.
* Fix: log fields strip all control characters, CAPTCHA URLs use `wp_login_url()` instead of the request Host, and recursive sanitization rejects non-scalar values safely.
* Refactor: split four files above 200 lines into task traits; no non-vendor PHP file exceeds 200 lines.
* Tested: PHPUnit 130 tests / 496 assertions, PHPCS 0 errors / 0 warnings.

= 3.1.0 =
* Feature: two-factor authentication now generates eight one-time recovery codes. Codes are shown once, stored only as password hashes, and can replace the 6-digit code at login.
* Feature: recovery codes can be regenerated from the profile page with a current code; disabling or admin-resetting 2FA clears all codes. The TOTP secret is no longer shown again after activation.
* Security: recovery-code attempts share the existing 5-attempt / 15-minute throttle, and disabling 2FA requires a valid current code or unused recovery code.

= 3.0.1 =
* Fix: menu customizer hidden admin-bar nodes were re-added as empty nodes; legacy menu settings were migrated from the wrong array level.
* Fix: login lockout windows no longer slide forward under persistent object caching; username, email and raw login keys are all cleared after a successful login.
* Fix: added TOTP verification throttling (5 failed codes per IP and user in 15 minutes) and retained an administrator reset path for lost authenticators.
* Fix: legacy user-meta migration no longer deletes old keys for other users when any user already has the new key.
* Fix: cache is disabled by default, its cron event is removed when disabled, and cache/log filenames include a site-specific secret suffix to prevent direct download on Nginx.
* Fix: SQLite no longer triggers an `information_schema` query on the dashboard; settings sanitization preserves scalar types; login header filters tolerate `null` at both the delegation and implementation layers.
* Fix: the legacy settings-filter bridge stays registered after the migration marker is written, so `wpak_update_settings` / `wpca_update_settings` callbacks keep working.
* Fix: removed the deprecated `X-XSS-Protection` header and hardened log fields against newline injection.
* Tested: PHPUnit 122 tests / 460 assertions, PHPCS 0 errors / 0 warnings, WordPress 7.1.5 smoke test.

= 3.0.0 =
* Changed: plugin renamed to Admin Kit; slug and text domain are now `admin-kit`, and the plugin folder on WordPress.org is `admin-kit`.
* Refactor: internal prefixes changed from `wpak_*` / `WPAK_*` to `admin_kit_*` / `ADMIN_KIT_*` across functions, constants, class names, namespaces, file names, handles, DOM ids, AJAX actions, cron hooks and filters.
* Compatibility: existing options, user meta, transients, cache/log directories and cron hooks are migrated automatically on upgrade, for both 2.x (`wpak_*`) and 1.x (`wpca_*`) installs; the legacy `wpak_update_settings` and `wpca_update_settings` filters are bridged for one release.
* Compatibility: the legacy `wpak_client_ip` filter is bridged to the new `admin_kit_client_ip` filter for one release.
* Changed: the Chinese display name is now 「Admin Kit」, and the settings entry is Settings > Admin Kit.

= 2.0.1 =
* Added: "Show Dashboard Widget" toggle under General, so the dashboard widget can be removed instead of always being registered.
* Added: `wpak_client_ip` filter, so sites behind a reverse proxy or CDN can report the real visitor IP to the login lockout counter.
* Fix: login lockout accepts only valid IP addresses; malformed `REMOTE_ADDR` values no longer create lockout entries.
* Docs: installation entry corrected to Settings > Admin Kit.

= 2.0.0 =
* Refactor: internal prefixes changed from `wpca_*` / `WPCA_*` to `wpak_*` / `WPAK_*` across functions, constants, file names, handles, DOM ids, AJAX actions, cron hooks and filters.
* Compatibility: existing options, user meta, transients, cache/log directories and cron hooks are migrated automatically on upgrade; the legacy `wpca_update_settings` filter is bridged for one release.

= 1.11.2 =
* Changed: plugin renamed to Admin Kit Chan; slug and text domain are now `admin-kit-chan`.
* Fix: English and Chinese translation catalogs recompiled under the new text domain.

= 1.11.1 =
* Changed: plugin renamed to Admin Clean Kit; slug and text domain are now `admin-clean-kit`.
* Fix: error logs are written to `uploads/wpak-logs`, file cache falls back to the system temp directory, and the plugin no longer writes inside its own folder; uninstall cleans both new and legacy locations.
* Fix: removed the deprecated Google Charts QR helper, so no external URL is generated and TOTP secrets never leave the site.
* Fix: health-check notice is limited to the plugin settings screen, is dismissible and links to the Diagnostics tab.
* Fix: translation calls use the literal `admin-clean-kit` text domain.

= 1.10.7 =
* Fix: plugin-header description translation, numeric setting validation, login isolation (IP + username attempts and IP + fingerprint captcha), prepared SQL in the uninstaller, and URL/version fallbacks.
* Docs: clarified that database management is read-only dashboard statistics; no backup, restore or table optimization is provided.

For older releases and the full changelog, see CHANGELOG.md in the plugin repository:
https://github.com/sutchan/Admin-Kit/blob/main/CHANGELOG.md

== Upgrade Notice ==

= 3.3.0 =
Destructive actions now require explicit secondary confirmation before they run. Existing settings are preserved; no manual migration required.

= 3.2.0 =
New Admin UI tab adds role-scoped appearance controls, Metabox Manager, Admin Toolbar customizer and advanced menu interactions. Existing settings are preserved; open the Dashboard or a post editor once to discover Metaboxes.

= 3.1.1 =
Reliability update: safer cache reads, login input guards, menu-import allowlist, semantic settings IDs and stricter log sanitization. No manual migration required.

= 3.1.0 =
Two-factor authentication now includes one-time recovery codes. Existing 2FA users can generate codes from their profile page with a current authenticator code. No manual migration required.

= 3.0.1 =
Security and reliability update: fixes menu migration, login lockout and 2FA throttling, cache defaults, SQLite dashboard queries and log/cache file exposure. No manual migration required.

= 3.0.0 =
Renamed to Admin Kit with a new slug, text domain and internal prefixes; settings, 2FA bindings, cache and logs are migrated automatically, but bookmarks to the old settings URL must be updated.

= 2.0.1 =
Dashboard widget can now be turned off, and CDN sites can report the real visitor IP to the login lockout.

= 2.0.0 =
Internal prefixes migrated to wpak; settings and 2FA bindings are preserved automatically.

= 1.11.2 =
Renamed to Admin Kit Chan with a new slug and text domain; update bookmarks to the new settings URL.

= 1.11.1 =
Renamed to Admin Clean Kit with a new slug and text domain; logs move to uploads and the external QR helper is removed.

= 1.10.7 =
Recommended: fixes login isolation, numeric setting validation and plugin-header translation; database features remain read-only statistics.
