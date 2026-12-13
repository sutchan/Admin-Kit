<?php
/**
 * 覆盖率测试用 WordPress 函数填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'add_query_arg' ) ) {
    /**
     * 追加查询参数。
     *
     * @param mixed  $args 参数.
     * @param string $url URL.
     * @param string $url_legacy 第三个参数（key/value 形式时的 URL）.
     * @return string
     */
    function add_query_arg( $args, $url = '', $url_legacy = '' ) {
        if ( is_array( $args ) ) {
            $query = http_build_query( $args );
            $base  = (string) $url;
        } else {
            $query = rawurlencode( (string) $args ) . '=' . rawurlencode( (string) $url );
            $base  = (string) $url_legacy;
        }
        return $base . ( false === strpos( $base, '?' ) ? '?' : '&' ) . $query;
    }
}

if ( ! function_exists( 'wp_upload_dir' ) ) {
    /**
     * 返回上传目录。
     *
     * @return array
     */
    function wp_upload_dir() {
        $base = sys_get_temp_dir() . '/admin-kit-phpunit-uploads';
        if ( ! is_dir( $base ) ) {
            mkdir( $base, 0777, true );
        }
        return array(
		'basedir' => $base,
		'baseurl' => 'https://example.test/uploads',
		);
    }
}

if ( ! function_exists( 'wp_mkdir_p' ) ) {
    /**
     * 递归创建目录。
     *
     * @param string $target 目录.
     * @return bool
     */
    function wp_mkdir_p( $target ) {
        return is_dir( $target ) || mkdir( $target, 0777, true );
    }
}

if ( ! function_exists( 'wp_delete_file' ) ) {
    /**
     * 删除文件。
     *
     * @param string $file 文件.
     * @return bool
     */
    function wp_delete_file( $file ) {
        return file_exists( $file ) ? unlink( $file ) : false;
    }
}

if ( ! function_exists( 'get_current_user_id' ) ) {
    /**
     * 返回当前用户 ID。
     *
     * @return int
     */
    function get_current_user_id() {
        return (int) $GLOBALS['admin_kit_test_user_id'];
    }
}

if ( ! function_exists( 'get_role' ) ) {
    /**
     * 返回角色对象。
     *
     * @param string $role slug.
     * @return mixed
     */
    function get_role( $role ) {
        return isset( $GLOBALS['admin_kit_test_roles'][ $role ] ) ? $GLOBALS['admin_kit_test_roles'][ $role ] : null;
    }
}

if ( ! class_exists( 'AdminKit_Test_Role' ) ) {
    /**
     * 测试角色对象。
     */
    class AdminKit_Test_Role {

        /**
         * 角色名。
         *
         * @var string
         */
        public $name = '';

        /**
         * 能力表。
         *
         * @var array
         */
        public $capabilities = array();

        /**
         * 添加能力。
         *
         * @param string $cap 能力.
         * @param bool   $grant 是否授予.
         * @return void
         */
        public function add_cap( $cap, $grant = true ) {
            $this->capabilities[ $cap ] = (bool) $grant;
        }

        /**
         * 移除能力。
         *
         * @param string $cap 能力.
         * @return void
         */
        public function remove_cap( $cap ) {
            unset( $this->capabilities[ $cap ] );
        }
    }
}

if ( ! function_exists( 'add_role' ) ) {
    /**
     * 添加角色。
     *
     * @param string $role slug.
     * @param string $name 名称.
     * @param array  $caps 能力.
     * @return object|null
     */
    function add_role( $role, $name, $caps = array() ) {
        $object                                   = new AdminKit_Test_Role();
        $object->name                             = $name;
        $object->capabilities                     = array_fill_keys( array_keys( $caps ), true );
        $GLOBALS['admin_kit_test_roles'][ $role ] = $object;
        return $object;
    }
}

if ( ! function_exists( 'remove_role' ) ) {
    /**
     * 删除角色。
     *
     * @param string $role slug.
     * @return bool
     */
    function remove_role( $role ) {
        unset( $GLOBALS['admin_kit_test_roles'][ $role ] );
        return true;
    }
}

if ( ! function_exists( 'get_locale' ) ) {
    /**
     * 返回站点语言。
     *
     * @return string
     */
    function get_locale() {
        return 'zh_CN';
    }
}

