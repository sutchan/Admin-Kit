<?php
/**
 * AdminKit Menu Customizer AJAX Tasks
 *
 * 菜单定制器的 AJAX 处理与 nonce/权限校验，公开 API 不变。
 * 主类 `Menu_Customizer` 通过 `use MenuCustomizerAjaxTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use AdminKit\AJAX\Response;
use AdminKit\Modules\Utilities\Classes\Helpers;
use AdminKit\Modules\Utilities\Classes\ADMIN_KIT_Errors;

/**
 * Menu customizer AJAX tasks
 */
trait MenuCustomizerAjaxTasks {

    /**
     * Verify AJAX nonce and user capability.
     *
     * @return bool
     */
    private function verify_ajax_request(): bool {
        $nonce = isset( $_POST['_wpnonce'] ) ? \sanitize_text_field( \wp_unslash( $_POST['_wpnonce'] ) ) : '';

        if ( ! function_exists( '\wp_verify_nonce' ) || '' === $nonce || ! \wp_verify_nonce( $nonce, 'admin_kit_ajax_nonce' ) ) {
            Response::error( ADMIN_KIT_Errors::ERROR_AUTH, \__( 'Invalid nonce', 'admin-kit' ) );
            return false;
        }

        $required_capability = function_exists( '\admin_kit_get_settings_capability' ) ? \admin_kit_get_settings_capability() : 'manage_options';
        if ( ! function_exists( '\current_user_can' ) || ! \current_user_can( $required_capability ) ) {
            Response::error( ADMIN_KIT_Errors::ERROR_PERMISSION, \__( 'Insufficient permissions', 'admin-kit' ) );
            return false;
        }

        return true;
    }

    /**
     * 校验破坏性操作的显式二次确认参数。
     *
     * 前端须在用户确认弹窗后附带 admin_kit_confirm=1；缺失时拒绝执行，
     * 避免绕过 UI 直接构造 AJAX 请求触发重置 / 导入覆盖。
     *
     * @return bool
     */
    private function verify_destructive_confirmation(): bool {
        // 调用方已先执行 verify_ajax_request() 校验 nonce 与 capability。
        $confirm = isset( $_POST['admin_kit_confirm'] ) ? \sanitize_text_field( \wp_unslash( $_POST['admin_kit_confirm'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce 已在调用方 verify_ajax_request() 校验

        if ( '1' !== $confirm ) {
            Response::error( ADMIN_KIT_Errors::ERROR_AJAX, \__( 'Confirmation required; the operation was not performed.', 'admin-kit' ) );
            return false;
        }

        return true;
    }

    /**
     * AJAX handler: save menu customizer settings.
     *
     * @return void
     */
    public function ajax_save_settings(): void {
        if ( ! $this->verify_ajax_request() ) {
            return;
        }

        $settings = isset( $_POST['settings'] ) ? \wp_unslash( $_POST['settings'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
        if ( ! is_array( $settings ) ) {
            $settings = array();
        }
        $settings = Helpers::getInstance()->sanitize_settings( $settings );

        if ( $this->options->save_settings( $settings ) ) {
            Response::success( array(), \__( 'Menu customizer settings saved successfully', 'admin-kit' ) );
            return;
        }

        Response::error( ADMIN_KIT_Errors::ERROR_AJAX, \__( 'Failed to save menu customizer settings', 'admin-kit' ) );
    }

    /**
     * AJAX handler: reset menu customizer settings.
     *
     * @return void
     */
    public function ajax_reset_settings(): void {
        if ( ! $this->verify_ajax_request() || ! $this->verify_destructive_confirmation() ) {
            return;
        }

        if ( $this->options->reset_settings() ) {
            Response::success( array(), \__( 'Menu customizer settings reset to default', 'admin-kit' ) );
            return;
        }

        Response::error( ADMIN_KIT_Errors::ERROR_AJAX, \__( 'Failed to reset menu customizer settings', 'admin-kit' ) );
    }

    /**
     * AJAX handler: export menu customizer settings.
     *
     * @return void
     */
    public function ajax_export_settings(): void {
        if ( ! $this->verify_ajax_request() ) {
            return;
        }

        Response::success( $this->render->export_settings() );
    }

    /**
     * AJAX handler: import menu customizer settings.
     *
     * @return void
     */
    public function ajax_import_settings(): void {
        if ( ! $this->verify_ajax_request() || ! $this->verify_destructive_confirmation() ) {
            return;
        }

        $import_data = isset( $_POST['import_data'] ) ? \wp_unslash( $_POST['import_data'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 该分支为非写操作或上游已校验 nonce 与 capability；写路径在提交处理器中校验
        if ( is_string( $import_data ) ) {
            $decoded     = function_exists( '\json_decode' ) ? \json_decode( $import_data, true ) : null;
            $import_data = is_array( $decoded ) ? $decoded : array();
        }
        if ( ! is_array( $import_data ) ) {
            $import_data = array();
        }
        $import_data = Helpers::getInstance()->sanitize_settings( $import_data );

        if ( $this->render->import_settings( $import_data ) ) {
            Response::success( array(), \__( 'Menu customizer settings imported successfully', 'admin-kit' ) );
            return;
        }

        Response::error( ADMIN_KIT_Errors::ERROR_AJAX, \__( 'Failed to import menu customizer settings', 'admin-kit' ) );
    }
}
