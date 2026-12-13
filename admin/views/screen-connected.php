<?php
/**
 * Connected: live status, next steps, connection details, disconnect.
 *
 * @package Guidami
 * @var array      $settings
 * @var array|null $self_test
 */

defined( 'ABSPATH' ) || exit;

$guidami_status    = $self_test ? $self_test['status'] : '';
$guidami_dashboard = $settings['dashboard_url'] ? $settings['dashboard_url'] : GUIDAMI_DASHBOARD_URL;

$guidami_states     = array(
	Guidami_Self_Test::LIVE        => array(
		'tone'  => 'ok',
		'title' => __( 'Guidami is live on your site', 'guidami' ),
		'text'  => __( 'Visitors now see the accessibility button in the corner of every page.', 'guidami' ),
	),
	Guidami_Self_Test::STALE_CACHE => array(
		'tone'  => 'warn',
		'title' => __( 'Almost there: your cache shows an old page', 'guidami' ),
		'text'  => __( 'The widget is installed, but your page cache still serves the version without it. Purge your cache or wait for it to expire, then test again.', 'guidami' ),
	),
	Guidami_Self_Test::MISSING     => array(
		'tone'  => 'error',
		'title' => __( 'The widget does not appear on your home page', 'guidami' ),
		'text'  => __( 'Your theme may not call wp_head(), or an optimization plugin removed the script. Check your optimization settings, then test again.', 'guidami' ),
	),
	Guidami_Self_Test::DUPLICATE   => array(
		'tone'  => 'warn',
		'title' => __( 'Guidami appears more than once on your page', 'guidami' ),
		'text'  => __( 'The plugin adds the widget for you. Remove any Guidami script you added by hand, in your theme or a header plugin.', 'guidami' ),
	),
	Guidami_Self_Test::UNREACHABLE => array(
		'tone'  => 'info',
		'title' => __( 'Guidami is installed', 'guidami' ),
		'text'  => __( 'Your server could not load your home page to check it (loopback requests are blocked). Open your site in a browser: the accessibility button should be in the corner.', 'guidami' ),
	),
);
$guidami_theme_mode = Guidami_Settings::is_theme_mode();
if ( $guidami_theme_mode ) {
	$guidami_states[ Guidami_Self_Test::LIVE ]['text']    = __( 'The widget loads from the Guidami code added to your theme by hand.', 'guidami' );
	$guidami_states[ Guidami_Self_Test::MISSING ]['text'] = __( 'The Guidami code added to your theme is no longer on the page. Let the plugin add the widget instead.', 'guidami' );
}
$guidami_state = $guidami_states[ $guidami_status ] ?? array(
	'tone'  => 'info',
	'title' => __( 'Guidami is installed', 'guidami' ),
	'text'  => __( 'Run a test to check that the widget appears on your site.', 'guidami' ),
);
?>
<section class="g-status g-status--<?php echo esc_attr( $guidami_state['tone'] ); ?>" aria-labelledby="guidami-status-title">
	<span class="g-status__icon" aria-hidden="true"></span>
	<div class="g-status__body">
		<h2 id="guidami-status-title" class="g-status__title"><?php echo esc_html( $guidami_state['title'] ); ?></h2>
		<p><?php echo esc_html( $guidami_state['text'] ); ?></p>
		<?php if ( Guidami_Cache::is_wpcom() && Guidami_Self_Test::STALE_CACHE === $guidami_status ) : ?>
			<p><?php esc_html_e( 'WordPress.com caches pages at the edge and plugins cannot purge it. Save any page or wait a few minutes, then test again.', 'guidami' ); ?></p>
		<?php endif; ?>
		<div class="g-inline-actions">
			<a class="g-btn g-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">
				<?php esc_html_e( 'View your site', 'guidami' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'guidami' ); ?></span> <span aria-hidden="true">↗</span>
			</a>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php Guidami_Admin::form_fields( 'retest' ); ?>
				<button type="submit" class="g-btn g-btn--secondary"><?php esc_html_e( 'Purge cache and test again', 'guidami' ); ?></button>
			</form>
		</div>
		<?php if ( $self_test ) : ?>
			<p class="g-help">
				<?php
				/* translators: %s: human readable time difference, e.g. "5 mins". */
				printf( esc_html__( 'Last checked %s ago.', 'guidami' ), esc_html( human_time_diff( (int) $self_test['checked_at'] ) ) );
				?>
			</p>
		<?php endif; ?>
	</div>
</section>

