<?php
/**
 * AdminKit Core Capability Functions
 *
 * 承载设置页访问能力（R-UI-24）的白名单解析与判定，
 * 从 admin-kit-core-admin-functions.php 按职责抽取，保持单文件在 200 行以内。
 *
 * @package AdminKit
 * @version 3.2.4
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
