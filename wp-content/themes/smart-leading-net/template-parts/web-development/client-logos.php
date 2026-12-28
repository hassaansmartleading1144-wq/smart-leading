<?php
/**
 * Web Development — one moving row of client logos under the hero.
 * Same logos as the homepage strip (sln_client_logos()).
 *
 * @package Smart_Leading_Net
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logos = function_exists( 'sln_client_logos' ) ? sln_client_logos() : array();

if ( ! $logos ) {
	return;
}
?>

<section class="wd-logos" aria-label="<?php esc_attr_e( 'Our clients', 'smart-leading-net' ); ?>">
	<div class="wd-wrap wd-logos__layout">
		<p class="wd-logos__title"><?php esc_html_e( 'Trusted by 300+ brands and businesses', 'smart-leading-net' ); ?></p>
		<div class="wd-logos__row">
			<div class="wd-logos__track">
				<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
					<ul class="wd-logos__set"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $logos as $logo ) : ?>
							<li><img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo $copy ? '' : esc_attr( $logo['alt'] ); ?>" loading="lazy" decoding="async"></li>
						<?php endforeach; ?>
					</ul>
				<?php endfor; ?>
			</div>
		</div>
	</div>
</section>
