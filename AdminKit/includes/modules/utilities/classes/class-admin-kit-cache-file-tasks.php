<?php
/**
 * AdminKit Cache File Tasks
 *
 * 承载文件缓存后端的读写删清与路径解析逻辑，从 Cache 主类抽取。
 * 过期回收与临时文件清理由 CacheFileCleanupTasks 承担。
 *
 * @package AdminKit
 * @version  3.1.1
 * @author Tanox
 * @since 1.9.14
 */

namespace AdminKit\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/class-admin-kit-cache-file-directory-tasks.php';

/**
 * 文件缓存后端任务（trait）。
 */
trait CacheFileTasks {

    use CacheFileDirectoryTasks;

    /**
     * Get file cache
     *
     * @param string $key Cache key.
     * @param mixed  $default Default value if cache not found.
     * @return mixed
     */
    private function get_file_cache( string $key, $default = null ) {
        $cache_file = $this->get_cache_file_path( $key );

        if ( \file_exists( $cache_file ) ) {
            $cache_data = \file_get_contents( $cache_file );

            // 读取失败时返回默认值，避免把 false 传给 json_decode 触发类型告警。
            if ( ! \is_string( $cache_data ) || '' === $cache_data ) {
                return $default;
            }

            $cache = \json_decode( $cache_data, true );

            // 旧格式（PHP 序列化）或非数组数据视为无效，安全丢弃
            if ( ! \is_array( $cache ) ) {
                \wp_delete_file( $cache_file );
                return $default;
            }

            // Check if cache has expired
            if ( ! isset( $cache['value'] ) || ( isset( $cache['expiration'] ) && $cache['expiration'] < \time() ) ) {
                \wp_delete_file( $cache_file );
                return $default;
            }

            return $cache['value'];
        }

        return $default;
    }

    /**
     * Set file cache
     *
     * @param string $key Cache key.
     * @param mixed  $value Cache value.
     * @param int    $expiration Expiration time in seconds.
     * @return bool
     */
    private function set_file_cache( string $key, $value, int $expiration ): bool {
        $cache_file = $this->get_cache_file_path( $key );
        $cache_dir  = \dirname( $cache_file );

        // Create cache directory if it doesn't exist
        if ( ! \is_dir( $cache_dir ) ) {
            \wp_mkdir_p( $cache_dir );
        }

        $cache = array(
            'value' => $value,
            'expiration' => \time() + $expiration,
            'created_at' => \time(),
        );

        $json = \wp_json_encode( $cache );
        if ( ! is_string( $json ) || '' === $json ) {
            return false;
        }

        // 原子写入：先写临时文件再重命名，避免并发读到半截内容
        $temp_file = $cache_file . '.' . \uniqid( 'tmp', true ) . '.part';

        if ( false === \file_put_contents( $temp_file, $json ) ) {
            \wp_delete_file( $temp_file );
            return false;
        }

        // WP_Filesystem::move() 需要初始化且非原子，这里保留 rename 以保证替换原子性
        if ( ! \rename( $temp_file, $cache_file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
            // Windows / 部分网络文件系统上，目标文件被占用时 rename 会失败；
            // 删除旧缓存后再重试一次，避免缓存永久停留在首次写入的值。
            if ( \file_exists( $cache_file ) && \wp_delete_file( $cache_file ) && \rename( $temp_file, $cache_file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
                return true;
            }

            \wp_delete_file( $temp_file );
            return false;
        }

        return true;
    }

    /**
     * Delete file cache
     *
     * @param string $key Cache key.
     * @return bool
     */
    private function delete_file_cache( string $key ): bool {
        $cache_file = $this->get_cache_file_path( $key );

        if ( \file_exists( $cache_file ) ) {
            return \wp_delete_file( $cache_file );
        }

        return false;
    }

    /**
     * Clear file cache
     *
     * @return bool
     */
    private function clear_file_cache(): bool {
        $cache_dir = $this->get_cache_directory();

        if ( \is_dir( $cache_dir ) ) {
            $files = \glob( $cache_dir . '/*' );
            if ( false === $files ) {
                return true;
            }

            foreach ( $files as $file ) {
                if ( ! \is_file( $file ) ) {
                    continue;
                }

                // 保留目录保护文件，避免清理后到下一次写入前目录可被直接访问。
                $basename = \basename( $file );
                if ( '.htaccess' === $basename || 'index.php' === $basename ) {
                    continue;
                }

                \wp_delete_file( $file );
            }
        }

        return true;
    }

    /**
     * Get cache file path
     *
     * @param string $key Cache key.
     * @return string
     */
    private function get_cache_file_path( string $key ): string {
        $cache_dir = $this->get_cache_directory();
        $key_hash  = \md5( $key . '|' . $this->get_cache_suffix() );

        return $cache_dir . '/' . $key_hash . '.cache';
    }
}
