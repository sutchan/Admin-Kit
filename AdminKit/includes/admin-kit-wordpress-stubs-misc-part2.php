<?php
/**
 * AdminKit-wordpress-stubs-misc.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'is_ssl' ) ) {
    /**
     * @return mixed
     */
    function is_ssl() {
        return false;
    }
}
if ( ! function_exists( 'wp_kses_post' ) ) {
    /**
     * @param mixed $data
     * @return mixed
     */
    function wp_kses_post( $data ) {
        return '';
    }
}
if ( ! function_exists( 'sanitize_html_class' ) ) {
    /**
     * @param mixed $class
     * @return mixed
     */
    function sanitize_html_class( $class ) {
        return '';
    }
}
if ( ! function_exists( 'update_user_meta' ) ) {
    /**
     * @param mixed $user_id
     * @param mixed $meta_key
     * @param mixed $meta_value
     * @return mixed
     */
    function update_user_meta( $user_id, $meta_key, $meta_value ) {
        return false;
    }
}
if ( ! function_exists( 'get_user_meta' ) ) {
    /**
     * @param mixed $user_id
     * @param mixed $meta_key
     * @param mixed $single
     * @return mixed
     */
    function get_user_meta( $user_id, $meta_key = '', $single = false ) {
        return false;
    }
}
if ( ! function_exists( 'get_userdata' ) ) {
    /**
     * @param mixed $user_id
     * @return mixed
     */
    function get_userdata( $user_id ) {
        return false;
    }
}
if ( ! function_exists( 'wp_login_url' ) ) {
    /**
     * @param mixed $redirect
     * @param mixed $force_reauth
     * @return mixed
     */
    function wp_login_url( $redirect = '', $force_reauth = false ) {
        return '';
    }
}
if ( ! function_exists( 'add_role' ) ) {
    /**
     * @param mixed $role
     * @param mixed $display_name
     * @param mixed $capabilities
     * @return mixed
     */
    function add_role( $role, $display_name, $capabilities = array() ) {
        return null;
    }
}
if ( ! function_exists( 'get_role' ) ) {
    /**
     * @param mixed $role
     * @return mixed
     */
    function get_role( $role ) {
        return null;
    }
}
if ( ! function_exists( 'remove_role' ) ) {
    /**
     * @param mixed $role
     * @return mixed
     */
    function remove_role( $role ) {
        return false;
    }
}
if ( ! function_exists( 'wp_delete_comment' ) ) {
    /**
     * @param mixed $comment_id
     * @param mixed $force_delete
     * @return mixed
     */
    function wp_delete_comment( $comment_id, $force_delete = false ) {
        return false;
    }
}
if ( ! function_exists( '_get_cron_array' ) ) {
    /**
     * @return mixed
     */
    function _get_cron_array() {
        return array();
    }
}
if ( ! function_exists( 'wp_unschedule_event' ) ) {
    /**
     * @param mixed $timestamp
     * @param mixed $hook
     * @param mixed $args
     * @return mixed
     */
    function wp_unschedule_event( $timestamp, $hook, $args = array() ) {
        return false;
    }
}
