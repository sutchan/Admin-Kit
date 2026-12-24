<?php
/**
 * AdminKit-wordpress-stubs-admin.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( '_x' ) ) {
    /**
     * @param mixed $text
     * @param mixed $context
     * @param mixed $domain
     * @return mixed
     */
    function _x( $text, $context, $domain = 'default' ) {
        return $text;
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
        return $number === 1 ? $single : $plural;
    }
}
if ( ! function_exists( '_nx' ) ) {
    /**
     * @param mixed $single
     * @param mixed $plural
     * @param mixed $number
     * @param mixed $context
     * @param mixed $domain
     * @return mixed
     */
    function _nx( $single, $plural, $number, $context, $domain = 'default' ) {
        return $number === 1 ? $single : $plural;
    }
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
    /**
     * @param mixed $str
     * @return mixed
     */
    function sanitize_text_field( $str ) {
        return '';
    }
}
if ( ! function_exists( 'sanitize_email' ) ) {
    /**
     * @param mixed $email
     * @return mixed
     */
    function sanitize_email( $email ) {
        return '';
    }
}
if ( ! function_exists( 'esc_url' ) ) {
    /**
     * @param mixed $url
     * @return mixed
     */
    function esc_url( $url ) {
        return '';
    }
}
if ( ! function_exists( 'esc_html' ) ) {
    /**
     * @param mixed $text
     * @return mixed
     */
    function esc_html( $text ) {
        return '';
    }
}
if ( ! function_exists( 'esc_attr' ) ) {
    /**
     * @param mixed $text
     * @return mixed
     */
    function esc_attr( $text ) {
        return '';
    }
}
if ( ! function_exists( 'esc_js' ) ) {
    /**
     * @param mixed $text
     * @return mixed
     */
    function esc_js( $text ) {
        return '';
    }
}
if ( ! function_exists( 'register_activation_hook' ) ) {
    /**
     * @param mixed $file
     * @param mixed $function
     * @return void
     */
    function register_activation_hook( $file, $function ) {
    }
}
if ( ! function_exists( 'register_deactivation_hook' ) ) {
    /**
     * @param mixed $file
     * @param mixed $function
     * @return void
     */
    function register_deactivation_hook( $file, $function ) {
    }
}
if ( ! function_exists( 'load_plugin_textdomain' ) ) {
    /**
     * @param mixed $domain
     * @param mixed $abs_rel_path
     * @param mixed $plugin_rel_path
     * @return mixed
     */
    function load_plugin_textdomain( $domain, $abs_rel_path = false, $plugin_rel_path = false ) {
        return false;
    }
}
if ( ! function_exists( 'plugin_basename' ) ) {
    /**
     * @param mixed $file
     * @return mixed
     */
    function plugin_basename( $file ) {
        return '';
    }
}
if ( ! function_exists( 'is_plugin_active_for_network' ) ) {
    /**
     * @param mixed $plugin
     * @return mixed
     */
    function is_plugin_active_for_network( $plugin ) {
        return false;
    }
}
if ( ! function_exists( 'is_plugin_active' ) ) {
    /**
     * @param mixed $plugin
     * @return mixed
     */
    function is_plugin_active( $plugin ) {
        return false;
    }
}
