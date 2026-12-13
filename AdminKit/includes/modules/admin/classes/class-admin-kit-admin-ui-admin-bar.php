<?php
/**
 * AdminKit Admin UI — Admin bar customizer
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

require_once __DIR__ . '/class-admin-kit-admin-ui-admin-bar-apply-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-admin-bar-render-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-admin-bar-ajax-tasks.php';
require_once __DIR__ . '/class-admin-kit-admin-ui-scope-tasks.php';

/**
 * Admin bar customizer.
 */
class AdminUi_Admin_Bar {

    use AdminUIAdminBarApplyTasks;
    use AdminUIAdminBarRenderTasks;
    use AdminUIAdminBarAjaxTasks;
    use AdminUIScopeTasks;

    public const OPTION_KEY = 'admin_kit_ui_admin_bar_items';

    /**
     * Singleton instance.
     *
     * @var AdminUi_Admin_Bar|null
     */
    private static $instance = null;

    /**
     * Get singleton instance.
     *
     * @return AdminUi_Admin_Bar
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
        \add_action( 'admin_bar_menu', array( $this, 'apply_items' ), 9999 );
        \add_action( 'wp_ajax_admin_kit_save_ui_admin_bar_items', array( $this, 'ajax_save_items' ) );
    }

    /**
     * Get sanitized items.
     *
     * @return array
     */
    public function get_items(): array {
        $raw = function_exists( '\get_option' ) ? \get_option( self::OPTION_KEY, array() ) : array();

        return $this->sanitize_items( $raw );
    }

    /**
     * Save items.
     *
     * @param mixed $raw Raw items.
     * @return bool
     */
    public function save_items( $raw ): bool {
        if ( ! function_exists( '\update_option' ) ) {
            return false;
        }

        $items = $this->sanitize_items( $raw );
        $saved = \update_option( self::OPTION_KEY, $items );

        return (bool) $saved || \get_option( self::OPTION_KEY, null ) === $items;
    }

    /**
     * Sanitize admin bar items.
     *
     * @param mixed $raw Raw input.
     * @return array
     */
    public function sanitize_items( $raw ): array {
        if ( ! is_array( $raw ) ) {
            return array();
        }

        $clean = array();

        foreach ( $raw as $key => $item ) {
            if ( count( $clean ) >= 200 || ! is_array( $item ) ) {
                continue;
            }

            $id = isset( $item['id'] ) && is_scalar( $item['id'] ) ? $item['id'] : ( is_string( $key ) ? $key : '' );
            $id = $this->normalize_key( $id );
            if ( '' === $id ) {
                continue;
            }

            $parent  = isset( $item['parent'] ) && is_scalar( $item['parent'] ) ? $this->normalize_key( $item['parent'] ) : '';
            $title   = isset( $item['title'] ) && is_scalar( $item['title'] ) ? (string) $item['title'] : '';
            $href    = isset( $item['href'] ) && is_scalar( $item['href'] ) ? (string) $item['href'] : '';
            $group   = isset( $item['group'] ) && is_scalar( $item['group'] ) ? $this->normalize_key( $item['group'] ) : '';
            $context = isset( $item['context'] ) && is_scalar( $item['context'] ) ? (string) $item['context'] : 'all';
            $context = in_array( $context, array( 'all', 'admin', 'front' ), true ) ? $context : 'all';
            $hidden  = ! empty( $item['hidden'] ) ? 1 : 0;
            $new_tab = ! empty( $item['new_tab'] ) ? 1 : 0;
            $order   = isset( $item['order'] ) && is_numeric( $item['order'] ) ? (int) $item['order'] : count( $clean );

            $title = \wp_kses_post( $title );
            $href  = \esc_url_raw( $href );

            if ( '' === $title && '' === $href && ! $hidden ) {
                continue;
            }

            $clean[] = array(
                'id'      => $id,
                'parent'  => $parent,
                'title'   => $title,
                'href'    => $href,
                'group'   => $group,
                'context' => $context,
                'hidden'  => $hidden,
                'new_tab' => $new_tab,
                'order'   => $order,
            );
        }

        \usort(
            $clean,
            static function ( $left, $right ) {
                return $left['order'] <=> $right['order'];
            }
        );

        return $this->limit_node_depth( $clean );
    }

    /**
     * Reject parent links deeper than four levels (root is level 0).
     *
     * @param array $items Sanitized items.
     * @return array
     */
    private function limit_node_depth( array $items ): array {
        $parents = array();
        foreach ( $items as $index => $item ) {
            $parents[ $item['id'] ] = $index;
        }

        foreach ( $items as $index => $item ) {
            $depth  = 0;
            $parent = $item['parent'];
            $seen   = array();

            while ( '' !== $parent && isset( $parents[ $parent ] ) && ! isset( $seen[ $parent ] ) && $depth < 5 ) {
                $seen[ $parent ] = true;
                ++$depth;
                $parent = $items[ $parents[ $parent ] ]['parent'];
            }

            if ( $depth > 3 ) {
                $items[ $index ]['parent'] = '';
            }
        }

        return $items;
    }

    /**
     * Normalize a key-like value.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    private function normalize_key( $value ): string {
        return is_scalar( $value ) ? \sanitize_key( (string) $value ) : '';
    }
}
