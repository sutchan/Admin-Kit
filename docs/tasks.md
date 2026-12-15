# Admin Kit 开发任务清单（进行中）

> **适用基线**：3.2.0　|　**本次更新时间**：2026-12-14 +08:00　|　**维护**：Tanox
> 本文仅保留**进行中 / 待办 / 阻塞**任务；已完成任务归档至 [`tasks-done.md`](tasks-done.md)。
> 代码治理拆分规则、文档格式与版本同步流程见 [`.github/CONTRIBUTING.md`](../.github/CONTRIBUTING.md) §4.5 / §9 与 [`版本管理规范.md`](版本管理规范.md)，术语见 §10，文档索引见 [`docs/README.md`](README.md)。

---

## 一、当前状态概览

| 维度 | 状态（2026-12-13 全功能真机回归后） |
|------|--------------------------------------|
| 版本 | **3.2.0**（根 `VERSION` 为唯一来源；`php tools/version-sync.php` 只读校验通过） |
| 架构 | `AdminKit\Modules\*` 为运行期唯一权威体系；legacy 死代码归档只读；设置默认值收敛到 `includes/admin-kit-default-settings.php` 单一来源 |
| 12 项优化（OPT-001~012） | **全部已实施**（OPT-012 部分闭环）；PHPCS 实测 **179 文件 0 error / 0 warning**，覆盖率 **73.03%**（3046/4171 statements），CI 覆盖率门禁为阻断 |
| 代码治理（>200 行拆分） | **0 个**非 vendor PHP 文件超过 200 行；REFACTOR-020 已完成并归档 |
| 文档与规范 | 中文权威 + 8 份英文镜像；`prototype/` 已删除，设置页九 Tab/语义化 ID 已复验 |
| 状态字段筛选 | 1.10.3 真机批次归档 VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001；2026-12-09 归档 VERIFY-009 / VERIFY-010 与 FIX-I18N-001；3.1.0 归档 2FA 恢复码（SEC-2FA-RECOVERY-001）；3.1.1 归档 REFACTOR-020 与全功能真机回归（VERIFY-011）；3.2.0 归档 AUI-008/009/010（Metabox、管理工具栏、侧边菜单高级交互）；当前保留 **4 项**未完成项（WPORG-001、VERIFY-006、VERIFY-008、B-T015） |
| CI / 本地门禁 | 3.2.0 实测：PHPUnit **172 tests / 868 assertions**、PHPCS **193 文件 0 error / 0 warning**、PHP lint **193 文件 0 失败**、版本一致性通过、语言包 POT/PO/MO 三方 **305 条**一致且 100% 已翻译；干净发布包 Plugin Check **0 error**；真机 WordPress + SQLite 回归通过（设置页 9 个 tabpanel、Metabox 隐藏/改名/折叠、工具栏隐藏/改名、菜单跨父级移动/自定义链接）；GitHub Actions 待本轮推送后复跑 |
| 客观阻塞 | 本机已具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.2 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境；WordPress.org 账号 `xepin`（显示名 Sut）与目录素材均已就绪，WPORG-001 仅剩首次提交与官方审核；相关项不作虚假完成标记 |

---

## 二、剩余任务清单

来源：[`优化建议.md`](优化建议.md) 与 [`FAQ与故障排除.md`](FAQ与故障排除.md)。责任人默认 Tanox；验证类由 Tanox 与 CI 协同。优先级按 P0→P2 排序。

