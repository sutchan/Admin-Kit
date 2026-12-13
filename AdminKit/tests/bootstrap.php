<?php
/**
 * PHPUnit bootstrap file
 *
 * 在非 WordPress 运行时提供最小 WP 函数 polyfill，并加载插件过程式
 * 核心函数，使单元测试（无需完整 WP 环境）可独立运行并验证插件逻辑。
 *
 * @package AdminKit
 * @version 1.9.19
 */

// 提前定义 ABSPATH：阻止 autoloader 加载空白 IDE stub，并确保核心函数文件不 exit
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'ARRAY_A' ) ) {
    define( 'ARRAY_A', 'ARRAY_A' );
}

// 守卫化全局 polyfill：兜底插件代码在 CLI 测试环境可能调用的 WP 函数
require_once __DIR__ . '/wp-polyfill.php';

// 默认设置唯一来源（激活钩子与设置校验共用，测试同样需要）
require_once dirname( __DIR__ ) . '/includes/admin-kit-default-settings.php';

// 定义插件核心常量（主插件文件在测试环境中不加载，故在此补齐）
if ( ! defined( 'ADMIN_KIT_TEXT_DOMAIN' ) ) {
    define( 'ADMIN_KIT_TEXT_DOMAIN', 'admin-kit' );
}

if ( ! defined( 'ADMIN_KIT_VERSION' ) ) {
    define( 'ADMIN_KIT_VERSION', trim( (string) file_get_contents( dirname( __DIR__, 2 ) . '/VERSION' ) ) );
}

if ( ! defined( 'ADMIN_KIT_PLUGIN_DIR' ) ) {
    define( 'ADMIN_KIT_PLUGIN_DIR', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'ADMIN_KIT_PLUGIN_URL' ) ) {
    define( 'ADMIN_KIT_PLUGIN_URL', 'https://example.test/wp-content/plugins/admin-kit/' );
}

// 最小 WordPress 函数 polyfill（仅覆盖测试所需，行为等价于 WP 核心）
// 最小 WordPress 函数 polyfill（拆至 bootstrap-polyfill.php，加载顺序保持不变）
require_once __DIR__ . '/bootstrap-polyfill.php';

// 翻译函数 polyfill 单独成文件，避免 bootstrap-polyfill.php 超过 200 行
require_once __DIR__ . '/bootstrap-polyfill-i18n.php';

// 后台页面/文件系统/角色等覆盖率测试用填充，保持设置页与缓存可渲染
require_once __DIR__ . '/bootstrap-polyfill-coverage.php';

// 用户 meta / 密码哈希 polyfill，供两步验证恢复码测试使用
require_once __DIR__ . '/wp-polyfill-user-meta.php';

// 加载 PSR-4 autoloader（ABSPATH 已定义，不会加载空白 IDE stub）
require_once dirname( __DIR__ ) . '/includes/autoload.php';

// 加载过程式核心函数（定义 admin_kit_get_settings / admin_kit_get_version 等）
require_once dirname( __DIR__ ) . '/includes/admin-kit-core-functions.php';
