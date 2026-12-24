<?php
/**
 * AdminKit-wordpress-stubs-misc.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_schedule_event' ) ) {
    /**
     * @param mixed $timestamp
     * @param mixed $recurrence
     * @param mixed $hook
     * @param mixed $args
     * @return mixed
     */
    function wp_schedule_event( $timestamp, $recurrence, $hook, $args = array() ) {
        return false;
    }
}
if ( ! function_exists( 'wp_cache_flush' ) ) {
    /**
     * @return mixed
     */
    function wp_cache_flush() {
        return false;
    }
}
if ( ! function_exists( 'get_num_queries' ) ) {
    /**
     * @return mixed
     */
    function get_num_queries() {
        return 0;
    }
}
if ( ! function_exists( 'timer_stop' ) ) {
    /**
     * @param mixed $echo
     * @param mixed $precision
     * @return mixed
     */
    function timer_stop( $echo = 0, $precision = 3 ) {
        return 0.0;
    }
}
if ( ! function_exists( 'wp_remote_get' ) ) {
    /**
     * @param mixed $url
     * @param mixed $args
     * @return mixed
     */
    function wp_remote_get( $url, $args = array() ) {
        return array();
    }
}
if ( ! function_exists( 'is_wp_error' ) ) {
    /**
     * @param mixed $thing
     * @return mixed
     */
    function is_wp_error( $thing ) {
        return false;
    }
}
if ( ! function_exists( 'wp_remote_retrieve_response_code' ) ) {
    /**
     * @param mixed $response
     * @return mixed
     */
    function wp_remote_retrieve_response_code( $response ) {
        return 200;
    }
}
if ( ! function_exists( 'wp_remote_retrieve_body' ) ) {
    /**
     * @param mixed $response
     * @return mixed
     */
    function wp_remote_retrieve_body( $response ) {
        return '';
    }
}
if ( ! function_exists( 'wp_upload_dir' ) ) {
    /**
     * @param mixed $time
     * @param mixed $create
     * @return mixed
     */
    function wp_upload_dir( $time = null, $create = true ) {
        return array();
    }
}
if ( ! function_exists( 'includes_url' ) ) {
    /**
     * @param mixed $path
     * @return mixed
     */
    function includes_url( $path = '' ) {
        return '';
    }
}
if ( ! function_exists( 'wp_cache_get' ) ) {
    /**
     * @param mixed $key
     * @param mixed $group
     * @param mixed $force
     * @param mixed $found
     * @return mixed
     */
    function wp_cache_get( $key, $group = '', $force = false, &$found = null ) {
        return false;
    }
}
if ( ! function_exists( 'opcache_get_status' ) ) {
    /**
     * @param mixed $force
     * @return mixed
     */
    function opcache_get_status( $force = false ) {
        return false;
    }
}
if ( ! function_exists( 'opcache_reset' ) ) {
    /**
     * @return mixed
     */
    function opcache_reset() {
        return false;
    }
}
if ( ! function_exists( 'set_transient' ) ) {
    /**
     * @param mixed $transient
     * @param mixed $value
     * @param mixed $expiration
     * @return mixed
     */
    function set_transient( $transient, $value, $expiration = 0 ) {
        return false;
    }
}
if ( ! function_exists( 'get_transient' ) ) {
    /**
     * @param mixed $transient
     * @return mixed
     */
    function get_transient( $transient ) {
        return false;
    }
}
