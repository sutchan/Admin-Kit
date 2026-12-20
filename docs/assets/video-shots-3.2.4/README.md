# Admin Kit 视频教程演示截图包（3.2.4）

> 用途：B-T015 视频教程录制时的画面参考 / 对位素材。分辨率为 1600×1200（无头 Chrome 视口），与脚本「1920×1080 录制」比例不同，仅供对位参考，正式成片请按脚本要求重录。

## 生成环境

- 站点：本机 WordPress 7.1.5 + SQLite（`.tmp/wp-runtime/wordpress`），插件 Admin Kit **3.2.4**（Release 干净包）
- 演示数据：5 篇文章（1 篇 Hello world + 4 篇「演示文章」）、2 个页面、1 条评论
- 采集方式：Chrome `--headless=new --window-size=1600,1200 --virtual-time-budget=12000 --screenshot`，本地 mu-plugin 临时自动登录（不入库）

## 文件与脚本镜号对应

| 文件 | 画面 | 对应分镜 |
|------|------|----------|
| `01-dashboard.png` | 仪表盘全景（含 5 篇文章、Admin Kit 概览小部件位） | EP2 1-3 / 4-x 清理前对比 |
| `02-settings-general.png` | 设置页「常规」Tab + 九个 Tab 导航 | EP1 1-5 |
| `03-settings-menu.png` | 设置页「菜单」Tab（菜单排序 / 显示隐藏） | EP2 2-x |
| `04-cleanup.png` | 设置页「清理」Tab（工具栏 / 小部件 / 孤儿数据） | EP2 2-x、EP5 清理清单 |
| `05-performance.png` | 设置页「性能」Tab（Emoji / 嵌入 / Heartbeat / 缓存 / TTL） | EP3 3-x |
| `06-security.png` | 设置页「安全」Tab（版本隐藏 / XML-RPC / REST / 2FA） | EP4 4-x |
| `07-access.png` | 设置页「访问控制」Tab（后台访问限制 / 登录尝试 / 委派能力） | EP4 4-x |
| `08-login.png` | 设置页「登录」Tab（验证码 / 锁定 / 登录页外观） | EP4 4-x |
| `09-diagnostics.png` | 设置页「诊断」Tab（自检项 / 严重级别 / 通知） | EP5 5-x |
| `10-admin-ui.png` | 设置页「界面定制」Tab（按角色定制后台） | EP1 1-5、EP2 2-x |
| `11-plugins.png` | 插件列表（版本 3.2.4 / 启用状态） | EP1 1-2、1-3 |

## 使用提示

1. 每集开录前先对照本表确认画面元素与当前版本一致；如某项在 3.2.x 后续版本有改动，以 `docs/user-guide.md` 为准。
2. 截图为静态画面，不包含鼠标轨迹与悬停态；录制时按 `docs/video-tutorial.md` 的旁白逐字稿补操作过程。
3. 截图中的站点名 `WPCA Local`、数据库标记 `Database: SQLite` 属于测试环境特征，正式录制建议改用干净的演示站点名。
