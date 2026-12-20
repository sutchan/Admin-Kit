<?php
/**
 * 缓存后端覆盖率测试。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Utilities\Classes\Cache;

/**
 * 内存、数据库与文件缓存覆盖率测试。
 */
class CoverageCacheTest extends TestCase {

    /**
     * 每个用例重置选项并关闭缓存。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options']    = array();
        $GLOBALS['admin_kit_test_transients'] = array();
        unset( $GLOBALS['admin_kit_settings_cache'], $GLOBALS['wpdb'] );
        $this->cache = Cache::getInstance();
        $this->cache->set_cache_enabled( true );
        $this->cache->set_cache_expiration( 3600 );
        $this->cache->clear( 'memory' );
        $this->cache->clear( 'file' );
    }

    /**
     * 缓存实例。
     *
     * @var Cache
     */
    private $cache;

    /**
     * 通过反射读取私有方法结果。
     *
     * @param string $method 方法名.
     * @param array  $args 参数.
     * @return mixed
     */
    private function invoke( string $method, array $args = array() ) {
        $reflection = new ReflectionMethod( $this->cache, $method );
        $reflection->setAccessible( true );
        return $reflection->invokeArgs( $this->cache, $args );
    }

    /**
     * 内存缓存命中、未命中、过期、删除与清理。
     *
     * @return void
     */
    public function test_memory_cache_lifecycle(): void {
        $this->cache->set( 'key', 'value', 60 );
        $this->assertSame( 'value', $this->cache->get( 'key' ) );
        $this->assertSame( 'fallback', $this->cache->get( 'missing', 'fallback' ) );
        $this->assertTrue( $this->cache->delete( 'key' ) );
        $this->assertFalse( $this->cache->delete( 'key' ) );

        $this->cache->set( 'expired', 'old', 60 );
        $memory = new ReflectionProperty( $this->cache, 'memory_cache' );
        $memory->setAccessible( true );
        $value                          = $memory->getValue( $this->cache );
        $value['expired']['expiration'] = time() - 10;
        $memory->setValue( $this->cache, $value );
        $this->assertSame( 'default', $this->cache->get( 'expired', 'default' ) );
        $this->assertTrue( $this->cache->clear( 'memory' ) );
        $this->assertFalse( $this->cache->clear( 'unknown' ) );
    }

    /**
     * 数据库缓存正常、过期、缺失与批量清理。
     *
     * @return void
     */
    public function test_database_cache_lifecycle(): void {
        $this->assertTrue( $this->cache->set( 'db', array( 'a' => 1 ), 60, 'database' ) );
        $this->assertSame( array( 'a' => 1 ), $this->cache->get( 'db', null, 'database' ) );
        $this->assertTrue( $this->cache->delete( 'db', 'database' ) );
        $this->assertNull( $this->cache->get( 'db', null, 'database' ) );

        $GLOBALS['admin_kit_test_options']['admin_kit_cache_expired'] = array(
		'value' => 'x',
		'expiration' => time() - 10,
		);
        $this->assertNull( $this->cache->get( 'expired', null, 'database' ) );
        $this->assertArrayNotHasKey( 'admin_kit_cache_expired', $GLOBALS['admin_kit_test_options'] );

        $GLOBALS['admin_kit_test_options']['admin_kit_cache_a'] = array(
		'value' => 'a',
		'expiration' => time() + 60,
		);
        $GLOBALS['admin_kit_test_options']['admin_kit_cache_b'] = array(
            'value'      => 'b',
            'expiration' => time() + 60,
        );
        $GLOBALS['wpdb']                                        = new class() {
            /**
             * 表名。
             *
             * @var string
             */
            public $options = 'wp_options';
            /**
             * 最近一次 prepare 的参数。
             *
             * @var array
             */
            public $last_args = array();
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
             * 模拟列查询。
             *
             * @param string $query SQL.
             * @return array
             */
            public function get_col( $query ) {
                $keys = array();
                foreach ( array_keys( $GLOBALS['admin_kit_test_options'] ) as $key ) {
                    if ( 0 === strpos( $key, 'admin_kit_cache_' ) ) {
                        $keys[] = $key;
                    }
                }
                return $keys;
            }
            /**
             * 模拟行查询。
             *
             * @param string $query SQL.
             * @return array
             */
            public function get_results( $query ) {
                return array();
            }
            /**
             * 模拟 prepare。
             *
             * @param string $query SQL.
             * @param mixed  ...$args 参数.
             * @return string
             */
            public function prepare( $query, ...$args ) {
                $this->last_args = $args;
                return $query;
            }
            /**
             * 模拟批量删除（DELETE ... IN）。
             *
             * @param string $query SQL.
             * @return int 影响行数
             */
            public function query( $query ) {
                if ( 0 !== stripos( (string) $query, 'DELETE' ) ) {
                    return 0;
                }

                $names = $this->last_args;
                if ( 1 === count( $names ) && is_array( $names[0] ) ) {
                    $names = $names[0];
                }

                $deleted = 0;
                foreach ( (array) $names as $name ) {
                    if ( isset( $GLOBALS['admin_kit_test_options'][ $name ] ) ) {
                        unset( $GLOBALS['admin_kit_test_options'][ $name ] );
                        ++$deleted;
                    }
                }

                return $deleted;
            }
        };
        $this->assertTrue( $this->cache->clear( 'database' ) );
        $this->assertArrayNotHasKey( 'admin_kit_cache_a', $GLOBALS['admin_kit_test_options'] );
    }

