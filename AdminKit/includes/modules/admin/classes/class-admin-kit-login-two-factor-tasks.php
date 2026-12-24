<?php
/**
 * AdminKit Login Two-Factor Tasks
 *
 * 双因素认证相关委托方法（转发至 `Login_TwoFactor`），公开 API 不变。
 * 主类 `Login` 通过 `use LoginTwoFactorTasks;` 组合。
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
 * Login two-factor tasks
 */
trait LoginTwoFactorTasks {

    /**
     * @return void
     */
    public function init_two_factor_auth() {
        $this->two_factor->init();
    }

    /**
     * @param int $user_id
     * @return void
     */
    public function generate_two_factor_secret( $user_id ) {
        $this->two_factor->generate_two_factor_secret( $user_id );
    }

    /**
     * @param int $user_id
     * @return void
     */
    public function update_two_factor_secret( $user_id ) {
        $this->two_factor->update_two_factor_secret( $user_id );
    }

    /**
     * @return string
     */
    public function create_random_secret() {
        return $this->two_factor->create_random_secret();
    }

    /**
     * @return void
     */
    public function render_two_factor_form() {
        $this->two_factor->render_two_factor_form();
    }

    /**
     * @param object $user
     * @param string $password
     * @return object
     */
    public function check_two_factor_auth( $user, $password ) {
        return $this->two_factor->check_two_factor_auth( $user, $password );
    }
}
