<?php
/**
 * Stored state. The plugin keeps only public values: assetId + publicWidgetKey (no siteToken).
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings and pending quick-start state.
 */
class Guidami_Settings {

	const OPTION        = 'guidami_settings';
	const PENDING       = 'guidami_pending';
	const VERIFY_SECRET = 'guidami_verify_secret';
	const SELF_TEST     = 'guidami_self_test';
	const PENDING_TTL   = 600;
	const LAST_EMAIL    = 'guidami_last_email'; // No longer written; removed on uninstall (older versions stored it).
	// Asset id of a hand-added widget the user disconnected from: not picked up again automatically.
	const ADOPT_DISMISSED = 'guidami_adopt_dismissed';
	// Connected from a widget code found in the theme: that code loads the widget, the plugin does not add it.
	const SOURCE_THEME = 'theme';

	/**
	 * Connected settings.
	 *
	 * @return array{asset_id:string,public_widget_key:string,dashboard_url:string,email:string,home_url:string,connected_at:int,new_account:bool}
	 */
	public static function get() {
		$defaults = array(
			'asset_id'          => '',
			'public_widget_key' => '',
			'dashboard_url'     => '',
			'email'             => '',
			'home_url'          => '',
			'connected_at'      => 0,
			'new_account'       => false,
			'source'            => 'quick_start',
		);
		$value    = get_option( self::OPTION, array() );
		return wp_parse_args( is_array( $value ) ? $value : array(), $defaults );
	}

	/**
	 * Whether the site is connected (widget is injected).
	 *
	 * @return bool
	 */
	public static function is_connected() {
		$s = self::get();
		return '' !== $s['asset_id'] && '' !== $s['public_widget_key'];
	}

	/**
	 * True when the widget is loaded by code added to the theme by hand and the plugin only shows its status.
	 *
	 * @return bool
	 */
	public static function is_theme_mode() {
		return self::is_connected() && self::SOURCE_THEME === self::get()['source'];
	}

	/**
	 * Changes how the connection is used (e.g. theme → plugin adds the widget).
	 *
	 * @param string $source Source.
	 */
	public static function set_source( $source ) {
		$s           = self::get();
		$s['source'] = sanitize_key( $source );
		update_option( self::OPTION, $s, true );
	}

	/**
	 * Saves the values returned by quick-start/verify.
	 *
	 * @param array  $response Core response.
	 * @param string $email    Verified e-mail.
	 * @param string $source   How the site was connected (quick_start, embed_code, theme).
	 */
	public static function save_connection( array $response, $email, $source = 'quick_start' ) {
		update_option(
			self::OPTION,
			array(
				'asset_id'          => sanitize_text_field( (string) ( $response['assetId'] ?? '' ) ),
				'public_widget_key' => sanitize_text_field( (string) ( $response['publicWidgetKey'] ?? '' ) ),
				'dashboard_url'     => esc_url_raw( (string) ( $response['dashboardUrl'] ?? '' ) ),
				'email'             => sanitize_email( $email ),
				'home_url'          => home_url( '/' ),
				'connected_at'      => time(),
				'new_account'       => ! empty( $response['passwordSetupEmailSent'] ),
				'source'            => sanitize_key( $source ),
			),
			true
		);
		self::clear_pending();
	}

	/**
	 * Removes the connection (asset stays in Guidami).
	 */
	public static function disconnect() {
		delete_option( self::OPTION );
		delete_transient( 'guidami_detected' );
		delete_transient( self::SELF_TEST );
		self::clear_pending();
	}

	/**
	 * Pending quick-start (code sent, waiting for the user).
	 *
	 * @return array|null
	 */
	public static function get_pending() {
		$p = get_transient( self::PENDING );
		return is_array( $p ) ? $p : null;
	}

	/**
	 * Stores pending state.
	 *
	 * @param string $email E-mail.
	 */
	public static function set_pending( $email ) {
		set_transient(
			self::PENDING,
			array(
				'email'   => $email,
				'sent_at' => time(),
			),
			self::PENDING_TTL
		);
	}

	/**
	 * Clears pending state and the verification secret.
	 */
	public static function clear_pending() {
		delete_transient( self::PENDING );
		delete_transient( self::VERIFY_SECRET );
	}

	/**
	 * Creates a fresh short-lived secret used to answer Core's site challenge.
	 *
	 * @return string
	 */
	public static function new_verify_secret() {
		$secret = wp_generate_password( 48, false, false );
		set_transient( self::VERIFY_SECRET, $secret, self::PENDING_TTL );
		return $secret;
	}

	/**
	 * Puts back an earlier secret (a failed re-send must not break the code that is still valid).
	 *
	 * @param string $secret Secret.
	 */
	public static function restore_verify_secret( $secret ) {
		set_transient( self::VERIFY_SECRET, $secret, self::PENDING_TTL );
	}

	/**
	 * Current verification secret, if any.
	 *
	 * @return string
	 */
	public static function get_verify_secret() {
		$s = get_transient( self::VERIFY_SECRET );
		return is_string( $s ) ? $s : '';
	}

	/**
	 * True when the site address changed after connecting (needs re-connect).
	 *
	 * @return bool
	 */
	public static function home_url_changed() {
		$s = self::get();
		if ( ! self::is_connected() || '' === $s['home_url'] ) {
			return false;
		}
		return untrailingslashit( $s['home_url'] ) !== untrailingslashit( home_url( '/' ) );
	}
}
