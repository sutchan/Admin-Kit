<?php
/**
 * 两步验证资料页、保存、登录校验覆盖率测试。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Admin\Classes\Login_TwoFactor;
use AdminKit\Modules\Admin\Classes\Login_TOTP;

/**
 * 两步验证覆盖率测试。
 */
class CoverageTwoFactorTest extends TestCase {

    /**
     * 每个用例重置请求、用户与会话夹具。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_user_meta']   = array();
        $GLOBALS['admin_kit_test_users']       = array();
        $GLOBALS['admin_kit_test_options']     = array();
        $GLOBALS['admin_kit_test_transients']  = array();
        $GLOBALS['admin_kit_test_nonce_valid'] = true;
        $GLOBALS['admin_kit_test_can']         = true;
        $GLOBALS['admin_kit_test_user_id']     = 5;
        $_POST                                 = array();
        $_REQUEST                              = array();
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
        $GLOBALS['admin_kit_test_user_id'] = 1;
        $_POST                             = array();
        $_REQUEST                          = array();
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
     * 计算当前有效 TOTP。
     *
     * @param string $secret 密钥.
     * @return string
     */
    private function code( string $secret ): string {
        $totp = new Login_TOTP();
        return $totp->generate_otp( $secret, (int) floor( time() / 30 ) );
    }

    /**
     * 资料页本人启用/停用、管理员重置与无权限分支。
     *
     * @return void
     */
    public function test_profile_section_all_branches(): void {
        $two_factor = new Login_TwoFactor();
        $secret     = $two_factor->create_random_secret();
        update_user_meta( 5, 'admin_kit_two_factor_secret', $secret );
        update_user_meta( 5, 'admin_kit_two_factor_enabled', 1 );
        $GLOBALS['admin_kit_test_users'][5] = (object) array(
		'ID' => 5,
		'user_email' => 'owner@example.test',
		);

        $html = $this->capture(
            static function () use ( $two_factor ) {
				$two_factor->render_profile_section( (object) array( 'ID' => 5 ) );
			}
        );
        $this->assertStringContainsString( 'admin_kit_two_factor_disable', $html );
        $this->assertStringContainsString( 'Unused recovery codes', $html );

        update_user_meta( 5, 'admin_kit_two_factor_enabled', 0 );
        $html = $this->capture(
            static function () use ( $two_factor ) {
				$two_factor->render_profile_section( (object) array( 'ID' => 5 ) );
			}
        );
        $this->assertStringContainsString( 'admin_kit_two_factor_enable', $html );
        $this->assertStringContainsString( $secret, $html );
        $this->assertStringContainsString( 'otpauth://', $html );

        $GLOBALS['admin_kit_test_user_id'] = 5;
        update_user_meta( 6, 'admin_kit_two_factor_enabled', 1 );
        $html = $this->capture(
            static function () use ( $two_factor ) {
				$two_factor->render_profile_section( (object) array( 'ID' => 6 ) );
			}
        );
        $this->assertStringContainsString( 'admin_kit_two_factor_reset', $html );

        $GLOBALS['admin_kit_test_can'] = false;
        $this->assertSame(
            '',
            $this->capture(
                static function () use ( $two_factor ) {
					$two_factor->render_profile_section( (object) array( 'ID' => 5 ) );
				}
            )
        );
        $two_factor->render_profile_section( 'not-an-object' );
    }

