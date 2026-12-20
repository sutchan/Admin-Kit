<?php
/**
 * AdminKit Admin UI — wp-admin tasks
 *
 * 后台外观、外观菜单、文章编辑页、登录页 CSS 的过滤器/动作实现。
 *
 * @package AdminKit
 * @version 3.2.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.2
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin UI admin-side tasks.
 */
trait AdminUIAdminTasks {

    /**
     * Enqueue an optional admin stylesheet.
     *
     * @return void
     */
    public function enqueue_admin_stylesheet(): void {
        $settings = $this->get_ui_settings();
        $url      = isset( $settings['admin_css_url'] ) ? \esc_url( (string) $settings['admin_css_url'] ) : '';

        if ( '' === $url || ! $this->applies_to_current_user() ) {
            return;
        }

        \wp_enqueue_style( 'admin-kit-ui', $url, array(), \defined( 'ADMIN_KIT_VERSION' ) ? ADMIN_KIT_VERSION : '3.1.1' );
    }

    /**
     * Print static admin CSS for hide toggles.
     *
     * @return void
     */
    public function render_admin_head_assets(): void {
        if ( ! $this->applies_to_current_user() ) {
            return;
        }

        $settings = $this->get_ui_settings();
        $css      = '';

        if ( ! empty( $settings['hide_update_notices'] ) ) {
            $css .= '#update-nag,.update-nag{display:none!important;}';
        }
        if ( ! empty( $settings['hide_screen_options'] ) ) {
            $css .= '#screen-options-link-wrap{display:none!important;}';
        }
        if ( ! empty( $settings['hide_help_tab'] ) ) {
            $css .= '#contextual-help-link-wrap{display:none!important;}';
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="admin-kit-ui-css">' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 静态 CSS.
    }

    /**
     * Remove contextual help tabs when enabled.
     *
     * @return void
     */
    public function remove_help_tabs(): void {
        $settings = $this->get_ui_settings();
        if ( empty( $settings['hide_help_tab'] ) || ! $this->applies_to_current_user() ) {
            return;
        }

        if ( \function_exists( 'get_current_screen' ) ) {
            $screen = \get_current_screen();
            if ( $screen && \method_exists( $screen, 'remove_help_tabs' ) ) {
                $screen->remove_help_tabs();
            }
        }
    }

    /**
     * Hide the Screen Options button.
     *
     * @param bool $show Current value.
     * @return bool
     */
    public function filter_screen_options( $show ) {
        $settings = $this->get_ui_settings();
        if ( empty( $settings['hide_screen_options'] ) || ! $this->applies_to_current_user() ) {
            return $show;
        }

        return false;
    }

    /**
     * Replace the admin footer text.
     *
     * @param string $text Default footer text.
     * @return string
     */
    public function filter_footer_text( $text ) {
        $settings = $this->get_ui_settings();
        $custom   = isset( $settings['admin_footer_text'] ) ? trim( (string) $settings['admin_footer_text'] ) : '';

        if ( '' === $custom || ! $this->applies_to_current_user() ) {
            return $text;
        }

        return \wp_kses_post( $custom );
    }

    /**
     * Remove the WordPress suffix from admin titles.
     *
     * @param string $title Admin page title.
     * @return string
     */
    public function filter_admin_title( $title ) {
        $settings = $this->get_ui_settings();
        if ( empty( $settings['remove_admin_title_wp'] ) || ! $this->applies_to_current_user() ) {
            return $title;
        }

        return str_replace( array( ' &#8212; WordPress', ' - WordPress' ), '', $title );
    }

    /**
     * Hide the "create menu" and "delete menu" entries on Appearance → Menus.
     *
     * @return void
     */
    public function render_nav_menu_styles(): void {
        if ( ! $this->applies_to_current_user() ) {
            return;
        }

        $settings = $this->get_ui_settings();
        $css      = '';

        if ( ! empty( $settings['hide_appearance_new_menu'] ) ) {
            $css .= '.wrap>.manage-menus .add-new-menu-action,.locations-row-links .locations-add-menu-link{display:none!important;}';
        }
        if ( ! empty( $settings['hide_appearance_delete_menu'] ) ) {
            $css .= '.major-publishing-actions .delete-action{display:none!important;}';
        }

        if ( '' === $css ) {
            return;
        }

        echo '<style id="admin-kit-nav-menu-css">' . $css . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 静态 CSS.
    }

    /**
     * Hide the "Change Permalinks" button in the post editor.
     *
     * @param string $html Permalink HTML.
     * @return string
     */
    public function filter_permalink_html( $html ) {
        $settings = $this->get_ui_settings();
        if ( empty( $settings['hide_permalink_button'] ) || ! $this->applies_to_current_user() ) {
            return $html;
        }

        $cleaned = preg_replace( '/<span id="change-permalinks">.*?<\/span>/s', '', (string) $html );

        return is_string( $cleaned ) ? $cleaned : $html;
    }
}
