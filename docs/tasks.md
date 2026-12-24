# 管理工具箱开发任务清单（进行中）

> **适用基线**：3.3.2　|　**本次更新时间**：2026-12-23 +08:00　|　**维护**：Tanox
> 本文仅保留**进行中 / 待办 / 阻塞**任务；已完成任务归档至 [`tasks-done.md`](tasks-done.md)。
> 代码治理拆分规则、文档格式与版本同步流程见 [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §4.5 / §9 与 [`version-management.md`](version-management.md)，术语见 §10，文档索引见 [`docs/README.md`](README.md)。

---

## 一、当前状态概览

| 维度 | 状态（2026-12-23，3.3.2 已推送发布并官方终检通过，待用户手动提交 WordPress.org） |
|------|--------------------------------------|
| 版本 | **3.3.2**（根 `VERSION` 为唯一来源；`php tools/version/version-sync.php` 只读校验通过；补齐 `AdminKit/readme.txt` 的 3.2.5/3.3.0/3.3.1 变更记录与中文入口。`6d2d868` 已推送并发布 `v3.3.2`（CI `51209287541` / Release `51209615152` 全绿，`admin-kit-v3.3.2.zip` 290331 字节，含「管理工具箱」中文名与完整 readme），官方 Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note；上一版 `e4a806d` 发布 `v3.3.1`（289635 字节，含中文名）；更早 `d65961f` 的 `v3.3.0`（289582 字节）不含中文名，`0eaab44` 的 CI `51086256622` / Release `51086667819` 受幂等闸门跳过、复用旧包） |
| 架构 | `AdminKit\Modules\*` 为运行期唯一权威体系；legacy 死代码归档只读；设置默认值收敛到 `includes/admin-kit-default-settings.php` 单一来源 |
| 12 项优化（OPT-001~012） | **全部已实施**（OPT-012 部分闭环）；PHPCS 实测 **195 文件 0 error / 0 warning**（3.2.3 基线），覆盖率 **71.80%**（3583/4990 statements，3.2.0 基线，本轮未改统计口径），CI 覆盖率门禁为阻断 |
| 代码治理（>200 行拆分） | **0 个**非 vendor PHP 文件超过 200 行；REFACTOR-020 / REFACTOR-021 已完成并归档 |
| 文档与规范 | 中文权威 + 8 份英文镜像；`prototype/` 已删除，设置页九 Tab/语义化 ID 已复验 |
| 状态字段筛选 | 1.10.3 真机批次归档 VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001；2026-12-09 归档 VERIFY-009 / VERIFY-010 与 FIX-I18N-001；3.1.0 归档 2FA 恢复码（SEC-2FA-RECOVERY-001）；3.1.1 归档 REFACTOR-020 与全功能真机回归（VERIFY-011）；3.2.0 归档 AUI-008/009/010（Metabox、管理工具栏、侧边菜单高级交互）；3.2.1 发布设置页访问能力（AUI-013）；3.2.2 归档 FIX-SAVE-001（委派账号保存被拦）与 REFACTOR-021（capability 函数拆文件）；2026-12-20 归档 VERIFY-006（本地子目录多站点复核通过）；2026-12-20 归档 VERIFY-008（万级数据压测基线）；当前保留 **2 项**未完成项（WPORG-001、B-T015） |
| CI / 本地门禁 | 3.3.0 实测（2026-12-22）：PHPUnit **192 tests / 1529 assertions**、PHPCS **197 文件 0 error / 0 warning**、PHP lint **201 文件 0 失败**、版本一致性通过（`VERSION`=3.3.0）、语言包 **319 条**三方一致、干净发布包 Plugin Check **0 error**；新增破坏性操作二次确认机制（前端 confirm + 服务端显式确认参数，含菜单重置/导入/2FA 重置），取消或缺参不执行；浏览器 CDP 实测 6 类操作取消/确认分支全部符合预期；3.2.5 的 CI run [51035713581](https://github.com/sutchan/Admin-Kit/actions/runs/51035713581) 与 Release run [51036088611](https://github.com/sutchan/Admin-Kit/actions/runs/51036088611) 均成功、`v3.2.5` Release（`admin-kit-v3.2.5.zip`，287590 字节）已发布；3.2.5 实测：PHPUnit **187 tests / 1515 assertions**、PHPCS **196 文件 0 error / 0 warning**、PHP lint **197 文件 0 失败**、版本一致性通过（`VERSION`=3.2.5）、干净发布包 Plugin Check **0 error**；全功能 + UI 真机实测（WP 7.1.5 + SQLite）服务端 22 项探针通过、浏览器 9 Tab / AJAX 保存 / 登录页 / head 精简均正常，修复缓存 alloptions 失效与工具栏 `#` URL 阻断两处缺陷；3.2.4 实测：PHPUnit **185 tests / 1509 assertions**、PHPCS **196 文件 0 error / 0 warning**、PHP lint **197 文件 0 失败**、版本一致性通过（`VERSION`=3.2.4）、干净发布包 Plugin Check **0 error**；数据库缓存批量删除真机压测 10000 条过期缓存清理 **934 ms**（旧实现 17049 ms）、`clear('database')` 清空 10000 条 **798 ms**；HEAD `e918921` 的 CI run [50629642080](https://github.com/sutchan/Admin-Kit/actions/runs/50629642080) 与 Release run [50629802854](https://github.com/sutchan/Admin-Kit/actions/runs/50629802854) 均成功，`v3.2.4` Release 已发布（`admin-kit-v3.2.4.zip`，287372 字节，反查含 `delete_cache_option_names()` / `option_id > %d` 游标 / `CACHE_CLEANUP_BATCH_LIMIT` 与 `Stable tag: 3.2.4`）；3.2.3 基线为 PHPUnit **181 tests / 901 assertions**、PHPCS **195 文件 0 error / 0 warning**、PHP lint **196 文件 0 失败**；`v3.2.2` Release（CI run [50620617719](https://github.com/sutchan/Admin-Kit/actions/runs/50620617719) / Release run [50620783699](https://github.com/sutchan/Admin-Kit/actions/runs/50620783699)）与 `v3.2.3` Release（286221 字节）均已发布 |
| 客观阻塞 | 本机已具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.2 + SQLite 运行时，并已搭起子目录多站点网络（`.tmp/ms-runtime`，供 VERIFY-006 实证，临时运行时已清理）；仍缺 MySQL 5.6（大表场景由 `.tmp/big-runtime` 万级数据集覆盖，临时运行时已清理）；WordPress.org 账号 `xepin`（显示名 Sut）与目录素材均已就绪，WPORG-001 仅剩首次提交与官方审核；相关项不作虚假完成标记 |

---

## 二、剩余任务清单

来源：[`optimizations.md`](optimizations.md) 与 [`faq-troubleshooting.md`](faq-troubleshooting.md)。责任人默认 Tanox；验证类由 Tanox 与 CI 协同。优先级按 P0→P2 排序。

| 编号 | 类型 | 任务 / 待验证细节 | 优先级 | 状态 | 责任人 | 计划完成时间 |
|------|------|-------------------|--------|------|--------|--------------|
| WPORG-001 | 发布 | WordPress.org 首次提交与审核：Plugin Check 已在干净包复验 **0 ERROR / 0 WARNING**，插件已定名 `Admin Kit` / `admin-kit`（见 [`plugin-submission-guide.md`](plugin-submission-guide.md) §4 / §5.2）；`Contributors` 已按用户确认为 `xepin`（WordPress.org 显示名 **Sut**，`https://profiles.wordpress.org/xepin/` 实测 **200**）；官方 Readme Validator **0 error / 0 warning / 1 note**（仅 donate link，可选）；**素材已齐备**：banner/icon 四件 + `screenshot-1.png`（安全设置）/ `screenshot-2.png`（菜单管理），`readme.txt` 已含 `== Screenshots ==`；**2026-12-18 复核**：WP-CLI 官方 Plugin Check 复跑 **0 error / 0 warning**，WP-CLI + SQLite 运行时功能探针 **15/15 通过**（尚未提交）；**2026-12-22 决策（D-12）**：用户选定等 3.3.0 推送并 CI 通过后提交 3.3.0（此前口径为 3.2.4，已作废）；`d65961f` 的 CI run `51063666717` 与 Release run `51064097270` 均成功、`admin-kit-v3.3.0.zip`（289582 字节）已发布。**2026-12-22 决策（D-13）**：该包不含随后新增的「管理工具箱」中文名，用户选定先推送 `192e7a0` + `0eaab44`、等新 CI/Release 生成含中文名的 zip 后再提交；`d65961f..0eaab44` 已推送，但 `release.yml` 幂等闸门使 `0eaab44` 的 CI `51086256622` / Release `51086667819` 复用旧包。按 D-14 升 patch 至 3.3.1 生成含中文名的新包（CI `51091188845` / Release `51091681027` 全绿，`admin-kit-v3.3.1.zip` 289635 字节含「管理工具箱」中文名）。**2026-12-23 终检与 D-15**：3.3.1 新包 Plugin Check `No errors found`、官方 Readme Validator 0 error / 0 warning / 1 note（仅 donate link），但 `readme.txt` 的 Changelog 停在 3.2.4 且中文入口仍写「设置 > Admin Kit」，用户选定补齐说明并升 3.3.2 重发。**2026-12-23 新包终检**：`6d2d868` 的 CI `51209287541` / Release `51209615152` 全绿，`admin-kit-v3.3.2.zip`（290331 字节）含「管理工具箱」中文名、`Stable tag: 3.3.2`、补齐至 3.3.2 的 `readme.txt`，官方 Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note（仅 donate link）。**剩余前置**：由用户手动上传 `admin-kit-v3.3.2.zip` 并通过官方审核；审核通过后配置 secrets `SVN_USERNAME` / `SVN_PASSWORD` 与仓库变量 `WPORG_ENABLED=true` | P1 | 进行中（3.3.2 官方终检已通过，待用户手动提交） | Tanox | 2026-12-31 |
| B-T015 | 文档 | 视频教程 EP1–EP5 录制与剪辑（脚本与分镜已交付，见 [`video-tutorial.md`](video-tutorial.md)；现有 `docs/assets/video-shots-3.2.4/` 为 3.2.4 对位参考图，录制时须刷新为 3.3.2 界面；录制资源未就位，维持 P2） | P2 | 阻塞（待录制资源；限期 2027 年 1 月上旬落实资源） | Tanox | 2027-01-31 |

> 详细背景、实施方案、量化预期与优先级分析见 [`optimizations.md`](optimizations.md) §3–§8；完成后从本表移出并归档至 [`tasks-done.md`](tasks-done.md)。

### 2.1 当前口径说明（2026-12-23 3.3.2 已发布并终检通过，含中文名与完整 readme）

- **状态来源**：当前验证数字以 `CHANGELOG.md` 的 `3.3.2` 段及本表为准；归档文档 `docs/tasks-done.md` 的进度日志中的数字均为**历史**口径，不代表当前状态。
- **3.3.2 验证基线（2026-12-23，补齐 readme 说明）**：沿用 3.3.1 全部门禁，根 `VERSION`=3.3.2、198 个受管声明同步；`AdminKit/readme.txt` 补齐 3.2.5 / 3.3.0 / 3.3.1 的 `== Changelog ==` 条目与 3.3.0 的 `== Upgrade Notice ==`，Installation 中文入口改为「设置 > 管理工具箱」；本地验收 `version-sync` 3.3.2、PHP lint 201 文件 0 失败、PHPCS 197 文件 0 error / 0 warning、PHPUnit 192 tests / 1529 assertions；`6d2d868` 已推送，CI `51209287541` / Release `51209615152` 全绿，`admin-kit-v3.3.2.zip`（290331 字节）经官方 Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note（仅 donate link）。\n- **3.3.1 验证基线（2026-12-22，含中文显示名「管理工具箱」）**：沿用 3.3.0 全部门禁，根 `VERSION`=3.3.1、198 个受管声明同步、POT/PO/MO 319 条三方一致且 MO 含「管理工具箱」；升 patch 以绕过 `release.yml` 的 v3.3.0 幂等闸门（D-14），已推送 `e4a806d` 且 CI `51091188845` / Release `51091681027` 全绿，`admin-kit-v3.3.1.zip`（289635 字节）经官方 Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note（仅 donate link）。\n- **3.3.0 验证基线**：PHPUnit **192 tests / 1529 assertions**、PHPCS **197 文件 0 error / 0 warning**、PHP lint **201 文件 0 失败**、版本一致性通过（`VERSION`=3.3.0）、语言包 **319 条**三方一致；破坏性操作二次确认 5 例回归通过；服务端全功能探针 22/22、浏览器 UI 实测 9 Tab / 字段 / AJAX 保存 / 登录页 / head 精简均正常；浏览器 CDP 实测 6 类破坏性操作（菜单重置/隐藏全部/自定义菜单项删除/工具栏节点删除/2FA 重置/导入覆盖）取消与确认分支全部符合预期；中文显示名改为「管理工具箱」后本地门禁复跑仍全绿。`d65961f` 的 CI run `51063666717` 与 Release run `51064097270` 均成功；`0eaab44` 已推送，新 CI run `51086256622` 与 Release run `51086667819` 均成功，但幂等闸门使 `v3.3.0` 资产复用不含中文名的旧包。
- **3.2.4 验证基线**：PHPUnit **185 tests / 1509 assertions**、PHPCS **196 文件 0 error / 0 warning**、PHP lint **197 文件 0 失败**、版本一致性通过（`VERSION`=3.2.4）、干净发布包 Plugin Check **0 error**；缓存清理改为每批一次 `DELETE ... IN`，过期清理按 `option_id` 游标翻页，批次上限 `Cache::CACHE_CLEANUP_BATCH_LIMIT`（1000 批）；真机压测 10000 条过期清理 934 ms、全量清空 10000 条 798 ms。
- **3.2.3 验证基线**：PHPUnit **181 tests / 901 assertions**、PHPCS **195 文件 0 error / 0 warning**、PHP lint **196 文件 0 失败**、版本一致性通过（`VERSION`=3.2.3）、干净发布包 Plugin Check **0 error**；`SettingsCapabilityTest` 9 例；Metabox 发现面板与诊断健康通知改按 `admin_kit_get_settings_capability()` 判定。
- **3.2.2 验证基线**：PHPUnit **179 tests / 897 assertions**、PHPCS **195 文件 0 error / 0 warning**、PHP lint **196 文件 0 失败**、版本一致性通过（`VERSION`=3.2.2）、语言包 **315 条**三方一致；干净发布包 Plugin Check **0 error**；wp-cli 真机探针确认委派账号保存设置生效；`v3.2.2` 已发布：CI run 50620617719 全绿 → Release run 50620783699 全绿，资产 `admin-kit-v3.2.2.zip`（286043 字节）已反查确认。、PHPCS **194 文件 0 error / 0 warning**、PHP lint **195 文件 0 失败**、版本一致性通过、语言包 **315 条**三方一致且 100% 已翻译；HEAD `2f227be` 的 CI 与 Release 均成功，`v3.2.1` Release 已发布（2026-12-16）。
- **3.2.0 验证基线**：PHPUnit **172 tests / 868 assertions**、PHPCS **193 文件 0 error / 0 warning**、PHP lint **193 文件 0 失败**、版本一致性通过、语言包 **305 条**三方一致且 100% 已翻译；真机 WordPress + SQLite 回归通过；覆盖率 **71.80%**（3583/4990 statements），CI 覆盖率门禁为**阻断**。
- **已完成归档**：VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001 已移入 `tasks-done.md §十六`；VERIFY-009 / VERIFY-010 与 FIX-I18N-001 已移入 `tasks-done.md §十七`；SEC-2FA-RECOVERY-001 见 `tasks-done.md §二十一`；REFACTOR-020 见 `tasks-done.md §二十二`；VERIFY-005 / TASK-DOC-012A 见 `tasks-done.md §二十三`；VERIFY-011 见 `tasks-done.md §二十四`；AUI-008/009/010 见 `tasks-done.md §二十五`；AUI-013 见 `tasks-done.md §二十六`；FIX-SAVE-001 / REFACTOR-021 见 `tasks-done.md §二十七`；3.2.3 委派面板对齐见 `tasks-done.md §二十八`；VERIFY-006 见 `tasks-done.md §二十九`；VERIFY-008 见 `tasks-done.md §三十`；3.2.4 缓存清理批量化见 `tasks-done.md §三十一`；WPORG-001 账号已确认为 `xepin`（显示名 Sut）、目录素材已齐备，剩余首次提交与官方审核。
- **未完成项**：共 **2 项**（WPORG-001、B-T015）；外部审核/环境约束继续保持未完成，不作虚假完成标记。
- **环境边界**：本机历史实证具备 WordPress 7.2 + SQLite 运行时与子目录多站点网络（`.tmp/ms-runtime`，两站点，临时运行时已清理）；仍缺 MySQL 5.6（大表场景由 `.tmp/big-runtime` 万级数据集覆盖，临时运行时已清理）；覆盖率已越过 70% 阈值，后续新增代码须同步补测以维持门禁。

---

## 三、优先级建议（3.3.2 基线，更新于 2026-12-23）

| 优先级 | 范围 | 说明 |
|--------|------|------|
| P0 | 无 | 本轮无 P0 遗留：3.2.0 功能、拆分与真机回归已完成 |
| P1 | WPORG-001 | WordPress.org 首次提交与审核（素材已齐备） |
| P2 | B-T015 | 教程录制 |

> 当前未完成 **2 项**（P0×0 / P1×1 / P2×1）；PHPCS、Plugin Check 与覆盖率门禁均已转阻塞；凡未达到实证完成标准者均不标记「已完成」。

---

## 四、统计摘要（2026-12-23 复核，3.3.2 基线）

- 当前未完成 **2 项**（P0×0 / P1×1 / P2×1）：WPORG-001、B-T015。
- 状态来源：3.3.2 已推送发布（`6d2d868`）并官方终检通过，待用户手动提交 WordPress.org；当前基线 PHPUnit **192 tests / 1529 assertions**、PHPCS **197 文件 0 error / 0 warning**、PHP lint **201 文件 0 失败**、版本一致性通过（`VERSION`=3.3.2）、语言包 **319 条**三方一致且 100% 已翻译；覆盖率 **71.80%**（3583/4990 statements，3.2.0 基线）且 CI 已阻断；干净发布包 Plugin Check **0 error**；破坏性操作二次确认 5 例回归通过、浏览器 CDP 实测 6 类操作取消/确认分支全部符合预期。
- 未达标项：无技术阻塞项（VERIFY-006 多站点、VERIFY-008 大表压测均已归档）；压测暴露的「缓存清理 O(n) 逐条删除」已在 3.2.4 批量化解决（OPT-P2 已实施，见 `tasks-done.md §三十一`）；WordPress.org 账号已确认为 `xepin`（显示名 Sut），不再构成提交阻塞。
- 环境边界：本机历史实证具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.2 + SQLite 运行时（含子目录多站点 `.tmp/ms-runtime` 与万级大表 `.tmp/big-runtime`，临时运行时已清理）；仍缺 MySQL 5.6 与线上 MySQL 大表环境。
- `>200` 行源文件：**0 个**（统计口径为非测试源码；测试文件按用例聚合，单文件可超过 200 行）；REFACTOR-020 已完成归档，拆分后公开 API 保持不变。
- 英文镜像：**8 份已交付**，全部登记于 `docs/README.md`。

---

## 五、Admin UI 定制（AUI 系列，2026-12-13 新增）

规范：[`specs/admin-ui-customization/spec.md`](specs/admin-ui-customization/spec.md)。目标：将 WP Admin UI Customize 的优秀后台定制能力以原生方式并入 管理工具箱；**不复制其代码**，按 `AdminKit\Modules\*` 重写。

| 编号 | 类型 | 任务 | 优先级 | 状态 | 责任人 | 计划完成时间 |
|------|------|------|--------|------|--------|--------------|
| AUI-001 | 文档 | 编写后台界面定制规范，明确数据模型、角色作用域、分期与验收 | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-002 | 功能 | 新增第 9 个设置 Tab `ui` 与 `ui` 分组字段，同步默认值/校验/测试断言 | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-003 | 功能 | 角色作用域解析：`role_scope` 多行/逗号输入，空值=所有登录用户 | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-004 | 功能 | 后台外观：更新通知、屏幕选项、帮助标签、页脚文案、后台 CSS、标题去 WordPress | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-005 | 功能 | 站点 head 精简：feed_links / feed_links_extra / wlwmanifest / RSD | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-006 | 功能 | 外观 → 菜单新建/删除入口隐藏；文章编辑页“更改固定链接”隐藏 | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-007 | 功能 | 登录页自定义 CSS URL；与现有登录 Logo/标题/页脚设置协同 | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-008 | 功能 | 仪表盘与文章/页面/CPT Metabox 管理器：发现、隐藏、改名、默认折叠 | P2 | 已完成 | Tanox | 2026-12-14 |
| AUI-009 | 功能 | 管理工具栏可视化定制：前台/后台节点、排序、隐藏、改名、自定义链接、最多 4 级 | P2 | 已完成 | Tanox | 2026-12-14 |
| AUI-010 | 功能 | 侧边菜单高级交互：跨父级拖拽、分隔线、自定义 URL、清空菜单、角色权限提示 | P3 | 已完成 | Tanox | 2026-12-14 |
| AUI-011 | 文档 | 同步中文语言包/POT、README、CHANGELOG 与本任务清单 | P1 | 已完成 | Tanox | 2026-12-13 |
| AUI-012 | 验证 | 真机验证角色作用域、后台/前台/登录页效果，回归 PHPUnit/PHPCS/Plugin Check | P1 | 已完成（PHPUnit 177/893、PHPCS 0 error、PHP lint 0 失败、真机 WordPress + SQLite 通过、干净包 Plugin Check 0 error；CI run 49696344076 全绿） | Tanox | 2026-12-16 |
| AUI-013 | 功能 | 设置页访问能力（R-UI-24）：可选开关 + 白名单能力，默认关闭且默认 `manage_options`，作用于设置页注册、渲染守卫与菜单/Metabox/工具栏 AJAX | P3 | 已完成（新增 `admin_kit_get_settings_capability()`、`SettingsCapabilityTest` 5 例；开关关闭时行为与旧版一致）；3.2.2 补齐保存链路：挂载 `option_page_capability_admin-kit` 过滤器，`SettingsCapabilityTest` 增至 7 例；3.2.3 收口 Metabox 发现面板与诊断健康通知守卫（9 例） | Tanox | 2026-12-16 |

> 完成口径：AUI-002 ~ AUI-007 需代码、测试、语言包与真机验证同时满足；AUI-008 起为结构化功能，须先落 option 清洗与 UI，再补测试。

---

## 六、决策记录（2026-12-16 用户选定后回填）

| 编号 | 问题 | 用户选择 | 执行结果 |
|------|------|----------|----------|
| D-01 | 3.2.0 提交如何推送 | 改用 T5820 已有凭据推 | **已完成**：bundle 转至 T5820 推送，`39100d1..30cce74`，CI run [49696344076](https://github.com/sutchan/Admin-Kit/actions/runs/49696344076) 全绿 |
| D-02 | `settings_capability`（R-UI-24） | 实现为可选开关、默认关闭 | **已完成**：见 AUI-013，默认关闭且默认 `manage_options`，非法值回退默认 |
| D-03 | 3.2.0 Tag 与 GitHub Release | CI 全绿后再发 | **已完成**：流水线在 `30cce74` CI 全绿后自动发布 `v3.2.0`（Release run [49697540191](https://github.com/sutchan/Admin-Kit/actions/runs/49697540191) 所属流程） |
| D-04 | VERIFY-006 / VERIFY-008 / B-T015 | 维持阻塞并限期补资源 | **已确认（2026-12-18）**：保留原计划时间（VERIFY-006/008 为 2027-01-15，B-T015 为 2027-01-31），限期 2027 年 1 月上旬落实多站点/大表环境与录屏资源，B-T015 负责人指定为 Tanox；资源未就绪前保持阻塞，不作虚假完成 |
| D-05 | `v3.2.0` 发布包不含 R-UI-24 如何处置 | 升 3.2.1 补发 | **已完成**：`VERSION` 3.2.0 → 3.2.1，`version-sync --write` 同步 196 文件，CHANGELOG/readme 增补 3.2.1 段，推送后由流水线在 CI 全绿时自动发布 `v3.2.1`；`v3.2.0` 保留为历史版本 |
| D-06 | 3.2.1 发布后 WPORG-001 推进方式 | 立即提交首发申请 | **待执行（用户选择自行手动提交）**：2026-12-18 已用 WP-CLI 官方 Plugin Check 复验 0 error / 0 warning、功能探针 15/15 通过；本地 WordPress 提交页显示 `please log in`，需用户用 `xepin` 账号上传 `admin-kit-v3.2.1.zip` 并提交官方审核；审核通过后配置 `SVN_USERNAME` / `SVN_PASSWORD` 与仓库变量 `WPORG_ENABLED=true` |
| D-07 | `docs/tasks.md` 口径漂移修正 | 修正并同步 | **已完成（2026-12-18）**：概览与优先级口径更新为 3.2.1、覆盖率统一为 71.80%（3583/4990，3.2.0 基线）、修复 AUI-011/AUI-012 断行、同步 `CHANGELOG.md` `[Unreleased]` |
| D-08 | 2026-12-20 只读审查发现的 5 项问题（P1 委派账号保存被拦、P2 超限文件与文档字段数漂移、P3 误导注释与硬编码能力）如何处置 | 修 P1+P2 并补发 3.2.2 | **已完成**：挂载 option_page_capability_admin-kit 过滤器修复保存链路（FIX-SAVE-001）；三个 capability 函数拆入新文件（REFACTOR-021，219 → 140 行）；中英文文档统一为 9 Tab / 8 section / 50 字段；修正孤儿数据 SQL 注释；P3 的硬编码 manage_options 面板（Metabox 发现、诊断健康页）本轮**未改**，留待单独决策 |
| D-09 | 2026-12-20 审查 P3 遗留：Metabox 发现面板与诊断健康页硬编码 manage_options | 跟随委派能力放开 | **已完成（3.2.3）**：两处守卫改为按 dmin_kit_get_settings_capability() 判定，SettingsCapabilityTest 增至 9 例（polyfill 记录最近判定能力），开关关闭时仍仅管理员；CHANGELOG / readme / 任务清单同步 |
| D-10 | VERIFY-008 压测暴露的数据库缓存清理 O(n)（逐条 `delete_option()`，1.70 ms/条）与过期清理重复读取同一批 500 条 | 优化缓存清理并发布 3.2.4 | **已完成（3.2.4）**：`clear_database_cache()` / `clean_expired_database_cache()` 改为每批一次 `DELETE ... IN (...)`，过期清理改按 `option_id` 游标翻页，批次上限提至 `Cache::CACHE_CLEANUP_BATCH_LIMIT`（1000 批），删除后逐名 `wp_cache_delete` 失效对象缓存；新增 `CacheBatchCleanupTest`（4 例），PHPUnit 185/1509；压测 10000 条过期清理 17049 ms → 934 ms，全量清空 10000 条 798 ms |
| D-11 | 2026-12-20 WPORG-001 提交前终检结论与 donate note 处置 | 终检通过后由用户手动提交 v3.2.4 包；不填 Donate link，版本变更先入库、下次一起发 | **已完成（终检）**：HEAD `6a890f2` 干净包 Plugin Check `No errors found`；官方 Readme Validator **0 error / 0 warning / 1 note**（仅「No donate link」，用户选定不补，不影响审核）；素材 6 件文件头校验为真 JPG/PNG；发布包顶层仅 `admin-kit.php / readme.txt / uninstall.php / assets / includes / languages`；`Stable tag: 3.2.4` = 插件头 `Version: 3.2.4`。**历史口径，提交版本已由 D-12 覆盖为 3.3.0** |
| D-12 | 2026-12-22 3.3.0 推送与 WPORG-001 提交版本 | 推送 3.3.0 到 origin/main；等 3.3.0 CI 通过后提交 3.3.0 | **推送已完成**：`38c3c55..d65961f main -> main`（3 个提交：破坏性确认修复与测试、版本发布、文档校准），本地与 `origin/main` 同步；CI run `51063666717` 进行中。**待执行**：CI 通过后由用户手动上传 `admin-kit-v3.3.0.zip` 提交审核（提交前按新包复核终检项；D-11 的 donate note 处置沿用）；审核通过后配置 secrets `SVN_USERNAME` / `SVN_PASSWORD` 与仓库变量 `WPORG_ENABLED=true` |

| D-13 | 3.3.0 CI 已全绿但 Release 包不含新改的「管理工具箱」中文名（本地 ahead 2）如何推进 WPORG-001 | 先推送本地 2 个提交，等新 Release 再提交 | **推送已完成**：`d65961f..0eaab44 main -> main`（`192e7a0` 文档校准、`0eaab44` 中文显示名改为「管理工具箱」）；但幂等闸门使新 CI `51086256622` / Release `51086667819` 复用旧包，见 D-14 |
| D-14 | 3.3.0 幂等闸门复用旧包、无法产出含「管理工具箱」中文名的资产 | 升 patch 到 3.3.1 重新发布 | **已完成**：`VERSION` 升至 3.3.1、198 个受管声明同步、MO 重编译含中文名、`CHANGELOG.md` 补 `[3.3.1]` 段；已推送 `e4a806d`，CI `51091188845` / Release `51091681027` 全绿，`v3.3.1` 资产 `admin-kit-v3.3.1.zip`（289635 字节）含「管理工具箱」中文名，官方 Plugin Check 与 Readme Validator 终检通过；不改写已发布的 `v3.3.0` |
| D-15 | 3.3.1 终检发现 `readme.txt` Changelog 停在 3.2.4、中文入口仍写「设置 > Admin Kit」 | 补齐说明并升 3.3.2 重发 | **已发布并终检通过**：`AdminKit/readme.txt` 补 3.2.5 / 3.3.0 / 3.3.1 的 `== Changelog ==` 与 3.3.0 的 `== Upgrade Notice ==`，Installation 中文入口改为「设置 > 管理工具箱」；`VERSION` 升至 3.3.2、198 个受管声明同步、`CHANGELOG.md` 补 `[3.3.2]` 段；`6d2d868` 已推送，CI `51209287541` / Release `51209615152` 全绿，`admin-kit-v3.3.2.zip`（290331 字节）官方 Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note；待用户手动上传提交 WordPress.org |

> 决策口径：待定项一律以弹出选项方式确认，未选定前不推进；D-04 需要环境或素材就绪后才能解除；D-11 的提交版本口径由 D-12 覆盖为 3.3.0、D-14 覆盖为 3.3.1，最终提交版本由 D-15 定为 3.3.2。

---

*本清单为过程性文档，随迭代更新；版本号变更见根 `CHANGELOG.md`。已完成项见 `docs/tasks-done.md`。*
