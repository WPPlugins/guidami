<?php
/**
 * Detects a Guidami widget that was added to the site by hand (theme, header plugin…).
 * When found, the plugin opens as connected in "theme mode": the hand-added code keeps loading the
 * widget and the plugin only shows its status, until the user lets the plugin add it.
 * No Guidami endpoint is called; the page is fetched from the site itself.
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Manual-embed detector.
 */
class Guidami_Detector {

	const TRANSIENT = 'guidami_detected';
	const TTL       = 600; // Re-scan at most every 10 minutes (or on demand).

	/**
	 * Returns the widget found on the home page, or null.
	 *
	 * @param bool $force Ignore the cached result.
	 * @return array{asset_id:string,public_widget_key:string,src:string}|null
	 */
	public static function detect( $force = false ) {
		if ( ! $force ) {
			$cached = get_transient( self::TRANSIENT );
			if ( is_array( $cached ) ) {
				return $cached['found'];
			}
		}

		$found    = null;
		$response = wp_remote_get(
			add_query_arg( 'guidami_check', time(), home_url( '/' ) ),
			array(
				'timeout'     => 8,
				'redirection' => 3,
				'sslverify'   => apply_filters( 'https_local_ssl_verify', false ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core filter for loopback requests.
				'headers'     => array( 'Cache-Control' => 'no-cache' ),
				'user-agent'  => 'GuidamiSelfTest/' . GUIDAMI_VERSION . '; ' . home_url( '/' ),
			)
		);
		if ( ! is_wp_error( $response ) ) {
			$code = (int) wp_remote_retrieve_response_code( $response );
			if ( $code >= 200 && $code < 400 ) {
				$found = self::parse( (string) wp_remote_retrieve_body( $response ) );
			}
		}

		set_transient( self::TRANSIENT, array( 'found' => $found ), self::TTL );
		return $found;
	}

	/**
	 * Finds the first Guidami script tag carrying both public values.
	 *
	 * @param string $html Page HTML.
	 * @return array{asset_id:string,public_widget_key:string,src:string}|null
	 */
	public static function parse( $html ) {
		if ( ! preg_match_all( '#<script\b[^>]*guidami-widget[^>]*>#i', $html, $tags ) ) {
			return null;
		}
		foreach ( $tags[0] as $tag ) {
			// Our own tag (e.g. still in a page cache after a disconnect) is not a hand-added widget.
			if ( 'WordPress' === self::attr( $tag, 'data-source' ) ) {
				continue;
			}
			$asset = self::attr( $tag, 'data-asset-id' );
			$key   = self::attr( $tag, 'data-api-key' );
			if ( ! preg_match( '/^[A-Za-z0-9_-]{8,64}$/', $asset ) || ! preg_match( '/^[A-Za-z0-9_-]{16,128}$/', $key ) ) {
				continue;
			}
			return array(
				'asset_id'          => $asset,
				'public_widget_key' => $key,
				'src'               => esc_url_raw( html_entity_decode( self::attr( $tag, 'src' ) ) ),
			);
		}
		return null;
	}

	/**
	 * Forgets the cached scan.
	 */
	public static function clear() {
		delete_transient( self::TRANSIENT );
	}

	/**
	 * Reads one attribute value from a tag.
	 *
	 * @param string $tag  Tag HTML.
	 * @param string $name Attribute name.
	 * @return string
	 */
	private static function attr( $tag, $name ) {
		if ( preg_match( '#\s' . preg_quote( $name, '#' ) . '\s*=\s*(["\'])(.*?)\1#is', $tag, $m ) ) {
			return trim( $m[2] );
		}
		return '';
	}
}
