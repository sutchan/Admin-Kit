<?php
/**
 * AdminKit Settings Enqueue Menu Tasks
 *
 * 菜单管理 Tab 的脚本/样式入队与本地化，从 SettingsEnqueueTasks 抽取。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 菜单管理资源入队任务（trait）。
 */
trait SettingsEnqueueMenuTasks {

    /**
     * 入队菜单管理 Tab 所需的样式、脚本与本地化数据
     *
     * @param string $plugin_url
     * @param string $plugin_version
     * @return void
     */
    private function enqueue_menu_manager_assets( string $plugin_url, string $plugin_version ) {
        $menu_js_path = ( defined( 'ADMIN_KIT_PLUGIN_DIR' ) ? ADMIN_KIT_PLUGIN_DIR : '' ) . 'assets/js/admin-kit-menu-manager.js';
        if ( ! defined( 'ADMIN_KIT_PLUGIN_DIR' ) || ! file_exists( $menu_js_path ) ) {
            return;
        }

        \wp_enqueue_style(
            'admin-kit-menu-manager',
            $plugin_url . 'assets/css/admin-kit-menu-manager.css',
            array( 'admin-kit-components' ),
            $plugin_version
        );
        \wp_enqueue_style(
            'admin-kit-menu-manager-parts',
            $plugin_url . 'assets/css/admin-kit-menu-manager-parts.css',
            array( 'admin-kit-menu-manager' ),
            $plugin_version
        );
        \wp_enqueue_script(
            'admin-kit-menu-manager',
            $plugin_url . 'assets/js/admin-kit-menu-manager.js',
            array( 'jquery', 'admin-kit-main', 'admin-kit-settings' ),
            $plugin_version,
            true
        );
        \wp_enqueue_script(
            'admin-kit-menu-manager-dragdrop',
            $plugin_url . 'assets/js/admin-kit-menu-manager-dragdrop.js',
            array( 'jquery', 'admin-kit-menu-manager' ),
            $plugin_version,
            true
        );
        \wp_enqueue_script(
            'admin-kit-menu-manager-ui',
            $plugin_url . 'assets/js/admin-kit-menu-manager-ui.js',
            array( 'jquery', 'admin-kit-menu-manager', 'admin-kit-menu-manager-dragdrop' ),
            $plugin_version,
            true
        );

        if ( ! function_exists( 'wp_localize_script' ) ) {
            return;
        }

        $customizer_class = '\AdminKit\Modules\Admin\Classes\Menu_Customizer';
        $menu_settings    = array();

        if ( class_exists( $customizer_class ) ) {
            $customizer    = $customizer_class::getInstance();
            $menu_settings = $customizer->get_settings();
        }

        \wp_localize_script(
            'admin-kit-menu-manager',
            'adminKitMenuManager',
            array(
                'settings' => $menu_settings,
                'nonce'    => function_exists( 'wp_create_nonce' ) ? \wp_create_nonce( 'admin_kit_ajax_nonce' ) : '',
                'ajaxUrl'  => function_exists( 'admin_url' ) ? \admin_url( 'admin-ajax.php' ) : '',
                'messages' => array(
                    'saving'              => \__( 'Saving menu settings...', 'admin-kit' ),
                    'saved'               => \__( 'Menu settings saved. Reloading...', 'admin-kit' ),
                    'error'               => \__( 'Failed to save menu settings.', 'admin-kit' ),
                    'confirmReset'        => \__( 'Reset all menu customizations? This cannot be undone.', 'admin-kit' ),
                    'resetting'           => \__( 'Resetting menu settings...', 'admin-kit' ),
                    'reset'               => \__( 'Menu settings reset. Reloading...', 'admin-kit' ),
                    'resetError'          => \__( 'Failed to reset menu settings.', 'admin-kit' ),
                    'confirmHideAll'      => \__( 'Hide every visible menu and submenu? Use Reset to restore.', 'admin-kit' ),
                    'confirmDeleteCustom' => \__( 'Remove this custom menu item? It will be deleted after saving; you can add it back later.', 'admin-kit' ),
                ),
            )
        );
    }
}
