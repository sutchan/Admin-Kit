<?php
/**
 * AdminKit Settings Menu Tab Support Tasks
 *
 * 承载菜单管理 Tab 的受保护 slug 与语义化 DOM ID 生成逻辑。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.1.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.1
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Settings menu tab support tasks.
 */
trait SettingsMenuTabSupportTasks {

    /**
     * 受保护菜单 slug。
     *
     * @return array{menu:array,submenu:array}
     */
    private function get_protected_slugs(): array {
        $tree = '\AdminKit\Modules\Admin\Classes\Menu_Customizer_Tree';

        return array(
            'menu'    => class_exists( $tree ) ? $tree::PROTECTED_MENU_SLUGS : array( 'options-general.php' ),
            'submenu' => class_exists( $tree ) ? $tree::PROTECTED_SUBMENU_SLUGS : array( 'admin-kit' ),
        );
    }

    /**
     * 生成稳定的语义化 DOM ID。
     *
     * @param string $prefix 前缀.
     * @param string $slug 菜单 slug.
     * @param int    $index 序号，避免重复 slug 冲突.
     * @return string
     */
    private function dom_id( string $prefix, string $slug, int $index ): string {
        // 菜单 slug 常包含点号（edit-comments.php），sanitize_html_class() 会直接删除点号，
        // 导致 ID 变成 edit-commentsphp 这类难读值；这里统一替换为连字符。
        $clean = \preg_replace( '/[^a-z0-9_-]+/i', '-', $slug );
        $clean = strtolower( trim( (string) $clean, '-' ) );

        if ( '' === $clean ) {
            $clean = 'item';
        }

        return $prefix . '-' . $clean . '-' . $index;
    }
}
