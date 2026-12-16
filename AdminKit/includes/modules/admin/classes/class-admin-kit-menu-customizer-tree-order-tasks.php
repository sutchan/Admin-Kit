<?php
/**
 * AdminKit Menu Customizer Tree Order Tasks
 *
 * 后台菜单排序与分组逻辑，公开 API 不变。
 * 主类 `Menu_Customizer_Tree` 通过 `use MenuCustomizerTreeOrderTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.2.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.7.15
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Menu customizer tree order tasks
 */
trait MenuCustomizerTreeOrderTasks {

    /**
     * 让 WordPress 核心按已保存顺序排序真实后台菜单
     *
     * `wp-admin/includes/menu.php` 在 `admin_menu` 之后会依据
     * `custom_menu_order` / `menu_order` 过滤器重新 `usort`，
     * 仅对 `$menu` 数组排序会被核心覆盖，因此必须同时接管过滤器。
     *
     * @param array $menu_order 已保存的菜单顺序.
     * @return void
     */
    private function register_core_menu_order( array $menu_order ): void {
        if ( ! function_exists( '\add_filter' ) ) {
            return;
        }

        $normalized = array();
        foreach ( array_values( $menu_order ) as $slug ) {
            if ( is_scalar( $slug ) && '' !== (string) $slug ) {
                $normalized[] = (string) $slug;
            }
        }

        if ( empty( $normalized ) ) {
            return;
        }

        $this->saved_menu_order = $normalized;

        \add_filter( 'custom_menu_order', '__return_true' );
        \add_filter( 'menu_order', array( $this, 'filter_core_menu_order' ) );
    }

    /**
     * 将已保存顺序合并进核心菜单顺序
     *
     * 已保存项优先，未列出的菜单保持核心默认相对顺序排在后面。
     *
     * @param array $menu_order 核心传入的菜单顺序.
     * @return array
     */
    public function filter_core_menu_order( $menu_order ): array {
        $current = is_array( $menu_order ) ? $menu_order : array();
        $merged  = $this->saved_menu_order;

        foreach ( $current as $slug ) {
            if ( is_scalar( $slug ) && ! in_array( (string) $slug, $merged, true ) ) {
                $merged[] = (string) $slug;
            }
        }

        return array_values( array_unique( $merged ) );
    }

    /**
     * Apply menu order to admin menu
     *
     * @param array $menu 参数说明.
     * @param array $menu_order 参数说明.
     * @return void
     */
    public function apply_menu_order( array &$menu, array $menu_order ): void {
        if ( empty( $menu ) || empty( $menu_order ) ) {
            return;
        }

        // 非法/嵌套值不能进入 array_flip，否则会触发数组键类型警告。
        $normalized_order = array();
        foreach ( array_values( $menu_order ) as $order_slug ) {
            if ( is_scalar( $order_slug ) && '' !== (string) $order_slug ) {
                $normalized_order[] = (string) $order_slug;
            }
        }

        if ( empty( $normalized_order ) ) {
            return;
        }

        $order_index = array_flip( $normalized_order );
        $base_rank   = count( $order_index );
        $last_rank   = 0;

        foreach ( $menu as $index => $menu_item ) {
            $slug         = ( isset( $menu_item[2] ) && is_scalar( $menu_item[2] ) ) ? (string) $menu_item[2] : '';
            $is_separator = ( '' === $slug || 0 === strpos( $slug, 'separator' ) );

            if ( $is_separator ) {
                // 分隔符跟随前一个菜单项，避免排序后被推到菜单末尾
                $rank = $last_rank;
            } elseif ( isset( $order_index[ $slug ] ) ) {
                $rank      = (int) $order_index[ $slug ];
                $last_rank = $rank;
            } else {
                $rank      = $base_rank + (int) $index;
                $last_rank = $rank;
            }

            // 使用独立排序键，避免覆盖 WordPress 菜单项 hookname（索引 5）。
            $menu[ $index ]['_admin_kit_order'] = $rank;
            $menu[ $index ]['_admin_kit_index'] = (int) $index;
        }

        \usort(
            $menu,
            static function ( $left, $right ) {
                $left_position  = isset( $left['_admin_kit_order'] ) ? (int) $left['_admin_kit_order'] : PHP_INT_MAX;
                $right_position = isset( $right['_admin_kit_order'] ) ? (int) $right['_admin_kit_order'] : PHP_INT_MAX;

                if ( $left_position === $right_position ) {
                    $left_index  = isset( $left['_admin_kit_index'] ) ? (int) $left['_admin_kit_index'] : PHP_INT_MAX;
                    $right_index = isset( $right['_admin_kit_index'] ) ? (int) $right['_admin_kit_index'] : PHP_INT_MAX;

                    return $left_index <=> $right_index;
                }

                return $left_position <=> $right_position;
            }
        );

        // 排序完成后移除内部键，保持 WordPress 菜单项原始结构。
        foreach ( $menu as &$sorted_item ) {
            unset( $sorted_item['_admin_kit_order'], $sorted_item['_admin_kit_index'] );
        }
        unset( $sorted_item );
    }
}
