<?php
/**
 * 用户角色模块覆盖率测试。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\User_Roles;
use AdminKit\Modules\Admin\Classes\User_Roles_Data;

/**
 * 覆盖角色默认能力、CRUD、注册与能力更新。
 */
class CoverageUserRolesTest extends TestCase {

    /**
     * 重置夹具。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        $GLOBALS['admin_kit_test_roles']   = array();
        $GLOBALS['admin_kit_test_actions'] = array();
        unset( $GLOBALS['admin_kit_settings_cache'], $GLOBALS['wp_roles'] );
    }

    /**
     * 六种内置角色与未知角色的默认能力清单。
     *
     * @return void
     */
    public function test_default_capabilities_cover_all_roles(): void {
        $data = new User_Roles_Data();
        foreach ( array( 'administrator', 'editor', 'author', 'contributor', 'subscriber' ) as $role ) {
            $caps = $data->get_default_role_capabilities( $role );
            $this->assertNotEmpty( $caps, $role );
            $this->assertTrue( $caps['read'] );
        }
        $this->assertSame( array(), $data->get_default_role_capabilities( 'unknown' ) );
    }

    /**
     * 角色创建、重复、内置角色、删除与复制分支。
     *
     * @return void
     */
    public function test_role_crud_branches(): void {
        $data = new User_Roles_Data();

        $this->assertFalse( $data->create_role( 'administrator', 'Admin' )['success'] );
        $this->assertFalse( $data->create_role( '', 'Empty' )['success'] );
        $this->assertTrue( $data->create_role( 'Shop_Manager', 'Shop', array( 'read' => true ) )['success'] );
        $this->assertFalse( $data->create_role( 'shop_manager', 'Again' )['success'] );
        $this->assertTrue( $data->duplicate_role( 'shop_manager', 'Shop 2', 'shop-two' )['success'] );
        $this->assertFalse( $data->duplicate_role( 'missing', 'X', 'x' )['success'] );
        $this->assertFalse( $data->duplicate_role( 'shop_manager', 'X', 'shop-two' )['success'] );
        $this->assertFalse( $data->duplicate_role( 'shop_manager', 'X', 'administrator' )['success'] );

        $this->assertFalse( $data->delete_role( 'missing' )['success'] );
        $this->assertFalse( $data->delete_role( 'administrator' )['success'] );
        $this->assertTrue( $data->delete_role( 'shop-two' )['success'] );
    }

    /**
     * 注册自定义角色、读取角色表、能力更新与重置。
     *
     * @return void
     */
    public function test_custom_role_registration_and_capability_updates(): void {
        $GLOBALS['admin_kit_test_options']['admin_kit_settings'] = array(
            'user_roles' => array(
                'custom_roles' => array(
                    'shop_manager' => array(
		'name' => 'Shop Manager',
		'capabilities' => array(
		'read' => true,
		'edit_posts' => true,
					),
				),
                    'bad'          => 'not-an-array',
                    ''             => array( 'name' => 'Empty' ),
                ),
            ),
        );
        unset( $GLOBALS['admin_kit_settings_cache'] );

        $user_roles = User_Roles::getInstance();
        $user_roles->register_custom_roles();
        $this->assertArrayHasKey( 'shop_manager', $GLOBALS['admin_kit_test_roles'] );

        $user_roles->register_custom_roles();

        $wp_roles            = new stdClass();
        $wp_roles->roles     = array( 'shop_manager' => array( 'name' => 'Shop Manager' ) );
        $GLOBALS['wp_roles'] = $wp_roles;
        $this->assertArrayHasKey( 'shop_manager', $user_roles->get_user_roles() );

        $role               = $GLOBALS['admin_kit_test_roles']['shop_manager'];
        $role->capabilities = array( 'read' => true );
        $this->assertSame( array( 'read' => true ), $user_roles->get_role_capabilities( 'shop_manager' ) );
        $this->assertSame( array(), $user_roles->get_role_capabilities( 'missing' ) );
        $this->assertTrue(
            $user_roles->update_role_capabilities(
                'shop_manager',
                array(
                'edit_posts' => true,
                'read' => false,
                )
            )
        );
        $this->assertFalse( $user_roles->update_role_capabilities( 'missing', array( 'read' => true ) ) );
        add_role( 'editor', 'Editor', array( 'read' => true ) );
        $this->assertTrue( $user_roles->reset_role_capabilities( 'editor' ) );
        $this->assertFalse( $user_roles->reset_role_capabilities( 'missing' ) );
    }
}
