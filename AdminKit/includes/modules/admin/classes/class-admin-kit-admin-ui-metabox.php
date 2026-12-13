<?php
/**
 * AdminKit Admin UI — Metabox manager
 *
 * @package AdminKit
 * @version 3.2.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-admin-ui-metabox-apply-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-metabox-discovery-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-metabox-render-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-metabox-ajax-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-scope-tasks.php';

/**
 * Admin UI Metabox manager.
 */
class AdminUi_Metabox {

    use AdminUIMetaboxApplyTasks;
    use AdminUIMetaboxDiscoveryTasks;
    use AdminUIMetaboxRenderTasks;
    use AdminUIMetaboxAjaxTasks;
    use AdminUIScopeTasks;

    public const RULES_OPTION    = 'admin_kit_ui_metabox_rules';
    public const REGISTRY_OPTION = 'admin_kit_ui_metabox_registry';

    /**
     * Singleton instance.
     *
     * @var AdminUi_Metabox|null
     */
    private static $instance = null;

    /**
     * Get singleton instance.
     *
     * @return AdminUi_Metabox
     */
    public static function getInstance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Register hooks.
     */
    private function __construct() {
        \add_action( 'wp_dashboard_setup', array( $this, 'capture_dashboard_registry' ), 998 );
        \add_action( 'wp_dashboard_setup', array( $this, 'apply_dashboard_rules' ), 999 );
        \add_action( 'add_meta_boxes', array( $this, 'capture_post_registry' ), 998, 2 );
        \add_action( 'add_meta_boxes', array( $this, 'apply_post_rules' ), 999, 2 );
        \add_filter( 'get_user_option_closedpostboxes_dashboard', array( $this, 'filter_dashboard_closed' ), 10, 1 );
        \add_action( 'wp_ajax_admin_kit_save_ui_metabox_rules', array( $this, 'ajax_save_rules' ) );

        foreach ( array_keys( $this->get_rules() ) as $scope ) {
            if ( 'dashboard' === $scope ) {
                continue;
            }

            \add_filter(
                'get_user_option_closedpostboxes_' . $scope,
                function ( $closed ) use ( $scope ) {
                    return $this->merge_closed_boxes( $closed, $scope );
                },
                10,
                1
            );
        }
    }

    /**
     * Get sanitized rules.
     *
     * @return array
     */
    public function get_rules(): array {
        $raw = function_exists( '\get_option' ) ? \get_option( self::RULES_OPTION, array() ) : array();

        return $this->sanitize_rules( $raw );
    }

    /**
     * Persist rules.
     *
     * @param mixed $raw Raw rules.
     * @return bool
     */
    public function save_rules( $raw ): bool {
        if ( ! function_exists( '\update_option' ) ) {
            return false;
        }

        $rules = $this->sanitize_rules( $raw );
        $saved = \update_option( self::RULES_OPTION, $rules );

        return (bool) $saved || \get_option( self::RULES_OPTION, null ) === $rules;
    }

    /**
     * Sanitize the full rules map.
     *
     * @param mixed $raw Raw input.
     * @return array
     */
    public function sanitize_rules( $raw ): array {
        if ( ! is_array( $raw ) ) {
            return array();
        }

        $clean = array();
        $count = 0;

        foreach ( $raw as $scope => $boxes ) {
            if ( ! is_scalar( $scope ) || ! is_array( $boxes ) ) {
                continue;
            }

            $scope = \sanitize_key( (string) $scope );
            if ( '' === $scope ) {
                continue;
            }

            foreach ( $boxes as $box_id => $rule ) {
                if ( ! is_scalar( $box_id ) || ! is_array( $rule ) || $count >= 500 ) {
                    continue;
                }

                $box_id = \sanitize_key( (string) $box_id );
                if ( '' === $box_id ) {
                    continue;
                }

                $hidden = ! empty( $rule['hidden'] ) ? 1 : 0;
                $closed = ! empty( $rule['closed'] ) ? 1 : 0;
                $title  = isset( $rule['title'] ) && is_scalar( $rule['title'] ) ? \sanitize_text_field( (string) $rule['title'] ) : '';

                if ( 0 === $hidden && 0 === $closed && '' === $title ) {
                    continue;
                }

                $clean[ $scope ][ $box_id ] = array(
                    'hidden' => $hidden,
                    'title'  => $title,
                    'closed' => $closed,
                );
                ++$count;
            }
        }

        return $clean;
    }

    /**
     * Get the discovery registry.
     *
     * @return array
     */
    public function get_registry(): array {
        $registry = function_exists( '\get_option' ) ? \get_option( self::REGISTRY_OPTION, array() ) : array();

        return is_array( $registry ) ? $registry : array();
    }

    /**
     * Store the discovery registry only when it changed.
     *
     * @param array $registry Registry.
     * @return void
     */
    public function save_registry( array $registry ): void {
        if ( ! function_exists( '\update_option' ) ) {
            return;
        }

        if ( \get_option( self::REGISTRY_OPTION, null ) !== $registry ) {
            \update_option( self::REGISTRY_OPTION, $registry );
        }
    }
}
