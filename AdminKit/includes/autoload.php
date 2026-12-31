<?php
/**
 * AdminKit PSR-4 Autoloader
 *
 * @package AdminKit
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

// Stubs 仅在非 WordPress 环境（如 CLI 运行 PHPUnit）下加载，
// 用于让 autoloader 在缺少 WP 函数时仍能完成类文件加载。
// 真实 WP 环境下 ABSPATH 已定义，整段逻辑被跳过，不会污染全局函数表。
if ( ! defined( 'ABSPATH' ) ) {
    require_once __DIR__ . '/admin-kit-wordpress-stubs.php';

    if ( file_exists( __DIR__ . '/composer-stub.php' ) ) {
        require_once __DIR__ . '/composer-stub.php';
    }

    if ( file_exists( __DIR__ . '/elementor-stub.php' ) ) {
        require_once __DIR__ . '/elementor-stub.php';
    }

    // 为 IDE/CLI 环境定义 ABSPATH，使后续类文件的守卫放行
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

/**
 * 显式类名 → 文件路径映射（相对 ADMIN_KIT_PLUGIN_DIR）
 *
 * 覆盖历史缩写词、下划线类名以及「文件名与 trait/class 名不一致」的拆分文件，
 * 保证任何公开类/ trait 都能脱离加载顺序独立触发自动加载。保持既有文件名不变，
 * 以免 require_once 引用与测试路径失效。
 *
 * @var array
 */
$admin_kit_explicit_class_map = array(
    'Modules\\Admin\\Classes\\AdminUIAdminBarAjaxTasks'        => 'includes/modules/admin/classes/class-admin-kit-admin-ui-admin-bar-ajax-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIAdminBarApplyTasks'        => 'includes/modules/admin/classes/class-admin-kit-admin-ui-admin-bar-apply-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIAdminBarRenderTasks'       => 'includes/modules/admin/classes/class-admin-kit-admin-ui-admin-bar-render-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIAdminTasks'                => 'includes/modules/admin/classes/class-admin-kit-admin-ui-admin-tasks.php',
    'Modules\\Admin\\Classes\\AdminUILoginTasks'                => 'includes/modules/admin/classes/class-admin-kit-admin-ui-login-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIMetaboxAjaxTasks'          => 'includes/modules/admin/classes/class-admin-kit-admin-ui-metabox-ajax-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIMetaboxApplyTasks'         => 'includes/modules/admin/classes/class-admin-kit-admin-ui-metabox-apply-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIMetaboxDiscoveryTasks'     => 'includes/modules/admin/classes/class-admin-kit-admin-ui-metabox-discovery-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIMetaboxRenderTasks'        => 'includes/modules/admin/classes/class-admin-kit-admin-ui-metabox-render-tasks.php',
    'Modules\\Admin\\Classes\\AdminUIScopeTasks'                => 'includes/modules/admin/classes/class-admin-kit-admin-ui-scope-tasks.php',
    'Modules\\Admin\\Classes\\AdminUISiteTasks'                 => 'includes/modules/admin/classes/class-admin-kit-admin-ui-site-tasks.php',
    'Modules\\Admin\\Classes\\Login_TOTP'                       => 'includes/modules/admin/classes/class-admin-kit-login-totp.php',
    'Modules\\Admin\\Settings\\SettingsFieldDefinitionsFields'  => 'includes/modules/admin/settings/class-admin-kit-settings-field-definitions-fields-tasks.php',
    'Modules\\Core\\Classes\\ErrorHandlingTasks'                => 'includes/modules/core/classes/class-admin-kit-error-handler-handling-tasks.php',
    'Modules\\Core\\Classes\\ErrorLoggingTasks'                 => 'includes/modules/core/classes/class-admin-kit-error-handler-logging-tasks.php',
    'Modules\\Utilities\\Classes\\ADMIN_KIT_Errors'             => 'includes/modules/utilities/classes/class-admin-kit-helpers.php',
);

/**
 * Register autoloader for AdminKit classes
 */
