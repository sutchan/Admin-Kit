<?php
/**
 * AdminKit Admin UI — Metabox AJAX tasks
 *
 * @package AdminKit
 * @version 3.3.2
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
 * Metabox AJAX tasks.
 */
trait AdminUIMetaboxAjaxTasks {

    /**
     * AJAX handler: save metabox rules.
     *
     * @return void
     */
    public function ajax_save_rules(): void {
        if ( ! Response::verify_request() ) {
            return;
        }

        $rules = isset( $_POST['rules'] ) ? \wp_unslash( $_POST['rules'] ) : array(); // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce/capability checked above.
        if ( is_string( $rules ) ) {
            $decoded = json_decode( $rules, true );
            $rules   = is_array( $decoded ) ? $decoded : array();
        }

        if ( $this->save_rules( $rules ) ) {
            Response::success( array(), \__( 'Metabox settings saved.', 'admin-kit' ) );
            return;
        }

        Response::error( ADMIN_KIT_Errors::ERROR_AJAX, \__( 'Failed to save metabox settings.', 'admin-kit' ) );
    }
}
