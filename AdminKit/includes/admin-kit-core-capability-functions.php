<?php
/**
 * AdminKit Core Capability Functions
 *
 * 承载设置页访问能力（R-UI-24）的白名单解析与判定，
 * 从 admin-kit-core-admin-functions.php 按职责抽取，保持单文件在 200 行以内。
 *
 * @package AdminKit
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 可选的设置页访问能力白名单
 *
 * 仅允许白名单内的能力，避免把设置页（含安全开关）开放给低权限角色。
 *
 * @return array capability => 标签
 */
function admin_kit_settings_capability_choices() {
    $choices = array(
        'manage_options'    => 'manage_options',
        'list_users'        => 'list_users',
        'edit_others_posts' => 'edit_others_posts',
        'edit_pages'        => 'edit_pages',
        'publish_pages'     => 'publish_pages',
    );

    if ( function_exists( 'apply_filters' ) ) {
        $filtered = \apply_filters( 'admin_kit_settings_capability_choices', $choices );
        if ( is_array( $filtered ) && ! empty( $filtered ) ) {
            $choices = $filtered;
        }
    }

    return $choices;
}

/**
 * 解析访问设置页所需能力（R-UI-24）
 *
 * 开关关闭或取值非法时一律回退 `manage_options`，保证默认仍只允许管理员。
 *
 * @return string
 */
function admin_kit_get_settings_capability() {
    $default = 'manage_options';

    if ( ! function_exists( 'admin_kit_get_settings' ) ) {
        return $default;
    }

    $settings    = admin_kit_get_settings();
    $permissions = is_array( $settings ) && isset( $settings['permissions'] ) && is_array( $settings['permissions'] ) ? $settings['permissions'] : array();

    if ( empty( $permissions['settings_capability_enabled'] ) ) {
        return $default;
    }

    $capability = isset( $permissions['settings_capability'] ) && is_string( $permissions['settings_capability'] ) ? $permissions['settings_capability'] : '';
    $choices    = admin_kit_settings_capability_choices();

    return isset( $choices[ $capability ] ) ? $capability : $default;
}

/**
 * 当前用户是否可访问 Admin Kit 设置页
 *
 * @return bool
 */
function admin_kit_current_user_can_manage_settings() {
    return function_exists( 'current_user_can' ) ? \current_user_can( admin_kit_get_settings_capability() ) : false;
}

/**
 * 需要管理员独占的敏感设置分组
 *
 * 设置页能力可被委派给低权限角色，但安全、登录与权限分组必须由
 * manage_options 独占，避免委派账号关闭 2FA/验证码或自提设置页能力。
 *
 * @return array
 */
function admin_kit_sensitive_settings_groups() {
    return array( 'security', 'login', 'permissions' );
}

/**
 * 当前用户是否可修改敏感设置分组
 *
 * 固定校验 manage_options；非 WordPress 桩环境无 current_user_can 时视为具备，
 * 以保持 CLI / PHPUnit 桩兼容。
 *
 * @return bool
 */
function admin_kit_current_user_can_manage_sensitive_settings() {
    if ( ! function_exists( 'current_user_can' ) ) {
        return true;
    }

    return \current_user_can( 'manage_options' );
}
