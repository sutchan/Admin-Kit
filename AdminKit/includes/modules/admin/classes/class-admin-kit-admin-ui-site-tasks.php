<?php
/**
 * AdminKit Admin UI — front-end head tasks
 *
 * 前台 head 精简：仅移除 WordPress 核心默认输出，关闭时零副作用。
 *
 * @package AdminKit
 * @version 3.2.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.2
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin UI front-end tasks.
 */
trait AdminUISiteTasks {

    /**
     * Remove selected default WordPress head links.
     *
     * Runs at wp_head priority 1 so the core callbacks (priority 2/3/10)
     * can still be detached before they print anything.
     *
     * @return void
     */
    public function remove_head_links(): void {
        $settings = $this->get_ui_settings();

        if ( ! empty( $settings['hide_feed_links'] ) ) {
            \remove_action( 'wp_head', 'feed_links', 2 );
        }
        if ( ! empty( $settings['hide_feed_links_extra'] ) ) {
            \remove_action( 'wp_head', 'feed_links_extra', 3 );
        }
        if ( ! empty( $settings['hide_wlwmanifest_link'] ) ) {
            \remove_action( 'wp_head', 'wlwmanifest_link' );
        }
        if ( ! empty( $settings['hide_rsd_link'] ) ) {
            \remove_action( 'wp_head', 'rsd_link' );
        }
    }
}
