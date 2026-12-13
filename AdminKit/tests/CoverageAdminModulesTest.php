<?php
/**
 * 仪表盘、菜单管理与权限模块覆盖率测试。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Dashboard;
use AdminKit\Modules\Admin\Classes\Dashboard_Data;
use AdminKit\Modules\Admin\Classes\Menu_Manager;
use AdminKit\Modules\Admin\Classes\Menu_Manager_Data;
use AdminKit\Modules\Admin\Classes\Menu_Manager_Restrict;
use AdminKit\Modules\Admin\Classes\Permissions_Checker;
use AdminKit\Modules\Admin\Classes\Permissions_Restrict;
use AdminKit\Modules\Utilities\Classes\Cache;

/**
 * 仪表盘、菜单与权限覆盖率测试。
 */
class CoverageAdminModulesTest extends TestCase {

    /**
     * 重置全局夹具。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']           = array();
        $GLOBALS['admin_kit_test_actions']           = array();
        $GLOBALS['admin_kit_test_can']               = true;
        $GLOBALS['admin_kit_test_user_can']          = true;
        $GLOBALS['admin_kit_test_current_user']      = (object) array(
		'ID' => 5,
		'roles' => array( 'administrator' ),
		);
        $GLOBALS['admin_kit_test_dashboard_widgets'] = array();
        $GLOBALS['admin_kit_test_user_meta']         = array();
        $GLOBALS['admin_kit_test_transients']        = array();
        unset( $GLOBALS['admin_kit_settings_cache'], $GLOBALS['admin_kit_test_user_by'] );
        Cache::getInstance()->set_cache_enabled( false );
        $_POST = array();
    }

    /**
     * 清理夹具，避免污染其它测试。
     *
     * @return void
     */
    protected function tearDown(): void {
        unset( $GLOBALS['admin_kit_test_can'] );
        unset( $GLOBALS['admin_kit_test_user_can'] );
        unset( $GLOBALS['admin_kit_test_current_user'] );
        $GLOBALS['admin_kit_test_user_id'] = 1;
        Cache::getInstance()->set_cache_enabled( false );
    }

    /**
     * 捕获输出。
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
     * 仪表盘统计与系统信息。
     *
     * @return void
     */
    public function test_dashboard_stats_and_system_info(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array( 'general' => array( 'dashboard_widget' => 1 ) );
        $wpdb                       = new class() {
            /**
             * 表名。
             *
             * @var string
             */
            public $options = 'wp_options';
            /**
             * 表名。
             *
             * @var string
             */
            public $postmeta = 'wp_postmeta';
            /**
             * 表名。
             *
             * @var string
             */
            public $posts = 'wp_posts';
            /**
             * 表名。
             *
             * @var string
             */
            public $termmeta = 'wp_termmeta';
            /**
             * 表名。
             *
             * @var string
             */
            public $terms = 'wp_terms';
            /**
             * 表名。
             *
             * @var string
             */
            public $dbname = 'wp';
            /**
             * 模拟 prepare。
             *
             * @param string $query SQL.
             * @param mixed  ...$args 参数.
             * @return string
             */
            public function prepare( $query, ...$args ) {
                return $query;
            }
            /**
             * 模拟查询。
             *
             * @param string $query SQL.
             * @param string $output 输出.
             * @return array
             */
            public function get_row( $query, $output = ARRAY_A ) {
                return array( 'size' => 1048576 );
            }
            /**
             * 模拟取值。
             *
             * @param string $query SQL.
             * @return int
             */
            public function get_var( $query ) {
                return 3;
            }
            /**
             * 模拟 LIKE 转义。
             *
             * @param string $text 文本.
             * @return string
             */
            public function esc_like( $text ) {
                return $text;
            }
            /**
             * 数据库版本。
             *
             * @return string
             */
            public function db_version() {
                return '8.0.36';
            }
        };
        $GLOBALS['wpdb']            = $wpdb;
        $GLOBALS['wp_version']      = '7.1.5';
        $_SERVER['SERVER_SOFTWARE'] = 'nginx';

        $data  = new Dashboard_Data();
        $stats = $data->get_dashboard_stats();
        $this->assertSame( 3, $stats['transients'] );
        $this->assertStringContainsString( 'B', $stats['database_size'] );
        $info = $data->get_system_info();
        $this->assertSame( '7.1.5', $info['wordpress']['version'] );
        $this->assertSame( '8.0.36', $info['server']['mysql_version'] );
        $this->assertSame( 'nginx', $info['server']['server_software'] );
    }

