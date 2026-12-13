<?php
/**
 * 覆盖率测试用 WordPress 函数填充（第 3 部分）。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'wp_login_url' ) ) {    /**
                                                 * 返回登录地址。
                                                 *
                                                 * @param string $redirect 跳转地址.
                                                 * @return string
                                                 */
    function wp_login_url( $redirect = '' ) {
        return 'https://example.test/wp-login.php' . ( '' !== $redirect ? '?redirect_to=' . rawurlencode( $redirect ) : '' );
    }
}

if ( ! function_exists( 'get_userdata' ) ) {
    /**
     * 返回用户对象。
     *
     * @param int $user_id 用户 ID.
     * @return object|false
     */
    function get_userdata( $user_id ) {
        if ( empty( $GLOBALS['admin_kit_test_users'][ (int) $user_id ] ) ) {
            return false;
        }
        return $GLOBALS['admin_kit_test_users'][ (int) $user_id ];
    }
}

if ( ! function_exists( 'get_bloginfo' ) ) {
    /**
     * 返回站点信息。
     *
     * @param string $show 字段.
     * @return string
     */
    function get_bloginfo( $show = '' ) {
        return 'Admin Kit Test';
    }
}

if ( ! function_exists( 'wp_die' ) ) {
    /**
     * 终止请求；测试环境抛出异常以便断言。
     *
     * @param string $message 消息.
     * @param string $title 标题.
     * @param array  $args 参数.
     * @return void
     * @throws RuntimeException 始终抛出.
     */
    function wp_die( $message = '', $title = '', $args = array() ) {
        throw new RuntimeException( is_string( $message ) ? $message : 'wp_die' ); // phpcs:ignore WordPress.Security.EscapeOutput.ExceptionNotEscaped -- 测试填充透传消息，不面向浏览器输出
    }
}

if ( ! function_exists( 'is_admin' ) ) {
    /**
     * 是否处于后台。
     *
     * @return bool
     */
    function is_admin() {
        return ! empty( $GLOBALS['admin_kit_test_is_admin'] );
    }
}

if ( ! class_exists( 'WP_Admin_Bar' ) ) {
    /**
     * 测试用后台工具栏。
     */
    class WP_Admin_Bar {

        /**
         * 已移除节点。
         *
         * @var array
         */
        public $removed = array();

        /**
         * 当前节点。
         *
         * @var array
         */
        public $nodes = array();

        /**
         * 添加/替换节点。
         *
         * @param array|object $node 节点.
         * @return void
         */
        public function add_node( $node ) {
            $node = (object) $node;
            if ( empty( $node->id ) ) {
                return;
            }
            $this->nodes[ $node->id ] = $node;
        }

        /**
         * 获取节点。
         *
         * @param string $id 节点 ID.
         * @return object|null
         */
        public function get_node( $id ) {
            return isset( $this->nodes[ $id ] ) ? $this->nodes[ $id ] : null;
        }

        /**
         * 获取全部节点。
         *
         * @return array
         */
        public function get_nodes() {
            return $this->nodes;
        }

        /**
         * 移除节点。
         *
         * @param string $id 节点 ID.
         * @return void
         */
        public function remove_node( $id ) {
            $this->removed[] = $id;
            unset( $this->nodes[ $id ] );
        }
    }
}
