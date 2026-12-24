<?php
/**
 * AdminKit-wordpress-stubs-part5.php —— 自动按声明块拆分的 WordPress 函数桩/测试填充（第 2 部分）。
 *
 * @package AdminKit
 * @version 3.3.2
 */

if ( defined( 'ABSPATH' ) ) {
    return;
}

if ( ! class_exists( 'ADMIN_KIT_Errors' ) ) {
    /**
     * ADMIN_KIT_Errors 类。
     */
    class ADMIN_KIT_Errors {
        /**
         * @param mixed $code
         * @param mixed $message
         * @return void
         */
        public function add( $code, $message ) {
        }

        /**
         * @param mixed $code
         * @return mixed
         */
        public function get( $code = '' ) {
            return array();
        }

        /**
         * @param mixed $code
         * @return mixed
         */
        public function has( $code = '' ) {
            return false;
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

if ( ! function_exists( 'wp_strip_all_tags' ) ) {
    /**
     * @param mixed $text
     * @param mixed $remove_breaks
     * @return string
     */
    function wp_strip_all_tags( $text, $remove_breaks = false ) {
        return (string) $text;
    }
}
