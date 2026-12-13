<?php
/**
 * 工具类与资源统计覆盖率测试。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Utilities\Classes\Helpers;
use AdminKit\Modules\Utilities\Classes\ADMIN_KIT_Errors;
use AdminKit\Modules\Utilities\Classes\Resources;

/**
 * Helpers 与 Resources 覆盖率测试。
 */
class CoverageHelpersTest extends TestCase {

    /**
     * 重置夹具。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']        = array();
        $GLOBALS['admin_kit_test_can']            = true;
        $GLOBALS['admin_kit_test_network_active'] = false;
        $GLOBALS['admin_kit_test_nonce_valid']    = true;
        $_SERVER['SERVER_SOFTWARE']               = 'nginx/1.25';
        $_SERVER['REQUEST_URI']                   = '/wp-admin/options-general.php';
        unset( $GLOBALS['admin_kit_settings_cache'] );
    }

    /**
     * 清理夹具，避免污染其它测试。
     *
     * @return void
     */
    protected function tearDown(): void {
        unset( $GLOBALS['admin_kit_test_nonce_valid'] );
        unset( $GLOBALS['admin_kit_test_can'] );
        unset( $GLOBALS['admin_kit_test_user_can'] );
        $GLOBALS['admin_kit_test_json'] = array();
    }

    /**
     * 格式化、插件信息和环境信息。
     *
     * @return void
     */
    public function test_format_and_environment_helpers(): void {
        $helpers = Helpers::getInstance();
        $this->assertSame( '0 B', $helpers->format_bytes( 0 ) );
        $this->assertSame( '1 KB', $helpers->format_bytes( 1024, 0 ) );
        $this->assertSame( 'Admin Kit', $helpers->get_plugin_info( 'Name' ) );
        $this->assertSame( '', $helpers->get_plugin_info( 'Missing' ) );
        $this->assertIsArray( $helpers->get_plugin_info() );
        $GLOBALS['wp_version'] = '7.1.5';
        $this->assertSame( '7.1.5', $helpers->get_wp_version() );
        $this->assertSame( PHP_VERSION, $helpers->get_php_version() );
        $GLOBALS['wpdb'] = new class() {
            /**
             * 数据库版本。
             *
             * @return string
             */
            public function db_version() {
                return '8.0.36';
            }
        };
        $this->assertSame( '8.0.36', $helpers->get_db_version() );
        $this->assertSame( 'nginx/1.25', $helpers->get_server_info() );
        $GLOBALS['admin_kit_test_network_active'] = true;
        $this->assertTrue( $helpers->is_network_activated() );
        $this->assertStringContainsString( '/wp-admin/', $helpers->get_current_admin_url() );
        $_SERVER['REQUEST_URI'] = '';
        $this->assertStringContainsString( '/wp-admin/', $helpers->get_current_admin_url() );
        $this->assertStringContainsString( 'tab=general', $helpers->get_settings_url( 'general' ) );
    }

    /**
     * 错误响应、异常分类、错误消息与处理器。
     *
     * @return void
     */
    public function test_error_helpers_and_handlers(): void {
        $helpers = Helpers::getInstance();
        $error   = $helpers->create_error_response( ADMIN_KIT_Errors::ERROR_DATABASE, 'db down', array( 'x' => 1 ) );
        $this->assertFalse( $error['success'] );
        $this->assertTrue( $helpers->create_success_response( 'ok' )['success'] );

        $this->assertSame( ADMIN_KIT_Errors::ERROR_DATABASE, $helpers->handle_exception( new Exception( 'SQLSTATE error' ) )['error_code'] );
        $this->assertSame( ADMIN_KIT_Errors::ERROR_PERMISSION, $helpers->handle_exception( new Exception( 'permission denied' ) )['error_code'] );
        $this->assertSame( ADMIN_KIT_Errors::ERROR_FILE_OPERATION, $helpers->handle_exception( new Exception( 'file upload failed' ) )['error_code'] );
        $this->assertSame( 'unknown', $helpers->handle_exception( new Exception( 'unknown' ), 'unknown' )['error_code'] );
        $this->assertStringContainsString( 'No error', $helpers->get_error_message( ADMIN_KIT_Errors::ERROR_NONE ) );
        $this->assertStringContainsString( 'unknown', $helpers->get_error_message( 12345 ) );
        $helpers->register_error_handler();

        $this->assertFalse( $helpers->custom_error_handler( E_WARNING, 'warn', __FILE__, __LINE__ ) );
        $helpers->custom_exception_handler( new Exception( 'uncaught' ) );
        $this->assertSame( array(), $helpers->get_error_stats( 3 )['error_types'] );
        $this->assertTrue( $helpers->clear_logs() );
        $this->assertArrayHasKey( 'exported_at', $helpers->export_logs() );
    }

