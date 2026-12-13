<?php
/**
 * 覆盖率测试用 WordPress 后台/文件系统函数填充。
 *
 * 仅由 tests/bootstrap.php 加载，用于在没有完整 WordPress 的 CI 环境中
 * 渲染设置页、菜单页、仪表盘小部件并执行文件缓存。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! isset( $GLOBALS['admin_kit_test_can'] ) ) {
    $GLOBALS['admin_kit_test_can'] = true;
}

if ( ! isset( $GLOBALS['admin_kit_test_user_id'] ) ) {
    $GLOBALS['admin_kit_test_user_id'] = 1;
}

if ( ! function_exists( 'get_admin_page_title' ) ) {
    /**
     * 返回后台页面标题。
     *
     * @return string
     */
    function get_admin_page_title() {
        return 'Admin Kit';
    }
}

if ( ! function_exists( 'settings_fields' ) ) {
    /**
     * 输出设置字段。
     *
     * @param string $group 设置组.
     * @return void
     */
    function settings_fields( $group ) {
        echo '<input type="hidden" name="option_page" value="' . esc_attr( $group ) . '" />';
    }
}

if ( ! function_exists( 'do_settings_sections' ) ) {
    /**
     * 输出设置区段。
     *
     * @param string $page 页面标识.
     * @return void
     */
    function do_settings_sections( $page ) {
        echo '<div class="test-settings-section" data-page="' . esc_attr( $page ) . '"></div>';
    }
}

if ( ! function_exists( 'submit_button' ) ) {
    /**
     * 输出提交按钮。
     *
     * @param string $text 按钮文本.
     * @param string $type 类型.
     * @param string $name 名称.
     * @param bool   $wrap 是否包裹.
     * @param array  $atts 属性.
     * @return void
     */
    function submit_button( $text = 'Save Changes', $type = 'primary', $name = 'submit', $wrap = true, $atts = array() ) {
        $id = isset( $atts['id'] ) ? $atts['id'] : '';
        echo '<button type="submit" id="' . esc_attr( $id ) . '">' . esc_html( $text ) . '</button>';
    }
}

if ( ! function_exists( 'esc_html_e' ) ) {
    /**
     * 输出转义文本。
     *
     * @param string $text 文本.
     * @param string $domain 文本域.
     * @return void
     */
    function esc_html_e( $text, $domain = '' ) {
        echo esc_html( $text );
    }
}

if ( ! function_exists( 'esc_attr__' ) ) {
    /**
     * 返回转义属性文本。
     *
     * @param string $text 文本.
     * @param string $domain 文本域.
     * @return string
     */
    function esc_attr__( $text, $domain = '' ) {
        return esc_attr( $text );
    }
}

if ( ! function_exists( 'esc_url' ) ) {
    /**
     * 转义 URL。
     *
     * @param string $url URL.
     * @return string
     */
    function esc_url( $url ) {
        return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' );
    }
}

if ( ! function_exists( 'esc_url_raw' ) ) {
    /**
     * 清洗 URL。
     *
     * @param string $url URL.
     * @return string
     */
    function esc_url_raw( $url ) {
        return (string) $url;
    }
}

if ( ! function_exists( 'wp_strip_all_tags' ) ) {
    /**
     * 去除 HTML 标签。
     *
     * @param string $text 文本.
     * @return string
     */
    function wp_strip_all_tags( $text ) {
        return trim( strip_tags( (string) $text ) );
    }
}

if ( ! function_exists( 'disabled' ) ) {
    /**
     * 输出 disabled 属性。
     *
     * @param bool $disabled 是否禁用.
     * @param bool $current 当前值.
     * @param bool $display 是否输出.
     * @return string
     */
    function disabled( $disabled, $current = true, $display = true ) {
        $result = ( $disabled === $current ) ? " disabled='disabled'" : '';
        if ( $display ) {
            echo $result; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 测试填充输出固定属性字符串
        }
        return $result;
    }
}

if ( ! function_exists( 'wp_nonce_field' ) ) {
    /**
     * 输出 nonce 字段。
     *
     * @param string $action 动作.
     * @param string $name 字段名.
     * @return void
     */
    function wp_nonce_field( $action = -1, $name = '_wpnonce' ) {
        echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="test-nonce" />';
    }
}

if ( ! function_exists( 'add_options_page' ) ) {
    /**
     * 注册选项页。
     *
     * @param string $page_title 页面标题.
     * @param string $menu_title 菜单标题.
     * @param string $capability 能力.
     * @param string $menu_slug slug.
     * @param mixed  $callback 回调.
     * @return string
     */
    function add_options_page( $page_title, $menu_title, $capability, $menu_slug, $callback = null ) {
        $GLOBALS['admin_kit_test_options_pages'][ $menu_slug ] = $callback;
        return 'settings_page_' . $menu_slug;
    }
}

if ( ! function_exists( 'add_settings_section' ) ) {
    /**
     * 注册设置区段。
     *
     * @param string $id 标识.
     * @param string $title 标题.
     * @param mixed  $callback 回调.
     * @param string $page 页面.
     * @return void
     */
    function add_settings_section( $id, $title, $callback, $page ) {
        $GLOBALS['admin_kit_test_sections'][] = array( $id, $title, $callback, $page );
    }
}

if ( ! function_exists( 'register_setting' ) ) {
    /**
     * 注册设置。
     *
     * @param string $group 组.
     * @param string $name 名称.
     * @param mixed  $args 参数.
     * @return void
     */
    function register_setting( $group, $name, $args = array() ) {
        $GLOBALS['admin_kit_test_registered_settings'][ $name ] = array( $group, $args );
    }
}

if ( ! function_exists( 'add_settings_field' ) ) {
    /**
     * 注册设置字段。
     *
     * @param string $id 标识.
     * @param string $title 标题.
     * @param mixed  $callback 回调.
     * @param string $page 页面.
     * @param string $section 区段.
     * @param array  $args 参数.
     * @return void
     */
    function add_settings_field( $id, $title, $callback, $page, $section = 'default', $args = array() ) {
        $GLOBALS['admin_kit_test_settings_fields'][ $id ] = array( $callback, $page, $section, $args );
    }
}

if ( ! function_exists( 'size_format' ) ) {
    /**
     * 格式化字节数。
     *
     * @param int $bytes 字节.
     * @param int $decimals 小数位.
     * @return string
     */
    function size_format( $bytes, $decimals = 0 ) {
        return number_format( (float) $bytes, $decimals ) . ' B';
    }
}

if ( ! function_exists( 'admin_url' ) ) {
    /**
     * 返回后台 URL。
     *
     * @param string $path 路径.
     * @return string
     */
    function admin_url( $path = '' ) {
        return 'https://example.test/wp-admin/' . ltrim( (string) $path, '/' );
    }
}

if ( ! function_exists( 'home_url' ) ) {
    /**
     * 返回站点 URL。
     *
     * @param string $path 路径.
     * @return string
     */
    function home_url( $path = '' ) {
        return 'https://example.test/' . ltrim( (string) $path, '/' );
    }
}

require_once __DIR__ . '/bootstrap-polyfill-coverage-part2.php';
