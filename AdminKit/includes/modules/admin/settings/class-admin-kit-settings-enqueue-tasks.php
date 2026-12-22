<?php
/**
 * AdminKit Settings Enqueue Tasks
 *
 * 设置页脚本/样式入队，公开 API 不变。
 * 主类 `Settings` 通过 `use SettingsEnqueueTasks;` 组合。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.3.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Settings enqueue tasks
 */
trait SettingsEnqueueTasks {

    /**
     * 执行 enqueue_scripts。
     *
     * @param string $hook 参数说明.
     * @return mixed
     */
    public function enqueue_scripts( string $hook ) {
        if ( \strpos( $hook, 'admin-kit' ) === false ) {
            return;
        }

        $plugin_url     = function_exists( '\admin_kit_get_plugin_url' ) ? \admin_kit_get_plugin_url() : ( defined( 'ADMIN_KIT_PLUGIN_URL' ) ? ADMIN_KIT_PLUGIN_URL : '' );
        $plugin_version = function_exists( '\admin_kit_get_version' ) ? \admin_kit_get_version() : ( defined( 'ADMIN_KIT_VERSION' ) ? ADMIN_KIT_VERSION : '0.0.0' );

        if ( function_exists( 'wp_enqueue_style' ) ) {
            \wp_enqueue_style(
                'admin-kit-components',
                $plugin_url . 'assets/css/admin-kit-components.css',
                array(),
                $plugin_version
            );
            \wp_enqueue_style(
                'admin-kit-admin',
                $plugin_url . 'assets/css/admin-kit-admin.css',
                array( 'admin-kit-components' ),
                $plugin_version
            );
        }

        if ( function_exists( 'wp_enqueue_script' ) ) {
            \wp_enqueue_script(
                'admin-kit-main',
                $plugin_url . 'assets/js/admin-kit-main.js',
                array( 'jquery' ),
                $plugin_version,
                true
            );

            // Settings scripts（§4.5 拆分：保存提示 / 核心 Tab 交互）
            $settings_base = $plugin_url . 'includes/modules/admin/settings/assets/js/';
            \wp_enqueue_script(
                'admin-kit-settings-save',
                $settings_base . 'admin-kit-settings-save.js',
                array( 'jquery', 'admin-kit-main' ),
                $plugin_version,
                true
            );
            \wp_enqueue_script(
                'admin-kit-settings',
                $settings_base . 'admin-kit-settings.js',
                array( 'jquery', 'admin-kit-main', 'admin-kit-settings-save' ),
                $plugin_version,
                true
            );

            // Localize script for translations
            if ( function_exists( 'wp_localize_script' ) ) {
                \wp_localize_script(
                    'admin-kit-settings',
                    'adminKitSettingsLocalize',
                    array(
                    'savingText' => \__( 'Saving...', 'admin-kit' ),
                    'successText' => \__( 'Settings saved successfully.', 'admin-kit' ),
                    'errorText' => \__( 'Error saving settings.', 'admin-kit' ),
                    'ajax_error' => \__( 'An AJAX request failed. Please try again.', 'admin-kit' ),
                    )
                );
            }

            // 菜单管理 Tab：拖拽排序 + 显示/隐藏，独立于设置表单走 AJAX
            $menu_js_path = ( defined( 'ADMIN_KIT_PLUGIN_DIR' ) ? ADMIN_KIT_PLUGIN_DIR : '' ) . 'assets/js/admin-kit-menu-manager.js';
            if ( defined( 'ADMIN_KIT_PLUGIN_DIR' ) && file_exists( $menu_js_path ) ) {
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
                    'admin-kit-menu-manager-ui',
                    $plugin_url . 'assets/js/admin-kit-menu-manager-ui.js',
                    array( 'jquery', 'admin-kit-menu-manager' ),
                    $plugin_version,
                    true
                );

                if ( function_exists( 'wp_localize_script' ) ) {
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
                                'saving'      => \__( 'Saving menu settings...', 'admin-kit' ),
                                'saved'       => \__( 'Menu settings saved. Reloading...', 'admin-kit' ),
                                'error'       => \__( 'Failed to save menu settings.', 'admin-kit' ),
                                'confirmReset' => \__( 'Reset all menu customizations? This cannot be undone.', 'admin-kit' ),
                                'resetting'   => \__( 'Resetting menu settings...', 'admin-kit' ),
                                'reset'       => \__( 'Menu settings reset. Reloading...', 'admin-kit' ),
                                'resetError'  => \__( 'Failed to reset menu settings.', 'admin-kit' ),
                                'confirmHideAll' => \__( 'Hide every visible menu and submenu? Use Reset to restore.', 'admin-kit' ),
                                'confirmDeleteCustom' => \__( 'Remove this custom menu item? It will be deleted after saving; you can add it back later.', 'admin-kit' ),
                            ),
                        )
                    );
                }
            }

            // Admin UI：Metabox 与工具栏独立面板（AJAX 保存）
            $ui_common_path = ( defined( 'ADMIN_KIT_PLUGIN_DIR' ) ? ADMIN_KIT_PLUGIN_DIR : '' ) . 'assets/js/admin-kit-admin-ui-common.js';
            if ( defined( 'ADMIN_KIT_PLUGIN_DIR' ) && file_exists( $ui_common_path ) ) {
                \wp_enqueue_style( 'admin-kit-ui-manager', $plugin_url . 'assets/css/admin-kit-ui-manager.css', array( 'admin-kit-components' ), $plugin_version );
                \wp_enqueue_script( 'admin-kit-ui-common', $plugin_url . 'assets/js/admin-kit-admin-ui-common.js', array( 'jquery', 'admin-kit-main' ), $plugin_version, true );
                \wp_enqueue_script( 'admin-kit-ui-metabox', $plugin_url . 'assets/js/admin-kit-admin-ui-metabox.js', array( 'jquery', 'admin-kit-ui-common' ), $plugin_version, true );
                \wp_enqueue_script( 'admin-kit-ui-admin-bar-rows', $plugin_url . 'assets/js/admin-kit-admin-ui-admin-bar-rows.js', array( 'jquery', 'admin-kit-ui-common' ), $plugin_version, true );
                \wp_enqueue_script( 'admin-kit-ui-admin-bar', $plugin_url . 'assets/js/admin-kit-admin-ui-admin-bar.js', array( 'jquery', 'admin-kit-ui-common', 'admin-kit-ui-admin-bar-rows' ), $plugin_version, true );

                if ( function_exists( 'wp_localize_script' ) ) {
                    $admin_bar_items = class_exists( '\AdminKit\Modules\Admin\Classes\AdminUi_Admin_Bar' )
                        ? \AdminKit\Modules\Admin\Classes\AdminUi_Admin_Bar::getInstance()->get_items()
                        : array();

                    \wp_localize_script(
                        'admin-kit-ui-common',
                        'adminKitUi',
                        array(
                            'nonce'         => function_exists( 'wp_create_nonce' ) ? \wp_create_nonce( 'admin_kit_ajax_nonce' ) : '',
                            'ajaxUrl'       => function_exists( 'admin_url' ) ? \admin_url( 'admin-ajax.php' ) : '',
                            'adminBarItems' => $admin_bar_items,
                            'messages'      => array(
                                'saving'             => \__( 'Saving...', 'admin-kit' ),
                                'saved'              => \__( 'Saved.', 'admin-kit' ),
                                'saveError'          => \__( 'Failed to save settings.', 'admin-kit' ),
                                'metaboxScopeMissing' => \__( 'Open the Dashboard or a post editor once before adding a manual rule.', 'admin-kit' ),
                                'metaboxDuplicate'   => \__( 'That metabox ID already exists in this scope.', 'admin-kit' ),
                                'adminBarEmpty'      => \__( 'No toolbar nodes were found. Reload the page and try again.', 'admin-kit' ),
                                'adminBarDuplicate'  => \__( 'That node ID already exists.', 'admin-kit' ),
                                'contextAll'         => \__( 'All screens', 'admin-kit' ),
                                'contextAdmin'       => \__( 'wp-admin only', 'admin-kit' ),
                                'contextFront'       => \__( 'Front end only', 'admin-kit' ),
                                'confirmRemoveToolbar' => \__( 'Remove this toolbar node? It will be removed after saving; you can add it back later.', 'admin-kit' ),
                            ),
                        )
                    );
                }
            }
        }
    }
}
