<?php
/**
 * AdminKit-wordpress-stubs-data.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'add_submenu_page' ) ) {
    /**
     * @param mixed $parent_slug
     * @param mixed $page_title
     * @param mixed $menu_title
     * @param mixed $capability
     * @param mixed $menu_slug
     * @param mixed $function
     * @return mixed
     */
    function add_submenu_page( $parent_slug, $page_title, $menu_title, $capability, $menu_slug, $function = '' ) {
        return $menu_slug;
    }
}
if ( ! function_exists( 'override_function' ) ) {
    /**
     * @param mixed $function
     * @param mixed $callback
     * @return mixed
     */
    function override_function( $function, $callback ) {
        return false;
    }
}
if ( ! function_exists( 'runkit_function_redefine' ) ) {
    /**
     * @param mixed $function_name
     * @param mixed $argument_list
     * @param mixed $code
     * @return mixed
     */
    function runkit_function_redefine( $function_name, $argument_list, $code ) {
        return false;
    }
}
if ( ! function_exists( 'wp_enqueue_script' ) ) {
    /**
     * @param mixed $handle
     * @param mixed $src
     * @param mixed $deps
     * @param mixed $ver
     * @param mixed $in_footer
     * @return void
     */
    function wp_enqueue_script( $handle, $src = '', $deps = array(), $ver = false, $in_footer = false ) {
    }
}
if ( ! function_exists( 'wp_localize_script' ) ) {
    /**
     * @param mixed $handle
     * @param mixed $object_name
     * @param mixed $l10n
     * @return void
     */
    function wp_localize_script( $handle, $object_name, $l10n ) {
    }
}
if ( ! function_exists( 'wp_create_nonce' ) ) {
    /**
     * @param mixed $action
     * @return mixed
     */
    function wp_create_nonce( $action = -1 ) {
        return '';
    }
}
if ( ! function_exists( 'size_format' ) ) {
    /**
     * @param mixed $bytes
     * @param mixed $decimals
     * @return mixed
     */
    function size_format( $bytes, $decimals = 0 ) {
        return '';
    }
}
if ( ! function_exists( 'get_locale' ) ) {
    /**
     * @return mixed
     */
    function get_locale() {
        return 'en_US';
    }
}
if ( ! function_exists( 'is_multisite' ) ) {
    /**
     * @return mixed
     */
    function is_multisite() {
        return false;
    }
}
if ( ! function_exists( 'plugin_dir_path' ) ) {
    /**
     * @param mixed $file
     * @return mixed
     */
    function plugin_dir_path( $file ) {
        return dirname( $file ) . '/';
    }
}
if ( ! function_exists( 'plugin_dir_url' ) ) {
    /**
     * @param mixed $file
     * @return mixed
     */
    function plugin_dir_url( $file ) {
        return '';
    }
}
if ( ! function_exists( 'flush_rewrite_rules' ) ) {
    /**
     * @param mixed $hard
     * @return void
     */
    function flush_rewrite_rules( $hard = true ) {
    }
}
if ( ! function_exists( 'get_bloginfo' ) ) {
    /**
     * @param mixed $show
     * @param mixed $filter
     * @return mixed
     */
    function get_bloginfo( $show = '', $filter = 'raw' ) {
        return '';
    }
}
if ( ! function_exists( 'get_admin_bar' ) ) {
    /**
     * @return mixed
     */
    function get_admin_bar() {
        return null;
    }
}
