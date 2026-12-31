# 管理工具箱项目进度快照

> **适用基线**：3.3.2　|　**更新日期**：2026-12-24　|　**状态**：现行快照（进度与风险速览）
> 本文面向团队成员快速了解当前进展与风险点；完整任务明细以 [`tasks.md`](tasks.md) 与 [`tasks-done.md`](tasks-done.md) 为准，版本变更历史以根 [`CHANGELOG.md`](../CHANGELOG.md) 为准。

## 目录

1. [已完成事项](#1-已完成事项)
2. [进行中事项](#2-进行中事项)
3. [下一步计划](#3-下一步计划)
4. [已知坑（已知问题与注意事项）](#4-已知坑已知问题与注意事项)

---

## 1. 已完成事项

当前版本 **3.3.2**（`VERSION` 单一来源，已推送 `origin/main`；补齐 `readme.txt` 变更记录与中文安装入口，含中文显示名「管理工具箱」）：CI [51209287541](https://github.com/sutchan/Admin-Kit/actions/runs/51209287541) / Release [51209615152](https://github.com/sutchan/Admin-Kit/actions/runs/51209615152) 全绿，`v3.3.2` Release `admin-kit-v3.3.2.zip`（290331 字节）经 Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note（仅 donate link），待手动提交 WordPress.org。历史：3.3.1（`e4a806d`，CI [51091188845](https://github.com/sutchan/Admin-Kit/actions/runs/51091188845) / Release [51091681027](https://github.com/sutchan/Admin-Kit/actions/runs/51091681027) 全绿，`v3.3.1` Release `admin-kit-v3.3.1.zip` 289635 字节含「管理工具箱」中文名，Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note；因 Changelog 停在 3.2.4 且中文入口仍写「设置 > Admin Kit」，按 D-15 升 3.3.2 重发并终检通过）；`0eaab44` 的 CI [51086256622](https://github.com/sutchan/Admin-Kit/actions/runs/51086256622) / Release [51086667819](https://github.com/sutchan/Admin-Kit/actions/runs/51086667819) 全绿但 `release.yml` 幂等闸门使 `v3.3.0` 复用 `d65961f` 不含中文名的旧包；3.2.5（Release [51036088611](https://github.com/sutchan/Admin-Kit/actions/runs/51036088611)，`admin-kit-v3.2.5.zip` 287590 字节）、3.2.4（Release [50629802854](https://github.com/sutchan/Admin-Kit/actions/runs/50629802854)，`admin-kit-v3.2.4.zip` 287372 字节）。

| 阶段 | 版本 / 时间 | 关键成果 | 状态 |
|------|-------------|----------|------|
| 优化与代码治理 | 1.x–2.x | OPT-001~012 全部实施（OPT-012 部分闭环）；>200 行非测试源码文件 0 个；legacy 代码归档只读 | 已完成 |
| 全量更名与迁移 | 3.0.0（2026-12-12） | 命名空间 `AdminKit\`、slug / 文本域 `admin-kit`、前缀迁移与兼容桥 | 已完成 |
| 安全与两步验证 | 3.1.0（2026-12-12） | 2FA 一次性恢复码、TOTP 与恢复码失败限流 | 已完成 |
| 缺陷修复与覆盖率门禁 | 3.1.1（2026-12-13） | 缓存 / 登录 / 菜单 / 导入 / 日志边界修复；超限文件拆分；覆盖率门禁恢复阻断（≥70%） | 已完成 |
| Admin UI 定制 | 3.2.0（2026-12-14） | AUI-001~012：第 9 个设置 Tab `ui`、角色作用域、后台外观、head 精简、Metabox / 工具栏 / 侧边菜单高级交互 | 已完成 |
| 设置页访问能力与补发 | 3.2.1（2026-12-16） | AUI-013：`settings_capability_enabled` 可选开关 + 能力白名单，默认关闭回退 `manage_options`；补发 3.2.0 发布包缺失功能 | 已完成 |
| WordPress.org 提交准备 | 2026-12-16 | 账号 `xepin` 确认、banner/icon/截图与 `== Screenshots ==` 齐备、Readme Validator 0 error / 0 warning、干净包 Plugin Check 0 error | 已完成 |
| 进度审查与口径校正 | 2026-12-18 | 审查报告与决策登记（D-04 / D-06 / D-07）；`tasks.md` 版本、覆盖率与表格口径修正 | 已完成 |
| WordPress 官方工具复核 | 2026-12-18 | WP-CLI Plugin Check 复跑 **0 error / 0 warning**；WP-CLI + SQLite 运行时功能探针 **15/15 通过**：设置页 9 tabpanel / 50 字段、保存与数值钳制、能力开关、7 个 AJAX 钩子、Metabox / 工具栏清洗、菜单保存、2FA 恢复码、诊断、仪表盘与安全过滤；测试写入的选项与 user meta 均已恢复 | 已完成 |
| 委派保存、能力守卫与缓存清理批量化 | 3.2.2–3.2.4（2026-12-20） | FIX-SAVE-001（挂载 `option_page_capability_admin-kit` 修复委派账号保存）、REFACTOR-021（capability 函数拆文件）、3.2.3 两处面板守卫改按委派能力判定、3.2.4 缓存清理改 `DELETE ... IN` 批量 + `option_id` 游标（10000 条过期清理 17049 ms → 934 ms） | 已完成 |
| 多站点与大表实证 | 2026-12-20 | VERIFY-006 子目录多站点（`.tmp/ms-runtime` 两站点，历史实证环境已清理）逐站配置与卸载残留复核通过；VERIFY-008 万级数据（`.tmp/big-runtime`，历史实证环境已清理）压测基线通过并驱动 3.2.4 批量化 | 已完成 |
| 全功能与 UI 实测、两处缺陷修复 | 3.2.5（2026-12-22） | WordPress 7.1.5 + SQLite 真机全功能探针 22 项（服务端）+ 浏览器 UI 实测：9 Tab / 字段 / AJAX 保存 / 登录页 / head 精简均正常；实测发现并修复两处缺陷——缓存批量 `DELETE` 未失效 `alloptions`（修复后探针 22/22）、工具栏 `#` 占位 URL 的 `type="url"` 阻断整表提交 | 已完成 |
| 破坏性操作二次确认机制 | 3.3.0（2026-12-22） | 为菜单重置、隐藏全部、自定义菜单项/工具栏节点删除、管理员重置他人 2FA 增加原生 confirm 警告；独立不可逆 action（重置/导入/2FA）服务端强制 `admin_kit_confirm` / `admin_kit_two_factor_confirm` 校验，取消或缺参不执行；浏览器 CDP 实测 6 类操作取消/确认分支全部符合预期 | 已完成 |
| 冗余注释清理与 PHPCS 注释规则放宽 | 2026-12-24（不升版本，记 `CHANGELOG [Unreleased]`） | 93 个 PHP 文件删除 882 行（442 行模板摘要 + 440 行多余空行）、精简 447 行 `@param ... 参数说明.` 占位；`AdminKit/phpcs.xml.dist` 排除 `Generic.Commenting.DocComment.MissingShort` 与 `Squiz.Commenting.FunctionComment.MissingParamComment`，保留 `Generic.Commenting.DocComment.Empty` 防空 docblock；验收通过 | 已完成 |
| 文档精简、API 规范合并与冗余代码/配置清理 | 2026-12-28（不升版本，记 `CHANGELOG [Unreleased]`） | 全量措辞精简（事实零丢失）；API 文档 1370 → 260 行收敛为单一权威源；抽取 `Response::verify_request()` 消除 4 处重复 AJAX 守卫；移除 `.gitignore` / `.gitattributes` 过期条目；全仓审计确认 186 个全局函数 0 未调用、资产与存根均有引用 | 已完成 |
| 全面审查 P0 缺陷修复（C1 / H1 / H2） | 2026-12-31（不升版本，记 `CHANGELOG [Unreleased]`） | C1 自动加载缩写词分组 + 16 条显式映射（121 声明目标 0 缺失，`Login_TOTP` 独立加载 PASS，随机顺序 2 errors 消失）；H1 `wporg` job 增加 `needs.release.result == 'success'` 与 secrets 非空 fail-fast 并同步规范措辞；H2 新增敏感分组能力判定，委派账号不得改 `security` / `login` / `permissions`（保护逻辑拆至 `admin-kit-core-settings-sensitive.php`） | 已完成 |

**质量基线（3.3.2，2026-12-31 实测；沿用 3.3.1 门禁）**：PHPUnit **195 tests / 1535 assertions**（含破坏性确认 5 例与 AJAX 守卫 3 例；常规与 `--order-by=random --random-order-seed=123` 均全绿）、PHPCS **200 文件 0 error / 0 warning**（已放宽两条注释占位规则）、PHP lint **205 文件 0 失败**、源码行数 **176 文件 0 超限**、版本一致（`VERSION`=3.3.2）、语言包 POT/PO/MO **319 条**一致且 100% 已翻译、覆盖率 **71.80%**（3583/4990 statements，3.2.0 基线，CI 阻断门禁 70%）、干净发布包 Plugin Check **0 error**、Readme Validator **0 error / 0 warning / 1 note**（仅 donate link）。

## 2. 进行中事项

| 编号 | 事项 | 负责人 | 计划完成 | 当前进展 | 状态 |
|------|------|--------|----------|----------|------|
| WPORG-001 | WordPress.org 首次提交与审核 | Tanox | 2026-12-31 | **D-11 终检通过、D-12~D-15 已决策**：`d65961f` 的 `v3.3.0` 不含中文名；按 D-14 升 3.3.1 已推送 `e4a806d` 并发布 `admin-kit-v3.3.1.zip`（289635 字节，含「管理工具箱」），Plugin Check / Readme Validator 终检通过；因 `readme.txt` 变更记录停在 3.2.4 且中文入口未同步，按 D-15 补齐并升 3.3.2，`6d2d868` 已推送且 CI/Release 全绿、`admin-kit-v3.3.2.zip`（290331 字节）Plugin Check / Readme Validator 终检通过；剩余用户手动上传 `admin-kit-v3.3.2.zip` 提交审核（提交页需 `xepin` 账号登录，Donate link 按 D-11 留空） | 进行中 |
| B-T015 | 视频教程 EP1–EP5 录制与剪辑 | Tanox | 2027-01-31 | 脚本与分镜已交付，录制资源未就位；**决策 D-04：维持阻塞，限期补资源** | 阻塞 |

> 未完成 **2 项**（P0 × 0 / P1 × 1 / P2 × 1），**无逾期项**。VERIFY-006、VERIFY-008 已于 2026-12-20 复核归档（见 `tasks-done.md §二十九/§三十`）。外部审核与资源到位前不作虚假完成标记。

## 3. 下一步计划

1. **完成 WPORG-001 首发提交（3.3.2 已推送、CI/Release 全绿且终检通过；D-11 终检、D-15 版本口径）**
   - 已发布 `v3.3.2`（`6d2d868`，CI `51209287541` / Release `51209615152` 全绿，`admin-kit-v3.3.2.zip` 290331 字节，含「管理工具箱」中文名与补齐至 3.3.2 的 `readme.txt`；`v3.3.1` 与 `v3.3.0` 保留为历史版本）。
   - 打开 https://wordpress.org/plugins/developers/add/ 并用 `xepin` 账号登录。
   - 上传 `admin-kit-v3.3.2.zip`（来自 [v3.3.2 Release](https://github.com/sutchan/Admin-Kit/releases/tag/v3.3.2)）；文件名保持 `admin-kit-v3.3.2.zip`。
   - 填表核对：Plugin Name `Admin Kit`、slug `admin-kit`、`Contributors: xepin`、`Stable tag: 3.3.2`、`Tested up to: 7.2`；Donate link 按 D-11 留空（该 note 不影响审核）。
   - 确认发布包顶层含 `admin-kit.php` / `readme.txt` / `uninstall.php` / `assets` / `includes` / `languages`，无 `tests/` / `vendor/` / `tools/`。
   - 提交后记录审核状态并反馈，由我更新 `tasks.md` / `state.md` 并归档 WPORG-001。
   - 审核通过后配置仓库 secrets `SVN_USERNAME` / `SVN_PASSWORD` 与变量 `WPORG_ENABLED=true`，后续版本由 `release.yml` 的 `wporg` job 自动同步。
2. **落实 B-T015 录制资源（2027 年 1 月上旬前）**
   - 录屏与剪辑资源/人力；脚本与分镜已交付，见 [`video-tutorial.md`](video-tutorial.md)。
   - 若 1 月上旬仍无法到位，重新以弹出选项评估排期或范围，不静默延期。
3. **维护质量门禁与版本纪律**
   - 新增代码同步补测，维持覆盖率 ≥70% 的阻断门禁；提交前跑 PHPUnit / PHPCS / PHP lint / `php tools/version/version-sync.php`。
   - 纯文档变更不提升版本，记入 `CHANGELOG.md` `[Unreleased]`；完成任务移入 `docs/tasks-done.md` 并同步本快照。
4. **保持文档同步**
   - 改动功能后同步 `docs/specs/` 对应规范、中文语言包与 8 份英文镜像中受影响项。

## 4. 已知坑（已知问题与注意事项）

### 4.1 环境与工具

| 事项 | 说明 |
|------|------|
| 缺失测试环境 | 本机历史实证使用 WordPress 7.2 + SQLite 运行时与子目录多站点网络（`.tmp/ms-runtime`，VERIFY-006 已实证，临时运行时已清理）；仍缺 MySQL 5.6（大表场景由 `.tmp/big-runtime` 万级数据集覆盖；VERIFY-008 已归档，临时运行时已清理） |
| 本机 PHP | 无全局 PHP 时使用 `.tmp/php/php.exe`（不入库）做只读校验；最终以 CI 全绿为门禁 |
| GitHub 访问 | 本机直连 `github.com:443` 常超时，fetch/push 需临时传入代理 `git -c http.proxy=http://192.168.10.100:20172 -c https.proxy=http://192.168.10.100:20172`（不改全局 git config） |
| 桌面运行时 | 本机 WordPress + SQLite 仅适合冒烟与回归，不等同于 MySQL 行为；多站点仅覆盖子目录 + SQLite（子域模式未测） |

### 4.2 WordPress 兼容踩坑

| 事项 | 说明 |
|------|------|
| oEmbed discovery | WordPress 7.x 将 `wp_oembed_add_discovery_links` 注册在 `wp_head` 优先级 4 与 10，`remove_action()` 默认只移除 10；须循环 `has_action()` 逐个移除 |
| 后台菜单排序 | `wp-admin/includes/menu.php` 的 `sort_menu()` 会依据全局 `$menu_order` 覆盖保存顺序；需通过 `custom_menu_order` / `menu_order` 过滤器合并已保存顺序 |
| 多站点卸载 | `uninstall.php` 按多站点逐站清理 options / transients / 角色 / 上传目录，并全局清理 `admin_kit_*` user meta |
| 缓存与日志 | 缓存默认关闭且关闭时不保留 `admin_kit_cache_cleanup` cron；缓存/日志文件名加入站点私密盐，避免 Nginx 下可预测文件名被直接下载 |
| 登录与 2FA | 失败计数按 IP + 用户名固定窗口 TTL；验证码 transient 按 IP + 浏览器指纹；TOTP 与恢复码共享限流；GD 缺失时验证码钩子不注册、不显示也不强制校验 |
| 输入与类型守卫 | 设置消毒保留布尔/整数/浮点，`null`/对象不传入 `sanitize_text_field()`；登录、菜单、导入数据均需标量与数组守卫 |
| 批量删缓存与对象缓存 | 直接 `DELETE ... IN` 绕过 `delete_option()` 时，除逐名 `wp_cache_delete($name,'options')` 外必须再 `wp_cache_delete('alloptions','options')`；否则同请求内 `get_option()` 仍返回已删值（3.2.5 修复） |
| 工具栏 href 输入框 | 管理工具栏节点 href 可为 `#` 占位或相对路径，输入框不得用 `type="url"`（浏览器原生校验会阻断隐藏 Tab 内控件、导致整表无法提交）；用 `type="text"` + 服务端 `esc_url_raw()`（3.2.5 修复） |

### 4.3 工程门禁与文档纪律

| 事项 | 说明 |
|------|------|
| 覆盖率余量小 | 当前 71.80%（门槛 70%），新增代码必须同步补测；CI 覆盖率 job 为阻断 |
| 超限文件 | 非测试 PHP 源文件 >200 行必须拆分（「主类/主 trait + 任务 trait」）；测试文件按用例聚合可超 200 行；当前 0 个超限 |
| 版本单一来源 | 只改根 `VERSION`，用 `php tools/version/version-sync.php --write` 同步；校验用 `php tools/version/version-sync.php`；禁止批量刷写文件头注释 |
| 纯文档变更 | 不提升插件版本，只记入 `CHANGELOG.md` `[Unreleased]` |
| 任务清单双文件 | `docs/tasks.md` 只保留未完成项与决策记录；已完成任务与历史进度日志迁入 `docs/tasks-done.md`，两处不得并存 |
| 语言包 | POT/PO/MO 三方必须同步重建；当前 **319 条**，`zh_CN` 与 `en_US` 均 100% 已翻译、0 fuzzy |
| 历史归档 | 只读历史归档与旧提案已于 3.3.2 冗余清理移除，禁止恢复 legacy 死代码 |
| 插件目录边界 | `AdminKit/` 只放插件运行时代码与必要资产；项目级文档与流程配置放仓库根或 `docs/` / `.github/` |

---

## 版本控制

| 文档版本 | 适用插件版本 | 日期 | 维护人 | 变更摘要 |
|----------|--------------|------|--------|----------|
| 1.0 | 3.2.1 | 2026-12-18 | Tanox | 创建项目进度快照：已完成事项、进行中事项、下一步计划、已知坑与注意事项 |
| 1.1 | 3.2.1 | 2026-12-18 | Tanox | 登记 WP-CLI Plugin Check 与功能探针 15/15 实证结果；更新 WPORG-001 当前进展与 D-06 决策状态 |
| 1.2 | 3.2.4 | 2026-12-20 | Tanox | 旧口径校准至 3.2.4（完成阶段、质量基线、进行中事项）；补入 D-11 终检结论与 WPORG 手动提交清单；`PROMPT.md` 同步基线 |
| 1.3 | 3.2.5 | 2026-12-22 | Tanox | 登记全功能 + UI 实测结论与两处缺陷修复（缓存 alloptions 失效、工具栏 `#` URL 阻断保存）；质量基线更新至 3.2.5 |
| 1.4 | 3.3.0 | 2026-12-22 | Tanox | 登记破坏性操作二次确认机制（前端 confirm + 服务端显式确认参数）；质量基线更新至 3.3.0 |
| 1.5 | 3.3.0 | 2026-12-22 | Tanox | 校准 3.3.0 已推送状态与最新发布版本 3.2.5；WPORG-001 提交目标改为 3.3.0（待 CI 通过）；登记浏览器 CDP 对 6 类破坏性操作的实测结论；修正实测数字（PHPCS 197 / lint 201 / 语言包 319）；纯文档不升版本 |
| 1.6 | 3.3.0 | 2026-12-22 | Tanox | 登记 `d65961f` 与 `0eaab44`（中文名「管理工具箱」）的 CI/Release 全绿（run `51086256622` / `51086667819`）及 `release.yml` 幂等闸门复用旧包的发现 |
| 1.7 | 3.3.1 | 2026-12-22 | Tanox | 按 D-14 升 patch 至 3.3.1 以产出含中文名的新 Release；WPORG-001 提交目标版本改为 3.3.1；质量基线沿用 3.3.0 门禁 |
| 1.8 | 3.3.2 | 2026-12-23 | Tanox | 登记 3.3.1 已推送发布（CI `51091188845` / Release `51091681027`）与官方终检结果；按 D-15 补齐 `readme.txt` 变更记录与中文安装入口并升 3.3.2 重发；`6d2d868` CI/Release 全绿且终检通过，WPORG-001 提交目标改为 3.3.2 |

*本快照随迭代更新；任务状态以 `docs/tasks.md` 为准。*
