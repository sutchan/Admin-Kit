<?php
/**
 * AdminKit Login Attempts
 *
 * 承载登录尝试限制与失败记录逻辑，从 Login 主类抽取。
 *
 * @package AdminKit
 * @version  3.2.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 引入拆分出的 IP 解析与计数键派生任务
require_once __DIR__ . '/class-admin-kit-login-attempts-isolation-tasks.php';
require_once __DIR__ . '/class-admin-kit-login-attempts-cleanup-tasks.php';

/**
 * 登录尝试限制类
 */
class Login_Attempts {

    use LoginAttemptsIsolationTasks;
    use LoginAttemptsCleanupTasks;

    /**
     * 默认失败次数上限
     */
    const DEFAULT_MAX_ATTEMPTS = 5;

    /**
     * 默认锁定时长（秒）
     */
    const DEFAULT_LOCKOUT_DURATION = 300;

    /**
     * Register login attempt restriction hooks
     *
     * 仅在设置中启用「限制登录尝试」时注册，避免默认就锁死登录入口。
     *
     * @return void
     */
    public function init(): void {
        if ( ! function_exists( 'add_filter' ) || ! function_exists( 'add_action' ) ) {
            return;
        }

        $settings = function_exists( '\admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        if ( empty( $settings['login']['restrict_login_attempts'] ) ) {
            return;
        }

        \add_filter( 'authenticate', array( $this, 'check_login_attempts' ), 30, 3 );
        \add_action( 'wp_login_failed', array( $this, 'log_failed_login' ) );
        \add_action( 'wp_login', array( $this, 'clear_login_attempts' ), 10, 2 );
    }

    /**
     * 检查登录尝试次数
     *
     * @param object $user 参数说明.
     * @param string $username 参数说明.
     * @param string $password 参数说明.
     * @return object
     */
    public function check_login_attempts( $user, $username, $password ) {
        // 空用户名/非标量输入不参与锁定判断，避免类型错误中断认证流程。
        if ( ! is_scalar( $username ) ) {
            return $user;
        }

        $user_ip = $this->get_client_ip();
        if ( '' === $user_ip ) {
            return $user;
        }

        $max_attempts = $this->get_setting_int( 'max_login_attempts', self::DEFAULT_MAX_ATTEMPTS );
        if ( $max_attempts < 1 ) {
            $max_attempts = self::DEFAULT_MAX_ATTEMPTS;
        }

        $login_attempts = ( function_exists( '\get_transient' ) ? \get_transient( $this->get_key( $user_ip, $username ) ) : 0 );

        // 兼容旧版纯数字计数与新版 {count,expires} 结构。
        if ( is_array( $login_attempts ) && isset( $login_attempts['count'] ) ) {
            $attempt_count = (int) $login_attempts['count'];
        } elseif ( is_numeric( $login_attempts ) ) {
            $attempt_count = (int) $login_attempts;
        } else {
            $attempt_count = 0;
        }

        if ( $attempt_count >= $max_attempts ) {
            return new \WP_Error( 'too_many_attempts', \__( 'Too many login attempts. Please try again later.', 'admin-kit' ) );
        }

        return $user;
    }

    /**
     * 记录登录失败
     *
     * @param string $username 参数说明.
     * @return void
     */
    public function log_failed_login( $username ): void {
        if ( ! is_scalar( $username ) ) {
            return;
        }

        $username = (string) $username;
        $user_ip  = $this->get_client_ip();
        if ( '' === $user_ip ) {
            return;
        }

        $lockout_duration = $this->get_setting_int( 'lockout_duration', self::DEFAULT_LOCKOUT_DURATION );
        if ( $lockout_duration < 60 ) {
            $lockout_duration = self::DEFAULT_LOCKOUT_DURATION;
        }

        $key = $this->get_key( $user_ip, $username );

        $existing = ( function_exists( '\get_transient' ) ? \get_transient( $key ) : false );

        if ( is_array( $existing ) && isset( $existing['count'], $existing['expires'] ) ) {
            $count   = (int) $existing['count'] + 1;
            $expires = (int) $existing['expires'];
        } elseif ( is_numeric( $existing ) ) {
            // 旧版纯数字计数没有到期时间，按当前时间补一个固定窗口。
            $count   = (int) $existing + 1;
            $expires = \time() + $lockout_duration;
        } else {
            $count   = 1;
            $expires = \time() + $lockout_duration;
        }

        if ( function_exists( '\set_transient' ) ) {
            // 固定窗口：TTL 取首次失败时确定的剩余时间，攻击者无法通过持续失败续期。
            $remaining = max( 1, $expires - \time() );

            \set_transient(
                $key,
                array(
                    'count'   => $count,
                    'expires' => $expires,
                ),
                $remaining
            );
        }
    }
}