| 编号 | 类型 | 任务 / 待验证细节 | 优先级 | 状态 | 责任人 | 计划完成时间 |
|------|------|-------------------|--------|------|--------|--------------|
| WPORG-001 | 发布 | WordPress.org 首次提交与审核：Plugin Check 已在干净包复验 **0 ERROR / 0 WARNING**，插件已定名 `Admin Kit` / `admin-kit`（见 [`插件提交规范.md`](插件提交规范.md) §4 / §5.2）；`Contributors` 已按用户确认为 `xepin`（WordPress.org 显示名 **Sut**，`https://profiles.wordpress.org/xepin/` 实测 **200**）；官方 Readme Validator **0 error / 0 warning / 1 note**（仅 donate link，可选）；**素材已齐备**：banner/icon 四件 + `screenshot-1.png`（安全设置）/ `screenshot-2.png`（菜单管理），`readme.txt` 已含 `== Screenshots ==`；**剩余前置**：提交 zip 并通过官方审核；审核通过后配置 secrets `SVN_USERNAME` / `SVN_PASSWORD` 与仓库变量 `WPORG_ENABLED=true` | P1 | 进行中（素材齐备，待提交审核） | Tanox | 2026-12-31 |
| VERIFY-006 | 验证 | 多站点逐站配置与卸载残留复核；需 WordPress 多站点环境（本次重评 2026-12-13：环境仍不具备，维持 P2） | P2 | 阻塞（缺 WP 多站点） | Tanox | 2027-01-15 |
| VERIFY-008 | 验证 | 大表站点压测：缓存清理耗时、仪表盘首屏时间实测基线；需大表 WordPress 环境（本次重评 2026-12-13：环境仍不具备，维持 P2） | P2 | 阻塞（缺 WP 大表环境） | Tanox | 2027-01-15 |
| B-T015 | 文档 | 视频教程 EP1–EP5 录制与剪辑（脚本与分镜已交付，见 [`video-tutorial.md`](video-tutorial.md)；录制资源未就位，维持 P2） | P2 | 阻塞（待录制资源） | 待指派 | 2027-01-31 |

> 详细背景、实施方案、量化预期与优先级分析见 [`优化建议.md`](优化建议.md) §3–§8；完成后从本表移出并归档至 [`tasks-done.md`](tasks-done.md)。

### 2.1 当前口径说明（2026-12-14 3.2.0 收口后复核）

- **状态来源**：当前验证数字以 `CHANGELOG.md` 的 `3.2.0` 段及本表为准；归档文档 `docs/tasks-done.md` 的进度日志中的数字均为**历史**口径，不代表当前状态。
- **3.2.0 验证基线**：PHPUnit **172 tests / 868 assertions**、PHPCS **193 文件 0 error / 0 warning**、PHP lint **193 文件 0 失败**、版本一致性通过、语言包 **305 条**三方一致且 100% 已翻译；真机 WordPress + SQLite 回归通过；覆盖率 **71.80%**（3583/4990 statements），CI 覆盖率门禁为**阻断**。
- **已完成归档**：VERIFY-001/002/003/004 与 FIX-MENU-SUBMIT-001 已移入 `tasks-done.md §十六`；VERIFY-009 / VERIFY-010 与 FIX-I18N-001 已移入 `tasks-done.md §十七`；SEC-2FA-RECOVERY-001 见 `tasks-done.md §二十一`；REFACTOR-020 见 `tasks-done.md §二十二`；VERIFY-005 / TASK-DOC-012A 见 `tasks-done.md §二十三`；VERIFY-011 见 `tasks-done.md §二十四`；AUI-008/009/010 见 `tasks-done.md §二十五`；WPORG-001 账号已确认为 `xepin`（显示名 Sut）、目录素材已齐备，剩余首次提交与官方审核。
- **未完成项**：共 **4 项**（WPORG-001、VERIFY-006、VERIFY-008、B-T015）；外部审核/环境约束继续保持未完成，不作虚假完成标记。
- **环境边界**：本机已具备 WordPress 7.2 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境；覆盖率已越过 70% 阈值，后续新增代码须同步补测以维持门禁。

---

## 三、优先级建议（3.2.0 基线，更新于 2026-12-14）

| 优先级 | 范围 | 说明 |
|--------|------|------|
| P0 | 无 | 本轮无 P0 遗留：3.2.0 功能、拆分与真机回归已完成 |
| P1 | WPORG-001 | WordPress.org 首次提交与审核（素材已齐备） |
| P2 | VERIFY-006、VERIFY-008、B-T015 | 多站点复核、大表压测基线、教程录制 |

> 当前未完成 **4 项**（P0×0 / P1×1 / P2×3）；PHPCS、Plugin Check 与覆盖率门禁均已转阻塞；凡未达到实证完成标准者均不标记「已完成」。

---

