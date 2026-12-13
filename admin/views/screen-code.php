<?php
/**
 * Quick-start step 2: 6-digit code.
 *
 * @package Guidami
 * @var array $pending
 * @var int   $step
 */

defined( 'ABSPATH' ) || exit;

$guidami_expires = (int) $pending['sent_at'] + Guidami_Settings::PENDING_TTL;
?>
<section class="g-hero">
	<div class="g-hero__main">
		<span class="g-badge"><?php esc_html_e( 'Almost there', 'guidami' ); ?></span>
		<h2 class="g-title"><?php esc_html_e( 'Check your inbox', 'guidami' ); ?></h2>
		<p class="g-lead">
			<?php
			printf(
				/* translators: %s: e-mail address. */
				esc_html__( 'We sent a 6-digit code to %s. Enter it below to put the widget live on your site.', 'guidami' ),
				'<strong>' . esc_html( $pending['email'] ) . '</strong>'
			);
			?>
		</p>
		<form class="g-change-email" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php Guidami_Admin::form_fields( 'cancel' ); ?>
			<button type="submit" class="g-btn g-btn--link"><span aria-hidden="true">←</span> <?php esc_html_e( 'Use a different e-mail', 'guidami' ); ?></button>
		</form>

		<?php require GUIDAMI_PLUGIN_DIR . 'admin/views/partials/stepper.php'; ?>

		<form class="g-card g-form g-busy-form" data-busy="progress" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php Guidami_Admin::form_fields( 'verify' ); ?>

			<div class="g-progress" hidden>
				<div class="g-progress__head">
					<span class="g-spinner" aria-hidden="true"></span>
					<div>
						<p class="g-progress__title" role="status"><?php esc_html_e( 'Setting up Guidami for your site…', 'guidami' ); ?></p>
						<p class="g-help"><?php esc_html_e( 'This can take up to a minute. Please keep this page open.', 'guidami' ); ?></p>
					</div>
				</div>
				<ol class="g-progress__steps">
					<li><?php esc_html_e( 'Checking your code', 'guidami' ); ?></li>
					<li><?php esc_html_e( 'Preparing your Guidami account', 'guidami' ); ?></li>
					<li><?php esc_html_e( 'Adding your site', 'guidami' ); ?></li>
					<li><?php esc_html_e( 'Turning on the widget', 'guidami' ); ?></li>
				</ol>
			</div>

			<div class="g-field">
				<label for="guidami_code" class="g-label"><?php esc_html_e( '6-digit code', 'guidami' ); ?></label>
				<input type="text" id="guidami_code" name="guidami_code" class="g-input g-code" required
					inputmode="numeric" pattern="[0-9 ]{6,7}" maxlength="7" autocomplete="one-time-code"
					aria-describedby="guidami_code_timer" autofocus>
				<p id="guidami_code_timer" class="g-help g-timer" data-expires="<?php echo esc_attr( $guidami_expires ); ?>" data-now="<?php echo esc_attr( time() ); ?>">
					<?php esc_html_e( 'The code is valid for 10 minutes.', 'guidami' ); ?>
				</p>
			</div>

			<button type="submit" class="g-btn g-btn--primary g-btn--lg">
				<?php esc_html_e( 'Confirm and go live', 'guidami' ); ?> <span aria-hidden="true">→</span>
			</button>
		</form>

		<p class="g-note"><?php esc_html_e( 'Confirming your e-mail keeps your site safe: nothing is turned on until the code is entered.', 'guidami' ); ?></p>

		<div class="g-card g-card--muted">
			<p class="g-help"><strong><?php esc_html_e( 'Did not get the e-mail?', 'guidami' ); ?></strong> <?php esc_html_e( 'It can take a minute. Check your spam or promotions folder.', 'guidami' ); ?></p>
			<div class="g-inline-actions">
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php Guidami_Admin::form_fields( 'resend' ); ?>
					<button type="submit" class="g-btn g-btn--secondary"><?php esc_html_e( 'Send a new code', 'guidami' ); ?></button>
				</form>
			</div>
		</div>
	</div>

	<div class="g-hero__aside">
		<?php require GUIDAMI_PLUGIN_DIR . 'admin/views/partials/hero-demo.php'; ?>
	</div>
</section>