    /**
     * 保存资料：启用、停用、重生成、管理员重置与守卫分支。
     *
     * @return void
     */
    public function test_save_profile_all_branches(): void {
        $two_factor = new Login_TwoFactor();
        $_POST      = array();
        $two_factor->save_profile_settings( 5 );

        $_POST['admin_kit_two_factor_profile_nonce'] = 'test-nonce';
        $GLOBALS['admin_kit_test_nonce_valid']       = false;
        $two_factor->save_profile_settings( 5 );

        $GLOBALS['admin_kit_test_nonce_valid'] = true;
        $_POST['admin_kit_two_factor_enable']  = '1';
        $two_factor->save_profile_settings( 5 );
        $secret = $two_factor->get_two_factor_secret( 5 );
        $this->assertNotSame( '', $secret );

        $_POST['admin_kit_two_factor_code'] = $this->code( $secret );
        $two_factor->save_profile_settings( 5 );
        $this->assertSame( 1, (int) get_user_meta( 5, 'admin_kit_two_factor_enabled', true ) );

        $_POST['admin_kit_two_factor_disable'] = '1';
        $_POST['admin_kit_two_factor_code']    = $this->code( $secret );
        $two_factor->save_profile_settings( 5 );
        $this->assertSame( 0, (int) get_user_meta( 5, 'admin_kit_two_factor_enabled', true ) );

        $_POST = array(
            'admin_kit_two_factor_profile_nonce' => 'test-nonce',
            'admin_kit_two_factor_regenerate'    => '1',
            'admin_kit_two_factor_code'          => $this->code( $secret ),
        );
        $two_factor->save_profile_settings( 5 );
        $this->assertGreaterThan( 0, $two_factor->get_recovery_code_count( 5 ) );

        $GLOBALS['admin_kit_test_user_id'] = 9;
        $_POST                             = array(
		'admin_kit_two_factor_profile_nonce' => 'test-nonce',
		'admin_kit_two_factor_reset' => '1',
		);
        // 破坏性操作：缺少显式确认参数时不得重置他人 2FA。
        $two_factor->save_profile_settings( 5 );
        $this->assertNotSame( '', $two_factor->get_two_factor_secret( 5 ) );

        // 附带确认参数后才执行重置。
        $_POST['admin_kit_two_factor_confirm'] = '1';
        $two_factor->save_profile_settings( 5 );
        $this->assertSame( '', $two_factor->get_two_factor_secret( 5 ) );

        $GLOBALS['admin_kit_test_can'] = false;
        $two_factor->save_profile_settings( 5 );
    }

    /**
     * 登录表单与校验：非活动、缺字段、错误 nonce、身份不符、无限流、无密钥、错误码、成功。
     *
     * @return void
     */
    public function test_login_form_and_auth_branches(): void {
        $two_factor = new Login_TwoFactor();
        $this->assertSame( '', $this->capture( array( $two_factor, 'render_two_factor_form' ) ) );
        $_REQUEST = array(
		'admin_kit_two_factor' => '1',
		'admin_kit_user_id' => '5',
		);
        $this->assertStringContainsString( 'admin_kit_user_id', $this->capture( array( $two_factor, 'render_two_factor_form' ) ) );

        $user = (object) array( 'ID' => 5 );
        $this->assertSame( $user, $two_factor->check_two_factor_auth( $user, 'p' ) );

        $secret = $two_factor->create_random_secret();
        update_user_meta( 5, 'admin_kit_two_factor_secret', $secret );
        update_user_meta( 5, 'admin_kit_two_factor_enabled', 1 );
        $this->assertInstanceOf( WP_Error::class, $two_factor->check_two_factor_auth( $user, 'p' ) );

        $_POST['admin_kit_two_factor_code'] = '123456';
        $this->assertInstanceOf( WP_Error::class, $two_factor->check_two_factor_auth( $user, 'p' ) );

        $_POST                                 = array(
		'admin_kit_two_factor_code' => '123456',
		'admin_kit_user_id' => '5',
		'admin_kit_nonce' => 'n',
		);
        $GLOBALS['admin_kit_test_nonce_valid'] = false;
        $this->assertSame( 'invalid_nonce', $two_factor->check_two_factor_auth( $user, 'p' )->get_error_code() );

        $GLOBALS['admin_kit_test_nonce_valid'] = true;
        $this->assertSame( 'invalid_credentials', $two_factor->check_two_factor_auth( (object) array( 'ID' => 6 ), 'p' )->get_error_code() );

        update_user_meta( 5, 'admin_kit_two_factor_secret', '' );
        $this->assertSame( $user, $two_factor->check_two_factor_auth( $user, 'p' ) );

        update_user_meta( 5, 'admin_kit_two_factor_secret', $secret );
        set_transient( 'admin_kit_2fa_attempts_' . md5( '5|' . admin_kit_get_client_ip() ), 5, 900 );
        $this->assertSame( 'too_many_2fa_attempts', $two_factor->check_two_factor_auth( $user, 'p' )->get_error_code() );

        delete_transient( 'admin_kit_2fa_attempts_' . md5( '5|' . admin_kit_get_client_ip() ) );
        $_POST['admin_kit_two_factor_code'] = '000000';
        $this->assertSame( 'invalid_code', $two_factor->check_two_factor_auth( $user, 'p' )->get_error_code() );

        $_POST['admin_kit_two_factor_code'] = $this->code( $secret );
        $this->assertSame( $user, $two_factor->check_two_factor_auth( $user, 'p' ) );
    }
}
