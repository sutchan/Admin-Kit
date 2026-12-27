# Installation

> **Applies to**: 3.3.2 | **Updated**: 2026-12-24 | **Status**: Wiki installation page
> The Chinese display name is 「管理工具箱」; the English brand remains Admin Kit. Settings entry: **Settings > Admin Kit** (Chinese UI: 设置 > 管理工具箱).

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher
- The current user has the `manage_options` capability
- When using the file cache backend, `wp-content/uploads/admin-kit-cache/` must be writable; otherwise switch to the memory/database backend or disable the built-in cache
- Login CAPTCHA requires PHP GD; when GD is missing, CAPTCHA is neither displayed nor enforced and requests are not rejected

## Upload via Admin

1. Download `admin-kit-v3.3.2.zip` from [Releases](https://github.com/sutchan/Admin-Kit/releases).
2. Go to WordPress Admin > Plugins > Add New > Upload Plugin.
3. Choose the ZIP, click "Install Now", then click "Activate".
4. Go to "Settings > Admin Kit".

## Manual Upload

Place the extracted `AdminKit/` directory into `wp-content/plugins/admin-kit/`, then activate the plugin on the Plugins page.

## WP-CLI

```bash
wp plugin install admin-kit.zip --activate
```

WP-CLI is equivalent to the admin upload and manual upload; only the installation entry differs.

## Post-Install Checks

- The "Settings > Admin Kit" entry exists; in the Chinese UI it displays as 「设置 > 管理工具箱」.
- All nine tabs switch correctly: General `general`, Menu `menu`, Cleanup `cleanup`, Performance `performance`, Access `access`, Security `security`, Login `login`, Diagnostics `diagnostics`, UI customization `ui`; the eight settings tabs contain 48 fields in total (Access 7 / Login 7 / Security 4), and Menu renders independently.
- Permission settings live under `permissions.*`: `restrict_admin_access`, `restrict_specific_pages`, `restricted_pages`, `restrict_features`; all are off by default.
- Dashboard statistics load database size, transients, and orphaned postmeta/termmeta; these are read-only statistics and the plugin provides no database backup, restore, or table optimization.
- After switching the site language, the settings page and menu manager texts display completely.