## 四、统计摘要（2026-12-14 3.2.0 收口后）

- 当前未完成 **4 项**（P0×0 / P1×1 / P2×3）：WPORG-001、VERIFY-006、VERIFY-008、B-T015。
- 3.2.0 验证基线：PHPUnit **172 tests / 868 assertions**、PHPCS **193 文件 0 error / 0 warning**、PHP lint **193 文件 0 失败**、版本一致性通过、语言包 **305 条**三方一致且 100% 已翻译；覆盖率 **71.80%**（3583/4990 statements）且 CI 已阻断；真机 WordPress + SQLite 回归通过（9 个 tabpanel、Metabox、工具栏、菜单高级交互）。
- 未达标项：多站点与大表压测项仍未完成；WordPress.org 账号已确认为 `xepin`（显示名 Sut），不再构成提交阻塞。
- 环境边界：本机已具备 PHP / Composer / PHPCS / Xdebug 与 WordPress 7.2 + SQLite 运行时；仍缺 MySQL 5.6 / 多站点 / 大表环境。
- `>200` 行源文件：**0 个**（统计口径为非测试源码；测试文件按用例聚合，单文件可超过 200 行）；REFACTOR-020 已完成归档，拆分后公开 API 保持不变。
- 英文镜像：**8 份已交付**，全部登记于 `docs/README.md`。

---

## 五、Admin UI 定制（AUI 系列，2026-12-13 新增）

规范：[`specs/admin-ui-customization/spec.md`](specs/admin-ui-customization/spec.md)。目标：将 WP Admin UI Customize 的优秀后台定制能力以原生方式并入 Admin Kit；**不复制其代码**，按 `AdminKit\Modules\*` 重写。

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
| AUI-012 | 验证 | 真机验证角色作用域、后台/前台/登录页效果，回归 PHPUnit/PHPCS/Plugin Check | P1 | 已完成（PHPUnit 172/868、PHPCS 193 文件 0/0、PHP lint 0 失败、覆盖率 71.80%、真机 WordPress + SQLite 通过、干净包 Plugin Check 0 error；GitHub Actions 待推送后复跑） | Tanox | 2026-12-14 |

> 完成口径：AUI-002 ~ AUI-007 需代码、测试、语言包与真机验证同时满足；AUI-008 起为结构化功能，须先落 option 清洗与 UI，再补测试。

---

## 六、待决事项（需用户确认，2026-12-16 登记）

以下四项阻塞在没有明确结论前不推进，默认按「保守选项」保持现状；用户确认后回填结论并解除或调整。

| 编号 | 待决问题 | 可选项 | 默认（未确认时） |
|------|----------|--------|------------------|
| D-01 | GitHub 推送凭据 | ① 由我代你在本机完成 GitHub 登录后推送；② 你稍后自行登录再让我推；③ 提供 PAT；④ 暂不推送 | ④ 暂不推送：保留本地提交 `6d72a0f`，远端仍为 `39100d1`，不改远端状态 |
| D-02 | `settings_capability`（R-UI-24 设置页按角色授权） | ① 不实现，保持 `manage_options`；② 实现为可选开关、默认关闭；③ 实现并默认开启 | ① 不实现：避免低权限角色获得设置写权限，规范中标注为「不采纳」 |
| D-03 | 3.2.0 Tag 与 GitHub Release | ① CI 全绿后再发；② 推送后立刻发；③ 暂不发版 | ① CI 全绿后再发：版本号已 bump 3.2.0，但不打 Tag、不发 Release |
| D-04 | VERIFY-006 / VERIFY-008 / B-T015 | ① 保持阻塞并归档说明；② 本机搭多站点 + 大表继续验；③ 只做多站点验证 | ① 保持阻塞：环境与素材缺失，不虚假完成 |

> 决策口径：任何一项都不影响已完成的 AUI-008/009/010 代码与本地验证结论；D-01 解除后即可推送并触发 GitHub Actions（11 个 job），届时再按 CI 结果决定 D-03。

---

*本清单为过程性文档，随迭代更新；版本号变更见根 `CHANGELOG.md`。已完成项见 `docs/tasks-done.md`。*
