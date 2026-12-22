<?php
/**
 * AdminKit Admin UI Class
 *
 * 后台界面定制入口：读取 `admin_kit_settings['ui']`，按角色作用域注册钩子。
 * 具体后台/前台行为拆分到任务 trait，保持单文件可维护。
 *
 * @package AdminKit
 * @version 3.2.5
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.2
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-admin-ui-admin-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-login-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-site-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-metabox.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-admin-bar.php';

/**
 * Admin_UI class
 */
class AdminUi {

    use AdminUIAdminTasks;
    use AdminUILoginTasks;
    use AdminUISiteTasks;

    /**
     * Singleton instance
     *
     * @var AdminUi|null
     */
    private static $instance = null;

    /**
     * Get singleton instance
     *
     * @return AdminUi
     */
    public static function getInstance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Constructor: register hooks.
     */
    private function __construct() {
        AdminUi_Metabox::getInstance();
        AdminUi_Admin_Bar::getInstance();

        \add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_stylesheet' ) );
        \add_action( 'admin_head', array( $this, 'render_admin_head_assets' ) );
        \add_action( 'admin_head', array( $this, 'remove_help_tabs' ), 20 );
        \add_filter( 'admin_footer_text', array( $this, 'filter_footer_text' ) );
        \add_filter( 'admin_title', array( $this, 'filter_admin_title' ) );
        \add_filter( 'screen_options_show_screen', array( $this, 'filter_screen_options' ) );
        \add_action( 'admin_print_styles-nav-menus.php', array( $this, 'render_nav_menu_styles' ) );
        \add_filter( 'get_sample_permalink_html', array( $this, 'filter_permalink_html' ) );
        \add_action( 'login_enqueue_scripts', array( $this, 'enqueue_login_stylesheet' ) );
        \add_action( 'wp_head', array( $this, 'remove_head_links' ), 1 );
    }

    /**
     * Get UI settings with defaults.
     *
     * @return array
     */
    public function get_ui_settings(): array {
        $settings = \function_exists( 'admin_kit_get_settings' ) ? \admin_kit_get_settings() : array();
        $defaults = array(
            'role_scope'                  => '',
            'hide_update_notices'         => 0,
            'hide_screen_options'         => 0,
            'hide_help_tab'               => 0,
            'admin_footer_text'           => '',
            'admin_css_url'               => '',
            'remove_admin_title_wp'       => 0,
            'hide_feed_links'             => 0,
            'hide_feed_links_extra'       => 0,
            'hide_wlwmanifest_link'       => 0,
            'hide_rsd_link'               => 0,
            'hide_appearance_new_menu'    => 0,
            'hide_appearance_delete_menu' => 0,
            'hide_permalink_button'       => 0,
            'login_css_url'               => '',
        );

        $ui = isset( $settings['ui'] ) && is_array( $settings['ui'] ) ? $settings['ui'] : array();

        return array_merge( $defaults, $ui );
    }

    /**
     * Whether admin-side customizations apply to the current user.
     *
     * Empty role scope means every logged-in user. Role scope does not affect
     * front-end head cleanup or the login page stylesheet.
     *
     * @return bool
     */
    public function applies_to_current_user(): bool {
        if ( ! \function_exists( 'is_user_logged_in' ) || ! \is_user_logged_in() ) {
            return false;
        }

        $settings = $this->get_ui_settings();
        $scope    = isset( $settings['role_scope'] ) ? (string) $settings['role_scope'] : '';
        $roles    = $this->parse_role_scope( $scope );

        if ( empty( $roles ) ) {
            return true;
        }

        $user = \function_exists( 'wp_get_current_user' ) ? \wp_get_current_user() : null;
        if ( ! $user || empty( $user->roles ) || ! is_array( $user->roles ) ) {
            return false;
        }

        return (bool) array_intersect( $roles, $user->roles );
    }

    /**
     * Parse a comma/newline separated role scope string.
     *
     * @param string $scope Raw scope.
     * @return array
     */
    public function parse_role_scope( string $scope ): array {
        $parts = preg_split( '/[\s,]+/', $scope );
        if ( ! is_array( $parts ) ) {
            return array();
        }

        $roles = array();
        foreach ( $parts as $part ) {
            $role = \function_exists( 'sanitize_key' ) ? \sanitize_key( $part ) : strtolower( preg_replace( '/[^a-z0-9_\-]/i', '', $part ) );
            if ( '' !== $role ) {
                $roles[] = $role;
            }
        }

        return array_values( array_unique( $roles ) );
    }
}
