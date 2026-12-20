<?php
/**
 * AdminKit Admin UI — Admin bar settings panel
 *
 * @package AdminKit
 * @version 3.2.3
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin bar settings panel.
 */
trait AdminUIAdminBarRenderTasks {

    /**
     * Render the panel.
     *
     * @return void
     */
    public function render_panel(): void {
        ?>
        <div class="admin-kit-ui-panel" id="admin-kit-admin-bar-manager">
            <h2><?php echo \esc_html__( 'Admin Toolbar', 'admin-kit' ); ?></h2>
            <p class="description"><?php echo \esc_html__( 'Edit the toolbar shown on the front end and in wp-admin. Rows are read from the current toolbar; use the arrows to reorder, uncheck Hide to keep a node, or add a custom link below.', 'admin-kit' ); ?></p>
            <p><button type="button" class="button" id="admin-kit-admin-bar-refresh"><?php echo \esc_html__( 'Refresh node list', 'admin-kit' ); ?></button></p>
            <table class="widefat striped admin-kit-admin-bar-table" id="admin-kit-admin-bar-table">
                <thead>
                    <tr>
                        <th><?php echo \esc_html__( 'Order', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Node ID', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Title', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Link', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Parent', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Context', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Hide', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'New tab', 'admin-kit' ); ?></th>
                        <th><?php echo \esc_html__( 'Actions', 'admin-kit' ); ?></th>
                    </tr>
                </thead>
                <tbody id="admin-kit-admin-bar-rows"></tbody>
            </table>
            <h3><?php echo \esc_html__( 'Add custom node', 'admin-kit' ); ?></h3>
            <p class="admin-kit-admin-bar-custom">
                <input type="text" id="admin-kit-admin-bar-custom-id" placeholder="<?php echo \esc_attr__( 'Node ID', 'admin-kit' ); ?>" class="regular-text">
                <input type="text" id="admin-kit-admin-bar-custom-title" placeholder="<?php echo \esc_attr__( 'Title', 'admin-kit' ); ?>" class="regular-text">
                <input type="url" id="admin-kit-admin-bar-custom-href" placeholder="https://" class="regular-text">
                <input type="text" id="admin-kit-admin-bar-custom-parent" placeholder="<?php echo \esc_attr__( 'Parent ID (optional)', 'admin-kit' ); ?>" class="regular-text">
                <button type="button" class="button" id="admin-kit-admin-bar-add"><?php echo \esc_html__( 'Add node', 'admin-kit' ); ?></button>
            </p>
            <p>
                <button type="button" class="button button-primary" id="admin-kit-admin-bar-save"><?php echo \esc_html__( 'Save toolbar settings', 'admin-kit' ); ?></button>
                <span class="admin-kit-ui-message" id="admin-kit-admin-bar-message" role="status" aria-live="polite"></span>
            </p>
        </div>
        <?php
    }
}
