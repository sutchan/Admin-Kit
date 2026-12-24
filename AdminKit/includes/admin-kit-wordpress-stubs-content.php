<?php
/**
 * AdminKit-wordpress-stubs-part5.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 1 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! function_exists( 'wp_delete_attachment' ) ) {
    /**
     * @param mixed $post_id
     * @param mixed $force_delete
     * @return mixed
     */
    function wp_delete_attachment( $post_id, $force_delete = false ) {
        return false;
    }
}
if ( ! function_exists( 'wp_delete_post' ) ) {
    /**
     * @param mixed $post_id
     * @param mixed $force_delete
     * @return mixed
     */
    function wp_delete_post( $post_id, $force_delete = false ) {
        return false;
    }
}
if ( ! function_exists( 'wp_send_json_error' ) ) {
    /**
     * @param mixed $response
     * @param mixed $status_code
     * @return void
     */
    function wp_send_json_error( $response = null, $status_code = null ) {
    }
}
if ( ! function_exists( 'wp_send_json_success' ) ) {
    /**
     * @param mixed $response
     * @return void
     */
    function wp_send_json_success( $response = null ) {
    }
}
if ( ! function_exists( 'wp_count_posts' ) ) {
    /**
     * @param mixed $type
     * @param mixed $perm
     * @return mixed
     */
    function wp_count_posts( $type = 'post', $perm = '' ) {
        return (object) array();
    }
}
if ( ! function_exists( 'wp_count_comments' ) ) {
    /**
     * @return mixed
     */
    function wp_count_comments() {
        return (object) array();
    }
}
if ( ! function_exists( 'count_users' ) ) {
    /**
     * @param mixed $strategy
     * @return mixed
     */
    function count_users( $strategy = 'time' ) {
        return array();
    }
}
if ( ! function_exists( 'get_plugins' ) ) {
    /**
     * @param mixed $plugin_folder
     * @return mixed
     */
    function get_plugins( $plugin_folder = '' ) {
        return array();
    }
}
if ( ! function_exists( 'wp_get_themes' ) ) {
    /**
     * @param mixed $args
     * @return mixed
     */
    function wp_get_themes( $args = array() ) {
        return array();
    }
}
if ( ! function_exists( 'wp_get_theme' ) ) {
    /**
     * @param mixed $stylesheet
     * @param mixed $theme_root
     * @return mixed
     */
    function wp_get_theme( $stylesheet = null, $theme_root = null ) {
        return (object) array();
    }
}
if ( ! class_exists( 'WP_Roles' ) ) {
    /**
     * WP_Roles 类。
     */
    class WP_Roles {
        /**
         * @param mixed $role
         * @return mixed
         */
        public function get_role( $role ) {
            return false;
        }
    }
}
if ( ! class_exists( 'WP_Theme' ) ) {
    /**
     * WP_Theme 类。
     */
    class WP_Theme {
        /**
         * @return mixed
         */
        public function parent() {
            return null;
        }

        /**
         * @param mixed $header
         * @return mixed
         */
        public function get( $header ) {
            return '';
        }
    }
}
