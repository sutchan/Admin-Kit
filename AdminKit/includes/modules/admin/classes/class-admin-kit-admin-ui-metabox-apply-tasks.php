<?php
/**
 * AdminKit Admin UI — Metabox apply tasks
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

/**
 * Metabox apply tasks.
 */
trait AdminUIMetaboxApplyTasks {

    /**
     * Apply dashboard rules.
     *
     * @return void
     */
    public function apply_dashboard_rules(): void {
        if ( ! $this->applies_to_current_user() ) {
            return;
        }

        $rules = $this->get_rules();
        $scope = isset( $rules['dashboard'] ) && is_array( $rules['dashboard'] ) ? $rules['dashboard'] : array();
        if ( empty( $scope ) ) {
            return;
        }

        global $wp_meta_boxes;
        if ( ! isset( $wp_meta_boxes['dashboard'] ) || ! is_array( $wp_meta_boxes['dashboard'] ) ) {
            return;
        }

        foreach ( array( 'normal', 'advanced', 'side', 'column3', 'column4' ) as $context ) {
            if ( empty( $wp_meta_boxes['dashboard'][ $context ] ) || ! is_array( $wp_meta_boxes['dashboard'][ $context ] ) ) {
                continue;
            }

            foreach ( $wp_meta_boxes['dashboard'][ $context ] as $priority => $boxes ) {
                if ( ! is_array( $boxes ) ) {
                    continue;
                }

                foreach ( $boxes as $raw_box_id => $box ) {
                    $box_id = $this->normalize_box_id( $raw_box_id );
                    if ( '' === $box_id || ! isset( $scope[ $box_id ] ) ) {
                        continue;
                    }

                    if ( ! empty( $scope[ $box_id ]['hidden'] ) ) {
                        unset( $wp_meta_boxes['dashboard'][ $context ][ $priority ][ $raw_box_id ] );
                    } elseif ( ! empty( $scope[ $box_id ]['title'] ) && is_array( $box ) ) {
                        $wp_meta_boxes['dashboard'][ $context ][ $priority ][ $box_id ]['title'] = $scope[ $box_id ]['title']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 按规则改写已注册 Metabox 标题
                    }
                }
            }
        }
    }

    /**
     * Apply post editor rules.
     *
     * @param string        $post_type Post type.
     * @param \WP_Post|null $post Post object.
     * @return void
     */
    public function apply_post_rules( $post_type, $post = null ): void {
        unset( $post );

        if ( ! $this->applies_to_current_user() ) {
            return;
        }

        $post_type = \sanitize_key( (string) $post_type );
        $rules     = $this->get_rules();
        $scope     = isset( $rules[ $post_type ] ) && is_array( $rules[ $post_type ] ) ? $rules[ $post_type ] : array();
        if ( '' === $post_type || empty( $scope ) ) {
            return;
        }

        global $wp_meta_boxes;
        if ( ! isset( $wp_meta_boxes[ $post_type ] ) || ! is_array( $wp_meta_boxes[ $post_type ] ) ) {
            return;
        }

        foreach ( array( 'normal', 'advanced', 'side' ) as $context ) {
            if ( empty( $wp_meta_boxes[ $post_type ][ $context ] ) || ! is_array( $wp_meta_boxes[ $post_type ][ $context ] ) ) {
                continue;
            }

            foreach ( $wp_meta_boxes[ $post_type ][ $context ] as $priority => $boxes ) {
                if ( ! is_array( $boxes ) ) {
                    continue;
                }

                foreach ( $boxes as $raw_box_id => $box ) {
                    $box_id = $this->normalize_box_id( $raw_box_id );
                    if ( '' === $box_id || ! isset( $scope[ $box_id ] ) ) {
                        continue;
                    }

                    if ( ! empty( $scope[ $box_id ]['hidden'] ) ) {
                        unset( $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $raw_box_id ] );
                    } elseif ( ! empty( $scope[ $box_id ]['title'] ) && is_array( $box ) ) {
                        $wp_meta_boxes[ $post_type ][ $context ][ $priority ][ $box_id ]['title'] = $scope[ $box_id ]['title']; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- 按规则改写已注册 Metabox 标题
                    }
                }
            }
        }
    }

    /**
     * Merge default-closed boxes for the dashboard.
     *
     * @param mixed $closed Closed option value.
     * @return mixed
     */
    public function filter_dashboard_closed( $closed ) {
        return $this->merge_closed_boxes( $closed, 'dashboard' );
    }

    /**
     * Merge default-closed boxes for a scope.
     *
     * @param mixed  $closed Closed option value.
     * @param string $scope Scope.
     * @return mixed
     */
    public function merge_closed_boxes( $closed, string $scope ) {
        if ( ! $this->applies_to_current_user() ) {
            return $closed;
        }

        $rules       = $this->get_rules();
        $scope_rules = isset( $rules[ $scope ] ) && is_array( $rules[ $scope ] ) ? $rules[ $scope ] : array();
        $closed_ids  = array();

        foreach ( $scope_rules as $box_id => $rule ) {
            if ( ! empty( $rule['closed'] ) ) {
                $closed_ids[] = (string) $box_id;
            }
        }

        if ( empty( $closed_ids ) ) {
            return $closed;
        }

        $is_array = is_array( $closed );
        $current  = $is_array ? $closed : explode( ',', (string) $closed );
        $current  = array_filter( array_map( 'trim', $current ), 'strlen' );
        $merged   = array_values( array_unique( array_merge( $current, $closed_ids ) ) );

        return $is_array ? $merged : implode( ',', $merged );
    }

    /**
     * Normalize a metabox id.
     *
     * @param mixed $box_id Raw id.
     * @return string
     */
    private function normalize_box_id( $box_id ): string {
        return is_scalar( $box_id ) ? \sanitize_key( (string) $box_id ) : '';
    }

    /**
     * Normalize a metabox title.
     *
     * @param array $box Box definition.
     * @return string
     */
    private function normalize_box_title( array $box ): string {
        $title = isset( $box['title'] ) && is_scalar( $box['title'] ) ? (string) $box['title'] : '';

        return trim( wp_strip_all_tags( $title ) );
    }
}
