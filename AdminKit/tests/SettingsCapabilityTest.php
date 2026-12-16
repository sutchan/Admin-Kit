<?php
/**
 * 设置页访问能力（R-UI-24）测试
 *
 * 覆盖：开关关闭回退 manage_options、白名单能力生效、非法值回退、白名单内容。
 *
 * @package AdminKit
 * @version 3.2.0
 */

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';

/**
 * SettingsCapabilityTest 类。
 */
class SettingsCapabilityTest extends TestCase {

    /**
     * 每个用例前重置选项与设置缓存。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        unset( $GLOBALS['admin_kit_test_can'] );
        admin_kit_flush_settings_cache();
    }

    /**
     * 清理全局状态。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        unset( $GLOBALS['admin_kit_test_can'] );
        admin_kit_flush_settings_cache();
    }

    /**
     * 写入 permissions 分组设置。
     *
     * @param int    $enabled 开关值.
     * @param string $capability 能力值.
     * @return void
     */
    private function set_permissions( int $enabled, string $capability ): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'permissions' => array(
                'settings_capability_enabled' => $enabled,
                'settings_capability'         => $capability,
            ),
        );
        admin_kit_flush_settings_cache();
    }

    /**
     * 默认（开关关闭）必须是 manage_options。
     *
     * @return void
     */
    public function test_defaults_to_manage_options_when_switch_is_off(): void {
        $this->assertSame( 'manage_options', admin_kit_get_settings_capability() );

        $this->set_permissions( 0, 'edit_pages' );
        $this->assertSame( 'manage_options', admin_kit_get_settings_capability() );
    }

    /**
     * 开关开启且取值合法时使用配置的能力。
     *
     * @return void
     */
    public function test_returns_whitelisted_capability_when_enabled(): void {
        $this->set_permissions( 1, 'edit_pages' );

        $this->assertSame( 'edit_pages', admin_kit_get_settings_capability() );
    }

    /**
     * 开关开启但取值非法时回退默认。
     *
     * @return void
     */
    public function test_invalid_capability_falls_back_to_default(): void {
        $this->set_permissions( 1, 'delete_users' );
        $this->assertSame( 'manage_options', admin_kit_get_settings_capability() );

        $this->set_permissions( 1, 'manage_options' );
        $this->assertSame( 'manage_options', admin_kit_get_settings_capability() );
    }

    /**
     * 白名单必须包含默认能力与常见编辑能力。
     *
     * @return void
     */
    public function test_choices_include_default_and_editor_capabilities(): void {
        $choices = admin_kit_settings_capability_choices();

        $this->assertIsArray( $choices );
        $this->assertArrayHasKey( 'manage_options', $choices );
        $this->assertArrayHasKey( 'edit_pages', $choices );
        $this->assertArrayNotHasKey( 'delete_users', $choices );
    }

    /**
     * 访问判定使用解析后的能力。
     *
     * @return void
     */
    public function test_current_user_can_manage_settings_respects_resolved_capability(): void {
        $this->set_permissions( 1, 'edit_pages' );

        $GLOBALS['admin_kit_test_can'] = true;
        $this->assertTrue( admin_kit_current_user_can_manage_settings() );

        $GLOBALS['admin_kit_test_can'] = false;
        $this->assertFalse( admin_kit_current_user_can_manage_settings() );
    }
}
