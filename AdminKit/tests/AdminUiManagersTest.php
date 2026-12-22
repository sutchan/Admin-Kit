<?php
/**
 * Admin UI managers tests.
 *
 * @package AdminKit
 */

use AdminKit\Modules\Admin\Classes\AdminUi;
use AdminKit\Modules\Admin\Classes\AdminUi_Admin_Bar;
use AdminKit\Modules\Admin\Classes\AdminUi_Metabox;
use AdminKit\Modules\Admin\Classes\MenuCustomizerTreeAdvancedTasks;
use PHPUnit\Framework\TestCase;

/**
 * Metabox、管理工具栏与菜单高级规则的回归测试。
 */
class AdminUiManagersTest extends TestCase {

    /**
     * 每个用例前重置选项与登录态。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']      = array();
        $GLOBALS['admin_kit_test_logged_in']    = true;
        $GLOBALS['admin_kit_test_is_admin']     = true;
        $GLOBALS['admin_kit_test_current_user'] = (object) array(
            'ID'    => 7,
            'roles' => array( 'editor' ),
        );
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
        unset( $GLOBALS['admin_kit_test_is_admin'], $GLOBALS['admin_kit_test_current_user'] );
        admin_kit_flush_settings_cache();
    }

    /**
     * Metabox 规则清洗应丢弃空规则并限制标题为纯文本。
     *
     * @return void
     */
    public function test_metabox_rules_are_sanitized(): void {
        $manager = AdminUi_Metabox::getInstance();
        $rules   = $manager->sanitize_rules(
            array(
                'dashboard' => array(
                    'dashboard_activity' => array(
                        'hidden' => '1',
                        'title'  => '<b>Activity</b>',
                        'closed' => 0,
                    ),
                    'empty_box'          => array(),
                ),
                ''          => array( 'ignored' => array( 'hidden' => 1 ) ),
                'post'      => 'not-an-array',
            )
        );

        $this->assertArrayHasKey( 'dashboard', $rules );
        $this->assertSame( 1, $rules['dashboard']['dashboard_activity']['hidden'] );
        $this->assertSame( 'Activity', $rules['dashboard']['dashboard_activity']['title'] );
        $this->assertArrayNotHasKey( 'empty_box', $rules['dashboard'] );
        $this->assertArrayNotHasKey( 'post', $rules );
    }

    /**
     * 仪表盘规则应隐藏与改名对应 widget。
     *
     * @return void
     */
    public function test_dashboard_rules_hide_and_rename_widgets(): void {
        $GLOBALS['admin_kit_test_options'][ AdminUi_Metabox::RULES_OPTION ] = array(
            'dashboard' => array(
                'dashboard_activity' => array(
                    'hidden' => 1,
                    'title'  => '',
                    'closed' => 0,
                ),
                'dashboard_right_now' => array(
                    'hidden' => 0,
                    'title'  => 'Overview',
                    'closed' => 1,
                ),
            ),
        );

        $GLOBALS['wp_meta_boxes'] = array(
            'dashboard' => array(
                'normal' => array(
                    'core' => array(
                        'dashboard_activity'  => array( 'title' => 'Activity' ),
                        'dashboard_right_now' => array( 'title' => 'At a Glance' ),
                    ),
                ),
            ),
        );

        $manager = AdminUi_Metabox::getInstance();
        $manager->apply_dashboard_rules();

        $this->assertArrayNotHasKey( 'dashboard_activity', $GLOBALS['wp_meta_boxes']['dashboard']['normal']['core'] );
        $this->assertSame( 'Overview', $GLOBALS['wp_meta_boxes']['dashboard']['normal']['core']['dashboard_right_now']['title'] );

        $closed = $manager->filter_dashboard_closed( 'dashboard_activity' );
        $this->assertSame( 'dashboard_activity,dashboard_right_now', $closed );
        unset( $GLOBALS['wp_meta_boxes'] );
    }

    /**
     * 管理工具栏清洗应保留合法上下文并拒绝超过四级的父级。
     *
     * @return void
     */
    public function test_admin_bar_items_sanitize_context_and_depth(): void {
        $manager = AdminUi_Admin_Bar::getInstance();
        $items   = $manager->sanitize_items(
            array(
                array(
                    'id'      => 'custom-root',
                    'title'   => 'Root',
                    'href'    => 'https://example.com/',
                    'context' => 'admin',
                ),
                array(
                    'id'      => 'custom-child',
                    'parent'  => 'custom-root',
                    'title'   => 'Child',
                    'context' => 'invalid',
                ),
                array(
                    'id'     => 'custom-grandchild',
                    'parent' => 'custom-child',
                    'title'  => 'Grandchild',
                ),
                array(
                    'id'     => 'custom-great',
                    'parent' => 'custom-grandchild',
                    'title'  => 'Great',
                ),
                array(
                    'id'     => 'custom-too-deep',
                    'parent' => 'custom-great',
                    'title'  => 'Too deep',
                ),
            )
        );

        $by_id = array();
        foreach ( $items as $item ) {
            $by_id[ $item['id'] ] = $item;
        }

        $this->assertSame( 'admin', $by_id['custom-root']['context'] );
        $this->assertSame( 'all', $by_id['custom-child']['context'] );
        $this->assertSame( '', $by_id['custom-too-deep']['parent'] );
    }

