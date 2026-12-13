<?php
/**
 * Calls to the Guidami WordPress API (Gravitee APIM → Core). Contract: docs/API-CONTRACT.md.
 * Only two endpoints exist on that API: QuickStartRequest and QuickStartVerify.
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Guidami Core client.
 */
class Guidami_Api_Client {

	/**
	 * Step 1: ask Core to e-mail a 6-digit code. Core first calls back
	 * /wp-json/guidami/v1/verify on this site to prove the request comes from here.
	 *
	 * @param string $email E-mail address.
	 * @return array|WP_Error
	 */
	public function request_code( $email ) {
		return $this->post(
			'/QuickStartRequest',
			array_merge(
				$this->site_payload(),
				array(
					'email'              => $email,
					'siteName'           => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
					'verificationSecret' => Guidami_Settings::new_verify_secret(),
				),
				self::admin_name( $email )
			)
		);
	}

	/**
	 * Step 2: verify the code. On success Core returns assetId, publicWidgetKey, dashboardUrl.
	 *
	 * @param string $email E-mail address.
	 * @param string $code  6-digit code.
	 * @return array|WP_Error
	 */
	public function verify_code( $email, $code ) {
		// Connecting can open an account, a site and update the gateway (up to ~20 s): wait longer.
		return $this->post(
			'/QuickStartVerify',
			array_merge(
				$this->site_payload(),
				array(
					'email'              => $email,
					'code'               => $code,
					// Same secret as the request step: Core only accepts the code from this site's plugin.
					'verificationSecret' => Guidami_Settings::get_verify_secret(),
				)
			),
			60
		);
	}

	/**
	 * Name of the WordPress user who connects (Guidami requires one for the account owner).
	 * Profile first/last name → display name → part of the e-mail before "@".
	 *
	 * @param string $email E-mail being connected.
	 * @return array{firstName:string,lastName:string}
	 */
	private static function admin_name( $email ) {
		$user  = wp_get_current_user();
		$first = trim( (string) $user->first_name );
		$last  = trim( (string) $user->last_name );
		if ( '' === $first && '' === $last ) {
			$parts = preg_split( '/\s+/', trim( (string) $user->display_name ), 2 );
			$first = isset( $parts[0] ) ? $parts[0] : '';
			$last  = isset( $parts[1] ) ? $parts[1] : '';
		}
		if ( '' === $first ) {
			$first = (string) strstr( $email, '@', true );
		}
		return array(
			'firstName' => sanitize_text_field( $first ),
			'lastName'  => sanitize_text_field( $last ),
		);
	}

	/**
	 * Common site fields.
	 *
	 * @return array
	 */
	private function site_payload() {
		return array(
			'site'          => home_url( '/' ),
			'locale'        => determine_locale(),
			'pluginVersion' => GUIDAMI_VERSION,
			'wpVersion'     => get_bloginfo( 'version' ),
		);
	}

	/**
	 * JSON POST helper. Non-2xx responses become WP_Error with Core's error code.
	 *
	 * @param string $path    Path under GUIDAMI_CONNECT_API.
	 * @param array  $body    Body.
	 * @param int    $timeout Seconds to wait.
	 * @return array|WP_Error
	 */
	private function post( $path, array $body, $timeout = 30 ) {
		// QuickStartRequest: Core calls this site back (up to 15 s) before it answers.
		$response = wp_remote_post(
			untrailingslashit( GUIDAMI_CONNECT_API ) . $path,
			array(
				'timeout'    => $timeout,
				'user-agent' => 'Guidami-WordPress/' . GUIDAMI_VERSION . '; ' . home_url( '/' ),
				'headers'    => array(
					'Content-Type'     => 'application/json',
					'Accept'           => 'application/json',
					// Lets the gateway identify (and, if ever needed, block) plugin versions. Not a secret.
					'X-Guidami-Plugin' => 'wordpress/' . GUIDAMI_VERSION,
				),
				'body'       => wp_json_encode( $body ),
			)
		);

		if ( is_wp_error( $response ) ) {
			self::debug_log( $path, 0, 'network: ' . $response->get_error_message() );
			return new WP_Error( 'guidami_network', __( 'Could not reach Guidami. Please try again in a moment.', 'guidami' ) );
		}

		$status = (int) wp_remote_retrieve_response_code( $response );
		$data   = json_decode( wp_remote_retrieve_body( $response ), true );
		$data   = is_array( $data ) ? $data : array();

		// Core wraps responses in ApiResponse { data, ... } – accept both shapes.
		if ( isset( $data['data'] ) && is_array( $data['data'] ) ) {
			$payload = $data['data'];
		} else {
			$payload = $data;
		}

		if ( $status >= 200 && $status < 300 ) {
			return $payload;
		}

		// WordPress endpoints answer { error, message }; Core's generic error handler answers ApiResponse { errorCode, message }.
		if ( isset( $data['error'] ) && is_string( $data['error'] ) ) {
			$code = sanitize_key( $data['error'] );
		} elseif ( isset( $data['errorCode'] ) && is_string( $data['errorCode'] ) ) {
			$code = sanitize_key( $data['errorCode'] );
		} else {
			$code = 'http_' . $status;
		}
		self::debug_log( $path, $status, $code );

		// Known codes use the plugin's own (translated) text so the admin language is always respected;
		// Core's message is only used for codes the plugin does not know yet.
		$message = self::message_for( $code );
		if ( null === $message && $status >= 500 ) {
			// Gateway or server errors without a known code (e.g. "Internal Server Error" from the gateway).
			$message = self::message_for( 'temporarily_unavailable' );
		}
		if ( null === $message ) {
			$message = isset( $data['message'] ) && '' !== $data['message']
				? sanitize_text_field( (string) $data['message'] )
				: __( 'Something went wrong. Please try again.', 'guidami' );
		}
		return new WP_Error( 'guidami_' . $code, $message, array( 'status' => $status ) );
	}

