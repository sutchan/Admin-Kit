# WordPress.org 目录素材（.wordpress-org/）

本目录存放 WordPress.org 插件目录页使用的品牌素材，**不随插件 zip 发布**，上传走官方 SVN 的 `assets/` 目录（见 [`docs/plugin-submission-guide.md`](../docs/plugin-submission-guide.md) §7）。

| 文件 | 尺寸 | 用途 |
|------|------|------|
| `icon-128x128.png` | 128×128 | 插件列表与详情页图标（1x） |
| `icon-256x256.png` | 256×256 | 图标 Retina（2x） |
| `banner-772x250.jpg` | 772×250 | 目录页横幅（1x） |
| `banner-1544x500.jpg` | 1544×500 | 横幅 Retina（2x） |
| `screenshot-1.png` | 1090×700 | 目录页截图 1：安全设置 |
| `screenshot-2.png` | 1090×680 | 目录页截图 2：菜单管理 |

约定：

- 仅使用 PNG / JPG；图标为正方形、无透明留白裁切，横幅按 772×250 与 1544×500 两档提供。
- 截图（`screenshot-1.png`、`screenshot-2.png`）为启用插件后的后台真实界面，从设置页截取并裁剪掉侧边栏与测试环境信息；分别在 `readme.txt` 的 `== Screenshots ==` 中说明（安全设置、菜单管理）。
- 替换素材不需要发新版本，按官方 asset 更新流程提交即可。

> 素材为 2.0.1 首版品牌稿（盾牌 + 扫帚线性图标，深蓝渐变底），可按品牌需要替换；替换后保持文件名与尺寸不变。
