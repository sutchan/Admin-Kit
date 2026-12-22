<?php
/**
 * AdminKit Admin UI — Admin bar AJAX tasks
 *
 * @package AdminKit
 * @version 3.3.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use AdminKit\AJAX\Response;
use AdminKit\Modules\Utilities\Classes\ADMIN_KIT_Errors;

/**
 * Admin bar AJAX tasks.
 */
trait AdminUIAdminBarAjaxTasks {

    /**
     * AJAX handler: save admin bar items.
     *
     * @return void
     */
    public function ajax_save_items(): void {
        $nonce = isset( $_POST['_wpnonce'] ) ? \sanitize_text_field( \wp_unslash( $_POST['_wpnonce'] ) ) : '';
        if ( ! \wp_verify_nonce( $nonce, 'admin_kit_ajax_nonce' ) ) {
            Response::error( ADMIN_KIT_Errors::ERROR_AUTH, \__( 'Invalid nonce', 'admin-kit' ) );
            return;
        }

        $required_capability = function_exists( '\admin_kit_get_settings_capability' ) ? \admin_kit_get_settings_capability() : 'manage_options';
        if ( ! \current_user_can( $required_capability ) ) {
            Response::error( ADMIN_KIT_Errors::ERROR_PERMISSION, \__( 'Insufficient permissions', 'admin-kit' ) );
            return;
        }

        $items = isset( $_POST['items'] ) ? \wp_unslash( $_POST['items'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce/capability checked above.
        if ( is_string( $items ) ) {
            $decoded = json_decode( $items, true );
            $items   = is_array( $decoded ) ? $decoded : array();
        }

        if ( $this->save_items( $items ) ) {
            Response::success( array(), \__( 'Admin bar settings saved.', 'admin-kit' ) );
            return;
        }

        Response::error( ADMIN_KIT_Errors::ERROR_AJAX, \__( 'Failed to save admin bar settings.', 'admin-kit' ) );
    }
}
