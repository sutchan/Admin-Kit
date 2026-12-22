<?php
/**
 * AdminKit Admin UI — Role scope bridge
 *
 * @package AdminKit
 * @version 3.3.0
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 3.2.0
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Resolve the shared Admin UI role scope.
 */
trait AdminUIScopeTasks {

    /**
     * Whether the current user is in the configured role scope.
     *
     * @return bool
     */
    private function applies_to_current_user(): bool {
        if ( ! class_exists( AdminUi::class ) ) {
            return true;
        }

        return AdminUi::getInstance()->applies_to_current_user();
    }
}
