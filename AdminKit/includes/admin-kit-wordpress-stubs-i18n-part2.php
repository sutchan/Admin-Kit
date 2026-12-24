<?php
/**
 * AdminKit-wordpress-stubs-admin.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_add_dashboard_widget' ) ) {
    /**
     * @param mixed $widget_id
     * @param mixed $widget_name
     * @param mixed $callback
     * @param mixed $control_callback
     * @param mixed $callback_args
     * @return void
     */
    function wp_add_dashboard_widget( $widget_id, $widget_name, $callback, $control_callback = null, $callback_args = null ) {
    }
}
if ( ! function_exists( 'remove_action' ) ) {
    /**
     * @param mixed $tag
     * @param mixed $function_to_remove
     * @param mixed $priority
     * @return void
     */
    function remove_action( $tag, $function_to_remove, $priority = 10 ) {
    }
}
if ( ! function_exists( 'remove_filter' ) ) {
    /**
     * @param mixed $tag
     * @param mixed $function_to_remove
     * @param mixed $priority
     * @return void
     */
    function remove_filter( $tag, $function_to_remove, $priority = 10 ) {
    }
}
if ( ! function_exists( 'remove_meta_box' ) ) {
    /**
     * @param mixed $id
     * @param mixed $screen
     * @param mixed $context
     * @return void
     */
    function remove_meta_box( $id, $screen, $context ) {
    }
}
if ( ! function_exists( 'wp_parse_args' ) ) {
    /**
     * @param mixed $args
     * @param mixed $defaults
     * @return mixed
     */
    function wp_parse_args( $args, $defaults = array() ) {
        return array();
    }
}
if ( ! function_exists( 'wp_deregister_script' ) ) {
    /**
     * @param mixed $handle
     * @return void
     */
    function wp_deregister_script( $handle ) {
    }
}
if ( ! function_exists( 'wp_dequeue_script' ) ) {
    /**
     * @param mixed $handle
     * @return void
     */
    function wp_dequeue_script( $handle ) {
    }
}
if ( ! function_exists( 'wp_deregister_style' ) ) {
    /**
     * @param mixed $handle
     * @return void
     */
    function wp_deregister_style( $handle ) {
    }
}
if ( ! function_exists( 'wp_dequeue_style' ) ) {
    /**
     * @param mixed $handle
     * @return void
     */
    function wp_dequeue_style( $handle ) {
    }
}
if ( ! function_exists( 'wp_enqueue_style' ) ) {
    /**
     * @param mixed $handle
     * @param mixed $src
     * @param mixed $deps
     * @param mixed $ver
     * @param mixed $media
     * @return void
     */
    function wp_enqueue_style( $handle, $src = '', $deps = array(), $ver = false, $media = 'all' ) {
    }
}
if ( ! function_exists( 'wp_mkdir_p' ) ) {
    /**
     * @param mixed $path
     * @return mixed
     */
    function wp_mkdir_p( $path ) {
        return false;
    }
}
if ( ! function_exists( 'wp_delete_file' ) ) {
    /**
     * @param mixed $file
     * @return bool
     */
    function wp_delete_file( $file ) {
        return true;
    }
}
if ( ! function_exists( 'apply_filters' ) ) {
    /**
     * @param mixed $tag
     * @param mixed $value
     * @return mixed
     */
    function apply_filters( $tag, $value ) {
        return $value;
    }
}
if ( ! function_exists( 'do_action' ) ) {
    /**
     * @param mixed $tag
     * @param mixed ...$args 参数说明.
     * @return void
     */
    function do_action( $tag, ...$args ) {
    }
}
if ( ! function_exists( 'sanitize_key' ) ) {
    /**
     * @param mixed $key
     * @return mixed
     */
    function sanitize_key( $key ) {
        return $key;
    }
}
if ( ! function_exists( 'current_time' ) ) {
    /**
     * @param mixed $type
     * @param mixed $gmt
     * @return mixed
     */
    function current_time( $type = 'mysql', $gmt = false ) {
        return time();
    }
}
