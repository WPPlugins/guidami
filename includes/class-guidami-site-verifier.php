<?php
/**
 * REST endpoint Core calls during quick-start/request to prove the request really
 * comes from the plugin on this domain:
 *
 *   GET https://site/wp-json/guidami/v1/verify?challenge=XYZ
 *   → { "signature": hex(HMAC-SHA256(challenge, verificationSecret)) }
 *
 * The secret is generated per request, sent to Core in the request body over TLS
 * and lives only 10 minutes (transient).
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site ownership challenge endpoint.
 */
class Guidami_Site_Verifier {

	/**
	 * Hooks.
	 */
	public function register() {
		add_action( 'rest_api_init', array( $this, 'routes' ) );
	}

	/**
	 * Registers the route.
	 */
	public function routes() {
		register_rest_route(
			'guidami/v1',
			'/verify',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( $this, 'handle' ),
				// Public by design: it only answers while a quick-start is pending and reveals nothing.
				'permission_callback' => '__return_true',
				'args'                => array(
					'challenge' => array(
						'required'          => true,
						'type'              => 'string',
						'sanitize_callback' => 'sanitize_text_field',
						'validate_callback' => static function ( $value ) {
							return is_string( $value ) && (bool) preg_match( '/^[A-Za-z0-9_-]{16,128}$/', $value );
						},
					),
				),
			)
		);
	}

	/**
	 * Signs the challenge.
	 *
	 * @param WP_REST_Request $request Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle( WP_REST_Request $request ) {
		$secret = Guidami_Settings::get_verify_secret();
		if ( '' === $secret ) {
			return new WP_Error( 'guidami_no_pending', 'No pending verification.', array( 'status' => 404 ) );
		}

		$response = new WP_REST_Response(
			array(
				'signature'     => hash_hmac( 'sha256', (string) $request->get_param( 'challenge' ), $secret ),
				'pluginVersion' => GUIDAMI_VERSION,
			)
		);
		$response->header( 'Cache-Control', 'no-store, private' );
		return $response;
	}
}
