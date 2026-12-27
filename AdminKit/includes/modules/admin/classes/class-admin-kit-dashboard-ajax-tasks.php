<?php
/**
 * AdminKit Dashboard AJAX Tasks
 *
 * 仪表盘统计数据的 AJAX 端点（骨架先行、异步填充），带 nonce + 能力校验。
 * 主类 `Dashboard` 通过 `use DashboardAjaxTasks;` 组合。
 *
 * @package AdminKit
 * @version 3.3.2
 * @author Tanox
 * @author URI: https://github.com/Tanox
 * @since 1.9.19
 */

namespace AdminKit\Modules\Admin\Classes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

use AdminKit\AJAX\Response;
use AdminKit\Modules\Utilities\Classes\ADMIN_KIT_Errors;

/**
 * DashboardAjaxTasks 类。
 */
trait DashboardAjaxTasks {

    /**
     * Verify the AJAX request (nonce + capability).
     *
     * @return bool True when the request is authorized.
     */
    private function verify_dashboard_ajax_request(): bool {
        return Response::verify_request( false );
    }

    /**
     * AJAX handler: return dashboard statistics for lazy skeleton filling.
     *
     * @return void
     */
    public function ajax_get_stats(): void {
        if ( ! $this->verify_dashboard_ajax_request() ) {
            return;
        }

        $stats = $this->get_dashboard_stats();
        if ( ! is_array( $stats ) ) {
            $stats = array();
        }

        Response::success( $stats );
    }
}
