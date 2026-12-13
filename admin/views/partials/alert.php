<?php
/**
 * Flash message from the last action.
 *
 * @package Guidami
 * @var array|null $flash
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $flash ) ) {
	return;
}
$guidami_is_error = 'error' === $flash['type'];
?>
<div class="g-alert g-alert--<?php echo esc_attr( $flash['type'] ); ?>" role="<?php echo $guidami_is_error ? 'alert' : 'status'; ?>">
	<span class="g-alert__icon" aria-hidden="true"><?php echo $guidami_is_error ? '!' : '✓'; ?></span>
	<p><?php echo esc_html( $flash['message'] ); ?></p>
</div>
