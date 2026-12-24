<?php
/**
 * Wp-polyfill-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 1.9.19
 */

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! function_exists( 'sanitize_html_class' ) ) {
    /**
     * @param mixed $class
     * @param mixed $fallback
     * @return mixed
     */
    function sanitize_html_class( $class, $fallback = '' ) {
        $sanitized = preg_replace( '/[^A-Za-z0-9\-_]/', '', (string) $class );
        return $sanitized !== '' ? $sanitized : $fallback;
    }
}
if ( ! function_exists( 'wp_kses_post' ) ) {
    /**
     * @param mixed $data
     * @return mixed
     */
    function wp_kses_post( $data ) {
        return $data;
    }
}
if ( ! function_exists( 'wp_get_current_user' ) ) {
    /**
     * @return mixed
     */
    function wp_get_current_user() {
        if ( isset( $GLOBALS['admin_kit_test_current_user'] ) ) {
            return $GLOBALS['admin_kit_test_current_user'];
        }
        $user               = new \stdClass();
        $user->ID           = 0;
        $user->roles        = array( 'administrator' );
        $user->display_name = 'Test User';
        return $user;
    }
}
if ( ! function_exists( 'wp_json_encode' ) ) {
    /**
     * @param mixed $data
     * @param mixed $flags
     * @return mixed
     */
    function wp_json_encode( $data, $flags = 0 ) {
        return json_encode( $data, $flags );
    }
}
if ( ! function_exists( 'wp_parse_args' ) ) {
    /**
     * @param mixed $args
     * @param mixed $defaults
     * @return mixed
     */
    function wp_parse_args( $args, $defaults = array() ) {
        if ( is_object( $args ) ) {
            $args = get_object_vars( $args );
        }
        if ( ! is_array( $args ) ) {
            wp_parse_str( (string) $args, $args );
        }
        return array_merge( (array) $defaults, (array) $args );
    }
}
if ( ! function_exists( 'wp_parse_str' ) ) {
    /**
     * @param mixed $string
     * @param mixed $array
     * @return mixed
     */
    function wp_parse_str( $string, &$array ) {
        parse_str( (string) $string, $out );
        $array = $out;
        return;
    }
}
if ( ! function_exists( 'get_user_by' ) ) {
    /**
     * @param mixed $field
     * @param mixed $value
     * @return mixed
     */
    function get_user_by( $field, $value ) {
        return isset( $GLOBALS['admin_kit_test_user_by'] ) ? $GLOBALS['admin_kit_test_user_by'] : false;
    }
}
if ( ! function_exists( 'user_can' ) ) {
    /**
     * @param mixed $user
     * @param mixed $capability
     * @return mixed
     */
    function user_can( $user, $capability ) {
        return ! isset( $GLOBALS['admin_kit_test_user_can'] ) || ! empty( $GLOBALS['admin_kit_test_user_can'] );
    }
}
if ( ! function_exists( 'wp_redirect' ) ) {
    /**
     * @param mixed $location
     * @param mixed $status
     * @return mixed
     */
    function wp_redirect( $location, $status = 302 ) {
        return false;
    }
}

if ( ! function_exists( 'plugin_dir_url' ) ) {
    /**
     * 返回固定测试前缀 + 传入目录路径，使「常量缺失时回退到 plugin_dir_url()」
     * 的分支可被单元测试覆盖。
     *
     * @param mixed $file
     * @return mixed
     */
    function plugin_dir_url( $file ) {
        $path = (string) $file;
        $path = rtrim( str_replace( '\\', '/', $path ), '/' );

        return 'https://example.test/wp-content/plugins/' . basename( $path ) . '/';
    }
}
if ( ! function_exists( 'plugin_dir_path' ) ) {
    /**
     * @param mixed $file
     * @return mixed
     */
    function plugin_dir_path( $file ) {
        return rtrim( str_replace( '\\', '/', (string) $file ), '/' ) . '/';
    }
}
