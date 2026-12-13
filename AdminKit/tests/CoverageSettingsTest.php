<?php
/**
 * 设置页、菜单 Tab 与字段渲染覆盖率测试。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Settings\Settings;
use AdminKit\Modules\Admin\Settings\Settings_Menu_Tab;
use AdminKit\Modules\Admin\Settings\Settings_Page;
use AdminKit\Modules\Admin\Settings\Settings_Field_Renderers;
use AdminKit\Modules\Admin\Settings\Settings_Fields;
use AdminKit\Modules\Admin\Settings\Settings_Scripts;
use AdminKit\Modules\Admin\Settings\Settings_Styles;

/**
 * 设置页渲染与注册覆盖率测试。
 */
class CoverageSettingsTest extends TestCase {

    /**
     * 每个用例重置全局夹具。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']             = array();
        $GLOBALS['admin_kit_test_actions']             = array();
        $GLOBALS['admin_kit_test_filters']             = array();
        $GLOBALS['admin_kit_test_sections']            = array();
        $GLOBALS['admin_kit_test_settings_fields']     = array();
        $GLOBALS['admin_kit_test_registered_settings'] = array();
        $GLOBALS['admin_kit_test_can']                 = true;
        $GLOBALS['admin_kit_test_nonce_valid']         = true;
        $GLOBALS['admin_kit_test_schedules']           = array();
        unset( $GLOBALS['admin_kit_settings_cache'] );
    }

    /**
     * 清理夹具，避免污染其它测试。
     *
     * @return void
     */
    protected function tearDown(): void {
        unset( $GLOBALS['admin_kit_test_can'] );
        unset( $GLOBALS['admin_kit_test_nonce_valid'] );
        $GLOBALS['admin_kit_test_actions'] = array();
        $GLOBALS['admin_kit_test_filters'] = array();
    }

    /**
     * 捕获回调输出。
     *
     * @param callable $callback 回调.
     * @return string
     */
    private function capture( callable $callback ): string {
        ob_start();
        $callback();
        return (string) ob_get_clean();
    }

    /**
     * 设置页完整渲染覆盖 9 个 Tab、菜单列表与内联样式。
     *
     * @return void
     */
    public function test_settings_page_renders_all_tabs_and_menu_rows(): void {
        $GLOBALS['menu']    = array(
            array( 'Dashboard', 'read', 'index.php', '', 'menu-top', 2, 'dashicons-dashboard' ),
            array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80, 'dashicons-admin-settings' ),
            array( 'Hidden', 'read', 'hidden.php', '', 'menu-top', 90, 'dashicons-hidden' ),
            array( '-', 'read', 'separator', '', 'menu-top', 91, '' ),
        );
        $GLOBALS['submenu'] = array(
            'index.php'            => array( array( 'Home', 'read', 'index.php' ), array( 'Updates', 'read', 'update-core.php' ) ),
            'options-general.php'  => array( array( 'General', 'manage_options', 'options-general.php' ), array( 'Admin Kit', 'manage_options', 'admin-kit' ) ),
        );
        $GLOBALS['admin_kit_test_options']['admin_kit_menu_customizer_settings'] = array(
            'menu_items'    => array( 'hidden.php' => array( 'hidden' => true ) ),
            'submenu_items' => array( 'index.php' => array( 'update-core.php' => array( 'hidden' => true ) ) ),
        );

        $html = $this->capture(
            static function () {
                ( new Settings_Page() )->render();
            }
        );

