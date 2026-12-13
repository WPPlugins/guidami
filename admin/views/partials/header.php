<?php
/**
 * Page header: logo + help links.
 *
 * @package Guidami
 * @var string $screen
 * @var array  $settings
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="g-header">
	<img class="g-header__logo" src="<?php echo esc_url( GUIDAMI_PLUGIN_URL . 'admin/images/logo.svg' ); ?>" alt="Guidami" width="141" height="40">
	<h1 class="screen-reader-text"><?php esc_html_e( 'Guidami Accessibility', 'guidami' ); ?></h1>
	<?php if ( defined( 'GUIDAMI_ENV' ) && 'production' !== GUIDAMI_ENV ) : ?>
		<span class="g-env-badge"><?php echo esc_html( strtoupper( GUIDAMI_ENV ) ); ?></span>
	<?php endif; ?>
	<nav class="g-header__nav" aria-label="<?php esc_attr_e( 'Guidami links', 'guidami' ); ?>">
		<?php if ( 'connected' === $screen ) : ?>
			<a href="<?php echo esc_url( $settings['dashboard_url'] ? $settings['dashboard_url'] : GUIDAMI_DASHBOARD_URL ); ?>" target="_blank" rel="noopener">
				<?php esc_html_e( 'Guidami dashboard', 'guidami' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'guidami' ); ?></span>
			</a>
		<?php endif; ?>
		<a href="<?php echo esc_url( 'https://guidami.io/contact' ); ?>" target="_blank" rel="noopener">
			<?php esc_html_e( 'Help', 'guidami' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'guidami' ); ?></span>
		</a>
	</nav>
</header>
<hr class="wp-header-end">