spl_autoload_register(
    function ( $class ) use ( $admin_kit_explicit_class_map ) {
        // Check if the class belongs to our namespace
        if ( strpos( $class, 'AdminKit\\' ) !== 0 ) {
                return;
        }

        // Remove namespace prefix
        $class_name = substr( $class, strlen( 'AdminKit\\' ) );

        // Build full file path
        $plugin_dir = defined( 'ADMIN_KIT_PLUGIN_DIR' ) ? ADMIN_KIT_PLUGIN_DIR : dirname( __DIR__ ) . '/';

        // 显式映射优先：确定性命中历史缩写词与文件名不一致的类/trait
        if ( isset( $admin_kit_explicit_class_map[ $class_name ] ) ) {
            $explicit_file = $plugin_dir . $admin_kit_explicit_class_map[ $class_name ];
            if ( file_exists( $explicit_file ) ) {
                require_once $explicit_file;
                return;
            }
        }

        // Split namespace parts
        $namespace_parts = explode( '\\', $class_name );
        $class_basename  = array_pop( $namespace_parts );

        // 历史类名含下划线（如 Security_Headers）时，先去除下划线再转 kebab-case，
        // 避免生成双连字符文件名（class-admin-kit-security--headers.php）导致类不可加载。
        // 连续大写缩写（如 TOTP / UI）作为一个 kebab 段处理，避免逐字母拆成 t-o-t-p。
        // 新增类按 .github/CONTRIBUTING.md §3 使用 PascalCase，禁止下划线。
        $class_basename = str_replace( '_', '', $class_basename );
        $class_basename = preg_replace( '/([A-Z]{2,})([A-Z][a-z])/', '$1-$2', $class_basename );
        $class_basename = preg_replace( '/([a-z0-9])([A-Z])/', '$1-$2', $class_basename );
        $class_file     = strtolower( $class_basename );

        // Build directory path from namespace parts
        $dir_path = '';
        if ( ! empty( $namespace_parts ) ) {
            foreach ( $namespace_parts as $part ) {
                $dir_path .= strtolower( $part ) . '/';
            }
        }

        // Check for files in different locations
        $file_locations = array();

        // Check for modular structure first
        if ( ! empty( $namespace_parts ) && $namespace_parts[0] === 'Modules' ) {
            // Rebuild dir path without 'modules' prefix
            $modular_dir_path = '';
            if ( count( $namespace_parts ) > 1 ) {
                $modular_parts = array_slice( $namespace_parts, 1 ); // Remove 'Modules' part
                foreach ( $modular_parts as $part ) {
                        $modular_dir_path .= strtolower( $part ) . '/';
                }
            }

            // For modular structure
            $file_locations[] = $plugin_dir . 'includes/modules/' . $modular_dir_path . 'class-admin-kit-' . $class_file . '.php';
            $file_locations[] = $plugin_dir . 'includes/modules/' . $modular_dir_path . $class_file . '.php';

            // For modular classes without prefix
            $file_locations[] = $plugin_dir . 'includes/modules/' . $modular_dir_path . $class_basename . '.php';
        }
        // For AJAX handlers
        elseif ( ! empty( $namespace_parts ) && $namespace_parts[0] === 'AJAX' ) {
                $file_locations[] = $plugin_dir . 'includes/' . $dir_path . $class_file . '-ajax.php';
                $file_locations[] = $plugin_dir . 'includes/ajax/' . $class_file . '-ajax.php';
        }
        // For Settings handlers
        elseif ( ! empty( $namespace_parts ) && $namespace_parts[0] === 'Settings' ) {
                $file_locations[] = $plugin_dir . 'includes/' . $dir_path . $class_file . '.php';
                $file_locations[] = $plugin_dir . 'includes/settings/' . $class_file . '.php';
        }
        // For main classes
        else {
                $file_locations[] = $plugin_dir . 'includes/class-admin-kit-' . $class_file . '.php';
        }

        // Check if any of the file locations exist
        foreach ( $file_locations as $file ) {
            if ( file_exists( $file ) ) {
                require_once $file;
                return;
            }
        }
    }
);
