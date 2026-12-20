<?php
/**
 * AdminKit Settings Menu Tab — custom items and bulk actions
 *
 * @package AdminKit
 * @version 3.2.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Custom menu item rendering.
 */
trait SettingsMenuTabCustomTasks {

    /**
     * Render custom links, separators and bulk actions.
     *
     * @param array $menu_items Top-level settings.
     * @param array $sub_items Submenu settings.
     * @return void
     */
    public function render_custom_items( array $menu_items, array $sub_items ): void {
        $rows = array();

        foreach ( $menu_items as $slug => $item ) {
            if ( is_string( $slug ) && is_array( $item ) && ! empty( $item['custom'] ) ) {
                $rows[] = array(
				'slug' => $slug,
				'parent' => '',
				'item' => $item,
				);
            }
        }

        foreach ( $sub_items as $parent => $items ) {
            if ( ! is_array( $items ) ) {
                continue;
            }
            foreach ( $items as $slug => $item ) {
                if ( is_string( $slug ) && is_array( $item ) && ! empty( $item['custom'] ) ) {
                    $rows[] = array(
					'slug' => $slug,
					'parent' => (string) $parent,
					'item' => $item,
					);
                }
            }
        }
        ?>
        <div class="admin-kit-menu-custom" id="admin-kit-menu-custom">
            <h3><?php echo \esc_html__( 'Custom links and separators', 'admin-kit' ); ?></h3>
            <p class="description"><?php echo \esc_html__( 'Add a top-level link or submenu link, or insert a separator. Capability defaults to read.', 'admin-kit' ); ?></p>
            <table class="widefat striped" id="admin-kit-menu-custom-table">
                <thead>
                    <tr>
                        <th><?php echo \esc_html__( 'Show', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Slug', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Title', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'URL', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Parent slug', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Separator', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Capability', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Remove', 'admin-kit' ); ?></th>
                    </tr>
                </thead>
                <tbody id="admin-kit-menu-custom-list">
                    <?php foreach ( $rows as $row ) : ?>
                        <?php $item = $row['item']; ?>
                        <tr class="admin-kit-menu-custom-row" data-slug="<?php echo \esc_attr( $row['slug'] ); ?>">
                            <td><input type="checkbox" class="admin-kit-menu-custom-visible" <?php echo \checked( empty( $item['hidden'] ), true, false ); ?>></td>
                            <td><code><?php echo \esc_html( $row['slug'] ); ?></code></td>
                            <td><input type="text" class="regular-text admin-kit-menu-custom-title" value="<?php echo \esc_attr( isset( $item['title'] ) ? $item['title'] : '' ); ?>"></td>
                            <td><input type="url" class="regular-text admin-kit-menu-custom-url" value="<?php echo \esc_attr( isset( $item['url'] ) ? $item['url'] : '' ); ?>"></td>
                            <td><input type="text" class="regular-text admin-kit-menu-custom-parent" value="<?php echo \esc_attr( $row['parent'] ); ?>"></td>
                            <td><input type="checkbox" class="admin-kit-menu-custom-separator" <?php echo \checked( ! empty( $item['separator'] ), true, false ); ?>></td>
                            <td><input type="text" class="regular-text admin-kit-menu-custom-capability" value="<?php echo \esc_attr( isset( $item['capability'] ) ? $item['capability'] : 'read' ); ?>"></td>
                            <td><button type="button" class="button-link admin-kit-menu-custom-remove">×</button></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p>
                <input type="text" id="admin-kit-menu-custom-new-slug" placeholder="<?php echo \esc_attr__( 'Slug', 'admin-kit' ); ?>" class="regular-text">
                <input type="text" id="admin-kit-menu-custom-new-title" placeholder="<?php echo \esc_attr__( 'Title', 'admin-kit' ); ?>" class="regular-text">
                <input type="url" id="admin-kit-menu-custom-new-url" placeholder="https://" class="regular-text">
                <input type="text" id="admin-kit-menu-custom-new-parent" placeholder="<?php echo \esc_attr__( 'Parent slug (optional)', 'admin-kit' ); ?>" class="regular-text">
                <label><input type="checkbox" id="admin-kit-menu-custom-new-separator"> <?php echo \esc_html__( 'Separator', 'admin-kit' ); ?></label>
                <button type="button" class="button" id="admin-kit-menu-custom-add"><?php echo \esc_html__( 'Add custom item', 'admin-kit' ); ?></button>
            </p>
            <p>
                <button type="button" class="button" id="admin-kit-menu-hide-all"><?php echo \esc_html__( 'Hide all visible items', 'admin-kit' ); ?></button>
                <span class="description"><?php echo \esc_html__( 'Hides every unprotected menu and submenu, then saves. Use Reset to restore.', 'admin-kit' ); ?></span>
            </p>
        </div>
        <template id="admin-kit-menu-custom-template">
            <tr class="admin-kit-menu-custom-row">
                <td><input type="checkbox" class="admin-kit-menu-custom-visible" checked></td>
                <td><code class="admin-kit-menu-custom-slug-text"></code></td>
                <td><input type="text" class="regular-text admin-kit-menu-custom-title"></td>
                <td><input type="url" class="regular-text admin-kit-menu-custom-url"></td>
                <td><input type="text" class="regular-text admin-kit-menu-custom-parent"></td>
                <td><input type="checkbox" class="admin-kit-menu-custom-separator"></td>
                <td><input type="text" class="regular-text admin-kit-menu-custom-capability" value="read"></td>
                <td><button type="button" class="button-link admin-kit-menu-custom-remove">×</button></td>
            </tr>
        </template>
        <?php
    }
}
