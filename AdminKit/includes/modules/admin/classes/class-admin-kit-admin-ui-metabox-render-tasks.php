<?php
/**
 * AdminKit Admin UI — Metabox settings panel
 *
 * @package AdminKit
 * @version 3.3.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Metabox settings panel renderer.
 */
trait AdminUIMetaboxRenderTasks {

    /**
     * Render the panel.
     *
     * @return void
     */
    public function render_panel(): void {
        $rules    = $this->get_rules();
        $registry = $this->get_registry();
        $scopes   = array( 'dashboard' => \__( 'Dashboard', 'admin-kit' ) );

        if ( ! empty( $registry['post_types'] ) && is_array( $registry['post_types'] ) ) {
            foreach ( array_keys( $registry['post_types'] ) as $post_type ) {
                $scopes[ (string) $post_type ] = (string) $post_type;
            }
        }

        foreach ( array_keys( $rules ) as $scope ) {
            if ( ! isset( $scopes[ $scope ] ) ) {
                $scopes[ $scope ] = (string) $scope;
            }
        }
        ?>
        <div class="admin-kit-ui-panel" id="admin-kit-metabox-manager">
            <h2><?php echo \esc_html__( 'Metabox Manager', 'admin-kit' ); ?></h2>
            <p class="description"><?php echo \esc_html__( 'Hide, rename or collapse dashboard widgets and post editor boxes. Open the Dashboard or a post editor once so the plugin can discover available boxes.', 'admin-kit' ); ?></p>

            <?php foreach ( $scopes as $scope => $label ) : ?>
                <?php
                $items = array();
                if ( 'dashboard' === $scope && ! empty( $registry['dashboard'] ) && is_array( $registry['dashboard'] ) ) {
                    $items = $registry['dashboard'];
                } elseif ( ! empty( $registry['post_types'][ $scope ] ) && is_array( $registry['post_types'][ $scope ] ) ) {
                    $items = $registry['post_types'][ $scope ];
                }

                $scope_rules = isset( $rules[ $scope ] ) && is_array( $rules[ $scope ] ) ? $rules[ $scope ] : array();
                foreach ( array_keys( $scope_rules ) as $box_id ) {
                    if ( ! isset( $items[ $box_id ] ) ) {
                        $items[ $box_id ] = array(
						'title' => $box_id,
						'context' => '',
						);
                    }
                }

                if ( empty( $items ) ) {
                    continue;
                }
                ?>
                <h3><?php echo \esc_html( $label ); ?></h3>
                <table class="widefat striped admin-kit-metabox-table" data-scope="<?php echo \esc_attr( (string) $scope ); ?>" id="admin-kit-metabox-table-<?php echo \esc_attr( (string) $scope ); ?>">
                    <thead>
                        <tr>
                            <th><?php echo \esc_html__( 'Box ID', 'admin-kit' ); ?></th>
                            <th><?php echo \esc_html__( 'Title', 'admin-kit' ); ?></th>
                            <th><?php echo \esc_html__( 'Hide', 'admin-kit' ); ?></th>
                            <th><?php echo \esc_html__( 'Collapse', 'admin-kit' ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $items as $box_id => $item ) : ?>
                            <?php
                            $box_id  = (string) $box_id;
                            $rule    = isset( $scope_rules[ $box_id ] ) && is_array( $scope_rules[ $box_id ] ) ? $scope_rules[ $box_id ] : array();
                            $title   = isset( $rule['title'] ) && '' !== (string) $rule['title'] ? (string) $rule['title'] : ( isset( $item['title'] ) ? (string) $item['title'] : '' );
                            $context = isset( $item['context'] ) ? (string) $item['context'] : '';
                            ?>
                            <tr class="admin-kit-metabox-row" data-box-id="<?php echo \esc_attr( $box_id ); ?>" data-context="<?php echo \esc_attr( $context ); ?>">
                                <td><code><?php echo \esc_html( $box_id ); ?></code></td>
                                <td><input type="text" class="regular-text admin-kit-metabox-title" value="<?php echo \esc_attr( $title ); ?>"></td>
                                <td><input type="checkbox" class="admin-kit-metabox-hidden" <?php echo \checked( ! empty( $rule['hidden'] ), true, false ); ?>></td>
                                <td><input type="checkbox" class="admin-kit-metabox-closed" <?php echo \checked( ! empty( $rule['closed'] ), true, false ); ?>></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endforeach; ?>

            <p class="admin-kit-metabox-manual">
                <label for="admin-kit-metabox-manual-scope"><?php echo \esc_html__( 'Add a rule manually:', 'admin-kit' ); ?></label>
                <select id="admin-kit-metabox-manual-scope">
                    <?php foreach ( $scopes as $scope => $label ) : ?>
                        <option value="<?php echo \esc_attr( (string) $scope ); ?>"><?php echo \esc_html( $label ); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" id="admin-kit-metabox-manual-id" class="regular-text">
                <button type="button" class="button" id="admin-kit-metabox-add-rule"><?php echo \esc_html__( 'Add rule', 'admin-kit' ); ?></button>
            </p>

            <p>
                <button type="button" class="button button-primary" id="admin-kit-metabox-save"><?php echo \esc_html__( 'Save Metabox settings', 'admin-kit' ); ?></button>
                <span class="admin-kit-ui-message" id="admin-kit-metabox-message" role="status" aria-live="polite"></span>
            </p>
        </div>
        <?php
    }
}