	/**
	 * With WP_DEBUG on, writes failed calls to debug.log: endpoint, HTTP status and error code only
	 * (never the e-mail, code or secret).
	 *
	 * @param string $path   Endpoint path.
	 * @param int    $status HTTP status (0 = no response).
	 * @param string $code   Error code or transport error.
	 */
	private static function debug_log( $path, $status, $code ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- debug only.
			error_log( sprintf( '[Guidami] %s%s → HTTP %d, %s', GUIDAMI_CONNECT_API, $path, $status, $code ) );
		}
	}

	/**
	 * Fallback messages for known error codes.
	 *
	 * @param string $code Error code.
	 * @return string|null Null for unknown codes.
	 */
	private static function message_for( $code ) {
		switch ( $code ) {
			case 'site_verification_failed':
				return __( 'Guidami could not reach this site to confirm the request. Make sure the site is publicly reachable and the REST API is enabled.', 'guidami' );
			case 'invalid_code':
				return __( 'The code is not correct.', 'guidami' );
			case 'code_expired':
				return __( 'The code has expired. Please request a new one.', 'guidami' );
			case 'too_many_attempts':
			case 'rate_limited':
			case 'http_429': // Gateway rate limit.
				return __( 'Too many attempts. Please wait a few minutes and try again.', 'guidami' );
			case 'not_authorized_for_org':
				return __( 'This e-mail already belongs to a Guidami account, but this site cannot be added from here. Sign in to your Guidami dashboard, add this site there and paste its embed code below.', 'guidami' );
			case 'site_owned_by_other_account':
				/* translators: %s: support e-mail address. */
				return sprintf( __( 'This site is connected to another Guidami account. For help, contact %s.', 'guidami' ), 'support@guidami.io' );
			case 'site_limit_reached':
				return __( 'Your Guidami plan has reached its site limit. Upgrade your plan in the Guidami dashboard to add this site.', 'guidami' );
			case 'invalid_email':
				return __( 'Please enter a valid e-mail address.', 'guidami' );
			case 'invalid_site':
				return __( 'This site address cannot be used with Guidami. It must be a public address (not localhost or an IP) on the standard port.', 'guidami' );
			case 'subdirectory_not_supported':
				/* translators: %s: support e-mail address. */
				return sprintf( __( 'WordPress installed in a sub-directory cannot be connected automatically yet. For help, contact %s.', 'guidami' ), 'support@guidami.io' );
			case 'plugin_outdated':
			case 'http_426': // Gateway blocks this plugin version.
				return __( 'This version of the Guidami plugin is no longer supported. Please update it on the Plugins screen and try again.', 'guidami' );
			case 'temporarily_unavailable':
			case 'http_404':
			case 'http_405':
			case 'http_502':
			case 'http_503':
			case 'http_504':
				return __( 'Guidami is temporarily unavailable. Please try again in a few minutes.', 'guidami' );
			default:
				return null;
		}
	}
}
