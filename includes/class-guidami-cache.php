<?php
/**
 * Page-cache purge across common caching plugins and hosts.
 *
 * Each integration is verified manually before a release.
 * WordPress.com edge cache cannot be purged from code → the status screen shows instructions.
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Cache purger.
 */
class Guidami_Cache {

	/**
	 * Purges everything we know how to purge.
	 *
	 * @return string[] Names of the caches that were purged.
	 */
	public static function purge_all() {
		$purged = array();

		// WP Rocket.
		if ( function_exists( 'rocket_clean_domain' ) ) {
			rocket_clean_domain();
			$purged[] = 'WP Rocket';
		}
		// W3 Total Cache.
		if ( function_exists( 'w3tc_flush_all' ) ) {
			w3tc_flush_all();
			$purged[] = 'W3 Total Cache';
		}
		// WP Super Cache.
		if ( function_exists( 'wp_cache_clear_cache' ) ) {
			wp_cache_clear_cache();
			$purged[] = 'WP Super Cache';
		}
		// LiteSpeed Cache.
		if ( has_action( 'litespeed_purge_all' ) || defined( 'LSCWP_V' ) ) {
			do_action( 'litespeed_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- hook of the caching plugin we purge.
			$purged[] = 'LiteSpeed Cache';
		}
		// SiteGround Optimizer.
		if ( function_exists( 'sg_cachepress_purge_everything' ) ) {
			sg_cachepress_purge_everything();
			$purged[] = 'SiteGround';
		}
		// Breeze (Cloudways).
		if ( has_action( 'breeze_clear_all_cache' ) || class_exists( 'Breeze_Admin' ) ) {
			do_action( 'breeze_clear_all_cache' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- hook of the caching plugin we purge.
			$purged[] = 'Breeze';
		}
		// WP Fastest Cache.
		if ( function_exists( 'wpfc_clear_all_cache' ) ) {
			wpfc_clear_all_cache( true );
			$purged[] = 'WP Fastest Cache';
		}
		// Hummingbird.
		if ( has_action( 'wphb_clear_page_cache' ) || class_exists( 'Hummingbird\\WP_Hummingbird' ) ) {
			do_action( 'wphb_clear_page_cache' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- hook of the caching plugin we purge.
			$purged[] = 'Hummingbird';
		}
		// Nginx Helper.
		if ( has_action( 'rt_nginx_helper_purge_all' ) || class_exists( 'Nginx_Helper' ) ) {
			do_action( 'rt_nginx_helper_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- hook of the caching plugin we purge.
			$purged[] = 'Nginx Helper';
		}
		// Autoptimize (static assets).
		if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) {
			autoptimizeCache::clearall();
			$purged[] = 'Autoptimize';
		}
		// WP Engine.
		if ( class_exists( 'WpeCommon' ) ) {
			if ( method_exists( 'WpeCommon', 'purge_memcached' ) ) {
				WpeCommon::purge_memcached();
			}
			if ( method_exists( 'WpeCommon', 'purge_varnish_cache' ) ) {
				WpeCommon::purge_varnish_cache();
			}
			$purged[] = 'WP Engine';
		}
		// Kinsta, Pantheon etc. expose no stable API here; object cache is safe to flush.
		wp_cache_flush();

		/**
		 * Lets hosts/other plugins purge additional caches.
		 *
		 * @param string[] $purged Purged cache names.
		 */
		do_action( 'guidami_purge_cache', $purged );

		return $purged;
	}

	/**
	 * Whether this looks like a WordPress.com hosted site (edge cache not purgeable from code).
	 *
	 * @return bool
	 */
	public static function is_wpcom() {
		return defined( 'IS_ATOMIC' ) || defined( 'WPCOMSH_VERSION' ) || defined( 'IS_WPCOM' );
	}
}
