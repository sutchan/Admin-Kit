<?php
/**
 * 数据库缓存批量清理测试（VERIFY-008 / 3.2.5）
 *
 * 覆盖：超过单批 500 条时全部清理、只删过期条目、只读库不死循环、删除后失效对象缓存。
 *
 * @package AdminKit
 * @version 3.2.5
 */

use AdminKit\Modules\Utilities\Classes\Cache;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/bootstrap.php';

/**
 * CacheBatchCleanupTest 类。
 */
class CacheBatchCleanupTest extends TestCase {

    /**
     * 每个用例前重置全局状态。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']              = array();
        $GLOBALS['admin_kit_test_deleted_option_names'] = array();
        $GLOBALS['admin_kit_test_cache_deletes']        = array();
        unset( $GLOBALS['wpdb'] );
    }

    /**
     * 清理全局状态。
     *
     * @return void
     */
    protected function tearDown(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        unset( $GLOBALS['admin_kit_test_deleted_option_names'], $GLOBALS['admin_kit_test_cache_deletes'], $GLOBALS['wpdb'] );
    }

    /**
     * 造一个能解析 LIMIT / option_id 游标 / DELETE ... IN 的假 $wpdb。
     *
     * @param array<int,array<string,mixed>> $rows      行数据（option_id / option_name / option_value）.
     * @param bool                           $read_only 是否模拟只读库（DELETE 影响 0 行）.
     * @return object
     */
    private function fake_wpdb( array $rows, bool $read_only = false ) {
        return new class( $rows, $read_only ) {

            /**
             * 表名。
             *
             * @var string
             */
            public $options = 'wp_options';

            /**
             * 行数据。
             *
             * @var array
             */
            private $rows;

            /**
             * 是否只读。
             *
             * @var bool
             */
            private $read_only;

            /**
             * 已构造的 SQL 顺序。
             *
             * @var array
             */
            public $queries = array();

            /**
             * 构造函数。
             *
             * @param array $rows 行数据.
             * @param bool  $read_only 只读标记.
             */
            public function __construct( array $rows, bool $read_only ) {
                $this->rows      = $rows;
                $this->read_only = $read_only;
            }

            /**
             * 转义 LIKE。
             *
             * @param string $text 文本.
             * @return string
             */
            public function esc_like( $text ) {
                return $text;
            }

            /**
             * 直接把占位符替换成字面量，便于断言解析。
             *
             * @param string $query SQL.
             * @param mixed  ...$args 参数.
             * @return string
             */
            public function prepare( $query, ...$args ) {
                if ( 1 === count( $args ) && is_array( $args[0] ) ) {
                    $args = $args[0];
                }
                foreach ( $args as $arg ) {
                    $query = (string) preg_replace( '/%[sd]/', "'" . $arg . "'", $query, 1 );
                }
                return $query;
            }

            /**
             * 模拟 SELECT option_id ... LIMIT 500。
             *
             * @param string $query SQL.
             * @return array
             */
            public function get_results( $query ) {
                $this->queries[] = $query;

                $cursor = 0;
                if ( preg_match( "/option_id > '(\d+)'/", $query, $m ) ) {
                    $cursor = (int) $m[1];
                }

                $out = array();
                foreach ( $this->rows as $row ) {
                    if ( (int) $row['option_id'] <= $cursor ) {
                        continue;
                    }
                    $out[] = (object) $row;
                    if ( count( $out ) >= 500 ) {
                        break;
                    }
                }
                return $out;
            }

            /**
             * 模拟 SELECT option_name ... LIMIT 500。
             *
             * @param string $query SQL.
             * @return array
             */
            public function get_col( $query ) {
                $this->queries[] = $query;

                $out = array();
                foreach ( $this->rows as $row ) {
                    $out[] = $row['option_name'];
                    if ( count( $out ) >= 500 ) {
                        break;
                    }
                }
                return $out;
            }

            /**
             * 模拟 DELETE ... IN (...)。
             *
             * @param string $query SQL.
             * @return int 影响行数
             */
            public function query( $query ) {
                $this->queries[] = $query;

                if ( $this->read_only || 0 !== stripos( (string) $query, 'DELETE' ) ) {
                    return 0;
                }

                preg_match_all( "/'([^']+)'/", $query, $m );
                $names = isset( $m[1] ) ? $m[1] : array();

                $deleted = 0;
                foreach ( $this->rows as $index => $row ) {
                    if ( in_array( $row['option_name'], $names, true ) ) {
                        unset( $this->rows[ $index ] );
                        $GLOBALS['admin_kit_test_deleted_option_names'][] = $row['option_name'];
                        ++$deleted;
                    }
                }
                return $deleted;
            }
        };
    }

