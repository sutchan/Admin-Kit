<?php
/**
 * AdminKit-wordpress-stubs-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! defined( 'OBJECT' ) ) {
    define( 'OBJECT', 'OBJECT' );
}
if ( ! defined( 'OBJECT_K' ) ) {
    define( 'OBJECT_K', 'OBJECT_K' );
}
if ( ! defined( 'ARRAY_A' ) ) {
    define( 'ARRAY_A', 'ARRAY_A' );
}
if ( ! defined( 'ARRAY_N' ) ) {
    define( 'ARRAY_N', 'ARRAY_N' );
}

if ( ! defined( 'WP_DEBUG' ) ) {
    define( 'WP_DEBUG', false );
}
if ( ! defined( 'WP_DEBUG_LOG' ) ) {
    define( 'WP_DEBUG_LOG', false );
}
if ( ! defined( 'WP_DEBUG_DISPLAY' ) ) {
    define( 'WP_DEBUG_DISPLAY', true );
}

if ( ! function_exists( 'add_action' ) ) {
    /**
     * @param mixed $tag
     * @param mixed $function_to_add
     * @param mixed $priority
     * @param mixed $accepted_args
     * @return void
     */
    function add_action( $tag, $function_to_add, $priority = 10, $accepted_args = 1 ) {
    }
}
if ( ! function_exists( 'add_filter' ) ) {
    /**
     * @param mixed $tag
     * @param mixed $function_to_add
     * @param mixed $priority
     * @param mixed $accepted_args
     * @return void
     */
    function add_filter( $tag, $function_to_add, $priority = 10, $accepted_args = 1 ) {
    }
}
if ( ! function_exists( 'register_setting' ) ) {
    /**
     * @param mixed $option_group
     * @param mixed $option_name
     * @param mixed $args
     * @return void
     */
    function register_setting( $option_group, $option_name, $args = array() ) {
    }
}
if ( ! function_exists( 'add_settings_section' ) ) {
    /**
     * @param mixed $id
     * @param mixed $title
     * @param mixed $callback
     * @param mixed $page
     * @return void
     */
    function add_settings_section( $id, $title, $callback, $page ) {
    }
}
if ( ! function_exists( 'add_settings_field' ) ) {
    /**
     * @param mixed $id
     * @param mixed $title
     * @param mixed $callback
     * @param mixed $page
     * @param mixed $section
     * @param mixed $args
     * @return void
     */
    function add_settings_field( $id, $title, $callback, $page, $section = 'default', $args = array() ) {
    }
}
if ( ! function_exists( 'admin_url' ) ) {
    /**
     * @param mixed $path
     * @param mixed $scheme
     * @return mixed
     */
    function admin_url( $path = '', $scheme = 'admin' ) {
        return '';
    }
}
if ( ! function_exists( 'home_url' ) ) {
    /**
     * @param mixed $path
     * @param mixed $scheme
     * @return mixed
     */
    function home_url( $path = '', $scheme = null ) {
        return '';
    }
}
if ( ! function_exists( 'site_url' ) ) {
    /**
     * @param mixed $path
     * @param mixed $scheme
     * @return mixed
     */
    function site_url( $path = '', $scheme = null ) {
        return '';
    }
}
if ( ! function_exists( 'add_query_arg' ) ) {
    /**
     * @param mixed $key
     * @param mixed $value
     * @param mixed $url
     * @return mixed
     */
    function add_query_arg( $key, $value = '', $url = '' ) {
        return '';
    }
}
if ( ! function_exists( 'remove_query_arg' ) ) {
    /**
     * @param mixed $key
     * @param mixed $url
     * @return mixed
     */
    function remove_query_arg( $key, $url = '' ) {
        return '';
    }
}
if ( ! function_exists( '__' ) ) {
    /**
     * @param mixed $text
     * @param mixed $domain
     * @return mixed
     */
    function __( $text, $domain = 'default' ) {
        return $text;
    }
}
if ( ! function_exists( '_e' ) ) {
    /**
     * @param mixed $text
     * @param mixed $domain
     * @return void
     */
    function _e( $text, $domain = 'default' ) {
    }
}
if ( ! function_exists( '_n' ) ) {
    /**
     * @param mixed $single
     * @param mixed $plural
     * @param mixed $number
     * @param mixed $domain
     * @return mixed
     */
    function _n( $single, $plural, $number, $domain = 'default' ) {
        return ( 1 === (int) $number ) ? $single : $plural;
    }
}
