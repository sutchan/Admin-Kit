<?php
/**
 * AdminKit Admin UI — login tasks
 *
 * 登录页样式表入队，独立于后台作用域。
 *
 * @package AdminKit
 * @version 3.2.3
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.2
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin UI login tasks.
 */
trait AdminUILoginTasks {

    /**
     * Enqueue an optional login stylesheet.
     *
     * @return void
     */
    public function enqueue_login_stylesheet(): void {
        $settings = $this->get_ui_settings();
        $url      = isset( $settings['login_css_url'] ) ? \esc_url( (string) $settings['login_css_url'] ) : '';

        if ( '' === $url ) {
            return;
        }

        \wp_enqueue_style(
            'admin-kit-login',
            $url,
            array(),
            \defined( 'ADMIN_KIT_VERSION' ) ? ADMIN_KIT_VERSION : '3.1.1'
        );
    }
}