    /**
     * 生成若干行缓存数据。
     *
     * @param int    $count 行数.
     * @param int    $expiration 过期时间戳.
     * @param string $prefix option 名前缀.
     * @return array
     */
    private function make_rows( int $count, int $expiration, string $prefix = 'admin_kit_cache_bench_' ): array {
        $rows = array();
        for ( $i = 1; $i <= $count; $i++ ) {
            $rows[] = array(
                'option_id'    => $i,
                'option_name'  => $prefix . $i,
                'option_value' => array(
                    'value'      => 'v' . $i,
                    'expiration' => $expiration,
                    'created_at' => time(),
                ),
            );
        }
        return $rows;
    }

    /**
     * 1200 条过期缓存必须全部被清理，且 DELETE 次数远少于条数。
     *
     * @return void
     */
    public function test_expired_cleanup_removes_more_than_one_batch(): void {
        $db              = $this->fake_wpdb( $this->make_rows( 1200, time() - 600 ) );
        $GLOBALS['wpdb'] = $db;

        $cache  = Cache::getInstance();
        $method = new ReflectionMethod( $cache, 'clean_expired_database_cache' );
        $method->setAccessible( true );

        $removed = $method->invoke( $cache );

        $this->assertSame( 1200, $removed );
        $this->assertCount( 1200, $GLOBALS['admin_kit_test_deleted_option_names'] );

        $deletes = array_values(
            array_filter(
                $db->queries,
                static function ( $q ) {
                    return 0 === stripos( $q, 'DELETE' );
                }
            )
        );
        // 1200 条 / 每批 500 条 → 3 批，DELETE 次数应为 3，而不是 1200。
        $this->assertCount( 3, $deletes );
    }

    /**
     * 未过期条目必须保留。
     *
     * @return void
     */
    public function test_expired_cleanup_keeps_live_entries(): void {
        $expired = $this->make_rows( 600, time() - 600, 'admin_kit_cache_e_' );
        $live    = $this->make_rows( 600, time() + 600, 'admin_kit_cache_l_' );
        $rows    = $expired;
        foreach ( $live as $index => $row ) {
            $row['option_id'] = 100000 + $index;
            $rows[]           = $row;
        }

        $db              = $this->fake_wpdb( $rows );
        $GLOBALS['wpdb'] = $db;

        $cache  = Cache::getInstance();
        $method = new ReflectionMethod( $cache, 'clean_expired_database_cache' );
        $method->setAccessible( true );

        $removed = $method->invoke( $cache );

        $this->assertSame( 600, $removed );
        foreach ( $GLOBALS['admin_kit_test_deleted_option_names'] as $name ) {
            $this->assertStringNotContainsString( 'admin_kit_cache_l_', $name );
        }
    }

    /**
     * 只读库（DELETE 影响 0 行）必须立即退出，不能死循环。
     *
     * @return void
     */
    public function test_clear_database_cache_breaks_on_read_only_database(): void {
        $db              = $this->fake_wpdb( $this->make_rows( 800, time() + 600 ), true );
        $GLOBALS['wpdb'] = $db;

        $cache = Cache::getInstance();
        $this->assertTrue( $cache->clear( 'database' ) );

        $deletes = array_filter(
            $db->queries,
            static function ( $q ) {
                return 0 === stripos( $q, 'DELETE' );
            }
        );
        $this->assertCount( 1, $deletes );
    }

    /**
     * 清空数据库缓存必须删完多批条目。
     *
     * @return void
     */
    public function test_clear_database_cache_removes_all_batches(): void {
        $db              = $this->fake_wpdb( $this->make_rows( 1100, time() + 600 ) );
        $GLOBALS['wpdb'] = $db;

        $cache = Cache::getInstance();
        $this->assertTrue( $cache->clear( 'database' ) );
        $this->assertCount( 1100, $GLOBALS['admin_kit_test_deleted_option_names'] );
    }

    /**
     * 批量 DELETE 后必须同时失效 options 单条缓存与 alloptions 整体缓存。
     *
     * @return void
     */
    public function test_clear_database_cache_invalidates_alloptions_cache(): void {
        $db              = $this->fake_wpdb( $this->make_rows( 2, time() + 600 ) );
        $GLOBALS['wpdb'] = $db;

        $cache = Cache::getInstance();
        $this->assertTrue( $cache->clear( 'database' ) );

        $deletes = $GLOBALS['admin_kit_test_cache_deletes'];
        $this->assertContains( array( 'alloptions', 'options' ), $deletes );
        $this->assertContains( array( 'admin_kit_cache_bench_1', 'options' ), $deletes );
        $this->assertContains( array( 'admin_kit_cache_bench_2', 'options' ), $deletes );
    }
}