        $this->assertStringContainsString( 'id="admin-kit-settings-form"', $html );
        $this->assertStringContainsString( 'id="admin-kit-tab-general"', $html );
        $this->assertStringContainsString( 'id="admin-kit-tab-diagnostics"', $html );
        $this->assertStringContainsString( 'id="admin-kit-tab-ui"', $html );
        $this->assertStringContainsString( 'id="admin-kit-menu-list"', $html );
        $this->assertStringContainsString( 'id="admin-kit-menu-item-hidden-php-2"', $html );
        $this->assertStringContainsString( 'admin-kit-menu-subitem', $html );
        $this->assertStringContainsString( 'admin-kit-menu-protected', $html );
        $this->assertStringContainsString( '<style type="text/css">', $html );
        $this->assertStringContainsString( 'data-page="admin-kit-general"', $html );
    }

    /**
     * 空菜单与非法条目应输出空状态且不报错。
     *
     * @return void
     */
    public function test_menu_tab_handles_empty_and_invalid_items(): void {
        $GLOBALS['menu']    = array();
        $GLOBALS['submenu'] = array();

        $html = $this->capture(
            static function () {
                ( new Settings_Menu_Tab() )->render();
            }
        );

        $this->assertStringContainsString( 'id="admin-kit-menu-empty"', $html );
        $this->assertStringContainsString( 'id="admin-kit-menu-save"', $html );
    }

    /**
     * 设置注册、字段注册与脚本入队覆盖成功与提前返回分支。
     *
     * @return void
     */
    public function test_register_settings_and_enqueue_assets(): void {
        $settings = Settings::getInstance();
        $settings->register_settings_page();
        $settings->register_settings();

        $this->assertArrayHasKey( 'admin-kit', $GLOBALS['admin_kit_test_options_pages'] );
        $this->assertCount( 8, $GLOBALS['admin_kit_test_sections'] );
        $this->assertGreaterThan( 30, count( $GLOBALS['admin_kit_test_settings_fields'] ) );
        $this->assertArrayHasKey( 'admin_kit_settings', $GLOBALS['admin_kit_test_registered_settings'] );

        $settings->enqueue_scripts( 'edit.php' );
        $settings->enqueue_scripts( 'toplevel_page_admin-kit' );

        $this->assertNotEmpty( $GLOBALS['admin_kit_test_actions'] );
    }

    /**
     * 所有字段渲染器与 Settings_Fields::render_field 的公开路径。
     *
     * @return void
     */
    public function test_field_renderers_cover_all_types(): void {
        $renderers = new Settings_Field_Renderers();
        $args      = array(
            'id'          => 'demo-field',
            'name'        => 'admin_kit_settings[demo]',
            'value'       => '1',
            'description' => '<b>Help</b>',
            'options'     => array(
		'1' => 'One',
		'2' => 'Two',
		),
            'min'         => 0,
            'max'         => 10,
            'step'        => 1,
        );

        foreach ( array( 'text', 'textarea', 'checkbox', 'radio', 'select', 'number', 'color', 'date', 'email', 'url', 'password' ) as $type ) {
            $html = $this->capture(
                static function () use ( $renderers, $type, $args ) {
                    $renderers->{'render_' . $type . '_field'}( $args );
                }
            );
            $this->assertNotSame( '', $html, $type );
            $this->assertStringContainsString( 'id="demo-field', $html );
        }

        $no_desc = $args;
        unset( $no_desc['description'], $no_desc['options'] );
        foreach ( array( 'text', 'textarea', 'checkbox', 'radio', 'select', 'number' ) as $type ) {
            $this->assertNotSame(
                '',
                $this->capture(
                    static function () use ( $renderers, $type, $no_desc ) {
                        $renderers->{'render_' . $type . '_field'}( $no_desc );
                    }
                )
            );
        }

        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array( 'general' => array( 'demo-field' => 'saved' ) );
        unset( $GLOBALS['admin_kit_settings_cache'] );
        $fields = Settings_Fields::getInstance();
        $html   = $this->capture(
            static function () use ( $fields ) {
                $fields->render_field(
                    array(
                    'id' => 'demo-field',
                    'type' => 'text',
                    'group' => 'general',
                    'title' => 'Demo',
                    )
                );
            }
        );
        $this->assertStringContainsString( 'value="saved"', $html );
        $fields->render_field(
            array(
            'id' => 'missing',
            'type' => 'unknown',
            )
        );
    }

    /**
     * 区段说明、脚本与样式委托方法。
     *
     * @return void
     */
    public function test_section_descriptions_and_asset_delegation(): void {
        $settings = Settings::getInstance();
        foreach ( array( 'general', 'cleanup', 'performance', 'access', 'security', 'login', 'diagnostics' ) as $section ) {
            $html = $this->capture( array( $settings, 'render_' . $section . '_settings_section' ) );
            $this->assertStringContainsString( '<p>', $html );
        }

        $scripts = Settings_Scripts::getInstance();
        $this->assertStringContainsString( '<style', $this->capture( array( $scripts, 'render_scripts' ) ) );
        $this->assertStringContainsString( '<style', $this->capture( array( $scripts, 'render_styles' ) ) );
        $this->assertStringContainsString( '<style', $this->capture( array( new Settings_Styles(), 'render' ) ) );
    }
}