if ( ! function_exists( 'is_multisite' ) ) {
    /**
     * 是否多站点。
     *
     * @return bool
     */
    function is_multisite() {
        return ! empty( $GLOBALS['admin_kit_test_multisite'] );
    }
}

if ( ! function_exists( 'is_plugin_active' ) ) {
    /**
     * 插件是否启用。
     *
     * @param string $plugin 插件.
     * @return bool
     */
    function is_plugin_active( $plugin ) {
        return true;
    }
}

if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
    /**
     * 插件是否网络启用。
     *
     * @param string $plugin 插件.
     * @return bool
     */
    function is_plugin_active_for_network( $plugin ) {
        return ! empty( $GLOBALS['admin_kit_test_network_active'] );
    }
}

if ( ! function_exists( 'plugin_basename' ) ) {
    /**
     * 返回插件 basename。
     *
     * @param string $file 文件.
     * @return string
     */
    function plugin_basename( $file ) {
        return 'admin-kit/admin-kit.php';
    }
}

if ( ! function_exists( 'get_plugin_data' ) ) {
    /**
     * 返回插件头信息。
     *
     * @param string $file 文件.
     * @return array
     */
    function get_plugin_data( $file ) {
        return array(
		'Name' => 'Admin Kit',
		'Version' => '3.1.1',
		);
    }
}

if ( ! function_exists( 'current_time' ) ) {
    /**
     * 返回当前时间。
     *
     * @param string $type 类型.
     * @return string
     */
    function current_time( $type = 'mysql' ) {
        return gmdate( 'Y-m-d H:i:s' );
    }
}

if ( ! function_exists( 'wp_next_scheduled' ) ) {
    /**
     * 返回下一次计划时间。
     *
     * @param string $hook 钩子.
     * @return mixed
     */
    function wp_next_scheduled( $hook ) {
        return isset( $GLOBALS['admin_kit_test_schedules'][ $hook ] ) ? $GLOBALS['admin_kit_test_schedules'][ $hook ] : false;
    }
}

if ( ! function_exists( 'wp_schedule_event' ) ) {
    /**
     * 注册计划任务。
     *
     * @param int    $timestamp 时间.
     * @param string $recurrence 周期.
     * @param string $hook 钩子.
     * @return bool
     */
    function wp_schedule_event( $timestamp, $recurrence, $hook ) {
        $GLOBALS['admin_kit_test_schedules'][ $hook ] = $timestamp;
        return true;
    }
}

if ( ! function_exists( 'wp_clear_scheduled_hook' ) ) {
    /**
     * 清除计划任务。
     *
     * @param string $hook 钩子.
     * @return bool
     */
    function wp_clear_scheduled_hook( $hook ) {
        unset( $GLOBALS['admin_kit_test_schedules'][ $hook ] );
        return true;
    }
}

if ( ! function_exists( 'wp_add_dashboard_widget' ) ) {
    /**
     * 注册仪表盘小部件。
     *
     * @param string $id 标识.
     * @param string $title 标题.
     * @param mixed  $callback 回调.
     * @return void
     */
    function wp_add_dashboard_widget( $id, $title, $callback ) {
        $GLOBALS['admin_kit_test_dashboard_widgets'][ $id ] = $callback;
    }
}

if ( ! function_exists( 'absint' ) ) {
    /**
     * 转换为非负整数。
     *
     * @param mixed $value 值.
     * @return int
     */
    function absint( $value ) {
        return abs( (int) $value );
    }
}

if ( ! function_exists( 'maybe_unserialize' ) ) {
    /**
     * 反序列化。
     *
     * @param mixed $value 值.
     * @return mixed
     */
    function maybe_unserialize( $value ) {
        return $value;
    }
}

if ( ! function_exists( 'status_header' ) ) {
    /**
     * 设置响应状态。
     *
     * @param int $code 状态码.
     * @return void
     */
    function status_header( $code ) {
        $GLOBALS['admin_kit_test_status'] = (int) $code;
    }
}

if ( ! function_exists( 'wp_safe_redirect' ) ) {
    /**
     * 安全跳转。
     *
     * @param string $url URL.
     * @return bool
     */
    function wp_safe_redirect( $url ) {
        $GLOBALS['admin_kit_test_redirect'] = $url;
        return true;
    }
}

require_once __DIR__ . '/bootstrap-polyfill-coverage-part3.php';
