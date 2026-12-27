# Admin Kit API 文档（设计层合并版）

> **状态**：历史/设计层规范（1.8.5 基线）　|　**适用基线**：2.0.0　|　**更新日期**：2026-12-10
> **历史/设计层规格提示**：本文记录当时需求，不代表当前运行期；当前实现以 `AdminKit/includes/modules/` 为准，现行 HTTP 权威契约见 [`docs/api-interface.md`](../../api-interface.md) 与 [`docs/openapi.yaml`](../../openapi.yaml)，速查见 [`docs/api-reference.md`](../../api-reference.md)。数据库备份、恢复、表优化与自定义 REST 路由均未实现；当前对外接口仅为 5 个 AJAX action。
> 本文描述 API 设计约定，**运行期实际端点以 `AdminKit/includes/ajax/` 与 `Module_Loader` 注册清单为准**（部分设计中的 `Gateway_Base`/`Module_*` 骨架类未落地）。
> 版本历史以根 `CHANGELOG.md` 为准；开发规范以 [`../../../.github/CONTRIBUTING.md`](../../../.github/CONTRIBUTING.md) 为准。

## 1. 概述与基本信息

Admin Kit API 提供编程接口用于自动化配置与扩展插件。

| 维度 | 约定 |
|------|------|
| API 版本 | 与插件版本同源，唯一来源为根 `VERSION`（派生到插件头 `Version:` 与 `ADMIN_KIT_VERSION`）；变更记录见根 `CHANGELOG.md`，本文不写死版本号以避免漂移 |
| 全局函数 | `admin_kit_` 前缀，直接可用（§3） |
| 模块化类（设计） | `AdminKit\Modules\<Domain>\Classes\Module_<Name>`；旧式 `AdminKit\Core` / `Menu_Manager` / `Permissions` / `Login` 已迁移至模块化架构，下版删除 |
| AJAX 网关（设计） | `AdminKit\AJAX\Gateway_Base`（统一 nonce + capability 校验）；**禁止裸 `add_action('wp_ajax_*')`** |

## 2. AJAX 接口标准（历史设计契约）

> 以运行期 AJAX 注册与 [`docs/api-interface.md`](../../api-interface.md) §3 为准；早期原型目录已移除。

- 请求：`add_action('wp_ajax_<action>', ...)`，请求体 `action=<action>`；nonce 字段名 **`_wpnonce`**（前端经 `wp_nonce_field('admin_kit_ajax_nonce', '_wpnonce')` 注入），nonce action **`admin_kit_ajax_nonce`**（全局唯一）；权限 `current_user_can('manage_options')`（公开 handler 除外）。
- 成功响应：`{ "success": true, "data": { /* 业务负载 */ } }`；失败响应：`{ "success": false, "data": { "message": "<code>" } }`。

| code | HTTP | 含义 |
|------|------|------|
| `invalid_nonce` | 403 | nonce 校验失败 |
| `forbidden` | 403 | 权限不足 |
| `unknown_action` | 404 | action 未注册 |
| `unknown_task` / `invalid_option` | 400 | 业务参数非法 |

### 2.1 设计阶段 action 一览（未落地，仅历史需求）

| action | 模块 | 说明 |
|--------|------|------|
| `admin_kit_dashboard_scan` | Dashboard | 一键体检，返回 metrics |
| `admin_kit_cleanup_run` | Cleanup | 执行清理，参数 `task` |
| `admin_kit_perf_toggle` | Performance | 切换优化项，参数 `option`/`value` |
| `admin_kit_security_save` | Security | 保存菜单可见性，参数 `menus` |
| `admin_kit_db_backup` | Database | 备份数据库 |
| `admin_kit_db_optimize` | Database | 优化数据表 |
| `admin_kit_diag_run` | Diagnostics | 运行环境诊断 |
| `admin_kit_settings_save` | Settings | 保存全局设置，参数 `settings`（JSON） |
| `admin_kit_settings_load` | Settings | 读取全局设置 |

### 2.2 业务数据结构（Schema）

| 模块 | 关键字段 | 类型约束 |
|------|----------|----------|
| Dashboard.metrics | `{label, count, level}` | level ∈ success/warning/danger/info |
| Cleanup.task | `{id, label, count, risk}` | risk ∈ low/medium/high |
| Performance.option | `{id, label, on}` | on: bool |
| Security.menu | `{slug, label, visible, system}` | system: bool |
| Database.table | `{name, rows, size, overhead}` | size/overhead: string |
| Diagnostics.check | `{label, value, status, advice}` | status ∈ success/warning/danger |
| Settings.config | `{general, performance, menu}` | 见下 |

```ts
type SettingsConfig = {
  general: { keep_revisions: number; auto_cleanup: boolean };
  performance: { disable_emojis: boolean; lazy_images: boolean; minify_html: boolean };
  menu: { [slug: string]: boolean };
}
```

写入前递归 `sanitize_settings`（`Module_Base` 提供）；存储于 `wp_options` 键 `admin_kit_settings`，菜单可见性另存 `admin_kit_menu_visibility`；保存时合并默认值（业务规则 R4）。

## 3. 全局函数 API

定义于 `includes/admin-kit-core-functions.php` 及其拆分库（`-settings-` / `-admin-` / `-path-` / `-util-` `-functions.php`）。现行实现以源码为准；`$key` 缺省时返回完整关联数组，设置不存在时返回 `$default`。

