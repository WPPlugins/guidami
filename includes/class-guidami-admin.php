<?php
/**
 * Admin UI: e-mail → code → connected status, or a pasted embed code → connected status.
 *
 * All state changes go through admin-post.php with a nonce + manage_options check.
 * No e-mail is sent anywhere before the user presses "Start".
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Admin screens and actions.
 */
class Guidami_Admin {

	const SLUG = 'guidami';
	const CAP  = 'manage_options';

	/**
	 * Hooks.
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( GUIDAMI_PLUGIN_FILE ), array( $this, 'action_links' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
		add_action( 'admin_notices', array( $this, 'global_notices' ) );

		$actions = array( 'disconnect', 'retest', 'rescan', 'embed', 'takeover' );
		if ( GUIDAMI_QUICK_START ) {
			$actions = array_merge( array( 'start', 'verify', 'resend', 'cancel' ), $actions );
		}
		foreach ( $actions as $action ) {
			add_action( 'admin_post_guidami_' . $action, array( $this, 'handle_' . $action ) );
		}
	}

	/**
	 * Top-level menu.
	 */
	public function menu() {
		add_menu_page(
			__( 'Guidami', 'guidami' ),
			__( 'Guidami', 'guidami' ),
			self::CAP,
			self::SLUG,
			array( $this, 'render' ),
			self::menu_icon(),
			81
		);
	}

	/**
	 * Monochrome Guidami mark for the admin menu (WP default menu icon colour).
	 *
	 * @return string data URI.
	 */
	private static function menu_icon() {
		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 40 40" fill="none"><path d="M30.7 13 A14 14 0 1 1 11 11.3" stroke="#a7aaad" stroke-width="5.5" stroke-linecap="round"/><path d="M10 24 L19 33 L37 9" stroke="#a7aaad" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		return 'data:image/svg+xml;base64,' . base64_encode( $svg ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- WP menu icon format.
	}

