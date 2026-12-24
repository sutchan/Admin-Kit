<?php
/**
 * AdminKit-wordpress-stubs-core.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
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

if ( ! function_exists( 'get_plugin_data' ) ) {
    /**
     * @param mixed $plugin_file
     * @return mixed
     */
    function get_plugin_data( $plugin_file ) {
        return array();
    }
}
if ( ! function_exists( 'wp_send_json' ) ) {
    /**
     * @param mixed $response
     * @return void
     */
    function wp_send_json( $response ) {
    }
}
if ( ! function_exists( 'wp_verify_nonce' ) ) {
    /**
     * @param mixed $nonce
     * @param mixed $action
     * @return mixed
     */
    function wp_verify_nonce( $nonce, $action = -1 ) {
        return false;
    }
}
if ( ! function_exists( 'add_options_page' ) ) {
    /**
     * @param mixed $page_title
     * @param mixed $menu_title
     * @param mixed $capability
     * @param mixed $menu_slug
     * @param mixed $function
     * @param mixed $position
     * @return mixed
     */
    function add_options_page( $page_title, $menu_title, $capability, $menu_slug, $function = '', $position = null ) {
        return false;
    }
}
if ( ! function_exists( 'checked' ) ) {
    /**
     * @param mixed $checked
     * @param mixed $current
     * @param mixed $echo
     * @return mixed
     */
    function checked( $checked, $current = true, $echo = true ) {
        return '';
    }
}
if ( ! function_exists( 'get_admin_page_title' ) ) {
    /**
     * @return mixed
     */
    function get_admin_page_title() {
        return '';
    }
}
if ( ! function_exists( 'settings_fields' ) ) {
    /**
     * @param mixed $option_group
     * @return void
     */
    function settings_fields( $option_group ) {
    }
}
if ( ! function_exists( 'do_settings_sections' ) ) {
    /**
     * @param mixed $page
     * @return void
     */
    function do_settings_sections( $page ) {
    }
}
if ( ! function_exists( 'submit_button' ) ) {
    /**
     * @param mixed $text
     * @param mixed $type
     * @param mixed $name
     * @param mixed $wrap
     * @param mixed $other_attributes
     * @return mixed
     */
    function submit_button( $text = null, $type = 'primary', $name = 'submit', $wrap = true, $other_attributes = array() ) {
        return '';
    }
}
if ( ! function_exists( 'current_user_can' ) ) {
    /**
     * @param mixed $capability
     * @return mixed
     */
    function current_user_can( $capability ) {
        return false;
    }
}
if ( ! function_exists( 'get_option' ) ) {
    /**
     * @param mixed $option
     * @param mixed $default
     * @return mixed
     */
    function get_option( $option, $default = false ) {
        return $default;
    }
}
if ( ! function_exists( 'update_option' ) ) {
    /**
     * @param mixed $option
     * @param mixed $value
     * @return mixed
     */
    function update_option( $option, $value ) {
        return false;
    }
}
if ( ! function_exists( 'delete_option' ) ) {
    /**
     * @param mixed $option
     * @return mixed
     */
    function delete_option( $option ) {
        return false;
    }
}
