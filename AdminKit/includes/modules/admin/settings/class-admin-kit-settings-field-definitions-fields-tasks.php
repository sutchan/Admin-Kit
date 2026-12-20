<?php
/**
 * AdminKit Settings Field Definitions — Fields
 *
 * 设置字段声明集合（按分组组织），由 Settings_Field_Definitions 主类组合使用。
 *
 * @package AdminKit
 * @version 3.2.4
 * @author Tanox
 * @author URI: https://github.com/Tanox
 */

namespace AdminKit\Modules\Admin\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 字段声明集合任务
 */
trait SettingsFieldDefinitionsFields {

    /**
     * 获取全部字段声明（按分组组织）
     *
     * @return array
     */
    public static function fields(): array {
        return array(
            'general'     => array(
                self::field( 'dashboard_widget', \__( 'Show Dashboard Widget', 'admin-kit' ), 'checkbox', \__( 'Show the Admin Kit overview widget on the dashboard. Uncheck it to remove the widget entirely.', 'admin-kit' ) ),
                self::field(
                    'log_level',
                    \__( 'Log Level', 'admin-kit' ),
                    'select',
                    \__( 'Minimum level written to the plugin log.', 'admin-kit' ),
                    array(
                        'value'   => 'notice',
                        'options' => array(
                            'debug'    => \__( 'Debug', 'admin-kit' ),
                            'info'     => \__( 'Info', 'admin-kit' ),
                            'notice'   => \__( 'Notice', 'admin-kit' ),
                            'warning'  => \__( 'Warning', 'admin-kit' ),
                            'error'    => \__( 'Error', 'admin-kit' ),
                            'critical' => \__( 'Critical', 'admin-kit' ),
                        ),
                    )
                ),
                self::field( 'clean_admin_bar', \__( 'Clean Admin Bar', 'admin-kit' ), 'checkbox', \__( 'Remove site name, comments, new content and similar nodes from the admin bar.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'clean_dashboard', \__( 'Clean Dashboard', 'admin-kit' ), 'checkbox', \__( 'Remove the default dashboard widgets and the welcome panel.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'remove_wp_logo', \__( 'Remove WP Logo', 'admin-kit' ), 'checkbox', \__( 'Hide the WordPress logo node in the admin bar.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
            ),
            'resources'   => array(
                self::field( 'disable_emojis', \__( 'Disable Emojis', 'admin-kit' ), 'checkbox', \__( 'Remove the WordPress emoji detection script and styles.', 'admin-kit' ) ),
                self::field( 'disable_embed', \__( 'Disable Embeds', 'admin-kit' ), 'checkbox', \__( 'Remove oEmbed host scripts and discovery links from the front end.', 'admin-kit' ) ),
                self::field( 'disable_heartbeat', \__( 'Disable Heartbeat', 'admin-kit' ), 'checkbox', \__( 'Deregister the Heartbeat API polling script.', 'admin-kit' ) ),
                self::field( 'remove_admin_toolbar', \__( 'Hide Admin Toolbar', 'admin-kit' ), 'checkbox', \__( 'Hide the admin toolbar on the front end.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
            ),
            'performance' => array(
                self::field( 'cache_enabled', \__( 'Enable Cache', 'admin-kit' ), 'checkbox', \__( 'Enable the built-in API and file cache layer.', 'admin-kit' ) ),
                self::field(
                    'cache_expiration',
                    \__( 'Cache Expiration', 'admin-kit' ),
                    'number',
                    \__( 'Cache lifetime in seconds (60 - 86400).', 'admin-kit' ),
                    array(
                    'value' => 3600,
                    'min' => 60,
                    'max' => 86400,
                    'step' => 60,
                    )
                ),
            ),
            'permissions' => array(
                self::field( 'restrict_admin_access', \__( 'Restrict Admin Access', 'admin-kit' ), 'checkbox', \__( 'Redirect users without the manage_options capability away from wp-admin.', 'admin-kit' ) ),
                self::field( 'restrict_specific_pages', \__( 'Restrict Specific Pages', 'admin-kit' ), 'checkbox', \__( 'Redirect non-administrators away from the admin pages listed below.', 'admin-kit' ) ),
                self::field( 'restricted_pages', \__( 'Restricted Pages', 'admin-kit' ), 'textarea', \__( 'One admin page slug per line (for example: tools.php, options-general.php).', 'admin-kit' ) ),
                self::field( 'restrict_features', \__( 'Restrict Privileged Features', 'admin-kit' ), 'checkbox', \__( 'Remove plugin, theme and import/export capabilities from users who cannot manage options.', 'admin-kit' ) ),
                self::field( 'settings_capability_enabled', \__( 'Custom Settings Capability', 'admin-kit' ), 'checkbox', \__( 'Allow a role other than administrators to open the Admin Kit settings page. Off by default; the page stays restricted to manage_options.', 'admin-kit' ) ),
                self::field(
                    'settings_capability',
                    \__( 'Required Capability', 'admin-kit' ),
                    'select',
                    \__( 'Capability required to open the Admin Kit settings page when the switch above is on. Invalid values fall back to manage_options.', 'admin-kit' ),
                    array(
                        'value'   => 'manage_options',
                        'options' => array(
                            'manage_options'    => \__( 'manage_options (administrators)', 'admin-kit' ),
                            'list_users'        => \__( 'list_users', 'admin-kit' ),
                            'edit_others_posts' => \__( 'edit_others_posts (editors)', 'admin-kit' ),
                            'edit_pages'        => \__( 'edit_pages', 'admin-kit' ),
                            'publish_pages'     => \__( 'publish_pages', 'admin-kit' ),
                        ),
                    )
                ),
            ),
            'security'    => array(
                self::field( 'hide_wp_version', \__( 'Hide WP Version', 'admin-kit' ), 'checkbox', \__( 'Remove the generator meta tag from the front end.', 'admin-kit' ) ),
                self::field( 'disable_xmlrpc', \__( 'Disable XML-RPC', 'admin-kit' ), 'checkbox', \__( 'Reject XML-RPC authentication and drop the XML-RPC method table.', 'admin-kit' ) ),
                self::field( 'restrict_rest_api', \__( 'Restrict REST API', 'admin-kit' ), 'checkbox', \__( 'Return 403 for anonymous REST requests; authenticated users are unaffected.', 'admin-kit' ) ),
                self::field( 'two_factor_auth', \__( 'Enable Two-Factor Auth', 'admin-kit' ), 'checkbox', \__( 'Require a TOTP code at login for accounts with two-factor enabled in their profile.', 'admin-kit' ) ),
            ),
            'login'       => array(
                self::field( 'login_captcha', \__( 'Login CAPTCHA', 'admin-kit' ), 'checkbox', \__( 'Require an image CAPTCHA on the login form (requires the GD extension).', 'admin-kit' ) ),
                self::field( 'restrict_login_attempts', \__( 'Limit Login Attempts', 'admin-kit' ), 'checkbox', \__( 'Lock out an IP address after too many failed login attempts.', 'admin-kit' ), array( 'tab' => 'access' ) ),
                self::field(
                    'max_login_attempts',
                    \__( 'Max Login Attempts', 'admin-kit' ),
                    'number',
                    \__( 'Failed attempts allowed per IP before lock-out (1 - 20).', 'admin-kit' ),
                    array(
                    'tab' => 'access',
                    'value' => 5,
                    'min' => 1,
                    'max' => 20,
                    'step' => 1,
                    )
                ),
                self::field(
                    'lockout_duration',
                    \__( 'Lockout Duration', 'admin-kit' ),
                    'number',
                    \__( 'Lock-out window in seconds (60 - 86400).', 'admin-kit' ),
                    array(
                    'tab' => 'access',
                    'value' => 300,
                    'min' => 60,
                    'max' => 86400,
                    'step' => 60,
                    )
                ),
                self::field( 'login_logo_url', \__( 'Login Logo URL', 'admin-kit' ), 'url', \__( 'Replace the WordPress login logo. Leave empty to keep the default.', 'admin-kit' ) ),
                self::field( 'login_background_url', \__( 'Login Background URL', 'admin-kit' ), 'url', \__( 'Set a full background image for the login page. Leave empty to keep the default.', 'admin-kit' ) ),
                self::field( 'login_header_url', \__( 'Login Header URL', 'admin-kit' ), 'url', \__( 'Target URL of the login page logo link.', 'admin-kit' ) ),
                self::field( 'login_header_title', \__( 'Login Header Title', 'admin-kit' ), 'text', \__( 'Title attribute of the login page logo link.', 'admin-kit' ) ),
                self::field( 'login_footer_content', \__( 'Login Footer Content', 'admin-kit' ), 'textarea', \__( 'Optional text or basic HTML shown below the login form.', 'admin-kit' ) ),
                self::field( 'login_body_class', \__( 'Login Body Class', 'admin-kit' ), 'text', \__( 'Extra CSS class added to the login page body.', 'admin-kit' ) ),
            ),
            'diagnostics' => array(
                self::field( 'enable_diagnostics', \__( 'Enable Diagnostics', 'admin-kit' ), 'checkbox', \__( 'Run the built-in site health checks.', 'admin-kit' ), array( 'value' => 1 ) ),
                self::field( 'auto_run_diagnostics', \__( 'Auto Run Diagnostics', 'admin-kit' ), 'checkbox', \__( 'Refresh the health report automatically on dashboard load (cached for 12 hours).', 'admin-kit' ) ),
                self::field( 'show_warnings', \__( 'Show Warnings', 'admin-kit' ), 'checkbox', \__( 'Show an admin notice when the health check finds problems.', 'admin-kit' ) ),
                self::field(
                    'severity_filter',
                    \__( 'Severity Filter', 'admin-kit' ),
                    'select',
                    \__( 'Minimum severity shown in the admin notice.', 'admin-kit' ),
                    array(
                        'value'   => 'all',
                        'options' => array(
                            'all'      => \__( 'All severities', 'admin-kit' ),
                            'critical' => \__( 'Critical only', 'admin-kit' ),
                            'high'     => \__( 'Critical and high', 'admin-kit' ),
                            'medium'   => \__( 'Medium and above', 'admin-kit' ),
                        ),
                    )
                ),
            ),
            'ui'          => array(
                self::field( 'role_scope', \__( 'Role Scope', 'admin-kit' ), 'textarea', \__( 'One role slug per line (or comma separated). Leave empty to apply to every logged-in user. Only admin-side customizations are scoped.', 'admin-kit' ) ),
                self::field( 'hide_update_notices', \__( 'Hide Update Notices', 'admin-kit' ), 'checkbox', \__( 'Hide core, plugin and theme update nag messages in wp-admin.', 'admin-kit' ) ),
                self::field( 'hide_screen_options', \__( 'Hide Screen Options', 'admin-kit' ), 'checkbox', \__( 'Remove the Screen Options button from admin screens.', 'admin-kit' ) ),
                self::field( 'hide_help_tab', \__( 'Hide Help Tabs', 'admin-kit' ), 'checkbox', \__( 'Remove contextual help tabs from admin screens.', 'admin-kit' ) ),
                self::field( 'admin_footer_text', \__( 'Admin Footer Text', 'admin-kit' ), 'textarea', \__( 'Replace the default admin footer text. Basic HTML is allowed. Leave empty to keep the default.', 'admin-kit' ) ),
                self::field( 'admin_css_url', \__( 'Admin CSS URL', 'admin-kit' ), 'url', \__( 'Load an extra stylesheet in wp-admin. Use a full URL to a CSS file.', 'admin-kit' ) ),
                self::field( 'remove_admin_title_wp', \__( 'Remove WordPress From Title', 'admin-kit' ), 'checkbox', \__( 'Remove the “— WordPress” suffix from admin page titles.', 'admin-kit' ) ),
                self::field( 'hide_feed_links', \__( 'Hide Feed Links', 'admin-kit' ), 'checkbox', \__( 'Remove the main RSS feed links from the front-end head.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'hide_feed_links_extra', \__( 'Hide Extra Feed Links', 'admin-kit' ), 'checkbox', \__( 'Remove category, tag, author and other extra feed links from the front-end head.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'hide_wlwmanifest_link', \__( 'Hide WLW Manifest', 'admin-kit' ), 'checkbox', \__( 'Remove the Windows Live Writer manifest link from the front-end head.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'hide_rsd_link', \__( 'Hide RSD Link', 'admin-kit' ), 'checkbox', \__( 'Remove the Really Simple Discovery link from the front-end head.', 'admin-kit' ), array( 'tab' => 'cleanup' ) ),
                self::field( 'hide_appearance_new_menu', \__( 'Hide “Create Menu”', 'admin-kit' ), 'checkbox', \__( 'Hide the “create a new menu” link on Appearance → Menus.', 'admin-kit' ) ),
                self::field( 'hide_appearance_delete_menu', \__( 'Hide “Delete Menu”', 'admin-kit' ), 'checkbox', \__( 'Hide the delete menu action on Appearance → Menus.', 'admin-kit' ) ),
                self::field( 'hide_permalink_button', \__( 'Hide Permalink Button', 'admin-kit' ), 'checkbox', \__( 'Hide the “Change Permalinks” button on the post editor.', 'admin-kit' ) ),
                self::field( 'login_css_url', \__( 'Login CSS URL', 'admin-kit' ), 'url', \__( 'Load an extra stylesheet on the login page. Use a full URL to a CSS file.', 'admin-kit' ) ),
            ),
        );
    }
}
