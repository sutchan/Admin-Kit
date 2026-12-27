# Wiki Source

> **Applies to**: 3.3.2 | **Updated**: 2026-12-24 | **Status**: Wiki source guide
> Wiki page sources live in `docs/wiki/`; the single authoritative development guideline is [`../../.github/CONTRIBUTING.md`](../../.github/CONTRIBUTING.md).

This directory holds the GitHub Wiki page sources:

- `Home.md` / `Home.en.md` — Home
- `Installation.md` / `Installation.en.md` — Installation
- `Configuration.md` / `Configuration.en.md` — Configuration
- `FAQ.md` / `FAQ.en.md` — FAQ
- `Troubleshooting.md` / `Troubleshooting.en.md` — Troubleshooting
- `README.md` / `README.en.md` — this guide

The Chinese display name is 「管理工具箱」; the English brand remains Admin Kit. The settings entry is 「设置 > 管理工具箱」 (English UI: Settings > Admin Kit). Page content stays aligned with the 3.3.2 code facts.

GitHub Wiki is a separate Git repository and the REST API has no "create home page" endpoint. After enabling Wiki on the repository, create any home page in the web UI first, then clone `sutchan/Admin-Kit.wiki.git`, commit and push this directory's content. Publishing steps:

```bash
git clone https://github.com/sutchan/Admin-Kit.wiki.git wiki
cp docs/wiki/*.md wiki/
cd wiki
git add .
git commit -m "docs(wiki): publish Admin Kit help pages"
git push
```

To update a single page, edit the corresponding `Home`, `Installation`, `Configuration`, `FAQ`, or `Troubleshooting` page directly in GitHub Wiki; keep this directory's source files in sync before publishing. The English mirror pages live under the `*.en` page names.
