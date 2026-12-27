# Wiki 内容源

> **适用基线**：3.3.2　|　**更新日期**：2026-12-24　|　**状态**：Wiki 源文件说明
> Wiki 页面源文件位于仓库 `docs/wiki/`；开发规范唯一权威来源是 [`../../.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md)。

本目录保存 GitHub Wiki 页面源文件：

- `Home.md` / `Home.en.md` — 首页（中 / 英）
- `Installation.md` / `Installation.en.md` — 安装（中 / 英）
- `Configuration.md` / `Configuration.en.md` — 配置说明（中 / 英）
- `FAQ.md` / `FAQ.en.md` — 常见问题（中 / 英）
- `Troubleshooting.md` / `Troubleshooting.en.md` — 故障排除（中 / 英）
- `README.md` / `README.en.md` — 本说明（中 / 英）

中文原文为权威，英文镜像采用 `<原文件名>.en.md` 命名并逐节对应；中文页面变更须同批同步英文镜像。

中文显示名为「管理工具箱」，英文品牌为 Admin Kit；设置入口为「设置 > 管理工具箱」（英文界面 Settings > Admin Kit）。页面内容与 3.3.2 代码事实保持一致。

GitHub Wiki 是独立 Git 仓库，且 REST API 不提供“创建首页”端点。仓库启用 Wiki 后，需要先在网页端创建任意首页，之后才能通过 `sutchan/Admin-Kit.wiki.git` 克隆、提交并推送本目录内容。发布步骤：

```bash
git clone https://github.com/sutchan/Admin-Kit.wiki.git wiki
cp docs/wiki/*.md wiki/
cd wiki
git add .
git commit -m "docs(wiki): publish Admin Kit help pages"
git push
```

如果只想更新单页，可直接在 GitHub Wiki 页面编辑对应的 `Home`、`Installation`、`Configuration`、`FAQ`、`Troubleshooting` 页面（英文页为 `Home.en`、`Installation.en`、`Configuration.en`、`FAQ.en`、`Troubleshooting.en`）；`cp docs/wiki/*.md wiki/` 会同时同步中英文页面。发布前请同步更新本目录源文件。
