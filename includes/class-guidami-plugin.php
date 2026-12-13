<?php
/**
 * Bootstrap: wires all components to WordPress hooks.
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin class.
 */
final class Guidami_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Guidami_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Returns (and on first call boots) the plugin.
	 *
	 * @return Guidami_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
			self::$instance->boot();
		}
		return self::$instance;
	}

	/**
	 * Registers hooks.
	 */
	private function boot() {
		// The verify endpoint exists only for the e-mail quick start (Core calls it to prove the site).
		if ( GUIDAMI_QUICK_START ) {
			( new Guidami_Site_Verifier() )->register();
		}
		( new Guidami_Script() )->register();

		if ( is_admin() ) {
			( new Guidami_Admin() )->register();
		}
	}

	/**
	 * Deactivation: the script disappears with the plugin, so cached pages must be purged.
	 * Settings are kept (they are removed in uninstall.php).
	 */
	public static function on_deactivate() {
		Guidami_Cache::purge_all();
	}
}
