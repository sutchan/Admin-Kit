#!/usr/bin/env php
<?php
/**
 * Source file line-count gate (<= 200 lines per file).
 *
 * Usage: php tools/quality/check-source-lines.php
 *
 * Checks non-test source files across the repository and fails with
 * ::error:: annotations when any file exceeds MAX_SOURCE_LINES.
 *
 * @package AdminKit\Tools
 * @version 3.3.2
 */

declare(strict_types=1);

const MAX_SOURCE_LINES = 200;

const ALLOWED_EXTENSIONS = array(
    'php', 'js', 'mjs', 'cjs', 'ts', 'tsx', 'jsx',
    'css', 'py', 'go', 'java', 'dart',
);

const EXCLUDED_DIRS = array(
    '.git', '.tmp', 'vendor', 'node_modules', 'tests',
    'dist', 'build', 'coverage', 'reports',
);

/**
 * 统计文件实际行数（含注释与空行，末尾无换行时计入最后一行）。
 *
 * @param string $path 文件路径
 * @return int
 */
function count_source_lines( string $path ): int {
    $content = file_get_contents( $path );
    if ( false === $content || '' === $content ) {
        return 0;
    }

    $lines = substr_count( $content, "\n" );
    if ( "\n" !== substr( $content, -1 ) ) {
        ++$lines;
    }
    return $lines;
}

/**
 * 构建排除测试与依赖目录后的源码文件迭代器。
 *
 * @param string $root 仓库根目录
 * @return RecursiveIteratorIterator
 */
function build_source_iterator( string $root ): RecursiveIteratorIterator {
    $filter = static function ( SplFileInfo $current ): bool {
        if ( $current->isDir() ) {
            return ! in_array( $current->getFilename(), EXCLUDED_DIRS, true );
        }
        $ext = strtolower( pathinfo( $current->getFilename(), PATHINFO_EXTENSION ) );
        return in_array( $ext, ALLOWED_EXTENSIONS, true );
    };

    $directory = new RecursiveDirectoryIterator( $root, RecursiveDirectoryIterator::SKIP_DOTS );
    return new RecursiveIteratorIterator( new RecursiveCallbackFilterIterator( $directory, $filter ) );
}

$root       = dirname( __DIR__, 2 );
$checked    = 0;
$violations = array();

foreach ( build_source_iterator( $root ) as $file ) {
    ++$checked;
    $lines = count_source_lines( $file->getPathname() );
    if ( $lines > MAX_SOURCE_LINES ) {
        $relative = str_replace( '\\', '/', substr( $file->getPathname(), strlen( $root ) + 1 ) );
        $violations[] = array( $relative, $lines );
    }
}

if ( empty( $violations ) ) {
    echo "All {$checked} source files are within the " . MAX_SOURCE_LINES . "-line limit.\n";
    exit( 0 );
}

usort(
    $violations,
    static function ( array $a, array $b ): int {
        return $b[1] <=> $a[1];
    }
);

foreach ( $violations as $violation ) {
    echo "::error file={$violation[0]}::Source file has {$violation[1]} lines (limit " . MAX_SOURCE_LINES . "); split by responsibility.\n";
}
echo count( $violations ) . " source file(s) exceed the " . MAX_SOURCE_LINES . "-line limit.\n";
exit( 1 );
