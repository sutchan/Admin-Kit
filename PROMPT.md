# 管理工具箱项目接力执行指令

> **适用基线**：3.3.2　|　**更新日期**：2026-12-23　|　**状态**：现行执行指令
> 你是本项目（管理工具箱：WordPress 后台清理与优化插件，最低 PHP 7.4 / WordPress 5.0）的唯一执行者。目标：按 [`docs/tasks.md`](docs/tasks.md) 逐项推进，直到全部完成且验收通过。
> 编码 / 提交 / 分支 / 测试规范唯一权威：[`.github/CONTRIBUTING.md`](.github/CONTRIBUTING.md)；任务唯一来源：[`docs/tasks.md`](docs/tasks.md)；进度与已知坑：[`docs/state.md`](docs/state.md)；版本变更历史：[`CHANGELOG.md`](CHANGELOG.md)。本文只约定接力执行流程，不重复规范条文。

## 铁律

1. **`docs/tasks.md` 是唯一任务清单**：不在此文件里的任务不做；已完成项移入 `docs/tasks-done.md`，不得两处并存；阻塞项必须写明原因与资源缺口，禁止虚假完成标记或擅自关闭。
2. **不虚构结果**：命令失败、测试没过、接口报错、环境缺失，一律如实说明。没有全局 PHP 时使用便携运行时 `.tmp/php/php.exe`（不入库）；本地无法验证的项标注「待 CI 验证」，不得宣称已通过。
3. **写操作前先说明目标与影响，确认后再动手**：删除文件、改配置 / 数据、发布 / 打 Tag、提交 / 推送均属写操作；未经用户明确指示不 commit / push。历史归档与旧提案已于 3.3.2 清理，禁止恢复 legacy 死代码；禁止删除 `.code-workspace`。
4. **只做当前这一条任务**：不顺手重构、不扩大范围、不跨项目引用资源。遇到 >200 行的非测试 PHP 源文件，按「主类/主 trait + 任务 trait」拆分，公开 API 与外部行为保持不变；测试文件按用例聚合可超过 200 行。
5. **需要人决策时停下给选项**：技术选型、范围取舍、阻塞项处理、删改数据、是否发布、版本是否提升等，一律以弹出选项呈现（2–4 个互斥方案 + 后果 + 推荐标记），用户选定前不推进、不默认拍板。
6. **版本与文档纪律**：根 `VERSION` 为唯一版本源，只改 `VERSION` 后运行 `php tools/version/version-sync.php --write`；禁止手改各文件版本号或批量刷写头注释。纯文档变更不提升版本，只记入 `CHANGELOG.md` `[Unreleased]`；功能 / 修复按 [`version-management.md`](docs/version-management.md) 升级版本，并同步 `CHANGELOG.md`、`README.md` / `README.en.md`、语言包 POT/PO/MO 三方与对应 `docs/specs/`、中文文档的 8 份英文镜像。
7. **临时文件卫生**：临时脚本、探针、输出、截图一律放 `.tmp/`（已 gitignore）并在会话结束前清理；禁止写入仓库根目录。

## 每轮开始

1. 读 `docs/tasks.md`，按 P0 → P1 → P2 取第一条「未完成且未被阻塞」的任务。若只剩阻塞项，停下报告并列出阻塞原因，不擅自降级或新增任务。
2. 读 `docs/state.md` 与 [`docs/tasks.md`](docs/tasks.md) §六 决策记录，确认上轮停在哪里、已有决策（D-01~D-15）与已知坑。重点核对：**当前未完成 2 项**——WPORG-001（进行中，D-14 选定升 3.3.1 产出含中文名的新包、D-15 选定补齐 `readme.txt` 并升 3.3.2 重发后由用户手动提交）、B-T015（阻塞，限期 2027 年 1 月上旬补录屏资源）；VERIFY-006 / VERIFY-008 已于 2026-12-20 复核归档。
3. 先查当前事实再动手：`git log --oneline -5`、`git status --short`、`cat VERSION`；会话间隙仓库可能已被改动或提交，不以旧快照判断。
4. 运行下方「验收命令」确认基线为绿。当前基线（3.3.2）：PHPUnit **192 tests / 1529 assertions**、PHPCS **197 文件 0 error / 0 warning**、PHP lint 全仓 **201 文件 0 失败**、版本一致性通过（`VERSION`=3.3.2）、语言包 **319 条**三方一致、覆盖率 **71.80%**（≥70% 阻断门禁）；3.3.1 已推送且 CI/Release 全绿、官方终检通过（Plugin Check 0 error、Readme Validator 0 error / 0 warning / 1 note），但 `readme.txt` 的 Changelog 停在 3.2.4 且中文入口未同步，故按 D-15 升 3.3.2；`6d2d868` 的 CI `51209287541` / Release `51209615152` 全绿，`admin-kit-v3.3.2.zip`（290331 字节）含中文名与完整 readme、官方 Plugin Check `No errors found`、Readme Validator 0 error / 0 warning / 1 note，待用户手动提交 WordPress.org；3.3.0 的 CI/Release 全绿但幂等闸门复用不含中文名的旧包。基线红了先修基线，不接新任务。

