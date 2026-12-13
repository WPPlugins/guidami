<?php
/**
 * Quick-start step 1: e-mail. Hero and features copy match the website home page.
 *
 * @package Guidami
 * @var int        $step
 * @var array|null $detected
 */

defined( 'ABSPATH' ) || exit;

$guidami_features = array(
	array(
		'path'  => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75',
		'title' => __( 'Accessibility Widget', 'guidami' ),
		'text'  => __( 'Embeddable widget with visual adjustments, contrast modes, color blindness filters, and reading aids. Installed with a single script tag.', 'guidami' ),
	),
	array(
		'path'  => 'm21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z',
		'title' => __( 'WCAG Scanning', 'guidami' ),
		'text'  => __( 'Google Lighthouse-powered automated scanning detects accessibility violations across your entire website.', 'guidami' ),
	),
	array(
		'path'  => 'M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 0 0-2.455 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z',
		'title' => __( 'AI-Powered Fixes', 'guidami' ),
		'text'  => __( 'Generate and apply fixes for common violations such as missing alt text, ARIA labels, and contrast issues. Issues that need manual work are listed in your scan results, and our accessibility experts can guide your team through them.', 'guidami' ),
	),
	array(
		'path'  => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z',
		'title' => __( 'Analytics Dashboard', 'guidami' ),
		'text'  => __( 'Track fix success rates, audit history, violation breakdowns, and accessibility scores in real time.', 'guidami' ),
	),
	array(
		'path'  => 'M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5a17.92 17.92 0 0 1-8.716-2.247m0 0A8.966 8.966 0 0 1 3 12c0-1.264.26-2.467.732-3.558',
		'title' => __( 'Multi-Site Management', 'guidami' ),
		'text'  => __( 'Manage accessibility across all your websites from a single dashboard with per-site configurations.', 'guidami' ),
	),
	array(
		'path'  => 'M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z',
		'title' => __( 'Audit Reports', 'guidami' ),
		'text'  => __( 'Generate WCAG 2.2 audit reports with violation details and remediation tracking, to support your ADA and EAA documentation.', 'guidami' ),
	),
);
?>
<section class="g-hero">
	<div class="g-hero__main">
		<?php if ( $detected ) : ?>
			<div class="g-detected" role="status">
				<span class="g-detected__icon" aria-hidden="true">!</span>
				<div class="g-detected__body">
					<h2 class="g-detected__title"><?php esc_html_e( 'Guidami is already on your site', 'guidami' ); ?></h2>
					<p>
						<?php
						if ( GUIDAMI_QUICK_START ) {
							printf(
								/* translators: %s: Guidami site ID. */
								esc_html__( 'We found a Guidami code added by hand (Site ID: %s). Connect with the e-mail of that Guidami account below. After connecting, remove the code you added by hand: the plugin adds it for you.', 'guidami' ),
								'<code>' . esc_html( $detected['asset_id'] ) . '</code>'
							);
						} else {
							printf(
								/* translators: %s: Guidami site ID. */
								esc_html__( 'We found a Guidami code added by hand (Site ID: %s). It is filled in below: connect with it to see its status here.', 'guidami' ),
								'<code>' . esc_html( $detected['asset_id'] ) . '</code>'
							);
						}
						?>
					</p>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<?php Guidami_Admin::form_fields( 'rescan' ); ?>
						<button type="submit" class="g-btn g-btn--link"><?php esc_html_e( 'Scan again', 'guidami' ); ?></button>
					</form>
				</div>
			</div>
		<?php endif; ?>

		<span class="g-badge"><?php esc_html_e( 'AI-Powered Web Accessibility Platform', 'guidami' ); ?></span>
		<h2 class="g-title"><?php echo Guidami_Admin::highlight( __( 'Make your website <highlight>accessible</highlight> to everyone', 'guidami' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in highlight(). ?></h2>
		<p class="g-lead"><?php esc_html_e( 'Guidami brings together an accessibility widget for your visitors, automated WCAG scanning, AI-powered fixes, and expert audits, so your team can find barriers, fix them faster, and track progress towards WCAG 2.2.', 'guidami' ); ?></p>

		<?php if ( GUIDAMI_QUICK_START ) : ?>
			<?php include GUIDAMI_PLUGIN_DIR . 'admin/views/partials/stepper.php'; ?>

		<form class="g-card g-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php Guidami_Admin::form_fields( 'start' ); ?>

			<div class="g-field">
				<label for="guidami_email" class="g-label"><?php esc_html_e( 'E-mail address', 'guidami' ); ?></label>
				<input type="email" id="guidami_email" name="guidami_email" class="g-input" required
					placeholder="<?php esc_attr_e( 'name@company.com', 'guidami' ); ?>" autocomplete="email" aria-describedby="guidami_email_help">
				<p id="guidami_email_help" class="g-help"><?php esc_html_e( 'We will send a 6-digit code to confirm it. No password or credit card needed.', 'guidami' ); ?></p>
			</div>

			<div class="g-field">
				<span class="g-label"><?php esc_html_e( 'Site', 'guidami' ); ?></span>
				<p class="g-site"><?php echo esc_html( untrailingslashit( preg_replace( '#^https?://#', '', home_url( '/' ) ) ) ); ?></p>
				<p class="g-help"><?php esc_html_e( 'The widget will run on this address, with or without www.', 'guidami' ); ?></p>
			</div>

			<button type="submit" class="g-btn g-btn--primary g-btn--lg" data-busy-label="<?php esc_attr_e( 'Sending code…', 'guidami' ); ?>">
				<?php esc_html_e( 'Send code', 'guidami' ); ?> <span aria-hidden="true">→</span>
			</button>

			<p class="g-note">
				<?php esc_html_e( 'Already have a Guidami account? Use the same e-mail and this site will be added to your account.', 'guidami' ); ?>
			</p>
			<p class="g-fineprint">
				<?php
				printf(
					/* translators: 1: Terms URL, 2: Privacy Policy URL. */
					wp_kses_post( __( 'When you continue, your e-mail address, name, site title and site address are sent to Guidami. See the <a href="%1$s" target="_blank" rel="noopener">Terms</a> and <a href="%2$s" target="_blank" rel="noopener">Privacy Policy</a>.', 'guidami' ) ),
					esc_url( 'https://guidami.io/terms-of-service' ),
					esc_url( 'https://guidami.io/privacy-policy' )
				);
				?>
			</p>
		</form>

		<details class="g-card g-advanced g-embed"<?php echo ( $detected || ! empty( $open_embed ) ) ? ' open' : ''; ?>>
			<summary><?php esc_html_e( 'Already copied the code from your Guidami dashboard?', 'guidami' ); ?></summary>
			<p><?php esc_html_e( 'Paste it here and the plugin adds the widget to every page. No e-mail code is needed.', 'guidami' ); ?></p>
		<?php else : ?>
		<section class="g-card g-embed" aria-labelledby="guidami-embed-title">
			<h2 id="guidami-embed-title" class="g-card__title"><?php esc_html_e( 'Connect with your embed code', 'guidami' ); ?></h2>
			<ol class="g-howto">
				<li>
					<?php esc_html_e( 'Open this site in your Guidami dashboard.', 'guidami' ); ?>
					<a href="<?php echo esc_url( GUIDAMI_DASHBOARD_URL ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open dashboard', 'guidami' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'guidami' ); ?></span> <span aria-hidden="true">↗</span></a>
				</li>
				<li><?php esc_html_e( 'Copy its embed code.', 'guidami' ); ?></li>
				<li><?php esc_html_e( 'Paste it below. The plugin adds the widget to every page.', 'guidami' ); ?></li>
			</ol>
		<?php endif; ?>
			<form class="g-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php Guidami_Admin::form_fields( 'embed' ); ?>
				<div class="g-field">
					<label for="guidami_embed" class="g-label"><?php esc_html_e( 'Embed code', 'guidami' ); ?></label>
					<?php
					$guidami_embed_value = '';
					if ( $detected ) {
						// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- textarea content (escaped), not output as a tag.
						$guidami_embed_value = sprintf( '<script src="%s" async data-asset-id="%s" data-api-key="%s"></script>', GUIDAMI_WIDGET_SRC, $detected['asset_id'], $detected['public_widget_key'] );
					}
					// Keep the textarea on one line: whitespace inside it becomes the value and hides the placeholder.
					?>
					<textarea id="guidami_embed" name="guidami_embed" class="g-input g-code-input" rows="4" required spellcheck="false" autocomplete="off" maxlength="4000" aria-describedby="guidami_embed_help" placeholder="<?php esc_attr_e( 'Paste the embed code here', 'guidami' ); ?>"><?php echo esc_textarea( $guidami_embed_value ); ?></textarea>
					<p id="guidami_embed_help" class="g-help"><?php echo wp_kses( __( 'It starts with <code>&lt;script</code> and contains <code>data-asset-id</code> and <code>data-api-key</code>.', 'guidami' ), array( 'code' => array() ) ); ?></p>
				</div>
				<button type="submit" class="g-btn <?php echo GUIDAMI_QUICK_START ? 'g-btn--secondary' : 'g-btn--primary'; ?>"><?php esc_html_e( 'Connect with this code', 'guidami' ); ?></button>
			</form>
		<?php if ( GUIDAMI_QUICK_START ) : ?>
		</details>
		<?php else : ?>
			<p class="g-embed__foot">
				<?php
				printf(
					/* translators: %s: URL of the Guidami plans page. */
					wp_kses_post( __( 'No Guidami account yet? <a href="%s" target="_blank" rel="noopener">Create a free account</a>, add this site and copy its embed code.', 'guidami' ) ),
					esc_url( 'https://guidami.io/pricing' )
				);
				?>
			</p>
		</section>
		<?php endif; ?>
	</div>

	<div class="g-hero__aside">
		<?php require GUIDAMI_PLUGIN_DIR . 'admin/views/partials/hero-demo.php'; ?>
	</div>
</section>

<section class="g-section" aria-labelledby="guidami-features-title">
	<div class="g-section__head">
		<p class="g-eyebrow"><?php esc_html_e( 'Features', 'guidami' ); ?></p>
		<h2 id="guidami-features-title" class="g-section__title"><?php esc_html_e( 'What Guidami does', 'guidami' ); ?></h2>
		<p class="g-section__lead"><?php esc_html_e( 'Automated scanning, fixes for common issues, ongoing monitoring, and expert audits for what automation cannot cover.', 'guidami' ); ?></p>
	</div>
	<ul class="g-features">
		<?php foreach ( $guidami_features as $guidami_feature ) : ?>
			<li class="g-feature">
				<span class="g-feature__svg" aria-hidden="true">
					<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="<?php echo esc_attr( $guidami_feature['path'] ); ?>"/></svg>
				</span>
				<h3 class="g-feature__title"><?php echo esc_html( $guidami_feature['title'] ); ?></h3>
				<p><?php echo esc_html( $guidami_feature['text'] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
