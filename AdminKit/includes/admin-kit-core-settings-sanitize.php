<?php
/**
 * AdminKit Core Settings Sanitize
 *
 * 承载设置数组的递归消毒函数，从核心设置函数文件按职责拆分。
 *
 * @package AdminKit
 * @version 3.2.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.10
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Sanitize array of data
 *
 * @param array $data Data to sanitize.
 * @return array Sanitized data
 */
function admin_kit_sanitize_array( $data ) {
    if ( ! is_array( $data ) ) {
        if ( ! is_scalar( $data ) ) {
            return '';
        }

        return function_exists( 'sanitize_text_field' ) ? \sanitize_text_field( (string) $data ) : (string) $data;
    }

    foreach ( $data as &$value ) {
        if ( is_array( $value ) ) {
            $value = admin_kit_sanitize_array( $value );
        } elseif ( is_scalar( $value ) ) {
            $value = function_exists( 'sanitize_text_field' ) ? \sanitize_text_field( (string) $value ) : (string) $value;
        } else {
            $value = '';
        }
    }

    // 断开引用：否则 $value 仍指向数组末元素，调用方复用同名变量时会被意外改写。
    unset( $value );

    return $data;
}
