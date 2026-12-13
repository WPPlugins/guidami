<?php
/**
 * Animated widget demo — a port of the website hero (HeroWidgetMockup + HeroWidgetDemo, "normal" view).
 * The sequence runs in admin/js/hero-demo.js. Keep visuals and texts in sync with GuidamiWebsite.
 *
 * Accessibility (same as the website): the frame is one role="img" with a visible text
 * alternative below it, and a Pause/Play button because the animation starts on its own (WCAG 2.2.2).
 *
 * @package Guidami
 */

defined( 'ABSPATH' ) || exit;

$guidami_demo = include GUIDAMI_PLUGIN_DIR . 'admin/views/partials/hero-demo-data.php';

$guidami_lang  = 0 === strpos( determine_locale(), 'tr' ) ? 'TR' : 'EN';
$guidami_flag  = 'TR' === $guidami_lang ? '🇹🇷' : '🇬🇧';
$guidami_host  = (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST );
$guidami_names = array(
	'zoom'        => $guidami_demo['features']['zoom'],
	'saturation'  => $guidami_demo['features']['saturation'],
	'description' => $guidami_demo['features']['show-descriptions'],
	'reset'       => __( 'Reset All Settings', 'guidami' ),
);

$guidami_products = array(
	array(
		'name'    => 'Trail Runner',
		'caption' => __( 'A pair of tan running shoes on a light beige background, angled view.', 'guidami' ),
		'from'    => '#EFE0CF',
		'to'      => '#DCC29B',
		'stroke'  => '#8A5A38',
		'path'    => 'M3 16l4-8 4 3 4-9 6 14z',
	),
	array(
		'name'    => 'Zenith Flow',
		'caption' => __( 'A white low-top sneaker with a flat sole, shown from the side.', 'guidami' ),
		'from'    => '#E3EAF2',
		'to'      => '#C7D6E6',
		'stroke'  => '#2E4968',
		'path'    => 'M3 17c3-1 5-1 8 0s5 1 8 0M4 12c3-6 13-6 16 0',
	),
	array(
		'name'    => 'Street Vibe',
		'caption' => __( 'A pink and grey sneaker with a chunky sole, three-quarter view.', 'guidami' ),
		'from'    => '#F5E3E3',
		'to'      => '#E8C3C3',
		'stroke'  => '#9B4B4B',
		'path'    => 'M4 15c4-9 12-9 16 0M6 15h12v3H6z',
	),
	array(
		'name'    => 'Nova Stride',
		'caption' => __( 'A purple and lavender sneaker with a mesh upper, front-facing view.', 'guidami' ),
		'from'    => '#E8E3F5',
		'to'      => '#CBBEE8',
		'stroke'  => '#5B3E96',
		'path'    => 'M3 15l5-9 4 5 3-4 6 8z',
	),
	array(
		'name'    => 'Forest Trail',
		'caption' => __( 'A green and white sneaker with visible stitching, side profile.', 'guidami' ),
		'from'    => '#DDEFE3',
		'to'      => '#B7DFC4',
		'stroke'  => '#1F6B3F',
		'path'    => 'M4 14c4-7 12-7 16 0M6 14h12v4H6z',
	),
	array(
		'name'    => 'Sunset Slip',
		'caption' => __( 'A tan and cream slip-on shoe with a rounded toe, top-down view.', 'guidami' ),
		'from'    => '#F9E1EA',
		'to'      => '#F0C3D6',
		'stroke'  => '#9B3A63',
		'path'    => 'M4 16c0-6.5 3.5-10 8-10s8 3.5 8 10M9.5 13v3M14.5 13v3M4 16h16',
	),
);
?>
<div class="gd-mockup"
	data-zoom-name="<?php echo esc_attr( $guidami_names['zoom'] ); ?>"
	data-sat-names="<?php echo esc_attr( wp_json_encode( array( $guidami_names['saturation'], __( 'High Saturation', 'guidami' ), __( 'Low Saturation', 'guidami' ), __( 'Monochrome', 'guidami' ) ) ) ); ?>"
	data-sample-before="<?php esc_attr_e( 'Hard-to-read text', 'guidami' ); ?>"
	data-sample-after="<?php esc_attr_e( 'Easy-to-read text', 'guidami' ); ?>"
	data-label-pause="<?php esc_attr_e( 'Pause animation', 'guidami' ); ?>"
	data-label-play="<?php esc_attr_e( 'Play animation', 'guidami' ); ?>">

	<div class="gd-frame" role="img" aria-label="<?php esc_attr_e( 'Animated demo of the Guidami accessibility menu on a sample website', 'guidami' ); ?>" aria-describedby="gd-mockup-description">
		<div class="gd-frame__inner">
			<div class="gd-frame__bar" aria-hidden="true">
				<div class="gd-frame__dots"><i></i><i></i><i></i></div>
				<div class="gd-frame__url"><span><?php echo esc_html( $guidami_host ); ?></span></div>
			</div>
			<div class="gd-frame__body" aria-hidden="true">
				<div class="gd-stage">

					<div class="gd-site">
						<div class="gd-site__nav">
							<div class="gd-site__brand"><i class="gd-sq"></i><i class="gd-bar gd-bar--brand"></i></div>
							<div class="gd-site__links"><i class="gd-bar gd-bar--link"></i><i class="gd-bar gd-bar--link"></i><i class="gd-site__cta"></i></div>
						</div>
						<div class="gd-site__content">
							<i class="gd-line gd-line--title"></i>
							<div class="gd-sample"><?php esc_html_e( 'Hard-to-read text', 'guidami' ); ?></div>
							<i class="gd-line gd-line--full"></i>
							<i class="gd-line gd-line--80"></i>
							<div class="gd-products">
								<?php foreach ( $guidami_products as $guidami_p ) : ?>
									<div class="gd-product">
										<div class="gd-product__art" style="background:linear-gradient(to bottom right,<?php echo esc_attr( $guidami_p['from'] ); ?>,<?php echo esc_attr( $guidami_p['to'] ); ?>)">
											<svg viewBox="0 0 24 24" fill="none" stroke="<?php echo esc_attr( $guidami_p['stroke'] ); ?>" stroke-width="1.4"><path d="<?php echo esc_attr( $guidami_p['path'] ); ?>"/></svg>
										</div>
										<div class="gd-caption"><?php echo esc_html( $guidami_p['caption'] ); ?></div>
										<div class="gd-product__name"><?php echo esc_html( $guidami_p['name'] ); ?></div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>

					<div class="gd-shell">
						<div class="gd-shell__head">
							<h3><?php esc_html_e( 'Accessibility Menu', 'guidami' ); ?></h3>
							<div class="gd-shell__tools">
								<div class="gd-lang"><span><?php echo esc_html( $guidami_flag ); ?></span><span><?php echo esc_html( $guidami_lang ); ?></span><svg width="8" height="5" viewBox="0 0 10 6" fill="none"><path d="M1 1L5 5L9 1" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
								<svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="gd-close"><circle cx="12" cy="12" r="10" stroke="#fff" stroke-width="1.5"/><path d="M15 9L9 15M9 9L15 15" stroke="#fff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</div>
						</div>
						<div class="gd-shell__body">
							<div class="gd-scroll">
								<?php foreach ( $guidami_demo['order'] as $guidami_cat => $guidami_fids ) : ?>
									<div class="gd-cat">
										<h4><?php echo esc_html( $guidami_demo['categories'][ $guidami_cat ] ); ?></h4>
										<div class="gd-grid">
											<?php foreach ( $guidami_fids as $guidami_fid ) : ?>
												<?php
												if ( empty( $guidami_demo['svgs'][ $guidami_fid ] ) ) {
													continue;
												}
												$guidami_label = 'zoom' === $guidami_fid ? $guidami_names['zoom'] . ': 100%' : $guidami_demo['features'][ $guidami_fid ];
												?>
												<div class="gd-item" data-fid="<?php echo esc_attr( $guidami_fid ); ?>" data-active="false">
													<span class="gd-item__icon"><?php echo $guidami_demo['svgs'][ $guidami_fid ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG markup from the data file. ?></span>
													<span class="gd-item__label"><?php echo esc_html( $guidami_label ); ?></span>
												</div>
											<?php endforeach; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
						<div class="gd-shell__foot">
							<div class="gd-reset">
								<span><?php echo esc_html( $guidami_names['reset'] ); ?></span>
								<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></svg>
							</div>
							<div class="gd-powered"><?php esc_html_e( 'Powered by', 'guidami' ); ?> <span>Guidami</span> · v1.0.0</div>
						</div>
					</div>

					<div class="gd-cursor"><svg viewBox="0 0 24 24" fill="#fff" stroke="#111827" stroke-width="1.3" stroke-linejoin="round"><path d="M4 2l14 8.2-6 1.4-1.4 6L4 2z"/></svg></div>
					<div class="gd-ring"></div>
					<div class="gd-probe"></div>
				</div>
			</div>
		</div>
	</div>

	<div class="gd-mockup__meta">
		<p id="gd-mockup-description">
			<?php
			printf(
				// phpcs:ignore Squiz.PHP.CommentedOutCode.Found -- translators note, not code.
				/* translators: 1: "Text Size", 2: "Saturation", 3: "Show Descriptions", 4: "Reset All Settings" (widget button names). */
				esc_html__( 'The animation shows the Guidami accessibility menu in use on a sample website: %1$s enlarges the page text up to 150%%, %2$s switches the colours between high saturation, low saturation and monochrome, and %3$s shows the alt text over the product photos. After each step, %4$s returns the page to its original state.', 'guidami' ),
				esc_html( $guidami_names['zoom'] ),
				esc_html( $guidami_names['saturation'] ),
				esc_html( $guidami_names['description'] ),
				esc_html( $guidami_names['reset'] )
			);
			?>
		</p>
		<button type="button" class="gd-playpause">
			<svg class="gd-icon-pause" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4" height="14"/><rect x="14" y="5" width="4" height="14"/></svg>
			<svg class="gd-icon-play" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M7 5v14l11-7z"/></svg>
			<span><?php esc_html_e( 'Pause animation', 'guidami' ); ?></span>
		</button>
	</div>
</div>