    /**
     * 文件缓存写入、读取、损坏/过期清理与目录保护文件。
     *
     * @return void
     */
    public function test_file_cache_lifecycle_and_cleanup(): void {
        $this->assertTrue( $this->cache->set( 'file', array( 'v' => 2 ), 60, 'file' ) );
        $this->assertSame( array( 'v' => 2 ), $this->cache->get( 'file', null, 'file' ) );

        $dir  = $this->invoke( 'get_cache_directory' );
        $path = $this->invoke( 'get_cache_file_path', array( 'file' ) );
        $this->assertFileExists( $dir . '/index.php' );
        $this->assertFileExists( $dir . '/.htaccess' );

        file_put_contents( $path, 'not-json' );
        $this->assertNull( $this->cache->get( 'file', null, 'file' ) );
        $this->assertFileDoesNotExist( $path );

        $this->cache->set( 'expired', 'x', 60, 'file' );
        $expired = $this->invoke( 'get_cache_file_path', array( 'expired' ) );
        file_put_contents(
            $expired,
            json_encode(
                array(
                'value' => 'x',
                'expiration' => time() - 10,
                )
            )
        );
        $this->assertNull( $this->cache->get( 'expired', null, 'file' ) );

        file_put_contents( $dir . '/orphan.cache', 'broken' );
        file_put_contents( $dir . '/orphan.part', 'partial' );
        $this->cache->run_cache_cleanup();
        $this->assertFileDoesNotExist( $dir . '/orphan.cache' );
        $this->assertFileDoesNotExist( $dir . '/orphan.part' );

        $this->cache->set( 'file', 'again', 60, 'file' );
        $this->assertTrue( $this->cache->delete( 'file', 'file' ) );
        $this->assertFalse( $this->cache->delete( 'file', 'file' ) );
        $this->assertTrue( $this->cache->clear( 'all' ) );
    }

    /**
     * 关闭缓存时读写直接返回默认值，API 默认分支可用。
     *
     * @return void
     */
    public function test_disabled_cache_and_default_type(): void {
        $this->cache->set_cache_enabled( false );
        $this->assertFalse( $this->cache->set( 'off', 'x' ) );
        $this->assertSame( 'd', $this->cache->get( 'off', 'd', 'file' ) );

        $this->cache->set_cache_enabled( true );
        $this->cache->set( 'default', 'v' );
        $this->assertSame( 'v', $this->cache->get( 'default' ) );
        $this->cache->delete( 'default', 'unknown' );
    }
}