<?php if ( $guidami_theme_mode ) : ?>
	<section class="g-card g-theme-mode" aria-labelledby="guidami-theme-title">
		<h2 id="guidami-theme-title" class="g-card__title"><?php esc_html_e( 'Let the plugin add the widget', 'guidami' ); ?></h2>
		<p><?php esc_html_e( 'The widget now loads from code added to your theme by hand, so the plugin does not add it again. To let the plugin manage it, press the button, then remove that code from your theme.', 'guidami' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php Guidami_Admin::form_fields( 'takeover' ); ?>
			<button type="submit" class="g-btn g-btn--secondary"><?php esc_html_e( 'Let the plugin add the widget', 'guidami' ); ?></button>
		</form>
	</section>
<?php endif; ?>

<div class="g-grid">
	<section class="g-card" aria-labelledby="guidami-next-title">
		<h2 id="guidami-next-title" class="g-card__title"><?php esc_html_e( 'Next steps', 'guidami' ); ?></h2>
		<ol class="g-steps">
			<?php if ( $settings['new_account'] ) : ?>
				<li class="g-steps__item">
					<h3><?php esc_html_e( 'Set your dashboard password', 'guidami' ); ?></h3>
					<p>
						<?php
						printf(
							/* translators: %s: e-mail address. */
							esc_html__( 'We sent an e-mail to %s. Use the link in it to set a password for your Guidami dashboard.', 'guidami' ),
							'<strong>' . esc_html( $settings['email'] ) . '</strong>'
						);
						?>
					</p>
				</li>
			<?php endif; ?>
			<li class="g-steps__item">
				<h3><?php esc_html_e( 'Customize the widget', 'guidami' ); ?></h3>
				<p><?php esc_html_e( 'Choose colors, position, languages and features to match your site.', 'guidami' ); ?></p>
				<a class="g-btn g-btn--primary" href="<?php echo esc_url( $guidami_dashboard ); ?>" target="_blank" rel="noopener">
					<?php esc_html_e( 'Manage in Guidami', 'guidami' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'guidami' ); ?></span> <span aria-hidden="true">↗</span>
				</a>
			</li>
			<li class="g-steps__item">
				<h3><?php esc_html_e( 'Scan your site', 'guidami' ); ?></h3>
				<p><?php esc_html_e( 'See accessibility issues on your pages and fix common ones with AI from your dashboard.', 'guidami' ); ?></p>
			</li>
		</ol>
	</section>

	<div class="g-stack">
		<section class="g-card" aria-labelledby="guidami-details-title">
			<h2 id="guidami-details-title" class="g-card__title"><?php esc_html_e( 'Connection', 'guidami' ); ?></h2>
			<dl class="g-details">
				<?php if ( $settings['email'] ) : ?>
					<dt><?php esc_html_e( 'Account', 'guidami' ); ?></dt>
					<dd><?php echo esc_html( $settings['email'] ); ?></dd>
				<?php endif; ?>
				<?php if ( $settings['home_url'] ) : ?>
					<dt><?php esc_html_e( 'Site', 'guidami' ); ?></dt>
					<dd><?php echo esc_html( untrailingslashit( preg_replace( '#^https?://#', '', $settings['home_url'] ) ) ); ?></dd>
				<?php endif; ?>
				<?php if ( $settings['connected_at'] ) : ?>
					<dt><?php esc_html_e( 'Connected on', 'guidami' ); ?></dt>
					<dd><?php echo esc_html( wp_date( get_option( 'date_format' ), (int) $settings['connected_at'] ) ); ?></dd>
				<?php endif; ?>
				<dt><?php esc_html_e( 'Site ID', 'guidami' ); ?></dt>
				<dd><code><?php echo esc_html( $settings['asset_id'] ); ?></code></dd>
			</dl>
		</section>

		<?php if ( ! $guidami_theme_mode ) : ?>
		<details class="g-card g-advanced">
			<summary><?php esc_html_e( 'Advanced: embed code', 'guidami' ); ?></summary>
			<p><?php esc_html_e( 'The plugin adds this code to every page for you. Do not add it to your theme as well, or the widget loads twice. Use it only for pages outside WordPress on the same site.', 'guidami' ); ?></p>
			<?php // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- shown as text (escaped), not output as a tag. ?>
			<pre class="g-code-block"><code><?php echo esc_html( sprintf( '<script src="%s" async data-asset-id="%s" data-api-key="%s"></script>', GUIDAMI_WIDGET_SRC, $settings['asset_id'], $settings['public_widget_key'] ) ); ?></code></pre>
			<p class="g-help"><?php esc_html_e( 'To turn the widget on or off, or change its settings, use your Guidami dashboard.', 'guidami' ); ?></p>
		</details>
		<?php endif; ?>

		<details class="g-card g-danger">
			<summary><?php esc_html_e( 'Disconnect Guidami', 'guidami' ); ?></summary>
			<?php if ( $guidami_theme_mode ) : ?>
				<p><?php esc_html_e( 'The plugin stops showing this connection. The code added to your theme by hand keeps loading the widget until you remove it.', 'guidami' ); ?></p>
			<?php else : ?>
				<p><?php esc_html_e( 'The widget will be removed from this site. Your site and its settings stay in your Guidami account, so you can reconnect at any time.', 'guidami' ); ?></p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php Guidami_Admin::form_fields( 'disconnect' ); ?>
				<button type="submit" class="g-btn g-btn--danger"><?php esc_html_e( 'Disconnect', 'guidami' ); ?></button>
			</form>
		</details>
	</div>
</div>
