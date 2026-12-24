<?php
/**
 * AdminKit-wordpress-stubs-data.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! class_exists( 'WP_Admin_Bar' ) ) {
    /**
     * WP_Admin_Bar 类。
     */
    class WP_Admin_Bar {
        /**
         * @param mixed $id
         * @return void
         */
        public function remove_node( $id ) {
        }

        /**
         * @param mixed $id
         * @return mixed
         */
        public function get_node( $id ) {
            return null;
        }

        /**
         * @param mixed $node
         * @return void
         */
        public function add_node( $node ) {
        }

        /**
         * @return mixed
         */
        public function get_nodes() {
            return array();
        }
    }
}
if ( ! class_exists( 'WP_Error' ) ) {
    /**
     * WP_Error 类。
     */
    class WP_Error {
        /**
         * @param mixed $code
         * @param mixed $message
         * @param mixed $data
         * @return void
         */
        public function __construct( $code = '', $message = '', $data = '' ) {
        }

        /**
         * @return mixed
         */
        public function get_error_code() {
            return '';
        }

        /**
         * @param mixed $code
         * @return mixed
         */
        public function get_error_message( $code = '' ) {
            return '';
        }

        /**
         * @param mixed $code
         * @return mixed
         */
        public function get_error_messages( $code = '' ) {
            return array();
        }
    }
}
if ( ! class_exists( 'wpdb' ) ) {
    /**
     * Wpdb 类。
     */
    class wpdb {
        /**
         * @var mixed
         */
        public $db_version;

        /**
         * @return mixed
         */
        public function db_version() {
            return '';
        }

        /**
         * @param mixed $query
         * @return mixed
         */
        public function query( $query ) {
            return false;
        }

        /**
         * @param mixed $query
         * @param mixed $output
         * @return mixed
         */
        public function get_results( $query, $output = OBJECT ) {
            return array();
        }

        /**
         * @param mixed $query
         * @param mixed $output
         * @param mixed $y
         * @return mixed
         */
        public function get_row( $query, $output = OBJECT, $y = 0 ) {
            return null;
        }

        /**
         * @param mixed $query
         * @param mixed $x
         * @return mixed
         */
        public function get_col( $query, $x = 0 ) {
            return array();
        }

        /**
         * @param mixed $query
         * @param mixed $x
         * @param mixed $y
         * @return mixed
         */
        public function get_var( $query, $x = 0, $y = 0 ) {
            return null;
        }

        /**
         * @param mixed $query
         * @param mixed ...$args 参数说明.
         * @return mixed
         */
        public function prepare( $query, ...$args ) {
            return $query;
        }
    }
}