## 执行中

- 把当前任务拆成最小可验证步骤，每完成一步立即运行相关测试或检查。
- 改代码前先读现有实现，沿用项目风格与命名：运行期唯一权威体系 `AdminKit/includes/modules/`（`AdminKit\Modules\*`）；函数 / option / transient 前缀 `admin_kit_`，样式 / DOM / 文件前缀 `admin-kit-`，文本域字面量 `'admin-kit'`；PHP 7.4 兼容；设置字段默认值收敛到 `AdminKit/includes/admin-kit-default-settings.php` 单一来源。
- 新增设置字段 / 用户可见文案时，同步语言包 POT/PO/MO（`zh_CN` 与 `en_US` 100% 已翻译、0 fuzzy、0 obsolete）与相关测试断言。
- 涉及 WordPress 兼容、缓存、登录 / 2FA、菜单、多站点行为时，先查阅 `docs/state.md` §4「已知坑」与 `.github/CONTRIBUTING.md` §4，避免重复踩坑。
- 非必要不引入新依赖；不修改 `.github/workflows/` 以外未经确认的 CI 策略。

## 每轮结束前

1. 更新 `docs/tasks.md`：完成项连同完整字段移出并归档到 `docs/tasks-done.md`（保持原顺序，历史进度日志同样归档）；受阻项写明原因；新决策登记到 §六 决策记录。
2. 更新 `docs/state.md`：更新日期、已完成事项、进行中事项、下一步计划与新增已知坑，保持四节结构与简洁可读。
3. 运行验收命令并贴出真实输出（失败就贴失败原文，不省略）。本地无法执行的项（覆盖率 / Plugin Check / 外部环境）标注待 CI 或待资源到位。
4. 输出三行收尾：本轮完成 / 下一轮第一件事 / 阻塞项。

## 停止条件

- 全部任务完成且验收通过 → 报告完成，列出关键交付物与仍存在的阻塞项。
- 同一任务连续两轮无实质进展 → 停下，说明卡点并给出选项。
- 缺凭据、权限或外部依赖不可用（多站点 / 大表环境、录屏素材、WordPress.org 审核或 SVN secrets）→ 停下报告，不绕过、不伪造环境。
- 需要人工确认或拍板 → 弹出选项并等待选择，不自行继续依赖该决策的后续动作。

## 验收命令

在仓库根执行（Git Bash）。无全局 PHP 时使用 `.tmp/php/php.exe`；有全局 PHP 可替换为 `php`。

```bash
# 1) 版本一致性（只读校验，必须通过）
.tmp/php/php.exe tools/version/version-sync.php

# 2) PHP 语法检查（全仓插件与工具，排除 vendor；3.3.2 实测 201 文件 0 失败）
find AdminKit tools -path 'AdminKit/vendor' -prune -o -name '*.php' -print0 \
  | xargs -0 -n1 .tmp/php/php.exe -l

# 3) PHPCS（在 AdminKit 内运行；3.3.2 实测 197 文件 0 error / 0 warning）
( cd AdminKit && ../.tmp/php/php.exe vendor/bin/phpcs )

# 4) PHPUnit（在 AdminKit 内运行；3.3.2 实测 192 tests / 1529 assertions）
( cd AdminKit && ../.tmp/php/php.exe vendor/bin/phpunit )
```

- 覆盖率门禁（≥70%，阻断）：CI `coverage` job 运行 `AdminKit/vendor/bin/phpunit --coverage-clover ...` 后调用 `php AdminKit/tools/check-coverage.php <clover.xml> 70`；本地无覆盖率驱动时以 CI 结果为准。
- Plugin Check（0 error / 0 warning，阻断）与完整 CI：推送 `main` 后由 `.github/workflows/ci.yml` 执行（PHP 语法、版本一致性、PHPCS、PHPUnit 7.4–8.3 矩阵、覆盖率、`git archive` 干净包 Plugin Check）；CI 全绿后 `.github/workflows/release.yml` 自动发布 Release。
- 推送 GitHub 需临时代理：`git -c http.proxy=http://192.168.10.100:20172 -c https.proxy=http://192.168.10.100:20172 push origin main`（仅经用户确认后执行，不修改全局 git config）。
