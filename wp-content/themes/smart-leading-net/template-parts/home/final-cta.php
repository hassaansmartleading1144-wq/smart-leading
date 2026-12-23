<?php
/**
 * Homepage final CTA — new copy on the existing Starts CTA card design.
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$final_bg = '';
foreach ( array( '2026/05', '2026/06' ) as $dir ) {
	foreach ( array( 'webp', 'png', 'jpg', 'jpeg' ) as $ext ) {
		if ( file_exists( WP_CONTENT_DIR . '/uploads/' . $dir . '/download_bg.' . $ext ) ) {
			$final_bg = content_url( '/uploads/' . $dir . '/download_bg.' . $ext );
			break 2;
		}
	}
}

$fc              = sln_home_content()['final'];
$final_underline = trailingslashit( content_url( '/uploads/2026/05' ) ) . rawurlencode( 'vector_43_stroke.svg' );
?>

<section class="starts-cta home-final" aria-labelledby="home-final-heading" data-home-final>
	<div class="sls-container starts-cta__wrap">
		<div
			class="starts-cta__card"
			<?php if ( $final_bg ) : ?>
				style="--starts-cta-bg: url('<?php echo esc_url( $final_bg ); ?>');"
			<?php endif; ?>
		>
			<div class="starts-cta__overlay" aria-hidden="true"></div>
			<div class="home-final__glow" aria-hidden="true"></div>

			<div class="starts-cta__inner">
				<div class="starts-cta__content">
					<h2 id="home-final-heading" class="starts-cta__heading home-final__heading">
						<?php echo esc_html( $fc['title'] ); ?>
						<span class="starts-cta__growth-wrap">
							<span class="starts-cta__growth-text" style="--final-underline: url('<?php echo esc_url( $final_underline ); ?>');"><?php echo esc_html( $fc['accent'] ); ?></span>
						</span>
					</h2>

					<p class="starts-cta__description"><?php echo esc_html( $fc['text'] ); ?></p>
				</div>

				<form class="starts-cta__form" action="<?php echo esc_url( sln_home_contact_url() ); ?>" method="get">
					<label class="starts-cta__field">
						<span class="screen-reader-text"><?php esc_html_e( 'Your website', 'smart-leading-net' ); ?></span>
						<input class="starts-cta__input" type="url" name="website" placeholder="<?php echo esc_attr( $fc['placeholder'] ); ?>" autocomplete="url" data-type-examples="<?php echo esc_attr( wp_json_encode( array( 'yourbusiness.com', 'yourclinic.com', 'yourstore.com' ) ) ); ?>">
					</label>

					<?php
					sln_render_cta_button(
						array(
							'text'    => $fc['btn'],
							'type'    => 'submit',
							'variant' => 'secondary',
							'class'   => 'starts-cta__submit',
						)
					);
					?>
				</form>
			</div>
		</div>
	</div>
</section>
