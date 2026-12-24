<?php
/**
 * AdminKit Cache Database Cleanup Tasks
 *
 * 承载数据库缓存的过期回收与批量删除逻辑，从 CacheDatabaseTasks 抽取。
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

/**
 * 数据库缓存清理任务（trait）。
 */
trait CacheDatabaseCleanupTasks {

    /**
     * 清理过期的数据库缓存条目
     *
     * @return int 删除条目数
     */
    private function clean_expired_database_cache(): int {
        global $wpdb;
        if ( ! isset( $wpdb ) || ! is_object( $wpdb ) || ! method_exists( $wpdb, 'get_results' ) ) {
            return 0;
        }

        $like    = $wpdb->esc_like( 'admin_kit_cache_' ) . '%';
        $removed = 0;
        $last_id = 0;
        $guard   = 0;

        do {
            ++$guard;

            // 按 option_id 游标翻页，保证一次扫描覆盖整个前缀范围（不重复读取同一批）。
            $rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 使用 $wpdb->prepare，缓存由上层生命周期管理
                $wpdb->prepare( "SELECT option_id, option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s AND option_id > %d ORDER BY option_id ASC LIMIT 500", $like, $last_id )
            );
            $rows = is_array( $rows ) ? $rows : array();

            if ( empty( $rows ) ) {
                break;
            }

            $expired = array();
            foreach ( $rows as $row ) {
                $value   = function_exists( 'maybe_unserialize' ) ? \maybe_unserialize( $row->option_value ) : $row->option_value;
                $last_id = (int) $row->option_id;

                if ( is_array( $value ) && isset( $value['expiration'] ) && $value['expiration'] < \time() ) {
                    $expired[] = $row->option_name;
                }
            }

            if ( ! empty( $expired ) ) {
                $removed += $this->delete_cache_option_names( $expired );
            }
        } while ( count( $rows ) === 500 && $guard < self::CACHE_CLEANUP_BATCH_LIMIT );

        return $removed;
    }

    /**
     * 按名称批量删除数据库缓存条目（一次 DELETE ... IN，替代逐条 delete_option）
     *
     * @param array<int,string> $names Option names.
     * @return int 删除条数
     */
    private function delete_cache_option_names( array $names ): int {
        global $wpdb;
        if ( empty( $names ) || ! isset( $wpdb ) || ! is_object( $wpdb ) || ! method_exists( $wpdb, 'query' ) ) {
            return 0;
        }

        $placeholders = implode( ',', array_fill( 0, count( $names ), '%s' ) );
        $query        = "DELETE FROM {$wpdb->options} WHERE option_name IN ({$placeholders})";
        $deleted      = (int) $wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- 一次批量删除插件缓存条目，缓存由上层生命周期管理
            // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared,WordPress.DB.PreparedSQL.InterpolatedNotPrepared,WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- 表名取自 $wpdb，占位符数量由 count() 生成，值由 prepare 处理
            $wpdb->prepare( $query, $names )
        );

        // 直接 DELETE 绕过 delete_option，需要显式失效对象缓存里已读取的条目。
        if ( $deleted > 0 && function_exists( '\wp_cache_delete' ) ) {
            foreach ( $names as $name ) {
                \wp_cache_delete( $name, 'options' );
            }
            // alloptions 会缓存全部 option 值；仅删单条缓存不足以让 get_option() 感知删除。
            \wp_cache_delete( 'alloptions', 'options' );
        }

        return $deleted;
    }
}