| 函数签名 | 返回 | 用途 |
|----------|------|------|
| `admin_kit_get_settings($key='', $default=false)` | mixed | 获取插件设置值或数组 |
| `admin_kit_update_settings($settings)` | bool | 更新插件设置（递归消毒 → 过滤器 → 写 option） |
| `admin_kit_get_database_settings($key='', $default=false)` | mixed | 获取数据库设置值或数组 |
| `admin_kit_get_performance_settings($key='', $default=false)` | mixed | 获取性能设置值或数组 |
| `admin_kit_current_user_can()` | bool | 检查当前用户是否有访问 Admin Kit 功能的权限 |
| `admin_kit_get_plugin_url($path='')` | string | 获取插件 URL（含可选相对路径） |
| `admin_kit_get_plugin_dir($path='')` | string | 获取插件目录路径（含可选相对路径） |
| `admin_kit_get_asset_url($asset_path='')` | string | 获取完整资源 URL |
| `admin_kit_get_template_path($template_name)` | string | 获取完整模板路径 |
| `admin_kit_load_template($template_name, $args=array())` | void | 加载模板，`$args` 为可选传入参数 |
| `admin_kit_admin_notice($message, $type='info')` | void | 显示管理通知（`success`/`error`/`warning`/`info`） |
| `admin_kit_get_version()` | string | 获取插件版本号 |
| `admin_kit_is_debug()` | bool | 检查调试模式 |
| `admin_kit_log($message, $context='general')` | void | 记录调试日志 |
| `admin_kit_sanitize_array($data)` | array | 净化数组数据 |
| `admin_kit_get_current_tab($default='dashboard')` | string | 获取当前标签 |
| `admin_kit_get_settings_url($tab='')` | string | 获取设置页面 URL |
| `admin_kit_is_settings_page()` | bool | 检查当前页是否为 Admin Kit 设置页 |
| `admin_kit_get_menu_slug()` | string | 获取插件菜单 slug |
| `admin_kit_get_text_domain()` | string | 获取插件文本域 |
| `admin_kit_is_wp_version_gte($version)` | bool | 检查 WP 版本 ≥ 指定版本 |
| `admin_kit_get_admin_page_title($tab='')` | string | 获取管理页面标题 |

## 4. 模块类 API（历史设计签名）

现行运行期体系为 `AdminKit\Modules\*`（核心类速查见 [`docs/api-reference.md`](../../api-reference.md)）；下列为 1.8.5 设计层签名，仅作历史参考。

| 类与方法 | 返回 | 用途 |
|----------|------|------|
| `AdminKit\Menu_Manager::getInstance()` | `AdminKit\Menu_Manager` | 菜单管理器单例 |
| `...->get_menu_items()` | array | 获取所有顶级菜单和子菜单 |
| `...->save_menu_items($menu_items)` | array | 保存菜单项目，返回 `array('success'=>bool,'message'=>string)` |
| `...->apply_role_based_menu_restrictions()` | void | 应用角色基础菜单限制 |
| `AdminKit\Permissions::getInstance()` | `AdminKit\Permissions` | 权限管理器单例 |
| `...->has_feature_permission($feature, $user_id=null)` | bool | 检查用户功能权限（`$user_id` 默认当前用户） |
| `...->get_user_permissions($user_id=null)` | array | 获取用户权限信息（功能权限、角色和能力） |
| `AdminKit\Login::getInstance()` | `AdminKit\Login` | 登录管理器单例 |
| `...->generate_two_factor_secret($user_id)` | mixed | 为用户生成 2FA 密钥 |
| `...->get_qr_code_url($user_id)` | string | 获取 2FA QR 码 URL |
| `...->verify_two_factor_code($code, $user_id)` | bool | 验证 6 位 2FA 认证代码 |
| `AdminKit\Performance::getInstance()` | `AdminKit\Performance` | 性能管理器单例 |
| `AdminKit\Database::getInstance()` | `AdminKit\Database` | 数据库管理器单例 |
| `AdminKit\Core::getInstance()` | `AdminKit\Core` | 核心类单例 |
| `...->activate()` / `...->deactivate()` | void | 激活 / 停用插件 |

## 5. 应用场景（历史示例）

```php
// 获取并更新插件设置
$settings = admin_kit_get_settings();
$settings['general']['clean_admin_bar'] = 1;
$settings['menu']['simplify_admin_menu'] = 1;
admin_kit_update_settings( $settings );

// 为用户生成 2FA 密钥与 QR 码（设计层类，现行以 Modules\Admin\Classes\Login 为准）
$user_id = get_current_user_id();
AdminKit\Login::getInstance()->generate_two_factor_secret( $user_id );
$qr_code_url = AdminKit\Login::getInstance()->get_qr_code_url( $user_id );
echo '<img src="' . esc_url( $qr_code_url ) . '" alt="Two-factor Authentication QR Code" />';

// 检查用户功能权限
if ( AdminKit\Permissions::getInstance()->has_feature_permission( 'manage_options' ) ) {
    echo 'You have permission to manage options.';
}
```

## 6. 最佳实践、FAQ 与支持

- **最佳实践**：调用 API 前检查权限；验证所有输入格式与类型；处理可能的错误；避免在循环中频繁调用 API（考虑缓存）；确保 WordPress / PHP 版本兼容。
- **FAQ**：API 返回异常时检查 WP/PHP 版本兼容、插件是否已激活、用户权限、输入参数格式与类型及 WordPress 错误日志；2FA 异常时检查是否已启用、是否生成密钥、认证码是否正确及服务器时间是否准确。
- **版本历史**：1.8.3（2026-08-08，增补 AJAX 标准与设置结构）｜1.8.1（2026-05-17，修复诊断模块 API 引用）｜1.8.0（2026-01-02，补齐实际函数）｜1.7.15（2025-11-30，初版）。后续版本以根 `CHANGELOG.md` 为准。
- **支持与反馈**：GitHub Issues https://github.com/sutchan/Admin-Kit/issues ；项目文档 https://github.com/sutchan/Admin-Kit/tree/main/docs 。
- **许可证**：GPLv2 或更高版本。