	/**
	 * "Settings" link on the Plugins screen.
	 *
	 * @param string[] $links Links.
	 * @return string[]
	 */
	public function action_links( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( self::page_url() ), esc_html__( 'Settings', 'guidami' ) )
		);
		return $links;
	}

	/**
	 * Admin CSS on our page only.
	 *
	 * @param string $hook Hook suffix.
	 */
	public function assets( $hook ) {
		if ( 'toplevel_page_' . self::SLUG !== $hook ) {
			return;
		}
		wp_enqueue_style( 'guidami-admin', GUIDAMI_PLUGIN_URL . 'admin/css/admin.css', array(), self::asset_version( 'admin/css/admin.css' ) );
		wp_enqueue_script(
			'guidami-admin',
			GUIDAMI_PLUGIN_URL . 'admin/js/admin.js',
			array( 'wp-i18n' ),
			self::asset_version( 'admin/js/admin.js' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_set_script_translations( 'guidami-admin', 'guidami' );
		if ( ! Guidami_Settings::is_connected() ) {
			wp_enqueue_script(
				'guidami-hero-demo',
				GUIDAMI_PLUGIN_URL . 'admin/js/hero-demo.js',
				array(),
				self::asset_version( 'admin/js/hero-demo.js' ),
				array(
					'in_footer' => true,
					'strategy'  => 'defer',
				)
			);
		}
	}

	/**
	 * Cache-busting version for an admin asset: plugin version + file time, so an updated file is
	 * fetched again even when the plugin version did not change (browser and CDN caches).
	 *
	 * @param string $rel Path under the plugin folder.
	 * @return string
	 */
	private static function asset_version( $rel ) {
		$mtime = @filemtime( GUIDAMI_PLUGIN_DIR . $rel ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- missing file falls back to the plugin version.
		return $mtime ? GUIDAMI_VERSION . '.' . $mtime : GUIDAMI_VERSION;
	}

	/**
	 * Site-wide notices (address changed).
	 */
	public function global_notices() {
		if ( ! current_user_can( self::CAP ) || ! Guidami_Settings::home_url_changed() ) {
			return;
		}
		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Your site address changed since Guidami was connected. The widget may not load on the new address.', 'guidami' ),
			esc_url( self::page_url() ),
			esc_html__( 'Reconnect Guidami', 'guidami' )
		);
	}

	/**
	 * Renders the right screen for the current state.
	 */
	public function render() {
		if ( ! current_user_can( self::CAP ) ) {
			return;
		}

		if ( ! Guidami_Settings::is_connected() && ! Guidami_Settings::get_pending() ) {
			$this->adopt_hand_added_widget();
		}

		if ( Guidami_Settings::is_connected() ) {
			$screen = 'connected';
			$step   = 3;
		} elseif ( GUIDAMI_QUICK_START && Guidami_Settings::get_pending() ) {
			$screen = 'code';
			$step   = 2;
		} else {
			$screen = 'email';
			$step   = 1;
		}

		$detected   = 'email' === $screen ? Guidami_Detector::detect() : null;
		$open_embed = (bool) get_transient( 'guidami_open_embed_' . get_current_user_id() );
		delete_transient( 'guidami_open_embed_' . get_current_user_id() );
		$flash     = self::pop_flash();
		$settings  = Guidami_Settings::get();
		$pending   = Guidami_Settings::get_pending();
		$self_test = Guidami_Self_Test::last();

		echo '<div class="wrap guidami-app guidami-app--' . esc_attr( $screen ) . '">';
		include GUIDAMI_PLUGIN_DIR . 'admin/views/partials/header.php';
		include GUIDAMI_PLUGIN_DIR . 'admin/views/partials/alert.php';
		include GUIDAMI_PLUGIN_DIR . 'admin/views/screen-' . $screen . '.php';
		include GUIDAMI_PLUGIN_DIR . 'admin/views/partials/footer.php';
		echo '</div>';
	}

	// ---------------------------------------------------------------------
	// Actions
	// ---------------------------------------------------------------------

	/**
	 * Step 1: e-mail → code e-mail.
	 */
	public function handle_start() {
		$this->guard( 'start' );

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked in guard().
		$email = isset( $_POST['guidami_email'] ) ? sanitize_email( wp_unslash( $_POST['guidami_email'] ) ) : '';
		if ( ! is_email( $email ) ) {
			$this->back( 'error', __( 'Please enter a valid e-mail address.', 'guidami' ) );
		}

		$this->request_code( $email );
	}

	/**
	 * Re-sends the code for the pending e-mail.
	 */
	public function handle_resend() {
		$this->guard( 'resend' );
		$pending = Guidami_Settings::get_pending();
		if ( ! $pending ) {
			$this->back( 'error', __( 'The request has expired. Please start again.', 'guidami' ) );
		}
		$this->request_code( $pending['email'], true );
	}

	/**
	 * Step 2: code → connection.
	 */
	public function handle_verify() {
		$this->guard( 'verify' );
		$pending = Guidami_Settings::get_pending();
		if ( ! $pending ) {
			$this->back( 'error', __( 'The request has expired. Please start again.', 'guidami' ) );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce checked in guard().
		$code = isset( $_POST['guidami_code'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['guidami_code'] ) ) ) : '';
		if ( 6 !== strlen( (string) $code ) ) {
			$this->back( 'error', __( 'Please enter the 6-digit code from the e-mail.', 'guidami' ) );
		}

		$result = ( new Guidami_Api_Client() )->verify_code( $pending['email'], $code );
		if ( is_wp_error( $result ) ) {
			// Errors a new code cannot fix: leave the code screen so another e-mail or the embed code can be used.
			$final = array( 'guidami_not_authorized_for_org', 'guidami_site_owned_by_other_account', 'guidami_site_limit_reached', 'guidami_invalid_site', 'guidami_subdirectory_not_supported' );
			if ( in_array( $result->get_error_code(), $final, true ) ) {
				Guidami_Settings::clear_pending();
				if ( 'guidami_not_authorized_for_org' === $result->get_error_code() ) {
					set_transient( 'guidami_open_embed_' . get_current_user_id(), 1, 60 );
				}
			}
			$this->back( 'error', $result->get_error_message() );
		}
		if ( empty( $result['assetId'] ) || empty( $result['publicWidgetKey'] ) ) {
			$this->back( 'error', __( 'Unexpected response from Guidami. Please try again.', 'guidami' ) );
		}

		Guidami_Settings::save_connection( $result, $pending['email'] );
		delete_option( Guidami_Settings::ADOPT_DISMISSED );
		Guidami_Cache::purge_all();
		Guidami_Self_Test::run();

		$this->back( 'success', __( 'Your e-mail is confirmed and Guidami is connected.', 'guidami' ) );
	}

	/**
	 * Connects with the embed code copied from the Guidami dashboard (no e-mail code).
	 *
	 * Only the two public values are taken from the pasted text, and only when they match the expected
	 * format; the pasted HTML itself is never stored or printed. The key is the same public key that is
	 * in the page source of any site running the widget, and the widget API still accepts it only on the
	 * origins registered for that site in Guidami.
	 */
	public function handle_embed() {
		$this->guard( 'embed' );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- nonce checked in guard(); only the regex-validated values are kept (Guidami_Detector::parse).
		$raw   = isset( $_POST['guidami_embed'] ) ? (string) wp_unslash( $_POST['guidami_embed'] ) : '';
		$found = strlen( $raw ) <= 4000 ? Guidami_Detector::parse( $raw ) : null;
		if ( ! $found ) {
			$this->back( 'error', __( 'We could not read a Guidami code. Copy the whole code from your Guidami dashboard (it starts with <script) and paste it again.', 'guidami' ) );
		}

		Guidami_Settings::save_connection(
			array(
				'assetId'         => $found['asset_id'],
				'publicWidgetKey' => $found['public_widget_key'],
			),
			'',
			'embed_code'
		);
		delete_option( Guidami_Settings::ADOPT_DISMISSED );
		Guidami_Detector::clear();
		Guidami_Cache::purge_all();
		Guidami_Self_Test::run();

		$this->back( 'success', __( 'Guidami is connected with your embed code.', 'guidami' ) );
	}

	/**
	 * Scans the home page again for a manually added widget.
	 */
	public function handle_rescan() {
		$this->guard( 'rescan' );
		Guidami_Detector::detect( true );
		$this->back();
	}

	/**
	 * Cancels a pending request.
	 */
	public function handle_cancel() {
		$this->guard( 'cancel' );
		Guidami_Settings::clear_pending();
		$this->back();
	}

	/**
	 * Disconnects (asset stays in Guidami).
	 */
	public function handle_disconnect() {
		$this->guard( 'disconnect' );
		// If the same widget code is (still) in the theme, do not pick it up again on the next visit:
		// the user chose to disconnect. Connecting again (e-mail code or pasted code) clears this.
		update_option( Guidami_Settings::ADOPT_DISMISSED, Guidami_Settings::get()['asset_id'], false );
		if ( Guidami_Settings::is_theme_mode() ) {
			Guidami_Settings::disconnect();
			$this->back( 'success', __( 'Guidami was disconnected from the plugin. The code added to your theme by hand still loads the widget.', 'guidami' ) );
		}
		Guidami_Settings::disconnect();
		Guidami_Cache::purge_all();
		$this->back( 'success', __( 'Guidami was disconnected and the widget removed from your site.', 'guidami' ) );
	}

	/**
	 * Theme mode → the plugin adds the widget. Until the hand-added code is removed, the status shows it twice.
	 */
	public function handle_takeover() {
		$this->guard( 'takeover' );
		if ( Guidami_Settings::is_theme_mode() ) {
			Guidami_Settings::set_source( 'embed_code' );
			Guidami_Cache::purge_all();
			Guidami_Self_Test::run();
		}
		$this->back( 'success', __( 'The plugin now adds the widget. Remove the Guidami code you added to your theme by hand.', 'guidami' ) );
	}

	/**
	 * Purge cache + run self-test again.
	 */
	public function handle_retest() {
		$this->guard( 'retest' );
		Guidami_Cache::purge_all();
		Guidami_Self_Test::run();
		$this->back();
	}

	// ---------------------------------------------------------------------
	// Helpers
	// ---------------------------------------------------------------------

	/**
	 * A Guidami widget added to the theme by hand (found on the home page) is shown as connected, in theme
	 * mode: that code keeps loading the widget and the plugin does not add a second one. Only public values
	 * from the site's own page are used; nothing is sent to Guidami.
	 */
	private function adopt_hand_added_widget() {
		$found = Guidami_Detector::detect();
		if ( ! $found || get_option( Guidami_Settings::ADOPT_DISMISSED ) === $found['asset_id'] ) {
			return;
		}
		Guidami_Settings::save_connection(
			array(
				'assetId'         => $found['asset_id'],
				'publicWidgetKey' => $found['public_widget_key'],
			),
			'',
			Guidami_Settings::SOURCE_THEME
		);
		Guidami_Self_Test::run();
	}

	/**
	 * Calls quick-start/request and moves to the code screen.
	 *
	 * @param string $email  E-mail.
	 * @param bool   $resend Whether this is a re-send.
	 */
	private function request_code( $email, $resend = false ) {
		$previous_secret = $resend ? Guidami_Settings::get_verify_secret() : '';
		$result          = ( new Guidami_Api_Client() )->request_code( $email );
		if ( is_wp_error( $result ) ) {
			if ( $resend && '' !== $previous_secret ) {
				// The code already sent still works on Guidami: stay on the code screen with it.
				Guidami_Settings::restore_verify_secret( $previous_secret );
				$this->back( 'error', $result->get_error_message() );
			}
			Guidami_Settings::clear_pending();
			$this->back( 'error', $result->get_error_message() );
		}
		Guidami_Settings::set_pending( $email );
		if ( $resend ) {
			$this->back( 'success', __( 'We sent you a new code. The previous one no longer works.', 'guidami' ) );
		}
		$this->back();
	}

	/**
	 * Capability + nonce check.
	 *
	 * @param string $action Action name.
	 */
	private function guard( $action ) {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'You are not allowed to do this.', 'guidami' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'guidami_' . $action );
	}

	/**
	 * Redirects back to the plugin page with an optional flash message, then exits.
	 *
	 * @param string $type    notice type (success|error|info|warning).
	 * @param string $message Message.
	 */
	private function back( $type = '', $message = '' ) {
		if ( $type && $message ) {
			set_transient( 'guidami_flash_' . get_current_user_id(), compact( 'type', 'message' ), 60 );
		}
		wp_safe_redirect( self::page_url() );
		exit;
	}

	/**
	 * Reads and clears the flash message.
	 *
	 * @return array|null
	 */
	private static function pop_flash() {
		$key   = 'guidami_flash_' . get_current_user_id();
		$flash = get_transient( $key );
		delete_transient( $key );
		return is_array( $flash ) ? $flash : null;
	}

	/**
	 * Plugin page URL.
	 *
	 * @return string
	 */
	public static function page_url() {
		return admin_url( 'admin.php?page=' . self::SLUG );
	}

	/**
	 * Escapes a translated string and turns <highlight>…</highlight> into a styled span.
	 *
	 * @param string $text Translated text.
	 * @return string Safe HTML.
	 */
	public static function highlight( $text ) {
		return str_replace(
			array( '&lt;highlight&gt;', '&lt;/highlight&gt;' ),
			array( '<span class="g-highlight">', '</span>' ),
			esc_html( $text )
		);
	}

	/**
	 * Hidden fields for an admin-post form.
	 *
	 * @param string $action Action name (without prefix).
	 */
	public static function form_fields( $action ) {
		printf( '<input type="hidden" name="action" value="%s">', esc_attr( 'guidami_' . $action ) );
		wp_nonce_field( 'guidami_' . $action );
	}
}
