<?php
/**
 * AdminKit Cache Database Tasks
 *
 * 承载数据库（options 表）缓存后端的读写删清逻辑，从 Cache 主类抽取。
 * 过期回收与批量删除由 CacheDatabaseCleanupTasks 承担。
 *
 * @package AdminKit
 * @version  3.3.2
 * @author Tanox
 * @since 1.9.14
 */

namespace AdminKit\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-cache-database-cleanup-tasks.php';

/**
 * 数据库缓存后端任务（trait）。
 */
trait CacheDatabaseTasks {

    use CacheDatabaseCleanupTasks;

    /**
     * Get database cache
     *
     * @param string $key Cache key.
     * @param mixed  $default Default value if cache not found.
     * @return mixed
     */
    private function get_database_cache( string $key, $default = null ) {
        if ( ! function_exists( 'get_option' ) ) {
            return $default;
        }

        $cache_key = 'admin_kit_cache_' . $key;
        $cache     = \get_option( $cache_key, false );

        if ( $cache !== false ) {
            // Check if cache has expired / malformed
            if ( ! is_array( $cache ) || ! isset( $cache['value'] ) || ( isset( $cache['expiration'] ) && $cache['expiration'] < \time() ) ) {
                \delete_option( $cache_key );
                return $default;
            }

            return $cache['value'];
        }

        return $default;
    }

    /**
     * Set database cache
     *
     * @param string $key Cache key.
     * @param mixed  $value Cache value.
     * @param int    $expiration Expiration time in seconds.
     * @return bool
     */
    private function set_database_cache( string $key, $value, int $expiration ): bool {
        if ( ! function_exists( 'update_option' ) ) {
            return false;
        }

        $cache_key = 'admin_kit_cache_' . $key;
        $cache     = array(
            'value' => $value,
            'expiration' => \time() + $expiration,
            'created_at' => \time(),
        );

        return \update_option( $cache_key, $cache, false );
    }

    /**
     * Delete database cache
     *
     * @param string $key Cache key.
     * @return bool
     */
    private function delete_database_cache( string $key ): bool {
        if ( ! function_exists( 'delete_option' ) ) {
            return false;
        }

        $cache_key = 'admin_kit_cache_' . $key;
        return \delete_option( $cache_key );
    }

    /**
     * Clear database cache
     *
     * @return bool
     */
    private function clear_database_cache(): bool {
        if ( ! function_exists( 'delete_option' ) ) {
            return false;
        }

        // 分批查询并删除，避免一次无界扫描
        global $wpdb;
        if ( ! isset( $wpdb ) || ! is_object( $wpdb ) || ! method_exists( $wpdb, 'get_col' ) ) {
            return true;
        }

        $like  = $wpdb->esc_like( 'admin_kit_cache_' ) . '%';
        $guard = 0;

        do {
            ++$guard;

            $cache_keys = $wpdb->get_col( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理
                $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s LIMIT 500", $like )
            );
            $cache_keys = is_array( $cache_keys ) ? $cache_keys : array();

            if ( empty( $cache_keys ) ) {
                break;
            }

            // 每批一次 DELETE ... IN (...)：把 O(条数) 次数据库往返降为 O(条数/500)（VERIFY-008）。
            if ( $this->delete_cache_option_names( $cache_keys ) <= 0 ) {
                // 删除失败（只读数据库/权限异常）时立即退出，避免无限循环。
                break;
            }
        } while ( count( $cache_keys ) === 500 && $guard < self::CACHE_CLEANUP_BATCH_LIMIT );

        return true;
    }
}
