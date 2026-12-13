<?php
/**
 * Page footer.
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="g-footer">
	<span>
		<?php
		/* translators: %s: plugin version. */
		printf( esc_html__( 'Guidami for WordPress %s', 'guidami' ), esc_html( GUIDAMI_VERSION ) );
		?>
	</span>
	<a href="<?php echo esc_url( 'https://guidami.io/privacy-policy' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Privacy Policy', 'guidami' ); ?></a>
	<a href="<?php echo esc_url( 'https://guidami.io/terms-of-service' ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Terms', 'guidami' ); ?></a>
</footer>
