<?php
/**
 * Admin UI customization tests.
 *
 * @package AdminKit
 */

use AdminKit\Modules\Admin\Classes\AdminUi;
use PHPUnit\Framework\TestCase;

/**
 * AdminUi 设置读取、角色作用域与过滤器测试。
 */
class AdminUITest extends TestCase {

    /**
     * 每个用例前重置选项与登录态。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']         = array();
        $GLOBALS['admin_kit_test_logged_in']       = true;
        $GLOBALS['admin_kit_test_current_user']    = (object) array(
            'ID'    => 7,
            'roles' => array( 'editor' ),
        );
        $GLOBALS['admin_kit_test_styles']          = array();
        $GLOBALS['admin_kit_test_removed_actions'] = array();
        admin_kit_flush_settings_cache();
    }

    /**
     * 清理全局状态。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_options']   = array();
        $GLOBALS['admin_kit_test_logged_in'] = false;
        unset( $GLOBALS['admin_kit_test_current_user'] );
        admin_kit_flush_settings_cache();
    }

    /**
     * 默认值与已保存值应合并。
     *
     * @return void
     */
    public function test_get_ui_settings_merges_defaults(): void {
        $ui = AdminUi::getInstance();

        $this->assertSame( '', $ui->get_ui_settings()['role_scope'] );
        $this->assertSame( 0, $ui->get_ui_settings()['hide_help_tab'] );

        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'ui' => array(
                'role_scope'    => 'editor',
                'hide_help_tab' => 1,
            ),
        );
        admin_kit_flush_settings_cache();

        $settings = $ui->get_ui_settings();
        $this->assertSame( 'editor', $settings['role_scope'] );
        $this->assertSame( 1, $settings['hide_help_tab'] );
        $this->assertSame( '', $settings['admin_footer_text'] );
    }

    /**
     * 角色作用域解析支持逗号、换行与空白。
     *
     * @return void
     */
    public function test_parse_role_scope_normalizes_roles(): void {
        $ui = AdminUi::getInstance();

        $this->assertSame( array(), $ui->parse_role_scope( '' ) );
        $this->assertSame(
            array( 'editor', 'shop_manager', 'administrator' ),
            $ui->parse_role_scope( "editor, shop_manager\n administrator " )
        );
        $this->assertSame( array( 'editor' ), $ui->parse_role_scope( 'Editor, editor' ) );
    }

    /**
     * 空作用域对所有登录用户生效；指定角色只匹配对应角色。
     *
     * @return void
     */
    public function test_applies_to_current_user_respects_scope(): void {
        $ui = AdminUi::getInstance();

        $this->assertTrue( $ui->applies_to_current_user() );

        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'ui' => array( 'role_scope' => 'author' ),
        );
        admin_kit_flush_settings_cache();
        $this->assertFalse( $ui->applies_to_current_user() );

        $GLOBALS['admin_kit_test_options']['admin_kit_settings']['ui']['role_scope'] = 'editor';
        admin_kit_flush_settings_cache();
        $this->assertTrue( $ui->applies_to_current_user() );

        $GLOBALS['admin_kit_test_logged_in'] = false;
        $this->assertFalse( $ui->applies_to_current_user() );
    }

    /**
     * 后台 CSS、页脚、标题与固定链接过滤器。
     *
     * @return void
     */
    public function test_admin_filters_and_styles(): void {
        $ui = AdminUi::getInstance();

        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'ui' => array(
                'admin_css_url'            => 'https://example.com/admin.css',
                'admin_footer_text'        => '<strong>Custom footer</strong>',
                'remove_admin_title_wp'    => 1,
                'hide_permalink_button'    => 1,
                'hide_update_notices'      => 1,
                'hide_screen_options'      => 1,
                'hide_help_tab'            => 1,
                'hide_appearance_new_menu' => 1,
                'hide_appearance_delete_menu' => 1,
            ),
        );
        admin_kit_flush_settings_cache();

        $ui->enqueue_admin_stylesheet();
        $this->assertSame( 'https://example.com/admin.css', $GLOBALS['admin_kit_test_styles']['admin-kit-ui'] );

        $this->assertSame( '<strong>Custom footer</strong>', $ui->filter_footer_text( 'default' ) );
        $this->assertSame( 'Dashboard', $ui->filter_admin_title( 'Dashboard &#8212; WordPress' ) );
        $this->assertSame( 'Dashboard', $ui->filter_admin_title( 'Dashboard - WordPress' ) );
        $this->assertFalse( $ui->filter_screen_options( true ) );
        $this->assertSame( 'beforeafter', $ui->filter_permalink_html( 'before<span id="change-permalinks">Edit</span>after' ) );

        $html = $this->capture( array( $ui, 'render_admin_head_assets' ) );
        $this->assertStringContainsString( '#update-nag', $html );
        $this->assertStringContainsString( '#screen-options-link-wrap', $html );
        $this->assertStringContainsString( '#contextual-help-link-wrap', $html );

        $nav = $this->capture( array( $ui, 'render_nav_menu_styles' ) );
        $this->assertStringContainsString( 'locations-add-menu-link', $nav );
        $this->assertStringContainsString( 'delete-action', $nav );
    }

    /**
     * 登录页 CSS 通过 wp_enqueue_style 入队。
     *
     * @return void
     */
    public function test_login_stylesheet_enqueues_valid_url(): void {
        $ui = AdminUi::getInstance();

        $ui->enqueue_login_stylesheet();
        $this->assertArrayNotHasKey( 'admin-kit-login', $GLOBALS['admin_kit_test_styles'] );

        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'ui' => array( 'login_css_url' => 'https://example.com/login.css' ),
        );
        admin_kit_flush_settings_cache();

        $ui->enqueue_login_stylesheet();
        $this->assertSame( 'https://example.com/login.css', $GLOBALS['admin_kit_test_styles']['admin-kit-login'] );
    }

    /**
     * 前台 head 移除动作按开关注册。
     *
     * @return void
     */
    public function test_remove_head_links_only_for_enabled_toggles(): void {
        $ui = AdminUi::getInstance();

        $ui->remove_head_links();
        $this->assertCount( 0, $GLOBALS['admin_kit_test_removed_actions'] );

        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'ui' => array(
                'hide_feed_links'       => 1,
                'hide_feed_links_extra' => 1,
                'hide_wlwmanifest_link' => 1,
                'hide_rsd_link'         => 1,
            ),
        );
        admin_kit_flush_settings_cache();

        $ui->remove_head_links();
        $this->assertCount( 4, $GLOBALS['admin_kit_test_removed_actions'] );
        $this->assertSame( array( 'wp_head', 'feed_links', 2 ), $GLOBALS['admin_kit_test_removed_actions'][0] );
    }

    /**
     * Capture output from a callable.
     *
     * @param callable $callback Callback.
     * @return string
     */
    private function capture( callable $callback ): string {
        ob_start();
        $callback();
        return (string) ob_get_clean();
    }
}