    /**
     * 工具栏规则应按前后台上下文分别生效。
     *
     * @return void
     */
    public function test_admin_bar_context_is_applied(): void {
        $GLOBALS['admin_kit_test_options'][ AdminUi_Admin_Bar::OPTION_KEY ] = array(
            array(
                'id'      => 'admin-only',
                'title'   => 'Admin only',
                'context' => 'admin',
                'hidden'  => 1,
                'order'   => 0,
            ),
            array(
                'id'      => 'front-only',
                'title'   => 'Front only',
                'context' => 'front',
                'hidden'  => 1,
                'order'   => 1,
            ),
        );

        $manager = AdminUi_Admin_Bar::getInstance();
        $bar     = new WP_Admin_Bar();
        $bar->add_node(
            array(
            'id' => 'admin-only',
            'title' => 'Admin',
            )
        );
        $bar->add_node(
            array(
            'id' => 'front-only',
            'title' => 'Front',
            )
        );

        $GLOBALS['wp_admin_bar'] = $bar;
        $manager->apply_items();
        $this->assertContains( 'admin-only', $bar->removed );
        $this->assertNotContains( 'front-only', $bar->removed );

        $bar->removed = array();
        $bar->add_node(
            array(
            'id' => 'front-only',
            'title' => 'Front',
            )
        );
        $GLOBALS['admin_kit_test_is_admin'] = false;
        $manager->apply_items();
        $this->assertContains( 'front-only', $bar->removed );

        unset( $GLOBALS['wp_admin_bar'] );
    }

    /**
     * 子菜单跨父级移动与自定义链接/分隔线。
     *
     * @return void
     */
    public function test_menu_advanced_moves_and_custom_items(): void {
        $advanced = new class() {
            use MenuCustomizerTreeAdvancedTasks;
        };

        $submenu = array(
            'parent-a' => array(
                array( 'Dashboard', 'read', 'index.php' ),
                array( 'Child', 'read', 'child.php' ),
            ),
            'parent-b' => array(
                array( 'Settings', 'manage_options', 'options.php' ),
            ),
        );

        $advanced->apply_submenu_moves( $submenu, array( 'child.php' => 'parent-b' ) );

        $this->assertSame( array( 'Dashboard', 'read', 'index.php' ), $submenu['parent-a'][0] );
        $this->assertCount( 2, $submenu['parent-b'] );
        $this->assertSame( 'child.php', $submenu['parent-b'][1][2] );

        $menu = array(
            array( 'Dashboard', 'read', 'index.php' ),
        );

        $advanced->add_custom_items(
            $menu,
            $submenu,
            array(
                'links'     => array(
                    'custom' => 1,
                    'title'  => 'Docs',
                    'url'    => 'https://example.com/docs',
                ),
                'divider'   => array(
                    'custom'    => 1,
                    'separator' => 1,
                ),
            ),
            array(
                'parent-b' => array(
                    'child-link' => array(
                        'custom' => 1,
                        'title'  => 'Child link',
                        'url'    => 'https://example.com/child',
                    ),
                ),
            )
        );

        $this->assertCount( 3, $menu );
        $this->assertSame( 'admin-kit-custom-links', $menu[1][2] );
        $this->assertStringContainsString( 'wp-menu-separator', $menu[2][4] );
        $this->assertCount( 3, $submenu['parent-b'] );
        $this->assertSame( 'https://example.com/child', $submenu['parent-b'][2][3] );
    }

    /**
     * 角色作用域关闭时，Metabox 与工具栏均不应改动。
     *
     * @return void
     */
    public function test_managers_respect_role_scope(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings']            = array(
            'ui' => array( 'role_scope' => 'administrator' ),
        );
        $GLOBALS['admin_kit_test_options'][ AdminUi_Metabox::RULES_OPTION ] = array(
            'dashboard' => array( 'dashboard_activity' => array( 'hidden' => 1 ) ),
        );
        $GLOBALS['admin_kit_test_options'][ AdminUi_Admin_Bar::OPTION_KEY ] = array(
            array(
		'id' => 'admin-only',
		'hidden' => 1,
		),
        );
        admin_kit_flush_settings_cache();

        $GLOBALS['wp_meta_boxes'] = array(
            'dashboard' => array(
                'normal' => array( 'core' => array( 'dashboard_activity' => array( 'title' => 'Activity' ) ) ),
            ),
        );
        AdminUi_Metabox::getInstance()->apply_dashboard_rules();
        $this->assertArrayHasKey( 'dashboard_activity', $GLOBALS['wp_meta_boxes']['dashboard']['normal']['core'] );

        $bar = new WP_Admin_Bar();
        $bar->add_node(
            array(
            'id' => 'admin-only',
            'title' => 'Admin',
            )
        );
        $GLOBALS['wp_admin_bar'] = $bar;
        AdminUi_Admin_Bar::getInstance()->apply_items();
        $this->assertEmpty( $bar->removed );

        unset( $GLOBALS['wp_meta_boxes'], $GLOBALS['wp_admin_bar'] );
    }

    /**
     * 工具栏 href 输入框不得使用 type="url"，否则 # 占位值会阻断整表提交。
     *
     * @return void
     */
    public function test_admin_bar_href_input_uses_text_type(): void {
        $path = dirname( __DIR__ ) . '/assets/js/admin-kit-admin-ui-admin-bar-rows.js';
        $js   = (string) file_get_contents( $path );

        $this->assertStringContainsString( 'admin-kit-admin-bar-href', $js );
        $this->assertStringNotContainsString( 'type="url"', $js );
    }
}
