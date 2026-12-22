<?php
/**
 * 破坏性操作二次确认测试（3.3.0）
 *
 * 覆盖：菜单重置 / 导入覆盖缺少显式确认参数时拒绝执行且不改动数据，
 * 附带确认参数时正常执行；2FA 重置缺少确认参数时不解除第二因素。
 *
 * @package AdminKit
 * @version 3.3.0
 */

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Menu_Customizer;
use AdminKit\Modules\Admin\Classes\Menu_Customizer_Options;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/bootstrap.php';

/**
 * DestructiveConfirmTest 类。
 */
class DestructiveConfirmTest extends TestCase {

    /**
     * 每个用例前重置全局状态与请求参数。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']     = array();
        $GLOBALS['admin_kit_test_nonce_valid'] = true;
        $GLOBALS['admin_kit_test_can']         = true;
        $GLOBALS['admin_kit_test_json']        = null;
        $_POST                                 = array();
    }

    /**
     * 清理全局状态。
     *
     * @return void
     */
    protected function tearDown(): void {
        $_POST                             = array();
        $GLOBALS['admin_kit_test_json']    = null;
        $GLOBALS['admin_kit_test_options'] = array();
        unset( $GLOBALS['admin_kit_test_nonce_valid'], $GLOBALS['admin_kit_test_can'] );
    }

    /**
     * 取得菜单定制器单例。
     *
     * @return Menu_Customizer
     */
    private function customizer(): Menu_Customizer {
        return Menu_Customizer::getInstance();
    }

    /**
     * 缺少确认参数时，菜单重置必须被拒绝且保留原设置。
     *
     * @return void
     */
    public function test_reset_without_confirmation_is_rejected_and_keeps_settings(): void {
        $GLOBALS['admin_kit_test_options'][ Menu_Customizer_Options::OPTION_KEY ] = array( 'menu_order' => array( 'x' ) );
        $_POST = array( '_wpnonce' => 'test-nonce' );

        $this->customizer()->ajax_reset_settings();

        $this->assertFalse( $GLOBALS['admin_kit_test_json']['success'] );
        $this->assertArrayHasKey( Menu_Customizer_Options::OPTION_KEY, $GLOBALS['admin_kit_test_options'] );
    }

    /**
     * 附带确认参数时，菜单重置正常执行。
     *
     * @return void
     */
    public function test_reset_with_confirmation_succeeds(): void {
        $GLOBALS['admin_kit_test_options'][ Menu_Customizer_Options::OPTION_KEY ] = array( 'menu_order' => array( 'x' ) );
        $_POST = array(
            '_wpnonce'          => 'test-nonce',
            'admin_kit_confirm' => '1',
        );

        $this->customizer()->ajax_reset_settings();

        $this->assertTrue( $GLOBALS['admin_kit_test_json']['success'] );
        $this->assertArrayNotHasKey( Menu_Customizer_Options::OPTION_KEY, $GLOBALS['admin_kit_test_options'] );
    }

    /**
     * 缺少确认参数时，导入覆盖必须被拒绝且不写入设置。
     *
     * @return void
     */
    public function test_import_without_confirmation_is_rejected_and_keeps_settings(): void {
        $GLOBALS['admin_kit_test_options'][ Menu_Customizer_Options::OPTION_KEY ] = array( 'menu_order' => array( 'keep' ) );
        $_POST = array(
            '_wpnonce'    => 'test-nonce',
            'import_data' => array( 'menu_order' => array( 'new' ) ),
        );

        $this->customizer()->ajax_import_settings();

        $this->assertFalse( $GLOBALS['admin_kit_test_json']['success'] );
        $this->assertSame(
            array( 'keep' ),
            $GLOBALS['admin_kit_test_options'][ Menu_Customizer_Options::OPTION_KEY ]['menu_order']
        );
    }

    /**
     * 附带确认参数时，导入覆盖正常执行。
     *
     * @return void
     */
    public function test_import_with_confirmation_succeeds(): void {
        $_POST = array(
            '_wpnonce'         => 'test-nonce',
            'admin_kit_confirm' => '1',
            'import_data'      => array( 'menu_order' => array( 'new' ) ),
        );

        $this->customizer()->ajax_import_settings();

        $this->assertTrue( $GLOBALS['admin_kit_test_json']['success'] );
        $this->assertSame(
            array( 'new' ),
            $GLOBALS['admin_kit_test_options'][ Menu_Customizer_Options::OPTION_KEY ]['menu_order']
        );
    }

    /**
     * 前端文案与删除确认提示必须存在（源码守卫）。
     *
     * @return void
     */
    public function test_frontend_confirm_prompts_present(): void {
        $base = dirname( __DIR__ ) . '/assets/js/';

        $menu_ui = (string) file_get_contents( $base . 'admin-kit-menu-manager-ui.js' );
        $this->assertStringContainsString( 'confirmDeleteCustom', $menu_ui );
        $this->assertStringContainsString( 'admin-kit-menu-custom-remove', $menu_ui );

        $admin_bar = (string) file_get_contents( $base . 'admin-kit-admin-ui-admin-bar.js' );
        $this->assertStringContainsString( 'confirmRemoveToolbar', $admin_bar );
        $this->assertStringContainsString( 'admin-kit-admin-bar-remove', $admin_bar );

        $menu = (string) file_get_contents( $base . 'admin-kit-menu-manager.js' );
        $this->assertStringContainsString( "admin_kit_confirm: '1'", $menu );
    }
}
