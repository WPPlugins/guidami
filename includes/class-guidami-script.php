<?php
/**
 * Front-end widget injection.
 *
 * Output (in <head>):
 *   <script src="…/widget/guidami-widget.min.js" async data-asset-id="…" data-api-key="…"
 *           data-source="wordpress" data-cfasync="false" data-no-optimize="1" …></script>
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

/**
 * Script loader.
 */
class Guidami_Script {

	const HANDLE = 'guidami-widget';

	/**
	 * Hooks.
	 */
	public function register() {
		if ( is_admin() ) {
			return;
		}
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ), 1 );
		add_filter( 'script_loader_tag', array( $this, 'add_attributes' ), 10, 2 );
		add_action( 'wp_footer', array( $this, 'footer_fallback' ), 1 );
		$this->exclude_from_optimizers();
	}

	/**
	 * Whether the widget should be printed on this request.
	 *
	 * @return bool
	 */
	private function should_load() {
		// Theme mode: the hand-added code already loads the widget; adding it again would load it twice.
		if ( ! Guidami_Settings::is_connected() || Guidami_Settings::is_theme_mode() ) {
			return false;
		}
		/**
		 * Allows disabling the widget on specific requests.
		 *
		 * @param bool $load Whether to load.
		 */
		return (bool) apply_filters( 'guidami_load_widget', true );
	}

	/**
	 * Enqueues the script in the head, async, without a ?ver= query string.
	 */
	public function enqueue() {
		if ( ! $this->should_load() ) {
			return;
		}
		wp_enqueue_script(
			self::HANDLE,
			GUIDAMI_WIDGET_SRC,
			array(),
			null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- remote script, versioned by Guidami.
			array(
				'strategy'  => 'async',
				'in_footer' => false,
			)
		);
	}

	/**
	 * Adds the data attributes the widget reads from its own <script> tag.
	 *
	 * @param string $tag    Script tag HTML.
	 * @param string $handle Handle.
	 * @return string
	 */
	public function add_attributes( $tag, $handle ) {
		if ( self::HANDLE !== $handle ) {
			return $tag;
		}
		return str_replace( ' src=', ' ' . $this->attributes() . ' src=', $tag );
	}

	/**
	 * Fallback for themes that never call wp_head(): if the script was not printed in the head,
	 * enqueue it for the footer so WordPress prints it with the footer scripts.
	 */
	public function footer_fallback() {
		if ( ! $this->should_load() || wp_script_is( self::HANDLE, 'done' ) ) {
			return;
		}
		wp_dequeue_script( self::HANDLE );
		wp_deregister_script( self::HANDLE );
		wp_enqueue_script(
			self::HANDLE,
			GUIDAMI_WIDGET_SRC,
			array(),
			null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- remote script, versioned by Guidami.
			array(
				'strategy'  => 'async',
				'in_footer' => true,
			)
		);
	}

	/**
	 * Escaped attribute string.
	 *
	 * @return string
	 */
	private function attributes() {
		$s     = Guidami_Settings::get();
		$attrs = array(
			'data-asset-id'           => $s['asset_id'],
			'data-api-key'            => $s['public_widget_key'],
			'data-source'             => 'wordpress',
			'data-plugin-ver'         => GUIDAMI_VERSION,
			// Keep optimizers from delaying/combining the widget.
			'data-cfasync'            => 'false', // Cloudflare Rocket Loader.
			'data-no-optimize'        => '1',     // LiteSpeed.
			'data-no-defer'           => '1',     // LiteSpeed / generic.
			'data-no-minify'          => '1',
			'data-pagespeed-no-defer' => '',
			'nowprocket'              => '',      // WP Rocket.
		);
		$out   = array();
		foreach ( $attrs as $name => $value ) {
			$out[] = '' === $value ? esc_attr( $name ) : sprintf( '%s="%s"', esc_attr( $name ), esc_attr( $value ) );
		}
		return implode( ' ', $out );
	}

	/**
	 * Optimizer exclusion filters (in addition to the attributes above).
	 */
	private function exclude_from_optimizers() {
		$pattern = 'guidami-widget';

		$append = static function ( $items ) use ( $pattern ) {
			$items   = is_array( $items ) ? $items : array();
			$items[] = $pattern;
			return $items;
		};

		// WP Rocket.
		add_filter( 'rocket_delay_js_exclusions', $append );
		add_filter( 'rocket_exclude_js', $append );
		add_filter( 'rocket_exclude_defer_js', $append );
		// LiteSpeed Cache.
		add_filter( 'litespeed_optimize_js_excludes', $append );
		add_filter( 'litespeed_optm_js_defer_exc', $append );
		// SiteGround Optimizer.
		add_filter( 'sgo_javascript_combine_exclude', $append );
		add_filter( 'sgo_js_async_exclude', $append );
		// Autoptimize (comma separated string).
		add_filter(
			'autoptimize_filter_js_exclude',
			static function ( $exclude ) use ( $pattern ) {
				return trim( (string) $exclude . ', ' . $pattern, ', ' );
			}
		);
	}
}
