<?php
/**
 * AdminKit Menu Customizer Tree Advanced Tasks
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

/**
 * Advanced menu tree tasks.
 */
trait MenuCustomizerTreeAdvancedTasks {

    /**
     * Move submenu rows to another parent.
     *
     * @param array $submenu Submenu map.
     * @param array $moves Child slug => target parent slug.
     * @return void
     */
    public function apply_submenu_moves( array &$submenu, array $moves ): void {
        foreach ( $moves as $child_slug => $target_parent ) {
            if ( ! is_scalar( $child_slug ) || ! is_scalar( $target_parent ) ) {
                continue;
            }

            $child_slug    = (string) $child_slug;
            $target_parent = (string) $target_parent;

            if ( '' === $child_slug || '' === $target_parent || $child_slug === $target_parent || ! isset( $submenu[ $target_parent ] ) ) {
                continue;
            }

            foreach ( $submenu as $parent_slug => $items ) {
                if ( ! is_array( $items ) || $parent_slug === $target_parent ) {
                    continue;
                }

                foreach ( $items as $index => $item ) {
                    if ( ! isset( $item[2] ) || (string) $item[2] !== $child_slug ) {
                        continue;
                    }

                    unset( $submenu[ $parent_slug ][ $index ] );
                    $submenu[ $parent_slug ]     = array_values( $submenu[ $parent_slug ] );
                    $submenu[ $target_parent ][] = $item;
                    break 2;
                }
            }
        }
    }

    /**
     * Add custom top-level items and custom submenu items.
     *
     * @param array $menu Menu.
     * @param array $submenu Submenu.
     * @param array $menu_items Top-level settings.
     * @param array $submenu_items Submenu settings.
     * @return void
     */
    public function add_custom_items( array &$menu, array &$submenu, array $menu_items, array $submenu_items ): void {
        foreach ( $menu_items as $slug => $item ) {
            if ( ! is_string( $slug ) || ! is_array( $item ) || empty( $item['custom'] ) || ! empty( $item['hidden'] ) ) {
                continue;
            }

            $slug = $this->sanitize_custom_slug( $slug );
            if ( '' === $slug ) {
                continue;
            }

            $position = isset( $item['position'] ) && is_numeric( $item['position'] ) ? (int) $item['position'] : -1;
            $new_item = $this->build_custom_menu_item( $slug, $item );
            if ( null === $new_item ) {
                continue;
            }

            if ( $position >= 0 && $position <= count( $menu ) ) {
                array_splice( $menu, $position, 0, array( $new_item ) );
            } else {
                $menu[] = $new_item;
            }
        }

        foreach ( $submenu_items as $parent_slug => $items ) {
            $parent_slug = (string) $parent_slug;
            if ( ! isset( $submenu[ $parent_slug ] ) || ! is_array( $submenu[ $parent_slug ] ) || ! is_array( $items ) ) {
                continue;
            }

            foreach ( $items as $slug => $item ) {
                if ( ! is_string( $slug ) || ! is_array( $item ) || empty( $item['custom'] ) || ! empty( $item['hidden'] ) ) {
                    continue;
                }

                $slug = $this->sanitize_custom_slug( $slug );
                if ( '' === $slug ) {
                    continue;
                }

                $title = isset( $item['title'] ) && is_scalar( $item['title'] ) && '' !== (string) $item['title'] ? $this->sanitize_menu_title( (string) $item['title'] ) : $slug;
                $url   = isset( $item['url'] ) && is_scalar( $item['url'] ) ? $this->sanitize_menu_url( (string) $item['url'] ) : '';
                $cap   = isset( $item['capability'] ) && is_scalar( $item['capability'] ) && '' !== (string) $item['capability'] ? \sanitize_key( (string) $item['capability'] ) : 'read';

                if ( '' !== $url ) {
                    $submenu[ $parent_slug ][] = array( $title, $cap, $slug, $url );
                }
            }
        }
    }

    /**
     * Build a custom top-level row.
     *
     * @param string $slug Slug.
     * @param array  $item Settings.
     * @return array|null
     */
    private function build_custom_menu_item( string $slug, array $item ) {
        if ( ! empty( $item['separator'] ) ) {
            return array( '', 'read', 'separator-' . $slug, '', 'wp-menu-separator admin-kit-custom-separator', '', '' );
        }

        $title = isset( $item['title'] ) && is_scalar( $item['title'] ) && '' !== (string) $item['title'] ? $this->sanitize_menu_title( (string) $item['title'] ) : $slug;
        $url   = isset( $item['url'] ) && is_scalar( $item['url'] ) ? $this->sanitize_menu_url( (string) $item['url'] ) : '';
        $cap   = isset( $item['capability'] ) && is_scalar( $item['capability'] ) && '' !== (string) $item['capability'] ? \sanitize_key( (string) $item['capability'] ) : 'read';
        $icon  = isset( $item['icon'] ) && is_scalar( $item['icon'] ) ? (string) $item['icon'] : 'dashicons-admin-links';

        if ( '' === $url ) {
            return null;
        }

        $icon = false !== strpos( $icon, '/' ) ? \esc_url_raw( $icon ) : \sanitize_html_class( $icon );

        return array( $title, $cap, $slug, $url, 'menu-top admin-kit-custom-menu', 'admin-kit-custom-' . $slug, $icon );
    }

    /**
     * Sanitize custom slug.
     *
     * @param string $slug Raw slug.
     * @return string
     */
    private function sanitize_custom_slug( string $slug ): string {
        $slug = \sanitize_key( $slug );
        if ( '' === $slug ) {
            return '';
        }

        return 0 === strpos( $slug, 'admin-kit-custom-' ) ? $slug : 'admin-kit-custom-' . $slug;
    }

    /**
     * Sanitize menu title.
     *
     * @param string $title Raw title.
     * @return string
     */
    private function sanitize_menu_title( string $title ): string {
        return \wp_kses_post( $title );
    }

    /**
     * Sanitize menu URL.
     *
     * @param string $url Raw URL.
     * @return string
     */
    private function sanitize_menu_url( string $url ): string {
        return \esc_url_raw( $url );
    }
}
