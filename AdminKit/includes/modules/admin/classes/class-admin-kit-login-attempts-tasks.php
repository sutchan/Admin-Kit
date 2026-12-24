<?php
/**
 * AdminKit Login Attempts Tasks
 *
 * 登录尝试限制相关委托方法（转发至 `Login_Attempts`），公开 API 不变。
 * 主类 `Login` 通过 `use LoginAttemptsTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Login attempts tasks
 */
trait LoginAttemptsTasks {

    /**
     * @return void
     */
    public function restrict_login_attempts(): void {
        $this->attempts->init();
    }

    /**
     * @param object $user
     * @param string $username
     * @param string $password
     * @return object
     */
    public function check_login_attempts( $user, $username, $password ) {
        return $this->attempts->check_login_attempts( $user, $username, $password );
    }

    /**
     * @param string $username
     * @return void
     */
    public function log_failed_login( $username ) {
        $this->attempts->log_failed_login( $username );
    }
}
