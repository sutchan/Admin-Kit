<?php
/**
 * AdminKit Admin UI — Admin bar apply tasks
 *
 * @package AdminKit
 * @version 3.2.4
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin bar apply tasks.
 */
trait AdminUIAdminBarApplyTasks {

    /**
     * Apply configured nodes to the admin bar.
     *
     * @return void
     */
    public function apply_items(): void {
        global $wp_admin_bar;

        if ( ! $this->applies_to_current_user() || ! is_object( $wp_admin_bar ) ) {
            return;
        }

        $items = $this->get_items();
        if ( empty( $items ) ) {
            return;
        }

        $is_admin_screen = \function_exists( 'is_admin' ) && \is_admin();

        foreach ( $items as $index => $item ) {
            if ( 'admin' === $item['context'] && ! $is_admin_screen ) {
                unset( $items[ $index ] );
                continue;
            }
            if ( 'front' === $item['context'] && $is_admin_screen ) {
                unset( $items[ $index ] );
            }
        }
        $items = array_values( $items );

        foreach ( $items as $item ) {
            if ( ! empty( $item['hidden'] ) ) {
                $wp_admin_bar->remove_node( $item['id'] );
            }
        }

        foreach ( $items as $item ) {
            if ( ! empty( $item['hidden'] ) ) {
                continue;
            }

            $existing = method_exists( $wp_admin_bar, 'get_node' ) ? $wp_admin_bar->get_node( $item['id'] ) : null;
            if ( ! $existing && '' === $item['title'] && '' === $item['href'] ) {
                continue;
            }

            $args = array( 'id' => $item['id'] );
            if ( '' !== $item['parent'] ) {
                $args['parent'] = $item['parent'];
            }
            if ( '' !== $item['title'] ) {
                $args['title'] = $item['title'];
            }
            if ( '' !== $item['href'] ) {
                $args['href'] = $item['href'];
            }
            if ( '' !== $item['group'] ) {
                $args['group'] = $item['group'];
            }
            if ( ! empty( $item['new_tab'] ) ) {
                $args['meta'] = array(
				'target' => '_blank',
				'rel' => 'noopener noreferrer',
				);
            }

            $wp_admin_bar->add_node( $args );
        }

        $this->reorder_nodes( $wp_admin_bar, $items );
    }

    /**
     * Rebuild node insertion order.
     *
     * @param object $wp_admin_bar Admin bar.
     * @param array  $items Items.
     * @return void
     */
    private function reorder_nodes( $wp_admin_bar, array $items ): void {
        if ( ! method_exists( $wp_admin_bar, 'get_nodes' ) ) {
            return;
        }

        $nodes = $wp_admin_bar->get_nodes();
        if ( ! is_array( $nodes ) || empty( $nodes ) ) {
            return;
        }

        $desired = array();
        foreach ( $items as $item ) {
            if ( empty( $item['hidden'] ) && isset( $nodes[ $item['id'] ] ) ) {
                $desired[] = $item['id'];
            }
        }
        if ( empty( $desired ) ) {
            return;
        }

        $ordered  = array();
        $visiting = array();
        $visit    = function ( $id ) use ( &$visit, &$ordered, &$visiting, $nodes ) {
            if ( isset( $ordered[ $id ] ) || isset( $visiting[ $id ] ) ) {
                return;
            }

            $visiting[ $id ] = true;
            $parent          = isset( $nodes[ $id ]->parent ) ? (string) $nodes[ $id ]->parent : '';
            if ( '' !== $parent && isset( $nodes[ $parent ] ) ) {
                $visit( $parent );
            }
            $ordered[ $id ] = true;
        };

        foreach ( $desired as $id ) {
            $visit( $id );
        }
        foreach ( array_keys( $nodes ) as $id ) {
            $visit( $id );
        }

        $snapshot = array();
        foreach ( array_keys( $ordered ) as $id ) {
            if ( 'root' !== $id && isset( $nodes[ $id ] ) ) {
                $snapshot[ $id ] = get_object_vars( $nodes[ $id ] );
            }
        }

        foreach ( array_keys( $snapshot ) as $id ) {
            $wp_admin_bar->remove_node( $id );
        }
        foreach ( $snapshot as $node ) {
            $wp_admin_bar->add_node( $node );
        }
    }
}
