<?php
/**
 * Plugin Name:       Guidami – Accessibility Widget & Toolbar for WCAG
 * Plugin URI:        https://guidami.io
 * Description:       Accessibility widget and toolbar for your visitors: text size, contrast, dyslexia font, reading guide, color filters. WCAG scanning and AI-powered fixes in your Guidami dashboard.
 * Version:           1.0.5
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Berkut Teknoloji
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       guidami
 * Domain Path:       /languages
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

define( 'GUIDAMI_VERSION', '1.0.5' );
define( 'GUIDAMI_PLUGIN_FILE', __FILE__ );
define( 'GUIDAMI_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'GUIDAMI_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/*
 * Optional environment override for non-release builds. Release packages contain no config.php,
 * so the defaults below apply. Constants defined in wp-config.php always win.
 */
if ( file_exists( __DIR__ . '/config.php' ) ) {
	require __DIR__ . '/config.php';
}

/*
 * Settings. Can be overridden in wp-config.php.
 *
 * GUIDAMI_QUICK_START: e-mail + code setup through GUIDAMI_CONNECT_API. When off, the plugin connects only
 *                      with the embed code copied from the Guidami dashboard (or one already in the theme)
 *                      and sends nothing to Guidami itself.
 * GUIDAMI_CONNECT_API: the WordPress-only API on Gravitee APIM (exposes just QuickStartRequest
 *                      and QuickStartVerify). The plugin never calls any other Guidami endpoint.
 * GUIDAMI_API_BASE:    host the widget script is served from.
 */
if ( ! defined( 'GUIDAMI_QUICK_START' ) ) {
	define( 'GUIDAMI_QUICK_START', true );
}
if ( ! defined( 'GUIDAMI_CONNECT_API' ) ) {
	define( 'GUIDAMI_CONNECT_API', 'https://apim.berkut.tr/gateway/wordpress/v1' );
}
if ( ! defined( 'GUIDAMI_API_BASE' ) ) {
	define( 'GUIDAMI_API_BASE', 'https://apim.berkut.tr/gateway/dashboard' );
}
if ( ! defined( 'GUIDAMI_DASHBOARD_URL' ) ) {
	define( 'GUIDAMI_DASHBOARD_URL', 'https://dashboard.guidami.io' );
}
if ( ! defined( 'GUIDAMI_WIDGET_SRC' ) ) {
	define( 'GUIDAMI_WIDGET_SRC', GUIDAMI_API_BASE . '/widget/guidami-widget.min.js' );
}

require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-settings.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-api-client.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-site-verifier.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-script.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-cache.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-self-test.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-detector.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-admin.php';
require_once GUIDAMI_PLUGIN_DIR . 'includes/class-guidami-plugin.php';

add_action( 'plugins_loaded', array( 'Guidami_Plugin', 'instance' ) );

register_deactivation_hook( __FILE__, array( 'Guidami_Plugin', 'on_deactivate' ) );