    /**
     * 仪表盘小部件注册、渲染与脚本入队。
     *
     * @return void
     */
    public function test_dashboard_widget_and_assets(): void {
        $dashboard = Dashboard::getInstance();
        $dashboard->register_dashboard_widgets();
        $this->assertArrayHasKey( 'admin_kit_dashboard_widget', $GLOBALS['admin_kit_test_dashboard_widgets'] );
        $this->assertStringContainsString( 'admin-kit-dashboard-stats', $this->capture( array( $dashboard, 'render_dashboard_widget' ) ) );

        $dashboard->enqueue_dashboard_scripts( 'edit.php' );
        $dashboard->enqueue_dashboard_scripts( 'index.php' );
        $this->assertNotEmpty( $GLOBALS['admin_kit_test_styles'] );

        $GLOBALS['admin_kit_test_can'] = false;
        $dashboard->register_dashboard_widgets();
        $dashboard->enqueue_dashboard_scripts( 'index.php' );
    }

    /**
     * 菜单数据读取、保存、排序与角色限制。
     *
     * @return void
     */
    public function test_menu_data_and_restrictions(): void {
        $GLOBALS['menu']    = array(
            2  => array( 'Dashboard', 'read', 'index.php', '', 'menu-top', 2, 'dashicons-dashboard' ),
            80 => array( 'Settings', 'manage_options', 'options-general.php', '', 'menu-top', 80, '' ),
        );
        $GLOBALS['submenu'] = array( 'index.php' => array( array( 'Home', 'read', 'index.php' ) ) );

        $data  = new Menu_Manager_Data();
        $items = $data->get_menu_items();
        $this->assertCount( 2, $items );
        $this->assertSame( 'Home', $items[0]['submenu'][0]['title'] );
        $this->assertTrue( $data->save_menu_items( $items )['success'] );

        $menu = $GLOBALS['menu'];
        $data->reorder_menu( $menu, array( 'options-general.php' ) );
        $this->assertSame( 'options-general.php', $menu[80][2] );

        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'menu' => array(
                'role_based_restrictions' => true,
                'role_menu_restrictions'  => array(
                    'administrator' => array(
		'menu_items' => array(
		'edit.php' => true,
		'options-general.php' => true,
					),
				),
                    'editor'        => 'bad',
                ),
            ),
        );
        unset( $GLOBALS['admin_kit_settings_cache'] );
        $GLOBALS['menu']['edit.php'] = array( 'Posts', 'read', 'edit.php' );
        $restrict                    = new Menu_Manager_Restrict();
        $restrict->apply_role_based_menu_restrictions();
        $slugs = array_column( $GLOBALS['menu'], 2 );
        $this->assertNotContains( 'edit.php', $slugs );
        $this->assertContains( 'options-general.php', $slugs );

        $manager = Menu_Manager::getInstance();
        $manager->remove_dashboard_widgets();
        $bar = new WP_Admin_Bar();
        $manager->clean_admin_bar( $bar );
        $manager->remove_wp_logo_node( $bar );
        $this->assertContains( 'wp-logo', $bar->removed );
    }

    /**
     * 功能权限、用户权限与页面限制分支。
     *
     * @return void
     */
    public function test_permissions_checker_and_restrict(): void {
        $user                              = (object) array(
		'ID' => 5,
		'roles' => array( 'editor' ),
		'allcaps' => array( 'read' => true ),
		);
        $GLOBALS['admin_kit_test_user_by'] = $user;
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'permissions' => array(
                'feature_restrictions' => array(
                    'export'  => array(
		'roles' => array( 'administrator' ),
		'capability' => 'manage_options',
				),
                    'reports' => array( 'roles' => array( 'editor' ) ),
                ),
                'restrict_specific_pages' => true,
                'restricted_pages'        => "tools.php\n, edit.php",
            ),
        );
        unset( $GLOBALS['admin_kit_settings_cache'] );

        $checker = new Permissions_Checker();
        $this->assertFalse( $checker->has_feature_permission( 'export', 5 ) );
        $this->assertTrue( $checker->has_feature_permission( 'reports', 5 ) );
        $this->assertTrue( $checker->has_feature_permission( 'other', 5 ) );
        $this->assertArrayHasKey( 'reports', $checker->get_user_permissions( 5 )['feature_permissions'] );

        $GLOBALS['admin_kit_test_user_can'] = false;
        $this->assertFalse( $checker->has_feature_permission( 'export', 5 ) );
        $GLOBALS['admin_kit_test_user_by'] = false;
        $this->assertSame( array(), $checker->get_user_permissions( 5 ) );

        $restrict = new Permissions_Restrict();
        $restrict->restrict_admin_access();
        $_GET['page'] = 'admin-kit';
        $restrict->restrict_specific_admin_pages();
        unset( $_GET['page'] );

        $reflection = new ReflectionMethod( $restrict, 'get_restricted_pages' );
        $reflection->setAccessible( true );
        $this->assertSame( array( 'tools.php', 'edit.php' ), $reflection->invoke( $restrict, array( 'permissions' => array( 'restricted_pages' => "tools.php\n, edit.php" ) ) ) );
    }
}
