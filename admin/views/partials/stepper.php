<?php
/**
 * Three-step progress indicator.
 *
 * @package Guidami
 * @var int $step Current step (1-3).
 */

defined( 'ABSPATH' ) || exit;

$guidami_steps = array(
	1 => __( 'Your e-mail', 'guidami' ),
	2 => __( 'Confirm the code', 'guidami' ),
	3 => __( 'Live on your site', 'guidami' ),
);
?>
<ol class="g-stepper" aria-label="<?php esc_attr_e( 'Setup progress', 'guidami' ); ?>">
	<?php foreach ( $guidami_steps as $guidami_n => $guidami_label ) : ?>
		<?php
		$guidami_state = $guidami_n < $step ? 'done' : ( $guidami_n === $step ? 'current' : 'todo' );
		?>
		<li class="g-stepper__item is-<?php echo esc_attr( $guidami_state ); ?>"<?php echo 'current' === $guidami_state ? ' aria-current="step"' : ''; ?>>
			<span class="g-stepper__dot" aria-hidden="true"><?php echo 'done' === $guidami_state ? '✓' : esc_html( number_format_i18n( $guidami_n ) ); ?></span>
			<span class="g-stepper__label">
				<?php if ( 'done' === $guidami_state ) : ?>
					<span class="screen-reader-text"><?php esc_html_e( 'Completed:', 'guidami' ); ?> </span>
				<?php endif; ?>
				<?php echo esc_html( $guidami_label ); ?>
			</span>
		</li>
	<?php endforeach; ?>
</ol>
