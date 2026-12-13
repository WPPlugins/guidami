<?php
/**
 * Self-test: fetches the home page normally and with a cache-busting query and
 * decides what the visitor actually gets.
 *
 * Results:
 *
 *   normal | busted | result
 *   -------+--------+--------------------------------------------
 *    yes   |  yes   | live
 *    no    |  yes   | stale_cache   (page cache still serves old HTML)
 *    no    |  no    | missing       (theme without wp_head / optimizer stripped it)
 *    count > 1      | duplicate     (Guidami script also added by hand)
 *    request failed | unreachable   (loopback blocked, auth wall, maintenance mode)
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Self-test runner.
 */
class Guidami_Self_Test {

	const LIVE        = 'live';
	const STALE_CACHE = 'stale_cache';
	const MISSING     = 'missing';
	const DUPLICATE   = 'duplicate';
	const UNREACHABLE = 'unreachable';

	/**
	 * Runs the test and caches the result for the status screen.
	 *
	 * @return array{status:string,checked_at:int,details:array}
	 */
	public static function run() {
		$normal = self::fetch( home_url( '/' ) );
		$busted = self::fetch( add_query_arg( 'guidami_check', time(), home_url( '/' ) ) );

		if ( is_wp_error( $busted ) ) {
			$status = self::UNREACHABLE;
		} elseif ( $busted['count'] > 1 || ( ! is_wp_error( $normal ) && $normal['count'] > 1 ) || $busted['foreign'] ) {
			$status = self::DUPLICATE;
		} elseif ( 0 === $busted['count'] ) {
			$status = self::MISSING;
		} elseif ( is_wp_error( $normal ) || 0 === $normal['count'] ) {
			$status = self::STALE_CACHE;
		} else {
			$status = self::LIVE;
		}

		$result = array(
			'status'     => $status,
			'checked_at' => time(),
			'details'    => array(
				'normal' => is_wp_error( $normal ) ? $normal->get_error_message() : $normal,
				'busted' => is_wp_error( $busted ) ? $busted->get_error_message() : $busted,
			),
		);
		set_transient( Guidami_Settings::SELF_TEST, $result, DAY_IN_SECONDS );
		return $result;
	}

	/**
	 * Last result, if any.
	 *
	 * @return array|null
	 */
	public static function last() {
		$r = get_transient( Guidami_Settings::SELF_TEST );
		return is_array( $r ) ? $r : null;
	}

	/**
	 * Fetches a URL and counts Guidami script tags.
	 *
	 * @param string $url URL.
	 * @return array{count:int,ours:bool,foreign:bool}|WP_Error
	 */
	private static function fetch( $url ) {
		$response = wp_remote_get(
			$url,
			array(
				'timeout'     => 15,
				'redirection' => 3,
				'sslverify'   => apply_filters( 'https_local_ssl_verify', false ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core filter for loopback requests.
				'headers'     => array( 'Cache-Control' => 'no-cache' ),
				'user-agent'  => 'GuidamiSelfTest/' . GUIDAMI_VERSION . '; ' . home_url( '/' ),
			)
		);
		if ( is_wp_error( $response ) ) {
			return $response;
		}
		$code = (int) wp_remote_retrieve_response_code( $response );
		if ( $code < 200 || $code >= 400 ) {
			/* translators: %d: HTTP status code. */
			return new WP_Error( 'guidami_http', sprintf( __( 'Home page returned HTTP %d.', 'guidami' ), $code ) );
		}
		return self::analyze( (string) wp_remote_retrieve_body( $response ) );
	}

	/**
	 * Finds Guidami <script> tags in HTML.
	 *
	 * @param string $html HTML.
	 * @return array{count:int,ours:bool,foreign:bool}
	 */
	public static function analyze( $html ) {
		$asset_id = Guidami_Settings::get()['asset_id'];
		$count    = 0;
		$ours     = false;
		$foreign  = false;

		if ( preg_match_all( '#<script\b[^>]*guidami-widget[^>]*>#i', $html, $m ) ) {
			foreach ( $m[0] as $tag ) {
				++$count;
				if ( preg_match( '#data-asset-id=["\']([^"\']+)#i', $tag, $id ) ) {
					if ( $id[1] === $asset_id ) {
						$ours = true;
					} else {
						$foreign = true;
					}
				}
			}
		}
		return array(
			'count'   => $count,
			'ours'    => $ours,
			'foreign' => $foreign,
		);
	}
}
