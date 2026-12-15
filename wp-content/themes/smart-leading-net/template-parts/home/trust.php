<?php
/**
 * Homepage trust strip — "Trusted by 50+ brands and businesses" with two
 * rows of client logos moving in opposite directions.
 *
 * Logos come from the Credibility settings (sln_get_credibility_logos()),
 * the same list the Portfolio page slider uses.
 * Styles: assets/css/home-trust.css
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

$half = (int) ceil( count( $logos ) / 2 );
$rows = array_filter( array( array_slice( $logos, 0, $half ), array_slice( $logos, $half ) ) );
?>

<section class="home-trust" aria-labelledby="home-trust-heading">
	<div class="sls-container">
		<div class="home-trust__head" data-home-reveal>
			<p class="home-eyebrow"><?php esc_html_e( 'Our clients', 'smart-leading-net' ); ?></p>
			<h2 id="home-trust-heading" class="home-section-head__title home-trust__title">
				<?php esc_html_e( 'Trusted by', 'smart-leading-net' ); ?>
				<span class="home-accent"><?php esc_html_e( '50+ brands', 'smart-leading-net' ); ?></span>
				<?php esc_html_e( 'and businesses', 'smart-leading-net' ); ?>
			</h2>
			<p class="home-trust__lede"><?php esc_html_e( 'From their first customers to million dollar businesses, these companies trust us with their growth.', 'smart-leading-net' ); ?></p>
		</div>
	</div>

	<div class="home-trust__rows">
		<?php foreach ( array_values( $rows ) as $r => $row ) : ?>
			<div class="home-trust__row home-trust__row--<?php echo 0 === $r ? 'left' : 'right'; ?>">
				<div class="home-trust__track">
					<?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
						<ul class="home-trust__set"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>>
							<?php foreach ( $row as $logo ) : ?>
								<li class="home-trust__logo">
									<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo $copy ? '' : esc_attr( $logo['alt'] ); ?>" loading="lazy" decoding="async">
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endfor; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
