<?php
/**
 * AdminKit Core Settings Sensitive Group Guard
 *
 * 保证委派设置页能力的账号不能修改 security / login / permissions 分组，
 * 从 admin-kit-core-settings-functions.php 按职责抽取，保持单文件 ≤200 行。
 *
 * @package AdminKit
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.3.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 按当前用户能力保护敏感设置分组
 *
 * 无 manage_options 时，敏感分组一律从 $existing 原样保留，
 * 忽略合并结果中由请求或 apply_filters 注入的对应键。
 *
 * @param array $merged   已合并的待写入设置.
 * @param mixed $existing 既有设置.
 * @return array
 */
function admin_kit_protect_sensitive_settings_groups( $merged, $existing ) {
    if ( ! is_array( $merged ) ) {
        return $merged;
    }

    $can_manage_sensitive = function_exists( 'admin_kit_current_user_can_manage_sensitive_settings' )
        ? \admin_kit_current_user_can_manage_sensitive_settings()
        : true;
    if ( $can_manage_sensitive ) {
        return $merged;
    }

    $sensitive_groups = function_exists( 'admin_kit_sensitive_settings_groups' )
        ? \admin_kit_sensitive_settings_groups()
        : array( 'security', 'login', 'permissions' );

    foreach ( $sensitive_groups as $group ) {
        if ( is_array( $existing ) && array_key_exists( $group, $existing ) ) {
            $merged[ $group ] = $existing[ $group ];
        } else {
            unset( $merged[ $group ] );
        }
    }

    return $merged;
}