    /**
     * 权限、参数、nonce、Ajax 错误与递归消毒。
     *
     * @return void
     */
    public function test_validation_helpers(): void {
        $helpers = Helpers::getInstance();
        $this->assertTrue( $helpers->user_has_capability( 'manage_options' ) );
        $this->assertTrue( $helpers->check_capability( 'manage_options' ) );
        $GLOBALS['admin_kit_test_can'] = false;
        $this->assertFalse( $helpers->user_has_capability( 'manage_options' ) );
        $this->assertFalse( $helpers->check_capability( 'manage_options' ) );

        $this->assertNull( $helpers->validate_required_params( array( 'a' => 1 ), array( 'a' ) ) );
        $this->assertArrayHasKey( 'b', $helpers->validate_required_params( array( 'a' => 1 ), array( 'b' ) ) );
        $this->assertSame( array( 'nested' => array( 'x' => 'y' ) ), $helpers->sanitize_settings( array( 'nested' => array( 'x' => ' y ' ) ) ) );
        $this->assertSame( 'plain', $helpers->sanitize_settings( ' plain ' ) );
        $this->assertSame( 5, $helpers->sanitize_settings( 5 ) );

        $this->assertTrue( $helpers->validate_ajax_nonce( 'nonce' ) );
        $GLOBALS['admin_kit_test_nonce_valid'] = false;
        $this->assertFalse( $helpers->validate_ajax_nonce( 'nonce' ) );
        $this->assertSame( ADMIN_KIT_Errors::ERROR_AUTH, $GLOBALS['admin_kit_test_json']['error_code'] );
        $helpers->handle_ajax_error( 'bad' );
        $this->assertFalse( $GLOBALS['admin_kit_test_json']['success'] );
        $this->assertSame( ADMIN_KIT_Errors::ERROR_VALIDATION, $helpers->handle_validation_errors( array( 'a' => 'bad' ) )['error_code'] );
        $this->assertSame(
            array(
            'a' => 'b',
            'n' => '',
            'i' => 2,
            ),
            $helpers->sanitize_array(
                array(
                'a' => 'b',
                'n' => null,
                'i' => 2,
                )
            )
        );
        $this->assertSame( array(), $helpers->sanitize_array( 'not-array' ) );
    }

    /**
     * 资源用量、优化状态、脚本/样式明细。
     *
     * @return void
     */
    public function test_resources_stats_and_details(): void {
        $GLOBALS['admin_kit_test_options']['active_plugins']     = array( 'a/a.php' );
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'resources' => array(
		'disable_emojis' => true,
		'disable_embed' => true,
		'disable_heartbeat' => true,
		'remove_admin_toolbar' => true,
		),
            'security'  => array( 'restrict_rest_api' => true ),
            'menu'      => array( 'remove_dashboard_widgets' => true ),
        );
        $GLOBALS['wp_scripts']                                   = (object) array(
            'queue'      => array( 'jquery' ),
            'registered' => array(
		'jquery' => (object) array(
		'src' => 'jquery.js',
		'deps' => array(),
		'ver' => '1.0',
			),
		),
        );
        $GLOBALS['wp_styles']                                    = (object) array(
            'queue'      => array( 'theme' ),
            'registered' => array(
		'theme' => (object) array(
		'src' => 'theme.css',
		'deps' => array(),
		'ver' => false,
			),
		),
        );
        $resources = Resources::getInstance();
        $stats     = $resources->get_resources_stats();
        $this->assertTrue( $stats['optimization']['emojis_disabled'] );
        $this->assertCount( 1, $resources->get_resource_details( 'scripts' ) );
        $this->assertCount( 1, $resources->get_resource_details( 'styles' ) );
        $this->assertArrayHasKey( 'message', $resources->get_resource_details( 'bad' ) );
    }
}
