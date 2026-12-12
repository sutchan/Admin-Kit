<?php
/**
 * Minimal wpdb double used by the legacy migration tests
 *
 * 仅提供迁移函数所需的 prepare / esc_like / get_col / get_var / query 行为。
 *
 * @package AdminKit
 * @version 2.0.0
 * @author Tanox
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

require_once __DIR__ . '/legacy-migration-fake-wpdb-query-trait.php';

/**
 * Minimal wpdb double used by the migration helpers.
 */
class LegacyMigrationFakeWpdb {

    use LegacyMigrationFakeWpdbQueryTrait;

    /**
     * Last prepared statement arguments.
     *
     * @var array
     */
    public $last_args = array();

    /**
     * Options table name.
     *
     * @var string
     */
    public $options = 'wp_options';

    /**
     * User meta table name.
     *
     * @var string
     */
    public $usermeta = 'wp_usermeta';

    /**
     * Option rows.
     *
     * @var array
     */
    public $option_rows = array();

    /**
     * User meta rows.
     *
     * @var array
     */
    public $meta_rows = array();

    /**
     * Store prepared arguments; the fake executor reads them directly.
     *
     * @param string $query Query template.
     * @param mixed  ...$args Query arguments.
     * @return string
     */
    public function prepare( $query, ...$args ) {
        $this->last_args = $args;
        return $query;
    }

    /**
     * Escape LIKE wildcards.
     *
     * @param string $text Raw text.
     * @return string
     */
    public function esc_like( $text ) {
        return str_replace( array( '\\', '%', '_' ), array( '\\\\', '\\%', '\\_' ), $text );
    }
}
