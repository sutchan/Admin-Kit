<?php
/**
 * AdminKit Menu Customizer Tree Group Tasks
 *
 * 菜单分组（分隔线 + 成员聚合）逻辑，公开 API 不变。
 * 主类 `Menu_Customizer_Tree` 通过 `use MenuCustomizerTreeGroupTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.3.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Menu customizer tree group tasks.
 */
trait MenuCustomizerTreeGroupTasks {

    /**
     * Apply menu groups to admin menu
     *
     * @param array $menu 参数说明.
     * @param array $menu_groups 参数说明.
     * @return void
     */
    public function apply_menu_groups( array &$menu, array $menu_groups ): void {
        if ( empty( $menu_groups ) || ! is_array( $menu_groups ) ) {
            return;
        }

        foreach ( $menu_groups as $group_id => $group_settings ) {
            if ( ! is_array( $group_settings ) || ! isset( $group_settings['enabled'] ) || ! $group_settings['enabled'] ) {
                continue;
            }

            $group_menu_items = isset( $group_settings['menu_items'] ) && is_array( $group_settings['menu_items'] )
                ? $group_settings['menu_items']
                : array();

            if ( empty( $group_menu_items ) ) {
                continue;
            }

            $group_menu_items = array_map( 'strval', array_filter( $group_menu_items, 'is_scalar' ) );
            $group_id         = (string) $group_id;

            $grouped_items   = array();
            $remaining_items = array();
            $insert_position = 0;
            $first_grouped   = true;

            foreach ( $menu as $menu_item ) {
                $menu_slug = ( isset( $menu_item[2] ) && is_scalar( $menu_item[2] ) ) ? (string) $menu_item[2] : '';

                if ( in_array( $menu_slug, $group_menu_items, true ) ) {
                    if ( $first_grouped ) {
                        $insert_position = count( $remaining_items );
                        $first_grouped   = false;
                    }
                    $grouped_items[] = $menu_item;
                } else {
                    $remaining_items[] = $menu_item;
                }
            }

            if ( ! empty( $grouped_items ) ) {
                $group_slug     = function_exists( '\sanitize_html_class' ) ? \sanitize_html_class( $group_id ) : \preg_replace( '/[^a-z0-9_-]/i', '-', $group_id );
                $group_slug     = '' !== $group_slug ? $group_slug : 'group';
                $separator_item = array(
                    '',
                    'read',
                    'separator-' . $group_slug,
                    '',
                    'admin-kit-menu-group admin-kit-menu-group-' . $group_slug,
                    '',
                    '',
                );

                $new_menu   = array_slice( $remaining_items, 0, $insert_position );
                $new_menu[] = $separator_item;
                $new_menu   = array_merge( $new_menu, $grouped_items, array_slice( $remaining_items, $insert_position ) );
                $menu       = $new_menu;
            }
        }
    }
}
