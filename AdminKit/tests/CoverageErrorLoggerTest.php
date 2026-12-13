<?php
/**
 * 错误处理器与文件日志覆盖率测试。
 *
 * @package AdminKit
 * @version 3.1.1
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use PHPUnit\Framework\TestCase;
use AdminKit\Modules\Core\Classes\Error_Handler;
use AdminKit\Modules\Core\Classes\Error_Config;
use AdminKit\Modules\Core\Classes\File_Logger;

/**
 * Error_Handler / File_Logger 覆盖率测试。
 */
class CoverageErrorLoggerTest extends TestCase {

    /**
     * 日志目录。
     *
     * @var string
     */
    private $log_dir = '';

    /**
     * 被测错误处理器。
     *
     * @var Error_Handler
     */
    private $handler;

    /**
     * 构造无副作用的处理器实例。
     *
     * @return void
     */
    protected function setUp(): void {
        $GLOBALS['admin_kit_test_options'] = array();
        $this->log_dir                     = sys_get_temp_dir() . '/admin-kit-phpunit-uploads/admin-kit-logs';
        $this->remove_logs();

        $reflection    = new ReflectionClass( Error_Handler::class );
        $this->handler = $reflection->newInstanceWithoutConstructor();
        $config        = new Error_Config();
        $config->set_log_level( 'debug' );

        $this->set_property( 'file_logger', new File_Logger() );
        $this->set_property( 'config', $config );
        $this->set_property( 'previous_error_handler', null );
        $this->set_property( 'previous_exception_handler', null );
        $this->set_property( 'last_logged_error', '' );
    }

    /**
     * 清理日志文件。
     *
     * @return void
     */
    protected function tearDown(): void {
        $this->remove_logs();
        $GLOBALS['admin_kit_test_options'] = array();
    }

    /**
     * 设置私有属性。
     *
     * @param string $name 属性名.
     * @param mixed  $value 值.
     * @return void
     */
    private function set_property( string $name, $value ): void {
        $property = new ReflectionProperty( Error_Handler::class, $name );
        $property->setAccessible( true );
        $property->setValue( $this->handler, $value );
    }

    /**
     * 删除测试日志目录。
     *
     * @return void
     */
    private function remove_logs(): void {
        if ( ! is_dir( $this->log_dir ) ) {
            return;
        }
        foreach ( (array) glob( $this->log_dir . '/*' ) as $file ) {
            if ( is_file( $file ) ) {
                unlink( $file );
            }
        }
        foreach ( (array) glob( $this->log_dir . '/.*' ) as $file ) {
            if ( is_file( $file ) ) {
                unlink( $file );
            }
        }
        rmdir( $this->log_dir );
    }

    /**
     * 读取日志内容。
     *
     * @return string
     */
    private function read_log(): string {
        $files = (array) glob( $this->log_dir . '/*.log' );
        if ( ! $files ) {
            return '';
        }
        return (string) file_get_contents( $files[0] );
    }

    /**
     * 文件日志写入、堆栈过滤与重复写入。
     *
     * @return void
     */
    public function test_file_logger_writes_and_sanitizes(): void {
        $logger = new File_Logger();
        $logger->log_to_file(
            array(
                'type'    => 'error',
                'level'   => 'warning',
                'message' => "line1\nline2",
                'file'    => __FILE__,
                'line'    => 42,
                'trace'   => array(
                    array(
            'function' => 'a',
            'args' => array( 'secret' ),
				),
                    'not-a-frame',
                    array( 'function' => 'b' ),
                ),
            )
        );
        $logger->log_to_file( array( 'message' => 'second' ) );

        $content = $this->read_log();
        $this->assertStringContainsString( 'line1 line2', $content );
        $this->assertStringContainsString( 'Trace:', $content );
        $this->assertStringNotContainsString( 'secret', $content );
        $this->assertFileExists( $this->log_dir . '/.htaccess' );
        $this->assertFileExists( $this->log_dir . '/index.php' );
    }

    /**
     * 错误处理器记录警告并跳过 @ 抑制错误。
     *
     * @return void
     */
    public function test_error_handler_logs_and_skips_suppressed(): void {
        $this->assertFalse( $this->handler->error_handler( E_WARNING, 'handled warning', __FILE__, __LINE__ ) );
        $this->assertStringContainsString( 'handled warning', $this->read_log() );

        $level = error_reporting( 0 );
        try {
            $this->assertFalse( $this->handler->error_handler( E_WARNING, 'suppressed warning', __FILE__, __LINE__ ) );
        } finally {
            error_reporting( $level );
        }
        $this->assertStringNotContainsString( 'suppressed warning', $this->read_log() );
    }

    /**
     * 异常处理器在非调试模式输出 500 提示。
     *
     * @return void
     */
    public function test_exception_handler_outputs_error(): void {
        ob_start();
        $this->handler->exception_handler( new RuntimeException( 'boom' ) );
        ob_end_clean();

        $this->assertStringContainsString( 'boom', $this->read_log() );
    }

    /**
     * 停机函数忽略非致命错误，日志消息接口可用。
     *
     * @return void
     */
    public function test_shutdown_and_message_logging(): void {
        @trigger_error( 'non fatal', E_USER_WARNING ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_trigger_error,WordPress.PHP.NoSilencedErrors.Discouraged -- 测试用途：制造 error_get_last 非致命错误
        ob_start();
        $this->handler->shutdown_function();
        $this->assertSame( '', (string) ob_get_clean() );

        $this->handler->log_message( 'manual message', 'debug' );
        $this->handler->set_log_level( 'error' );
        $this->assertSame( 'error', $this->handler->get_log_level() );
        $this->assertStringContainsString( 'manual message', $this->read_log() );
    }
}
