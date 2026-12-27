# Admin Kit API Quick Reference (English)

> **Applies to**: 3.3.2  |  **Last updated**: 2026-12-10  |  **Status**: Quick reference
> The **authoritative HTTP contract** is [`api-interface.md`](api-interface.md) and [`openapi.yaml`](openapi.yaml); this document is a quick reference for global functions, options and core classes, aligned with the authoritative document. The former extension capability spec proposal was removed in the 3.3.2 cleanup; the interfaces remain at specification stage and no forward-looking promises are made here. Development standards live solely in [`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md).
> The Simplified Chinese original is [`api-reference.md`](api-reference.md); when the two diverge, the Chinese original wins.

## Global Function Library (`admin_kit_*` prefix)

Defined in `includes/admin-kit-core-functions.php` and its split libraries (`-settings-` / `-admin-` / `-path-` / `-util-` `-functions.php`):

| Function | Description |
|----------|-------------|
| `admin_kit_get_settings()` | Reads the `admin_kit_settings` option (returns the default structure when unset); memoized per request |
| `admin_kit_update_settings()` | Recursive sanitization → `admin_kit_update_settings` filter → writes the option |
| `admin_kit_load_template()` | Safely loads a template fragment (guarded by `EXTR_SKIP`) |

> The full function list follows the source code; new global functions must use the `admin_kit_` prefix ([`../.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §3).

## Filters

| Hook | Location | Description |
|------|----------|-------------|
| `admin_kit_update_settings` | `admin-kit-core-settings-functions.php` | Fired before a settings write, receiving the fully sanitized settings array; the return value is what gets stored. Third-party plugins can append whitelisted fields or force a configuration value |

## Options

| Key | Structure |
|-----|-----------|
| `admin_kit_settings` | Main settings: `general` / `resources` / `performance` / `menu` / `permissions` / `security` / `login` / `diagnostics` / `user_roles`; the eight settings tabs hold 50 fields, and `menu` is rendered independently |
| `admin_kit_menu_items` | Menu manager item configuration |
| `admin_kit_menu_customizer_settings` | Menu customizer configuration (`menu_items` / `submenu_items` / `submenu_order` / `admin_bar_items` / `menu_order` / `menu_groups`) — the single data source |
| `admin_kit_cache_{key}` | Cache entries of the database backend (`clear( 'database' )` purges them by prefix in batches) |

## AJAX Conventions (Quick Summary)

There are **five actions**: `admin_kit_save_menu_customizer`, `admin_kit_reset_menu_customizer`, `admin_kit_export_menu_customizer`, `admin_kit_import_menu_customizer` and `admin_kit_dashboard_stats`. Unified endpoint `POST /wp-admin/admin-ajax.php`; nonce **field name `_wpnonce`**, nonce **action string `admin_kit_ajax_nonce`**; required capability `manage_options`. Response DTO `AdminKit\AJAX\Response` uses `error_code` from `ADMIN_KIT_Errors` (1001 database / 1002 permission / 1003 invalid input / 1004 file operation / 1005 AJAX / 1006 validation / 1007 authentication / 9999 unknown). The runtime does not send CSP, and the dashboard returns read-only statistics only — no database backup/restore is provided. Request parameters, response examples and error-code details live in [`api-interface.md`](api-interface.md) §3 / §5 and [`openapi.yaml`](openapi.yaml).

## Core Classes (the `AdminKit\Modules\*` authoritative system)

| Class | Responsibility |
|-------|----------------|
| `Modules\Core\Classes\Core` / `Module_Loader` | Plugin bootstrap and module assembly |
| `Modules\Admin\Classes\Menu_Manager` / `Menu_Customizer` / `Permissions` / `User_Roles` / `Login` | Admin menu, admin bar, permissions, roles, login protection |
| `Modules\Admin\Settings\Settings` | Settings page (fields / styles / scripts) |
| `Modules\Utilities\Classes\Cache` | Unified entry point for the three cache tiers (`get/set/delete/clear`) |
| `Modules\Utilities\Classes\Helpers` | Formatting, error responses, logging, validation (`ADMIN_KIT_Errors` is the single source of error codes) |
| `Modules\Utilities\Classes\Resources` / `Diagnostics` | Resource optimization / environment diagnostics (six checks, 12-hour report cache) |

> The old same-named classes under the root `includes/` were archived in 1.9.12 and removed in 3.3.2; they **must not be restored or referenced**.

## Extension API (specification stage)

The former extension registration and lifecycle spec proposal was removed in the 3.3.2 cleanup; a reference implementation is available in [`examples/sample-extension.php`](../examples/sample-extension.php). Until the interfaces land, this document labels them as "specification stage" and no backward compatibility is guaranteed.

---

*This document is updated together with the plugin version; new or changed hooks must be registered here (release self-check list item).*
