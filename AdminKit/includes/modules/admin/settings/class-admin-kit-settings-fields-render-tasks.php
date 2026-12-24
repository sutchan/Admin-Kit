<?php
/**
 * AdminKit Settings Fields Render Tasks
 *
 * 承载 Settings_Fields 对各字段类型渲染器的代理方法，从主类抽取。
 *
 * @package AdminKit\Modules\Admin\Settings
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.18
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 设置字段渲染代理（trait）。
 */
trait SettingsFieldsRenderTasks {

    /**
     * @param mixed $args
     * @return void
     */
    public function render_text_field( $args ) {
        $this->renderers->render_text_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_textarea_field( $args ) {
        $this->renderers->render_textarea_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_checkbox_field( $args ) {
        $this->renderers->render_checkbox_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_radio_field( $args ) {
        $this->renderers->render_radio_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_select_field( $args ) {
        $this->renderers->render_select_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_number_field( $args ) {
        $this->renderers->render_number_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_color_field( $args ) {
        $this->renderers->render_color_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_date_field( $args ) {
        $this->renderers->render_date_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_email_field( $args ) {
        $this->renderers->render_email_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_url_field( $args ) {
        $this->renderers->render_url_field( $args ); }

    /**
     * @param mixed $args
     * @return void
     */
    public function render_password_field( $args ) {
        $this->renderers->render_password_field( $args ); }
}
