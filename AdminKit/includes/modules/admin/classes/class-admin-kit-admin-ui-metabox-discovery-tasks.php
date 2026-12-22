<?php
/**
 * AdminKit Admin UI — Metabox discovery tasks
 *
 * @package AdminKit
 * @version 3.2.5
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Metabox discovery tasks.
 */
trait AdminUIMetaboxDiscoveryTasks {

    /**
     * Capture dashboard widgets for the settings UI.
     *
     * @return void
     */
    public function capture_dashboard_registry(): void {
        $required_capability = function_exists( '\admin_kit_get_settings_capability' ) ? \admin_kit_get_settings_capability() : 'manage_options';
        if ( \function_exists( 'current_user_can' ) && ! \current_user_can( $required_capability ) ) {
            return;
        }

        global $wp_meta_boxes;
        if ( ! isset( $wp_meta_boxes['dashboard'] ) || ! is_array( $wp_meta_boxes['dashboard'] ) ) {
            return;
        }

        $items = $this->collect_boxes( $wp_meta_boxes['dashboard'], array( 'normal', 'advanced', 'side', 'column3', 'column4' ) );
        if ( empty( $items ) ) {
            return;
        }

        $registry              = $this->get_registry();
        $registry['dashboard'] = $items;
        $this->save_registry( $registry );
    }

    /**
     * Capture post editor metaboxes for the settings UI.
     *
     * @param string        $post_type Post type.
     * @param \WP_Post|null $post Post object.
     * @return void
     */
    public function capture_post_registry( $post_type, $post = null ): void {
        unset( $post );

        $required_capability = function_exists( '\admin_kit_get_settings_capability' ) ? \admin_kit_get_settings_capability() : 'manage_options';
        if ( \function_exists( 'current_user_can' ) && ! \current_user_can( $required_capability ) ) {
            return;
        }

        $post_type = \sanitize_key( (string) $post_type );
        if ( '' === $post_type ) {
            return;
        }

        global $wp_meta_boxes;
        if ( ! isset( $wp_meta_boxes[ $post_type ] ) || ! is_array( $wp_meta_boxes[ $post_type ] ) ) {
            return;
        }

        $items = $this->collect_boxes( $wp_meta_boxes[ $post_type ], array( 'normal', 'advanced', 'side' ) );
        if ( empty( $items ) ) {
            return;
        }

        $registry                             = $this->get_registry();
        $registry['post_types']               = isset( $registry['post_types'] ) && is_array( $registry['post_types'] ) ? $registry['post_types'] : array();
        $registry['post_types'][ $post_type ] = $items;
        $this->save_registry( $registry );
    }

    /**
     * Collect boxes from a meta box map.
     *
     * @param array $page_boxes Page boxes.
     * @param array $contexts Contexts.
     * @return array
     */
    private function collect_boxes( array $page_boxes, array $contexts ): array {
        $items = array();

        foreach ( $contexts as $context ) {
            if ( empty( $page_boxes[ $context ] ) || ! is_array( $page_boxes[ $context ] ) ) {
                continue;
            }

            foreach ( $page_boxes[ $context ] as $priority_boxes ) {
                if ( ! is_array( $priority_boxes ) ) {
                    continue;
                }

                foreach ( $priority_boxes as $box_id => $box ) {
                    $box_id = $this->normalize_box_id( $box_id );
                    if ( '' === $box_id || ! is_array( $box ) ) {
                        continue;
                    }

                    $items[ $box_id ] = array(
                        'title'   => $this->normalize_box_title( $box ),
                        'context' => $context,
                    );
                }
            }
        }

        return $items;
    }
}
