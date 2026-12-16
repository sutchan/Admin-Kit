# 后台界面定制（Admin UI Customization）规范

> **适用基线**：3.1.1　|　**更新日期**：2026-12-13　|　**状态**：P1 已实现，P2/P3 待办
>
> 本文定义 Admin Kit 的后台界面定制能力，功能参考 WordPress.org 插件 [WP Admin UI Customize](https://cn.wordpress.org/plugins/wp-admin-ui-customize/) 1.5.14 的公开功能。**只借鉴产品行为，不复制其代码**；实现必须落在 `AdminKit\Modules\Admin\Classes` 权威体系内。

## 1. 背景与目标

Admin Kit 已具备菜单清理、菜单定制（排序/显示隐藏/重置/导入导出）、登录页定制、安全加固等能力，但缺少面向“后台工作界面”的细粒度控制。本规范补齐以下目标：

- 按**角色作用域**应用后台定制，避免影响不需要定制的用户。
- 减少后台视觉与操作噪音：更新通知、屏幕选项、帮助标签、页脚文案、后台标题、后台自定义 CSS。
- 控制站点 head 与外观菜单中的冗余入口。
- 管理仪表盘与文章编辑页的 Metabox（隐藏/改名/折叠/排序）。
- 可视化定制管理工具栏与侧边菜单（排序、改名、隐藏、自定义链接、分组）。
- 提供登录页 CSS、设置页 capability、多站点基础支持。

**非目标**：不做前台主题定制；不接管 WordPress 核心更新机制；不修改其他插件的代码；不引入 WAUC 的任何 PHP/JS 源码；不实现每角色独立配置（后续可选）。

## 2. 总体设计

### 2.1 设置入口

新增第 9 个设置 Tab `ui`（后台显示名“界面定制”/“Admin UI”），归入 `admin_kit_settings['ui']` 分组。简单开关和标量字段走现有设置 API；复杂结构化规则使用独立 option，避免把 JSON 塞进设置字段：

| 数据 | 存储 |
|------|------|
| 角色作用域、开关、文案、CSS URL | `admin_kit_settings['ui']` |
| Metabox 规则（仪表盘/文章类型） | `admin_kit_ui_metabox_rules` |
| 管理工具栏节点 | `admin_kit_ui_admin_bar_items` |
| 侧边菜单自定义项 | 复用现有 `admin_kit_settings['menu_items']` / `menu_groups` |

所有结构化 option 必须经过 `sanitize_*` 白名单清洗，并由具备 `manage_options` 的用户保存。

### 2.2 角色作用域

- 字段 `role_scope`：多行文本，每行一个角色 slug（如 `editor`、`shop_manager`），也接受逗号分隔；空值表示“所有已登录用户”。
- 作用域只影响**后台界面**（菜单、仪表盘、Metabox、管理栏、后台 chrome）。
- 前台 head 精简、登录页 CSS 属于全站行为，不受角色作用域限制。
- 角色判断使用 `wp_get_current_user()->roles` 与清洗后的 slug 求交集；`manage_options` 用户不自动豁免（除非其角色在作用域内），避免“管理员永远看不到效果”的误判。

### 2.3 模块结构

新增 `AdminUi` 模块，注册于 `Module_Loader` 的 `$admin_modules`。为满足单文件 ≤200 行：

```
modules/admin/classes/
├── class-admin-kit-admin-ui.php            # 单例、设置读取、角色判断、钩子注册
├── class-admin-kit-admin-ui-admin-tasks.php  # 后台 chrome / 外观菜单 / 文章编辑 / 登录 CSS
└── class-admin-kit-admin-ui-site-tasks.php   # 前台 head 精简
```

后续 Metabox 管理器、管理工具栏、侧边菜单高级交互各自新增独立类（`AdminUi_Metabox`、`AdminUi_Admin_Bar`、`AdminUi_Menu`），不得把逻辑堆回主类。

### 2.4 安全与兼容

- 所有输出转义：URL 用 `esc_url`，文本用 `wp_kses_post` / `esc_html`，CSS 选择器为静态字符串。
- 所有钩子先判断设置与角色作用域，关闭时零副作用。
- 不移除核心 hook 之外的其他插件 hook；head 精简只移除 WordPress 核心默认输出。
- 兼容 WordPress 5.0+ / PHP 7.4+；不依赖 jQuery。
- 多站点：先保证单站点行为；网络后台菜单定制作为后续任务，不阻塞 P1。

## 3. 功能需求

### 3.1 P1：角色作用域与后台外观（R-UI-01 ~ R-UI-12）

| 编号 | 需求 | 行为 | 验收 |
|------|------|------|------|
| R-UI-01 | 角色作用域 | 按 `role_scope` 决定后台定制是否对当前用户生效 | 选中 editor 时仅 editor 看到效果；空值所有登录用户生效 |
| R-UI-02 | 更新通知 | 隐藏核心/插件/主题更新提示（`#update-nag, .update-nag`） | 开关开启后后台不再显示更新 nag |
| R-UI-03 | 屏幕选项 | 隐藏“屏幕选项”按钮 | `screen_options_show_screen` 返回 false 且不报错 |
| R-UI-04 | 帮助标签 | 移除当前屏幕帮助标签 | `WP_Screen::remove_help_tabs()` 生效 |
| R-UI-05 | 后台页脚 | 自定义页脚文案，支持 HTML（白名单） | 空值保留默认；有值显示自定义文案 |
| R-UI-06 | 后台 CSS | 加载外部 CSS URL | 合法 URL 在后台加载；非法 URL 忽略 |
| R-UI-07 | 后台标题 | 移除 `<title>` 中的 “— WordPress” | 浏览器标题不再带 WordPress 后缀 |
| R-UI-08 | Feed 链接 | 移除 `feed_links` / `feed_links_extra` | 前台 head 不再输出对应 link |
| R-UI-09 | wlwmanifest/RSD | 移除 `wlwmanifest_link` / `rsd_link` | 前台 head 不再输出 |
| R-UI-10 | 外观菜单 | 隐藏“新建菜单”“删除菜单”入口 | 外观 → 菜单对应入口消失 |
| R-UI-11 | 固定链接按钮 | 隐藏文章编辑页“更改固定链接” | `get_sample_permalink_html` 输出不含 `change-permalinks` |
| R-UI-12 | 登录 CSS | 加载登录页自定义 CSS URL | 登录页加载合法 URL，非法忽略 |

### 3.2 P2：Metabox 管理器（R-UI-13 ~ R-UI-16）

| 编号 | 需求 | 行为 | 验收 |
|------|------|------|------|
| R-UI-13 | 仪表盘 Metabox 发现 | 在 `wp_dashboard_setup` 收集所有已注册 widget | 列表含核心与插件 widget，含 id/title/context |
| R-UI-14 | 仪表盘隐藏/改名 | 按 widget id 隐藏或改名 | 隐藏后不渲染；改名后标题替换 |
| R-UI-15 | 文章/页面/CPT Metabox | 按 post type + metabox id 隐藏、改名、默认折叠 | 编辑页对应 metabox 不显示/标题变化/默认折叠 |
| R-UI-16 | 评论保留 | 隐藏讨论 Metabox 时，新文章仍按默认评论状态保存 | 新文章 `comment_status` 与站点默认一致 |

结构化规则 `admin_kit_ui_metabox_rules` 形如：

```php
[
  'dashboard' => [ 'dashboard_activity' => [ 'hidden' => 1, 'title' => '' ] ],
  'post'      => [ 'post' => [ 'authordiv' => [ 'hidden' => 1, 'title' => '作者', 'closed' => 1 ] ] ],
]
```

### 3.3 P2：管理工具栏（R-UI-17 ~ R-UI-19）

| 编号 | 需求 | 行为 | 验收 |
|------|------|------|------|
| R-UI-17 | 节点发现 | 收集 `$wp_admin_bar->get_nodes()`，区分前台/后台 | 列表含核心与插件节点 |
| R-UI-18 | 排序/隐藏/改名 | 拖拽排序、隐藏、改名、父子层级 | 前台与后台分别生效 |
| R-UI-19 | 自定义节点 | 新增链接、分组、最多 4 级子菜单、新窗口 | 节点按配置渲染，URL 经 `esc_url` |

存储于 `admin_kit_ui_admin_bar_items`，保存时递归清洗 `id/parent/title/href/group/meta`。

### 3.4 P3：侧边菜单高级与登录/权限（R-UI-20 ~ R-UI-24）

| 编号 | 需求 | 行为 | 验收 |
|------|------|------|------|
| R-UI-20 | 跨父级拖拽 | 子菜单可拖到其他父级下 | 保存后菜单顺序与父级正确 |
| R-UI-21 | 菜单改名/分隔线/自定义 URL | 复用现有 `menu_items` / `menu_groups` 后端能力并在 UI 暴露 | 改名、分隔线、自定义链接可见 |
| R-UI-22 | 清空当前菜单 | 一键清空当前角色可见菜单 | 操作前确认，可重置恢复 |
| R-UI-23 | 登录页 Logo/标题/图片 | 复用现有登录设置，补充 CSS 与标题 | 登录页显示配置值 |
| R-UI-24 | 设置页 capability | 可选开关 + 白名单能力（`manage_options` / `list_users` / `edit_others_posts` / `edit_pages` / `publish_pages`），作用于设置页注册、渲染守卫与设置页相关 AJAX（菜单定制、Metabox、管理工具栏） | 默认关闭且默认 `manage_options`；非法值回退默认；开关关闭时行为与旧版一致 |

多站点网络后台菜单定制（R-UI-25）列入 P3 后续，单独评估。

## 4. 交互与文案

- Tab 顺序：常规 / 菜单 / 清理 / 性能 / 权限 / 安全 / 登录 / 诊断 / **界面定制**。
- 每个开关必须有 `description` 说明影响范围；涉及前台的开关明确标注“前台生效”。
- 角色作用域放在 Tab 顶部，说明“留空 = 所有登录用户；仅影响后台界面”。
- 危险操作（清空菜单）必须二次确认，并提供重置/导入恢复路径。
- 所有新字符串使用 `admin-kit` 文本域，同步 `languages/admin-kit.pot` 与 `zh_CN`。

## 5. 测试与验收

- 单元测试：设置字段数量与 Tab 数量断言同步；角色作用域解析；CSS/标题/页脚过滤；head 移除动作。
- 集成验证：在 `.tmp/wp-runtime/wordpress` 启用插件，分别以 administrator/editor 登录验证作用域；检查前台 head、登录页、文章编辑页。
- 回归：现有 160 tests / 720 assertions 全通过；PHPCS 0 error/0 warning；PHP lint 通过；CI 11 job 全绿。
- 性能：所有钩子仅在后台或 `wp_head` 早期执行，单次请求新增查询不超过 1 次（设置已缓存于 `admin_kit_get_settings()`）。

## 6. 实施分期

| 阶段 | 内容 | 状态 |
|------|------|------|
| P1 | 第 9 个 Tab、角色作用域、R-UI-02 ~ R-UI-12 | 已完成（3.1.1 起随 CI 全绿发布） |
| P2 | Metabox 管理器（R-UI-13 ~ R-UI-17）、管理工具栏（R-UI-18 ~ R-UI-19） | 已完成（3.2.0） |
| P3 | 侧边菜单高级交互（R-UI-20 ~ R-UI-22）、登录 CSS（R-UI-23）、设置页 capability（R-UI-24） | 已完成（3.2.0）；多站点网络菜单（R-UI-25）仍待单独评估 |

## 7. 相关文档

- 任务清单：[`docs/tasks.md`](../../tasks.md) 的 AUI 系列
- 设置架构：[`docs/specs/plugin-architecture/`](../plugin-architecture/)
- 菜单定制：[`docs/specs/menu-customization/`](../menu-customization/)
- 安全基线：[`docs/specs/security-enhancement/`](../security-enhancement/)
