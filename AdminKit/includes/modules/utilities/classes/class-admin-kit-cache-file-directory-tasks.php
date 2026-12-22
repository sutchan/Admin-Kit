<?php
/**
 * AdminKit Cache File Directory Tasks
 *
 * 承载文件缓存目录解析、目录保护与文件名盐值逻辑，从 CacheFileTasks 拆出。
 *
 * @package AdminKit
 * @version 3.3.1
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.1.1
 */

namespace AdminKit\Modules\Utilities\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 文件缓存目录与文件名任务（trait）。
 */
trait CacheFileDirectoryTasks {

    /**
     * 缓存文件名盐值
     *
     * Nginx 不读取 .htaccess，若文件名仅由可预测的 key 派生，缓存内容可被直接下载。
     * 使用站点私密盐参与哈希，使文件名不可枚举。
     *
     * @return string
     */
    private function get_cache_suffix(): string {
        static $suffix = '';

        if ( '' !== $suffix ) {
            return $suffix;
        }

        $suffix = function_exists( '\wp_hash' ) ? \wp_hash( 'admin-kit-cache' ) : md5( __FILE__ );

        return $suffix;
    }

    /**
     * Get cache directory
     *
     * @return string
     */
    private function get_cache_directory(): string {
        static $cache_dir = '';

        // 同一请求内复用已解析目录；目录被外部删除时重新创建。
        if ( '' !== $cache_dir && \is_dir( $cache_dir ) ) {
            return $cache_dir;
        }

        $cache_dir = '';

        // 优先使用 uploads 目录，避免插件目录需要写权限
        if ( function_exists( '\wp_upload_dir' ) ) {
            $upload_dir = \wp_upload_dir();

            if ( ! empty( $upload_dir['basedir'] ) ) {
                $cache_dir = \rtrim( $upload_dir['basedir'], '/\\' ) . '/admin-kit-cache';
            }
        }

        // 兜底：系统临时目录，不写入插件目录（升级会删除插件目录）
        if ( '' === $cache_dir ) {
            $cache_dir = \rtrim( \sys_get_temp_dir(), '/\\' ) . '/admin-kit-cache';
        }

        // Create cache directory if it doesn't exist
        if ( ! \is_dir( $cache_dir ) ) {
            \wp_mkdir_p( $cache_dir );
        }

        // 目录保护：即使目录已存在也补写保护文件，阻止目录列举与直接访问
        $index_file = $cache_dir . '/index.php';
        if ( ! \file_exists( $index_file ) ) {
            \file_put_contents( $index_file, "<?php\n// Silence is golden.\n" );
        }

        $htaccess_file = $cache_dir . '/.htaccess';
        if ( ! \file_exists( $htaccess_file ) ) {
            \file_put_contents(
                $htaccess_file,
                "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n"
                . "<IfModule !mod_authz_core.c>\nOrder deny,allow\nDeny from all\n</IfModule>\n"
            );
        }

        return $cache_dir;
    }
}
