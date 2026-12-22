<?php
/**
 * AdminKit Login Attempts Cleanup Tasks
 *
 * 承载登录成功后的计数清理与 login 分组整型设置读取，从 Login_Attempts 拆出。
 *
 * @package AdminKit
 * @version 3.3.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.1
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 登录尝试清理相关任务
 */
trait LoginAttemptsCleanupTasks {

    /**
     * 登录成功后清空计数，避免同一 IP 的正常用户被历史失败次数连带锁定
     *
     * @param string $user_login 参数说明.
     * @param object $user 参数说明.
     * @return void
     */
    public function clear_login_attempts( $user_login, $user = null ): void {
        if ( ! is_scalar( $user_login ) ) {
            return;
        }

        $user_login = (string) $user_login;
        $user_ip    = $this->get_client_ip();
        if ( '' === $user_ip ) {
            return;
        }

        if ( ! function_exists( '\delete_transient' ) ) {
            return;
        }

        $keys = array( $user_login );

        if ( is_object( $user ) ) {
            if ( isset( $user->user_login ) ) {
                $keys[] = (string) $user->user_login;
            }
            if ( isset( $user->user_email ) ) {
                $keys[] = (string) $user->user_email;
            }
        }

        // 失败尝试可能使用邮箱或大小写不同的登录名，成功登录时一并清理。
        if ( isset( $_POST['log'] ) && is_scalar( $_POST['log'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- 登录表单已由 WordPress 处理
            $keys[] = \sanitize_text_field( \wp_unslash( $_POST['log'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
        }

        foreach ( array_unique( array_filter( $keys, 'is_string' ) ) as $key_name ) {
            \delete_transient( $this->get_key( $user_ip, $key_name ) );
        }
    }

    /**
     * 读取 login 分组的整型设置
     *
     * @param string $key 设置键.
     * @param int    $default 默认值.
     * @return int
     */
    private function get_setting_int( string $key, int $default ): int {
        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();

        return isset( $settings['login'][ $key ] ) && is_numeric( $settings['login'][ $key ] )
            ? (int) $settings['login'][ $key ]
            : $default;
    }
}
